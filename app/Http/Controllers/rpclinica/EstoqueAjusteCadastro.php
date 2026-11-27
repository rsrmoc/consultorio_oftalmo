<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoItens;
use App\Model\rpclinica\Estoque;
use App\Model\rpclinica\EstoqueMov;
use App\Model\rpclinica\EstoqueSaldo;
use App\Model\rpclinica\Motivo;
use App\Model\rpclinica\ProcedimentoConvenio;
use App\Model\rpclinica\Produto;
use App\Model\rpclinica\ProdutoLote;
use App\Model\rpclinica\ProdutoUnidade;
use App\Model\rpclinica\Setores;
use App\Model\rpclinica\SolicitacaoAjuste;
use App\Model\rpclinica\SolicitacaoAjusteProd;
use App\Model\rpclinica\SolicitacaoSaida;
use App\Model\rpclinica\SolicitacaoSaidaProd;
use App\Model\rpclinica\SolicitacaoTransferencia;
use App\Model\rpclinica\SolicitacaoTransferenciaProd;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class EstoqueAjusteCadastro extends Controller
{
    public function index(Request $request)
    {
        $setores = Setores::where('sn_ativo', 'S')->orderBy('nm_setor')->get();
        $produtos = Produto::where('sn_ativo', 'S')->orderBy('nm_produto')->get();
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $motivos = Motivo::orderBy('motivo')->get();
        $request['dti'] = $request['dti'] ?? date('Y-m-d', strtotime('-30 days'));
        $request['dtf'] = $request['dtf'] ?? date('Y-m-d');

        return view(
            'rpclinica.estoqueAjusteCadastro.listar',
            compact('setores', 'estoques', 'request','produtos','motivos')
        );
    }

    public function jsonLista(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'estoque_origem' => 'nullable|exists:estoque,cd_estoque',
            'estoque_destino' => 'nullable|exists:estoque,cd_estoque',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        $itemsPerPage = ($request['itemsPerPage']) ? $request['itemsPerPage'] : 50;

        $query = SolicitacaoAjuste::with('estoque', 'motivo','usuario','itens.produto','itens.unidade','itens.lote');

        if (!empty($request->dti)) {
            $query = $query->where('dt_ajuste', '>=', $request->dti);
        }

        if (!empty($request->dtf)) {
            $query = $query->where('dt_ajuste', '<=', $request->dtf);
        }

        if (!empty($request->estoque)) {
            $query = $query->where('cd_estoque', $request->estoque);
        }

        if (!empty($request->motivo)) {
            $query = $query->where('cd_motivo_ajuste', $request->motivo);
        }

        $query = $query->orderby("dt_ajuste", "desc")
            ->paginate($itemsPerPage)->appends($request->query());

        return response()->json([
            'query' => $query
        ]);
    }

    public function create()
    {
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $produtos = Produto::where('sn_ativo', 'S')->orderBy('nm_produto')->get();
        $setores = Setores::where('sn_ativo', 'S')->orderBy('nm_setor')->get();
        $lotes = ProdutoLote::orderBy('nm_lote')->get();
        $unidades = ProdutoUnidade::orderBy('nm_unidade')->where('sn_ativo', 'S')->get();
        $motivos = Motivo::orderBy('motivo')->get();

        return view(
            'rpclinica.estoqueAjusteCadastro.add',
            compact('estoques', 'produtos', 'setores', 'lotes', 'unidades', 'motivos')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|date_format:Y-m-d',
            'tipo' => 'required|in:+,-',
            'estoque' => 'required|integer|exists:estoque,cd_estoque',
            'motivo' => 'required',
            'produtos' => 'required|array|min:1',
            'produtos.*.cd_produto' => 'required|integer|exists:produto,cd_produto',
            'produtos.*.cd_unidade' => 'required|integer|exists:produto_unidade,cd_produto_unid',
            'produtos.*.cd_lote_produto' => 'sometimes|nullable|integer|exists:produto_lote,cd_lote',
            'produtos.*.qtde' => 'required',
        ]);


        $result = $this->ajuste($request, 'create');
        if (!$result[0]) {
            return back()->withErrors(['error' => $result[1]])->withInput();
        }

        return redirect()->route('estoque.ajuste.listar.cadastro')->with('success', $result[1] ?? 'Transferência criada com sucesso!');
    }


    public function ajuste(Request $request, $tipo = 'create', $solicitacao = null,$dados = [])
    {
        try {

            DB::beginTransaction();

            if ($tipo == 'create' ) {

                $solicitacao = SolicitacaoAjuste::create([
                    'dt_ajuste' => $request['data'],
                    'cd_estoque' => $request['estoque'],
                    'cd_motivo_ajuste' => $request['motivo'],
                    'tp_ajuste' => $request['tipo'],
                    'nr_documento' => date('YmdHi'),
                    'cd_usuario' => $request->user()->cd_usuario,
                    'created_at' => now(),
                ]);

                foreach ($request->produtos ?? [] as $produto) {

                    $qtde = (float) str_replace(['.', ','], ['', '.'], $produto['qtde']);
                    $produto['qtde'] = $qtde;

                    //Verificar saldo Estoque Origem
                    $saldo = EstoqueSaldo::where('cd_produto', $produto['cd_produto'])
                        ->where('cd_unidade', $produto['cd_unidade'])
                        ->where('cd_estoque', $request->estoque)
                        ->where('cd_lote_produto', $produto['cd_lote_produto'] ?? null)
                        ->first();

                    if($request['tipo'] == '-'){
                        if (!$saldo) {
                            DB::rollBack();
                            return [false, 'Não existe saldo para o produto/unidade/lote informado no estoque selecionado.'];
                        }

                        if (((float) $saldo->qtde) < $produto['qtde']) {
                            DB::rollBack();
                            return [false, 'Não é possível cadastrar a saída, pois a quantidade em estoque é menor que a quantidade da saída. <br> Produto: ' . $saldo->produto->nm_produto . ' - Unidade: ' . $saldo->unidade->nm_unidade];
                        }

                        $saldo->qtde -= $produto['qtde'];
                        $saldo->ultima_saida = $solicitacao->cd_ajuste;
                        $saldo->usuario_saida = auth()->user()->cd_usuario;
                        $saldo->dt_mov_saida = now();
                        $saldo->cd_usuario = auth()->user()->cd_usuario;
                        $saldo->updated_at = now();
                        $saldo->save();

                    } else {

                        if(empty($saldo)){

                            $saldo = EstoqueSaldo::create([
                                'cd_produto' => $produto['cd_produto'],
                                'cd_unidade' => $produto['cd_unidade'],
                                'cd_estoque' => $request->estoque,
                                'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                                'qtde' => $produto['qtde'],
                                'ultima_entrada' => $solicitacao->cd_ajuste,
                                'usuario_entrada' => auth()->user()->cd_usuario,
                                'dt_mov_entrada' => now(),
                                'cd_usuario' => auth()->user()->cd_usuario,
                                'created_at' => now(),
                            ]);
                        }else{
                            $saldo->qtde += $produto['qtde'];
                            $saldo->ultima_entrada = $solicitacao->cd_ajuste;
                            $saldo->usuario_entrada = auth()->user()->cd_usuario;
                            $saldo->dt_mov_entrada = now();
                            $saldo->cd_usuario = auth()->user()->cd_usuario;
                            $saldo->updated_at = now();
                            $saldo->save();
                        }
                    }

                    $item = SolicitacaoAjusteProd::create([
                        'cd_ajuste' => $solicitacao->cd_ajuste,
                        'cd_produto' => $produto['cd_produto'],
                        'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                        'qtde' => $produto['qtde'],
                        'cd_usuario' => $request->user()->cd_usuario,
                        'cd_unidade' => $produto['cd_unidade'],
                        'created_at' => now(),
                    ]);

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $solicitacao->cd_ajuste,
                        'tp_movimento' => 'ajuste',
                        'movimento' => ($request['tp_ajuste'] == '+') ? 'entrada' : 'saida',
                        'cd_estoque' => $request->estoque,
                        'cd_produto' => $produto['cd_produto'],
                        'cd_unidade' => $produto['cd_unidade'],
                        'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                        'qtde' => $produto['qtde'],
                        'valor' => $produto['valor'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'created_at' => now(),
                    ]);



                }

                $msg =   'Ajuste criado com sucesso!' ;

            }


            if ($tipo == 'delete') {

                $ajuste = SolicitacaoAjuste::where('cd_ajuste', $solicitacao)
                ->with('itens')->first();

                foreach ($ajuste->itens ?? [] as $item) {

                    $saldo = EstoqueSaldo::where('cd_produto', $item['cd_produto'])
                        ->where('cd_unidade', $item['cd_unidade'])
                        ->where('cd_estoque', $ajuste->cd_estoque)
                        ->where('cd_lote_produto', $item['cd_lote_produto'] ?? null)
                        ->first();

                    if($ajuste['tipo'] == '-'){
                        if (!$saldo) {
                            DB::rollBack();
                            return [false, 'Não existe saldo para o produto/unidade/lote informado no estoque selecionado.'];
                        }

                        if (((float) $saldo->qtde) < $item['qtde']) {
                            DB::rollBack();
                            return [false, 'Não é possível cadastrar a saída, pois a quantidade em estoque é menor que a quantidade da saída. <br> Produto: ' . $saldo->produto->nm_produto . ' - Unidade: ' . $saldo->unidade->nm_unidade];
                        }

                        $saldo->qtde -= $item['qtde'];
                        $saldo->ultima_saida = $ajuste->cd_ajuste;
                        $saldo->usuario_saida = auth()->user()->cd_usuario;
                        $saldo->dt_mov_saida = now();
                        $saldo->cd_usuario = auth()->user()->cd_usuario;
                        $saldo->updated_at = now();
                        $saldo->save();
                    }else{

                        if(empty($saldo)){

                            $saldo = EstoqueSaldo::create([
                                'cd_produto' => $item['cd_produto'],
                                'cd_unidade' => $item['cd_unidade'],
                                'cd_estoque' => $ajuste->cd_estoque,
                                'cd_lote_produto' => $item['cd_lote_produto'] ?? null,
                                'qtde' => $item['qtde'],
                                'ultima_entrada' => $ajuste->cd_ajuste,
                                'usuario_entrada' => auth()->user()->cd_usuario,
                                'dt_mov_entrada' => now(),
                                'cd_usuario' => auth()->user()->cd_usuario,
                                'created_at' => now(),
                            ]);

                        }else{

                            $saldo->qtde += $item['qtde'];
                            $saldo->ultima_entrada = $ajuste->cd_ajuste;
                            $saldo->usuario_entrada = auth()->user()->cd_usuario;
                            $saldo->dt_mov_entrada = now();
                            $saldo->cd_usuario = auth()->user()->cd_usuario;
                            $saldo->updated_at = now();
                            $saldo->save();

                        }
                    }

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $ajuste->cd_ajuste,
                        'tp_movimento' => 'ajuste',
                        'movimento' => ($ajuste['tp_ajuste'] == '+') ? 'entrada' : 'saida',
                        'cd_estoque' => $ajuste->cd_estoque,
                        'cd_produto' => $item['cd_produto'],
                        'cd_unidade' => $item['cd_unidade'],
                        'cd_lote_produto' => $item['cd_lote_produto'] ?? null,
                        'qtde' => $item['qtde'],
                        'valor' => $item['valor'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'created_at' => now(),
                    ]);

                }
                SolicitacaoAjusteProd::where('cd_ajuste', $solicitacao)->delete();
                SolicitacaoAjuste::where('cd_ajuste', $solicitacao)->delete();
                $msg = 'Ajuste excluído com sucesso!';
            }

            DB::commit();
            return [true, $msg ?? 'Operação realizada com sucesso!'];
        } catch (\Exception $e) {
            DB::rollBack();
            return [false, $e->getMessage()];
        }
    }

    public function destroy(Request $request, SolicitacaoAjuste $ajuste)
    {
        try {

            $result = $this->ajuste($request, 'delete', $ajuste->cd_ajuste);

            if($result[0]) {
                   return response()->json(['success' => true, 'message' => $result[1] ?? 'Entrada excluída com sucesso!']);
            } else {
                return response()->json(['message' => $result[1] ?? 'Erro ao excluir a entrada. Tente novamente mais tarde.'], 400);
            }



        } catch (Exception $e) {
            return response()->json( $result[1] ?? 'Erro ao excluir a entrada. Tente novamente mais tarde.', 400);
        }
    }


    // json
    public function jsonShow($cd_solicitacao)
    {
        try {
            $saida = SolicitacaoSaida::with('saidaProdutos', 'estoque', 'setor')->findOrFail($cd_solicitacao);

            foreach ($saida->saidaProdutos as $produto) {
                $produto->load('produto', 'lote');
            }

            return $saida;
        } catch (Throwable $th) {
            return response()->json(['message' => 'Não encontrado!', 'error' => $th->getMessage()], 404);
        }
    }
}

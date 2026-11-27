<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoItens;
use App\Model\rpclinica\Estoque;
use App\Model\rpclinica\EstoqueMov;
use App\Model\rpclinica\EstoqueSaldo;
use App\Model\rpclinica\ProcedimentoConvenio;
use App\Model\rpclinica\Produto;
use App\Model\rpclinica\ProdutoLote;
use App\Model\rpclinica\ProdutoUnidade;
use App\Model\rpclinica\Setores;
use App\Model\rpclinica\SolicitacaoSaida;
use App\Model\rpclinica\SolicitacaoSaidaProd;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class EstoqueSaida extends Controller
{
    public function index(Request $request)
    {
        $setores = Setores::where('sn_ativo', 'S')->orderBy('nm_setor')->get();
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $request['dti'] = $request['dti'] ?? date('Y-m-d', strtotime('-30 days'));
        $request['dtf'] = $request['dtf'] ?? date('Y-m-d');

        return view(
            'rpclinica.estoqueSaida.listar',
            compact('setores', 'estoques', 'request')
        );
    }

    public function jsonLista(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'estoque' => 'nullable|exists:estoque,cd_estoque',
            'setor' => 'nullable|exists:setor,cd_setor',
            'nr_doc' => 'nullable|string|max:50',
            'atendimento' => 'nullable|exists:agendamento,cd_agendamento',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        $itemsPerPage = ($request['itemsPerPage']) ? $request['itemsPerPage'] : 50;


        $query = SolicitacaoSaida::with('estoque', 'setor','saidaProdutos.produto');

        if (!empty($request->dti)) {
            $query = $query->where('dt_saida', '>=', $request->dti);
        }

        if (!empty($request->dtf)) {
            $query = $query->where('dt_saida', '<=', $request->dtf);
        }

        if (!empty($request->setor)) {
            $query = $query->where('cd_setor', $request->setor);
        }

        if (!empty($request->estoque)) {
            $query = $query->where('cd_estoque', $request->estoque);
        }

        $query = $query->orderby("dt_saida", "desc")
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

        return view(
            'rpclinica.estoqueSaida.add',
            compact('estoques', 'produtos', 'setores', 'lotes', 'unidades')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|date_format:Y-m-d',
            'estoque' => 'required|integer|exists:estoque,cd_estoque',
            'atendimento' => 'sometimes|nullable|integer|exists:agendamento,cd_agendamento',
            'setor' => 'required|integer|exists:setor,cd_setor',
            'numero_documento' => 'nullable|integer',
            'produtos' => 'required|array|min:1',
            'produtos.*.cd_produto' => 'required|integer|exists:produto,cd_produto',
            'produtos.*.cd_unidade' => 'required|integer|exists:produto_unidade,cd_produto_unid',
            'produtos.*.cd_lote_produto' => 'sometimes|nullable|integer|exists:produto_lote,cd_lote',
            'produtos.*.qtde' => 'required',
        ]);

        $result = $this->saida($request, 'create');
        if (!$result[0]) {
            return back()->withErrors(['error' => $result[1]])->withInput();
        }

        return redirect()->route('estoque.saida.listar')->with('success', $result[1] ?? 'Saída criada com sucesso!');
    }


    public function saida(Request $request, $tipo = 'create', $solicitacao = null,$dados = [])
    {
        try {
            DB::beginTransaction();

            $tp_solicitacao = $dados['tp_solicitacao'] ?? 'saida';

            if ($tipo == 'create' && $tp_solicitacao == 'saida') {

                $solicitacao = SolicitacaoSaida::create([
                    'dt_saida' => $request['data'],
                    'cd_estoque' => $request['estoque'],
                    'tp_solicitacao' => $tp_solicitacao,
                    'cd_setor' => $request['setor'],
                    'nr_doc' => $request['numero_documento'] ?? date('YmdHis'),
                    'cd_usuario' => $request->user()->cd_usuario,
                    'cd_agendamento' => $request['atendimento'] ?? null,
                    'created_at' => now(),
                ]);
            }

            if ($tipo == 'update'  && $tp_solicitacao == 'saida') {
                $AtendimentoOut = $solicitacao->cd_agendamento;
                $Atendimento = $request['atendimento'] ?? null;
                $solicitacao->update([
                    'dt_saida' => $request['data'],
                    'cd_estoque' => $request['estoque'],
                    'cd_setor' => $request['setor'],
                    'nr_doc' => $request['numero_documento'] ?? date('YmdHis'),
                    'cd_usuario' => $request->user()->cd_usuario,
                    'cd_agendamento' => $request['atendimento'] ?? null,
                    'updated_at' => now(),
                ]);

            }

            if (($tipo == 'update' || $tipo == 'create') && $tp_solicitacao == 'saida') {

                foreach ($request->produtos ?? [] as $produto) {

                    $qtde = (float) str_replace(['.', ','], ['', '.'], $produto['qtde']);
                    $produto['qtde'] = $qtde;

                    $saldo = EstoqueSaldo::where('cd_produto', $produto['cd_produto'])
                        ->where('cd_unidade', $produto['cd_unidade'])
                        ->where('cd_estoque', $request->estoque)
                        ->where('cd_lote_produto', $produto['cd_lote_produto'] ?? null)
                        ->first();

                    if (!$saldo) {
                        DB::rollBack();
                        return [false, 'Não existe saldo para o produto/unidade/lote informado no estoque selecionado.'];
                    }

                    if (((float) $saldo->qtde) < $produto['qtde']) {
                        DB::rollBack();
                        return [false, 'Não é possível cadastrar a saída, pois a quantidade em estoque é menor que a quantidade da saída. <br> Produto: ' . $saldo->produto->nm_produto . ' - Unidade: ' . $saldo->unidade->nm_unidade];
                    }

                    $item = SolicitacaoSaidaProd::create([
                        'cd_solicitacao' => $solicitacao->cd_solicitacao,
                        'cd_produto' => $produto['cd_produto'],
                        'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                        'qtde' => $produto['qtde'],
                        'dt_lancamento' => $request['data'],
                        'cd_usuario' => $request->user()->cd_usuario,
                        'cd_unidade' => $produto['cd_unidade'],
                        'created_at' => now(),
                    ]);

                    $saldo->qtde -= $produto['qtde'];
                    $saldo->ultima_saida = $solicitacao->cd_solicitacao;
                    $saldo->usuario_saida = auth()->user()->cd_usuario;
                    $saldo->dt_mov_saida = now();
                    $saldo->cd_usuario = auth()->user()->cd_usuario;
                    $saldo->updated_at = now();
                    $saldo->save();

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $solicitacao->cd_solicitacao,
                        'tp_movimento' => 'saida',
                        'movimento' => 'saida',
                        'cd_estoque' => $request->estoque,
                        'cd_produto' => $produto['cd_produto'],
                        'cd_unidade' => $produto['cd_unidade'],
                        'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                        'qtde' => $produto['qtde'],
                        'valor' => $produto['valor'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'cd_solicitacao_saida' => $solicitacao->cd_solicitacao,
                        'created_at' => now(),
                    ]);

                    //Faturamento
                    if ($request['atendimento']) {
                        $produtoModel = Produto::with('item.procedimento')
                            ->find($produto['cd_produto']);

                        if ($produtoModel && isset($produtoModel->item)) {
                            $atendimento = Agendamento::find($request['atendimento']);
                            $valor = null;

                            if($atendimento->situacao_conta=='F'){
                                DB::rollBack();
                                return [false, 'Não é possível cadastrar a saída, pois o atendimento selecionado está com a conta fechada.'];
                            }
                            if(isset($produtoModel->item->procedimento)) {
                                $valor = ProcedimentoConvenio::where('cd_procedimento', $produtoModel->item->procedimento->cod_proc)
                                    ->where('cd_convenio', $atendimento->convenio->cd_convenio)
                                    ->where('sn_ativo', 'S')
                                    ->first();
                            }

                            AgendamentoItens::create([
                                'cd_agendamento' => $request['atendimento'],
                                'cd_exame' => $produtoModel['cd_proc'],
                                'cd_usuario' => auth()->user()->cd_usuario,
                                'vl_item' => $valor->valor ?? 0,
                                'dt_valor' => now(),
                                'cd_saida_estoque' => $solicitacao->cd_solicitacao,
                                'cd_saida_estoque_item' => $item->cd_solic_saida,
                                'usuario_valor' => auth()->user()->cd_usuario,
                                'cd_procedimento' => $produtoModel->item->procedimento->cod_proc ?? null,
                                'qtde' => $produto['qtde'],
                                'vl_total' => ($valor->valor ?? 0) * ($produto['qtde'] ?? 0),
                            ]);

                        }
                    }
                }
                $msg = ($tipo == 'create') ? 'Saída criada com sucesso!' : 'Saída atualizada com sucesso!';
            }

            if ($tipo == 'create' && $tp_solicitacao == 'devolucao') {

                if ( empty($dados['cd_saida']) ) {
                    DB::rollBack();
                    return [false, 'Código da saída não informado para realizar a devolução.'];
                }

                $saida = solicitacaoSaida::find($dados['cd_saida']);

                $solicitacao = SolicitacaoSaida::create([
                    'dt_saida' => $request['dt_devolucao'],
                    'cd_estoque' => $saida->cd_estoque,
                    'tp_solicitacao' => $tp_solicitacao,
                    'cd_setor' => $saida->cd_setor,
                    'nr_doc' => $request->nr_documento ?? date('YmdHis'),
                    'cd_usuario' => $request->user()->cd_usuario,
                    'created_at' => now(),
                ]);

                foreach ($request->produtos ?? [] as $produto) {
                    $itemSaida = SolicitacaoSaidaProd::find($produto);


                    $saldo = EstoqueSaldo::where('cd_produto', $itemSaida['cd_produto'])
                        ->where('cd_unidade', $itemSaida['cd_unidade'])
                        ->where('cd_estoque', $saida->cd_estoque)
                        ->where('cd_lote_produto', $itemSaida['cd_lote_produto'] ?? null)
                        ->first();

                    if (!$saldo) {
                        DB::rollBack();
                        return [false, 'Não existe saldo para o produto/unidade/lote informado no estoque selecionado.'];
                    }

                    $item = SolicitacaoSaidaProd::create([
                        'cd_solicitacao' => $solicitacao->cd_solicitacao,
                        'cd_produto' => $itemSaida['cd_produto'],
                        'cd_lote_produto' => $itemSaida['cd_lote_produto'] ?? null,
                        'qtde' => $itemSaida['qtde'],
                        'dt_lancamento' => $request['data'],
                        'cd_usuario' => $request->user()->cd_usuario,
                        'cd_unidade' => $itemSaida['cd_unidade'],
                        'created_at' => now(),
                    ]);

                    $saldo->qtde += $item['qtde'];
                    $saldo->ultima_entrada = $solicitacao->cd_solicitacao;
                    $saldo->usuario_entrada = auth()->user()->cd_usuario;
                    $saldo->dt_mov_entrada = now();
                    $saldo->cd_usuario = auth()->user()->cd_usuario;
                    $saldo->updated_at = now();
                    $saldo->save();

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $solicitacao->cd_solicitacao,
                        'tp_movimento' => 'devolucao',
                        'movimento' => 'saida',
                        'cd_estoque' => $saida->cd_estoque,
                        'cd_produto' => $item['cd_produto'],
                        'cd_unidade' => $item['cd_unidade'],
                        'cd_lote_produto' => $item['cd_lote_produto'] ?? null,
                        'qtde' => $item['qtde'],
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'cd_solicitacao_saida' => $solicitacao->cd_solicitacao,
                        'created_at' => now(),
                    ]);

                }

                $msg = ($tipo == 'create') ? 'Devolução realizada com sucesso!' : 'Devolução atualizada com sucesso!';

            }

            if ($tipo == 'delete' && $tp_solicitacao == 'saida') {

                $saida = SolicitacaoSaida::find($solicitacao->cd_solicitacao);

                //Faturamento
                if($saida->cd_agendamento){
                    $atendimento = Agendamento::find($saida->cd_agendamento);
                    if($atendimento->situacao_conta=='F'){
                        DB::rollBack();
                        return [false, 'Não é possível excluir a saída, pois o atendimento selecionado está com a conta fechada.'];
                    }
                    AgendamentoItens::where('cd_agendamento', $saida->cd_agendamento)
                        ->where('cd_saida_estoque_item', $saida->cd_solic_saida)
                        ->delete();
                }

                $saldo = EstoqueSaldo::where('cd_produto', $solicitacao['cd_produto'])
                    ->where('cd_unidade', $solicitacao['cd_unidade'])
                    ->where('cd_lote_produto', $solicitacao['cd_lote_produto'] ?? null)
                    ->where('cd_estoque', $saida['cd_estoque'])
                    ->first();
                if (!$saldo) {
                    $saldo = EstoqueSaldo::create([
                        'cd_produto' => $solicitacao['cd_produto'],
                        'cd_unidade' => $solicitacao['cd_unidade'],
                        'cd_lote_produto' => $solicitacao['cd_lote_produto'] ?? null,
                        'cd_estoque' => $saida['cd_estoque'],
                        'qtde' => $solicitacao['qtde'],
                        'usuario_saida' => auth()->user()->cd_usuario,
                        'dt_mov_saida' => now(),
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'ultima_saida' => $solicitacao['cd_solicitacao'],
                        'created_at' => now(),
                    ]);
                } else {
                    $saldo->qtde += $solicitacao['qtde'];
                    $saldo->ultima_saida = $solicitacao->cd_solicitacao;
                    $saldo->usuario_saida = auth()->user()->cd_usuario;
                    $saldo->dt_mov_saida = now();
                    $saldo->cd_usuario = auth()->user()->cd_usuario;
                    $saldo->updated_at = now();
                    $saldo->save();
                }

                EstoqueMov::create([
                    'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                    'cd_movimento' => $solicitacao->cd_solicitacao,
                    'tp_movimento' => 'entrada',
                    'movimento' => 'saida',
                    'cd_estoque' => $saida['cd_estoque'],
                    'cd_produto' => $solicitacao['cd_produto'],
                    'cd_unidade' => $solicitacao['cd_unidade'],
                    'cd_lote_produto' => $solicitacao['cd_lote_produto'] ?? null,
                    'qtde' => $solicitacao['qtde'],
                    'cd_usuario' => auth()->user()->cd_usuario,
                    'created_at' => now(),
                ]);

                $solicitacao->delete();

                $msg = 'Saída excluída com sucesso!';
            }

            if ($tipo == 'delete_devolucao') {
                $devolucao = SolicitacaoSaida::where('cd_solicitacao', $solicitacao)
                ->with('saidaProdutos')->first();

                foreach ($devolucao->saidaProdutos ?? [] as $item) {

                    $saldo = EstoqueSaldo::where('cd_produto', $item['cd_produto'])
                        ->where('cd_unidade', $item['cd_unidade'])
                        ->where('cd_estoque', $devolucao->cd_estoque)
                        ->where('cd_lote_produto', $item['cd_lote_produto'] ?? null)
                        ->first();

                    if (!$saldo) {
                        DB::rollBack();
                        return [false, 'Não existe saldo para o produto/unidade/lote informado no estoque selecionado.'];
                    }

                    if (((float) $saldo->qtde) < $item['qtde']) {
                        DB::rollBack();
                        return [false, 'Não é possível cadastrar a saída, pois a quantidade em estoque é menor que a quantidade da saída. <br> Produto: ' . $saldo->produto->nm_produto . ' - Unidade: ' . $saldo->unidade->nm_unidade];
                    }

                    $saldo->qtde -= $item['qtde'];
                    $saldo->ultima_saida = $devolucao->cd_solicitacao;
                    $saldo->usuario_saida = auth()->user()->cd_usuario;
                    $saldo->dt_mov_saida = now();
                    $saldo->cd_usuario = auth()->user()->cd_usuario;
                    $saldo->updated_at = now();
                    $saldo->save();

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $devolucao->cd_solicitacao,
                        'tp_movimento' => 'devolucao',
                        'movimento' => 'saida',
                        'cd_estoque' => $devolucao->cd_estoque,
                        'cd_produto' => $item['cd_produto'],
                        'cd_unidade' => $item['cd_unidade'],
                        'cd_lote_produto' => $item['cd_lote_produto'] ?? null,
                        'qtde' => $item['qtde'],
                        'valor' => $item['valor'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'cd_solicitacao_saida' => $devolucao->cd_solicitacao,
                        'created_at' => now(),
                    ]);

                }
                SolicitacaoSaidaProd::where('cd_solicitacao', $solicitacao)->delete();
                SolicitacaoSaida::where('cd_solicitacao', $solicitacao)->delete();
                $msg = 'Devolução excluída com sucesso!';
            }

            if ($tipo == 'delete_solicitacao') {

                $Itens = SolicitacaoSaidaProd::where('cd_solicitacao', $solicitacao)
                ->with('saida')->get();
                foreach ($Itens ?? [] as $item) {

                    //Faturamento
                    if($item->saida->cd_agendamento){
                        $atendimento = Agendamento::find($item->saida->cd_agendamento);
                        if($atendimento->situacao_conta=='F'){
                            DB::rollBack();
                            return [false, 'Não é possível excluir a saída, pois o atendimento selecionado está com a conta fechada.'];
                        }
                        AgendamentoItens::where('cd_agendamento', $item->saida->cd_agendamento)
                            ->where('cd_saida_estoque_item', $item->cd_solic_saida)
                            ->delete();
                    }

                    $saldo = EstoqueSaldo::where('cd_produto', $item['cd_produto'])
                        ->where('cd_unidade', $item['cd_unidade'])
                        ->where('cd_lote_produto', $item['cd_lote_produto'] ?? null)
                        ->where('cd_estoque', $item->saida->cd_estoque)
                        ->first();

                    if (!$saldo) {
                        $saldo = EstoqueSaldo::create([
                            'cd_produto' => $item['cd_produto'],
                            'cd_unidade' => $item['cd_unidade'],
                            'cd_lote_produto' => $item['cd_lote_produto'] ?? null,
                            'cd_estoque' => $item->saida->cd_estoque,
                            'qtde' => $item['qtde'],
                            'usuario_saida' => auth()->user()->cd_usuario,
                            'dt_mov_saida' => now(),
                            'cd_usuario' => auth()->user()->cd_usuario,
                            'ultima_saida' => $item->cd_solic_saida,
                            'created_at' => now(),
                        ]);
                    } else {
                        $saldo->qtde += $item['qtde'];
                        $saldo->ultima_saida = $item->cd_solic_saida;
                        $saldo->usuario_saida = auth()->user()->cd_usuario;
                        $saldo->dt_mov_saida = now();
                        $saldo->cd_usuario = auth()->user()->cd_usuario;
                        $saldo->updated_at = now();
                        $saldo->save();
                    }

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $item->cd_solic_saida,
                        'tp_movimento' => 'entrada',
                        'movimento' => 'saida',
                        'cd_estoque' => $item->saida->cd_estoque,
                        'cd_produto' => $item['cd_produto'],
                        'cd_unidade' => $item['cd_unidade'],
                        'cd_lote_produto' => $item['cd_lote_produto'] ?? null,
                        'qtde' => $item['qtde'],
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'created_at' => now(),
                    ]);
                }
                SolicitacaoSaidaProd::where('cd_solicitacao', $solicitacao)->delete();
                SolicitacaoSaida::where('cd_solicitacao', $solicitacao)->delete();
                $msg = 'Saída excluída com sucesso!';
            }

            DB::commit();
            return [true, $msg ?? 'Operação realizada com sucesso!'];
        } catch (\Exception $e) {
            DB::rollBack();
            return [false, $e->getMessage()];
        }
    }

    public function edit(SolicitacaoSaida $saida)
    {
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $produtos = Produto::where('sn_ativo', 'S')->orderBy('nm_produto')->get();
        $setores = Setores::where('sn_ativo', 'S')->orderBy('nm_setor')->get();
        $lotes = ProdutoLote::orderBy('nm_lote')->get();
        $unidades = ProdutoUnidade::orderBy('nm_unidade')->where('sn_ativo', 'S')->get();

        $saida->load('saidaProdutos.unidade');
        return view(
            'rpclinica.estoqueSaida.edit',
            compact('estoques', 'produtos', 'setores', 'lotes', 'unidades', 'saida')
        );
    }

    public function update(Request $request, SolicitacaoSaida $saida)
    {
        $validated = $request->validate([
            'data' => 'required|date_format:Y-m-d',
            'atendimento' => 'sometimes|nullable|integer|exists:agendamento,cd_agendamento',
            'estoque' => 'required|integer|exists:estoque,cd_estoque',
            'setor' => 'required|integer|exists:setor,cd_setor',
            'numero_documento' => 'nullable|integer',
            'produtos' => 'sometimes|array|min:1',
            'produtos.*.cd_produto' => 'required|integer|exists:produto,cd_produto',
            'produtos.*.cd_unidade' => 'required|integer|exists:produto_unidade,cd_produto_unid',
            'produtos.*.cd_lote_produto' => 'sometimes|nullable|integer|exists:produto_lote,cd_lote',
            'produtos.*.qtde' => 'required',
        ]);

        try {


            $result = $this->saida($request, 'update', $saida);
            if (!$result[0]) {
                return back()->withErrors(['error' => $result[1]])->withInput();
            }

            return redirect()->route('estoque.saida.listar')->with('success', $result[1] ?? 'Saída criada com sucesso!');


            /*
            $saida->update([
                'dt_saida' => $validated['data'],
                'cd_estoque' => $validated['estoque'],
                'cd_setor' => $validated['setor'],
                'nr_doc' => $validated['numero_documento'] ?? date('YmdHis'),
                'cd_usuario' => $request->user()->cd_usuario,
                'cd_agendamento' => $validated['atendimento'] ?? null,
                'updated_at' => now(),
            ]);

            if (!empty($request->produtos)) {
                foreach ($request->produtos as $produto) {

                    $valor = str_replace(['.', ','], ['', '.'], $produto['qtde']);
                    $produto['qtde'] = $valor;
                    SolicitacaoSaidaProd::create([
                        'cd_solicitacao' => $saida->cd_solicitacao,
                        'cd_produto' => $produto['cd_produto'],
                        'cd_lote_produto' => $produto['cd_lote_produto'],
                        'qtde' => $produto['qtde'],
                        'dt_lancamento' => $validated['data'],
                        'cd_usuario' => $request->user()->cd_usuario,
                        'cd_unidade' => $produto['cd_unidade'],
                        'created_at' => now(),
                    ]);
                }
            }
            return redirect()->route('estoque.saida.listar')->with('success', 'Saída atualizada com sucesso!');
            */
        } catch (Throwable $th) {
            return back()->withErrors(['error' => $th->getMessage()])->withInput();
        }
    }

    public function destroy(Request $request, SolicitacaoSaida $saida)
    {
        try {

        if($saida->tp_solicitacao == 'saida'){
            $result = $this->saida($request, 'delete_solicitacao', $saida->cd_solicitacao);
        }else{
            $result = $this->saida($request, 'delete_devolucao', $saida->cd_solicitacao);
        }



            if($result[0]) {
                   return response()->json(['success' => true, 'message' => $result[1] ?? 'Entrada excluída com sucesso!']);
            } else {
                return response()->json(['message' => $result[1] ?? 'Erro ao excluir a entrada. Tente novamente mais tarde.'], 400);
            }



        } catch (Exception $e) {
            return response()->json( $result[1] ?? 'Erro ao excluir a entrada. Tente novamente mais tarde.', 400);
        }
    }

    public function devolucao(Request $request, SolicitacaoSaida $cd_solicitacao)
    {
        try {

            $result = $this->saida($request, 'create', null, ['tp_solicitacao' => 'devolucao', 'cd_saida' => $cd_solicitacao->cd_solicitacao]);

            if($result[0]) {
                   return response()->json(['success' => true, 'message' => $result[1] ?? 'Devolução realizada com sucesso!']);
            } else {
                return response()->json(['message' => $result[1] ?? 'Erro ao realizar a devolução. Tente novamente mais tarde.'], 400);
            }

        } catch (Exception $e) {
            return response()->json( $result[1] ?? 'Erro ao realizar a devolução. Tente novamente mais tarde.', 400);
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

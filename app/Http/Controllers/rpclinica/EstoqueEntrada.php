<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Estoque;
use App\Model\rpclinica\EstoqueMov;
use App\Model\rpclinica\EstoqueSaldo;
use App\Model\rpclinica\Fornecedor;
use App\Model\rpclinica\Motivo;
use App\Model\rpclinica\Produto;
use App\Model\rpclinica\ProdutoLote;
use App\Model\rpclinica\ProdutoUnidade;
use App\Model\rpclinica\SolicitacaoEntrada;
use App\Model\rpclinica\SolicitacaoEntradaProduto;
use App\Model\rpclinica\TipoDocumento;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EstoqueEntrada extends Controller
{
    public function index(Request $request)
    {
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $fornecedores = Fornecedor::where('sn_ativo', 'S')->orderBy('nm_fornecedor')
        ->whereIn('tp_cadastro',['A','F'])->get();
        $request['dti'] = $request['dti'] ?? date('Y-m-d', strtotime('-30 days'));
        $request['dtf'] = $request['dtf'] ?? date('Y-m-d');
        return view('rpclinica.estoqueEntrada.listar', compact('fornecedores', 'estoques', 'request' ));
    }


    public function jsonLista(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'estoque' => 'nullable|exists:estoque,cd_estoque',
            'fornecedor' => 'nullable|exists:fornecedor,cd_fornecedor',
            'nr_doc' => 'nullable|string|max:50',
            'oc' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        $itemsPerPage = ($request['itemsPerPage']) ? $request['itemsPerPage'] : 50;


        $query = SolicitacaoEntrada::with('fornecedor', 'estoque','entradaProdutos');

        if (!empty($request->dti)  ) {
            $query= $query->where('dt_solicitacao','>=', $request->dti);
        }

        if (!empty($request->dtf) ) {
           $query= $query->where('dt_solicitacao','<=', $request->dtf);
        }

        if (!empty($request->fornecedor)) {
            $query= $query->where('cd_fornecedor', $request->fornecedor);
        }

        if (!empty($request->estoque)) {
            $query= $query->where('cd_estoque', $request->estoque);
        }

        $query=$query->orderby("dt_solicitacao")
             ->paginate($itemsPerPage)->appends($request->query());


        return response()->json([
            'query' => $query
        ]);
    }

    public function create()
    {
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $produtos = Produto::where('sn_ativo', 'S')->orderBy('nm_produto')->get();
        $fornecedores = Fornecedor::where('sn_ativo', 'S')->orderBy('nm_fornecedor')->whereIn('tp_cadastro',['A','F'])->get();
        $tipos = TipoDocumento::where('sn_ativo', 'S')->orderBy('nm_tipo_doc')->get();
        $lotes = ProdutoLote::orderBy('nm_lote')->get();
        $unidades = ProdutoUnidade::orderBy('nm_unidade')->where('sn_ativo', 'S')->get();

        return view(  'rpclinica.estoqueEntrada.add', compact('estoques', 'produtos', 'fornecedores', 'tipos', 'lotes', 'unidades')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_emissao' => 'required|string|date_format:Y-m-d',
            'data_entrada' => 'required|string|date_format:Y-m-d',
            'estoque' => 'required|integer|exists:estoque,cd_estoque',
            'tipo_documento' => 'required|integer|exists:tipo_documento,cd_tipo_doc',
            'ordem_compras' => 'required|integer',
            'numero_documento' => 'required|integer',
            'fornecedor' => 'required|integer|exists:fornecedor,cd_fornecedor',
            'produtos' => 'required|array|min:1',
            'produtos.*.cd_produto' => 'required|integer|exists:produto,cd_produto',
            'produtos.*.cd_unidade' => 'required|integer|exists:produto_unidade,cd_produto_unid',
            'produtos.*.cd_lote_produto' => 'sometimes|nullable|integer|exists:produto_lote,cd_lote',
            'produtos.*.qtde' => 'required',
            'produtos.*.valor' => 'required',
        ]);

          $result = $this->entrada($request);
          if($result[0]){
            return redirect()->route('estoque.entrada.listar')->with('success', $result[1]);
          } else {
            return back()->withErrors(['error' => $result[1]])->withInput();
          }

    }

    public function entrada(Request $request, $tipo ='create',$solicitacao = null)
    {
        try {
            DB::beginTransaction();

            if($tipo == 'create') {
                $solicitacao = SolicitacaoEntrada::create([
                    'dt_emissao' => $request->data_emissao,
                    'dt_solicitacao' => $request->data_entrada,
                    'cd_estoque' => $request->estoque,
                    'cd_tipo_doc' => $request->tipo_documento,
                    'cd_ord_Com' => $request->ordem_compras,
                    'nr_doc' => $request->numero_documento,
                    'cd_fornecedor' => $request->fornecedor,
                    'cd_usuario' => $request->user()->cd_usuario,
                    'created_at' => now(),
                ]);
            }

            if($tipo == 'update') {
                $solicitacao->update([
                    'dt_emissao' => $request->data_emissao,
                    'dt_solicitacao' => $request->data_entrada,
                    'cd_estoque' => $request->estoque,
                    'cd_motivo' => $request->motivo,
                    'cd_ord_Com' => $request->ordem_compras,
                    'nr_doc' => $request->numero_documento,
                    'cd_fornecedor' => $request->fornecedor,
                    'cd_usuario' => $request->user()->cd_usuario,
                    'updated_at' => now(),
                ]);
            }

            if($tipo == 'update' || $tipo == 'create') {
                foreach($request->produtos ?? [] as $produto) {
                    $produto['cd_solicitacao'] = $solicitacao->cd_solicitacao;
                    $produto['dt_lancamento'] = $request->data_entrada;

                    $produto['cd_usuario'] = auth()->user()->cd_usuario;
                    $valor = str_replace(['.', ','], ['', '.'], $produto['valor']);
                    $produto['valor'] = $valor;

                    $qtde = str_replace(['.', ','], ['', '.'], $produto['qtde']);
                    $produto['qtde'] = $qtde;
                    $produto['created_at'] = now();
                    SolicitacaoEntradaProduto::create($produto);

                    $saldo = EstoqueSaldo::where('cd_produto', $produto['cd_produto'])
                        ->where('cd_unidade', $produto['cd_unidade'])
                        ->where('cd_estoque', $request->estoque)
                        ->where('cd_lote_produto', $produto['cd_lote_produto'] ?? null)
                        ->first();

                    if($saldo) {
                        $saldo->qtde += $produto['qtde'];
                        $saldo->ultima_entrada = $solicitacao->cd_solicitacao;
                        $saldo->usuario_entrada = auth()->user()->nm_usuario;
                        $saldo->dt_mov_entrada = now();
                        $saldo->cd_usuario = auth()->user()->cd_usuario;
                        $saldo->updated_at = now();
                        $saldo->save();
                    } else {
                    $saldo = EstoqueSaldo::create([
                            'cd_estoque' => $request->estoque,
                            'cd_produto' => $produto['cd_produto'],
                            'cd_unidade' => $produto['cd_unidade'],
                            'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                            'qtde' => $produto['qtde'],
                            'cd_usuario' => auth()->user()->cd_usuario,
                            'ultima_entrada' => $solicitacao->cd_solicitacao,
                            'usuario_entrada' => auth()->user()->nm_usuario,
                            'dt_mov_entrada' => now(),
                            'created_at' => now(),
                        ]);
                    }

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $solicitacao->cd_solicitacao,
                        'tp_movimento' => 'entrada',
                        'movimento' => 'entrada',
                        'cd_estoque' => $request->estoque,
                        'cd_produto' => $produto['cd_produto'],
                        'cd_unidade' => $produto['cd_unidade'],
                        'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                        'qtde' => $produto['qtde'],
                        'valor' => $produto['valor'],
                        'tipo_movimento' => 'E',
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'cd_solicitacao_entrada' => $solicitacao->cd_solicitacao,
                        'created_at' => now(),
                    ]);

                }
                $msg = ($tipo == 'create') ? 'Entrada criada com sucesso!' : 'Entrada atualizada com sucesso!';
            }

            if($tipo == 'delete') {

                $saldo = EstoqueSaldo::where('cd_produto', $solicitacao['cd_produto'])
                        ->where('cd_unidade', $solicitacao['cd_unidade'])
                        ->where('cd_lote_produto', $solicitacao['cd_lote_produto'] ?? null)
                        ->where('cd_estoque', $solicitacao->entrada->cd_estoque)
                        ->first();

                if(($saldo->qtde ?? 0) < $solicitacao['qtde']){
                    DB::rollBack();
                    return [false, 'Não é possível excluir a entrada, pois a quantidade em estoque é menor que a quantidade da entrada.'];
                }else{


                     $saldo->qtde -= $solicitacao['qtde'];
                     $saldo->ultima_entrada = $solicitacao->cd_solicitacao;
                     $saldo->usuario_entrada = auth()->user()->cd_usuario;
                     $saldo->dt_mov_entrada = now();
                     $saldo->cd_usuario = auth()->user()->cd_usuario;
                     $saldo->updated_at = now();
                     $saldo->save();

                    EstoqueMov::create([
                        'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                        'cd_movimento' => $solicitacao->cd_solicitacao,
                        'tp_movimento' => 'saida',
                        'movimento' => 'entrada',
                        'cd_estoque' => $solicitacao->entrada->cd_estoque,
                        'cd_produto' => $solicitacao['cd_produto'],
                        'cd_unidade' => $solicitacao['cd_unidade'],
                        'cd_lote_produto' => $solicitacao['cd_lote_produto'] ?? null,
                        'qtde' => $solicitacao['qtde'],
                        'cd_usuario' => auth()->user()->cd_usuario,
                        'created_at' => now(),
                    ]);

                    $solicitacao->delete();

                }

                $msg = 'Entrada excluída com sucesso!';

            }
            if($tipo == 'delete_solicitacao') {
                $produtos = SolicitacaoEntradaProduto::where('cd_solicitacao', $solicitacao)
                ->with('entrada')->get();
                foreach($produtos as $produto) {
                    $saldo = EstoqueSaldo::where('cd_produto', $produto['cd_produto'])
                        ->where('cd_unidade', $produto['cd_unidade'])
                        ->where('cd_lote_produto', $produto['cd_lote_produto'] ?? null)
                        ->where('cd_estoque', $produto->entrada->cd_estoque)
                        ->first();

                    if(($saldo->qtde ?? 0) < $produto['qtde']){
                        DB::rollBack();
                        return [false, 'Não é possível excluir a entrada, pois a quantidade em estoque é menor que a quantidade da entrada.'];
                    }else{
                         $saldo->qtde -= $produto['qtde'];
                         $saldo->ultima_entrada = $produto->cd_solicitacao;
                         $saldo->usuario_entrada = auth()->user()->nm_usuario;
                         $saldo->dt_mov_entrada = now();
                         $saldo->cd_usuario = auth()->user()->cd_usuario;
                         $saldo->updated_at = now();
                         $saldo->save();

                        EstoqueMov::create([
                            'cd_estoque_saldo' => $saldo->cd_estoque_saldo,
                            'cd_movimento' => $produto->cd_solicitacao,
                            'tp_movimento' => 'saida',
                            'movimento' => 'entrada',
                            'cd_estoque' => $produto->entrada->cd_estoque,
                            'cd_produto' => $produto['cd_produto'],
                            'cd_unidade' => $produto['cd_unidade'],
                            'cd_lote_produto' => $produto['cd_lote_produto'] ?? null,
                            'qtde' => $produto['qtde'],
                            'valor' => $produto['valor'],
                            'tipo_movimento' => 'S',
                            'cd_usuario' => auth()->user()->cd_usuario,
                            'created_at' => now(),
                        ]);
                    }
                }
                SolicitacaoEntradaProduto::where('cd_solicitacao', $solicitacao)->delete();
                SolicitacaoEntrada::where('cd_solicitacao', $solicitacao)->delete();
                $msg = 'Entrada excluída com sucesso!';

            }
            DB::commit();
            return [true, $msg ?? 'Operação realizada com sucesso!'];
        }
        catch (\Exception $e) {
            DB::rollBack();
            return [false, $e->getMessage()];
        }
    }

    public function edit(SolicitacaoEntrada $entrada)
    {
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $produtos = Produto::where('sn_ativo', 'S')->orderBy('nm_produto')->get();
        $fornecedores = Fornecedor::where('sn_ativo', 'S')->orderBy('nm_fornecedor')->whereIn('tp_cadastro',['A','F'])->get();
        $tipos = TipoDocumento::where('sn_ativo', 'S')->orderBy('nm_tipo_doc')->get();
        $lotes = ProdutoLote::orderBy('nm_lote')->get();
        $unidades = ProdutoUnidade::orderBy('nm_unidade')->where('sn_ativo', 'S')->get();
        $entrada->load('entradaProdutos.unidadeProduto');
        return view(
            'rpclinica.estoqueEntrada.edit',
            compact('estoques', 'produtos', 'fornecedores', 'tipos', 'lotes', 'unidades', 'entrada')
        );
    }

    public function update(Request $request, SolicitacaoEntrada $entrada)
    {
        $validated = $request->validate([
            'data_emissao' => 'required|string|date_format:Y-m-d',
            'data_entrada' => 'required|string|date_format:Y-m-d',
            'estoque' => 'required|integer|exists:estoque,cd_estoque',
            'tipo_documento' => 'required|integer|exists:tipo_documento,cd_tipo_doc',
            'ordem_compras' => 'required',
            'numero_documento' => 'required',
            'fornecedor' => 'required|integer|exists:fornecedor,cd_fornecedor',
            'produtos' => 'sometimes|array|min:1',
            'produtos.*.cd_produto' => 'required|integer|exists:produto,cd_produto',
            'produtos.*.cd_unidade' => 'required|integer|exists:produto_unidade,cd_produto_unid',
            'produtos.*.cd_lote_produto' => 'sometimes|nullable|integer|exists:produto_lote,cd_lote',
            'produtos.*.qtde' => 'required',
            'produtos.*.valor' => 'required',
        ]);

            $result = $this->entrada($request,'update', $entrada);
            if($result[0]){
                return redirect()->route('estoque.entrada.listar')->with('success', $result[1]);
            } else {
                return back()->withErrors(['error' => $result[1]])->withInput();
            }


    }

    public function destroy(SolicitacaoEntrada $entrada)
    {
        try {
            $result = $this->entrada(new Request(), 'delete_solicitacao', $entrada->cd_solicitacao);

            if($result[0]) {
                   return response()->json(['success' => true, 'message' => $result[1] ?? 'Entrada excluída com sucesso!']);
            } else {
                return response()->json(['message' => $result[1] ?? 'Erro ao excluir a entrada. Tente novamente mais tarde.'], 400);
            }

        } catch (\Exception $e) {
            return response()->json( $result[1] ?? 'Erro ao excluir a entrada. Tente novamente mais tarde.', 400);
        }
    }
}

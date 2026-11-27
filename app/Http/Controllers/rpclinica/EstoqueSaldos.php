<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoItens;
use App\Model\rpclinica\Classificacao;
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
use App\Model\rpclinica\SolicitacaoTransferencia;
use App\Model\rpclinica\SolicitacaoTransferenciaProd;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class EstoqueSaldos extends Controller
{


    public function pdf_img(Request $request)
    {
        $pdf='file:///C:/Users/renatoribeiro/Documents/Downloads/IMG_20260603_0001.pdf';



    }

    public function index(Request $request)
    {
        $unidade = ProdutoUnidade::where('sn_ativo', 'S')->orderBy('nm_unidade')->get();
        $classificacao = Classificacao::where('sn_ativo', 'S')->orderBy('nm_classificacao')->get();
        $produto = Produto::where('sn_ativo', 'S')->orderBy('nm_produto')->get();
        $estoques = Estoque::where('sn_ativo', 'S')->orderBy('nm_estoque')->get();
        $request['dti'] = $request['dti'] ?? date('Y-m-d', strtotime('-30 days'));
        $request['dtf'] = $request['dtf'] ?? date('Y-m-d');

        return view(
            'rpclinica.estoqueSaldos.listar',
            compact('unidade','classificacao', 'produto', 'estoques', 'request')
        );
    }

    public function jsonLista(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'estoque' => 'nullable|exists:estoque,cd_estoque',
            'produto' => 'nullable|exists:produto,cd_produto',
            'unidade' => 'nullable|exists:produto_unidade,cd_produto_unid',
            'lote' => 'nullable|exists:produto_lote,cd_lote',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        $itemsPerPage = ($request['itemsPerPage']) ? $request['itemsPerPage'] : 50;

        $query = EstoqueSaldo::with('estoque', 'produto','unidade','lote');



        if (!empty($request->estoque)) {
            $query = $query->where('cd_estoque', $request->estoque);
        }

        if (!empty($request->produto)) {
            $query = $query->where('cd_produto', $request->produto);
        }

        if (!empty($request->unidade)) {
            $query = $query->where('cd_unidade', $request->unidade);
        }

        if (!empty($request->lote)) {
            $query = $query->where('cd_lote_produto', $request->lote);
        }

        $query = $query->orderby("cd_estoque_saldo", "desc")
            ->paginate($itemsPerPage)->appends($request->query());

        return response()->json([
            'query' => $query
        ]);
    }

    public function movProdutos(Request $request, EstoqueSaldo $produto)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required',
            'dtf' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }
        $query = EstoqueMov::where('cd_estoque', $produto->cd_estoque)
            ->where('cd_produto', $produto->cd_produto)
            ->where('cd_unidade', $produto->cd_unidade);
            if($produto->cd_lote_produto){
                $query = $query->where('cd_lote_produto', $produto->cd_lote_produto);
            }
            $query = $query->where('cd_lote_produto', $produto->cd_lote_produto)
            ->whereRaw(" date(created_at) >= '{$request->dti}' ")
            ->whereRaw(" date(created_at) <= '{$request->dtf}' ")
            ->orderBy('created_at', 'desc')
            ->with('usuario')
            ->get();
        return response()->json(['query' => $query]);
    }
}

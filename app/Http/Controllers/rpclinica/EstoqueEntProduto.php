<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\SolicitacaoEntradaProduto;
use Exception;
use Illuminate\Http\Request;

class EstoqueEntProduto extends Controller
{
    public function destroy(Request $request, SolicitacaoEntradaProduto $entrada)
    {
        try {

            $estoque = new EstoqueEntrada();
            $result = $estoque->entrada($request, 'delete', $entrada);
            if($result[0]) {
                   return response()->json(['success' => true, 'message' => $result[1] ?? 'Entrada excluída com sucesso!']);
            } else {
                return response()->json(['message' => $result[1] ?? 'Erro ao excluir a entrada. Tente novamente mais tarde.'], 400);
            }




        } catch (Exception $e) {
            abort(500);
        }
    }
}

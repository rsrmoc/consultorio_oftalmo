<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\SolicitacaoSaidaProd;
use Illuminate\Http\Request;
use Exception;

class EstoqueSaidaProduto extends Controller
{
    public function destroy(Request $request, SolicitacaoSaidaProd $saida)
    {
        try {

            $estoque = new EstoqueSaida();
            $result = $estoque->saida($request, 'delete', $saida);
            if($result[0]) {
                return response()->json(['success' => true, 'message' => $result[1] ?? 'Saída excluída com sucesso!']);
            } else {
                return response()->json(['message' => $result[1] ?? 'Erro ao excluir a saída. Tente novamente mais tarde.'], 400);
            }

        } catch (Exception $e) {
            abort(500);
        }
    }
}

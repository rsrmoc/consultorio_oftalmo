<?php


namespace App\Http\Controllers\app_rpclinic;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\EscalaRepasse;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Producao extends Controller
{

    public function index(Request $request)
    {
        return view('app_rpclinic.producao.inicial');
    }

    public function getProducoes(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'cd_profissional' => 'required|integer',
                'data' => 'required|date_format:Y-m-d',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $cd_profissional = $request->cd_profissional;
            $data = $request->data;
            
            // Extrai o mês e ano da data
            $month = date('m', strtotime($data));
            $year = date('Y', strtotime($data));

            // Busca as produções (repasses) do profissional no mês/ano selecionado
            $producoes = EscalaRepasse::where('cd_profissional', $cd_profissional)
                ->whereYear('dt_repasse', $year)
                ->whereMonth('dt_repasse', $month)
                ->with(['profissional', 'usuario', 'usuario_app', 'tab_escala_medica.localidade'])
                ->withCount('tab_escala_medica as qtde_escalas')
                ->selectRaw("escala_repasse.*, 
                    date_format(dt_repasse,'%m/%Y') as data, 
                    date_format(created_at,'%d/%m/%Y %H:%i') as data_cadastro,
                    date_format(app_confirmacao_dt,'%d/%m/%Y %H:%i') as data_confirmacao,
                    date_format(dt_previsao,'%d/%m/%Y') as data_previsao,
                    date_format(dt_pagamento,'%d/%m/%Y') as data_pagamento,
                    (SELECT COALESCE(SUM(qtde_final), 0) FROM escala_medica WHERE escala_medica.cd_repasse = escala_repasse.cd_repasse) as qtde_pacientes")
                ->orderBy('dt_repasse', 'desc')
                ->get();
             
            return response()->json([
                'success' => true,
                'producoes' => $producoes 
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar produções: ' . $e->getMessage()
            ], 500);
        }
    }

    public function confirmarRepasse(Request $request)
    {
        try {
            // Validação
            $validator = Validator::make($request->all(), [
                'cd_repasse' => 'required|integer'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Buscar o repasse
            $repasse = EscalaRepasse::find($request->cd_repasse);

            if (!$repasse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Repasse não encontrado'
                ], 404);
            }

            // Verificar se o repasse está aberto
            if (strtolower($repasse->situacao) !== 'aberta') {
                return response()->json([
                    'success' => false,
                    'message' => 'Apenas repasses com situação "Aberta" podem ser confirmados'
                ], 400);
            }

            // Atualizar situação para Confirmado
            $repasse->situacao = 'Fechada';
            $repasse->app_confirmacao_user =  auth()->guard('rpclinica')->user()->cd_usuario;
            $repasse->app_confirmacao_dt = now();
            $repasse->save();

            return response()->json([
                'success' => true,
                'message' => 'Repasse confirmado com sucesso'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao confirmar repasse: ' . $e->getMessage()
            ], 500);
        }
    }

 
}

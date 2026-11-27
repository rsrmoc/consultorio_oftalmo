<?php


namespace App\Http\Controllers\app_rpclinic;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agendamento as RpclinicaAgendamento;
use App\Model\rpclinica\EscalaMedica;
use App\Model\rpclinica\EscalaProcedimentos;
use App\Model\rpclinica\EscalaTipo;
use App\Model\rpclinica\Especialidade;
use App\Model\rpclinica\Procedimento;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Model\rpclinica\Profissional;

class EscalaLocalidade extends Controller
{

    public function index(Request $request)
    {
        $userLocalidade = auth()->guard('rpclinica')->user()->localidade ?? null;
        $cd_localidade = $request->input('cd_localidade', $userLocalidade);
        return view('app_rpclinic.escala-localidade.tela', compact('cd_localidade'));
    }

    public function escalas(Request $request)
    {
        $request->validate([
            'data' => 'required|string|date_format:Y-m-d'
        ]);
        $visualizaTodos = appVisualizarTodos();

        $agendamentos = EscalaMedica::with('localidade', 'especialidade', 'tipo_escala', 'profissional');
        if($visualizaTodos=='N'){
            $agendamentos = $agendamentos->whereRaw("cd_escala_localidade in (".auth()->guard('rpclinica')->user()->localidade.")");
        }
        $agendamentos = $agendamentos->whereDate('dt_escala', $request->data)
            ->selectRaw("escala_medica.*, date_format(dt_escala, '%d/%m/%Y') data_agenda,
                date_format(hr_inicial, '%H:%i') hr_inicial,
                date_format(hr_final, '%H:%i') hr_final
            ")
            ->orderBy("cd_escala_localidade")
            ->get();

        return response()->json(['agendamentos' => $agendamentos]);
    }

    public function getDatesWithEvents(Request $request)
    {
        $request->validate([
            'month' => 'required|integer',
            'year' => 'required|integer',
            'tipo' => 'nullable|string' // Novo parâmetro opcional
        ]);

        // MODO PADRÃO (AGENDAMENTOS): Busca dias com agendamentos
        $visualizaTodos = appVisualizarTodos();
        $dates = EscalaMedica::whereMonth('dt_escala', $request->month + 1);
        if($visualizaTodos=='N'){
            $dates = $dates->whereRaw("cd_escala_localidade in (".auth()->guard('rpclinica')->user()->localidade.")");
        }
        $dates = $dates->whereYear('dt_escala', $request->year)

            ->selectRaw('distinct date(dt_escala) as date')
            ->pluck('date');
        return response()->json(['dates' => $dates]);
    }

    public function confirmarQtde(Request $request)
    {

        try {
            $request->validate([
                'cd_escala_medica' => 'required|integer',
                'qtde_confirmada' => 'required|integer|min:0',
                'obs' => 'nullable|string|max:1024'
            ]);

            $escala = EscalaMedica::findOrFail($request->cd_escala_medica);

            // Atualizar quantidade confirmada
            $escala->obs_localidade = $request->obs;
            $escala->qtde_localidade = $request->qtde_confirmada;
            $escala->user_qtde_local = auth()->guard('rpclinica')->user()->cd_usuario ?? null;
            $escala->dt_qtde_local = now();
            $escala->save();

            return response()->json([
                'success' => true,
                'message' => 'Quantidade confirmada com sucesso',
                'escala' => $escala
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao confirmar quantidade: ' . $e->getMessage()
            ], 500);
        }
    }

    public function xls(Request $request)
    {

        try {

            $request->validate([
                'mes' => 'required|integer',
                'ano' => 'required|integer'
            ]);

            $mes = $request['mes'];
            $ano = $request['ano'];
            $localidade = auth()->guard('rpclinica')->user()->localidade;
            $visualizaTodos = appVisualizarTodos();
            $request['query'] = EscalaMedica::GetEscalasMedicas($request)
                ->whereRaw("date(dt_escala) like '" . $ano . "-" . str_pad($mes, 2, '0', STR_PAD_LEFT) . "%'");
            if($visualizaTodos=='N'){
                $request['query'] = $request['query'] ->whereRaw("cd_escala_localidade in (".$localidade.")");
            }
            $request['query'] = $request['query'] ->selectRaw("escala_medica.*")
                ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();

            return view('rpclinica.escalas_medica.xls_mapa', compact('request'));
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar XLS: ' . $e->getMessage()
            ], 500);
        }
    }

    public function tela_xls(Request $request)
    {
        $especialidades = Especialidade::where('sn_ativo','S')->orderBy('nm_especialidade')->get();
        $tipo = EscalaTipo::where('sn_ativo','S')->orderBy('nm_tipo_escala')->get();

        return view('app_rpclinic.escala-localidade.tela-xls', compact('especialidades', 'tipo'));
    }


    public function gerar_xls(Request $request)
    {

        try {

            $request->validate([
                'dti' => 'required|date',
                'dtf' => 'required|date'
            ]);

            $localidade = auth()->guard('rpclinica')->user()->localidade;
            $visualizaTodos = appVisualizarTodos();
            $request['query'] = EscalaMedica::GetEscalasMedicas($request);
            if($visualizaTodos=='N'){
                $request['query'] = $request['query'] ->whereRaw("cd_escala_localidade in (".$localidade.")");
            }
            $request['query'] = $request['query'] ->selectRaw("escala_medica.*")
                ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();

            return view('rpclinica.escalas_medica.xls_mapa', compact('request'));

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar XLS: ' . $e->getMessage()
            ], 500);
        }
    }

}

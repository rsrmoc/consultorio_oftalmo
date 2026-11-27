<?php

namespace App\Http\Controllers\app_rpclinic;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agenda;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\EscalaMedica;
use App\Model\rpclinica\EscalaRepasse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Indicadores extends Controller
{

    public function index(Request $request)
    {
        // Recebe mês e ano do filtro ou usa o mês/ano atual
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        $Data = $ano . '-' . $mes;
        
        // Pega profissional logado
        $user = auth()->guard('rpclinica')->user();
        $cdProfissional = $user->cd_profissional ?? 0;

   
 
        $pizzaQuery = EscalaMedica::selectRaw('escala_localidade.nm_localidade as label,count(*) as value' )
            ->join('escala_localidade', 'escala_localidade.cd_escala_localidade', '=', 'escala_medica.cd_escala_localidade')
            ->where('escala_medica.cd_profissional', $cdProfissional)
            ->whereRaw("escala_medica.dt_escala like '".$Data."%'")  
            ->groupBy('escala_localidade.nm_localidade')
            ->orderByRaw('2 desc')
            ->limit(10) // Top 10 convenios
            ->get(); 
        $pizzaLabels = $pizzaQuery->pluck('label');
        $pizzaSeries = $pizzaQuery->pluck('value'); 
        // Se vazia, envia flag para o front não bugar ou mostra vazio
        $hasDataPizza = $pizzaQuery->isNotEmpty();

        $pizzaQueryPessoa = EscalaMedica::selectRaw('escala_localidade.nm_localidade as label,sum(qtde_final) as value' )
            ->join('escala_localidade', 'escala_localidade.cd_escala_localidade', '=', 'escala_medica.cd_escala_localidade')
            ->where('escala_medica.cd_profissional', $cdProfissional)
            ->whereRaw("escala_medica.dt_escala like '".$Data."%'")  
            ->groupBy('escala_localidade.nm_localidade')
            ->orderByRaw('2 desc')
            ->limit(10) // Top 10 convenios
            ->get(); 
        $pizzaLabelsPessoa = $pizzaQueryPessoa->pluck('label');
        $pizzaSeriesPessoa = $pizzaQueryPessoa->pluck('value'); 
        // Se vazia, envia flag para o front não bugar ou mostra vazio
        $hasDataPizzaPessoa = $pizzaQueryPessoa->isNotEmpty();
  
        $pizzaSituacao = EscalaMedica::selectRaw('situacao as label,count(*) as value' ) 
            ->where('escala_medica.cd_profissional', $cdProfissional)
            ->whereRaw("escala_medica.dt_escala like '".$Data."%'")  
            ->groupBy('escala_medica.situacao')
            ->orderByRaw('2 desc')
            ->limit(10) // Top 10 convenios
            ->get(); 
        $pizzaSituacaoLabels = $pizzaSituacao->pluck('label');
        $pizzaSituacaoSeries = $pizzaSituacao->pluck('value');
        // Se vazia, envia flag para o front não bugar ou mostra vazio
        $hasDataPizzaSituacao = $pizzaSituacao->isNotEmpty();

        // Gráfico de Pizza: Valor de Repasse por Situação
        $pizzaRepasse = EscalaRepasse::selectRaw('situacao as label, SUM(vl_repasse) as value')
            ->where('cd_profissional', $cdProfissional)
            ->whereRaw("dt_repasse like '".$Data."%'")
            ->groupBy('situacao')
            ->orderByRaw('2 desc')
            ->get();
        $pizzaRepasseLabels = $pizzaRepasse->pluck('label');
        $pizzaRepasseSeries = $pizzaRepasse->pluck('value');
        $hasDataPizzaRepasse = $pizzaRepasse->isNotEmpty();

        // Gráfico de Colunas: Histórico de Repasses Pagos (Últimos 6 Meses)
        $historicoRepasse = EscalaRepasse::selectRaw("DATE_FORMAT(dt_repasse, '%Y-%m') as mes, SUM(vl_repasse) as valor")
            ->where('cd_profissional', $cdProfissional)
            ->where('situacao', 'Paga')
            ->whereRaw("dt_repasse >= DATE_SUB('".$Data."-01', INTERVAL 5 MONTH)")
            ->whereRaw("DATE_FORMAT(dt_repasse, '%Y-%m') <= '".$Data."'")
            ->groupBy('mes')
            ->orderBy('mes', 'asc')
            ->get(); 
        // Criar array com os últimos 6 meses
        $mesesCompletos = [];
        $valoresCompletos = [];
        $dataInicio = \Carbon\Carbon::createFromFormat('Y-m', $Data)->subMonths(5);
        
        for ($i = 0; $i < 6; $i++) {
            $mesAtual = $dataInicio->copy()->addMonths($i);
            $mesFormatado = $mesAtual->format('Y-m');
            $mesLabel = $mesAtual->locale('pt_BR')->isoFormat('MMM/YYYY');
            
            // Procurar o valor correspondente nos dados reais
            $valorEncontrado = $historicoRepasse->firstWhere('mes', $mesFormatado);
            
            $mesesCompletos[] = $mesLabel;
            $valoresCompletos[] = $valorEncontrado ? $valorEncontrado->valor : 0;
        }
        
        $historicoRepasseMeses = collect($mesesCompletos);
        $historicoRepasseValores = collect($valoresCompletos);
        $hasDataHistoricoRepasse = true; // Sempre mostrar o gráfico com os 6 meses

 


        return view('app_rpclinic.indicadores.telas', compact( 'Data', 'pizzaLabels', 'pizzaSeries', 'pizzaLabelsPessoa', 'pizzaSeriesPessoa', 'pizzaSituacaoLabels', 'pizzaSituacaoSeries', 'pizzaRepasseLabels', 'pizzaRepasseSeries', 'historicoRepasseMeses', 'historicoRepasseValores', 'hasDataPizza', 'hasDataPizzaPessoa', 'hasDataPizzaSituacao', 'hasDataPizzaRepasse', 'hasDataHistoricoRepasse'));
    }

    public function agendamentos(Request $request) {
        $request->validate([
            'cd_profissional' => 'required|integer',
            'data' => 'required|string|date_format:Y-m-d'
        ]);

        $agendamentos = Agendamento::with('paciente', 'especialidade', 'tipo_atend', 'profissional')
            ->where('cd_profissional', $request->cd_profissional)
            ->whereDate('dt_agenda', $request->data)
            ->selectRaw("agendamento.*, date_format(agendamento.dt_agenda, '%d/%m/%Y') data_agenda")
            ->get();

        return response()->json(['agendamentos' => $agendamentos]);
    }

    public function consultorio(Request $request)
    {
        // Recebe mês e ano do filtro ou usa o mês/ano atual
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        $Data = $ano . '-' . $mes;
        
        // Pega profissional logado
        $user = auth()->guard('rpclinica')->user();
        $cdProfissional = $user->cd_profissional ?? 0;

   
 
        $pizzaQuery = Agendamento::selectRaw('convenio.nm_convenio as label,count(*) as value' )
            ->join('convenio', 'agendamento.cd_convenio', '=', 'convenio.cd_convenio')
            ->where('agendamento.cd_profissional', $cdProfissional)
            ->whereRaw("agendamento.dt_agenda like '".$Data."%'")  
            ->groupBy('convenio.nm_convenio')
            ->orderByRaw('2 desc')
            ->limit(10) // Top 10 convenios
            ->get(); 
        $pizzaLabels = $pizzaQuery->pluck('label');
        $pizzaSeries = $pizzaQuery->pluck('value'); 
        // Se vazia, envia flag para o front não bugar ou mostra vazio
        $hasDataPizza = $pizzaQuery->isNotEmpty();
     
        $pizzaQueryPessoa = Agendamento::selectRaw('tipo_atendimento.nm_tipo_atendimento as label,count(*) as value' )
            ->join('tipo_atendimento', 'agendamento.tipo', '=', 'tipo_atendimento.cd_tipo_atendimento')
            ->where('agendamento.cd_profissional', $cdProfissional)
            ->whereRaw("agendamento.dt_agenda like '".$Data."%'")  
            ->groupBy('tipo_atendimento.nm_tipo_atendimento')
            ->orderByRaw('2 desc')
            ->limit(10) // Top 10 convenios
            ->get(); 
        $pizzaLabelsPessoa = $pizzaQueryPessoa->pluck('label');
        $pizzaSeriesPessoa = $pizzaQueryPessoa->pluck('value'); 
        // Se vazia, envia flag para o front não bugar ou mostra vazio
        $hasDataPizzaPessoa = $pizzaQueryPessoa->isNotEmpty();

        $pizzaSituacao = Agendamento::selectRaw('situacao as label,count(*) as value' ) 
            ->where('agendamento.cd_profissional', $cdProfissional)
            ->whereRaw("agendamento.dt_agenda like '".$Data."%'")  
            ->groupBy('agendamento.situacao')
            ->orderByRaw('2 desc')
            ->limit(10) // Top 10 convenios
            ->get(); 
        $pizzaSituacaoLabels = $pizzaSituacao->pluck('label');
        $pizzaSituacaoSeries = $pizzaSituacao->pluck('value');
        // Se vazia, envia flag para o front não bugar ou mostra vazio
        $hasDataPizzaSituacao = $pizzaSituacao->isNotEmpty();

        // Gráfico de Pizza: Valor de Repasse por Situação
        $pizzaRepasse = EscalaRepasse::selectRaw('situacao as label, SUM(vl_repasse) as value')
            ->where('cd_profissional', $cdProfissional)
            ->whereRaw("dt_repasse like '".$Data."%'")
            ->groupBy('situacao')
            ->orderByRaw('2 desc')
            ->get();
        $pizzaRepasseLabels = $pizzaRepasse->pluck('label');
        $pizzaRepasseSeries = $pizzaRepasse->pluck('value');
        $hasDataPizzaRepasse = $pizzaRepasse->isNotEmpty();

 
 

        return view('app_rpclinic.indicadores.telas_consultorio', compact( 'Data', 'pizzaLabels', 'pizzaSeries', 'pizzaLabelsPessoa', 'pizzaSeriesPessoa', 'pizzaSituacaoLabels', 'pizzaSituacaoSeries', 'pizzaRepasseLabels', 'pizzaRepasseSeries', 'hasDataPizza', 'hasDataPizzaPessoa', 'hasDataPizzaSituacao', 'hasDataPizzaRepasse'));
    }
}

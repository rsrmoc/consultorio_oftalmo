<?php


namespace App\Http\Controllers\app_rpclinic;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\rpclinica\procedimento\ProcedimentosRequest;
use App\Model\rpclinica\Agenda;
use App\Model\rpclinica\AgendaEscala;
use App\Model\rpclinica\AgendaEscalaHorario;
use App\Model\rpclinica\Agendamento as RpclinicaAgendamento;
use App\Model\rpclinica\AgendamentoExterno as RpclinicaAgendamentoExterno;
use App\Model\rpclinica\Classificacao;
use App\Model\rpclinica\Convenio;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\Procedimento;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Model\rpclinica\Profissional;

class AgendamentoExterno extends Controller
{



    public function index(Request $request)
    {

        $agendas = Agenda::where('sn_agenda_externa','S')->where('sn_ativo','S')
        ->selectRaw("cd_agenda, nm_agenda, cd_profissional")
        ->orderBy('nm_agenda')
        ->get();
        $convenios = Convenio::where('sn_ativo', 'S')->where('sn_agenda_externa','S')
        ->orderBy('nm_convenio')->get();

        return view('app_rpclinic.agendamento_externo.inicial', compact('agendas', 'convenios'));
    }

    public function json_calendarios(Request $request) {

            $request->validate([
                'cd_agenda' => 'nullable|integer',
                'month' => 'required|integer',
                'year' => 'required|integer'
            ]);

            if($request->cd_agenda) {
                $dti= date('Y-m-d', strtotime($request->year.'-'.str_pad($request->month, 2, '0', STR_PAD_LEFT).'-01'));
                $dtf = date('Y-m-t', strtotime($request->year.'-'.str_pad($request->month, 2, '0', STR_PAD_LEFT).'-01'));
                $dates = HelperHorariosDisponiveis($dti, $dtf, $request->cd_agenda, 'D');
            }else{
                $dates = [];
            }

            return response()->json(['dates' => $dates]);

    }

    public function json_horarios(Request $request) {

        $request->validate([
            'cd_agenda' => 'nullable|integer',
            'dti' => 'required|string|date_format:Y-m-d',
            'dtf' => 'required|string|date_format:Y-m-d'
        ]);

        if($request->cd_agenda) {
            $agendamentos = HelperHorariosDisponiveis($request['dti'], $request['dtf'], $request->cd_agenda, 'U');
        }else{
            $agendamentos = [];
        }

        return response()->json(['agendamentos' => $agendamentos]);
    }

    public function agendamentos(Request $request) {
        $request->validate([
            'cd_agenda' => 'nullable|integer',
            'data' => 'required|string|date_format:Y-m-d'
        ]);

        $agendamentos = RpclinicaAgendamento::with('paciente', 'especialidade', 'tipo_atend', 'profissional','convenio','tab_situacao')
            ->where('cd_agenda', $request->cd_agenda)
            ->whereDate('dt_agenda', $request->data)
            ->selectRaw("agendamento.*, date_format(agendamento.dt_agenda, '%d/%m/%Y') data_agenda")
            ->get();

        return response()->json(['agendamentos' => $agendamentos]);
    }

    public function ShowAgendamentoAvanc(Request $request)
    {

        $request->validate([
            'cd_agenda' => 'nullable|integer',
            'dti' => 'required|string|date_format:Y-m-d',
            'dtf' => 'required|string|date_format:Y-m-d'
        ]);

        if(!$request->cd_agenda) {
            return response()->json([]);
        }

        $escalas = AgendaEscala::where('agenda_escala.sn_ativo','S')
        ->selectRaw("agenda.cd_agenda,nm_agenda,agenda_escala.intervalo,agenda_escala.nm_intervalo,agenda_escala.nr_dia,agenda_escala.cd_escala_agenda,
        agenda_escala.cd_dia,agenda_escala.cd_dia, case when nr_dia = 1 then 'Segunda-Feira' when nr_dia = 2 then 'Terça-Feira' when nr_dia = 3 then 'Quarta-Feira'
        when nr_dia = 4 then 'Quinta-Feira' when nr_dia = 5 then 'Sexta-Feira' when nr_dia = 6 then 'Sabado' when nr_dia = 7 then 'Domingo' else 'Não Encontrado' end nm_dia,
        time_format(agenda_escala.hr_inicial,'%H:%i') hi, time_format(agenda_escala.hr_final,'%H:%i') hf ")
        ->join('agenda','agenda.cd_agenda','agenda_escala.cd_agenda')
        ->where('agenda.cd_agenda',$request['cd_agenda'])
        ->with(['escala_horarios'])->get();


        foreach($escalas as $linha){
            $dia = $linha->nr_dia;
            $agenda = $linha->cd_agenda;
            $hr = null;

            foreach($linha->escala_horarios as $horarios){
                $hr[] = array(
                    'cd_agenda_escala_horario' => $horarios->cd_agenda_escala_horario,
                    'cd_horario' => $horarios->cd_horario
                );
            }

            $array_lista[$dia][$agenda]=array(
                'cd_escala_agenda'=>$linha->cd_escala_agenda,
                'cd_agenda'=>$linha->cd_agenda,
                'nm_agenda'=>$linha->nm_agenda,
                'cd_dia'=>$linha->cd_dia,
                'nr_dia'=>$linha->nr_dia,
                'intervalo'=>$linha->intervalo,
                'nm_intervalo'=>$linha->nm_intervalo,
                'nm_dia'=>$linha->nm_dia,
                'hi'=>$linha->hi,
                'hf'=>$linha->hf,
                'horarios'=>$hr,
            );

        }

        $di =  strtotime($request['dti']);
        $df = strtotime($request['dtf']);
        if($di<=$df){
            $ArrayDias[]=date('Y-m-d',$di);
            while($di<$df){
                $di = strtotime('@'.$di.'+ 1 day');
                $ArrayDias[]=date('Y-m-d',$di);
            }
        }

        $Array = null;
        $ArraydoDia = null;
        foreach($ArrayDias as $Dia){
            $NrDia = date('w', strtotime($Dia));
            $DataDia = date('d/m/Y', strtotime($Dia));


            if(isset($array_lista[$NrDia])){

                $ArraydaAgenda = null;
                foreach($array_lista[$NrDia] as $agendas){

                    $cd_escala_agenda = $agendas['cd_escala_agenda'];
                    $cd_agenda = $agendas['cd_agenda'];
                    $nm_agenda = $agendas['nm_agenda'];
                    $cd_dia = $agendas['cd_dia'];
                    $nr_dia = $agendas['nr_dia'];
                    $intervalo = $agendas['intervalo'];
                    $nm_dia = $agendas['nm_dia'];
                    $hi = $agendas['hi'];
                    $hf = $agendas['hf'];
                    $nm_intervalo = $agendas['nm_intervalo'];
                    $Horarios = ($agendas['horarios']) ? (array)$agendas['horarios'] : [];
                    $ArraydoHorario=null;
                    foreach($Horarios as $DadosHorarios ){

                        $cd_agenda_escala_horario = $DadosHorarios['cd_agenda_escala_horario'];
                        $cd_horario = $DadosHorarios['cd_horario'];


                        $agendamento = RpclinicaAgendamento::where("dt_agenda",$Dia)
                        ->where('cd_agenda',$cd_agenda)
                        ->where('cd_escala',$cd_escala_agenda)
                        ->where('dia_semana',$NrDia)
                        ->where('sn_atend_avulso','N')
                        ->whereRaw(" TIME_FORMAT(hr_agenda, '%H:%i') = '".$cd_horario."'")->first();
                        $Visualizar = 'S';
                        if(isset($agendamento->cd_agendamento)){
                            $Visualizar = 'N';
                        }
                        if($Dia<date('Y-m-d')){
                            $Visualizar = 'N';
                        }

                        if($Visualizar == 'S'){

                            $horaNova = strtotime("$cd_horario + ".$intervalo." minutes");
                            $horaNovaFormatada = date("H:i",$horaNova);

                            $ArraydoHorario[]=  array(
                                    "tp"=> 2,
                                    "Tipo"=>  'LI',
                                    "cd_horario"=>$cd_agenda_escala_horario,
                                    "description"=> $nm_agenda,
                                    "encaixe"=> '',
                                    "especialidade" =>   null,
                                    "local" =>  null,
                                    "convenio" =>   null,
                                    "id"=>   null,
                                    "start"=> (trim($Dia)." ".trim($cd_horario)),
                                    "dt_start"=> (trim($DataDia)." ".trim($cd_horario)),
                                    "hr_start"=> trim($cd_horario),
                                    "nm_horario"=> trim($cd_horario),
                                    "data_start"=> trim($Dia),
                                    "nm_profissional"=>   null,
                                    "end"=> trim($Dia)." ".trim($horaNovaFormatada),
                                    "dt_end"=> (trim($DataDia)." ".trim($horaNovaFormatada)),
                                    "data_end"=> trim($Dia),
                                    "hr_end"=> trim($horaNovaFormatada),
                                    "resourceId"=> $cd_agenda,
                                    "resource"=> $cd_agenda,
                                    "nm_resource"=> $nm_agenda,
                                    "escala"=> $cd_escala_agenda,
                                    "escalaIntervalo"=> $intervalo,
                                    "intervalo"=> $intervalo,
                                    "escalaNmIntervalo"=> $nm_intervalo,
                                    "nm_intervalo"=> $nm_intervalo,
                                    "title"=> null,
                                    "cd_dia"=> $nr_dia,
                                    "titulo"=>  'livre',
                                    "className"=> 'event-livre',
                                    "icone"=> null,
                                    "nm_paciente"=>  null,
                                    "dt_nasc"=> null,
                                    "situacao"=>  'livre',
                                    "usuario_geracao"=> "",
                                    "rendering"=> null,
                                    "backgroundColor"=> null,
                                    "obs"=> ""
                            );

                        }

                    }
                        if($ArraydoHorario){
                            $TituloAgenda = '<i class="fa fa-calendar"></i>&nbsp;&nbsp;&nbsp;&nbsp;'. ucwords(mb_strtolower($nm_agenda)).' &nbsp;&nbsp; [ [ '.$hi.' - '.$hf.' ] ] &nbsp;&nbsp;'.substr($nm_intervalo,0,5);
                            $ArraydaAgenda[]=array(
                                'cd_agenda'=>$cd_agenda,
                                'nm_agenda'=>$nm_agenda,
                                'hi'=>$hi,
                                'hf'=>$hf,
                                'class'=>'',
                                'titulo_agenda'=>$TituloAgenda,
                                'nm_intervalo'=>substr($nm_intervalo,0,5),
                                'horarios'=>$ArraydoHorario
                            );
                        }


                }
                $Titulo = '<i class="fa fa-sign-out"></i>&nbsp;&nbsp;&nbsp;&nbsp;'.$DataDia.' &nbsp;&nbsp;&nbsp; [ [ '.$nm_dia.' ] ]';
                $ArraydoDia[]=array(
                    'data'=>$DataDia,
                    'nm_dia'=>$nm_dia,
                    'titulo'=>$Titulo,
                    'agendas'=>$ArraydaAgenda
                );

            }

        }

        return response()->json($ArraydoDia);

    }

    public function store(Request $request)
    {

        $request->validate([
            'cd_agenda' => 'nullable|integer',
            'dti' => 'nullable|string|date_format:Y-m-d',
            'dtf' => 'nullable|string|date_format:Y-m-d'
        ]);



        try {


            $Agenda = RpclinicaAgendamentoExterno::create([
                'cd_agenda' => $request->agenda,
                'dt_agenda' => $request->data,
                'cd_agenda_hora' => $request->hora,
                'cd_convenio' => $request->convenio,
                'nm_paciente' => $request->nome,
                'dt_nasc' => $request->dt_nasc,
                'cpf' => $request->cpf,
                'fone_contato' => $request->celular,
                'situacao' => 'aberta'
            ]);
            if($Agenda->cd_agendamento_externo) {
                if($request->hasFile('foto_carteira')) {
                    $image = $request->foto_carteira;
                    $empresa = Empresa::first();
                    $path = $image->store($empresa->storage_file."/agendamento_externo/".$Agenda->cd_agendamento_externo,'s3');
                    $Agenda->foto_carteira = $path;
                    $Agenda->foto_extensao = $image->getClientOriginalExtension();
                    $Agenda->save();
                }

            }


         return response()->json(['documentos' => $Agenda]);

        }
        catch(Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }


}

<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;

use App\Model\rpclinica\AgendamentoSituacao;
use App\Model\rpclinica\Convenio;
use App\Model\rpclinica\LocalAtendimento;
use App\Model\rpclinica\Profissional;
use App\Model\rpclinica\TipoAtendimento;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\EscalaDisponibilidade;
use App\Model\rpclinica\EscalaLocalidade;
use App\Model\rpclinica\EscalaMedica;
use App\Model\rpclinica\EscalaTipo;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Facades\DB;
use App\Bibliotecas\ApiWaMe;
use App\Bibliotecas\EnvioEmail;
use App\Model\rpclinica\EscalaConfig;
use App\Model\rpclinica\EscalaSend;
use App\Model\rpclinica\EscalaWhats;
use App\Model\rpclinica\Especialidade;
use App\Model\rpclinica\Procedimento;
use App\Model\rpclinica\EscalaProcedimentos;

class EscalasMedica extends Controller
{

    public function index(Request $request)
    {




            $parametros['agenda'] = [];

            $parametros['getProfissionais'] = Profissional::where('sn_ativo','S')->orderBy('nm_profissional')->get();
            $parametros['profissionais'] = Profissional::where('sn_ativo','S')->where('sn_escala_medica','S')->orderBy('nm_profissional')->get();
            $parametros['localidade'] = EscalaLocalidade::where('sn_ativo','S')->orderBy('nm_localidade')->get();
            $parametros['tipo_escala'] = EscalaTipo::where('sn_ativo','S')->orderBy('nm_tipo_escala')->get();
            $parametros['especialidades'] = Especialidade::where('sn_ativo','S')->orderBy('nm_especialidade')->get();
            $parametros['procedimentos'] = Procedimento::where('sn_ativo','S')->with('valor_proc_vigente')
            ->orderBy('nm_proc')->get();
            $empresa = Empresa::find($request->user()->cd_empresa);
            $request['obriga_cpf']=$empresa->obriga_cpf;

            return view('rpclinica.escalas_medica.painel_escala',
                   compact('parametros','request'));


    }


    public function json(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|date_format:Y-m-d',
            'local' => 'nullable|integer|exists:escala_localidade,cd_escala_localidade',
            'profissional' => 'nullable|integer|exists:profissional,cd_profissional',
            'tipo_escala' => 'nullable|integer|exists:escala_tipo,cd_escala_tipo',
            'situacao' => 'nullable',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

            $request['query'] = EscalaMedica::GetEscalasMedicas($request)
            ->selectRaw("escala_medica.*, date_format(dt_escala,'%d/%m/%Y') data, date_format(hr_inicial,'%H:%i') hri, date_format(hr_final,'%H:%i') hrf")
            ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();

            $header = EscalaMedica::Header($request)->first();

            $request['header'] = array(
                'agendado'=> ( isset($header->agendado) ) ? $header->agendado : 0,
                'confirmado'=> ( isset($header->confirmado) ) ? $header->confirmado : 0,
                'finalizado'=> ( isset($header->finalizado) ) ? $header->finalizado : 0,
                'pago'=> ( isset($header->pago) ) ? $header->pago : 0,

            );


            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function getEscalasMes(Request $request, $ano, $mes)
    {
        try {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'localidade' => 'nullable|integer|exists:escala_localidade,cd_escala_localidade',
            'profissional' => 'nullable|integer|exists:profissional,cd_profissional',
            'tipo_escala' => 'nullable',
        ] );
            $dataInicio = sprintf('%04d-%02d-01', $ano, $mes);
            $dataFim = date('Y-m-t', strtotime($dataInicio));

            $escalas = EscalaMedica::whereBetween('dt_escala', [$dataInicio, $dataFim])
                ->selectRaw('DAY(dt_escala) as dia, COUNT(*) as total')
                ->groupBy('dia');
                if($request->profissional){
                    $escalas =$escalas->where(DB::raw("cd_profissional"),'=',trim($request->profissional));
                }
                if($request->localidade){
                    $escalas =$escalas->where(DB::raw("cd_escala_localidade"),trim($request->localidade));
                }
                if($request->tipo_escala){
                    $escalas =$escalas->where(DB::raw("cd_escala_tipo"),$request->tipo_escala);
                }
                if($request->situacao){
                    $escalas =$escalas->where(DB::raw("situacao"),$request->situacao);
                }
                $escalas =$escalas->get()
                ->keyBy('dia');

                return response()->json([
                    'success' => true,
                    'escalas' => $escalas
                ]);


        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function storeEscala(Request $request)
    {

        try {

            $validator = Validator::make($request->all(),[
                    'cd_escala' => 'nullable|integer|exists:escala_medica,cd_escala_medica',
                    'cd_profissional' => 'required|integer|exists:profissional,cd_profissional',
                    'cd_localidade' => 'required|integer|exists:escala_localidade,cd_escala_localidade',
                    'cd_tipo_escala' => 'required|integer|exists:escala_tipo,cd_escala_tipo',
                    'cd_especialidade' => 'required|integer|exists:especialidade,cd_especialidade',
                    'dt_agenda' => 'required|date_format:Y-m-d',
                    'hr_inicio' => 'required|date_format:H:i',
                    'hr_fim' => 'required|date_format:H:i',
                    'obs' => 'nullable|string',
                    'informativo' => 'nullable|string',
                    "situacao" => 'required|in:Agendado,Confirmado,Finalizado,Pago',
                    "qtde_escala" => 'required|integer|min:1',

            ] , [

                    'dt_agenda.required' => 'Data da Agenda não informada.',
                    'dt_agenda.date_format' => 'Data da Agenda não informada.',
                    'hr_inicio.date_format' => 'Data da Agenda não informada.',
                    'hr_inicio.required' => 'Data da Agenda não informada.',
                    'hr_fim.date_format' => 'Data da Agenda não informada.',
                    'hr_fim.required' => 'Data da Agenda não informada.',
                    'cd_localidade.required' => 'Localidade não informada.',
                    'cd_profissional.required' => 'Profissional não informada.',
                    'cd_tipo_escala.required' => 'Tipo de Escala não informado.',
                    'cd_especialidade.required' => 'Especialidade não informada.',
                    'situacao.required' => 'Situação não informada.',
                    'qtde_escala.required' => 'Quantidade da Escala não informada.',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }
            $cd_dia = strtotime($request['dt_agenda']);
            $cd_dia = date('N', $cd_dia);

            //Verifica Disponibilidade
            $disponibilidade=$this->checkHorariosDisponiveis($request, $request['cd_profissional']);
            if($disponibilidade['retorno']==false){
                return response()->json(['errors' => [' ( checkHorariosDisponiveis ) ' . $disponibilidade['mensagem']]], 500);
            }

            //Verifica Escala
            $retornoCheck = $this->checkEscala($request);
            if(!$retornoCheck['retorno']){
                return response()->json(['errors' => ['Esse profissional já está escalado em outra escala.'],'dados'=> [$retornoCheck]], 500);
            }

            DB::beginTransaction();

            EscalaMedica::create([
                'dt_escala'=>$request['dt_agenda'],
                'cd_dia'=>$cd_dia,
                'hr_inicial'=>$request['hr_inicio'],
                'hr_final'=>$request['hr_fim'],
                'cd_profissional'=>$request['cd_profissional'],
                'cd_escala_localidade'=>$request['cd_localidade'],
                'cd_escala_tipo'=>$request['cd_tipo_escala'],
                'cd_especialidade'=>$request['cd_especialidade'],
                'qtde_escala'=>$request['qtde_escala'],
                'situacao'=>$request['situacao'],
                'obs'=>$request['obs'],
                'informativo'=>$request['informativo'],
                'cd_usuario_agenda'=>$request->user()->cd_usuario
            ]);

            DB::commit();

            return $request->toArray();


        }
        catch (Throwable $error) {
            DB::rollback();
            return response()->json(['errors' => [$error->getMessage()]], 500);
        }


    }

    public function deleteEscala(Request $request,EscalaMedica $escala)
    {

        try {

            return $escala->delete();

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }


    public function getProfissional(Request $request, Profissional $profissional)
    {

        $validator = Validator::make($request->all(),[ 'data' => 'nullable|date_format:Y-m-d' ], [ 'data.date_format' => 'Data da Agenda não informada.' ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()], 400);
        }
        $request['disponibilidade']=null;
        $request['escalas']=null;

        if($request['data']){
            $dt = strtotime($request['data']);
            $dt = date('Y-m', $dt);
            $request['escalas']=EscalaMedica::where('cd_profissional',$profissional->cd_profissional)->with('localidade')
            ->selectRaw("escala_medica.*, date_format(dt_escala,'%d/%m/%Y') data, date_format(hr_inicial,'%H:%i') hri, date_format(hr_final,'%H:%i') hrf")
            ->whereRaw("dt_escala like '".$dt."%'")->orderByRaw("dt_escala")->get();
            $disponibilidade=EscalaDisponibilidade::where('cd_profissional',$profissional->cd_profissional)->with('usuario')
            ->SelectRaw("escala_disponibilidade.*, date_format(dt_disponibilidade,'%d/%m/%Y') data,  date_format(created_at,'%d/%m/%Y') dt_cad, DATE_FORMAT(dt_disponibilidade, '%W') dia_semana")
            ->whereRaw("dt_disponibilidade like '".$dt."%'")->orderByRaw("dt_disponibilidade")->get();
            $relacaoDisp=null;

            foreach($disponibilidade as $val){
                $cd_dia = strtotime($val->dt_disponibilidade);
                $cd_dia = date('N', $cd_dia);
                $relacaoDisp[]=array(
                    'data'=>$val->data,
                    'dia'=>helperDiaSemana($cd_dia),
                    'dt_cad'=>$val->dt_cad,
                    'usuario'=>$val->usuario?->email,
                );
            }
            $request['disponibilidade']=$relacaoDisp;

        }

        return response()->json(['request'=>$request->toArray(),'profissional'=>$profissional->toArray() ]);

    }

    public function updateEscala(Request $request, EscalaMedica $escala)
    {

        try {

            $validator = Validator::make($request->all(),[
                    'cd_escala' => 'nullable|integer|exists:escala_medica,cd_escala_medica',
                    'cd_profissional' => 'required|integer|exists:profissional,cd_profissional',
                    'cd_localidade' => 'required|integer|exists:escala_localidade,cd_escala_localidade',
                    'cd_tipo_escala' => 'required|integer|exists:escala_tipo,cd_escala_tipo',
                    'cd_especialidade' => 'required|integer|exists:especialidade,cd_especialidade',
                    'dt_agenda' => 'required|date_format:Y-m-d',
                    'hr_inicio' => 'required|date_format:H:i',
                    'hr_fim' => 'required|date_format:H:i',
                    'obs' => 'nullable|string',
                    "situacao" => 'required|in:Agendado,Confirmado,Finalizado,Pago',
                    "qtde_escala" => 'required|integer|min:1',

            ] , [

                    'dt_agenda.required' => 'Data da Agenda não informada.',
                    'dt_agenda.date_format' => 'Data da Agenda não informada.',
                    'hr_inicio.date_format' => 'Hora inicial não informada.',
                    'hr_inicio.required' => 'Hora inicial não informada.',
                    'hr_fim.date_format' => 'Hora final não informada.',
                    'hr_fim.required' => 'Hora inicial não informada.',
                    'cd_localidade.required' => 'Localidade não informada.',
                    'cd_profissional.required' => 'Profissional não informada.',
                    'situacao.required' => 'Situação não informada.',
                    'cd_tipo_escala.required' => 'Tipo de Escala não informado.',
                    'cd_especialidade.required' => 'Especialidade não informada.',
                    'qtde_escala.required' => 'Quantidade da Escala não informada.',
            ]
            );
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            //Verifica Disponibilidade
            $disponibilidade=$this->checkHorariosDisponiveis($request, $request['cd_profissional']);
            if($disponibilidade['retorno']==false){
                return response()->json(['errors' => [' ( checkHorariosDisponiveis ) ' . $disponibilidade['mensagem']]], 500);
            }

            //Verifica Escala
            $retornoCheck = $this->checkEscala($request);
            if(!$retornoCheck['retorno']){
                return response()->json(['errors' => ['Esse profissional já está escalado em outra escala.'],'dados'=> [$retornoCheck]], 500);
            }

            $cd_dia = strtotime($request['dt_agenda']);
            $cd_dia = date('N', $cd_dia);


            DB::beginTransaction();

            $escala->update([
                'dt_escala'=>$request['dt_agenda'],
                'cd_dia'=>$cd_dia,
                'hr_inicial'=>$request['hr_inicio'],
                'hr_final'=>$request['hr_fim'],
                'cd_profissional'=>$request['cd_profissional'],
                'cd_escala_localidade'=>$request['cd_localidade'],
                'cd_especialidade'=>$request['cd_especialidade'],
                'cd_escala_tipo'=>$request['cd_tipo_escala'],
                'qtde_escala'=>$request['qtde_escala'],
                'situacao'=>$request['situacao'],
                'obs'=>$request['obs'],
                'cd_usuario_agenda'=>$request->user()->cd_usuario
            ]);

            DB::commit();

            return $request->toArray();


        }
        catch (Throwable $error) {
            DB::rollback();
            return response()->json(['errors' => [$error->getMessage()]], 500);
        }

    }

    public function checkEscala(Request $request)
    {

        try {

            $validator = Validator::make($request->all(), [
                'dt_agenda' => 'required|date_format:Y-m-d',
                'hr_inicio' => 'required|date_format:H:i',
                'hr_fim' => 'required|date_format:H:i',
                'cd_profissional' => 'required|integer|exists:profissional,cd_profissional',
                'cd_escala' => 'nullable|integer|exists:escala_medica,cd_escala_medica'
            ]);

            if ($validator->fails()) {
                return ['retorno'=>false,'errors' => $validator->errors()->all()];
            }

            $horaI=EscalaMedica::whereRaw("dt_escala='".$request['dt_agenda']."'")->where("cd_profissional",$request['cd_profissional'])
            ->with('localidade')->selectRaw("escala_medica.*,date_format(dt_escala,'%d/%m/%Y') data");
            if($request['cd_escala']){
                $horaI=$horaI->where("cd_escala_medica","<>",$request['cd_escala']);
            }
            $horaI=$horaI->whereRaw("'".$request['hr_inicio']."' between  hr_inicial and hr_final ")->get();
            if(isset($horaI[0])){
                return ['retorno'=>false,'dados'=>$horaI->toArray()];
            }

            $horaF=EscalaMedica::whereRaw("dt_escala='".$request['dt_agenda']."'")->where("cd_profissional",$request['cd_profissional'])
            ->with('localidade')->selectRaw("escala_medica.*,date_format(dt_escala,'%d/%m/%Y') data");
            if($request['cd_escala']){
                $horaF=$horaF->where("cd_escala_medica","<>",$request['cd_escala']);
            }
            $horaF=$horaF->whereRaw("'".$request['hr_fim']."' between  hr_inicial and hr_final ")->get();
            if(isset($horaF[0])){
                return  ['retorno'=>false,'dados'=>$horaF->toArray()];
            }

            return ['retorno'=>true,'dados'=>null] ;

        }
        catch (Throwable $error) {
            DB::rollback();
            return  ['retorno'=>false,'errors' => [$error->getMessage()]];
        }

    }

    public function checkHorariosDisponiveis(Request $request,$profissional)
    {
         try {

            // Validar formato da data
            $validator = Validator::make($request->all(), [
                'dt_agenda' => 'required|date_format:Y-m-d'
            ], [
                'dt_agenda.required' => 'Data não informada.',
                'dt_agenda.date_format' => 'Formato de data inválido. Use YYYY-MM-DD.'
            ]);

            if ($validator->fails()) {
                return [
                    'retorno' => false,
                    'mensagem' => $validator->errors()->first()
                ];
            }

            $retorno = EscalaDisponibilidade::where('cd_profissional', $profissional)
                ->whereRaw("dt_disponibilidade = '".$request['dt_agenda']."'")->count();


            if($retorno > 0) {
                return [
                    'retorno' => true,
                    'mensagem' => 'O profissional está disponível na data informada.'
                ];
            } else {
                return [
                    'retorno' => false,
                    'mensagem' => 'O profissional não está disponível na data informada.'
                ];
            }

        }

        catch (Throwable $error) {
            return [
                'retorno' => false,
                'mensagem' => $error->getMessage()
            ];
        }

    }

    public function getEnvioMensagem(Request $request)
    {

        try {

            $request['query'] = EscalaMedica::GetEscalasMedicas($request)
            ->selectRaw("escala_medica.*, date_format(dt_escala,'%d/%m/%Y') data, date_format(hr_inicial,'%H:%i') hri, date_format(hr_final,'%H:%i') hrf")
            ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();
            $request['query']->load('send');
            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            DB::rollback();
            return  ['retorno'=>false,'errors' => [$error->getMessage()]];
        }


    }

    public function envioMensagem(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'escala' => 'required|array|min:1',
            'escala.*' => 'required|integer|exists:escala_medica,cd_escala_medica',
            'tipo' => 'required',
            'obs' => 'nullable',
            'msg' => 'nullable',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

            if( (empty($request['msg'])) and (empty($request['obs'])))
                return response()->json(['message' => ['Dados Invalidados, Informe o conteudo da mensagem ou check mensagem padrão!']], 500);

            $Empresa = Empresa::find($request->user()->cd_empresa);

            $retorno = EscalaMedica::GetEscalasMedicas($request)
            ->selectRaw("escala_medica.*, date_format(dt_escala,'%d/%m/%Y') data, date_format(hr_inicial,'%H:%i') hri, date_format(hr_final,'%H:%i') hrf")
            ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")
            ->whereIn('cd_escala_medica',$request['escala'])
            ->get();

            foreach($retorno as $val){

                $ID=HELPERgerarID();
                $link=$Empresa->link_confirmacao.$val->cd_escala_medica.'/'.$ID;
                if($request['tipo']=='E'){

                    $contato = ($val->profissional->email) ? $val->profissional->email : '--';
                    if(helperValidarEmail($contato)){

                        $contato='rsrmoc@gmail.com';
                        $dados['email']=$contato;
                        $dados['FromName']='RPsys';
                        $dados['nm_destinatario'] = 'Renato';
                        $dados['sn_anexo']='N';
                        $dados['assunto']=utf8_decode('Agendamento de Escala de Plantão');
                        $dadosEmail =$val;
                        $dados['conteudo']=view('rpclinica.escalas_medica/email_escala', \compact('dadosEmail','link', 'request'))->render();
                        $dados['sn_anexo']='N';
                        $email = new EnvioEmail();
                        $retorno_email=$email->enviar_email_token($dados);
                        if($retorno_email==true){
                            EscalaSend::create([
                                'cd_escala_medica'=>$val->cd_escala_medica,
                                'id'=> $ID,
                                'cd_profissional'=>$val->cd_profissional,
                                'tp_envio'=>'Email',
                                'msg'=>$Mensagem,
                                'retorno'=>isset($retorno['dados']) ? $retorno['dados'] : '',
                                'contato'=>$contato,
                                'status'=>'sim',
                                'cd_usuario'=>$request->user()->cd_usuario
                            ]);
                        }else{
                            EscalaSend::create([
                                'cd_escala_medica'=>$val->cd_escala_medica,
                                'cd_profissional'=>$val->cd_profissional,
                                'tp_envio'=>'Email',
                                'msg'=>$Mensagem,
                                'retorno'=>isset($retorno['dados']) ? $retorno['dados'] : '',
                                'contato'=>$contato,
                                'status'=>'nao',
                                'cd_usuario'=>$request->user()->cd_usuario
                            ]);
                        }

                    } else {
                        EscalaSend::create([
                            'cd_escala_medica'=>$val->cd_escala_medica,
                            'cd_profissional'=>$val->cd_profissional,
                            'tp_envio'=>'Email',
                            'msg'=>$Mensagem,
                            'retorno'=>'',
                            'contato'=>null,
                            'status'=>'nao',
                            'cd_usuario'=>$request->user()->cd_usuario
                        ]);
                    }

                }
                if($request['tipo']=='W'){
                    $contato = '5538988281639';

                    if($contato){

                        if(empty($Empresa->msg_agendamento)){
                            return response()->json(['message' => ['Mensagem de agendamento não configurado!']], 500);
                        }
                        if(empty($Empresa->link_confirmacao)){
                            return response()->json(['message' => ['Link de confirmação não configurado!']], 500);
                        }
                        $Msg = base64_decode($Empresa->msg_agendamento);
                        $Mensagem = str_replace(
                            [   '@Nome', '@Codigo', '@Data', '@Hri', '@Hrf', '@Cidade', '@Localidade', '@Link', '@Obs', '@Informativo'],
                            [   mb_convert_case($val->profissional->nm_profissional, MB_CASE_TITLE, "UTF-8"),
                                $val->cd_escala_medica, $val->data, $val->hri, $val->hrf, $val->localidade->ds_cidade,
                                $val->localidade->nm_localidade, $link, $request['obs'], $val->informativo
                            ],  $Msg
                        );

                        $whatsapp = new ApiWaMe();
                        $retorno=$whatsapp->sendTextMessage($contato, $Mensagem ,7);
                        if(isset($retorno['retorno']))
                            if($retorno['retorno']==true){
                                EscalaSend::create([
                                    'cd_escala_medica'=>$val->cd_escala_medica,
                                    'id'=> $ID,
                                    'cd_profissional'=>$val->cd_profissional,
                                    'tp_envio'=>'Whatsapp',
                                    'msg'=>$Mensagem,
                                    'retorno'=>isset($retorno['dados']) ? $retorno['dados'] : '',
                                    'contato'=>$contato,
                                    'status'=>'sim',
                                    'cd_usuario'=>$request->user()->cd_usuario
                                ]);
                            }else{
                                EscalaSend::create([
                                    'cd_escala_medica'=>$val->cd_escala_medica,
                                    'cd_profissional'=>$val->cd_profissional,
                                    'tp_envio'=>'Whatsapp',
                                    'msg'=>$Mensagem,
                                    'retorno'=>isset($retorno['dados']) ? $retorno['dados'] : '',
                                    'contato'=>$contato,
                                    'status'=>'nao',
                                    'cd_usuario'=>$request->user()->cd_usuario
                                ]);
                            }
                    }else{
                        EscalaSend::create([
                            'cd_escala_medica'=>$val->cd_escala_medica,
                            'cd_profissional'=>$val->cd_profissional,
                            'tp_envio'=>'Whatsapp',
                            'msg'=>$Mensagem,
                            'retorno'=>'',
                            'contato'=>null,
                            'status'=>'nao',
                            'cd_usuario'=>$request->user()->cd_usuario
                        ]);
                    }

                }
            }


            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            DB::rollback();
            return  ['retorno'=>false,'errors' => [$error->getMessage()]];
        }


    }

    /* Confirmação de Escalas */
    public function get_escalas(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'localidade' => 'nullable|integer|exists:escala_localidade,cd_escala_localidade',
            'profissional' => 'nullable|integer|exists:profissional,cd_profissional',
            'situacao' => 'nullable',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

            $request['query'] = EscalaMedica::GetEscalasMedicas($request)
            ->selectRaw("escala_medica.*, date_format(dt_escala,'%d/%m/%Y') data, date_format(hr_inicial,'%H:%i') hri, date_format(hr_final,'%H:%i') hrf")
            ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();
            $request['query']->load('tab_procedimentos.usuario');

            //dd($request['query']->toArray());

            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function finalizar_escalas(Request $request, EscalaMedica $escala)
    {
        $validator = Validator::make($request->all(), [

            'situacao' => 'required',
            'forma_pagamento' => 'required',
            'obs' => 'nullable',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

            DB::beginTransaction();

           // Calcular totais e atualizar EscalaMedica
           $totais = EscalaProcedimentos::where('cd_escala', $escala->cd_escala_medica)
               ->selectRaw('SUM(qtde) as total_qtde, SUM(vl_proc * qtde) as total_valor')
               ->first();
            if($request['forma_pagamento']=='nr'){ $totais->total_valor = 0; }
            $escala->update([
                'qtde_final' => $totais->total_qtde ?? 0,
                'vl_escala' => $totais->total_valor ?? 0,
                'situacao'=>$request['situacao'],
                'dados_add'=>$request['obs'],
                'pagamento'=>$request['forma_pagamento'],
            ]);

            DB::commit();

            unset($request['situacao']);
            unset($request['forma_pagamento']);
            $request['query'] = EscalaMedica::GetEscalasMedicas($request)
            ->selectRaw("escala_medica.*, date_format(dt_escala,'%d/%m/%Y') data, date_format(hr_inicial,'%H:%i') hri, date_format(hr_final,'%H:%i') hrf")
            ->find($escala->cd_escala_medica);

            return response()->json(['request'=>$request->toArray(),'escala'=>$escala->toArray()]);

        }
        catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

   public function procedimentos_escala(Request $request)
   {
       $validator = Validator::make($request->all(), [
           'cd_escala_medica' => 'required|integer|exists:escala_medica,cd_escala_medica',
           'procedimento' => 'required|integer|exists:procedimento,cd_proc',
           'qtde' => 'required|integer|min:1',
       ]);

       if ($validator->fails()) {
           return response()->json(['message' => [$validator->errors()->first()]], 500);
       }

       try {
           DB::beginTransaction();

           // Verificar se o procedimento já existe na escala
           $procedimentoExistente = EscalaProcedimentos::where('cd_escala', $request->cd_escala_medica)
               ->where('cd_proc', $request->procedimento)
               ->first();

           if ($procedimentoExistente) {
               return response()->json(['message' => ['Este procedimento já foi adicionado a esta escala']], 500);
           }

           // Buscar o procedimento
           $procedimento = Procedimento::with('valor_proc_vigente')
               ->where('cd_proc', $request->procedimento)
               ->first();

           if (!$procedimento || !$procedimento->valor_proc_vigente) {
               return response()->json(['message' => ['Procedimento não encontrado ou sem valor vigente']], 500);
           }

           // Criar o registro de EscalaProcedimentos
           $escalaProcedimento = EscalaProcedimentos::create([
               'cd_escala' => $request->cd_escala_medica,
               'cd_proc' => $procedimento->cd_proc,
               'cod_proc' => $procedimento->cod_proc,
               'nm_proc' => $procedimento->nm_proc,
               'vl_proc' => $procedimento->valor_proc_vigente->vl_proc ?? 0,
               'cd_proc_valor' => $procedimento->valor_proc_vigente->cd_proc_valor,
               'qtde' => $request->qtde,
               'cd_usuario' => $request->user()->cd_usuario ?? null,
           ]);

           // Calcular totais e atualizar EscalaMedica
           $totais = EscalaProcedimentos::where('cd_escala', $request->cd_escala_medica)
               ->selectRaw('SUM(qtde) as total_qtde, SUM(vl_proc * qtde) as total_valor')
               ->first();

           EscalaMedica::where('cd_escala_medica', $request->cd_escala_medica)->update([
               'qtde_final' => $totais->total_qtde ?? 0,
               'vl_escala' => $totais->total_valor ?? 0,
           ]);

           DB::commit();

           $escala=EscalaProcedimentos::where('cd_escala',$escalaProcedimento->cd_escala)
           ->with('usuario')
           ->get();

           return response()->json([
               'success' => true,
               'message' => 'Procedimento salvo com sucesso',
               'data' => $escala,
               'qtde'=> $totais->total_qtde ?? 0,
               'valor'=> $totais->total_valor ?? 0,
           ]);

       } catch (Exception $e) {
           DB::rollback();
           return response()->json([
               'success' => false,
               'message' => 'Erro ao salvar procedimento: ' . $e->getMessage()
           ], 500);
       }
   }

   public function delete_procedimento_escala(Request $request, EscalaProcedimentos $procedimento)
   {
       try {
           DB::beginTransaction();

           $cd_escala = $procedimento->cd_escala;

           // Deletar o procedimento
           $procedimento->delete();

           // Calcular totais e atualizar EscalaMedica
           $totais = EscalaProcedimentos::where('cd_escala', $procedimento->cd_escala)
               ->selectRaw('SUM(qtde) as total_qtde, SUM(vl_proc * qtde) as total_valor')
               ->first();

           EscalaMedica::where('cd_escala_medica', $procedimento->cd_escala)->update([
               'qtde_final' => $totais->total_qtde ?? 0,
               'vl_escala' => $totais->total_valor ?? 0,
           ]);

           DB::commit();

           // Retornar lista atualizada de procedimentos da escala
           $escalaProcedimentos = EscalaProcedimentos::where('cd_escala', $cd_escala)
               ->with('usuario')
               ->get();

           return response()->json([
               'success' => true,
               'message' => 'Procedimento excluído com sucesso',
               'data' => $escalaProcedimentos,
               'qtde'=> $totais->total_qtde ?? 0,
               'valor'=> $totais->total_valor ?? 0,
           ]);

       } catch (Exception $e) {
           DB::rollback();
           return response()->json([
               'success' => false,
               'message' => 'Erro ao excluir procedimento: ' . $e->getMessage()
           ], 500);
       }
   }


    /* Logs de Envio */
    public function get_envio_logs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'localidade' => 'nullable|integer|exists:escala_localidade,cd_escala_localidade',
            'profissional' => 'nullable|integer|exists:profissional,cd_profissional',
            'escala' => 'nullable',
            'tipo' => 'nullable',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

            $request['query'] = EscalaSend::GetLogsEnvio($request)
            ->selectRaw("escala_send.*, date_format(created_at,'%d/%m/%Y') data")
            ->orderByRaw("created_at")->get();

            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }


    /* Profissional */
    public function storeProf(Request $request, Profissional $profissional)
    {

        $validator = Validator::make($request->all(), [
            'dt_nasc' => 'nullable|date_format:Y-m-d',
            'sn_escala' => 'required|in:S,N',
            'sexo' => 'required|in:F,M',
            'email' => 'nullable|email',
            'whatsapp' => 'nullable',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

            $profissional->update([
                'dt_nasc'=>($request['dt_nasc']) ? $request['dt_nasc'] : null,
                'sn_escala_medica'=>$request['sn_escala'],
                'email'=>$request['email'],
                'whatsapp'=>$request['whatsapp'],
            ]);

            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function dispProf(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'prof' =>  'required|integer|exists:profissional,cd_profissional',
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'acao' => 'required|in:I,C',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

              if($request['acao']=='I'){

                    DB::beginTransaction();

                    $dataInicio = new \DateTime($request['dti']);
                    $dataFim = new \DateTime($request['dtf']);

                    while ($dataInicio <= $dataFim) {
                        $dataAtual = $dataInicio->format('Y-m-d');

                        EscalaDisponibilidade::whereRaw(" DATE_FORMAT(dt_disponibilidade, '%Y-%m-%d') = '".$dataAtual."'")
                        ->where("cd_profissional",$request['prof'])->delete();

                        EscalaDisponibilidade::create([
                            'dt_disponibilidade'=>$dataAtual,
                            'cd_profissional'=>$request['prof'],
                            'cd_usuario'=>$request->user()->cd_usuario
                        ]);

                        $dataInicio->modify('+1 day');
                    }

                    DB::commit();

              }

              DB::select("SET lc_time_names = 'pt_BR';");
              $request['query']= EscalaDisponibilidade::whereRaw(" DATE_FORMAT(dt_disponibilidade, '%Y-%m-%d')  between '".$request['dti']."' and '".$request['dtf']."'")
              ->with('profissional','usuario')->where("cd_profissional",$request['prof'])
              ->SelectRaw("escala_disponibilidade.*, date_format(dt_disponibilidade,'%d/%m/%Y') data,  date_format(created_at,'%d/%m/%Y') dt_cad, DATE_FORMAT(dt_disponibilidade, '%W') dia_semana")
              ->orderByRaw("dt_disponibilidade")->get();

              return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deletedispProf(Request $request,EscalaDisponibilidade $disponibilidade)
    {

        try {

            return $disponibilidade->delete();

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Configuração de Escala */
    public function configEscala(Request $request, $tipo)
    {

        try {

            $config = EscalaWhats::find('whats');
            if(isset($config->ativo)){
                if($config->ativo==1){

                    if($tipo==2){
                        $this->WHATSgetDesconectar($config->key, $config->link);
                        sleep(10);
                        return response()->json(true);
                    }

                    $request['retorno']= $this->WHATSgetInstance($config->key, $config->link, 'GET');
                    $dados=$request['retorno'];
                    if($request['retorno']['retorno']==true){
                        $Instance = json_decode($dados['dados'], true);
                        if(isset($Instance['instance']['phoneConnected'])){
                            if ($Instance['instance']['phoneConnected'] == true) {
                                $request['whast']=true;
                                $data['conectado'] = true;
                                $data['description'] = (isset($Instance['businessProfile']['description'])) ? $Instance['businessProfile']['description'] : null;
                                $data['name'] = (isset($Instance['instance']['user']['name'])) ? $Instance['instance']['user']['name'] : null;
                                $data['img'] = (isset($Instance['instance']['user']['imageProfile'])) ? $Instance['instance']['user']['imageProfile'] : null;
                                $request['dados']=$data;
                            }else{
                                $dados = $this->WHATSgetInstance($config->key, $config->link, 'POST');
                                $Instance = json_decode($dados['dados'], true);
                                $data['conectado'] = false;
                                $data['image_qrcode'] = (isset($Instance['image']) ? $Instance['image'] : null);
                                $request['dados']=$data;
                                $request['whast']=true;
                            }
                        }
                    }else{
                                $dados = $this->WHATSgetInstance($config->key, $config->link, 'POST');
                                $Instance = json_decode($dados['dados'], true);
                                $data['conectado'] = false;
                                $data['image_qrcode'] = (isset($Instance['image']) ? $Instance['image'] : null);
                                $request['dados']=$data;
                                $request['whast']=true;
                    }
                }else{
                    $request['whast']=false;
                    $request['descricao']='Serviço desativado!';
                }
            }else{
                $request['whast']=false;
                $request['descricao']='Serviço não configurado!';
            }

            $request['query'] = EscalaConfig::all();
            $request['query']->load('usuario');
            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }

    }

    public function storeConfigEscala(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'dias' => 'required|integer',
            'processo' => 'required|in:escala',
            'tipo' => 'required|in:email,whatsapp',
        ] );
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {
            DB::beginTransaction();
                EscalaConfig::where('tp_envio',$request['tipo'])->where('nr_dias',$request['dias'])
                ->where("processo",$request['processo'])->delete();
                EscalaConfig::create([
                    'tp_envio' => $request['tipo'],
                    'nr_dias' => $request['dias'],
                    'processo' => $request['processo'],
                    'cd_usuario' => $request->user()->cd_usuario ,
                ]);
            DB::commit();

            $request['query'] = EscalaConfig::all();
            $request['query']->load('usuario');
            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deleteConfigEscala(Request $request,EscalaConfig $config)
    {

        try {
            DB::beginTransaction();
                $config->delete();
            DB::commit();

            $request['query'] = EscalaConfig::all();
            $request['query']->load('usuario');
            return response()->json(['request'=>$request->toArray()]);

        }
        catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function xls(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'dti' => 'required|date_format:Y-m-d',
                'dtf' => 'required|date_format:Y-m-d',
                'localidade' => 'nullable|integer|exists:escala_localidade,cd_escala_localidade',
                'profissional' => 'nullable|integer|exists:profissional,cd_profissional',
                'tipo_escala' => 'nullable',
                'tipo_planilha' => 'required',
            ] );
            if ($validator->fails()) {
                return redirect()->back()->withErrors(['message' => $validator->errors()->first()]);
            }

            if($request['tipo_planilha']=='1'){
                 $request['titulo']='Relação de Escalas Médicas';
                $request['query'] = EscalaMedica::GetEscalasMedicas($request)
                ->selectRaw("escala_medica.*")
                ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();

                return view('rpclinica.escalas_medica.xls_relacao_escala', compact('request'));

            }
            if($request['tipo_planilha']=='2'){
                 $request['titulo']='Mapa de Escalas Médicas';

                $request['query'] = EscalaMedica::GetEscalasMedicas($request)
                ->selectRaw("escala_medica.*")
                ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();

                return view('rpclinica.escalas_medica.xls_mapa', compact('request'));
            }

            if($request['tipo_planilha']=='3'){

                $request['titulo']='Relação Por Especialidade';
                $request['with']='N';
                $request['query'] = EscalaMedica::GetEscalasMedicas($request)
                ->with(['profissional','localidade','especialidade'])
                ->selectRaw("escala_medica.cd_profissional,escala_medica.cd_especialidade,escala_medica.cd_escala_localidade,
                sum(qtde_escala) qtde_escala, sum(qtde_final) qtde_final, sum(qtde_profissional) qtde_profissional")
                ->groupBy("escala_medica.cd_profissional","escala_medica.cd_especialidade","escala_medica.cd_escala_localidade")
                ->orderByRaw("cd_especialidade,cd_escala_localidade,cd_profissional")
                ->get();
                return view('rpclinica.escalas_medica.xls_especialidades', compact('request'));
            }


        } catch (Throwable $error) {

            return redirect()->back()->withErrors(['message' => $error->getMessage()]);
        }
    }

    public function checkWhast(Request $request,$number){

        $config = EscalaWhats::find('whats');
        if(isset($config->ativo)){

            if($config->ativo==1){

                $somenteNumeros = preg_replace('/[^0-9]/', '', $number);
                $dados = $this->WHATSgetRegistered($config->link,$config->key,$somenteNumeros);
                $Instance = json_decode($dados['dados'], true);

                if (isset($Instance['status'])) {

                    if ($Instance['status'] == 401) {
                        return response()->json(['retorno' => false, 'conectado' => false, 'dados' => false, 'msg' => "WhatsApp não conectado!"]);
                    }

                    if ($Instance['status'] == 500) {
                        return response()->json(['retorno' => false, 'conectado' => true, 'dados' => false, 'msg' => "Numero não encontrado no WhatsApp!"]);
                    }

                    if ($Instance['status'] == 200) {
                        return response()->json(['retorno' => true, 'conectado' => true, 'dados' => true, 'msg' => "Numero possui conta no WhatsApp!"]);
                    }

                }else{
                    return response()->json(['retorno' => false, 'conectado' => false, 'dados' => false, 'msg' => "Erro na API!"]);
                }


            }else{
                return response()->json(['message' => ['Serviço não configurado!']], 500);
            }
        }
    }

    public function WHATSgetInstance($key,$link,$metod) {
      try {

         $ch = curl_init();
         curl_setopt($ch, CURLOPT_URL, $link.$key.'/instance' );
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $metod);
         curl_setopt($ch, CURLOPT_POST, 1);
         curl_setopt($ch, CURLOPT_POSTFIELDS,  null);
         curl_setopt($ch, CURLOPT_HTTPHEADER, array() );

         $protocol = (isset($_SERVER['HTTP_CF_VISITOR'])) ? 'https' : 'http';
         if($protocol=='http'){
           curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
           curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
         }

         $result = curl_exec($ch);
         curl_close($ch);

         return ['retorno'=>true,'dados'=>$result];

      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e];

      }

    }

   function WHATSgetDesconectar($key,$link)
   {

      try {

         $ch = curl_init();
         curl_setopt($ch, CURLOPT_URL, $link . $key . '/instance');
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
         curl_setopt($ch, CURLOPT_POST, 1);
         curl_setopt($ch, CURLOPT_POSTFIELDS,  null);
         curl_setopt($ch, CURLOPT_HTTPHEADER, array() );

         $protocol = (isset($_SERVER['HTTP_CF_VISITOR'])) ? 'https' : 'http';
         if($protocol=='http'){
           curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
           curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
         }

         $result = curl_exec($ch);
         curl_close($ch);
         return ['retorno'=>true,'dados'=>$result];

      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e];

      }

   }

   public function WHATSgetRegistered($link,$key,$number) {

      try {

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $link.$key.'/actions/registered?number=55'.$number );
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS,  null);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array() );

            $protocol = (isset($_SERVER['HTTP_CF_VISITOR'])) ? 'https' : 'http';
            if($protocol=='http'){
              curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
              curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            }

            $result = curl_exec($ch);
            curl_close($ch);

            return ['retorno'=>true,'dados'=>$result];

      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e];

      }

   }



}

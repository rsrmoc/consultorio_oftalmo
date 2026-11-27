<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agenda;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoAnamnese;
use App\Model\rpclinica\AgendamentoAnexos;
use App\Model\rpclinica\AgendamentoDocumentos;
use App\Model\rpclinica\AgendamentoFormularios;
use App\Model\rpclinica\AgendamentoPrescricao;
use App\Model\rpclinica\AgendamentoSituacao;
use App\Model\rpclinica\Convenio;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\Equipamento;
use App\Model\rpclinica\Especialidade;
use App\Model\rpclinica\Exame;
use App\Model\rpclinica\FormulariosOftalmo;
use App\Model\rpclinica\ItPrescricao;
use App\Model\rpclinica\LinksUteis;
use App\Model\rpclinica\LocalAtendimento;
use App\Model\rpclinica\ModeloLaudos;
use App\Model\rpclinica\Oft_anamnese;
use App\Model\rpclinica\Paciente;
use App\Model\rpclinica\Procedimento;
use App\Model\rpclinica\Produto;
use App\Model\rpclinica\Profissional;
use App\Model\rpclinica\TipoAtendimento;
use App\Model\rpclinica\Usuario;
use DateTime;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Throwable;

class Prontuario extends Controller {

    public function index(Request $request) {

        if($request['relacaoCampos']){
            $Campos=null;
            foreach($request['relacaoCampos'] as $ix => $campo){
                if($ix==0){ $Campos = $campo; }else{ $Campos = $Campos.','.$campo; }
            }
            if($Campos){
                Usuario::where('cd_usuario',$request->user()->cd_usuario)
                ->update(['consultorio_campos'=> $Campos]);
            }
            $request['Campos'] = explode(',',$Campos);

        }else{

            if(!$request->user()->consultorio_campos){
                $Campos = 'horario,espera,paciente,tipo,convenio,prof,situacao';
                $request['Campos'] = explode(',',$Campos);
            }else{
                $request['Campos'] = explode(',',$request->user()->consultorio_campos);
            }

        }


        $agendas = null;
        $profissionais = Profissional::where('sn_ativo','S')->orderBy('nm_profissional')->get();
        $especialidades = Especialidade::where('sn_ativo','S')->orderBy('nm_especialidade')->get();
        $convenios = Convenio::where('sn_ativo','S')->orderBy('nm_convenio')->get();
        $procedimentos = null;
        $empresa = Empresa::find($request->user()->cd_empresa);
        $tipoAtend = TipoAtendimento::where('sn_ativo','S')->orderBy('nm_tipo_atendimento')->get();
        $localAtend = LocalAtendimento::where('sn_ativo','S')->orderBy('nm_local')->get();
        $situacao = AgendamentoSituacao::where('sn_ativo','S')->orderBy('nm_situacao')
        ->whereRaw(" ifnull(bloqueado,'')<>'S' and ifnull(livre,'')<>'S' and ifnull(cancelar,'')<>'S' ")
        ->get();

        return view('rpclinica.consultorio.lista_prontuario', compact('agendas', 'profissionais', 'especialidades', 'procedimentos', 'convenios','request','empresa','tipoAtend','localAtend','situacao'));
    }

    public function show(Request $request, Agendamento $agendamento)
    {

        $agendamento->load('situacao');

        if ($request->user()->cd_profissional <> $agendamento->cd_profissional) {
            return  redirect()->route('consultorio')->with('error', 'Esse profissional não esta permitido atender esse Atendimento!');
        }

        if ($agendamento->tab_situacao?->finalizado == 'S') {

            $data1 = new DateTime(date('Y-m-d'));
            $data2 = new DateTime($agendamento->dt_agenda);
            $intervalo = $data1->diff($data2);
            if ($intervalo->days > 0) {
                return redirect()->route('consultorio')->with('error', 'Atendimento Finalizado!  Não é permitido alteração do Atendimento após 24 Hs.');
            }
        }

        if ($agendamento->tab_situacao?->em_atend <> 'S') {

            $situacao = AgendamentoSituacao::where('em_atend', 'S')->first();
            if (empty($situacao)) {
                return redirect()->back()->withInput()->withErrors(['message' => 'Situação não configurada para essa ação!'], 400);
            }

            $agendamento->update(array(
                'dt_inicio' => date('Y-m-d H:i'),
                'usuario_inicio' => $request->user()->cd_usuario,
                'situacao' =>  $situacao->cd_situacao,
                'cd_profissional' => $request->user()->cd_profissional
            ));
        }


        $empresa = Empresa::find($request->user()->cd_empresa);
        $tabelas['tp_prontuario'] = $empresa->tp_prontuario_eletronico;
        if (empty($tabelas['tp_prontuario'])) {
            return redirect()->route('consultorio')->with('error', 'Tipo de Prontuario não configurado!');
        }
        $formulario = FormulariosOftalmo::where('sn_ativo', 'S')->orderBy('ordem')->get();
        $tabelas['equipamento'] = Equipamento::orderBy('nm_equipamento')->get();
        $tabelas['cirurgia'] = Exame::where('tp_item', 'CI')->where('sn_ativo', 'S')->orderBy('nm_exame')->get();
        $tabelas['profissional'] = Profissional::where('sn_ativo', 'S')->orderBy('nm_profissional')->get();
        $tabelas['opme'] = Produto::where('sn_ativo', 'S')->where('sn_opme', 'S')->orderBy('nm_produto')->get();
        $tabelas['itensPrescricao'] = ItPrescricao::where('sn_ativo','S')->orderBy('ordem')->get();
        $tabelas['modelos_laudos'] = ModeloLaudos::orderBy('nm_modelo')->get();
        $opcoes = FormulariosOftalmo::where('sn_ativo', 'S')->selectRaw('distinct(tipo) tipo')->get();
        $menu = [];
        foreach ($opcoes as $val) {
            $menu[$val->tipo] = $val->tipo;
        }
        $tabelas['links'] = LinksUteis::where('sn_ativo', 'S')->orderByRaw("nm_link")->get();

        if (empty($agendamento->dt_inicio)) {
            $agendamento->update(array(
                'dt_inicio' => date('Y-m-d H:i'),
                'usuario_inicio' => $request->user()->cd_usuario
            ));
        }

        return view('rpclinica.consultorio.prontuario-eletronico-formularios', [
            'agendamento' => $agendamento->load('paciente', 'documentos', 'profissional', 'convenio', 'agenda'),
            'historicoAgentamentos' => null,
            'formulario' => $formulario,
            'menu' => $menu,
            'tabelas' => $tabelas
        ]);
    }

     public function formularios(Request $request, Agendamento $agendamento, FormulariosOftalmo $formulario)
    {

        try {
            $agendamento->load('paciente', 'documentos', 'profissional', 'convenio');
            if ($formulario->view) {

                $caminhoTela = $formulario->view;

                if ($formulario->cd_formulario == 'ANAMNESE') {
                    $retorno = AgendamentoAnamnese::where('cd_agendamento', $agendamento->cd_agendamento)
                     ->selectRaw("agendamento_anamnese.*,DATE_FORMAT(dt_anamnese, '%Y-%m-%d') as data_anamnese")->first();
                    //Historico do Paciente
                    $historico = Agendamento::with(['profissional'])->where('cd_paciente', $agendamento->cd_paciente)
                     ->join('agendamento_anamnese', 'agendamento_anamnese.cd_agendamento', 'agendamento.cd_agendamento')
                     ->where('agendamento.cd_agendamento', '<>' , $agendamento->cd_agendamento)
                     ->orderBy('dt_agenda', 'desc')->get();
                    return response()->json(['retorno'=> $retorno,'historico'=> $historico,'formulario'=>$formulario]);
                }
                if ($formulario->cd_formulario == 'PRESCRICAO') {

                    $retorno = AgendamentoPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->with('itens','profissional')
                    ->selectRaw("agendamento_prescricao.*,DATE_FORMAT(dt_prescricao, '%Y-%m-%d') as data_formulario,
                        DATE_FORMAT(dt_prescricao, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();

                    //Historico do Paciente
                    $historico = Agendamento::with(['profissional'])->where('cd_paciente', $agendamento->cd_paciente)
                     ->join('agendamento_prescricao', 'agendamento_prescricao.cd_agendamento', 'agendamento.cd_agendamento')
                     ->with('tab_prescricao.itens')
                     ->where('agendamento.cd_agendamento', '<>' , $agendamento->cd_agendamento)
                     ->orderBy('agendamento_prescricao.created_at', 'desc')->get();
                    return response()->json(['retorno'=> $retorno,'historico'=> $historico,'formulario'=>$formulario]);

                }
                if ($formulario->cd_formulario == 'EVOLUCAO') {
                    $retorno = AgendamentoFormularios::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->where('tp_formulario','EVOLUCAO')->with('profissional','usuario')
                     ->selectRaw("agendamento_formularios.*,DATE_FORMAT(created_at, '%Y-%m-%d') as data_formulario,
                     DATE_FORMAT(created_at, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();

                    //Historico do Paciente
                    $historico = Agendamento::with(['profissional'])->where('cd_paciente', $agendamento->cd_paciente)
                     ->join('agendamento_formularios', 'agendamento_formularios.cd_agendamento', 'agendamento.cd_agendamento')
                     ->where('agendamento.cd_agendamento', '<>' , $agendamento->cd_agendamento)
                     ->where('tp_formulario','EVOLUCAO')->orderBy('dt_agenda', 'desc')->get();
                    return response()->json(['retorno'=> $retorno,'historico'=> $historico,'formulario'=>$formulario]);
                }
                if ($formulario->cd_formulario == 'EVOLUCAO_ENF') {
                    $retorno = AgendamentoFormularios::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->where('tp_formulario','EVOLUCAO_ENF')->with('profissional','usuario')
                     ->selectRaw("agendamento_formularios.*,DATE_FORMAT(created_at, '%Y-%m-%d') as data_formulario,
                     DATE_FORMAT(created_at, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();

                    //Historico do Paciente
                    $historico = Agendamento::with(['profissional'])->where('cd_paciente', $agendamento->cd_paciente)
                     ->join('agendamento_formularios', 'agendamento_formularios.cd_agendamento', 'agendamento.cd_agendamento')
                     ->where('agendamento.cd_agendamento', '<>' , $agendamento->cd_agendamento)
                     ->where('tp_formulario','EVOLUCAO_ENF')->orderBy('dt_agenda', 'desc')->get();
                    return response()->json(['retorno'=> $retorno,'historico'=> $historico,'formulario'=>$formulario]);
                }
                if ($formulario->cd_formulario == 'FICHA_CIRURGICA') {
                    $retorno = AgendamentoFormularios::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->where('tp_formulario','FICHA_CIRURGICA')->with('profissional','usuario')
                     ->selectRaw("agendamento_formularios.*,DATE_FORMAT(dt_formulario, '%Y-%m-%d') as data_formulario,
                     DATE_FORMAT(dt_inicio_cirurgia, '%Y-%m-%d') as data_inicio_cirurgia,DATE_FORMAT(dt_fim_cirurgia, '%Y-%m-%d') as data_fim_cirurgia,
                     DATE_FORMAT(dt_inicio_anestesia, '%Y-%m-%d') as data_inicio_anestesia,
                     DATE_FORMAT(dt_fim_anestesia, '%Y-%m-%d') as data_fim_anestesia,
                     DATE_FORMAT(dt_formulario, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();

                    //Historico do Paciente
                    $historico = Agendamento::with(['profissional'])->where('cd_paciente', $agendamento->cd_paciente)
                     ->join('agendamento_formularios', 'agendamento_formularios.cd_agendamento', 'agendamento.cd_agendamento')
                     ->where('agendamento.cd_agendamento', '<>' , $agendamento->cd_agendamento)
                     ->where('tp_formulario','FICHA_CIRURGICA')->orderBy('dt_agenda', 'desc')->get();
                    return response()->json(['retorno'=> $retorno,'historico'=> $historico,'formulario'=>$formulario]);
                }
                return response()->json(['retorno'=> [],'historico'=> [],'formulario'=> []]);

            } else {
                return view('rpclinica.consulta_formularios.error', ['tipo' => "Formulario não Configurado", 'title' => $formulario->nm_formulario]);
            }
        } catch (\Exception $e) {
            $dados = $e->getMessage();
            return response()->json(['message' => $dados], 400);
        }
    }


}



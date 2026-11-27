<?php

namespace App\Http\Controllers\rpclinica;

use App\Bibliotecas\IaDeepseek;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\AgendamentoIa;
use App\Model\rpclinica\ChatMensagem;
use App\Model\rpclinica\Paciente;
use App\Model\rpclinica\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class Ia extends Controller
{

    public function resumo_atendimento(Request $request, Paciente $paciente, $agendamento)
    {

        if(AgendamentoIa::where('cd_agendamento', $agendamento)->first()) {
            return response()->json( ['conteudo' => json_decode(AgendamentoIa::where('cd_agendamento', $agendamento)->first()->conteudo),'data' => Carbon::parse(AgendamentoIa::where('cd_agendamento', $agendamento)->first()->created_at)->format('d/m/Y H:i')] , 200);
        }

        $query = $paciente->load('agendamentos.documentos', 'agendamentos.profissional','PacienteDocumento.profissional');

        $dadosPaciente = 'Nome do paciente: ' . $query->nm_paciente . "\n";
        $dadosPaciente .= 'Data de nascimento: ' . Carbon::parse($query->dt_nasc)->format('d/m/Y') . "\n";
        $dadosPaciente .= 'Sexo: ' . ( ($query->sexo=='M') ? 'Feminino' : ( ($query->sexo=='H') ?? 'Maculino' ) ) . "\n\n";

        foreach ($query->agendamentos as $agendamento) {
            if($agendamento->anamnese) {
                $dadosPaciente .= 'Data do atendimento: ' . Carbon::parse($agendamento->dt_agenda)->format('d/m/Y H:i') . "\n";
                $dadosPaciente .= 'Profissional: ' . $agendamento->profissional->nm_profissional . "\n\n";
                $dadosPaciente .= 'Conteúdo da Anamnese: ' . $agendamento->anamnese . "\n\n";
                $dadosPaciente .= $agendamento->historia_pregressa ? ('Conteúdo da historia Pregressa: ' . $agendamento->historia_pregressa) : ' ' . "\n\n";
                $dadosPaciente .= $agendamento->exame_fisico ? ('Conteúdo de exame fisico: ' . $agendamento->exame_fisico) : ' ' . "\n\n";
                $dadosPaciente .= $agendamento->hipotese_diagnostica ? ('Conteúdo de hipotese diagnostica: ' . $agendamento->hipotese_diagnostica) : ' ' . "\n\n";
                $dadosPaciente .= $agendamento->conduta ? ('Conteúdo da conduta: ' . $agendamento->conduta) : ' ' . "\n\n";
            }


            foreach ($agendamento->documentos as $documento) {
                $dadosPaciente .= 'Data do documento: ' . Carbon::parse($agendamento->dt_agenda)->format('d/m/Y H:i') . "\n";
                $dadosPaciente .= 'Profissional: ' . $agendamento->profissional->nm_profissional . "\n\n";
                 $dadosPaciente .= 'Documento: ' . $documento->titulo . "\n";
                 $dadosPaciente .= 'Conteúdo: ' . $documento->conteudo . "\n\n";
            }
        }
        foreach ($query->PacienteDocumento as $documento) {
            $dadosPaciente .= 'Data do documento: ' . Carbon::parse($documento->dt_criacao)->format('d/m/Y H:i') . "\n";
            $dadosPaciente .= 'Profissional: ' . $documento->profissional->nm_profissional . "\n\n";
             $dadosPaciente .= 'Documento: ' . $documento->titulo . "\n";
             $dadosPaciente .= 'Conteúdo: ' . $documento->conteudo . "\n\n";
        }

        $IaConf = DB::table('ia')
        ->where('sn_ativo','S')
        ->where('tipo','chat')
        ->where('ia','deepseek')
        ->first();

        $ia = new IaDeepseek();
        $resumo = $ia->chat($IaConf->instrucao, $dadosPaciente);
        if($resumo->status === true) {

            AgendamentoIa::create([
                'cd_agendamento' => $agendamento->cd_agendamento,
                'ia' => 'deepseek',
                'tipo' => 'chat',
                'conteudo' => $resumo->retorno,
                'cd_usuario' => Auth::user()->cd_usuario,
            ]);
            return response()->json(['conteudo' => json_decode($resumo->retorno), 'data' => date('d/m/Y H:i')], 200);
        }

        return response()->json([$resumo->erro ?? 'Erro ao gerar resumo.'], 500);

    }



}

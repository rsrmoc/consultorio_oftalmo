<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agenda;
use App\Model\rpclinica\AgendaEscala;
use App\Model\rpclinica\AgendaEscalaHorario;
use App\Model\rpclinica\AgendaExames;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoItensHist;
use App\Model\rpclinica\AgendamentoSituacao;
use App\Model\rpclinica\AgendamentoSituacaoLog;
use App\Model\rpclinica\Convenio;
use App\Model\rpclinica\Especialidade;
use App\Model\rpclinica\LocalAtendimento;
use App\Model\rpclinica\Procedimento;
use App\Model\rpclinica\Profissional;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\ProntuarioMenu;
use App\Model\rpclinica\ProntuarioTriagem;
use App\Model\rpclinica\TipoAtendimento;
use App\Model\rpclinica\Usuario;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PreExame extends Controller
{

    public function index(Request $request)
    {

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
 
        $parametros['profissionais'] = Profissional::where('sn_ativo','S')->orderBy('nm_profissional')->get();
        $parametros['local'] = LocalAtendimento::where('sn_ativo','S')->orderBy('nm_local')->get();
        $parametros['tipo'] = TipoAtendimento::where('sn_ativo','S')->orderBy('nm_tipo_atendimento')->get();
        $parametros['convenio'] = Convenio::where('sn_ativo','S')->orderBy('nm_convenio')->get();
        $parametros['situacao'] = AgendamentoSituacao::orderBy('nm_situacao')->get();
        $parametros['exames'] = ProntuarioMenu::where('sn_ativo','S')->where('sn_exame','S')
        ->with('itens')->orderBy('order_menu')->get();
        $parametros['situacoes'] = AgendamentoSituacao::where('pre_exame','S')->orderBy('nm_situacao')->get();

        return view('rpclinica.pre_exame.painel', compact('parametros','request'));
    }

    public function jsonPainel(Request $request)
    {
        $request['not_situacao'] =array('bloqueado');
        $retorno=Agendamento::Agendamentos($request)
        ->get();
        $retorno->load('auto_refracao','formularios_imagens_ceratometria_comp','ceratometria','itens.exame','itens.historico','itens.historico.usuario');
        return response()->json(['retorno' => $retorno->toArray(), 'request' => $request->toArray()]);

    }

    public function jsonFinalizar(Request $request, Agendamento $agendamento)
    {
        $cd_paciente  =$agendamento->cd_paciente;
        if($agendamento->sn_pre_exame ==false){

            $situacao = AgendamentoSituacao::where('pre_exame','S')->first();
            if(!isset($situacao['cd_situacao'])){
                return response()->json(['errors' => array('O sistema não esta configurado para realizar o Pre-exame!')], 500);
            }
            $agendamento->update(['sn_pre_exame'=>true,
                                  'dt_pre_exame'=>date('Y-m-d H:i'),
                                  'usuario_pre_exame'=> $request->user()->cd_usuario,
                                  'situacao'=>$situacao['cd_situacao']]);

                $agendamento->saveLog($request->user(),'Edicao',null,'pre-exame','pre-exame',
                array( 'agendamento'=>$agendamento->cd_agendamento,'paciente'=>$cd_paciente,'agendamento'=>null,'exame'=>null ) );

                AgendamentoSituacaoLog::create([
                    'cd_agendamento'=>$agendamento->cd_agendamento,
                    'situacao'=>$situacao->cd_situacao,
                    'cd_usuario'=>$request->user()->cd_usuario,
                ]);

        }else{

            $situacao = AgendamentoSituacao::where('atender','S')->first();
            if(!isset($situacao['cd_situacao'])){
                return response()->json(['errors' => array('O sistema não esta configurado para realizar o Pre-exame!')], 500);
            }
            $agendamento->update(['sn_pre_exame'=>false,
                                  'dt_pre_exame'=> null,
                                  'usuario_pre_exame'=> null,
                                  'situacao'=>$situacao['cd_situacao']]);

                $agendamento->saveLog($request->user(),'Edicao',null,'pre-exame','pre-exame',
                array( 'agendamento'=>$agendamento->cd_agendamento,'paciente'=>$cd_paciente,'agendamento'=>null,'exame'=>null ) );

                AgendamentoSituacaoLog::create([
                    'cd_agendamento'=>$agendamento->cd_agendamento,
                    'situacao'=>$situacao->cd_situacao,
                    'cd_usuario'=>$request->user()->cd_usuario,
                ]);
        }

        return response()->json(['retorno' => $agendamento->toArray(), 'request' => $request->toArray()]);

    }

    public function jsonAtualizaSituacao(Request $request, Agendamento $agendamento)
    {
        $validator = Validator::make($request->all(), [
            'situacao' => 'required|exists:agendamento_situacao,cd_situacao',
        ], [
            'situacao.required' => 'Situação não informada.',
            'situacao.exists' => 'Situação não encontrada.',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        if (($agendamento->sn_finalizado ?? 'N') == 'S') {
            return response()->json(['message' => 'Atendimento finalizado: não é possível alterar a situação.'], 422);
        }

        try {
            if ((string) $agendamento->situacao !== (string) $request->situacao) {
                DB::transaction(function () use ($request, $agendamento) {
                    $agendamento->update(['situacao' => $request->situacao]);

                    AgendamentoSituacaoLog::create([
                        'cd_agendamento' => $agendamento->cd_agendamento,
                        'situacao' => $request->situacao,
                        'cd_usuario' => $request->user()->cd_usuario,
                    ]);
                });
            }

            // "situacao" é coluna e relação ao mesmo tempo; na lista (toArray) o objeto da relação prevalece
            $agendamento->load('situacao');

            return response()->json([
                'cd_situacao' => $agendamento->getAttributes()['situacao'] ?? null,
                'situacao' => $agendamento->getRelation('situacao'),
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Erro ao atualizar a situação. ' . $e->getMessage()], 500);
        }
    }

    public function jsonInformacoesAdicionais(Request $request, Agendamento $agendamento)
    {
        $validator = Validator::make($request->all(), [
            'informacoes_adicionais' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $agendamento->update(['informacoes_adicionais' => $request->informacoes_adicionais]);

            return response()->json([
                'informacoes_adicionais' => $agendamento->informacoes_adicionais,
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Erro ao salvar as informações. ' . $e->getMessage()], 500);
        }
    }

    /**
     * Disco e pasta onde ficam os anexos da triagem, conforme a configuração da empresa
     * (mesma regra usada nos anexos da Central de Laudos).
     */
    private function discoTriagem(Request $request, $cd_agendamento)
    {
        $empresa = Empresa::find($request->user()->cd_empresa);

        if (optional($empresa)->storage_s3 == 'S') {
            return ['s3', trim($empresa->storage_file . '/triagem/' . $cd_agendamento, '/')];
        }

        $base = optional($empresa)->storage_local ? $empresa->storage_local . '/' : '';
        return [config('filesystems.default'), $base . 'triagem/' . $cd_agendamento];
    }

    public function jsonTriagemAnexos(Request $request, Agendamento $agendamento)
    {
        try {
            return response()->json(['anexos' => $this->relacaoTriagemAnexos($request, $agendamento)]);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Erro ao buscar os anexos. ' . $e->getMessage()], 500);
        }
    }

    public function storeTriagemAnexo(Request $request, Agendamento $agendamento)
    {
        $validator = Validator::make($request->all(), [
            'exame' => 'required|integer|exists:prontuario_menu_itens,id',
            'obs' => 'nullable|string',
            'image' => 'required|array|min:1',
            'image.*' => 'required|file|mimes:jpg,jpeg,png,psd,tiff,svg,raw,pdf,webp,bmp,gif|max:204800',
        ], [
            'exame.required' => 'Selecione o exame.',
            'exame.exists' => 'Exame não encontrado.',
            'image.required' => 'Selecione ao menos um arquivo.',
            'image.min' => 'Selecione ao menos um arquivo.',
            'image.*.mimes' => 'Tipo de arquivo não permitido.',
            'image.*.max' => 'O arquivo ultrapassa o tamanho máximo permitido.',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        [$disco, $pasta] = $this->discoTriagem($request, $agendamento->cd_agendamento);
        $gravados = [];

        try {
            foreach ($request->file('image') as $arquivo) {
                $caminho = $arquivo->store($pasta, $disco);
                if (!$caminho) {
                    throw new Exception('Não foi possível gravar o arquivo ' . $arquivo->getClientOriginalName() . '.');
                }
                $gravados[] = $caminho;

                ProntuarioTriagem::create([
                    'cd_agendamento' => $agendamento->cd_agendamento,
                    'arquivo' => $caminho,
                    'obs' => $request->obs,
                    'cd_menu_item' => $request->exame,
                    'cd_usuario' => $request->user()->cd_usuario,
                ]);
            }

            return response()->json(['anexos' => $this->relacaoTriagemAnexos($request, $agendamento)]);
        } catch (Throwable $e) {
            // prontuario_triagem é MyISAM (sem rollback): desfaz manualmente o que foi gravado
            if ($gravados) {
                ProntuarioTriagem::where('cd_agendamento', $agendamento->cd_agendamento)->whereIn('arquivo', $gravados)->delete();
                Storage::disk($disco)->delete($gravados);
            }
            return response()->json(['message' => 'Erro ao salvar o anexo. ' . $e->getMessage()], 500);
        }
    }

    public function deleteTriagemAnexo(Request $request, ProntuarioTriagem $anexo)
    {
        $agendamento = Agendamento::find($anexo->cd_agendamento);
        if (!$agendamento) {
            return response()->json(['message' => 'Atendimento do anexo não encontrado.'], 404);
        }

        try {
            [$disco] = $this->discoTriagem($request, $agendamento->cd_agendamento);
            $caminho = $anexo->arquivo;

            $anexo->delete();

            // o registro já saiu; se o arquivo não puder ser apagado, só registra no log
            if ($caminho) {
                try {
                    Storage::disk($disco)->delete($caminho);
                } catch (Throwable $e) {
                    report($e);
                }
            }

            return response()->json(['anexos' => $this->relacaoTriagemAnexos($request, $agendamento)]);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Erro ao excluir o anexo. ' . $e->getMessage()], 500);
        }
    }

    /**
     * Entrega o arquivo do anexo para o navegador exibir (imagem, PDF) ou baixar (demais tipos).
     */
    public function arquivoTriagemAnexo(Request $request, ProntuarioTriagem $anexo)
    {
        [$disco] = $this->discoTriagem($request, $anexo->cd_agendamento);
        $storage = Storage::disk($disco);

        if (!$anexo->arquivo || !$storage->exists($anexo->arquivo)) {
            abort(404, 'Arquivo não encontrado.');
        }

        $exibivel = in_array($this->tipoTriagemAnexo($anexo->arquivo), ['img', 'pdf']);
        return $storage->response($anexo->arquivo, basename($anexo->arquivo), [
            'Cache-Control' => 'private, max-age=3600',
        ], $exibivel ? 'inline' : 'attachment');
    }

    /** img = o navegador mostra em <img>; pdf = mostra em <iframe>; outro = só abrir/baixar */
    private function tipoTriagemAnexo($caminho)
    {
        $extensao = strtolower(pathinfo((string) $caminho, PATHINFO_EXTENSION));

        if (in_array($extensao, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'])) {
            return 'img';
        }
        return $extensao === 'pdf' ? 'pdf' : 'outro';
    }

    private function relacaoTriagemAnexos(Request $request, Agendamento $agendamento)
    {
        return ProntuarioTriagem::where('prontuario_triagem.cd_agendamento', $agendamento->cd_agendamento)
            ->leftJoin('usuarios', 'usuarios.cd_usuario', 'prontuario_triagem.cd_usuario')
            ->leftJoin('prontuario_menu_itens', 'prontuario_menu_itens.id', 'prontuario_triagem.cd_menu_item')
            ->orderBy('prontuario_triagem.created_at', 'desc')
            ->get(['prontuario_triagem.*', 'usuarios.nm_usuario', 'prontuario_menu_itens.title as nm_exame'])
            ->map(function ($anexo) {
                return [
                    'id' => $anexo->id,
                    'arquivo' => '/rpclinica/json/pre-exame-triagem-anexo/' . $anexo->id . '/arquivo',
                    'caminho' => $anexo->arquivo,
                    'extensao' => strtoupper(pathinfo((string) $anexo->arquivo, PATHINFO_EXTENSION)),
                    'tipo' => $this->tipoTriagemAnexo($anexo->arquivo),
                    'obs' => $anexo->obs,
                    'cd_menu_item' => $anexo->cd_menu_item,
                    'item' => ['title' => $anexo->nm_exame],
                    'usuario' => $anexo->nm_usuario ?? $anexo->cd_usuario,
                    'created_at' => optional($anexo->created_at)->format('Y-m-d H:i:s'),
                ];
            })
            ->values();
    }


}

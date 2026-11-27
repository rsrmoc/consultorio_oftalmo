<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agenda;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoAnamnese;
use App\Model\rpclinica\AgendamentoAnexos;
use App\Model\rpclinica\AgendamentoDocumentos;
use App\Model\rpclinica\AgendamentoFormularios;
use App\Model\rpclinica\AgendamentoItPrescricao;
use App\Model\rpclinica\AgendamentoPrescricao;
use App\Model\rpclinica\AgendamentoSituacao;
use App\Model\rpclinica\Convenio;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\Equipamento;
use App\Model\rpclinica\Especialidade;
use App\Model\rpclinica\Exame;
use App\Model\rpclinica\FormulariosOftalmo;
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
use App\Model\Support\Log;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Illuminate\Support\Facades\DB;

class ProntuarioFormularios extends Controller
{

    /* Anamnese */
    public function storeAnamnese(Request $request, Agendamento $agendamento)
    {

        try {
            $validator = Validator::make($request->all(), [
                'cd_profissional' => 'nullable|integer|exists:profissional,cd_profissional',
                'dt_anamnese' => 'nullable|date',
                'alergias' => 'nullable|string',
                'conduta' => 'nullable|string',
                'historia' => 'nullable|string',
                'medicamentos' => 'nullable|string',
                'motivo' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first()], 400);
            }
            $dados = $validator->validated();
            if (empty($dados['cd_profissional'])) {
                $dados['cd_profissional'] = $request->user()->cd_profissional;
            }
            if (empty($dados['dt_anamnese'])) {
                $dados['dt_anamnese'] = date('Y-m-d H:i:s');
            }

            $dados['cd_agendamento'] = $agendamento['cd_agendamento'];
            $dados['cd_usuario_anamnese'] = $request->user()->cd_usuario;
            $dados['dt_cad_anamnese'] = date('Y-m-d H:i:s');

            $query = [
                'cd_agendamento' =>  $dados['cd_agendamento']
            ];


            $refra = DB::transaction(function () use ($query, $dados, $request) {
                $tabela = AgendamentoAnamnese::updateOrCreate($query, $dados);
                $usuario_logado = $request->user();
                $tabela->criarLogCadastro($usuario_logado, 'agendamento', 'pep', $dados['cd_agendamento']);
                return $tabela;
            });


            return response()->json(['request' => $refra]);
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function modalAnamnese(Request $request, Paciente $paciente)
    {

        $historico = Agendamento::with(['profissional'])->where('cd_paciente', $paciente->cd_paciente)
            ->join('agendamento_anamnese', 'agendamento_anamnese.cd_agendamento', 'agendamento.cd_agendamento')
            ->leftJoin('usuarios', 'agendamento_anamnese.cd_usuario_anamnese', 'usuarios.cd_usuario');
        if ($request['cd_formulario']) {
            $historico = $historico->where('cd_anamnese', $request['cd_formulario']);
        }
        $historico = $historico->orderBy('dt_agenda', 'desc')->get();

        return  view('rpclinica.consultorio.formularios.oftalmologia.anamnese.modal', ['historico' => $historico]);
    }

    public function deleteAnamnese(Request $request, $cod = null)
    {

        try {
            $retorno = DB::transaction(function () use ($cod, $request) {
                $tabela = AgendamentoAnamnese::find($cod);
                $Codigo = $tabela->cd_agendamento;
                AgendamentoAnamnese::where('cd_anamnese', $cod)->delete();
                $usuario_logado = $request->user();
                Log::insert([
                    'usuario_id' => $usuario_logado->cd_usuario,
                    'descricao' => 'Exclusao',
                    'modulo' => 'agendamento',
                    'rotina' => 'pep',
                    'registro_type' => 'App\Model\rpclinica\AgendamentoAnamnese',
                    'registro_id' => $cod,
                    'agendamento_id' => $Codigo,
                    'dados' => null,
                    'created_at' => date('Y-m-d H:i'),
                    'updated_at' => date('Y-m-d H:i'),
                ]);

                return true;
            });

            return $retorno;
        } catch (Exception $e) {
            abort(500);
        }
    }

    public function imprimirAnamnese(Request $request, AgendamentoAnamnese $id)
    {
        try {
            $anamnese = $id->load(['agendamento.paciente', 'agendamento.profissional']);
            $agendamento = $anamnese->agendamento;
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.anamnese.impressao',
                compact('anamnese', 'agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('anamnese_' . $anamnese->cd_anamnese . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Prescricao */
    public function storePrescricao(Request $request, Agendamento $agendamento)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'nullable|integer|exists:agendamento_prescricao,cd_prescricao',
                'cd_profissional' => 'nullable|integer|exists:profissional,cd_profissional',
                'data' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first()], 400);
            }


            $dados = $validator->validated();
            if (empty($dados['cd_profissional'])) {
                $dados['cd_profissional'] = $request->user()->cd_profissional;
            }
            if (empty($dados['cd_profissional'])) {
                return response()->json(['message' => 'Esse Documento é uso exclusivo de um profissional.'], 400);
            }
            if (empty($dados['data'])) {
                $dados['dt_formulario'] = date('Y-m-d');
            }
            if (empty($dados['dt_formulario'])) {
                $dados['dt_formulario'] = date('Y-m-d');
            }
            DB::beginTransaction();
            $prescricao = AgendamentoPrescricao::create([
                'cd_agendamento' => $agendamento['cd_agendamento'],
                'cd_profissional' => $dados['cd_profissional'],
                'dt_prescricao' => $dados['dt_formulario'],
                'cd_usuario' => $request->user()->cd_usuario,
                'dieta' => $request->input('dieta') ?? null,
                'obs' => $request->input('obs') ?? null,
            ]);

            foreach (( $request->input('item') ?? [] ) as $key => $item) {
                $dados['cd_agendamento'] = $agendamento['cd_agendamento'];
                $dados['cd_prescricao'] = $prescricao->cd_prescricao;
                $dados['cd_item'] = $item;
                $dados['ds_item'] = $request->input('nm_item')[$key] ?? null;
                $dados['vl_via'] = $request->input('via')[$key] ?? null;
                $dados['vl_dose'] = $request->input('dose')[$key] ?? null;
                $dados['vl_intervalo'] = $request->input('intervalo')[$key] ?? null;
                $dados['cd_usuario'] = $request->user()->cd_usuario;
                AgendamentoItPrescricao::create($dados);
            }
            DB::commit();

            $retorno = $this->getPrescricao($agendamento['cd_agendamento']);
            //dd($retorno->toArray());

            return response()->json(['retorno' => $retorno]);
        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deletePrescricao(Request $request, $cod = null)
    {

        try {
            $tabela = AgendamentoPrescricao::find($cod);
            $Codigo = $tabela->cd_agendamento;
            $retorno = DB::transaction(function () use ($cod, $Codigo, $request) {
                AgendamentoItPrescricao::where('cd_prescricao', $cod)->delete();
                AgendamentoPrescricao::where('cd_prescricao', $cod)->delete();
                $usuario_logado = $request->user();
                Log::insert([
                    'usuario_id' => $usuario_logado->cd_usuario,
                    'descricao' => 'Exclusao',
                    'modulo' => 'agendamento',
                    'rotina' => 'pep',
                    'registro_type' => 'App\Model\rpclinica\AgendamentoPrescricao',
                    'registro_id' => $cod,
                    'agendamento_id' => $Codigo,
                    'dados' => null,
                    'created_at' => date('Y-m-d H:i'),
                    'updated_at' => date('Y-m-d H:i'),
                ]);
                return true;
            });

            $retorno = $this->getPrescricao($Codigo);
            return response()->json(['retorno' => $retorno]);
        } catch (Exception $e) {
            abort(500);
        }
    }

    public function imprimirPrescricao(Request $request, AgendamentoPrescricao $id)
    {
        try {
            $prescricao = $id->load(['agendamento.paciente', 'agendamento.local', 'profissional', 'itens']);
            $agendamento = $prescricao->agendamento;
            $paciente = $prescricao->agendamento->paciente;
            $profissional = $prescricao->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.prescricao_eletronica.impressao',
                compact('prescricao', 'agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'landscape')->stream('prescricao_' . $prescricao->cd_prescricao . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function getPrescricao($agendamento = null)
    {
        return AgendamentoPrescricao::where('cd_agendamento', $agendamento)
            ->with('itens','profissional')
            ->selectRaw("agendamento_prescricao.*,DATE_FORMAT(dt_prescricao, '%Y-%m-%d') as data_formulario,
                  DATE_FORMAT(dt_prescricao, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();
    }

    /* Evolução */
    public function storeEvolucao(Request $request, Agendamento $agendamento)
    {

        try {
            $validator = Validator::make($request->all(), [
                'id' => 'nullable|integer|exists:agendamento_formularios,cd_formulario',
                'cd_profissional' => 'nullable|integer|exists:profissional,cd_profissional',
                'conteudo' => 'required|string',
                'data' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first()], 400);
            }
            $dados = $validator->validated();
            if (empty($dados['cd_profissional'])) {
                $dados['cd_profissional'] = $request->user()->cd_profissional;
            }
            if (empty($dados['cd_profissional'])) {
                return response()->json(['message' => 'Esse Documento é uso exclusivo de um profissional.'], 400);
            }
            if (empty($dados['data'])) {
                $dados['dt_formulario'] = date('Y-m-d');
            }else{
                $dados['dt_formulario'] = $dados['data'];
            }

            $dados['cd_agendamento'] = $agendamento['cd_agendamento'];
            $dados['cd_usuario'] = $request->user()->cd_usuario;
            $dados['tp_formulario'] = 'EVOLUCAO';
            $dados['conteudo'] = $request['conteudo'];

            $query = [
                'cd_formulario' => $dados['id'] ?? '0',
                'cd_agendamento' =>  $dados['cd_agendamento'],
                'tp_formulario' => 'EVOLUCAO'
            ];


            $refra = DB::transaction(function () use ($query, $dados, $request) {

                unset($dados['id']);
                unset($dados['data']);
                $tabela = AgendamentoFormularios::updateOrCreate($query, $dados);

                $usuario_logado = $request->user();
                $tabela->criarLogCadastro($usuario_logado, 'agendamento', 'pep', $dados['cd_agendamento']);
                return $tabela;
            });

            $retorno = $this->getEvolucao($agendamento['cd_agendamento']);

            return response()->json(['retorno' => $retorno]);
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deleteEvolucao(Request $request, $cod = null)
    {

        try {
            $tabela = AgendamentoFormularios::find($cod);
            $Codigo = $tabela->cd_agendamento;
            $retorno = DB::transaction(function () use ($cod, $Codigo, $request) {
                AgendamentoFormularios::where('cd_formulario', $cod)->delete();
                $usuario_logado = $request->user();
                Log::insert([
                    'usuario_id' => $usuario_logado->cd_usuario,
                    'descricao' => 'Exclusao',
                    'modulo' => 'agendamento',
                    'rotina' => 'pep',
                    'registro_type' => 'App\Model\rpclinica\AgendamentoFormularios',
                    'registro_id' => $cod,
                    'agendamento_id' => $Codigo,
                    'dados' => null,
                    'created_at' => date('Y-m-d H:i'),
                    'updated_at' => date('Y-m-d H:i'),
                ]);
                return true;
            });

            $retorno = $this->getEvolucao($Codigo);
            return response()->json(['retorno' => $retorno]);
        } catch (Exception $e) {
            abort(500);
        }
    }

    public function imprimirEvolucao(Request $request, AgendamentoFormularios $id)
    {
        try {
            $prescricao = $id->load(['agendamento.paciente', 'agendamento.profissional']);
            $agendamento = $prescricao->agendamento;
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.evolucao.impressao',
                compact('prescricao', 'agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('evolucao_' . $prescricao->cd_formulario . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function getEvolucao($agendamento = null)
    {
        return AgendamentoFormularios::where('cd_agendamento', $agendamento)
            ->where('tp_formulario', 'EVOLUCAO')->with('profissional', 'usuario')
            ->selectRaw("agendamento_formularios.*,DATE_FORMAT(created_at, '%Y-%m-%d') as data_formulario,
                  DATE_FORMAT(dt_formulario, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();
    }

    public function modalEvolucao(Request $request, Paciente $paciente)
    {

        $historico = Agendamento::with(['profissional'])->where('cd_paciente', $paciente->cd_paciente)
            ->join('agendamento_formularios', 'agendamento_formularios.cd_agendamento', 'agendamento.cd_agendamento')
            ->where('tp_formulario', 'EVOLUCAO')
            ->leftJoin('usuarios', 'agendamento_formularios.cd_usuario', 'usuarios.cd_usuario');
        if ($request['cd_formulario']) {
            $historico = $historico->where('cd_formulario', $request['cd_formulario']);
        }
        $historico = $historico->orderBy('dt_agenda', 'desc')->get();

        return  view('rpclinica.consultorio.formularios.oftalmologia.evolucao.modal', ['historico' => $historico]);
    }

    /* Evolução Enf */
    public function storeEvolucaoEnf(Request $request, Agendamento $agendamento)
    {

        try {
            $validator = Validator::make($request->all(), [
                'id' => 'nullable|integer|exists:agendamento_formularios,cd_formulario',
                'cd_profissional' => 'nullable|integer|exists:profissional,cd_profissional',
                'conteudo' => 'required|string',
                'data' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first()], 400);
            }
            $dados = $validator->validated();
            if (empty($dados['cd_profissional'])) {
                $dados['cd_profissional'] = $request->user()->cd_profissional;
            }

            if (empty($dados['data'])) {
                $dados['dt_formulario'] = date('Y-m-d');
            }else{
                $dados['dt_formulario'] = $dados['data'];
            }

            $dados['cd_agendamento'] = $agendamento['cd_agendamento'];
            $dados['cd_usuario'] = $request->user()->cd_usuario;
            $dados['tp_formulario'] = 'EVOLUCAO_ENF';
            $dados['conteudo'] = $request['conteudo'];

            $query = [
                'cd_formulario' => $dados['id'] ?? '0',
                'cd_agendamento' =>  $dados['cd_agendamento'],
                'tp_formulario' => 'EVOLUCAO_ENF'
            ];

            $refra = DB::transaction(function () use ($query, $dados, $request) {

                unset($dados['id']);
                unset($dados['data']);
                $tabela = AgendamentoFormularios::updateOrCreate($query, $dados);

                $usuario_logado = $request->user();
                $tabela->criarLogCadastro($usuario_logado, 'agendamento', 'pep', $dados['cd_agendamento']);
                return $tabela;
            });

            $retorno = $this->getEvolucaoEnf($agendamento['cd_agendamento']);

            return response()->json(['retorno' => $retorno]);
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deleteEvolucaoEnf(Request $request, $cod = null)
    {

        try {
            $tabela = AgendamentoFormularios::find($cod);
            $Codigo = $tabela->cd_agendamento;
            $retorno = DB::transaction(function () use ($cod, $Codigo, $request) {
                AgendamentoFormularios::where('cd_formulario', $cod)->delete();
                $usuario_logado = $request->user();
                Log::insert([
                    'usuario_id' => $usuario_logado->cd_usuario,
                    'descricao' => 'Exclusao',
                    'modulo' => 'agendamento',
                    'rotina' => 'pep',
                    'registro_type' => 'App\Model\rpclinica\AgendamentoFormularios',
                    'registro_id' => $cod,
                    'agendamento_id' => $Codigo,
                    'dados' => null,
                    'created_at' => date('Y-m-d H:i'),
                    'updated_at' => date('Y-m-d H:i'),
                ]);
                return true;
            });

            $retorno = $this->getEvolucaoEnf($Codigo);
            return response()->json(['retorno' => $retorno]);
        } catch (Exception $e) {
            abort(500);
        }
    }

    public function imprimirEvolucaoEnf(Request $request, AgendamentoFormularios $id)
    {
        try {
            $evolucao = $id->load(['agendamento.paciente', 'agendamento.profissional']);
            $agendamento = $evolucao->agendamento;
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.evolucao_enf.impressao',
                compact('evolucao', 'agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('evolucao_' . $evolucao->cd_formulario . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function modalEvolucaoEnf(Request $request, Paciente $paciente)
    {

        $historico = Agendamento::with(['profissional'])->where('cd_paciente', $paciente->cd_paciente)
            ->join('agendamento_formularios', 'agendamento_formularios.cd_agendamento', 'agendamento.cd_agendamento')
            ->where('tp_formulario', 'EVOLUCAO_ENF')
            ->leftJoin('usuarios', 'agendamento_formularios.cd_usuario', 'usuarios.cd_usuario');
        if ($request['cd_formulario']) {
            $historico = $historico->where('cd_formulario', $request['cd_formulario']);
        }
        $historico = $historico->orderBy('dt_agenda', 'desc')->get();

        return  view('rpclinica.consultorio.formularios.oftalmologia.evolucao_enf.modal', ['historico' => $historico]);
    }

    public function getEvolucaoEnf($agendamento = null)
    {
        return AgendamentoFormularios::where('cd_agendamento', $agendamento)
            ->where('tp_formulario', 'EVOLUCAO_ENF')->with('profissional', 'usuario')
            ->selectRaw("agendamento_formularios.*,DATE_FORMAT(created_at, '%Y-%m-%d') as data_formulario,
                  DATE_FORMAT(dt_formulario, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();
    }

    /* Ficha Cirurgica */
    public function storeFichaCirurgica(Request $request, Agendamento $agendamento)
    {

        try {
            $validator = Validator::make($request->all(), [
                'id' => 'nullable|integer|exists:agendamento_formularios,cd_formulario',
                'cd_profissional' => 'nullable|integer|exists:profissional,cd_profissional',
                'conteudo' => 'nullable|string',
                'data' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first()], 400);
            }
            $dados = $validator->validated();
            if (empty($dados['cd_profissional'])) {
                $dados['cd_profissional'] = $request->user()->cd_profissional;
            }

            if (empty($dados['data'])) {
                $dados['dt_formulario'] = date('Y-m-d');
            }else{
                $dados['dt_formulario'] = $dados['data'];
            }

            $dados['cd_agendamento'] = $agendamento['cd_agendamento'];
            $dados['cd_usuario'] = $request->user()->cd_usuario;
            $dados['tp_formulario'] = 'FICHA_CIRURGICA';
            $dados['conteudo'] = $request['conteudo'];
            $dados['cirurgia'] = $request['cirurgia'] ?? null;
            $dados['cirurgiao'] = $request['cirurgiao'] ?? null;
            $dados['dt_inicio_cirurgia'] = $request['c_inicio'] ?? null;
            $dados['dt_fim_cirurgia'] = $request['c_termino'] ?? null;
            $dados['anestesista'] = $request['anestesista'] ?? null;
            $dados['tp_anestesia'] = $request['anestesia'] ?? null;
            $dados['dt_inicio_anestesia'] = $request['a_inicio'] ?? null;
            $dados['dt_fim_anestesia'] = $request['a_termino'] ?? null;

            $query = [
                'cd_formulario' => $dados['id'] ?? '0',
                'cd_agendamento' =>  $dados['cd_agendamento'],
                'tp_formulario' => 'FICHA_CIRURGICA'
            ];

            $refra = DB::transaction(function () use ($query, $dados, $request) {

                unset($dados['id']);
                unset($dados['data']);

                $tabela = AgendamentoFormularios::updateOrCreate($query, $dados);

                $usuario_logado = $request->user();
                $tabela->criarLogCadastro($usuario_logado, 'agendamento', 'pep', $dados['cd_agendamento']);
                return $tabela;
            });

            $retorno = $this->getFichaCirurgica($agendamento['cd_agendamento']);

            return response()->json(['retorno' => $retorno]);
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deleteFichaCirurgica(Request $request, $cod = null)
    {

        try {
            $tabela = AgendamentoFormularios::find($cod);
            $Codigo = $tabela->cd_agendamento;
            $retorno = DB::transaction(function () use ($cod, $Codigo, $request) {
                AgendamentoFormularios::where('cd_formulario', $cod)->delete();
                $usuario_logado = $request->user();
                Log::insert([
                    'usuario_id' => $usuario_logado->cd_usuario,
                    'descricao' => 'Exclusao',
                    'modulo' => 'agendamento',
                    'rotina' => 'pep',
                    'registro_type' => 'App\Model\rpclinica\AgendamentoFormularios',
                    'registro_id' => $cod,
                    'agendamento_id' => $Codigo,
                    'dados' => null,
                    'created_at' => date('Y-m-d H:i'),
                    'updated_at' => date('Y-m-d H:i'),
                ]);
                return true;
            });

            $retorno = $this->getFichaCirurgica($Codigo);
            return response()->json(['retorno' => $retorno]);
        } catch (Exception $e) {
            abort(500);
        }
    }

    public function imprimirFichaCirurgica(Request $request, AgendamentoFormularios $id)
    {
        try {
            $ficha = $id->load(['agendamento.paciente', 'agendamento.profissional']);
            $agendamento = $ficha->agendamento;
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.ficha_cirurg.impressao',
                compact('ficha', 'agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('ficha_cirurgica_' . $ficha->cd_formulario . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function modalFichaCirurgica(Request $request, Paciente $paciente)
    {

        $historico = Agendamento::with(['profissional'])->where('cd_paciente', $paciente->cd_paciente)
            ->join('agendamento_formularios', 'agendamento_formularios.cd_agendamento', 'agendamento.cd_agendamento')
            ->where('tp_formulario', 'FICHA_CIRURGICA')
            ->leftJoin('usuarios', 'agendamento_formularios.cd_usuario', 'usuarios.cd_usuario');
        if ($request['cd_formulario']) {
            $historico = $historico->where('cd_formulario', $request['cd_formulario']);
        }
        $historico = $historico->orderBy('dt_agenda', 'desc')->get();

        return  view('rpclinica.consultorio.formularios.oftalmologia.ficha_cirurgica.modal', ['historico' => $historico]);
    }

    public function getFichaCirurgica($agendamento = null)
    {
        return AgendamentoFormularios::where('cd_agendamento', $agendamento)
            ->where('tp_formulario', 'FICHA_CIRURGICA')->with('profissional', 'usuario')
            ->selectRaw("agendamento_formularios.*,DATE_FORMAT(created_at, '%Y-%m-%d') as data_formulario,
                  DATE_FORMAT(dt_formulario, '%d/%m/%Y') as data")->orderByRaw("created_at desc")->get();
    }

    /* Solicitação de Antimicrobianos de Uso Restrito */
    public function imprimirAntimicrobiano(Request $request, Agendamento $id)
    {
        try {
            $agendamento = $id->load(['paciente', 'profissional']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.antimicrobiano.impressao',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('antimicrobiano_' . $agendamento->cd_agendamento . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Termo de Consentimento para Procedimento Cirúrgico */
    public function imprimirTermoCirugico(Request $request, Agendamento $id)
    {
        try {
            $agendamento = $id->load(['paciente', 'profissional', 'procedimento']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.termo_cirurgico.impressao',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('termo_cirurgico_' . $agendamento->cd_agendamento . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Termo de Consentimento para Procedimento Pterígio */
    public function imprimirTermoPterigio(Request $request, Agendamento $id)
    {
        try {
            $agendamento = $id->load(['paciente', 'profissional', 'procedimento']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.termo_pterigio.impressao',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('termo_pterigio_' . $agendamento->cd_agendamento . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Normas para Acompanhantes */
    public function imprimirNormasAcomp(Request $request, Agendamento $id)
    {
        try {
            $agendamento = $id->load(['paciente', 'profissional', 'procedimento']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.normas_acomp.impressao',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('normas_acompanhantes_' . $agendamento->cd_agendamento . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Check List Admissao */
    public function imprimirCheckList(Request $request, Agendamento $id)
    {
        try {
            $agendamento = $id->load(['paciente', 'profissional', 'procedimento']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.checklist_admissao.impressao',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('checklist_admissao_' . $agendamento->cd_agendamento . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Ficha Medicamento / Material */
    public function imprimirFichaMedMat(Request $request, Agendamento $id)
    {
        try {
            $agendamento = $id->load(['paciente', 'profissional', 'procedimento']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.ficha_med_mat.impressao',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('ficha_med_mat_' . $agendamento->cd_agendamento . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Solicitação de Medicamentos Controlados - Bloco Cirúrgico */
    public function imprimirSolicMedControlados(Request $request, Agendamento $id)
    {
        try {
            $agendamento = $id->load(['paciente', 'profissional', 'procedimento']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.med_controlado.impressao',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );

            return $pdf->setPaper('a4', 'portrait')->stream('solicitacao_med_controlados_' . $agendamento->cd_agendamento . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    /* Laudo BPA */
    public function imprimirLaudoBpa(Request $request, Agendamento $id)
    {
        try {

            $agendamento = $id->load(['paciente', 'profissional', 'procedimento', 'convenio']);
            $paciente = $agendamento->paciente;
            $profissional = $agendamento->profissional;
            $empresa = Empresa::find($request->user()->cd_empresa);

            $cod_proc = $request->input('cod_proc');
            $nm_proc = $request->input('nm_proc');
            $qtde = $request->input('qtde');
            $ds_diag = $request->input('ds_diag');
            $cid_principal = $request->input('cid_principal');
            $cid_secundario = $request->input('cid_secundario');
            $cid_causas = $request->input('cid_causas');
            $resumo = $request->input('resumo');
            $justificativa = $request->input('justificativa');
            $tela = null;
            if($request->input('laudo') =='BPA-I'){ $tela = 'impressao_bpa';}
            if($request->input('laudo') =='AMB'){ $tela = 'impressao_amb';}
            if($request->input('laudo') =='AIH'){ $tela = 'impressao_aih';}

            if(!$tela){
                throw new \Exception('Tela inválida.');
            }

            //dd($paciente->toArray());
            return view('rpclinica.consultorio.formularios.oftalmologia.laudo_sus.'.$tela ,
                compact(
                    'request',
                    'agendamento',
                    'paciente',
                    'profissional',
                    'empresa',
                    'cod_proc',
                    'nm_proc',
                    'qtde',
                    'ds_diag',
                    'cid_principal',
                    'cid_secundario',
                    'cid_causas',
                    'resumo',
                    'justificativa'
                ));

            /*
            $pdf = FacadePdf::loadView(
                'rpclinica.consultorio.formularios.oftalmologia.laudo_sus.impressao_bpa',
                compact('agendamento', 'paciente', 'profissional', 'empresa')
            );
            return $pdf->setPaper('a4', 'portrait')->stream('solicitacao_med_controlados_' . $agendamento->cd_agendamento . '.pdf');
            */
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }


    public function storeModeloLaudo(Request $request)
    {
        try {

        if(empty($request['cd_modelo_laudo'])){
            ModeloLaudos::create([
                'nm_modelo' => $request->input('nm_modelo'),
                'cod_proc' => $request->input('cod_proc'),
                'nm_proc' => $request->input('nm_proc'),
                'ds_diag' => $request->input('ds_diag'),
                'cid' => $request->input('cid'),
                'resumo' => $request->input('resumo'),
                'justificativa' => $request->input('justificativa'),
                'cd_usuario' => $request->user()->cd_usuario,
            ]);
        }else{
            ModeloLaudos::where('cd_modelo_laudo', $request['cd_modelo_laudo'])
            ->update([
                'nm_modelo' => $request->input('nm_modelo'),
                'cod_proc' => $request->input('cod_proc'),
                'nm_proc' => $request->input('nm_proc'),
                'ds_diag' => $request->input('ds_diag'),
                'cid' => $request->input('cid'),
                'resumo' => $request->input('resumo'),
                'justificativa' => $request->input('justificativa'),
                'cd_usuario' => $request->user()->cd_usuario,
            ]);
        }

            $modelos_laudos = ModeloLaudos::orderBy('nm_modelo')->get();
            return response()->json(['message' => null, 'modelos_laudos' => $modelos_laudos]);

        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

}

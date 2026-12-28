<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Certificado;
use App\Model\rpclinica\ConfigGeral;
use App\Model\rpclinica\Convenio;
use App\Model\rpclinica\DocumentoPadro;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\Especialidade;
use App\Model\rpclinica\Formulario;
use App\Model\rpclinica\Procedimento;
use App\Model\rpclinica\Profissional;
use App\Model\rpclinica\ProfissionalEspecialidade;
use App\Model\rpclinica\ProfissionalProcedimento;
use App\Model\rpclinica\ProntuarioMenu;
use App\Model\rpclinica\ProntuarioPerfil;
use App\Model\rpclinica\ProntuarioPerfilItens;
use App\Model\rpclinica\Usuario;
use FPDF as GlobalFPDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Route;



class ConfigConsulta extends Controller
{

    public function index(Request $request)
    {
        $query = ProntuarioPerfil::where('cd_usuario', Auth::user()->cd_usuario)
        ->with('itens')->get();
 
        return view('rpclinica.config_consulta.listar', compact('query','request'));
    }

    public function create(Request $request)
    { 
        $query = ProntuarioMenu::where('sn_ativo', 'S')->orderBy('order_menu')
        ->with('itens')->get(); 
        return view('rpclinica.config_consulta.add', compact( 'request', 'query'));
    }
    
    public function store(Request $request)
    { 
        $validator = Validator::make($request->post(), [ 
            'nome' => 'required|string',
            'tipo' => 'required|string|in:C,P,E',
            'padrao' => 'required|string|in:S,N',
            'ativo' => 'required|string|in:S,N',
            'itens' => 'required|array'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            DB::beginTransaction();
            $perfil=ProntuarioPerfil::create([
            'nm_perfil' => $request->post('nome'),
            'tipo' => $request->post('tipo'),
            'sn_padrao' => $request->post('padrao'),
            'sn_ativo' => $request->post('ativo'),
            'cd_usuario' => Auth::user()->cd_usuario,
        ]);
        $this->manterUnicoPadrao($perfil);
        $itens = $request->post('itens');
        foreach ($itens as $item) {
            
            ProntuarioPerfilItens::create([
                'id_perfil' => $perfil->cd_pronturario_perfil,
                'id_menu_item' => $item,
                'cd_usuario' => Auth::user()->cd_usuario,
            ]);
        }

        DB::commit();
        return redirect()->route('config-consulta.listar')->with('success', 'Consulta personalizada criada com sucesso!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Erro ao criar consulta personalizada: ' . $e->getMessage())->withInput();
    }
    }

    /** Tela de edição: o mesmo formulário do cadastro, já preenchido com a consulta personalizada e seus itens */
    public function edit(Request $request, ProntuarioPerfil $perfil)
    {
        $this->autorizarPerfil($perfil);

        $query = ProntuarioMenu::where('sn_ativo', 'S')->orderBy('order_menu')
        ->with('itens')->get();
        $selecionados = $perfil->itens()->pluck('id_menu_item')->map(function ($id) { return (int) $id; })->all();

        return view('rpclinica.config_consulta.add', compact('request', 'query', 'perfil', 'selecionados'));
    }

    public function update(Request $request, ProntuarioPerfil $perfil)
    {
        $this->autorizarPerfil($perfil);

        $validator = Validator::make($request->post(), [
            'nome' => 'required|string',
            'tipo' => 'required|string|in:C,P,E',
            'padrao' => 'required|string|in:S,N',
            'ativo' => 'required|string|in:S,N',
            'itens' => 'required|array'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $perfil->update([
                'nm_perfil' => $request->post('nome'),
                'tipo' => $request->post('tipo'),
                'sn_padrao' => $request->post('padrao'),
                'sn_ativo' => $request->post('ativo'),
            ]);
            $this->manterUnicoPadrao($perfil);

            // Os itens marcados substituem os anteriores
            ProntuarioPerfilItens::where('id_perfil', $perfil->cd_pronturario_perfil)->delete();
            foreach ($request->input('itens', []) as $item) {
                ProntuarioPerfilItens::create([
                    'id_perfil' => $perfil->cd_pronturario_perfil,
                    'id_menu_item' => $item,
                    'cd_usuario' => Auth::user()->cd_usuario,
                ]);
            }

            DB::commit();
            return redirect()->route('config-consulta.listar')->with('success', 'Consulta personalizada atualizada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao atualizar consulta personalizada: ' . $e->getMessage())->withInput();
        }
    }

    /** Exclusão chamada pela listagem (delete_cadastro, via axios): apaga os itens e a consulta personalizada */
    public function delete(ProntuarioPerfil $perfil)
    {
        $this->autorizarPerfil($perfil);

        try {
            DB::beginTransaction();
            ProntuarioPerfilItens::where('id_perfil', $perfil->cd_pronturario_perfil)->delete();
            $perfil->delete();
            DB::commit();

            return response()->json(['message' => 'Consulta personalizada excluída com sucesso!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Erro ao excluir consulta personalizada: ' . $e->getMessage()], 500);
        }
    }

    /** Só uma consulta personalizada pode ser padrão por usuário: ao marcar esta como padrão, as demais deixam de ser */
    private function manterUnicoPadrao(ProntuarioPerfil $perfil)
    {
        if ($perfil->sn_padrao !== 'S') {
            return;
        }
        ProntuarioPerfil::where('cd_usuario', $perfil->cd_usuario)
            ->where('cd_pronturario_perfil', '<>', $perfil->cd_pronturario_perfil)
            ->where('sn_padrao', 'S')
            ->update(['sn_padrao' => 'N']);
    }

    /** Cada usuário só vê (na listagem) e altera as próprias consultas personalizadas */
    private function autorizarPerfil(ProntuarioPerfil $perfil)
    {
        if ((string) $perfil->cd_usuario !== (string) Auth::user()->cd_usuario) {
            abort(403, 'Esta consulta personalizada pertence a outro usuário.');
        }
    }


    public function jsonUpdateFormulario(Request $request)
    {
        $validator = Validator::make($request->post(), [
            'cd_formulario' => 'required|integer|exists:formulario,cd_formulario',
            'nome' => 'required|string',
            'tipo_formulario' => 'required|string|in:ATE,CON,DOC,EXA,RIP',
            'especialidade' => 'sometimes|nullable|integer|exists:especialidade,cd_especialidade',
            'conteudo' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {
            $formulario = Formulario::findOrFail($request->post('cd_formulario'));
            $formulario->update([
                'nm_formulario' => $request->post('nome'),
                'tp_formulario' => $request->post('tipo_formulario'),
                'cd_especialidade' => $request->post('especialidade'),
                'conteudo' => $request->post('conteudo'),
                'exame' => $request->post('exame'),
                'hipotese' => $request->post('hipotese'),
                'conduta' => $request->post('conduta'),
                'sn_header' => $request->post('sn_header'),
                'up_usuario' => $request->user()->cd_usuario,
            ]);

            $formularios = Formulario::with('especialidade')->where('cd_profissional', Auth::user()->cd_profissional)->get();
            foreach($formularios as $idx => $valores){
                $formularios[$idx]['conteudo']=html_entity_decode(strip_tags($valores->conteudo));
                $formularios[$idx]['exame']=html_entity_decode(strip_tags($valores->exame));
                $formularios[$idx]['hipotese']=html_entity_decode(strip_tags($valores->hipotese));
                $formularios[$idx]['conduta']=html_entity_decode(strip_tags($valores->conduta));
            }

            return response()->json([
                'message' => 'Formulario atualizado com sucesso!',
                'formularios' => $formularios,
                'formulario' => $formulario->load('especialidade')
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function jsonDeleteFormulario(Formulario $formulario)
    {
        try {
            $formulario->delete();
        } catch (\Exception $e) {
            abort(500);
        }
    }

    // procedimentos
    public function jsonCreateProcedimento(Request $request) {
        $validator = Validator::make($request->post(), [
            'procedimento' => 'required|integer|exists:procedimento,cd_proc',
            'convenio' => 'required|integer|exists:convenio,cd_convenio',
            'valor' => 'required|currency'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {

            $procedimento = ProfissionalProcedimento::create([
                'cd_profissional' => $request->user()->cd_profissional,
                'cd_proc' => $request->post('procedimento'),
                'cd_convenio' => $request->post('convenio'),
                'vl_proc' => formatCurrencyForDB($request->post('valor')),
                'sn_ativo' => 'S',
                'cd_usuario' => $request->user()->cd_usuario
            ]);

            return response()->json([
                'message' => 'Procedimento criado com sucesso!',
                'procedimento' => $procedimento->load('procedimento', 'convenio')
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function jsonUpdateProcedimento(Request $request) {
        $validator = Validator::make($request->post(), [
            'cd_proc_prof' => 'required|integer|exists:profissional_proc,cd_proc_prof',
            'procedimento' => 'required|integer|exists:procedimento,cd_proc',
            'convenio' => 'required|integer|exists:convenio,cd_convenio',
            'valor' => 'required|currency'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {

            $procedimento = ProfissionalProcedimento::findOrFail($request->post('cd_proc_prof'));
            $procedimento->update([
                'cd_proc' => $request->post('procedimento'),
                'cd_convenio' => $request->post('convenio'),
                'vl_proc' => formatCurrencyForDB($request->post('valor')),
                'up_usuario' => $request->user()->cd_usuario
            ]);

            return response()->json([
                'message' => 'Procedimento atualizado com sucesso!',
                'procedimento' => $procedimento->load('procedimento', 'convenio')
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    // fim procedimentos

    // especialidades
    public function jsonCreateEspecialidade(Request $request) {
        $validator = Validator::make($request->post(), [
            'especialidade' => 'required|integer|exists:especialidade,cd_especialidade',
            'compartilha' => 'nullable|string|in:S,N'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {

            $especialidade = ProfissionalEspecialidade::create([
                'cd_profissional' => $request->user()->cd_profissional,
                'cd_especialidade' => $request->post('especialidade'),
                'sn_compartilha' => ( empty($request->post('compartilha')) ? 'N' : $request->post('compartilha') ),
                'sn_ativo' => 'S',
                'cd_usuario' => $request->user()->cd_usuario
            ]);

            return response()->json([
                'message' => 'Especialidade criado com sucesso!',
                'especialidade' => $especialidade->load('especialidade')
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function jsonUpdateEspecialidade(Request $request) {
        $validator = Validator::make($request->post(), [
            'cd_prof_espec' => 'required|integer|exists:profissional_espec,cd_prof_espec',
            'especialidade' => 'required|integer|exists:especialidade,cd_especialidade',
            'compartilha' => 'nullable|string|in:S,N'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {

            $especialidade = ProfissionalEspecialidade::findOrFail($request->post('cd_prof_espec'));
            $especialidade->update([
                'cd_especialidade' => $request->post('especialidade'),
                'sn_compartilha' => ( empty($request->post('compartilha')) ? 'N' : $request->post('compartilha') ),
                'up_usuario' => $request->user()->cd_usuario
            ]);

            return response()->json([
                'message' => 'Especialidade atualizada com sucesso!',
                'especialidade' => $especialidade->load('especialidade')
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function deleteCertificado(Request $request) {

        try {

            Certificado::whereRaw("cd_profissional = ".$request->user()->cd_profissional)->delete();
            if($request['tipo']=='prontuario'){
                return response()->json([true]);
            }else{
                return redirect()->route('perfil-profi.listar')->with(['success' => 'Certificado deletado  com sucesso!']);
            }


        } catch (\Exception $e) {
            if($request['tipo']=='prontuario'){
                return response()->json(['message' => $e->getMessage()], 500);
            }else{
                return redirect()->route('perfil-profi.listar')->with(['error' => $e->getMessage()]);
            }

        }
    }

    public function relacao_texto(Request $request,$tipo) {

        try {

            return response()->json([
                'texto' => $this->modeloAnamDocumento($tipo)
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }

    }

    public function store_relacao_texto(Request $request,$tipo) {

        try {
            $validator = Validator::make($request->post(), [
                'codigo' => 'nullable|integer|exists:formulario,cd_formulario',
                'conteudo' => 'required',
                'titulo' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first()], 400);
            }

            if(empty($request['codigo'])){
                Formulario::create([
                    'nm_formulario'=> $request['titulo'],
                    'conteudo'=>  $request['conteudo'],
                    'sn_ativo'=> 'S',
                    'cd_profissional'=>$request->user()->cd_profissional,
                    'cd_usuario'=> $request->user()->cd_usuario,
                    'tp_formulario'=> $tipo,
                ]);
            }else{
                Formulario::where('cd_formulario',$request['codigo'])->update([
                    'conteudo'=>  $request['conteudo'],
                    'nm_formulario'=> $request['titulo'],
                ]);
            }


            return response()->json([
                'texto' => $this->modeloAnamDocumento($tipo),
                'documentos' => $this->modeloAnamDocumento('DOC'),
                'anamnese' => $this->modeloAnamDocumento('ATE')
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }

    }

    public function delete_relacao_texto(Request $request,$tipo,$codigo) {

        try {


            Formulario::where('cd_formulario',$codigo)->delete();

            return response()->json([
                'request'=>$request->toArray(),
                'texto' => $this->modeloAnamDocumento($tipo),
                'documentos' => $this->modeloAnamDocumento('DOC'),
                'anamnese' => $this->modeloAnamDocumento('ATE')
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }

    }

    public function modeloAnamDocumento($tipo=null) {

        if(empty($tipo)){  $tipo = "'ATE','DOC'"; }
        $empresa = Empresa::find(auth()->user()->cd_empresa);
        $tpCampo=$empresa->tp_editor_html;

        $dados  = Formulario::where('sn_ativo','S')->whereIn('tp_formulario',[$tipo])
        ->where('cd_profissional',auth()->user()->cd_profissional)->orderBy('nm_formulario')->get()->toArray();

        foreach($dados as $key => $modeloAnam){
            $dados[$key]['exame']= nl2br($modeloAnam['exame']);
            $dados[$key]['hipotese']=nl2br($modeloAnam['hipotese']);
            $dados[$key]['conduta']=nl2br($modeloAnam['conduta']);
            $dados[$key]['conteudo']=nl2br($modeloAnam['conteudo']);
        }

        return $dados;
    }


}

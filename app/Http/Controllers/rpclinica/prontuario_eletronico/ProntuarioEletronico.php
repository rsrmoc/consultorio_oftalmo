<?php

namespace App\Http\Controllers\rpclinica\prontuario_eletronico;

use App\Bibliotecas\IaClaude;
use App\Http\Controllers\Controller;
use App\Http\Controllers\rpclinica\Prontuario;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoSituacao;
use App\Model\rpclinica\AgendamentoSituacaoLog;
use App\Model\rpclinica\Alergias;
use App\Model\rpclinica\Anestesias;
use App\Model\rpclinica\AntecedentesOftalmologicos;
use App\Model\rpclinica\AparelhoCeratometria;
use App\Model\rpclinica\AparelhoMedicao;
use App\Model\rpclinica\AparelhoOlho;
use App\Model\rpclinica\Paciente;
use App\Model\rpclinica\ProntuarioAntecedentes;
use App\Model\rpclinica\ProntuarioCirurgias;
use App\Model\rpclinica\ProntuarioCirurgiasAnteriores;
use App\Model\rpclinica\ProntuarioDadosCirurgia;
use App\Model\rpclinica\ProntuarioDadosAnestesia;
use App\Model\rpclinica\ProntuarioProdutosUtilizados;
use App\Model\rpclinica\ProntuarioPatologiaTratada;
use App\Model\rpclinica\ProntuarioAnotacaoCirurgica;
use App\Model\rpclinica\ProntuarioIntercorrencia;
use App\Model\rpclinica\ProntuarioDiagnostico;
use App\Model\rpclinica\ProntuarioCid;
use App\Model\rpclinica\ProntuarioTriagem;
use App\Model\rpclinica\ProntuarioSolicitacaoCirurgias;
use App\Model\rpclinica\ExameOftalmo;
use App\Model\rpclinica\ProntuarioPacoteExames;
use App\Model\rpclinica\ProntuarioPacoteExamesItem;
use App\Model\rpclinica\ProntuarioSolicitacaoExames;
use App\Model\rpclinica\Farmaco;
use App\Model\rpclinica\ProcedimentoOlho;
use App\Model\rpclinica\ProntuarioTratamento;
use App\Model\rpclinica\ProntuarioTratamentoDose;
use App\Model\rpclinica\ProntuarioTemplateTratamento;
use App\Model\rpclinica\ProntuarioApa;
use App\Model\rpclinica\Especialista;
use App\Model\rpclinica\ProntuarioEncaminhamento;
use App\Model\rpclinica\MedicamentoBase;
use App\Model\rpclinica\ProntuarioPrescricao;
use App\Model\rpclinica\ProntuarioProtocoloPrescricao;
use App\Model\rpclinica\CID;
use App\Model\rpclinica\ProntuarioTemplatesCirur;
use App\Model\rpclinica\ProdutoOlho;
use App\Model\rpclinica\ProntuarioHabitos;
use App\Model\rpclinica\ProntuarioOutroMedic;
use App\Model\rpclinica\ProntuarioAlergias;
use App\Model\rpclinica\ProntuarioBiometria;
use App\Model\rpclinica\ProntuarioBiomicroscopia;
use App\Model\rpclinica\ProntuarioCampoVisual;
use App\Model\rpclinica\ProntuarioCeratometria;
use App\Model\rpclinica\ProntuarioCurvaTensional;
use App\Model\rpclinica\ProntuarioCurvaTensionalHora;
use App\Model\rpclinica\ProntuarioDescricao;
use App\Model\rpclinica\ProntuarioMapeamentoRetina;
use App\Model\rpclinica\ProntuarioMenu;
use App\Model\rpclinica\ProntuarioPerfil;
use App\Model\rpclinica\ProntuarioOctMacula;
use App\Model\rpclinica\ProntuarioOlhos;
use App\Model\rpclinica\ProntuarioPressaoIntraocular;
use App\Model\rpclinica\ProntuarioReflexos;
use App\Model\rpclinica\ProntuarioRefracoes;
use App\Model\rpclinica\ProntuarioReceitaOculos;
use App\Model\rpclinica\ProntuarioLentesContato;
use App\Model\rpclinica\OrientacaoPaciente;
use App\Model\rpclinica\ProntuarioOrientacaoPaciente;
use App\Model\rpclinica\LaudoMedico;
use App\Model\rpclinica\ProntuarioLaudo;
use App\Model\rpclinica\ProntuarioComplementoGlaucoma;
use App\Model\rpclinica\ProntuarioMaisInformacoes;
use App\Model\rpclinica\ProntuarioRetorno;
use App\Model\rpclinica\ProntuarioAtestado;
use App\Model\rpclinica\ProntuarioTomogCornGalilei;
use App\Model\rpclinica\ProntuarioTonometria;
use App\Model\rpclinica\ProntuarioTopografia;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\Profissional;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ProntuarioEletronico extends Controller
{


    public function index(Request $request, $token = null)
    {
        // sem atendimento na URL (/prontuario-eletronico) não há prontuário para abrir
        if (!$token) {
            return redirect()->route('lista.prontuario');
        }

        // a URL traz o código criptografado (Agendamento::tokenProntuario); número puro ou token alterado = 404
        $cd_agendamento = Agendamento::codigoDoTokenProntuario($token);
        if (!$cd_agendamento) {
            abort(404);
        }

        $agendamento = Agendamento::with('paciente', 'profissional','situacao')->findOrFail($cd_agendamento);

        // volta para a página anterior; se ela for o próprio prontuário (ou não houver), vai para a lista
        $voltarComErro = function ($mensagem) use ($request) {
            $anterior = url()->previous();
            $destino = ($anterior && $anterior !== $request->fullUrl() && !str_contains($anterior, '/prontuario-eletronico/'))
                ? $anterior
                : route('lista.prontuario');

            return redirect($destino)->with('error', $mensagem);
        };

        // só o profissional do atendimento abre o prontuário,
        // exceto usuário liberado para todos os agendamentos (sn_todos_agendamentos = 'S')
        $usuario = $request->user();
        $cd_profissional_usuario = $usuario->cd_profissional;
        $todosAgendamentos = $usuario->sn_todos_agendamentos == 'S';
        $mesmoProfissional = $cd_profissional_usuario && (string) $cd_profissional_usuario === (string) $agendamento->cd_profissional;
        if (!$todosAgendamentos && !$mesmoProfissional) {
            return $voltarComErro('Você não tem permissão para acessar esse atendimento.');
        }

        // só atende quando a situação do atendimento está configurada com permite_atender = 'S'
        // ("situacao" é coluna e relação: getRelation pega o objeto da tabela agendamento_situacao)
        if (optional($agendamento->getRelation('situacao'))->permite_atender != 'S') {
            return $voltarComErro('Pelas configurações do sistema, esse status de atendimento não é permitido.');
        }

        // ao abrir o prontuário, o atendimento passa para a situação "em atendimento" (em_atend = 'S')
        if (optional($agendamento->getRelation('situacao'))->em_atend != 'S') {

            $situacao = AgendamentoSituacao::where('em_atend', 'S')->first();
            if (empty($situacao)) {
                return $voltarComErro('Situação de atendimento não configurada no sistema!');
            }

            $dados = ['situacao' => $situacao->cd_situacao];
            // mantém o início original ao reabrir uma consulta
            if (empty($agendamento->dt_inicio)) {
                $dados['dt_inicio'] = date('Y-m-d H:i');
                $dados['usuario_inicio'] = $usuario->cd_usuario;
            }
            // não troca o profissional do atendimento (usuário com sn_todos_agendamentos pode abrir de outro profissional)
            if (empty($agendamento->cd_profissional) && $cd_profissional_usuario) {
                $dados['cd_profissional'] = $cd_profissional_usuario;
            }

            DB::transaction(function () use ($agendamento, $dados, $situacao, $usuario) {
                $agendamento->update($dados);

                AgendamentoSituacaoLog::create([
                    'cd_agendamento' => $agendamento->cd_agendamento,
                    'situacao' => $situacao->cd_situacao,
                    'cd_usuario' => $usuario->cd_usuario,
                ]);
            });

            $agendamento->load('situacao');
        }

        $aparelhoOlho = AparelhoOlho::where('sn_ativo', 'S')->orderBy('nm_aparelho')->get();
        $aparelhoMedicao = AparelhoMedicao::orderBy('nm_aparelho')->get();

        return view("rpclinica.prontuario_eletronico.prontuario", [
            'agendamento' => $agendamento,
            'aparelhoOlho' => $aparelhoOlho,
            'aparelhoMedicao' => $aparelhoMedicao,
            'triagemAnexos' => $this->triagemAnexos($agendamento),
        ]);
    }

    /** Anexos enviados no pré-exame (bloco Triagem Enfermagem), com o nome do exame e do usuário */
    private function triagemAnexos(Agendamento $agendamento)
    {
        return ProntuarioTriagem::where('prontuario_triagem.cd_agendamento', $agendamento->cd_agendamento)
            ->leftJoin('prontuario_menu_itens', 'prontuario_menu_itens.id', 'prontuario_triagem.cd_menu_item')
            ->leftJoin('usuarios', 'usuarios.cd_usuario', 'prontuario_triagem.cd_usuario')
            ->orderBy('prontuario_triagem.created_at', 'desc')
            ->get(['prontuario_triagem.*', 'prontuario_menu_itens.title as nm_exame', 'usuarios.nm_usuario']);
    }

    public function json(Request $request, Agendamento $agendamento )
    {

        // Anamnese oftalmológica
        $prontuario_antecedentes = ProntuarioAntecedentes::where('cd_paciente', $agendamento->cd_paciente)->get();
        $antecedentes = AntecedentesOftalmologicos::orderBy('descricao')->get();
        $cirurgias = ProntuarioCirurgias::orderBy('descricao')->get();
        $cirurgias_anteriores = ProntuarioCirurgiasAnteriores::where('cd_paciente', $agendamento->cd_paciente)->get();
        $dados_cirurgia = ProntuarioDadosCirurgia::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $anestesias = Anestesias::orderBy('nm_anestesia')->get();
        $dados_anestesia = ProntuarioDadosAnestesia::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $produtos_olho = ProdutoOlho::orderBy('nm_produto')->get();
        $produtos_utilizados = ProntuarioProdutosUtilizados::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $patologia_tratada = ProntuarioPatologiaTratada::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $anotacoes_cirurgicas = ProntuarioAnotacaoCirurgica::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $templates_anotacao_cirurgica = ProntuarioTemplatesCirur::where('active', 1)->orderBy('name')->get();
        $intercorrencias = ProntuarioIntercorrencia::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $diagnosticos = ProntuarioDiagnostico::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $cids = ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $solicitacao_cirurgia = ProntuarioSolicitacaoCirurgias::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $exames_oftalmo = ExameOftalmo::orderBy('nm_exame')->get();
        $pacotes_exames = ProntuarioPacoteExames::with('itens')->orderBy('nome')->get();
        $solicitacao_exames = ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $farmacos = Farmaco::orderBy('medicine')->get();
        $procedimentos_olhos = ProcedimentoOlho::orderBy('medicine')->get();
        $templates_tratamento = ProntuarioTemplateTratamento::orderBy('nome')->get();
        $tratamentos = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)->with('doses')->orderBy('id')->get();
        $apa = ProntuarioApa::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $especialistas = Especialista::orderBy('nome')->get();
        $encaminhamentos = ProntuarioEncaminhamento::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $prescricoes = ProntuarioPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $habitos = ProntuarioHabitos::where('cd_paciente', $agendamento->cd_paciente)->get();
        $outros_medicamentos = ProntuarioOutroMedic::where('cd_paciente', $agendamento->cd_paciente)->get();
        $alergias = Alergias::orderBy('descricao')->get();
        $prontuario_alergias = ProntuarioAlergias::where('cd_paciente', $agendamento->cd_paciente)->get();

        // Exames oftalmológicos
        $pressao_intraocular = ProntuarioPressaoIntraocular::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $curvas_tensionais = ProntuarioCurvaTensional::where('cd_agendamento', $agendamento->cd_agendamento)->with('horas')->get();
        $reflexos = ProntuarioReflexos::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $olhos = ProntuarioOlhos::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $descricao = ProntuarioDescricao::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $biomicroscopia = ProntuarioBiomicroscopia::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $mapeamento_retina = ProntuarioMapeamentoRetina::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $tonometria = ProntuarioTonometria::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $refracoes = ProntuarioRefracoes::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $receita_oculos = ProntuarioReceitaOculos::where('cd_agendamento', $agendamento->cd_agendamento)->first();
        $lentes_contato = ProntuarioLentesContato::where('cd_agendamento', $agendamento->cd_agendamento)->first();
        $modelos_orientacao_paciente = OrientacaoPaciente::orderBy('name')->get();
        $orientacoes_paciente = ProntuarioOrientacaoPaciente::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
        $modelos_laudo = LaudoMedico::orderBy('nm_laudo')->get(['id', 'nm_laudo', 'template']);
        $laudos = $this->listaLaudos($agendamento);
        $mais_informacoes = ProntuarioMaisInformacoes::where('cd_agendamento', $agendamento->cd_agendamento)->value('conteudo');
        $retorno_data = optional(ProntuarioRetorno::where('cd_agendamento', $agendamento->cd_agendamento)->first())->dt_retorno;
        $atestados = ProntuarioAtestado::where('cd_agendamento', $agendamento->cd_agendamento)->first();
        $paciente_cpf = optional(Paciente::find($agendamento->cd_paciente))->cpf;
        $complemento_glaucoma = ProntuarioComplementoGlaucoma::where('cd_agendamento', $agendamento->cd_agendamento)->first();
        $biometria = ProntuarioBiometria::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $campo_visual = ProntuarioCampoVisual::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $oct_macula = ProntuarioOctMacula::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $topografia = ProntuarioTopografia::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $tomografia_galilei = ProntuarioTomogCornGalilei::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $ceratometria = ProntuarioCeratometria::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        // Perfil padrão do usuário logado (a regra de um único padrão é por usuário)
        $etapa_padrao= ProntuarioPerfil::where('sn_ativo', 'S')->where('sn_padrao', 'S')
            ->where('cd_usuario', $request->user()->cd_usuario)
            ->first();
        // Sem perfil padrão: $form_padrao fica null e itens_perfil vem vazio, sem quebrar a tela
        $form_padrao = optional($etapa_padrao)->cd_pronturario_perfil;
        $menu = ProntuarioMenu::orderByRaw("order_menu")
        ->with(['itens.itens_perfil' => function ($query) use ($form_padrao) {
            $query->where('Prontuario_perfil_itens.id_perfil', $form_padrao);
        }])
        ->where('sn_ativo','S')
        ->selectRaw("id,menu")->get();
        // Bloco preenchido no atendimento fica sempre visível no menu, mesmo fora do perfil
        $blocos_preenchidos = $this->blocosPreenchidos($agendamento);
        foreach ($menu as $grupo) {
            foreach ($grupo->itens as $item) {
                $item->setAttribute('preenchido', in_array(ltrim((string) $item->div_id, '#'), $blocos_preenchidos, true));
            }
        }
        $aparelho_olho = AparelhoOlho::where('sn_ativo', 'S')->orderBy('nm_aparelho')->get();
        $aparelho_ceratometria = AparelhoCeratometria::where('sn_ativo', 'S')->orderBy('nm_aparelho')->get();
        // Com os itens (id_menu_item) de cada perfil: trocar o perfil no select atualiza o menu sem nova consulta
        $perfil_personalizado = ProntuarioPerfil::where('sn_ativo', 'S')
            ->where('cd_usuario', $request->user()->cd_usuario)
            ->with(['itens' => function ($query) {
                $query->select('id', 'id_perfil', 'id_menu_item');
            }])
            ->orderBy('nm_perfil')
            ->get();

        $historico = Agendamento::where('cd_paciente', $agendamento->cd_paciente)
            ->with('profissional','situacao')
            ->whereNotIn('cd_agendamento', [$agendamento->cd_agendamento])
            ->orderBy('dt_agenda', 'desc')
            ->orderBy('hr_agenda', 'desc')
            ->get();

        return response()->json([
            'antecedentes' => $antecedentes ?? [],
            'prontuario_antecedentes' => $prontuario_antecedentes ?? [],
            'cirurgias' => $cirurgias ?? [],
            'cirurgias_anteriores' => $cirurgias_anteriores ?? [],
            'dados_cirurgia' => $dados_cirurgia ?? [],
            'anestesias' => $anestesias ?? [],
            'dados_anestesia' => $dados_anestesia ?? [],
            'produtos_olho' => $produtos_olho ?? [],
            'produtos_utilizados' => $produtos_utilizados ?? [],
            'patologia_tratada' => $patologia_tratada ?? [],
            'anotacoes_cirurgicas' => $anotacoes_cirurgicas ?? [],
            'templates_anotacao_cirurgica' => $templates_anotacao_cirurgica ?? [],
            'intercorrencias' => $intercorrencias ?? [],
            'diagnosticos' => $diagnosticos ?? [],
            'cids' => $cids ?? [],
            'solicitacao_cirurgia' => $solicitacao_cirurgia ?? [],
            'exames_oftalmo' => $exames_oftalmo ?? [],
            'pacotes_exames' => $pacotes_exames ?? [],
            'solicitacao_exames' => $solicitacao_exames ?? [],
            'farmacos' => $farmacos ?? [],
            'procedimentos_olhos' => $procedimentos_olhos ?? [],
            'templates_tratamento' => $templates_tratamento ?? [],
            'tratamentos' => $tratamentos ?? [],
            'apa' => $apa ?? [],
            'especialistas' => $especialistas ?? [],
            'encaminhamentos' => $encaminhamentos ?? [],
            'prescricoes' => $prescricoes ?? [],
            'habitos' => $habitos ?? [],
            'outros_medicamentos' => $outros_medicamentos ?? [],
            'alergias' => $alergias ?? [],
            'prontuario_alergias' => $prontuario_alergias ?? [],
            'agendamento' => $agendamento->toArray() ?? null,
            'topografia' => $topografia ?? [],
            'pressao_intraocular' => $pressao_intraocular ?? [],
            'curvas_tensionais' => $curvas_tensionais ?? [],
            'campo_visual' => $campo_visual ?? [],
            'oct_macula' => $oct_macula ?? [],
            'menu' => $menu ?? [],
            'perfil_personalizado' => $perfil_personalizado ?? [],
            'biometria' => $biometria ?? [],
            'reflexos' => $reflexos ?? [],
            'tomografia_galilei' => $tomografia_galilei ?? [],
            'ceratometria' => $ceratometria ?? [],
            'olhos' => $olhos ?? [],
            'descricao' => $descricao ?? [],
            'biomicroscopia' => $biomicroscopia ?? [],
            'mapeamento_retina' => $mapeamento_retina ?? [],
            'tonometria' => $tonometria ?? [],
            'refracoes' => $refracoes ?? [],
            'receita_oculos' => $receita_oculos,
            'lentes_contato' => $lentes_contato,
            'modelos_orientacao_paciente' => $modelos_orientacao_paciente ?? [],
            'orientacoes_paciente' => $orientacoes_paciente ?? [],
            'modelos_laudo' => $modelos_laudo ?? [],
            'laudos' => $laudos ?? [],
            'mais_informacoes' => $mais_informacoes,
            'retorno_data' => $retorno_data ? $retorno_data->format('Y-m-d') : null,
            'atestados' => $atestados,
            'paciente_cpf' => $paciente_cpf,
            'complemento_glaucoma' => $complemento_glaucoma,
            'aparelho_olho' => $aparelho_olho ?? [],
            'aparelho_ceratometria' => $aparelho_ceratometria ?? [],
            'historico' => $historico ?? []
        ]);

    }

    // ---------- Impressão de documentos (PDF) ----------

    /** Blocos que têm documento próprio em impressao() (além do registro_atendimento_clinico) */
    private const TIPOS_IMPRESSAO_BLOCO = [
        'bloco-triagem-enfermagem', 'bloco-biomicroscopia', 'bloco-pressao-intraocular', 'bloco-curva-tensional',
        'bloco-gonioscopia', 'bloco-motilidade-ocular-extrinseca', 'bloco-mapeamento-retina',
        'bloco-biometria', 'bloco-retinografia', 'bloco-paquimetria', 'bloco-campo-visual', 'bloco-oct-macula',
        'bloco-oct-nervo-optico', 'bloco-topografia', 'bloco-tomografia-corneana_galilei',
        'bloco-microscopia-especular-corneana', 'bloco-potencial-acuidade-macular', 'bloco-ceratometria',
        'bloco-angiofluoresceinografia-afg', 'bloco-solicitacao-exames', 'bloco-solicitacao-cirurgia', 'bloco-prescricao-medicamentosa',
        'bloco-receita-oculos', 'bloco-lentes-contato', 'bloco-orientacao-paciente', 'bloco-atestados-declaracoes',
        'bloco-complemento-glaucoma', 'bloco-laudos', 'bloco-encaminhamento', 'bloco-apa', 'bloco-solicitacao-tratamento',
    ];

    public function impressao(Request $request, $tipo, Agendamento $agendamento)
    {
        if ($tipo === 'registro_atendimento_clinico') {
            return $this->impressaoRegistroAtendimento($request, $agendamento);
        }

        if ($tipo === 'bloco-triagem-enfermagem') {
            return $this->gerarPdf($request, $agendamento, 'bloco_triagem_enfermagem', 'triagem-enfermagem', [
                'informacoes' => $agendamento->informacoes_adicionais,
                'anexos' => $this->triagemAnexos($agendamento),
            ]);
        }

        if ($tipo === 'bloco-biomicroscopia') {
            return $this->gerarPdf($request, $agendamento, 'bloco_biomicroscopia', 'biomicroscopia', [
                'biomicroscopia' => ProntuarioBiomicroscopia::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->orderByDesc('id')->first(),
            ]);
        }

        if ($tipo === 'bloco-pressao-intraocular') {
            return $this->gerarPdf($request, $agendamento, 'bloco_pressao_intraocular', 'pressao-intraocular', [
                'pressoes' => ProntuarioPressaoIntraocular::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->orderBy('id')->get(),
                'aparelhos' => $this->nomesAparelhos(),
            ]);
        }

        if ($tipo === 'bloco-curva-tensional') {
            $curva = $this->curvaTensionalImpressao($agendamento);
            return $this->gerarPdf($request, $agendamento, 'bloco_curva_tensional', 'curva-tensional', [
                'curva' => $curva,
                'graficoCurva' => $curva ? $this->graficoCurvaTensional($curva->horas) : null,
                'aparelhos' => $this->nomesAparelhos(),
            ]);
        }

        // Exames com um resultado por olho (tabela ProntuarioOlhos): tipo => [cd_exame_olho, título, mensagem sem dados, largura do rótulo]
        $examesPorOlho = [
            'bloco-gonioscopia' => ['gonioscopia', 'Gonioscopia', 'Nenhuma gonioscopia registrada neste atendimento.', '72%'],
            'bloco-motilidade-ocular-extrinseca' => ['motilidade-ocular', 'Motilidade ocular extrínseca',
                'Nenhuma motilidade ocular extrínseca registrada neste atendimento.', '64%'],
        ];
        if (isset($examesPorOlho[$tipo])) {
            [$exame, $titulo, $mensagemVazio, $larguraRotulo] = $examesPorOlho[$tipo];
            return $this->gerarPdf($request, $agendamento, 'bloco_resultado_olhos', \Illuminate\Support\Str::slug($titulo), [
                'exame' => ProntuarioOlhos::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->where('cd_exame_olho', $exame)->orderBy('id')->first(),
                'titulo' => $titulo,
                'mensagemVazio' => $mensagemVazio,
                'larguraRotulo' => $larguraRotulo,
            ]);
        }

        // Exames complementares avulsos (mesmo conteúdo do registro de atendimento):
        // tipo (id do bloco na tela) => [título, mensagem sem dados, largura dos rótulos "Olho direito/esquerdo"]
        $examesComplementares = [
            'bloco-biometria' => ['Biometria', 'Nenhuma biometria registrada neste atendimento.', null],
            'bloco-retinografia' => ['Retinografia', 'Nenhuma retinografia registrada neste atendimento.', '78%'],
            'bloco-paquimetria' => ['Paquimetria', 'Nenhuma paquimetria registrada neste atendimento.', '75%'],
            'bloco-campo-visual' => ['Campo visual', 'Nenhum campo visual registrado neste atendimento.', null],
            'bloco-oct-macula' => ['OCT (Tomografia de Coerência Óptica) de Mácula', 'Nenhum OCT de mácula registrado neste atendimento.', null],
            'bloco-oct-nervo-optico' => ['OCT de Nervo Óptico', 'Nenhum OCT de nervo óptico registrado neste atendimento.', '78%'],
            'bloco-topografia' => ['Topografia', 'Nenhuma topografia registrada neste atendimento.', null],
            'bloco-tomografia-corneana_galilei' => ['Tomografia de Córnea (Galilei)',
                'Nenhuma tomografia de córnea (Galilei) registrada neste atendimento.', null],
            'bloco-microscopia-especular-corneana' => ['Microscopia Especular de Córnea',
                'Nenhuma microscopia especular de córnea registrada neste atendimento.', '69%'],
            'bloco-potencial-acuidade-macular' => ['Potencial de Acuidade Macular (PAM)',
                'Nenhum potencial de acuidade macular registrado neste atendimento.', '62%'],
            'bloco-ceratometria' => ['Ceratometria', 'Nenhuma ceratometria registrada neste atendimento.', null],
            'bloco-angiofluoresceinografia-afg' => ['Angiofluoresceinografia (AFG)',
                'Nenhuma angiofluoresceinografia registrada neste atendimento.', null],
        ];
        if (isset($examesComplementares[$tipo])) {
            [$titulo, $mensagemVazio, $larguraRotulo] = $examesComplementares[$tipo];
            // Nome do arquivo pelo id do bloco ("bloco-oct-macula" => "oct-macula-123.pdf")
            return $this->gerarPdf($request, $agendamento, 'bloco_exame_complementar', Str::slug(Str::after($tipo, 'bloco-')), [
                'titulo' => $titulo,
                'exame' => $this->examesComplementaresImpressao($agendamento, [$tipo])[$tipo] ?? null,
                'mensagemVazio' => $mensagemVazio,
                'larguraRotulo' => $larguraRotulo,
            ]);
        }

        // Blocos da conduta: mesmos dados da seção CONDUTA do registro de atendimento
        if ($tipo === 'bloco-solicitacao-exames') {
            $exames = $this->condutaImpressao($agendamento)['exames'];
            return $this->gerarPdf($request, $agendamento, 'bloco_lista_numerada', 'solicitacao-exames', [
                'titulo' => 'Solicitação de Exames',
                'itens' => $exames['itens'] ?? [],
                'observacao' => $exames['observacao'] ?? null,
                'contagem' => ['exame solicitado', 'exames solicitados'],
                'mensagemVazio' => 'Nenhum exame solicitado neste atendimento.',
            ]);
        }

        if ($tipo === 'bloco-solicitacao-cirurgia') {
            return $this->gerarPdf($request, $agendamento, 'bloco_lista_numerada', 'solicitacao-cirurgia', [
                'titulo' => 'Solicitação de Cirurgia',
                'itens' => $this->condutaImpressao($agendamento)['cirurgias'],
                'contagem' => ['procedimento solicitado', 'procedimentos solicitados'],
                'mensagemVazio' => 'Nenhuma cirurgia solicitada neste atendimento.',
            ]);
        }

        if ($tipo === 'bloco-prescricao-medicamentosa') {
            return $this->impressaoPrescricao($request, $agendamento);
        }

        if ($tipo === 'bloco-receita-oculos') {
            return $this->gerarPdf($request, $agendamento, 'bloco_receita_oculos', 'prescricao-oculos', [
                'oculos' => $this->condutaImpressao($agendamento)['oculos'],
            ]);
        }

        if ($tipo === 'bloco-lentes-contato') {
            return $this->impressaoLentesContato($request, $agendamento);
        }

        if ($tipo === 'bloco-orientacao-paciente') {
            return $this->gerarPdf($request, $agendamento, 'bloco_orientacao_paciente', 'orientacao-paciente', [
                'orientacoes' => $this->condutaImpressao($agendamento)['orientacoes'],
            ]);
        }

        if ($tipo === 'bloco-atestados-declaracoes') {
            return $this->impressaoAtestados($request, $agendamento);
        }

        if ($tipo === 'bloco-complemento-glaucoma') {
            return $this->gerarPdf($request, $agendamento, 'bloco_complemento_glaucoma', 'programa-glaucoma', [
                'glaucoma' => $this->complementoGlaucomaImpressao($request, $agendamento),
                'semPaginacao' => true,
                'marcaDagua' => false,
            ]);
        }

        if ($tipo === 'bloco-laudos') {
            return $this->gerarPdf($request, $agendamento, 'bloco_laudos', 'laudo-medico', [
                'laudos' => $this->condutaImpressao($agendamento)['laudos'],
            ]);
        }

        if ($tipo === 'bloco-encaminhamento') {
            return $this->gerarPdf($request, $agendamento, 'bloco_lista_numerada', 'encaminhamento', [
                'titulo' => 'Encaminhamento',
                'itens' => $this->condutaImpressao($agendamento)['encaminhamentos'],
                'cabecalho' => 'Encaminho para avaliação de',
                'mensagemVazio' => 'Nenhum encaminhamento registrado neste atendimento.',
            ]);
        }

        if ($tipo === 'bloco-apa') {
            return $this->gerarPdf($request, $agendamento, 'bloco_lista_numerada', 'avaliacao-pre-anestesica', [
                'titulo' => 'Avaliação pré-anestésica',
                'itens' => $this->condutaImpressao($agendamento)['apa'],
                'contagem' => ['exame solicitado', 'exames solicitados'],
                'mensagemVazio' => 'Nenhum exame de avaliação pré-anestésica solicitado neste atendimento.',
            ]);
        }

        if ($tipo === 'bloco-solicitacao-tratamento') {
            return $this->gerarPdf($request, $agendamento, 'bloco_solicitacao_tratamento', 'solicitacao-tratamento', [
                'tratamentos' => $this->condutaImpressao($agendamento)['tratamentos'],
            ]);
        }

        if ($tipo === 'bloco-mapeamento-retina') {
            return $this->gerarPdf($request, $agendamento, 'bloco_mapeamento_retina', 'mapeamento-retina', [
                'mapeamento' => ProntuarioMapeamentoRetina::where('cd_agendamento', $agendamento->cd_agendamento)
                    ->orderBy('id')->first(),
            ]);
        }

        abort(404, 'Documento não encontrado.');
    }

    /**
     * Modal "Impressão de documentos": registro de atendimento (sempre disponível, desmarcado) e os documentos
     * da conduta que têm conteúdo neste atendimento (já marcados), na ordem dos blocos da tela.
     */
    public function documentosImpressao(Agendamento $agendamento)
    {
        return response()->json(['documentos' => $this->documentosParaImprimir($agendamento)]);
    }

    /** Imprime de uma vez os documentos marcados no modal: um PDF só, na ordem da lista (?tipos=tipo1,tipo2,...) */
    public function impressaoLote(Request $request, Agendamento $agendamento)
    {
        $pedidos = array_filter(explode(',', (string) $request->query('tipos', '')));
        $tipos = array_values(array_intersect(array_column($this->documentosParaImprimir($agendamento), 'tipo'), $pedidos));
        if (!$tipos) {
            abort(422, 'Nenhum documento selecionado para impressão.');
        }

        // Cada documento é gerado exatamente como na impressão individual (marca d'água, numeração, vias...)
        $pdfs = [];
        foreach ($tipos as $tipo) {
            $pdfs[] = $this->impressao($request, $tipo, $agendamento)->getContent();
        }

        return $this->respostaPdf(count($pdfs) === 1 ? $pdfs[0] : $this->juntarPdfs($pdfs),
            'documentos-' . $agendamento->cd_agendamento . '.pdf');
    }

    /** Lista do modal de impressão: [tipo, titulo, marcado]; os documentos da conduta só entram se estiverem preenchidos */
    private function documentosParaImprimir(Agendamento $agendamento)
    {
        $documentos = [['tipo' => 'registro_atendimento_clinico', 'titulo' => 'Registro de atendimento clínico', 'marcado' => false]];
        foreach ($this->documentosConduta($agendamento) as $tipo => [$titulo, $preenchido]) {
            if ($preenchido) {
                $documentos[] = ['tipo' => $tipo, 'titulo' => $titulo, 'marcado' => true];
            }
        }
        return $documentos;
    }

    /**
     * Blocos do prontuário com conteúdo neste atendimento (ids sem "#", como no div_id do menu).
     * Segue as mesmas regras do Registro de atendimento clínico para decidir o que imprimir.
     */
    private function blocosPreenchidos(Agendamento $agendamento)
    {
        $cd = $agendamento->cd_agendamento;
        $tem = function ($v) { return $v !== null && trim((string) $v) !== ''; };
        $temTexto = function ($html) { return trim(str_replace('&nbsp;', ' ', strip_tags((string) $html))) !== ''; };
        $temOlho = function ($reg) use ($tem) { return $reg && ($tem($reg->od) || $tem($reg->oe)); };
        $temCampos = function ($reg, array $colunas) use ($tem) {
            if (!$reg) return false;
            foreach ($colunas as $coluna) {
                if ($tem($reg->{$coluna})) return true;
            }
            return false;
        };

        $olhos = ProntuarioOlhos::where('cd_agendamento', $cd)
            ->whereIn('cd_exame_olho', ['avsc', 'avcc', 'gonioscopia', 'esquiascopia', 'motilidade-ocular'])
            ->get()->keyBy('cd_exame_olho');
        $refracoes = ProntuarioRefracoes::where('cd_agendamento', $cd)->orderBy('id')->get()->keyBy('cd_exame');
        $descricoes = ProntuarioDescricao::where('cd_agendamento', $cd)
            ->whereIn('cd_exame_olho', ['cover_test', 'inf_adicionais', 'campo_confrontacao', 'teste_sensibilidade'])
            ->pluck('ds_exame', 'cd_exame_olho');
        $biomicroscopia = ProntuarioBiomicroscopia::where('cd_agendamento', $cd)->orderByDesc('id')->first();
        $mapeamento = ProntuarioMapeamentoRetina::where('cd_agendamento', $cd)->orderBy('id')->first();
        $curva = $this->curvaTensionalImpressao($agendamento);

        $camposObjetiva = ['esferico', 'cilindrico', 'eixo', 'adicao'];
        $camposSubjetiva = array_merge($camposObjetiva, ['av', 'dp']);
        $temRefracao = function ($exame, array $campos) use ($refracoes, $temCampos) {
            $colunas = [];
            foreach ($campos as $campo) {
                $colunas[] = $campo . '_od';
                $colunas[] = $campo . '_oe';
            }
            return $temCampos($refracoes->get($exame), $colunas);
        };
        $temTextoLista = function ($registros) use ($temTexto) {
            return $registros->contains(function ($r) use ($temTexto) { return $temTexto($r->conteudo); });
        };

        $blocos = [
            // Anamnese oftalmológica (blocos do paciente, como na tela)
            'bloco-triagem-enfermagem' => $temTexto($agendamento->informacoes_adicionais)
                || ProntuarioTriagem::where('cd_agendamento', $cd)->exists(),
            'bloco-historia-doenca-atual' => $temTexto($agendamento->hist_oft),
            'bloco-anamnese' => $temTexto($agendamento->anamnese),
            'bloco-antecedentes-oftalmologicos' => ProntuarioAntecedentes::where('cd_paciente', $agendamento->cd_paciente)->exists(),
            'bloco-cirurgias-oftalmologicas-anteriores' => ProntuarioCirurgiasAnteriores::where('cd_paciente', $agendamento->cd_paciente)->exists(),
            'bloco-habitos-de-vida' => ProntuarioHabitos::where('cd_paciente', $agendamento->cd_paciente)->exists(),
            'bloco-outros-medicamentos-em-uso' => ProntuarioOutroMedic::where('cd_paciente', $agendamento->cd_paciente)->exists(),
            'bloco-alergias' => ProntuarioAlergias::where('cd_paciente', $agendamento->cd_paciente)->exists(),

            // Exames oftalmológicos
            'bloco-avsc' => $temOlho($olhos->get('avsc')),
            'bloco-avcc' => $temOlho($olhos->get('avcc')),
            'bloco-tonometria' => ProntuarioTonometria::where('cd_agendamento', $cd)->get()->contains($temOlho),
            'bloco-refracao-dinamica' => $temRefracao('autoref_dinamica', $camposObjetiva),
            'bloco-refracao-estatica' => $temRefracao('autoref_estatica', $camposObjetiva),
            'bloco-refracao-dinamica-sugestiva' => $temRefracao('refracao_dinamica', $camposSubjetiva),
            'bloco-refracao-estatica-sugestiva' => $temRefracao('refracao_estatica', $camposSubjetiva),
            'bloco-biomicroscopia' => $biomicroscopia && !empty($biomicroscopia->linhasImpressao()),
            'bloco-pressao-intraocular' => ProntuarioPressaoIntraocular::where('cd_agendamento', $cd)->get()->contains($temOlho),
            'bloco-curva-tensional' => $curva && ($curva->horas->contains($temOlho) || $tem($curva->ds_laudo)),
            'bloco-gonioscopia' => $temOlho($olhos->get('gonioscopia')),
            'bloco-esquiascopia' => $temOlho($olhos->get('esquiascopia')),
            'bloco-mapeamento-retina' => $mapeamento && !empty($mapeamento->linhasImpressao()),
            'bloco-motilidade-ocular-extrinseca' => $temOlho($olhos->get('motilidade-ocular')),
            'bloco-cover-test' => $tem($descricoes->get('cover_test')),
            'bloco-reflexos' => $temCampos(ProntuarioReflexos::where('cd_agendamento', $cd)->orderBy('id')->first(), [
                'fotomotor_direto_od', 'fotomotor_direto_oe', 'consensual_od', 'consensual_oe', 'dpar_od', 'dpar_oe',
            ]),
            'bloco-informacoes-adicionais' => $tem($descricoes->get('inf_adicionais')),
            'bloco-campo-confrontacao' => $tem($descricoes->get('campo_confrontacao')),
            'bloco-teste-sensibilidade-mimica-facial' => $tem($descricoes->get('teste_sensibilidade')),

            // Informações cirúrgicas
            'bloco-dados-cirurgia' => ProntuarioDadosCirurgia::where('cd_agendamento', $cd)->exists(),
            'bloco-anestesia' => ProntuarioDadosAnestesia::where('cd_agendamento', $cd)->exists(),
            'bloco-produtos-utilizados' => ProntuarioProdutosUtilizados::where('cd_agendamento', $cd)->exists(),
            'bloco-patologia-tratada' => ProntuarioPatologiaTratada::where('cd_agendamento', $cd)->exists(),
            'bloco-anotacao-cirurgica' => $temTextoLista(ProntuarioAnotacaoCirurgica::where('cd_agendamento', $cd)->get()),
            'bloco-intercorrencias' => $temTextoLista(ProntuarioIntercorrencia::where('cd_agendamento', $cd)->get()),

            // Diagnóstico
            'bloco-hipotese-diagnostica' => $temTextoLista(ProntuarioDiagnostico::where('cd_agendamento', $cd)->get()),
            'bloco-cid' => ProntuarioCid::where('cd_agendamento', $cd)->exists(),

            // Conduta sem documento próprio
            'bloco-mais-informacoes' => $temTexto(ProntuarioMaisInformacoes::where('cd_agendamento', $cd)->value('conteudo')),
            'bloco-retorno' => $tem(optional(ProntuarioRetorno::where('cd_agendamento', $cd)->first())->dt_retorno),
        ];

        // Exames complementares: só vêm os que têm algum valor. Na tela a microscopia especular usa o id "form-..."
        foreach (array_keys($this->examesComplementaresImpressao($agendamento)) as $bloco) {
            $blocos[$bloco === 'bloco-microscopia-especular-corneana' ? 'form-microscopia-especular-corneana' : $bloco] = true;
        }

        // Conduta com documento (mesma regra do modal de impressão)
        foreach ($this->documentosConduta($agendamento) as $bloco => [$titulo, $preenchido]) {
            $blocos[$bloco] = $preenchido;
        }

        return array_keys(array_filter($blocos));
    }

    /** Documentos da conduta: bloco (o mesmo tipo de impressaoDocumentos) => [título no modal de impressão, tem conteúdo?] */
    private function documentosConduta(Agendamento $agendamento)
    {
        $conduta = $this->condutaImpressao($agendamento);

        $glaucoma = ProntuarioComplementoGlaucoma::where('cd_agendamento', $agendamento->cd_agendamento)->orderByDesc('id')->first();
        $glaucomaPreenchido = $glaucoma && (
            collect($glaucoma->medicamentos ?: [])->contains(function ($linha) {
                return collect((array) $linha)->filter(function ($v) { return trim((string) $v) !== ''; })->isNotEmpty();
            })
            || trim(strip_tags((string) $glaucoma->anamnese)) !== ''
            || trim((string) $glaucoma->relato_tratamento) !== ''
        );

        return [
            'bloco-solicitacao-exames' => ['Solicitação de exames', !empty($conduta['exames'])],
            'bloco-solicitacao-tratamento' => ['Solicitação de tratamento', !empty($conduta['tratamentos'])],
            'bloco-apa' => ['Avaliação pré-anestésica (APA)', !empty($conduta['apa'])],
            'bloco-solicitacao-cirurgia' => ['Solicitação de cirurgia', !empty($conduta['cirurgias'])],
            'bloco-encaminhamento' => ['Encaminhamento', !empty($conduta['encaminhamentos'])],
            'bloco-prescricao-medicamentosa' => ['Prescrição medicamentosa', !empty($conduta['prescricoes'])],
            'bloco-receita-oculos' => ['Prescrição de óculos', !empty($conduta['oculos'])],
            'bloco-lentes-contato' => ['Adaptação de lentes de contato', !empty($conduta['lentes_contato'])],
            'bloco-orientacao-paciente' => ['Orientação ao paciente', !empty($conduta['orientacoes'])],
            'bloco-atestados-declaracoes' => ['Atestados / Declarações', !empty($conduta['atestados'])],
            'bloco-laudos' => ['Laudo médico', !empty($conduta['laudos'])],
            'bloco-complemento-glaucoma' => ['Complemento de glaucoma (Programa Glaucoma)', $glaucomaPreenchido],
        ];
    }

    /** A tela carrega a primeira curva do atendimento; os documentos usam a mesma */
    private function curvaTensionalImpressao(Agendamento $agendamento)
    {
        return ProntuarioCurvaTensional::where('cd_agendamento', $agendamento->cd_agendamento)
            ->with(['horas' => function ($q) { $q->orderBy('id'); }])->orderBy('id')->first();
    }

    /** Nomes dos aparelhos de medição: tabela aparelho_medicao + valores fixos usados em alguns selects da tela */
    private function nomesAparelhos()
    {
        return AparelhoMedicao::pluck('nm_aparelho', 'cd_aparelho')->all()
            + ['tonometro_de_sopro' => 'Tonômetro de sopro', 'tonopen' => 'Tonopen'];
    }

    private function impressaoRegistroAtendimento(Request $request, Agendamento $agendamento)
    {
        // Os blocos da anamnese são do paciente (como na tela); o CID é do atendimento
        $dados = [
            'historia_atual' => $agendamento->hist_oft,
            'anamnese' => $agendamento->anamnese,
            'antecedentes' => ProntuarioAntecedentes::where('cd_paciente', $agendamento->cd_paciente)->orderBy('cd_antec_oft')->get(),
            'cirurgias' => ProntuarioCirurgiasAnteriores::where('cd_paciente', $agendamento->cd_paciente)->orderBy('cd_cirg_ant_oft')->get(),
            'habitos' => ProntuarioHabitos::where('cd_paciente', $agendamento->cd_paciente)->orderBy('cd_habito')->get(),
            'outros_medicamentos' => ProntuarioOutroMedic::where('cd_paciente', $agendamento->cd_paciente)->orderBy('id')->get(),
            'alergias' => ProntuarioAlergias::where('cd_paciente', $agendamento->cd_paciente)->orderBy('id')->get(),
            'cids' => ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderByDesc('predominante')->orderBy('id')->get(),
            // Exames oftalmológicos: do atendimento
            'olhos' => ProntuarioOlhos::where('cd_agendamento', $agendamento->cd_agendamento)
                ->whereIn('cd_exame_olho', ['avsc', 'avcc', 'gonioscopia', 'esquiascopia', 'motilidade-ocular'])
                ->orderBy('id')->get()->keyBy('cd_exame_olho'),
            'refracoes' => ProntuarioRefracoes::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')->get()->keyBy('cd_exame'),
            'tonometria' => ProntuarioTonometria::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('horario')->orderBy('id')->get(),
            'biomicroscopia' => ProntuarioBiomicroscopia::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderByDesc('id')->first(),
            'pressao_intraocular' => ProntuarioPressaoIntraocular::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')->get(),
            'curva_tensional' => $this->curvaTensionalImpressao($agendamento),
            'mapeamento_retina' => ProntuarioMapeamentoRetina::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')->first(),
            'reflexos' => ProntuarioReflexos::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')->first(),
            'descricoes' => ProntuarioDescricao::where('cd_agendamento', $agendamento->cd_agendamento)
                ->whereIn('cd_exame_olho', ['cover_test', 'inf_adicionais', 'campo_confrontacao', 'teste_sensibilidade'])
                ->pluck('ds_exame', 'cd_exame_olho'),
        ];

        $dados['exames_complementares'] = array_values($this->examesComplementaresImpressao($agendamento));

        // Informações cirúrgicas: do atendimento
        $cd = $agendamento->cd_agendamento;
        $dados['dados_cirurgia'] = ProntuarioDadosCirurgia::where('cd_agendamento', $cd)->orderBy('id')->get();
        $dados['anestesias'] = ProntuarioDadosAnestesia::where('cd_agendamento', $cd)->orderBy('id')->get();
        $dados['produtos_utilizados'] = ProntuarioProdutosUtilizados::where('cd_agendamento', $cd)->orderBy('id')->get();
        $dados['patologias_tratadas'] = ProntuarioPatologiaTratada::where('cd_agendamento', $cd)->orderBy('id')->get();
        $dados['anotacoes_cirurgicas'] = ProntuarioAnotacaoCirurgica::where('cd_agendamento', $cd)->orderBy('id')->get();
        $dados['intercorrencias'] = ProntuarioIntercorrencia::where('cd_agendamento', $cd)->orderBy('id')->get();
        $dados['hipoteses_diagnosticas'] = ProntuarioDiagnostico::where('cd_agendamento', $cd)->orderBy('id')->get();
        $dados['conduta'] = $this->condutaImpressao($agendamento);

        $aparelhos = $this->nomesAparelhos();

        $graficoCurva = $dados['curva_tensional'] ? $this->graficoCurvaTensional($dados['curva_tensional']->horas) : null;

        return $this->gerarPdf($request, $agendamento, 'registro_atendimento_clinico', 'registro-atendimento', [
            'dados' => $dados,
            'aparelhos' => $aparelhos,
            'graficoCurva' => $graficoCurva,
        ]);
    }

    /**
     * Exames complementares do atendimento, na ordem do documento, só os que têm algum valor,
     * indexados pelo id do bloco na tela ("bloco-biometria"...). $somente limita aos blocos pedidos.
     * Cada item: ['tipo' => 'olhos', 'titulo', 'reg'] (um resultado por olho) ou
     * ['tipo' => 'tabela', 'titulo', 'aparelho' => [rótulo, nome]|null, 'colunas', 'centro', 'larguraRotulo',
     *  'linhas' => [[rótulo, [valores]]], 'textos' => [[rótulo, texto]]].
     */
    private function examesComplementaresImpressao(Agendamento $agendamento, array $somente = null)
    {
        $cd = $agendamento->cd_agendamento;
        $quer = function ($bloco) use ($somente) { return $somente === null || in_array($bloco, $somente, true); };
        $tem = function ($v) { return $v !== null && trim((string) $v) !== ''; };
        // Junta as partes preenchidas ("13 D · 2 mm · a 3°")
        $juntar = function (array $partes, $separador) use ($tem) {
            $partes = array_filter($partes, function ($p) use ($tem) { return $tem($p[1]); });
            return implode($separador, array_map(function ($p) { return sprintf($p[0], trim((string) $p[1])); }, $partes));
        };
        $tabela = function ($titulo, array $linhas, array $opcoes = []) use ($tem) {
            $linhas = array_values(array_filter($linhas, function ($l) use ($tem) {
                return count(array_filter($l[1], $tem)) > 0;
            }));
            $textos = array_values(array_filter($opcoes['textos'] ?? [], function ($t) use ($tem) { return $tem($t[1]); }));
            $aparelho = $opcoes['aparelho'] ?? null;
            if (empty($linhas) && empty($textos) && !($aparelho && $tem($aparelho[1]))) return null;
            return [
                'tipo' => 'tabela',
                'titulo' => $titulo,
                'aparelho' => ($aparelho && $tem($aparelho[1])) ? $aparelho : null,
                'colunas' => $opcoes['colunas'] ?? ['Olho direito', 'Olho esquerdo'],
                'centro' => $opcoes['centro'] ?? true,
                'larguraRotulo' => $opcoes['larguraRotulo'] ?? '20%',
                'linhas' => $linhas,
                'textos' => $textos,
            ];
        };

        // Exames com um resultado por olho (tabela ProntuarioOlhos): bloco => [cd_exame_olho, título]
        $examesOlhos = array_filter([
            'bloco-retinografia' => ['retinografia', 'Retinografia'],
            'bloco-paquimetria' => ['paquimetria', 'Paquimetria'],
            'bloco-oct-nervo-optico' => ['oct_nervo_optico', 'OCT de nervo óptico'],
            'bloco-microscopia-especular-corneana' => ['micro_esp_cornea', 'Microscopia especular de córnea'],
            'bloco-potencial-acuidade-macular' => ['pot_acuid_macular', 'Potencial de acuidade macular (PAM)'],
            'bloco-oct-segmento-anterior' => ['oct_seg_anterior', 'OCT de segmento anterior'],
            'bloco-oct-a' => ['oct_a', 'OCT-A (angiotomografia de coerência óptica)'],
            'bloco-tomografia-corneana_pentacam' => ['tomog_corn_pent', 'Tomografia de córnea (Pentacam)'],
            'bloco-indocianinografia-icg' => ['indocianinog_icg', 'Indocianinografia (ICG)'],
            'bloco-angiofluoresceinografia-afg' => ['angiofluoresc_afg', 'Angiofluoresceinografia (AFG)'],
            'bloco-usg-ocular' => ['usg_ocular', 'USG ocular'],
            'bloco-eletrorretinograma-erg-campo-total' => ['erg_campo_total', 'Eletrorretinograma (ERG) de campo total'],
            'bloco-eletrorretinograma-erg-multifocal' => ['erg_multifocal', 'ERG multifocal'],
            'bloco-potencial-visual-evocado-pve' => ['pve', 'Potencial visual evocado (PVE)'],
            'bloco-pve-de-varredura' => ['pve_varredura', 'PVE varredura'],
        ], $quer, ARRAY_FILTER_USE_KEY);
        $olhos = empty($examesOlhos) ? collect() : ProntuarioOlhos::where('cd_agendamento', $cd)
            ->whereIn('cd_exame_olho', array_column($examesOlhos, 0))->orderBy('id')->get()->keyBy('cd_exame_olho');
        $olho = function ($bloco) use ($olhos, $examesOlhos, $tem) {
            if (!isset($examesOlhos[$bloco])) return null;
            [$chave, $titulo] = $examesOlhos[$bloco];
            $reg = $olhos->get($chave);
            return ($reg && ($tem($reg->od) || $tem($reg->oe))) ? ['tipo' => 'olhos', 'titulo' => $titulo, 'reg' => $reg] : null;
        };

        // Biometria: uma linha por medida
        $biometria = $quer('bloco-biometria') ? $tabela('Biometria', ProntuarioBiometria::where('cd_agendamento', $cd)->orderBy('id')->get()
            ->map(function ($m) { return [$m->descricao, [$m->od, $m->oe]]; })->all()) : null;

        $cv = $quer('bloco-campo-visual') ? ProntuarioCampoVisual::where('cd_agendamento', $cd)->orderBy('id')->first() : null;
        $campoVisual = $cv ? $tabela('Campo visual', [
            ['Direito', [$cv->md_d, $cv->psd_d]],
            ['Esquerdo', [$cv->md_e, $cv->psd_e]],
        ], [
            'aparelho' => ['Aparelho', ['humphrey' => 'Humphrey', 'octopus' => 'Octopus'][$cv->id_aparelho] ?? ucfirst((string) $cv->id_aparelho)],
            'colunas' => ['MD (dB)', 'PSD (dB)'],
            'textos' => [['Laudo do olho direito', $cv->laudo_d], ['Laudo do olho esquerdo', $cv->laudo_e], ['Observação', $cv->obs]],
        ]) : null;

        $oct = $quer('bloco-oct-macula') ? ProntuarioOctMacula::where('cd_agendamento', $cd)->orderBy('id')->first() : null;
        $octMacula = $oct ? $tabela('OCT de mácula', [
            ['Direito', [$oct->resultado_od]],
            ['Esquerdo', [$oct->resultado_oe]],
        ], [
            'colunas' => ['Espessura central foveal'],
            'textos' => [['Observação do olho direito', $oct->obs_od], ['Observação do olho esquerdo', $oct->obs_oe]],
        ]) : null;

        $topo = $quer('bloco-topografia') ? ProntuarioTopografia::where('cd_agendamento', $cd)->orderBy('id')->first() : null;
        $topografia = null;
        if ($topo) {
            $k = function ($nome, $lado) use ($topo, $juntar) {
                return $juntar([
                    ['%s D', $topo->{"{$nome}_curvatura_{$lado}"}],
                    ['%s mm', $topo->{"{$nome}_raio_{$lado}"}],
                    ['a %s°', $topo->{"{$nome}_eixo_{$lado}"}],
                ], ' · ');
            };
            $par = function ($coluna, $formato = '%s') use ($topo, $juntar) {
                return [$juntar([[$formato, $topo->{$coluna . '_d'}]], ''), $juntar([[$formato, $topo->{$coluna . '_e'}]], '')];
            };
            $linhas = [
                ['K1', [$k('k1', 'd'), $k('k1', 'e')]],
                ['K2', [$k('k2', 'd'), $k('k2', 'e')]],
                ['Kmax', [$k('kmax', 'd'), $k('kmax', 'e')]],
            ];
            // Na visualização simplificada a tela mostra só cilindro e impressão
            if ($topo->sn_simplificada !== 'S') {
                $linhas = array_merge($linhas, [
                    ['Kmédio', $par('kmedio', '%s D')],
                    ['Cilindro', $par('cilindro', '%s D')],
                    ['Esp. central córnea', $par('esp_cornea', '%s µm')],
                    ['Diâmetro pupila', $par('pupila', '%s mm')],
                    ['Diâmetro córnea', $par('cornea', '%s mm')],
                    ['Âng. kappa', $par('kappa')],
                    ['Âng. nasal', $par('nasal')],
                    ['Âng. temporal', $par('temporal')],
                    ['KPI', $par('kpi')],
                ]);
            } else {
                $linhas[] = ['Cilindro', $par('cilindro', '%s D')];
            }
            $linhas[] = ['Impressão', $par('impressao')];
            $topografia = $tabela('Topografia', $linhas, [
                'aparelho' => ['Aparelho', $topo->cd_aparelho_olho ? AparelhoOlho::where('id_aparelho', $topo->cd_aparelho_olho)->value('nm_aparelho') : null],
                'centro' => false,
                'larguraRotulo' => '23%',
            ]);
        }

        $gal = $quer('bloco-tomografia-corneana_galilei') ? ProntuarioTomogCornGalilei::where('cd_agendamento', $cd)->orderBy('id')->first() : null;
        $galilei = null;
        if ($gal) {
            $linhas = [];
            foreach ([
                'plano' => 'Mais plano (K1)', 'curvo' => 'Mais curvo (K2)', 'astigmatismo' => 'Astigmatismo',
                'kmax' => 'Kmax (ápice)', 'kmedio' => 'K médio', 'fino' => 'Ponto mais fino',
                'kappa' => 'Distância kappa', 'kpi' => 'KPI',
            ] as $campo => $rotulo) {
                $linhas[] = [$rotulo, [$gal->{$campo . '_d'}, $gal->{$campo . '_e'}]];
            }
            $galilei = $tabela('Tomografia de córnea (Galilei)', $linhas, [
                'textos' => [['Laudo do olho direito', $gal->laudo_d], ['Laudo do olho esquerdo', $gal->laudo_e]],
            ]);
        }

        $cer = $quer('bloco-ceratometria') ? ProntuarioCeratometria::where('cd_agendamento', $cd)->orderBy('id')->first() : null;
        $ceratometria = null;
        if ($cer) {
            $ke = function ($nome, $lado) use ($cer, $juntar) {
                return $juntar([['%s D', $cer->{"{$nome}_curvatura_{$lado}"}], ['a %s°', $cer->{"{$nome}_eixo_{$lado}"}]], ' ');
            };
            $ceratometria = $tabela('Ceratometria', [
                ['K1', [$ke('k1', 'd'), $ke('k1', 'e')]],
                ['K2', [$ke('k2', 'd'), $ke('k2', 'e')]],
                ['Cilindro', [$ke('cilindro', 'd'), $ke('cilindro', 'e')]],
                ['Kmax', [$cer->kmax_d, $cer->kmax_e]],
                ['Impressão', [$cer->impressao_d, $cer->impressao_e]],
            ], [
                'aparelho' => ['Aparelho utilizado', $cer->id_aparelho_ceratometria
                    ? AparelhoCeratometria::where('id', $cer->id_aparelho_ceratometria)->value('nm_aparelho') : null],
                'centro' => false,
                'larguraRotulo' => '28%',
            ]);
        }

        return array_filter([
            'bloco-biometria' => $biometria,
            'bloco-retinografia' => $olho('bloco-retinografia'),
            'bloco-paquimetria' => $olho('bloco-paquimetria'),
            'bloco-campo-visual' => $campoVisual,
            'bloco-oct-macula' => $octMacula,
            'bloco-oct-nervo-optico' => $olho('bloco-oct-nervo-optico'),
            'bloco-topografia' => $topografia,
            'bloco-tomografia-corneana_galilei' => $galilei,
            'bloco-microscopia-especular-corneana' => $olho('bloco-microscopia-especular-corneana'),
            'bloco-potencial-acuidade-macular' => $olho('bloco-potencial-acuidade-macular'),
            'bloco-ceratometria' => $ceratometria,
            'bloco-oct-segmento-anterior' => $olho('bloco-oct-segmento-anterior'),
            'bloco-oct-a' => $olho('bloco-oct-a'),
            'bloco-tomografia-corneana_pentacam' => $olho('bloco-tomografia-corneana_pentacam'),
            'bloco-indocianinografia-icg' => $olho('bloco-indocianinografia-icg'),
            'bloco-angiofluoresceinografia-afg' => $olho('bloco-angiofluoresceinografia-afg'),
            'bloco-usg-ocular' => $olho('bloco-usg-ocular'),
            'bloco-eletrorretinograma-erg-campo-total' => $olho('bloco-eletrorretinograma-erg-campo-total'),
            'bloco-eletrorretinograma-erg-multifocal' => $olho('bloco-eletrorretinograma-erg-multifocal'),
            'bloco-potencial-visual-evocado-pve' => $olho('bloco-potencial-visual-evocado-pve'),
            'bloco-pve-de-varredura' => $olho('bloco-pve-de-varredura'),
        ]);
    }

    /**
     * Gera o PDF de um documento do prontuário (views em impressao/, que estendem impressao/layout)
     * com os dados comuns do cabeçalho e rodapé e a numeração "Página X/Y".
     */
    /**
     * Conduta do atendimento para impressão, só com o que tem valor (blocos vazios ficam null / []).
     * Textos já saem como HTML seguro para imprimir: o do editor (summernote) sem caracteres invisíveis,
     * o de campo simples escapado com quebras de linha.
     */
    private function condutaImpressao(Agendamento $agendamento)
    {
        $cd = $agendamento->cd_agendamento;
        $tem = function ($v) { return $v !== null && trim((string) $v) !== ''; };
        $html = function ($v) {
            $v = preg_replace('/[\x{200B}-\x{200D}\x{2060}\x{FEFF}]/u', '', (string) $v);
            if (trim(str_replace('&nbsp;', ' ', strip_tags($v))) === '') return null;
            if ($v === strip_tags($v)) return nl2br(e(trim($v)));
            // Linhas vazias que o editor deixa no fim (<div><br></div>, <p>&nbsp;</p>, <br>) viram espaço sobrando no PDF
            return preg_replace('#(?:\s|&nbsp;|<br\s*/?>|<(p|div)\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</\1>)+$#i', '', $v);
        };
        $lateralidade = function ($v) {
            $v = strtolower((string) $v);
            return $v === 'od' ? 'Olho direito' : ($v === 'oe' ? 'Olho esquerdo' : (in_array($v, ['ambos', 'ao'], true) ? 'Ambos os olhos' : null));
        };
        $data = function ($v) {
            if (!$v) return null;
            try { return Carbon::parse($v)->format('d/m/Y'); } catch (\Throwable $e) { return null; }
        };
        // Tabela O.D./O.E. só com as colunas que têm valor em algum olho; null se nenhuma
        $tabelaOlhos = function ($reg, array $colunas) use ($tem) {
            $colunas = array_filter($colunas, function ($c) use ($reg, $tem) { return $tem($reg->{$c[0]}) || $tem($reg->{$c[1]}); });
            if (!$colunas) return null;
            $linhas = [];
            foreach (['Direito' => 0, 'Esquerdo' => 1] as $rotulo => $i) {
                $linhas[] = [$rotulo, array_map(function ($c) use ($reg, $i) { return $reg->{$c[$i]}; }, array_values($colunas))];
            }
            return ['colunas' => array_keys($colunas), 'linhas' => $linhas];
        };
        $paciente = Paciente::find($agendamento->cd_paciente);
        $nomePaciente = mb_strtoupper($paciente->nm_paciente ?? '');

        // Solicitação de exames (+ observação geral, gravada em ProntuarioDescricao)
        $exames = ProntuarioSolicitacaoExames::where('cd_agendamento', $cd)->orderBy('id')->get()
            ->filter(function ($e) use ($tem) { return $tem($e->exame); })
            ->map(function ($e) use ($lateralidade, $html) {
                return ['nome' => $e->exame, 'etiqueta' => $lateralidade($e->lateralidade), 'texto' => $html($e->comentario)];
            })->values()->all();
        $observacaoExames = $html(ProntuarioDescricao::where('cd_agendamento', $cd)->where('cd_exame_olho', 'solic_exames_obs')->value('ds_exame'));

        $cirurgias = ProntuarioSolicitacaoCirurgias::where('cd_agendamento', $cd)->orderBy('id')->get()
            ->filter(function ($c) use ($tem) { return $tem($c->cirurgia); })
            ->map(function ($c) use ($lateralidade, $html) {
                return ['nome' => $c->cirurgia, 'etiqueta' => $lateralidade($c->lateralidade), 'texto' => $html($c->comentario)];
            })->values()->all();

        $apa = ProntuarioApa::where('cd_agendamento', $cd)->orderBy('id')->pluck('exame')
            ->filter($tem)->map(function ($nome) { return ['nome' => $nome, 'etiqueta' => null, 'texto' => null]; })->values()->all();

        $encaminhamentos = ProntuarioEncaminhamento::where('cd_agendamento', $cd)->orderBy('id')->get()
            ->filter(function ($e) use ($tem) { return $tem($e->especialista); })
            ->map(function ($e) use ($html, $data) {
                return ['nome' => $e->especialista, 'etiqueta' => $data($e->data), 'texto' => $html($e->comentario)];
            })->values()->all();

        // Prescrição medicamentosa: posologia numa linha; olho só quando informado
        $prescricoes = ProntuarioPrescricao::where('cd_agendamento', $cd)->orderBy('id')->get()
            ->filter(function ($p) use ($tem) { return $tem($p->titulo); })
            ->map(function ($p) use ($tem, $html, $lateralidade) {
                $detalhe = array_filter([
                    $tem($p->laboratorio) ? mb_convert_case(mb_strtolower(trim($p->laboratorio)), MB_CASE_TITLE) : null,
                    $tem($p->forma) ? trim($p->forma) : null,
                    $p->antimicrobiano ? 'Antimicrobiano' : null,
                    $p->controle_especial ? 'Controle especial' : null,
                ]);
                $posologia = array_filter([
                    $tem($p->via) ? 'Via: ' . trim($p->via) : null,
                    $tem($p->dose) ? 'Dose: ' . trim($p->dose) : null,
                    $tem($p->frequencia) ? trim($p->frequencia) : null,
                    $tem($p->duracao) ? 'Duração: ' . trim($p->duracao) : null,
                    $tem($p->quantidade) ? 'Quantidade: ' . trim($p->quantidade) : null,
                ]);
                return [
                    'nome' => $p->titulo,
                    'etiqueta' => $lateralidade($p->olho),
                    'detalhe' => implode(' · ', $detalhe),
                    'posologia' => implode(' · ', $posologia),
                    'texto' => $html($p->orientacao_paciente),
                ];
            })->values()->all();

        // Receita de óculos
        $oculos = null;
        $ro = ProntuarioReceitaOculos::where('cd_agendamento', $cd)->orderBy('id')->first();
        if ($ro) {
            $longe = ['Esférico' => ['esferico_od', 'esferico_oe'], 'Cilíndrico' => ['cilindrico_od', 'cilindrico_oe'], 'Eixo' => ['eixo_od', 'eixo_oe']];
            if ($ro->sn_dist_vertice) $longe['Vértice'] = ['vertice_od', 'vertice_oe'];
            $longe['DP'] = ['dp_od', 'dp_oe'];
            $lente = array_filter([
                'Tipo de lente' => $ro->tipo_lente,
                'Matéria-prima' => $ro->materia_prima,
                'Tratamento' => $ro->tratamento,
            ], $tem);
            $oculos = array_filter([
                'Para longe' => $tabelaOlhos($ro, $longe),
                'Adição' => $tabelaOlhos($ro, ['Esférico' => ['adicao_od', 'adicao_oe']]),
                'Lentes prismáticas' => $ro->sn_prismaticas
                    ? $tabelaOlhos($ro, ['Dioptrias prismáticas' => ['prisma_od', 'prisma_oe'], 'Base' => ['base_od', 'base_oe']]) : null,
            ]);
            $oculos = ($oculos || $lente || $html($ro->instrucoes))
                ? ['tabelas' => $oculos, 'lente' => $lente, 'orientacoes' => $html($ro->instrucoes)] : null;
        }

        // Lentes de contato: gelatinosa e/ou rígida, conforme os seletores da tela
        $lentes = [];
        $lc = ProntuarioLentesContato::where('cd_agendamento', $cd)->orderBy('id')->first();
        if ($lc && $lc->sn_gelatinosa) {
            $g = [
                'tipo' => 'gelatinosa',
                'titulo' => 'Lente gelatinosa',
                'tabela' => $tabelaOlhos($lc, [
                    'Esférico' => ['gel_esferico_od', 'gel_esferico_oe'], 'Cilíndrico' => ['gel_cilindrico_od', 'gel_cilindrico_oe'],
                    'Eixo' => ['gel_eixo_od', 'gel_eixo_oe'], 'Adição' => ['gel_adicao_od', 'gel_adicao_oe'],
                    'Acuidade visual' => ['gel_av_od', 'gel_av_oe'],
                ]),
                'caixas' => array_filter(['Marca da lente' => $lc->gel_marca], $tem),
                'orientacoes' => $html($lc->gel_orientacao),
            ];
            if ($g['tabela'] || $g['caixas'] || $g['orientacoes']) $lentes[] = $g;
        }
        if ($lc && $lc->sn_rigida) {
            $r = [
                'tipo' => 'rigida',
                'titulo' => 'Lente rígida',
                'tabela' => $tabelaOlhos($lc, [
                    'Modelo' => ['rig_modelo_od', 'rig_modelo_oe'], 'Curva base' => ['rig_curva_base_od', 'rig_curva_base_oe'],
                    'Diâmetro' => ['rig_diametro_od', 'rig_diametro_oe'], 'Grau' => ['rig_grau_od', 'rig_grau_oe'],
                    'Fabricante' => ['rig_fabricante_od', 'rig_fabricante_oe'], 'Acuidade visual' => ['rig_av_od', 'rig_av_oe'],
                ]),
                'caixas' => [],
                'orientacoes' => $html($lc->rig_orientacao),
            ];
            if ($r['tabela'] || $r['orientacoes']) $lentes[] = $r;
        }

        $retorno = ProntuarioRetorno::where('cd_agendamento', $cd)->orderBy('id')->first();

        // Atestados / declarações: texto montado como no documento; só as seções marcadas na tela.
        // Cada item: título no registro, título do documento avulso, quadros [rotulo, valor, detalhe, destaque] e texto.
        $documentos = [];
        $at = ProntuarioAtestado::where('cd_agendamento', $cd)->orderBy('id')->first();
        $dataAtendimento = $data($agendamento->dt_agenda);
        $cpfFormatado = function ($v) {
            $d = preg_replace('/\D/', '', (string) $v);
            return strlen($d) === 11 ? substr($d, 0, 3) . '.' . substr($d, 3, 3) . '.' . substr($d, 6, 3) . '-' . substr($d, 9) : trim((string) $v);
        };
        $hora = function ($v) { return preg_match('/^(\d{1,2}):(\d{2})/', (string) $v, $m) ? $m[1] . 'h' . $m[2] : null; };
        $caixa = function ($rotulo, $valor, $detalhe = null, $destaque = false) { return compact('rotulo', 'valor', 'detalhe', 'destaque'); };
        $cpfPaciente = $tem($paciente->cpf ?? null) ? $cpfFormatado($paciente->cpf) : null;
        if ($at && $at->sn_afastamento) {
            $dia = $data($at->afast_data) ?: $dataAtendimento;
            $cpf = $tem($at->afast_cpf) ? $cpfFormatado($at->afast_cpf) : $cpfPaciente;
            $locais = array_values(array_filter((array) $at->afast_locais, $tem));
            $de = count($locais) > 1 ? implode(', ', array_slice($locais, 0, -1)) . ' e ' . end($locais) : ($locais[0] ?? null);
            $texto = 'Atesto para os devidos fins que o(a) Sr(a) ' . $nomePaciente
                . ($cpf ? ', inscrito(a) no CPF sob o número ' . $cpf : '')
                . ($dia ? ' foi atendido(a) no dia ' . $dia : ' foi atendido(a) neste serviço')
                . ' e necessita ' . ($tem($at->afast_periodo) ? 'do período de ' . trim($at->afast_periodo) . ' de afastamento' : 'de afastamento')
                . ($de ? ' do(a) ' . $de : ' de suas atividades') . '.';
            $documentos[] = [
                'titulo' => 'Atestado',
                'titulo_documento' => 'Atestado',
                'caixas' => array_values(array_filter([
                    $tem($at->afast_periodo) ? $caixa('Afastamento', trim($at->afast_periodo), null, true) : null,
                    $dia ? $caixa('Atendimento', $dia) : null,
                    $tem($at->afast_cd_cid) ? $caixa('CID', $at->afast_cd_cid) : null,
                ])),
                'texto' => $texto,
                'observacoes' => false,
            ];
        }
        if ($at && ($at->sn_comparecimento || $at->sn_acompanhante)) {
            // Data e horários da declaração de comparecimento valem também para a de acompanhante
            $dia = $data($at->comp_data) ?: $dataAtendimento;
            [$chegada, $saida] = [$hora($at->comp_chegada), $hora($at->comp_saida)];
            $periodo = $chegada && $saida ? 'das ' . $chegada . ' às ' . $saida : ($chegada ? 'a partir das ' . $chegada : ($saida ? 'até as ' . $saida : null));
            $quadrosComparecimento = array_values(array_filter([
                $dia ? $caixa('Data', $dia, null, true) : null,
                $chegada || $saida ? $caixa('Horário', $chegada && $saida ? $chegada . '–' . $saida : ($chegada ?: $saida)) : null,
            ]));
            $inicio = 'Declaro para os devidos fins que o(a) Sr(a). ' . $nomePaciente
                . ($cpfPaciente ? ', inscrito(a) no CPF sob o número ' . $cpfPaciente : '')
                . ' compareceu à consulta médica';
            $fim = ' nesta data' . ($periodo ? ' ' . $periodo : '') . '.';
            if ($at->sn_comparecimento) {
                $documentos[] = [
                    'titulo' => 'Declaração de comparecimento',
                    'titulo_documento' => 'Declaração de Comparecimento',
                    'caixas' => $quadrosComparecimento,
                    'texto' => $inicio . $fim,
                    'observacoes' => true,
                ];
            }
            if ($at->sn_acompanhante) {
                $nomeAcomp = $tem($at->acomp_nome) ? trim($at->acomp_nome) : null;
                $cpfAcomp = $tem($at->acomp_cpf) ? $cpfFormatado($at->acomp_cpf) : null;
                $documentos[] = [
                    'titulo' => 'Declaração para acompanhante',
                    'titulo_documento' => 'Declaração de Comparecimento',
                    'caixas' => array_merge($quadrosComparecimento,
                        $nomeAcomp ? [$caixa('Acompanhante', $nomeAcomp, $cpfAcomp ? 'CPF ' . $cpfAcomp : null)] : []),
                    'texto' => $inicio . ' acompanhado(a)'
                        . ($nomeAcomp ? ' por Sr(a). ' . $nomeAcomp . ($cpfAcomp ? ', inscrito(a) no CPF sob o número ' . $cpfAcomp . ',' : '') : '')
                        . $fim,
                    'observacoes' => true,
                ];
            }
        }
        $maisInfoAtestado = $at ? $html($at->mais_informacoes) : null;

        $laudos = $this->listaLaudos($agendamento)
            ->filter(function ($l) use ($html, $tem) { return $html($l->conteudo) || $tem($l->observacao); })
            ->map(function ($l) use ($html, $tem) {
                return [
                    'titulo' => $l->sn_exibir_nome && $tem($l->titulo) ? $l->titulo : null,
                    'texto' => $html($l->conteudo),
                    'observacao' => $tem($l->observacao) ? nl2br(e(trim($l->observacao))) : null,
                ];
            })->values()->all();

        $orientacoes = ProntuarioOrientacaoPaciente::where('cd_agendamento', $cd)->orderBy('id')->get()
            ->filter(function ($o) use ($html) { return $html($o->conteudo); })
            ->map(function ($o) use ($html) { return ['titulo' => $o->titulo, 'texto' => $html($o->conteudo)]; })
            ->values()->all();

        // Solicitação de tratamento: uma tabela de doses (injeção) ou sessões (laserterapia) por tratamento
        $vias = ['intravitrea' => 'Intravítrea', 'subconjuntival' => 'Subconjuntival', 'subtenoniana' => 'Subtenoniana',
            'intracameral' => 'Intracameral', 'peribulbar' => 'Peribulbar', 'retrobulbar' => 'Retrobulbar',
            'intralesional' => 'Intralesional', 'perilesional' => 'Perilesional', 'subcutanea' => 'Subcutânea', 'intramuscular' => 'Intramuscular'];
        $lasers = ['argonio' => 'Argônio', 'co2' => 'CO2', 'diodo' => 'Diodo', 'excimer' => 'Excimer',
            'femtosegundo' => 'Femtosegundo', 'infravermelho' => 'Infravermelho', 'ndyag' => 'Nd:YAG'];
        $tratamentos = ProntuarioTratamento::where('cd_agendamento', $cd)->with('doses')->orderBy('id')->get()
            ->map(function ($t) use ($vias, $lasers, $lateralidade, $tem, $html) {
                $injecao = $t->tipo_tratamento === 'injecao';
                $intervalo = $tem($t->intervalo_tipo) ? str_replace('_', ' ', trim($t->intervalo_tipo)) : 'Intervalo';
                $linhas = $t->doses->values()->map(function ($d, $i) use ($injecao, $vias, $lasers, $lateralidade, $intervalo) {
                    return [
                        ($injecao ? 'Dose ' : 'Sessão ') . ($i + 1),
                        $injecao ? ($vias[$d->via] ?? $d->via) : ($lasers[$d->tipo_laser] ?? $d->tipo_laser),
                        $injecao ? $d->farmaco : $d->procedimento,
                        $lateralidade($d->lateralidade) ?: 'Ambos os olhos',
                        $i === 0 ? 'Início do tratamento' : $intervalo . ' após ' . ($injecao ? 'dose ' : 'sessão ') . $i,
                        $d->situacao === 'realizada' ? 'Realizada' : 'Pendente',
                    ];
                })->all();
                return [
                    'titulo' => implode(' · ', array_filter([
                        $injecao ? 'Injeção' : 'Laserterapia',
                        $tem($t->tratamento_para) ? 'Tratamento para ' . trim($t->tratamento_para) : null,
                    ])),
                    'colunas' => $injecao ? ['Via', 'Fármaco', 'Lateralidade', 'Intervalo', 'Situação'] : ['Tipo', 'Procedimento', 'Lateralidade', 'Intervalo', 'Situação'],
                    'linhas' => $linhas,
                    'outras_informacoes' => $html($t->outras_informacoes),
                ];
            })
            ->filter(function ($t) { return $t['linhas'] || $t['outras_informacoes']; })
            ->values()->all();

        return [
            'exames' => $exames || $observacaoExames ? ['itens' => $exames, 'observacao' => $observacaoExames] : null,
            'cirurgias' => $cirurgias,
            'apa' => $apa,
            'encaminhamentos' => $encaminhamentos,
            'prescricoes' => $prescricoes,
            'oculos' => $oculos,
            'lentes_contato' => $lentes,
            'mais_informacoes' => $html(ProntuarioMaisInformacoes::where('cd_agendamento', $cd)->value('conteudo')),
            'retorno' => $retorno ? $data($retorno->dt_retorno) : null,
            'atestados' => $documentos || $maisInfoAtestado ? ['documentos' => $documentos, 'mais_informacoes' => $maisInfoAtestado] : null,
            'laudos' => $laudos,
            'orientacoes' => $orientacoes,
            'tratamentos' => $tratamentos,
        ];
    }

    /**
     * Prescrição medicamentosa em documentos separados, juntos num PDF só:
     * - "Prescrição" (receita comum);
     * - "Prescrição Antimicrobianos", em 2 vias iguais (retenção da 1ª via pela farmácia);
     * - uma "Receita de Controle Especial" por medicamento (1ª via farmácia, 2ª via paciente).
     * Medicamento marcado como antimicrobiano e controle especial vai só na receita de controle especial.
     */
    private function impressaoPrescricao(Request $request, Agendamento $agendamento)
    {
        $itens = $this->prescricoesImpressao($agendamento);
        $controle = array_values(array_filter($itens, function ($i) { return $i['controle_especial']; }));
        $antimicrobianos = array_values(array_filter($itens, function ($i) { return !$i['controle_especial'] && $i['antimicrobiano']; }));
        $comuns = array_values(array_filter($itens, function ($i) { return !$i['controle_especial'] && !$i['antimicrobiano']; }));

        $pdfs = [];
        if ($comuns || !$itens) {
            $pdfs[] = $this->renderizarPdf($request, $agendamento, 'bloco_prescricao', ['titulo' => 'Prescrição', 'itens' => $comuns]);
        }
        if ($antimicrobianos) {
            $via = $this->renderizarPdf($request, $agendamento, 'bloco_prescricao', ['titulo' => 'Prescrição Antimicrobianos', 'itens' => $antimicrobianos]);
            array_push($pdfs, $via, $via);
        }
        foreach ($controle as $item) {
            $pdfs[] = $this->renderizarPdf($request, $agendamento, 'bloco_receita_controle_especial', ['item' => $item]);
        }

        return $this->respostaPdf(count($pdfs) === 1 ? $pdfs[0] : $this->juntarPdfs($pdfs),
            'prescricao-' . $agendamento->cd_agendamento . '.pdf');
    }

    /**
     * Lentes de contato: um documento por lente marcada na tela ("Adaptação de lentes de contato gelatinosa"
     * e/ou "... rígida"), cada um com sua numeração de página, juntos num PDF só.
     */
    private function impressaoLentesContato(Request $request, Agendamento $agendamento)
    {
        $pdfs = [];
        foreach ($this->condutaImpressao($agendamento)['lentes_contato'] as $lente) {
            $pdfs[] = $this->renderizarPdf($request, $agendamento, 'bloco_lentes_contato', [
                'titulo' => 'Adaptação de lentes de contato ' . ($lente['tipo'] === 'rigida' ? 'rígida' : 'gelatinosa'),
                'lente' => $lente,
            ]);
        }
        if (!$pdfs) {
            $pdfs[] = $this->renderizarPdf($request, $agendamento, 'bloco_lentes_contato', [
                'titulo' => 'Adaptação de lentes de contato',
                'lente' => null,
            ]);
        }

        return $this->respostaPdf(count($pdfs) === 1 ? $pdfs[0] : $this->juntarPdfs($pdfs),
            'lentes-contato-' . $agendamento->cd_agendamento . '.pdf');
    }

    /**
     * Atestados / declarações: um documento por opção marcada na tela ("Atestado", "Declaração de Comparecimento"
     * e a de comparecimento com acompanhante), cada um com sua numeração de página, juntos num PDF só.
     */
    private function impressaoAtestados(Request $request, Agendamento $agendamento)
    {
        $atestados = $this->condutaImpressao($agendamento)['atestados'];
        $pdfs = [];
        foreach ($atestados['documentos'] ?? [] as $documento) {
            $pdfs[] = $this->renderizarPdf($request, $agendamento, 'bloco_atestado', [
                'documento' => $documento,
                'observacoes' => $atestados['mais_informacoes'],
            ]);
        }
        if (!$pdfs) {
            $pdfs[] = $this->renderizarPdf($request, $agendamento, 'bloco_atestado', ['documento' => null, 'observacoes' => null]);
        }

        return $this->respostaPdf(count($pdfs) === 1 ? $pdfs[0] : $this->juntarPdfs($pdfs),
            'atestados-' . $agendamento->cd_agendamento . '.pdf');
    }

    /**
     * Dados dos formulários SUS do Programa Glaucoma (complemento de glaucoma): tratamento indicado,
     * fichas de acompanhamento e de diagnóstico, termo de esclarecimento e LME.
     * Campos sem dado ficam em branco no formulário, para preenchimento à mão.
     */
    private function complementoGlaucomaImpressao(Request $request, Agendamento $agendamento)
    {
        $tem = function ($v) { return trim((string) $v) !== ''; };
        $data = function ($v) {
            if (!$v) return null;
            try { return Carbon::parse($v)->format('d/m/Y'); } catch (\Throwable $e) { return null; }
        };
        $cpf = function ($v) {
            $d = preg_replace('/\D/', '', (string) $v);
            return strlen($d) === 11 ? substr($d, 0, 3) . '.' . substr($d, 3, 3) . '.' . substr($d, 6, 3) . '-' . substr($d, 9) : ($d ?: null);
        };
        $juntar = function (array $partes, $sep = ', ') use ($tem) {
            return implode($sep, array_filter(array_map('trim', array_map('strval', $partes)), $tem)) ?: null;
        };

        $glaucoma = ProntuarioComplementoGlaucoma::where('cd_agendamento', $agendamento->cd_agendamento)->first();
        $paciente = Paciente::find($agendamento->cd_paciente);
        $profissional = Profissional::find($agendamento->cd_profissional);
        $empresa = Empresa::find($request->user()->cd_empresa ?? null) ?? Empresa::first();

        // Medicamento da tela -> chave do quadro "Tratamento indicado" e do termo
        $chaves = [
            'Timolol 0,5%' => 'timolol', 'Brinzolamida' => 'brinzolamida', 'Brimonidina tartarato 2 mg/ml' => 'brimonidina',
            'Cloridrato de dorzolamida 2%' => 'dorzolamida', 'Travaprost 0,004% 2,5ml' => 'travoprosta',
            'Latanoprost 0,005% 2,5ml' => 'latanoprosta', 'Bimatoprost 0,03% 3ml' => 'bimatoprosta',
        ];
        $olhos = ['OD' => 'Olho direito', 'OE' => 'Olho esquerdo', 'AO' => 'Ambos os olhos'];

        $linhas = [];
        $indicados = [];
        foreach ((array) ($glaucoma->medicamentos ?? []) as $m) {
            $m = (array) $m;
            $linha = [
                'medicamento' => $tem($m['medicamento'] ?? null) ? $m['medicamento'] : null,
                'detalhe' => $juntar([$m['posologia'] ?? null, $olhos[$m['olho'] ?? ''] ?? null], ' · '),
                'mes1' => $m['mes1'] ?? null, 'mes2' => $m['mes2'] ?? null, 'mes3' => $m['mes3'] ?? null,
            ];
            if (!array_filter($linha, $tem)) continue;
            $linhas[] = $linha;
            if (isset($chaves[$linha['medicamento']])) {
                $chave = $chaves[$linha['medicamento']];
                $texto = $juntar([$linha['medicamento'], $linha['detalhe']], ' · ');
                $indicados[$chave] = isset($indicados[$chave]) ? $indicados[$chave] . '; ' . $texto : $texto;
            }
        }

        $cid = ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('predominante', 'desc')->orderBy('id')->first();

        $idade = null;
        if ($paciente && $paciente->dt_nasc) {
            try { $idade = Carbon::parse($paciente->dt_nasc)->age; } catch (\Throwable $e) { $idade = null; }
        }
        $cidadeUf = $paciente ? $juntar([$paciente->cidade, $paciente->uf], '/') : null;

        // Local do termo: endereço da clínica, sem repetir cidade/UF/CEP que já estejam no endereço
        $endEmpresa = $empresa ? $juntar([$empresa->end, $empresa->numero, $empresa->bairro]) : null;
        $local = $endEmpresa;
        if ($empresa) {
            $cidadeEmpresa = $juntar([$empresa->cidade, $empresa->uf], '/');
            if ($cidadeEmpresa && $tem($empresa->cidade) && mb_stripos((string) $endEmpresa, $empresa->cidade) === false) {
                $local = $juntar([$local, $cidadeEmpresa]);
            }
            if ($tem($empresa->cep) && mb_strpos((string) $endEmpresa, $empresa->cep) === false) {
                $local = $juntar([$local, 'CEP ' . $empresa->cep]);
            }
        }

        $cns = $paciente && $tem($paciente->cartao_sus) ? trim($paciente->cartao_sus) : null;
        $cpfPaciente = $paciente ? $cpf($paciente->cpf) : null;

        return [
            'linhas' => $linhas,
            'indicados' => $indicados,
            'anamnese' => $glaucoma && $tem($glaucoma->anamnese) ? nl2br(e(trim($glaucoma->anamnese))) : null,
            'tratamento_previo' => $glaucoma->sn_tratamento_previo ?? null,
            'relato' => $glaucoma && $tem($glaucoma->relato_tratamento) ? trim($glaucoma->relato_tratamento) : null,
            'incapaz' => $glaucoma->sn_incapaz ?? null,
            'cid' => $cid ? ['codigo' => $cid->cd_cid, 'descricao' => $cid->ds_cid] : null,
            'paciente' => [
                'nome' => $paciente->nm_paciente ?? null,
                'mae' => $paciente && $tem($paciente->nm_mae) ? $paciente->nm_mae : null,
                'rg' => $paciente && $tem($paciente->rg) ? $paciente->rg : null,
                'cpf' => $cpfPaciente,
                'cns' => $cns,
                'telefone' => $paciente ? $juntar([$paciente->celular, $paciente->fone], ' / ') : null,
                'endereco' => $paciente ? $juntar([$paciente->logradouro, $paciente->numero, $paciente->complemento, $paciente->nm_bairro]) : null,
                'municipio' => $cidadeUf,
                'nascimento' => $paciente ? $data($paciente->dt_nasc) : null,
                'idade' => $idade !== null ? $idade . ' anos' : null,
                'genero' => ['H' => 'Masculino', 'M' => 'Feminino'][$paciente->sexo ?? ''] ?? null,
                'email' => $paciente && $tem($paciente->email) ? $paciente->email : null,
                'responsavel' => $paciente && $tem($paciente->nm_responsavel) ? $paciente->nm_responsavel : null,
                'doc_responsavel' => $paciente && $tem($paciente->cpf_responsavel) ? 'CPF ' . $cpf($paciente->cpf_responsavel) : null,
                // Documento do LME: CNS quando houver, senão CPF
                'documento_tipo' => $cns ? 'CNS' : ($cpfPaciente ? 'CPF' : null),
                'documento' => $cns ?: $cpfPaciente,
            ],
            'empresa' => [
                'nome' => $empresa ? ($empresa->razao_social ?: $empresa->nm_empresa) : null,
                'cnes' => $empresa && $tem($empresa->cnes) ? $empresa->cnes : null,
                'local' => $local,
            ],
            'medico' => [
                'nome' => mb_strtoupper($profissional->nm_profissional ?? ''),
                'crm' => $profissional && $tem($profissional->crm) ? $profissional->crm : null,
            ],
        ];
    }

    /** Medicamentos prescritos no atendimento, com os textos já montados para a receita */
    private function prescricoesImpressao(Agendamento $agendamento)
    {
        $tem = function ($v) { return $v !== null && trim((string) $v) !== ''; };
        $minuscula = function ($v) { $v = trim($v); return mb_strtolower(mb_substr($v, 0, 1)) . mb_substr($v, 1); };
        $olhos = ['od' => 'no olho direito', 'oe' => 'no olho esquerdo', 'ao' => 'em ambos os olhos', 'ambos' => 'em ambos os olhos'];
        $vias = ['ocular' => 'Uso ocular', 'oral' => 'Uso oral', 'sublingual' => 'Uso sublingual', 'uso tópico' => 'Uso tópico',
            'intramuscular' => 'Uso intramuscular', 'intravenosa' => 'Uso intravenoso', 'inalatória' => 'Uso inalatório'];

        return ProntuarioPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get()
            ->filter(function ($p) use ($tem) { return $tem($p->titulo); })
            ->map(function ($p) use ($tem, $minuscula, $olhos, $vias) {
                // "Aplicar 2 gotas no olho direito, de 1 em 1 hora, por 1 semana."
                $aplicar = $tem($p->dose) ? 'Aplicar ' . trim($p->dose) : null;
                if ($p->olho && isset($olhos[strtolower($p->olho)])) {
                    $aplicar = ($aplicar ?: 'Aplicar') . ' ' . $olhos[strtolower($p->olho)];
                }
                $partes = array_filter([
                    $aplicar,
                    $tem($p->frequencia) ? $minuscula($p->frequencia) : null,
                    $tem($p->duracao) ? (preg_match('/^\d/', trim($p->duracao)) ? 'por ' . trim($p->duracao) : $minuscula($p->duracao)) : null,
                ]);
                $posologia = implode(', ', $partes);
                if ($posologia !== '') {
                    $posologia = mb_strtoupper(mb_substr($posologia, 0, 1)) . mb_substr($posologia, 1);
                    $posologia .= preg_match('/[.!?]$/', $posologia) ? '' : '.';
                }

                $via = trim((string) $p->via);
                $viaRotulo = $via === '' ? null : ($vias[mb_strtolower($via)] ?? (stripos($via, 'uso') === 0 ? $via : 'Uso ' . $minuscula($via)));
                $quantidade = trim((string) $p->quantidade);
                $apresentacao = trim((string) $p->apresentacao);
                // Concentração no início da apresentação da tabela CMED: "200 MG COM CT..." => "200 MG"
                $concentracao = preg_match('#^\(?\d[\d.,]*(?:\s*\+\s*[\d.,]+)*\)?\s*(?:MCG|MG|G|UI|U|ML|MEQ|%)(?:\s*/\s*(?:ML|G|L|GOTA|DOSE))?(?=\s|$)#iu', $apresentacao, $m)
                    ? $m[0] : null;

                return [
                    'nome' => trim($p->titulo),
                    'produto' => trim(implode(' ', array_filter([trim((string) $p->produto), $apresentacao]))) ?: null,
                    'concentracao' => $concentracao,
                    'forma' => $tem($p->forma) ? trim($p->forma) : null,
                    // Etiqueta da lista: "1 comprimido"; só o número vira "Quantidade: 2"
                    'quantidade' => $quantidade === '' ? null : (ctype_digit($quantidade) ? 'Quantidade: ' . $quantidade : $quantidade),
                    'quantidade_extenso' => $quantidade === '' ? null : $this->quantidadePorExtenso($quantidade),
                    'posologia' => $posologia ?: null,
                    'via' => $viaRotulo,
                    'orientacao' => $tem($p->orientacao_paciente) ? nl2br(e(trim($p->orientacao_paciente))) : null,
                    'antimicrobiano' => (bool) $p->antimicrobiano,
                    'controle_especial' => (bool) $p->controle_especial,
                ];
            })->values()->all();
    }

    /** "1 bisnaga" => "1 (uma) bisnaga"; "2" => "2 (dois)". Sem número inicial (ou acima de 999) devolve o texto como está */
    private function quantidadePorExtenso($quantidade)
    {
        if (!preg_match('/^\s*(\d{1,3})(?!\d)\s*(.*)$/u', $quantidade, $m) || (int) $m[1] === 0) return trim($quantidade);
        $numero = (int) $m[1];
        $unidade = trim($m[2]);
        $primeira = mb_strtolower(preg_replace('/s$/u', '', (string) strtok($unidade, ' -')));
        $feminino = in_array($primeira, ['caixa', 'bisnaga', 'cápsula', 'capsula', 'pílula', 'pilula', 'ampola', 'unidade', 'gota',
            'seringa', 'bolsa', 'lata', 'drágea', 'dragea', 'pastilha'], true);

        $ate19 = ['', $feminino ? 'uma' : 'um', $feminino ? 'duas' : 'dois', 'três', 'quatro', 'cinco', 'seis', 'sete', 'oito', 'nove', 'dez',
            'onze', 'doze', 'treze', 'catorze', 'quinze', 'dezesseis', 'dezessete', 'dezoito', 'dezenove'];
        $dezenas = [2 => 'vinte', 'trinta', 'quarenta', 'cinquenta', 'sessenta', 'setenta', 'oitenta', 'noventa'];
        $centenas = [1 => 'cento', 'duzentos', 'trezentos', 'quatrocentos', 'quinhentos', 'seiscentos', 'setecentos', 'oitocentos', 'novecentos'];

        $partes = [];
        $c = intdiv($numero, 100);
        $resto = $numero % 100;
        if ($c) {
            $centena = $numero === 100 ? 'cem' : $centenas[$c];
            $partes[] = $feminino && $c > 1 ? preg_replace('/os$/', 'as', $centena) : $centena;
        }
        if ($resto >= 20) {
            $partes[] = $dezenas[intdiv($resto, 10)] . ($resto % 10 ? ' e ' . $ate19[$resto % 10] : '');
        } elseif ($resto) {
            $partes[] = $ate19[$resto];
        }

        return trim($numero . ' (' . implode(' e ', $partes) . ') ' . $unidade);
    }

    private function gerarPdf(Request $request, Agendamento $agendamento, $view, $prefixoArquivo, array $extras)
    {
        return $this->respostaPdf($this->renderizarPdf($request, $agendamento, $view, $extras),
            $prefixoArquivo . '-' . $agendamento->cd_agendamento . '.pdf');
    }

    private function respostaPdf($conteudo, $arquivo)
    {
        return response($conteudo, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $arquivo . '"',
        ]);
    }

    /** Junta vários PDFs num só, mantendo cada página como foi gerada (cabeçalho e "Página X/Y" de cada documento) */
    private function juntarPdfs(array $pdfs)
    {
        $saida = $this->novoFpdi();
        foreach ($pdfs as $pdf) {
            $paginas = $saida->setSourceFile(\setasign\Fpdi\PdfParser\StreamReader::createByString($pdf));
            for ($i = 1; $i <= $paginas; $i++) {
                $modelo = $saida->importPage($i);
                $tamanho = $saida->getTemplateSize($modelo);
                $saida->AddPage($tamanho['orientation'], [$tamanho['width'], $tamanho['height']]);
                $saida->useTemplate($modelo);
            }
        }
        return $saida->Output('', 'S');
    }

    /** Renderiza a view de impressão (layout com cabeçalho, rodapé e "Página X/Y") e devolve o conteúdo do PDF */
    private function renderizarPdf(Request $request, Agendamento $agendamento, $view, array $extras)
    {
        $paciente = Paciente::find($agendamento->cd_paciente);
        $profissional = Profissional::find($agendamento->cd_profissional);
        $empresa = Empresa::find($request->user()->cd_empresa ?? null) ?? Empresa::first();

        $idade = null;
        if ($paciente && $paciente->dt_nasc) {
            try { $idade = Carbon::parse($paciente->dt_nasc)->age; } catch (\Throwable $e) { $idade = null; }
        }

        $agora = Carbon::now()->locale('pt_BR');
        $pdf = Pdf::loadView('rpclinica.prontuario_eletronico.impressao.' . $view, [
            'agendamento' => $agendamento,
            'paciente' => $paciente,
            'profissional' => $profissional,
            'empresa' => $empresa,
            'idade' => $idade,
            'emitidoEm' => $agora->format('d/m/Y'),
            'dataExtenso' => $agora->translatedFormat('d \d\e F \d\e Y'),
        ] + $extras)->setPaper('a4');

        $dompdf = $pdf->getDomPDF();
        $dompdf->render();

        // Rodapé com "Página X/Y" em todas as páginas (exceto formulários que não usam, como os do SUS)
        if (empty($extras['semPaginacao'])) {
            $canvas = $dompdf->getCanvas();
            $fonte = $dompdf->getFontMetrics()->getFont('Helvetica', 'normal');
            $canvas->page_text($canvas->get_width() - 92, $canvas->get_height() - 47, 'Página {PAGE_NUM}/{PAGE_COUNT}', $fonte, 7, [0.42, 0.45, 0.5]);
        }

        // Marca d'água com a logo da empresa em todas as páginas (exceto formulários que não usam, como os do SUS)
        return ($extras['marcaDagua'] ?? true)
            ? $this->aplicarMarcaDagua($dompdf->output(), $empresa)
            : $dompdf->output();
    }

    /** Instância do FPDI (TCPDF) sem cabeçalho, rodapé nem link "Powered by TCPDF" */
    private function novoFpdi()
    {
        $saida = new class extends \setasign\Fpdi\Tcpdf\Fpdi {
            public function __construct()
            {
                parent::__construct();
                $this->tcpdflink = false; // sem o link "Powered by TCPDF"
            }
        };
        $saida->setPrintHeader(false);
        $saida->setPrintFooter(false);
        return $saida;
    }

    /**
     * Carimba a logo da empresa no centro de cada página, clarinha (5%), por cima do conteúdo já pronto.
     * É feito depois do dompdf porque, dentro dele, as tabelas e caixas com fundo cinza escondiam a logo.
     */
    private function aplicarMarcaDagua($pdf, $empresa)
    {
        $logo = ($empresa && $empresa->logo) ? base64_decode($empresa->logo, true) : null;
        $tamanho = $logo ? @getimagesizefromstring($logo) : false;
        if (!$tamanho || $tamanho[0] <= 0 || $tamanho[1] <= 0 || !in_array($tamanho[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_GIF], true)) {
            return $pdf;
        }

        // Até 127mm (cerca de 2/3 da largura da folha A4) de largura ou altura, mantendo a proporção da logo
        $largura = 127;
        $altura = $largura * $tamanho[1] / $tamanho[0];
        if ($altura > 127) {
            $largura = $largura * 127 / $altura;
            $altura = 127;
        }

        $logo = $this->logoSemFundoBranco($logo);

        $saida = $this->novoFpdi();
        $saida->SetAutoPageBreak(false);
        $saida->SetMargins(0, 0, 0);
        $marca = null; // a logo vira um modelo (XObject) embutido uma única vez e reaproveitado em todas as páginas
        $paginas = $saida->setSourceFile(\setasign\Fpdi\PdfParser\StreamReader::createByString($pdf));
        for ($i = 1; $i <= $paginas; $i++) {
            $modelo = $saida->importPage($i);
            $folha = $saida->getTemplateSize($modelo);
            $saida->AddPage($folha['orientation'], [$folha['width'], $folha['height']]);
            $saida->useTemplate($modelo);
            if ($marca === null) {
                $marca = $saida->startTemplate($largura, $altura);
                $saida->Image('@' . $logo, 0, 0, $largura, $altura);
                $saida->endTemplate();
            }
            $saida->setAlpha(0.05);
            $saida->printTemplate($marca, ($folha['width'] - $largura) / 2, ($folha['height'] - $altura) / 2, $largura, $altura);
            $saida->setAlpha(1);
        }
        return $saida->Output('', 'S');
    }

    /**
     * Torna transparente o fundo branco da logo (PNG/JPG com fundo opaco), para que a marca d'água
     * mostre só o desenho e não clareie o texto embaixo dela. Devolve um PNG; sem o GD, devolve a original.
     */
    private function logoSemFundoBranco($logo)
    {
        if (!function_exists('imagecreatefromstring') || !($imagem = @imagecreatefromstring($logo))) {
            return $logo;
        }
        $largura = imagesx($imagem);
        $altura = imagesy($imagem);
        $saida = imagecreatetruecolor($largura, $altura);
        imagealphablending($saida, false);
        imagesavealpha($saida, true);
        $transparente = imagecolorallocatealpha($saida, 255, 255, 255, 127);
        for ($y = 0; $y < $altura; $y++) {
            for ($x = 0; $x < $largura; $x++) {
                $cor = imagecolorsforindex($imagem, imagecolorat($imagem, $x, $y));
                if ($cor['alpha'] >= 120 || ($cor['red'] > 240 && $cor['green'] > 240 && $cor['blue'] > 240)) {
                    imagesetpixel($saida, $x, $y, $transparente);
                } else {
                    imagesetpixel($saida, $x, $y, imagecolorallocatealpha($saida, $cor['red'], $cor['green'], $cor['blue'], $cor['alpha']));
                }
            }
        }
        ob_start();
        imagepng($saida);
        $png = ob_get_clean();
        imagedestroy($imagem);
        imagedestroy($saida);
        return $png ?: $logo;
    }

    /**
     * Gráfico da curva tensional em SVG (data URI) para o dompdf, que não executa o Chart.js da tela.
     * O.D. em linha contínua com pontos cheios; O.E. tracejada com pontos vazados. Retorna null sem valores numéricos.
     */
    private function graficoCurvaTensional($horas)
    {
        $numero = function ($v) {
            $v = str_replace(',', '.', trim((string) $v));
            return is_numeric($v) ? (float) $v : null;
        };
        $pontos = [];
        foreach ($horas as $hora) {
            $pontos[] = [
                'rotulo' => $hora->horario ? substr($hora->horario, 0, 5) : '',
                'od' => $numero($hora->od),
                'oe' => $numero($hora->oe),
            ];
        }
        $valores = array_filter(array_merge(array_column($pontos, 'od'), array_column($pontos, 'oe')), function ($v) {
            return $v !== null;
        });
        if (!$valores) return null;

        // Escala "redonda" a partir de zero, com cerca de 3 divisões
        $maximo = max(max($valores), 1);
        $bruto = $maximo / 3;
        $magnitude = pow(10, floor(log10($bruto)));
        $passo = $magnitude * 10;
        foreach ([1, 2, 2.5, 5] as $fator) {
            if ($bruto <= $fator * $magnitude) { $passo = $fator * $magnitude; break; }
        }
        $topo = ceil($maximo / $passo) * $passo;

        $largura = 700; $altura = 300;
        $esq = 62; $dir = 680; $cima = 40; $baixo = 248;
        $x = function ($i) use ($pontos, $esq, $dir) {
            $n = count($pontos);
            return $n > 1 ? $esq + ($dir - $esq) * $i / ($n - 1) : ($esq + $dir) / 2;
        };
        $y = function ($v) use ($topo, $cima, $baixo) {
            return $baixo - ($baixo - $cima) * $v / $topo;
        };
        $fmt = function ($v) { return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.'); };
        $txt = function ($s) { return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8'); };
        $cor = '#111827'; $cinza = '#6b7280';

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $largura . '" height="' . $altura . '" viewBox="0 0 ' . $largura . ' ' . $altura . '">';
        $svg .= '<text x="' . ($esq - 12) . '" y="20" font-family="Helvetica" font-size="13" fill="' . $cinza . '" text-anchor="end">mmHg</text>';
        for ($v = 0; $v <= $topo + 1e-9; $v += $passo) {
            $yy = $y($v);
            $svg .= '<line x1="' . $esq . '" y1="' . $yy . '" x2="' . $dir . '" y2="' . $yy . '" stroke="#e5e7eb" stroke-width="1"/>';
            $svg .= '<text x="' . ($esq - 10) . '" y="' . ($yy + 5) . '" font-family="Helvetica" font-size="13" fill="' . $cinza . '" text-anchor="end">' . $fmt($v) . '</text>';
        }
        foreach ($pontos as $i => $p) {
            $svg .= '<text x="' . $x($i) . '" y="' . ($baixo + 20) . '" font-family="Helvetica" font-size="13" fill="' . $cinza . '" text-anchor="middle">' . $txt($p['rotulo']) . '</text>';
        }
        foreach (['oe' => '6,5', 'od' => null] as $olho => $tracejado) {
            $coords = [];
            foreach ($pontos as $i => $p) {
                if ($p[$olho] !== null) $coords[] = round($x($i), 1) . ',' . round($y($p[$olho]), 1);
            }
            if (count($coords) > 1) {
                $svg .= '<polyline points="' . implode(' ', $coords) . '" fill="none" stroke="' . $cor . '" stroke-width="2"'
                    . ($tracejado ? ' stroke-dasharray="' . $tracejado . '"' : '') . '/>';
            }
            foreach ($coords as $c) {
                [$cx, $cy] = explode(',', $c);
                $svg .= '<circle cx="' . $cx . '" cy="' . $cy . '" r="5" stroke="' . $cor . '" stroke-width="2" fill="' . ($olho === 'od' ? $cor : '#ffffff') . '"/>';
            }
        }
        // Legenda
        $ly = $altura - 12;
        $svg .= '<line x1="' . $esq . '" y1="' . ($ly - 5) . '" x2="' . ($esq + 30) . '" y2="' . ($ly - 5) . '" stroke="' . $cor . '" stroke-width="2"/>';
        $svg .= '<circle cx="' . ($esq + 15) . '" cy="' . ($ly - 5) . '" r="5" fill="' . $cor . '"/>';
        $svg .= '<text x="' . ($esq + 40) . '" y="' . $ly . '" font-family="Helvetica" font-size="14" fill="' . $cor . '">Olho direito</text>';
        $lx = $esq + 220;
        $svg .= '<line x1="' . $lx . '" y1="' . ($ly - 5) . '" x2="' . ($lx + 30) . '" y2="' . ($ly - 5) . '" stroke="' . $cor . '" stroke-width="2" stroke-dasharray="6,5"/>';
        $svg .= '<circle cx="' . ($lx + 15) . '" cy="' . ($ly - 5) . '" r="5" stroke="' . $cor . '" stroke-width="2" fill="#ffffff"/>';
        $svg .= '<text x="' . ($lx + 40) . '" y="' . $ly . '" font-family="Helvetica" font-size="14" fill="' . $cor . '">Olho esquerdo</text>';
        $svg .= '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function saveText(Request $request,Agendamento $ID ,$BLOCO = null){

        try {

            if($BLOCO=='bloco-mapeamento-retina'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioMapeamentoRetina::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                    ],
                    [
                        'sn_simplificado' => !empty($conteudo['visualizacaoSimplificada']) ? 'S' : 'N',
                        'vitreo_od' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['vitreo']['od'] ?? null : null,
                        'vitreo_oe' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['vitreo']['oe'] ?? null : null,
                        'disco_optico_od' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['discoOptico']['od'] ?? null : null,
                        'disco_optico_oe' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['discoOptico']['oe'] ?? null : null,
                        'escavacao_od' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['escavacao']['od'] ?? null : null,
                        'escavacao_oe' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['escavacao']['oe'] ?? null : null,
                        'macula_od' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['macula']['od'] ?? null : null,
                        'macula_oe' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['macula']['oe'] ?? null : null,
                        'vasos_od' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['vasos']['od'] ?? null : null,
                        'vasos_oe' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['vasos']['oe'] ?? null : null,
                        'retina_od' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['retina']['od'] ?? null : null,
                        'retina_oe' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['retina']['oe'] ?? null : null,
                        'hip_diag_od' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['hipoteseDiagnostico']['od'] ?? null : null,
                        'hip_diag_oe' => empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['hipoteseDiagnostico']['oe'] ?? null : null,
                        'od' => !empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['simplificado']['od'] ?? null : null,
                        'oe' => !empty($conteudo['visualizacaoSimplificada']) ?  $conteudo['simplificado']['oe'] ?? null : null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );

            }

            if($BLOCO=='bloco-refracao-dinamica'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioRefracoes::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame' => 'autoref_dinamica'
                    ],
                    [
                        'esferico_od' => $conteudo['OD']['esferico'] ?? null,
                        'esferico_oe' => $conteudo['OE']['esferico'] ?? null,
                        'cilindrico_od' => $conteudo['OD']['cilindrico'] ?? null,
                        'cilindrico_oe' => $conteudo['OE']['cilindrico'] ?? null,
                        'eixo_od' => $conteudo['OD']['eixo'] ?? null,
                        'eixo_oe' => $conteudo['OE']['eixo'] ?? null,
                        'adicao_od' => $conteudo['OD']['adicao'] ?? null,
                        'adicao_oe' => $conteudo['OE']['adicao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-refracao-estatica'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioRefracoes::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame' => 'autoref_estatica'
                    ],
                    [
                        'esferico_od' => $conteudo['OD']['esferico'] ?? null,
                        'esferico_oe' => $conteudo['OE']['esferico'] ?? null,
                        'cilindrico_od' => $conteudo['OD']['cilindrico'] ?? null,
                        'cilindrico_oe' => $conteudo['OE']['cilindrico'] ?? null,
                        'eixo_od' => $conteudo['OD']['eixo'] ?? null,
                        'eixo_oe' => $conteudo['OE']['eixo'] ?? null,
                        'adicao_od' => $conteudo['OD']['adicao'] ?? null,
                        'adicao_oe' => $conteudo['OE']['adicao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-refracao-dinamica-sugestiva'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioRefracoes::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame' => 'refracao_dinamica'
                    ],
                    [
                        'esferico_od' => $conteudo['OD']['esferico'] ?? null,
                        'esferico_oe' => $conteudo['OE']['esferico'] ?? null,
                        'cilindrico_od' => $conteudo['OD']['cilindrico'] ?? null,
                        'cilindrico_oe' => $conteudo['OE']['cilindrico'] ?? null,
                        'eixo_od' => $conteudo['OD']['eixo'] ?? null,
                        'eixo_oe' => $conteudo['OE']['eixo'] ?? null,
                        'dp_od' => $conteudo['OD']['dp'] ?? null,
                        'dp_oe' => $conteudo['OE']['dp'] ?? null,
                        'av_od' => $conteudo['OD']['av'] ?? null,
                        'av_oe' => $conteudo['OE']['av'] ?? null,
                        'adicao_od' => $conteudo['OD']['adicao'] ?? null,
                        'adicao_oe' => $conteudo['OE']['adicao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-refracao-estatica-sugestiva'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioRefracoes::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame' => 'refracao_estatica'
                    ],
                    [
                        'esferico_od' => $conteudo['OD']['esferico'] ?? null,
                        'esferico_oe' => $conteudo['OE']['esferico'] ?? null,
                        'cilindrico_od' => $conteudo['OD']['cilindrico'] ?? null,
                        'cilindrico_oe' => $conteudo['OE']['cilindrico'] ?? null,
                        'eixo_od' => $conteudo['OD']['eixo'] ?? null,
                        'eixo_oe' => $conteudo['OE']['eixo'] ?? null,
                        'dp_od' => $conteudo['OD']['dp'] ?? null,
                        'dp_oe' => $conteudo['OE']['dp'] ?? null,
                        'av_od' => $conteudo['OD']['av'] ?? null,
                        'av_oe' => $conteudo['OE']['av'] ?? null,
                        'adicao_od' => $conteudo['OD']['adicao'] ?? null,
                        'adicao_oe' => $conteudo['OE']['adicao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-receita-oculos'){
                $conteudo = json_decode($request->conteudo, true) ?? [];
                $dados = [
                    'sn_dist_vertice' => !empty($conteudo['distVertice']),
                    'sn_prismaticas' => !empty($conteudo['prismaticas']),
                    'materia_prima' => $conteudo['materiaPrima'] ?? null,
                    // Vários tratamentos (multisseleção na tela) gravados separados por vírgula
                    'tratamento' => is_array($conteudo['tratamento'] ?? null)
                        ? (implode(', ', array_filter(array_map('trim', $conteudo['tratamento']), 'strlen')) ?: null)
                        : ($conteudo['tratamento'] ?? null),
                    'tipo_lente' => $conteudo['tipoLente'] ?? null,
                    'instrucoes' => $conteudo['instrucoes'] ?? null,
                    'cd_usuario' => auth()->user()->cd_usuario ?? null,
                ];
                foreach (['OD' => 'od', 'OE' => 'oe'] as $grupo => $sufixo) {
                    foreach (['esferico', 'cilindrico', 'eixo', 'dp', 'adicao'] as $campo) {
                        $dados[$campo . '_' . $sufixo] = $conteudo[$grupo][$campo] ?? null;
                    }
                    // Vértice e prisma/base só valem com os respectivos toggles ligados
                    $dados['vertice_' . $sufixo] = !empty($conteudo['distVertice']) ? ($conteudo[$grupo]['vertice'] ?? null) : null;
                    $dados['prisma_' . $sufixo] = !empty($conteudo['prismaticas']) ? ($conteudo[$grupo]['prisma'] ?? null) : null;
                    $dados['base_' . $sufixo] = !empty($conteudo['prismaticas']) ? ($conteudo[$grupo]['base'] ?? null) : null;
                }
                ProntuarioReceitaOculos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                    ],
                    $dados + ['cd_paciente' => $ID->cd_paciente]
                );
            }

            if($BLOCO=='bloco-lentes-contato'){
                $conteudo = json_decode($request->conteudo, true) ?? [];
                $snGel = !empty($conteudo['gelatinosa']);
                $snRig = !empty($conteudo['rigida']);
                $gel = $conteudo['lenteGelatinosa'] ?? [];
                $rig = $conteudo['lenteRigida'] ?? [];

                // Campos de um tipo desativado são gravados vazios
                $dados = [
                    'sn_gelatinosa' => $snGel,
                    'sn_rigida' => $snRig,
                    'gel_marca' => $snGel ? ($gel['marca'] ?? null) : null,
                    'gel_orientacao' => $snGel ? ($gel['orientacao'] ?? null) : null,
                    'rig_orientacao' => $snRig ? ($rig['orientacao'] ?? null) : null,
                    'cd_usuario' => auth()->user()->cd_usuario ?? null,
                ];
                foreach (['OD' => 'od', 'OE' => 'oe'] as $grupo => $sufixo) {
                    foreach (['esferico', 'cilindrico', 'eixo', 'adicao', 'av'] as $campo) {
                        $dados['gel_' . $campo . '_' . $sufixo] = $snGel ? ($gel[$grupo][$campo] ?? null) : null;
                    }
                    foreach (['modelo', 'curva_base', 'diametro', 'grau', 'fabricante', 'av'] as $campo) {
                        $dados['rig_' . $campo . '_' . $sufixo] = $snRig ? ($rig[$grupo][$campo] ?? null) : null;
                    }
                }
                ProntuarioLentesContato::updateOrCreate(
                    ['cd_agendamento' => $ID->cd_agendamento],
                    $dados + ['cd_paciente' => $ID->cd_paciente]
                );
            }

            if($BLOCO=='bloco-atestados-declaracoes'){
                $c = json_decode($request->conteudo, true) ?? [];
                $data = function ($v) {
                    if (!$v) return null;
                    $dt = \DateTime::createFromFormat('!Y-m-d', $v);
                    return ($dt && $dt->format('Y-m-d') === $v) ? $v : null;
                };
                $hora = function ($v) {
                    return ($v && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $v)) ? $v : null;
                };
                $af = $c['afastamento'] ?? [];
                $co = $c['comparecimento'] ?? [];
                $ac = $c['acompanhante'] ?? [];
                $snAf = !empty($af['ativo']);
                $snCo = !empty($co['ativo']);
                $snAc = !empty($ac['ativo']);
                $locaisValidos = ['Curso', 'Escola', 'Faculdade', 'Trabalho'];
                $locais = array_values(array_intersect($locaisValidos, (array) ($af['locais'] ?? [])));

                // Seções desmarcadas são gravadas vazias. Os horários servem às duas declarações.
                ProntuarioAtestado::updateOrCreate(
                    ['cd_agendamento' => $ID->cd_agendamento],
                    [
                        'cd_paciente' => $ID->cd_paciente,
                        'sn_afastamento' => $snAf,
                        'afast_data' => $snAf ? $data($af['data'] ?? null) : null,
                        'afast_cpf' => $snAf ? (substr((string) ($af['cpf'] ?? ''), 0, 14) ?: null) : null,
                        'afast_periodo' => $snAf ? (substr((string) ($af['periodo'] ?? ''), 0, 100) ?: null) : null,
                        'afast_cd_cid' => $snAf ? ($af['cd_cid'] ?? null) : null,
                        'afast_ds_cid' => $snAf ? ($af['ds_cid'] ?? null) : null,
                        'afast_locais' => $snAf && $locais ? $locais : null,
                        'sn_comparecimento' => $snCo,
                        'comp_data' => ($snCo || $snAc) ? $data($co['data'] ?? null) : null,
                        'comp_chegada' => ($snCo || $snAc) ? $hora($co['chegada'] ?? null) : null,
                        'comp_saida' => ($snCo || $snAc) ? $hora($co['saida'] ?? null) : null,
                        'sn_acompanhante' => $snAc,
                        // Acompanhante usa a mesma data da declaração de comparecimento
                        'acomp_data' => $snAc ? $data($co['data'] ?? null) : null,
                        'acomp_nome' => $snAc ? (substr((string) ($ac['nome'] ?? ''), 0, 255) ?: null) : null,
                        'acomp_cpf' => $snAc ? (substr((string) ($ac['cpf'] ?? ''), 0, 14) ?: null) : null,
                        'mais_informacoes' => $c['maisInformacoes'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-complemento-glaucoma'){
                $c = json_decode($request->conteudo, true) ?? [];
                $texto = function ($v, $max) {
                    $v = trim((string) ($v ?? ''));
                    return $v === '' ? null : mb_substr($v, 0, $max);
                };
                $simNao = function ($v) {
                    return $v === true || $v === false ? $v : null;
                };
                $medicamentosValidos = [
                    'Bimatoprost 0,03% 3ml', 'Brimonidina tartarato 2 mg/ml', 'Brinzolamida',
                    'Cloridrato de dorzolamida 2%', 'Latanoprost 0,005% 2,5ml', 'Timolol 0,5%', 'Travaprost 0,004% 2,5ml',
                ];
                $linhas = [];
                foreach (array_slice((array) ($c['medicamentos'] ?? []), 0, 4) as $m) {
                    $m = (array) $m;
                    $linhas[] = [
                        'medicamento' => in_array($m['medicamento'] ?? null, $medicamentosValidos, true) ? $m['medicamento'] : null,
                        'mes1' => $texto($m['mes1'] ?? null, 50),
                        'mes2' => $texto($m['mes2'] ?? null, 50),
                        'mes3' => $texto($m['mes3'] ?? null, 50),
                        'posologia' => $texto($m['posologia'] ?? null, 255),
                        'olho' => in_array($m['olho'] ?? null, ['OE', 'OD', 'AO'], true) ? $m['olho'] : null,
                    ];
                }
                $tratamento = $simNao($c['tratamentoPrevio'] ?? null);

                ProntuarioComplementoGlaucoma::updateOrCreate(
                    ['cd_agendamento' => $ID->cd_agendamento],
                    [
                        'cd_paciente' => $ID->cd_paciente,
                        'medicamentos' => $linhas,
                        'anamnese' => $texto($c['anamnese'] ?? null, 65000),
                        'sn_tratamento_previo' => $tratamento,
                        // O relato só vale quando o paciente fez/faz tratamento
                        'relato_tratamento' => $tratamento === true ? $texto($c['relato'] ?? null, 65000) : null,
                        'sn_incapaz' => $simNao($c['incapaz'] ?? null),
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-curva-tensional'){
                $conteudo = json_decode($request->conteudo, true);

                $curva = ProntuarioCurvaTensional::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_aparelho' => $conteudo['aparelho'] ?? null
                    ],
                    [
                        'ds_laudo' => $conteudo['laudo'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
                ProntuarioCurvaTensionalHora::where('id_curva', $curva->id)
                    ->delete();
                foreach($conteudo['medicoes'] as $medicao){
                    $horario = $medicao['horario'] ?? null;

                    ProntuarioCurvaTensionalHora::create(
                        [
                            'id_curva' => $curva->id,
                            'horario' => $horario,
                            'od' => $medicao['od'] ?? null,
                            'oe' => $medicao['oe'] ?? null,
                            'cd_usuario' => auth()->user()->cd_usuario ?? null,
                        ]
                    );
                }

            }

            if($BLOCO=='bloco-pressao-intraocular'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioPressaoIntraocular::where('cd_agendamento', $ID->cd_agendamento)
                    ->where('cd_paciente', $ID->cd_paciente)
                    ->delete();
                foreach($conteudo['medicoes'] as $medicao){
                    $horario = $medicao['horario'] ?? null;
                    if ($horario && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $horario)) {
                        throw new Exception("Horário inválido: {$horario}");
                    }

                    ProntuarioPressaoIntraocular::updateOrCreate(
                        [
                            'cd_agendamento' => $ID->cd_agendamento,
                            'cd_paciente' => $ID->cd_paciente,
                            'cd_aparelho' => $medicao['aparelho'] ?? null,
                            'horario' => $horario
                        ],
                        [
                            'od' => $medicao['od'] ?? null,
                            'oe' => $medicao['oe'] ?? null,
                            'cd_usuario' => auth()->user()->cd_usuario ?? null,
                        ]
                    );
                }
            }

            if($BLOCO=='bloco-biomicroscopia'){
                $conteudo = json_decode($request->conteudo, true);

                ProntuarioBiomicroscopia::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente
                    ],
                    [
                        'cilios_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['cilios']['od'] ?? null : null,
                        'cilios_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['cilios']['oe'] ?? null : null,
                        'conjuntiva_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['conjuntiva']['od'] ?? null : null,
                        'conjuntiva_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['conjuntiva']['oe'] ?? null : null,
                        'cornea_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['cornea']['od'] ?? null : null,
                        'cornea_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['cornea']['oe'] ?? null : null,
                        'camara_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['camaraAnterior']['od'] ?? null : null,
                        'camara_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['camaraAnterior']['oe'] ?? null : null,
                        'iris_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['iris']['od'] ?? null : null,
                        'iris_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['iris']['oe'] ?? null : null,
                        'pupila_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['pupila']['od'] ?? null : null,
                        'pupila_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['pupila']['oe'] ?? null : null,
                        'cristalino_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['cristalino']['od'] ?? null : null,
                        'cristalino_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['cristalino']['oe'] ?? null : null,
                        'vitreo_od' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['vitreoAnterior']['od'] ?? null : null,
                        'vitreo_oe' => empty($conteudo['visualizacaoSimplificada']) ? $conteudo['vitreoAnterior']['oe'] ?? null : null,
                        'biomicroscopia_od' =>  $conteudo['fundo']['od'] ?? null,
                        'biomicroscopia_oe' => $conteudo['fundo']['oe'] ?? null,
                        'padrao_od' => !empty($conteudo['visualizacaoSimplificada']) ? $conteudo['simplificado']['od'] ?? null : null,
                        'padrao_oe' => !empty($conteudo['visualizacaoSimplificada']) ? $conteudo['simplificado']['oe'] ?? null : null,
                        'sn_simplificado' => !empty($conteudo['visualizacaoSimplificada']) ? 'S' : 'N',

                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );

            }

            if($BLOCO=='bloco-gonioscopia'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'gonioscopia'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-reflexos'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioReflexos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                    ],
                    [
                        'fotomotor_direto_od' => $conteudo['fotomotorDireto']['od'] ?? null,
                        'fotomotor_direto_oe' => $conteudo['fotomotorDireto']['oe'] ?? null,
                        'consensual_od' => $conteudo['consensual']['od'] ?? null,
                        'consensual_oe' => $conteudo['consensual']['oe'] ?? null,
                        'dpar_od' => $conteudo['dpar']['od'] ?? null,
                        'dpar_oe' => $conteudo['dpar']['oe'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );

            }

            if($BLOCO=='bloco-motilidade-ocular-extrinseca'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'motilidade-ocular'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-esquiascopia'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'esquiascopia'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-avsc'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'avsc'
                    ],
                    [
                        'od' => $conteudo['olho_direito'],
                        'oe' => $conteudo['olho_esquerdo'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-avcc'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'avcc'
                    ],
                    [
                        'od' => $conteudo['olho_direito'],
                        'oe' => $conteudo['olho_esquerdo'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-tonometria'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioTonometria::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente
                    ],
                    [
                        'cd_aparelho' => $conteudo['aparelho'] ?? null,
                        'horario' => $conteudo['horario'] ?? null,
                        'od' => $conteudo['od'] ?? null,
                        'oe' => $conteudo['oe'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-informacoes-adicionais'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioDescricao::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'inf_adicionais'
                    ],
                    [
                        'ds_exame' => $conteudo ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-campo-confrontacao'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioDescricao::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'campo_confrontacao'
                    ],
                    [
                        'ds_exame' => $conteudo ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-teste-sensibilidade-mimica-facial'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioDescricao::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'teste_sensibilidade'
                    ],
                    [
                        'ds_exame' => $conteudo ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }


            if($BLOCO=='bloco-cover-test'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioDescricao::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'cover_test'
                    ],
                    [
                        'ds_exame' => $conteudo ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-solicitacao-exames'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioDescricao::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'solic_exames_obs'
                    ],
                    [
                        'ds_exame' => $conteudo ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-biometria'){
                $conteudo = json_decode($request->conteudo, true);

                ProntuarioBiometria::where('cd_agendamento', $ID->cd_agendamento)
                    ->where('cd_paciente', $ID->cd_paciente)
                    ->delete();
                foreach($conteudo['medidas'] ?? [] as $medida){
                    ProntuarioBiometria::create(
                        [
                            'cd_agendamento' => $ID->cd_agendamento,
                            'cd_paciente' => $ID->cd_paciente,
                            'descricao' => $medida['nome'] ?? null,
                            'od' => $medida['od'] ?? null,
                            'oe' => $medida['oe'] ?? null,
                            'cd_usuario' => auth()->user()->cd_usuario ?? null,
                        ]
                    );
                }
            }

            if($BLOCO=='bloco-retinografia'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'retinografia'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-paquimetria'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'paquimetria'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }


            if($BLOCO=='bloco-campo-visual'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioCampoVisual::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                    ],
                    [
                        'id_aparelho' => $conteudo['aparelho'] ?? null,
                        'md_d' => $conteudo['od']['md'] ?? null,
                        'md_e' => $conteudo['oe']['md'] ?? null,
                        'psd_d' => $conteudo['od']['psd'] ?? null,
                        'psd_e' => $conteudo['oe']['psd'] ?? null,
                        'laudo_d' => $conteudo['od']['laudo'] ?? null,
                        'laudo_e' => $conteudo['oe']['laudo'] ?? null,
                        'obs' => $conteudo['observacao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }


            if($BLOCO=='bloco-oct-macula'){
                $conteudo = json_decode($request->conteudo, true);

                ProntuarioOctMacula::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                    ],
                    [
                        'resultado_od' => $conteudo['od']['resultado'] ?? null,
                        'obs_od' => $conteudo['od']['observacao'] ?? null,
                        'resultado_oe' => $conteudo['oe']['resultado'] ?? null,
                        'obs_oe' => $conteudo['oe']['observacao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );

            }

            if($BLOCO=='bloco-oct-nervo-optico'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'oct_nervo_optico'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-oct-segmento-anterior'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'oct_seg_anterior'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-oct-a'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'oct_a'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }


            if($BLOCO=='bloco-topografia'){
                $conteudo = json_decode($request->conteudo, true);
                $od = $conteudo['od'] ?? [];
                $oe = $conteudo['oe'] ?? [];


                ProntuarioTopografia::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                    ],
                    [
                        'sn_simplificada' => !empty($conteudo['visualizacaoSimplificada']) ? 'S' : 'N',
                        'cd_aparelho_olho' => $conteudo['aparelho'] ?? null,
                        'k1_curvatura_d' => $od['k1']['curvatura'] ?? null,
                        'k1_raio_d' => $od['k1']['raio'] ?? null,
                        'k1_eixo_d' => $od['k1']['eixo'] ?? null,
                        'k1_curvatura_e' => $oe['k1']['curvatura'] ?? null,
                        'k1_raio_e' => $oe['k1']['raio'] ?? null,
                        'k1_eixo_e' => $oe['k1']['eixo'] ?? null,
                        'k2_curvatura_d' => $od['k2']['curvatura'] ?? null,
                        'k2_raio_d' => $od['k2']['raio'] ?? null,
                        'k2_eixo_d' => $od['k2']['eixo'] ?? null,
                        'k2_curvatura_e' => $oe['k2']['curvatura'] ?? null,
                        'k2_raio_e' => $oe['k2']['raio'] ?? null,
                        'k2_eixo_e' => $oe['k2']['eixo'] ?? null,
                        'kmax_curvatura_d' => $od['kmax']['curvatura'] ?? null,
                        'kmax_raio_d' => $od['kmax']['raio'] ?? null,
                        'kmax_eixo_d' => $od['kmax']['eixo'] ?? null,
                        'kmax_curvatura_e' => $oe['kmax']['curvatura'] ?? null,
                        'kmax_raio_e' => $oe['kmax']['raio'] ?? null,
                        'kmax_eixo_e' => $oe['kmax']['eixo'] ?? null,
                        'cilindro_d' => $od['cilindro'] ?? null,
                        'cilindro_e' => $oe['cilindro'] ?? null,
                        'kmedio_d' => $od['kmedio'] ?? null,
                        'kmedio_e' => $oe['kmedio'] ?? null,
                        'esp_cornea_d' => $od['esp_central_cornea'] ?? null,
                        'esp_cornea_e' => $oe['esp_central_cornea'] ?? null,
                        'pupila_d' => $od['diametro_pupila'] ?? null,
                        'pupila_e' => $oe['diametro_pupila'] ?? null,
                        'cornea_d' => $od['diametro_cornea'] ?? null,
                        'cornea_e' => $oe['diametro_cornea'] ?? null,
                        'kappa_d' => $od['ang_kappa'] ?? null,
                        'kappa_e' => $oe['ang_kappa'] ?? null,
                        'nasal_d' => $od['ang_nasal'] ?? null,
                        'nasal_e' => $oe['ang_nasal'] ?? null,
                        'temporal_d' => $od['ang_temporal'] ?? null,
                        'temporal_e' => $oe['ang_temporal'] ?? null,
                        'kpi_d' => $od['kpi'] ?? null,
                        'kpi_e' => $oe['kpi'] ?? null,
                        'impressao_d' => $od['impressao'] ?? null,
                        'impressao_e' => $oe['impressao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );

            }

            if($BLOCO=='bloco-tomografia-corneana_pentacam'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'tomog_corn_pent'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-tomografia-corneana_galilei'){
                $conteudo = json_decode($request->conteudo, true);
                ProntuarioTomogCornGalilei::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                    ],
                    [
                        'astigmatismo_d' => $conteudo['od']['astigmatismo'] ?? null,
                        'astigmatismo_e' => $conteudo['oe']['astigmatismo'] ?? null,
                        'curvo_d' => $conteudo['od']['curvo'] ?? null,
                        'curvo_e' => $conteudo['oe']['curvo'] ?? null,
                        'plano_d' => $conteudo['od']['plano'] ?? null,
                        'plano_e' => $conteudo['oe']['plano'] ?? null,
                        'fino_d' => $conteudo['od']['fino'] ?? null,
                        'fino_e' => $conteudo['oe']['fino'] ?? null,
                        'kappa_d' => $conteudo['od']['kappa'] ?? null,
                        'kappa_e' => $conteudo['oe']['kappa'] ?? null,
                        'kpi_d' => $conteudo['od']['kpi'] ?? null,
                        'kpi_e' => $conteudo['oe']['kpi'] ?? null,
                        'kmax_d' => $conteudo['od']['kmax'] ?? null,
                        'kmax_e' => $conteudo['oe']['kmax'] ?? null,
                        'kmedio_d' => $conteudo['od']['kmedio'] ?? null,
                        'kmedio_e' => $conteudo['oe']['kmedio'] ?? null,
                        'laudo_d' => $conteudo['od']['laudo'] ?? null,
                        'laudo_e' => $conteudo['oe']['laudo'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );

            }

            if($BLOCO=='bloco-microscopia-especular-corneana'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'micro_esp_cornea'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-indocianinografia-icg'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'indocianinog_icg'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-angiofluoresceinografia-afg'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'angiofluoresc_afg'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-usg-ocular'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'usg_ocular'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-eletrorretinograma-erg-campo-total'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'erg_campo_total'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-eletrorretinograma-erg-multifocal'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'erg_multifocal'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-potencial-visual-evocado-pve'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'pve'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-pve-de-varredura'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'pve_varredura'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-potencial-acuidade-macular'){

                $conteudo = json_decode($request->conteudo, true);
                ProntuarioOlhos::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                        'cd_exame_olho' => 'pot_acuid_macular'
                    ],
                    [
                        'od' => $conteudo['od'],
                        'oe' => $conteudo['oe'],
                        'descricao' => $conteudo['descricao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }

            if($BLOCO=='bloco-ceratometria'){

                $conteudo = json_decode($request->conteudo, true);
                $od = $conteudo['od'] ?? [];
                $oe = $conteudo['oe'] ?? [];
                ProntuarioCeratometria::updateOrCreate(
                    [
                        'cd_agendamento' => $ID->cd_agendamento,
                        'cd_paciente' => $ID->cd_paciente,
                    ],
                    [
                        'id_aparelho_ceratometria' => $conteudo['aparelho'] ?? null,
                        'k1_curvatura_d' => $od['k1_curvatura'] ?? null,
                        'k1_curvatura_e' => $oe['k1_curvatura'] ?? null,
                        'k1_eixo_d' => $od['k1_eixo'] ?? null,
                        'k1_eixo_e' => $oe['k1_eixo'] ?? null,
                        'k2_curvatura_d' => $od['k2_curvatura'] ?? null,
                        'k2_curvatura_e' => $oe['k2_curvatura'] ?? null,
                        'k2_eixo_d' => $od['k2_eixo'] ?? null,
                        'k2_eixo_e' => $oe['k2_eixo'] ?? null,
                        'cilindro_curvatura_d' => $od['cilindro_curvatura'] ?? null,
                        'cilindro_curvatura_e' => $oe['cilindro_curvatura'] ?? null,
                        'cilindro_eixo_d' => $od['cilindro_eixo'] ?? null,
                        'cilindro_eixo_e' => $oe['cilindro_eixo'] ?? null,
                        'kmax_d' => $od['kmax'] ?? null,
                        'kmax_e' => $oe['kmax'] ?? null,
                        'impressao_d' => $od['impressao'] ?? null,
                        'impressao_e' => $oe['impressao'] ?? null,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );

            }


            $conteudo = $request->input('conteudo');

            if($BLOCO=='bloco-historia-doenca-atual'){
                if(!$conteudo) return false;
                $retorno = $ID->update([
                    'hist_oft' => $conteudo
                ]);
            }
            if($BLOCO=="bloco-anamnese"){
                if(!$conteudo) return false;
                $retorno = $ID->update([
                    'anamnese' => $conteudo
                ]);
            }
            if($BLOCO=='bloco-retorno'){
                // conteudo = data no formato Y-m-d (vazio limpa o retorno)
                $data = null;
                if ($conteudo) {
                    $dt = \DateTime::createFromFormat('!Y-m-d', $conteudo);
                    if (!$dt || $dt->format('Y-m-d') !== $conteudo) {
                        return response()->json(['message' => 'Data de retorno inválida.', 'notice' => true], 400);
                    }
                    $data = $conteudo;
                }
                $retorno = ProntuarioRetorno::updateOrCreate(
                    ['cd_agendamento' => $ID->cd_agendamento],
                    [
                        'cd_paciente' => $ID->cd_paciente,
                        'dt_retorno' => $data,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }
            if($BLOCO=='bloco-mais-informacoes'){
                // Aceita vazio para permitir apagar o texto
                $retorno = ProntuarioMaisInformacoes::updateOrCreate(
                    ['cd_agendamento' => $ID->cd_agendamento],
                    [
                        'cd_paciente' => $ID->cd_paciente,
                        'conteudo' => $conteudo,
                        'cd_usuario' => auth()->user()->cd_usuario ?? null,
                    ]
                );
            }


            return response()->json([
                'ID' => $ID,
                'BLOCO' => $BLOCO,
                'conteudo' => $conteudo ?? null,
                'retorno' => $retorno ?? null
            ]);

        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Botão "Excluir" do cabeçalho do bloco: apaga o que o bloco salvou NESTE atendimento.
     * $tipo é o id do bloco na tela. Nos blocos da anamnese que a tela lista por paciente (antecedentes, hábitos...)
     * só saem os registros deste atendimento; os de outras consultas do paciente ficam.
     */
    public function excluirFormulario(Agendamento $agendamento, $tipo)
    {
        $cd = $agendamento->cd_agendamento;

        // Apaga as linhas deste atendimento dos models informados
        $doAtendimento = function (...$models) use ($cd) {
            return function () use ($models, $cd) {
                foreach ($models as $model) {
                    $model::where('cd_agendamento', $cd)->delete();
                }
            };
        };
        // Exames com um registro por olho (ProntuarioOlhos), pelo cd_exame_olho
        $exameOlhos = function ($exame) use ($cd) {
            return function () use ($exame, $cd) {
                ProntuarioOlhos::where('cd_agendamento', $cd)->where('cd_exame_olho', $exame)->delete();
            };
        };
        $refracao = function ($exame) use ($cd) {
            return function () use ($exame, $cd) {
                ProntuarioRefracoes::where('cd_agendamento', $cd)->where('cd_exame', $exame)->delete();
            };
        };
        $descricao = function ($exame) use ($cd) {
            return function () use ($exame, $cd) {
                ProntuarioDescricao::where('cd_agendamento', $cd)->where('cd_exame_olho', $exame)->delete();
            };
        };

        $exclusoes = [
            // Anamnese oftalmológica
            'bloco-triagem-enfermagem' => function () {}, // o bloco não salva dados
            'bloco-historia-doenca-atual' => function () use ($agendamento) { $agendamento->update(['hist_oft' => null]); },
            'bloco-anamnese' => function () use ($agendamento) { $agendamento->update(['anamnese' => null]); },
            'bloco-antecedentes-oftalmologicos' => $doAtendimento(ProntuarioAntecedentes::class),
            'bloco-cirurgias-oftalmologicas-anteriores' => $doAtendimento(ProntuarioCirurgiasAnteriores::class),
            'bloco-habitos-de-vida' => $doAtendimento(ProntuarioHabitos::class),
            'bloco-outros-medicamentos-em-uso' => $doAtendimento(ProntuarioOutroMedic::class),
            'bloco-alergias' => $doAtendimento(ProntuarioAlergias::class),

            // Exames oftalmológicos
            'bloco-avsc' => $exameOlhos('avsc'),
            'bloco-avcc' => $exameOlhos('avcc'),
            'bloco-tonometria' => $doAtendimento(ProntuarioTonometria::class),
            'bloco-refracao-dinamica' => $refracao('autoref_dinamica'),
            'bloco-refracao-estatica' => $refracao('autoref_estatica'),
            'bloco-refracao-dinamica-sugestiva' => $refracao('refracao_dinamica'),
            'bloco-refracao-estatica-sugestiva' => $refracao('refracao_estatica'),
            'bloco-biomicroscopia' => $doAtendimento(ProntuarioBiomicroscopia::class),
            'bloco-pressao-intraocular' => $doAtendimento(ProntuarioPressaoIntraocular::class),
            'bloco-curva-tensional' => function () use ($cd) {
                $curvas = ProntuarioCurvaTensional::where('cd_agendamento', $cd)->pluck('id');
                ProntuarioCurvaTensionalHora::whereIn('id_curva', $curvas)->delete();
                ProntuarioCurvaTensional::whereIn('id', $curvas)->delete();
            },
            'bloco-gonioscopia' => $exameOlhos('gonioscopia'),
            'bloco-esquiascopia' => $exameOlhos('esquiascopia'),
            'bloco-mapeamento-retina' => $doAtendimento(ProntuarioMapeamentoRetina::class),
            'bloco-motilidade-ocular-extrinseca' => $exameOlhos('motilidade-ocular'),
            'bloco-cover-test' => $descricao('cover_test'),
            'bloco-reflexos' => $doAtendimento(ProntuarioReflexos::class),
            'bloco-informacoes-adicionais' => $descricao('inf_adicionais'),
            'bloco-campo-confrontacao' => $descricao('campo_confrontacao'),
            'bloco-teste-sensibilidade-mimica-facial' => $descricao('teste_sensibilidade'),

            // Exames complementares
            'bloco-biometria' => $doAtendimento(ProntuarioBiometria::class),
            'bloco-retinografia' => $exameOlhos('retinografia'),
            'bloco-paquimetria' => $exameOlhos('paquimetria'),
            'bloco-campo-visual' => $doAtendimento(ProntuarioCampoVisual::class),
            'bloco-oct-macula' => $doAtendimento(ProntuarioOctMacula::class),
            'bloco-oct-nervo-optico' => $exameOlhos('oct_nervo_optico'),
            'bloco-oct-segmento-anterior' => $exameOlhos('oct_seg_anterior'),
            'bloco-oct-a' => $exameOlhos('oct_a'),
            'bloco-topografia' => $doAtendimento(ProntuarioTopografia::class),
            'bloco-tomografia-corneana_pentacam' => $exameOlhos('tomog_corn_pent'),
            'bloco-tomografia-corneana_galilei' => $doAtendimento(ProntuarioTomogCornGalilei::class),
            'bloco-microscopia-especular-corneana' => $exameOlhos('micro_esp_cornea'),
            'form-microscopia-especular-corneana' => $exameOlhos('micro_esp_cornea'), // id usado no menu
            'bloco-indocianinografia-icg' => $exameOlhos('indocianinog_icg'),
            'bloco-angiofluoresceinografia-afg' => $exameOlhos('angiofluoresc_afg'),
            'bloco-usg-ocular' => $exameOlhos('usg_ocular'),
            'bloco-eletrorretinograma-erg-campo-total' => $exameOlhos('erg_campo_total'),
            'bloco-eletrorretinograma-erg-multifocal' => $exameOlhos('erg_multifocal'),
            'bloco-potencial-visual-evocado-pve' => $exameOlhos('pve'),
            'bloco-pve-de-varredura' => $exameOlhos('pve_varredura'),
            'bloco-potencial-acuidade-macular' => $exameOlhos('pot_acuid_macular'),
            'bloco-ceratometria' => $doAtendimento(ProntuarioCeratometria::class),

            // Informações cirúrgicas
            'bloco-dados-cirurgia' => $doAtendimento(ProntuarioDadosCirurgia::class),
            'bloco-anestesia' => $doAtendimento(ProntuarioDadosAnestesia::class),
            'bloco-produtos-utilizados' => $doAtendimento(ProntuarioProdutosUtilizados::class),
            'bloco-patologia-tratada' => $doAtendimento(ProntuarioPatologiaTratada::class),
            'bloco-anotacao-cirurgica' => $doAtendimento(ProntuarioAnotacaoCirurgica::class),
            'bloco-intercorrencias' => $doAtendimento(ProntuarioIntercorrencia::class),

            // Diagnóstico
            'bloco-hipotese-diagnostica' => $doAtendimento(ProntuarioDiagnostico::class),
            'bloco-cid' => $doAtendimento(ProntuarioCid::class),

            // Conduta
            'bloco-solicitacao-exames' => function () use ($doAtendimento, $descricao) {
                $doAtendimento(ProntuarioSolicitacaoExames::class)();
                $descricao('solic_exames_obs')();
            },
            'bloco-solicitacao-tratamento' => function () use ($cd) {
                $tratamentos = ProntuarioTratamento::where('cd_agendamento', $cd)->pluck('id');
                ProntuarioTratamentoDose::whereIn('id_tratamento', $tratamentos)->delete();
                ProntuarioTratamento::whereIn('id', $tratamentos)->delete();
            },
            'bloco-solicitacao-cirurgia' => $doAtendimento(ProntuarioSolicitacaoCirurgias::class),
            'bloco-apa' => $doAtendimento(ProntuarioApa::class),
            'bloco-encaminhamento' => $doAtendimento(ProntuarioEncaminhamento::class),
            'bloco-prescricao-medicamentosa' => $doAtendimento(ProntuarioPrescricao::class),
            'bloco-receita-oculos' => $doAtendimento(ProntuarioReceitaOculos::class),
            'bloco-lentes-contato' => $doAtendimento(ProntuarioLentesContato::class),
            'bloco-orientacao-paciente' => $doAtendimento(ProntuarioOrientacaoPaciente::class),
            'bloco-mais-informacoes' => $doAtendimento(ProntuarioMaisInformacoes::class),
            'bloco-retorno' => $doAtendimento(ProntuarioRetorno::class),
            'bloco-atestados-declaracoes' => $doAtendimento(ProntuarioAtestado::class),
            'bloco-laudos' => $doAtendimento(ProntuarioLaudo::class),
            'bloco-complemento-glaucoma' => $doAtendimento(ProntuarioComplementoGlaucoma::class),
        ];

        if (!isset($exclusoes[$tipo])) {
            return response()->json(['message' => 'Formulário não encontrado para exclusão.'], 422);
        }

        try {
            DB::transaction($exclusoes[$tipo]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }

        return response()->json(['message' => 'Formulário excluído.']);
    }

    public function saveItem(Request $request, $ID = null){

        try {

            $descricao = $request->input('descricao');
            if(!$descricao) {
                return response()->json([  'message' => 'Descricao não fornecido'  ], 400);
            };

            DB::beginTransaction();

            if($ID=='antecedente'){
                $retorno = AntecedentesOftalmologicos::firstOrCreate([
                    'descricao' => $descricao
                ]);
            }

            if($ID=='cirurgia'){
                $retorno = ProntuarioCirurgias::firstOrCreate([
                    'descricao' => $descricao
                ]);
            }

            if($ID=='alergia'){
                $retorno = Alergias::firstOrCreate([
                    'descricao' => $descricao
                ]);
            }

            if($ID=='anestesia'){
                $retorno = Anestesias::firstOrCreate([
                    'nm_anestesia' => $descricao
                ], [
                    'id' => (string) Str::uuid()
                ]);
            }

            if($ID=='produto'){
                $novoId = (string) Str::uuid();
                $retorno = ProdutoOlho::firstOrCreate([
                    'nm_produto' => $descricao
                ], [
                    'id' => $novoId,
                    'item_id' => $novoId
                ]);
            }

            if($ID=='especialista'){
                $retorno = Especialista::firstOrCreate([
                    'nome' => $descricao
                ], [
                    'id' => (string) Str::uuid()
                ]);
            }


            DB::commit();

            return response()->json($retorno ?? null);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function saveAntecedente(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_antecedente' => 'required',
                'antecedente' => 'required',
                'situacao' => "nullable|string"
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioAntecedentes::create([
                'id_antecedente' => $request->input('id_antecedente'),
                'antecedente' => $request->input('antecedente'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
                'situacao' => $request->input('situacao') ?? null
            ]);

            $retorno = ProntuarioAntecedentes::where('cd_paciente', $agendamento->cd_paciente)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteAntecedente(Request $request, Agendamento $agendamento, $ID){

            ProntuarioAntecedentes::where('cd_antec_oft', $ID)
                ->where('cd_paciente', $agendamento->cd_paciente)
                ->delete();

            $retorno = ProntuarioAntecedentes::where('cd_paciente', $agendamento->cd_paciente)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveCirurgiaAnterior(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_cirurgia' => 'required',
                'cirurgia' => 'required',
                'lateralidade' => "nullable|string",
                'data' => "nullable|date"
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioCirurgiasAnteriores::create([
                'id_cirurgia' => $request->input('id_cirurgia'),
                'cirurgia' => $request->input('cirurgia'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'lateralidade' => $request->input('lateralidade') ?? null,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
                'data' => $request->input('data') ?? null
            ]);

            $retorno = ProntuarioCirurgiasAnteriores::where('cd_paciente', $agendamento->cd_paciente)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteCirurgiaAnterior(Request $request, Agendamento $agendamento, $ID){

            ProntuarioCirurgiasAnteriores::where('cd_cirg_ant_oft', $ID)
                ->where('cd_paciente', $agendamento->cd_paciente)
                ->delete();

            $retorno = ProntuarioCirurgiasAnteriores::where('cd_paciente', $agendamento->cd_paciente)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveDadosCirurgia(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_cirurgia' => 'required',
                'cirurgia' => 'required',
                'lateralidade' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioDadosCirurgia::create([
                'id_cirurgia' => $request->input('id_cirurgia'),
                'cirurgia' => $request->input('cirurgia'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'lateralidade' => $request->input('lateralidade') ?? null,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioDadosCirurgia::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateDadosCirurgia(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'id_cirurgia' => 'required',
                'cirurgia' => 'required',
                'lateralidade' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioDadosCirurgia::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'id_cirurgia' => $request->input('id_cirurgia'),
                    'cirurgia' => $request->input('cirurgia'),
                    'lateralidade' => $request->input('lateralidade') ?? null,
                ]);

            $retorno = ProntuarioDadosCirurgia::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteDadosCirurgia(Request $request, Agendamento $agendamento, $ID){

            ProntuarioDadosCirurgia::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioDadosCirurgia::where('cd_agendamento', $agendamento->cd_agendamento)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveSolicitacaoCirurgia(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_cirurgia' => 'required',
                'cirurgia' => 'required',
                'lateralidade' => "nullable|string",
                'comentario' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioSolicitacaoCirurgias::create([
                'id_cirurgia' => $request->input('id_cirurgia'),
                'cirurgia' => $request->input('cirurgia'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'lateralidade' => $request->input('lateralidade') ?? null,
                'comentario' => $request->input('comentario') ?? null,
                'pagina' => $request->input('pagina') ?? 1,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioSolicitacaoCirurgias::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateSolicitacaoCirurgia(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'id_cirurgia' => 'required',
                'cirurgia' => 'required',
                'lateralidade' => "nullable|string",
                'comentario' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioSolicitacaoCirurgias::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'id_cirurgia' => $request->input('id_cirurgia'),
                    'cirurgia' => $request->input('cirurgia'),
                    'lateralidade' => $request->input('lateralidade') ?? null,
                    'comentario' => $request->input('comentario') ?? null,
                ]);

            $retorno = ProntuarioSolicitacaoCirurgias::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updatePaginaSolicitacaoCirurgia(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'pagina' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioSolicitacaoCirurgias::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'pagina' => $request->input('pagina'),
                ]);

            $retorno = ProntuarioSolicitacaoCirurgias::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteSolicitacaoCirurgia(Request $request, Agendamento $agendamento, $ID){

            ProntuarioSolicitacaoCirurgias::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioSolicitacaoCirurgias::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveEncaminhamento(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_especialista' => 'required',
                'especialista' => 'required',
                'data' => "nullable|date",
                'comentario' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioEncaminhamento::create([
                'id_especialista' => $request->input('id_especialista'),
                'especialista' => $request->input('especialista'),
                'data' => $request->input('data') ?? null,
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'comentario' => $request->input('comentario') ?? null,
                'pagina' => $request->input('pagina') ?? 1,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioEncaminhamento::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateEncaminhamento(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'id_especialista' => 'required',
                'especialista' => 'required',
                'data' => "nullable|date",
                'comentario' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioEncaminhamento::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'id_especialista' => $request->input('id_especialista'),
                    'especialista' => $request->input('especialista'),
                    'data' => $request->input('data') ?? null,
                    'comentario' => $request->input('comentario') ?? null,
                ]);

            $retorno = ProntuarioEncaminhamento::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updatePaginaEncaminhamento(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'pagina' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioEncaminhamento::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'pagina' => $request->input('pagina'),
                ]);

            $retorno = ProntuarioEncaminhamento::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteEncaminhamento(Request $request, Agendamento $agendamento, $ID){

            ProntuarioEncaminhamento::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioEncaminhamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function buscarMedicamento(Request $request){

            $termo = trim($request->input('termo', ''));
            if (mb_strlen($termo) < 3) {
                return response()->json(['grupos' => []]);
            }

            $like = '%' . $termo . '%';
            $rows = MedicamentoBase::where('ativo', 1)
                ->where(function($q) use ($like) {
                    $q->where('substancia', 'like', $like)
                        ->orWhere('titulo', 'like', $like)
                        ->orWhere('produto', 'like', $like)
                        ->orWhere('apresentacao', 'like', $like);
                })
                ->orderBy('substancia')
                ->limit(300)
                ->get();

            $grupos = [];
            foreach ($rows as $row) {
                $chave = $row->substancia ?: $row->titulo;
                if (!isset($grupos[$chave])) {
                    $grupos[$chave] = [
                        'substancia' => $row->substancia,
                        'classe_terapeutica' => $row->classe_terapeutica,
                        'itens' => [],
                    ];
                }
                if (count($grupos[$chave]['itens']) < 10) {
                    $grupos[$chave]['itens'][] = [
                        'id' => $row->id,
                        'produto' => $row->produto,
                        'laboratorio' => $row->laboratorio,
                        'tipo_produto' => $row->tipo_produto,
                        'apresentacao' => $row->apresentacao,
                        'embalagem' => $row->embalagem,
                        'forma' => $row->forma,
                        'titulo' => $row->titulo,
                        'oftalmologico' => $row->oftalmologico,
                        'via_ocular' => $row->via_ocular,
                    ];
                }
            }

            $grupos = array_slice(array_values($grupos), 0, 12);
            foreach ($grupos as &$grupo) {
                $grupo['total_apresentacoes'] = count($grupo['itens']);
            }
            unset($grupo);

            return response()->json(['grupos' => $grupos]);
    }

    public function savePrescricao(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'titulo' => 'required|string',
                'id_medicamento' => 'nullable|integer',
                'olho' => 'nullable|string',
                'via' => 'nullable|string',
                'dose' => 'nullable|string',
                'frequencia' => 'nullable|string',
                'duracao' => 'nullable|string',
                'quantidade' => 'nullable|string',
                'orientacao_paciente' => 'nullable|string',
                'antimicrobiano' => 'nullable|boolean',
                'controle_especial' => 'nullable|boolean',
                'informar_olho' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioPrescricao::create([
                'id_medicamento' => $request->input('id_medicamento') ?? null,
                'titulo' => $request->input('titulo'),
                'produto' => $request->input('produto') ?? null,
                'laboratorio' => $request->input('laboratorio') ?? null,
                'apresentacao' => $request->input('apresentacao') ?? null,
                'forma' => $request->input('forma') ?? null,
                'oftalmologico' => $request->input('oftalmologico') ?? 0,
                'antimicrobiano' => $request->boolean('antimicrobiano'),
                'controle_especial' => $request->boolean('controle_especial'),
                'olho' => $request->input('olho') ?? null,
                'informar_olho' => $request->boolean('informar_olho'),
                'via' => $request->input('via') ?? null,
                'dose' => $request->input('dose') ?? null,
                'frequencia' => $request->input('frequencia') ?? null,
                'duracao' => $request->input('duracao') ?? null,
                'quantidade' => $request->input('quantidade') ?? null,
                'orientacao_paciente' => $request->input('orientacao_paciente') ?? null,
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updatePrescricao(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'titulo' => 'nullable|string',
                'olho' => 'nullable|string',
                'via' => 'nullable|string',
                'dose' => 'nullable|string',
                'frequencia' => 'nullable|string',
                'duracao' => 'nullable|string',
                'quantidade' => 'nullable|string',
                'orientacao_paciente' => 'nullable|string',
                'antimicrobiano' => 'nullable|boolean',
                'controle_especial' => 'nullable|boolean',
                'informar_olho' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $dados = [
                'olho' => $request->input('olho') ?? null,
                'informar_olho' => $request->boolean('informar_olho'),
                'via' => $request->input('via') ?? null,
                'dose' => $request->input('dose') ?? null,
                'frequencia' => $request->input('frequencia') ?? null,
                'duracao' => $request->input('duracao') ?? null,
                'quantidade' => $request->input('quantidade') ?? null,
                'orientacao_paciente' => $request->input('orientacao_paciente') ?? null,
                'antimicrobiano' => $request->boolean('antimicrobiano'),
                'controle_especial' => $request->boolean('controle_especial'),
            ];

            if ($request->filled('titulo')) {
                $dados['titulo'] = $request->input('titulo');
            }

            ProntuarioPrescricao::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update($dados);

            $retorno = ProntuarioPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveProtocoloPrescricao(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:255',
                'privacidade' => 'required|in:privado,clinica',
            ], [
                'nome.required' => 'Informe o nome do protocolo.',
                'privacidade.required' => 'Selecione a privacidade do protocolo.',
                'privacidade.in' => 'Privacidade inválida.',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $prescricoes = ProntuarioPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            if ($prescricoes->isEmpty()) {
                return response()->json(['message' => 'Nenhum medicamento prescrito para salvar no protocolo.','notice' =>true], 400);
            }

            $protocolo = DB::transaction(function () use ($request, $prescricoes) {
                $protocolo = ProntuarioProtocoloPrescricao::create([
                    'nome' => trim($request->input('nome')),
                    'privacidade' => $request->input('privacidade'),
                    'cd_usuario' => auth()->user()->cd_usuario ?? null,
                ]);

                foreach ($prescricoes as $ordem => $item) {
                    $protocolo->itens()->create([
                        'id_medicamento' => $item->id_medicamento,
                        'titulo' => $item->titulo,
                        'produto' => $item->produto,
                        'laboratorio' => $item->laboratorio,
                        'apresentacao' => $item->apresentacao,
                        'forma' => $item->forma,
                        'oftalmologico' => $item->oftalmologico,
                        'antimicrobiano' => $item->antimicrobiano,
                        'controle_especial' => $item->controle_especial,
                        'olho' => $item->olho,
                        'informar_olho' => $item->informar_olho,
                        'via' => $item->via,
                        'dose' => $item->dose,
                        'frequencia' => $item->frequencia,
                        'duracao' => $item->duracao,
                        'quantidade' => $item->quantidade,
                        'orientacao_paciente' => $item->orientacao_paciente,
                        'ordem' => $ordem,
                    ]);
                }

                return $protocolo;
            });

            return response()->json(['retorno' => $protocolo->load('itens')]);
    }

    /**
     * Protocolos visíveis ao usuário logado: os privados dele + os compartilhados com a clínica.
     */
    private function queryProtocolosPrescricaoVisiveis()
    {
        $cdUsuario = auth()->user()->cd_usuario ?? null;

        return ProntuarioProtocoloPrescricao::query()
            ->where(function ($q) use ($cdUsuario) {
                $q->where('privacidade', 'clinica')
                  ->orWhere(function ($q2) use ($cdUsuario) {
                      $q2->where('privacidade', 'privado')->where('cd_usuario', $cdUsuario);
                  });
            });
    }

    public function listProtocolosPrescricao(Request $request){

            $busca = trim((string) $request->input('busca', ''));
            $offset = max(0, (int) $request->input('offset', 0));
            $limite = 20;

            $query = $this->queryProtocolosPrescricaoVisiveis();

            if ($busca !== '') {
                $query->where(function ($q) use ($busca) {
                    $q->where('nome', 'like', '%' . $busca . '%')
                      ->orWhereHas('itens', function ($qi) use ($busca) {
                          $qi->where('titulo', 'like', '%' . $busca . '%');
                      });
                });
            }

            $total = (clone $query)->count();

            $protocolos = $query
                ->with(['itens', 'usuario:cd_usuario,nm_usuario'])
                ->orderBy('nome')
                ->skip($offset)
                ->take($limite)
                ->get();

            return response()->json([
                'retorno' => $protocolos,
                'total' => $total,
                'restantes' => max(0, $total - $offset - $protocolos->count()),
            ]);
    }

    public function aplicarProtocolosPrescricao(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'protocolos' => 'required|array|min:1',
                'protocolos.*' => 'integer',
            ], [
                'protocolos.required' => 'Selecione ao menos um protocolo.',
                'protocolos.min' => 'Selecione ao menos um protocolo.',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $ids = $request->input('protocolos');

            $protocolos = $this->queryProtocolosPrescricaoVisiveis()
                ->whereIn('id', $ids)
                ->with('itens')
                ->get()
                ->sortBy(function ($p) use ($ids) { return array_search($p->id, $ids); });

            if ($protocolos->isEmpty()) {
                return response()->json(['message' => 'Protocolo não encontrado.','notice' =>true], 400);
            }

            DB::transaction(function () use ($protocolos, $agendamento) {
                foreach ($protocolos as $protocolo) {
                    foreach ($protocolo->itens as $item) {
                        ProntuarioPrescricao::create([
                            'id_medicamento' => $item->id_medicamento,
                            'titulo' => $item->titulo,
                            'produto' => $item->produto,
                            'laboratorio' => $item->laboratorio,
                            'apresentacao' => $item->apresentacao,
                            'forma' => $item->forma,
                            'oftalmologico' => $item->oftalmologico,
                            'antimicrobiano' => $item->antimicrobiano,
                            'controle_especial' => $item->controle_especial,
                            'olho' => $item->olho,
                            'informar_olho' => $item->informar_olho,
                            'via' => $item->via,
                            'dose' => $item->dose,
                            'frequencia' => $item->frequencia,
                            'duracao' => $item->duracao,
                            'quantidade' => $item->quantidade,
                            'orientacao_paciente' => $item->orientacao_paciente,
                            'cd_agendamento' => $agendamento->cd_agendamento,
                            'cd_paciente' => $agendamento->cd_paciente,
                            'cd_usuario' => auth()->user()->cd_usuario ?? null,
                        ]);
                    }
                }
            });

            $retorno = ProntuarioPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    // ---------- Orientação ao paciente: modelos (biblioteca) ----------

    public function saveModeloOrientacaoPaciente(Request $request){

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'template' => 'required|string',
            ], [
                'name.required' => 'Informe o nome do modelo.',
                'template.required' => 'Informe o texto da orientação.',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $retorno = OrientacaoPaciente::create([
                'id' => (string) Str::uuid(),
                'name' => trim($request->input('name')),
                'template' => $request->input('template'),
                // professional_id preenchido => modelo do usuário (editável); nulo = padrão do sistema
                'professional_id' => auth()->user()->cd_usuario ?? 'usuario',
            ]);

            return response()->json(['retorno' => $retorno->fresh()]);
    }

    public function updateModeloOrientacaoPaciente(Request $request, $ID){

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'template' => 'required|string',
            ], [
                'name.required' => 'Informe o nome do modelo.',
                'template.required' => 'Informe o texto da orientação.',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $modelo = OrientacaoPaciente::find($ID);
            if (!$modelo) {
                return response()->json(['message' => 'Modelo não encontrado.','notice' =>true], 404);
            }
            if ($modelo->sistema) {
                return response()->json(['message' => 'Modelo padrão do sistema não pode ser alterado.','notice' =>true], 403);
            }

            $modelo->update([
                'name' => trim($request->input('name')),
                'template' => $request->input('template'),
            ]);

            return response()->json(['retorno' => $modelo->fresh()]);
    }

    public function deleteModeloOrientacaoPaciente(Request $request, $ID){

            $modelo = OrientacaoPaciente::find($ID);
            if (!$modelo) {
                return response()->json(['message' => 'Modelo não encontrado.','notice' =>true], 404);
            }
            if ($modelo->sistema) {
                return response()->json(['message' => 'Modelo padrão do sistema não pode ser excluído.','notice' =>true], 403);
            }

            $modelo->delete();

            return response()->json(['retorno' => true]);
    }

    // ---------- Orientação ao paciente: itens do atendimento ----------

    private function listaOrientacoesPaciente(Agendamento $agendamento)
    {
        return ProntuarioOrientacaoPaciente::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
    }

    public function saveOrientacaoPaciente(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'titulo' => 'nullable|string|max:255',
                'conteudo' => 'required|string',
                'id_modelo' => 'nullable|string|max:36',
            ], [
                'conteudo.required' => 'Preencha o comentário da orientação.',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $proximaPagina = $this->listaOrientacoesPaciente($agendamento)->count() + 1;

            ProntuarioOrientacaoPaciente::create([
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'id_modelo' => $request->input('id_modelo') ?: null,
                'titulo' => trim((string) $request->input('titulo')) ?: 'Orientação',
                'conteudo' => $request->input('conteudo'),
                'pagina' => $proximaPagina,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            return response()->json(['retorno' => $this->listaOrientacoesPaciente($agendamento)]);
    }

    public function updateOrientacaoPaciente(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'titulo' => 'nullable|string|max:255',
                'conteudo' => 'nullable|string',
                'pagina' => 'nullable|integer|min:1|max:99',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $dados = [];
            if ($request->filled('titulo')) $dados['titulo'] = trim($request->input('titulo'));
            if ($request->filled('conteudo')) $dados['conteudo'] = $request->input('conteudo');
            if ($request->filled('pagina')) $dados['pagina'] = (int) $request->input('pagina');

            if ($dados) {
                ProntuarioOrientacaoPaciente::where('id', $ID)
                    ->where('cd_agendamento', $agendamento->cd_agendamento)
                    ->update($dados);
            }

            return response()->json(['retorno' => $this->listaOrientacoesPaciente($agendamento)]);
    }

    public function deleteOrientacaoPaciente(Request $request, Agendamento $agendamento, $ID){

            ProntuarioOrientacaoPaciente::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            return response()->json(['retorno' => $this->listaOrientacoesPaciente($agendamento)]);
    }

    // ---------- Laudos: modelos (biblioteca laudos_medico) ----------

    private function validarModeloLaudo(Request $request)
    {
        return Validator::make($request->all(), [
            'nm_laudo' => 'required|string|max:255',
            'template' => 'required|string',
        ], [
            'nm_laudo.required' => 'Informe o nome do modelo.',
            'template.required' => 'Informe o texto do laudo.',
        ]);
    }

    public function saveModeloLaudo(Request $request){

            $validator = $this->validarModeloLaudo($request);
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $retorno = LaudoMedico::create([
                'id' => (string) Str::uuid(),
                'nm_laudo' => trim($request->input('nm_laudo')),
                'template' => $request->input('template'),
            ]);

            return response()->json(['retorno' => $retorno->fresh()]);
    }

    public function updateModeloLaudo(Request $request, $ID){

            $validator = $this->validarModeloLaudo($request);
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $modelo = LaudoMedico::find($ID);
            if (!$modelo) {
                return response()->json(['message' => 'Modelo não encontrado.','notice' =>true], 404);
            }

            $modelo->update([
                'nm_laudo' => trim($request->input('nm_laudo')),
                'template' => $request->input('template'),
            ]);

            return response()->json(['retorno' => $modelo->fresh()]);
    }

    public function deleteModeloLaudo(Request $request, $ID){

            $modelo = LaudoMedico::find($ID);
            if (!$modelo) {
                return response()->json(['message' => 'Modelo não encontrado.','notice' =>true], 404);
            }

            $modelo->delete();

            return response()->json(['retorno' => true]);
    }

    // ---------- Laudos: itens do atendimento ----------

    private function listaLaudos(Agendamento $agendamento)
    {
        return ProntuarioLaudo::where('cd_agendamento', $agendamento->cd_agendamento)->orderBy('id')->get();
    }

    private function validarLaudo(Request $request)
    {
        return Validator::make($request->all(), [
            'titulo' => 'nullable|string|max:255',
            'conteudo' => 'required|string',
            'observacao' => 'nullable|string|max:500',
            'sn_exibir_nome' => 'nullable|boolean',
            'id_modelo' => 'nullable|string|max:36',
        ], [
            'conteudo.required' => 'Preencha a descrição do laudo.',
            'observacao.max' => 'A observação deve ter no máximo 500 caracteres.',
        ]);
    }

    private function dadosLaudo(Request $request)
    {
        return [
            'id_modelo' => $request->input('id_modelo') ?: null,
            'titulo' => trim((string) $request->input('titulo')) ?: 'Laudo',
            'conteudo' => $request->input('conteudo'),
            'observacao' => trim((string) $request->input('observacao')) ?: null,
            'sn_exibir_nome' => $request->boolean('sn_exibir_nome'),
        ];
    }

    public function saveLaudo(Request $request, Agendamento $agendamento){

            $validator = $this->validarLaudo($request);
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioLaudo::create(array_merge($this->dadosLaudo($request), [
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]));

            return response()->json(['retorno' => $this->listaLaudos($agendamento)]);
    }

    public function updateLaudo(Request $request, Agendamento $agendamento, $ID){

            $validator = $this->validarLaudo($request);
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioLaudo::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update($this->dadosLaudo($request));

            return response()->json(['retorno' => $this->listaLaudos($agendamento)]);
    }

    public function deleteLaudo(Request $request, Agendamento $agendamento, $ID){

            ProntuarioLaudo::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            return response()->json(['retorno' => $this->listaLaudos($agendamento)]);
    }

    public function deletePrescricao(Request $request, Agendamento $agendamento, $ID){

            ProntuarioPrescricao::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioPrescricao::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveSolicitacaoExame(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_exame' => 'required',
                'exame' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioSolicitacaoExames::create([
                'id_exame' => $request->input('id_exame'),
                'exame' => $request->input('exame'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'lateralidade' => $request->input('lateralidade') ?? null,
                'comentario' => $request->input('comentario') ?? null,
                'pagina' => $request->input('pagina') ?? 1,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateSolicitacaoExame(Request $request, Agendamento $agendamento, $ID){

            ProntuarioSolicitacaoExames::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'lateralidade' => $request->input('lateralidade') ?? null,
                    'comentario' => $request->input('comentario') ?? null,
                    'pagina' => $request->input('pagina') ?? 1,
                ]);

            $retorno = ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)
            ->orderBy('id')
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteSolicitacaoExame(Request $request, Agendamento $agendamento, $ID){

            ProntuarioSolicitacaoExames::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function clearSolicitacaoExames(Request $request, Agendamento $agendamento){

            ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)->delete();

            return response()->json(['retorno' => []]);
    }

    public function bulkPaginaSolicitacaoExames(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'pagina' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)
                ->update(['pagina' => $request->input('pagina')]);

            $retorno = ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function aplicarPacotesSolicitacaoExames(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'pacote_ids' => 'required|array|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $itens = ProntuarioPacoteExamesItem::whereIn('id_pacote', $request->input('pacote_ids'))->get();

            foreach ($itens as $item) {
                ProntuarioSolicitacaoExames::create([
                    'id_exame' => $item->id_exame,
                    'exame' => $item->exame,
                    'lateralidade' => $item->lateralidade,
                    'comentario' => $item->comentario,
                    'pagina' => 1,
                    'cd_agendamento' => $agendamento->cd_agendamento,
                    'cd_paciente' => $agendamento->cd_paciente,
                    'cd_usuario' => auth()->user()->cd_usuario ?? null,
                ]);
            }

            $retorno = ProntuarioSolicitacaoExames::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function storePacoteExames(Request $request){

            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:70',
                'itens' => 'required|array|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $pacote = ProntuarioPacoteExames::create([
                'nome' => $request->input('nome'),
                'observacao' => $request->input('observacao') ?? null,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            foreach ($request->input('itens') as $item) {
                ProntuarioPacoteExamesItem::create([
                    'id_pacote' => $pacote->id,
                    'id_exame' => $item['id_exame'] ?? null,
                    'exame' => $item['exame'] ?? null,
                    'lateralidade' => $item['lateralidade'] ?? null,
                    'comentario' => $item['comentario'] ?? null,
                ]);
            }

            $retorno = ProntuarioPacoteExames::with('itens')->orderBy('nome')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updatePacoteExames(Request $request, $ID){

            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:70',
                'itens' => 'required|array|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $pacote = ProntuarioPacoteExames::findOrFail($ID);
            $pacote->update([
                'nome' => $request->input('nome'),
                'observacao' => $request->input('observacao') ?? null,
            ]);

            ProntuarioPacoteExamesItem::where('id_pacote', $pacote->id)->delete();

            foreach ($request->input('itens') as $item) {
                ProntuarioPacoteExamesItem::create([
                    'id_pacote' => $pacote->id,
                    'id_exame' => $item['id_exame'] ?? null,
                    'exame' => $item['exame'] ?? null,
                    'lateralidade' => $item['lateralidade'] ?? null,
                    'comentario' => $item['comentario'] ?? null,
                ]);
            }

            $retorno = ProntuarioPacoteExames::with('itens')->orderBy('nome')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deletePacoteExames(Request $request, $ID){

            ProntuarioPacoteExames::where('id', $ID)->delete();

            $retorno = ProntuarioPacoteExames::with('itens')->orderBy('nome')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function storeTratamento(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'tipo_tratamento' => 'required|in:injecao,laserterapia',
                'tratamento_para' => 'nullable|string',
                'intervalo_tipo' => 'nullable|string',
                'quantidade_sessoes' => 'required|integer|min:1|max:10',
                'lateralidade' => 'nullable|string',
                'via' => 'nullable|string',
                'tipo_laser' => 'nullable|string',
                'id_farmaco' => 'nullable|string',
                'farmaco' => 'nullable|string',
                'id_procedimento' => 'nullable|string',
                'procedimento' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $tratamento = ProntuarioTratamento::create([
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'tipo_tratamento' => $request->input('tipo_tratamento'),
                'tratamento_para' => $request->input('tratamento_para') ?? null,
                'intervalo_tipo' => $request->input('intervalo_tipo') ?? null,
                'em_andamento' => 1,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            for ($i = 1; $i <= (int) $request->input('quantidade_sessoes'); $i++) {
                ProntuarioTratamentoDose::create([
                    'id_tratamento' => $tratamento->id,
                    'ordem' => $i,
                    'via' => $request->input('via') ?? null,
                    'tipo_laser' => $request->input('tipo_laser') ?? null,
                    'id_farmaco' => $request->input('id_farmaco') ?? null,
                    'farmaco' => $request->input('farmaco') ?? null,
                    'id_procedimento' => $request->input('id_procedimento') ?? null,
                    'procedimento' => $request->input('procedimento') ?? null,
                    'lateralidade' => $request->input('lateralidade') ?? null,
                    'situacao' => 'pendente',
                ]);
            }

            $retorno = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->with('doses')->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function toggleEmAndamentoTratamento(Request $request, Agendamento $agendamento, $ID){

            $tratamento = ProntuarioTratamento::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->first();

            if ($tratamento) {
                $tratamento->update(['em_andamento' => $tratamento->em_andamento ? 0 : 1]);
            }

            $retorno = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->with('doses')->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteTratamento(Request $request, Agendamento $agendamento, $ID){

            ProntuarioTratamento::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->with('doses')->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateOutrasInformacoesTratamento(Request $request, Agendamento $agendamento, $ID){

            ProntuarioTratamento::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'outras_informacoes' => $request->input('outras_informacoes') ?? null,
                    'id_template_tratamento' => $request->input('id_template_tratamento') ?? null,
                ]);

            $retorno = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->with('doses')->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function addDoseTratamento(Request $request, Agendamento $agendamento, $idTratamento){

            $tratamento = ProntuarioTratamento::where('id', $idTratamento)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->first();

            if (!$tratamento) {
                return response()->json(['message' => 'Tratamento não encontrado','notice' =>true], 404);
            }

            $ordem = (ProntuarioTratamentoDose::where('id_tratamento', $tratamento->id)->max('ordem') ?? 0) + 1;

            ProntuarioTratamentoDose::create([
                'id_tratamento' => $tratamento->id,
                'ordem' => $ordem,
                'via' => $request->input('via') ?? null,
                'tipo_laser' => $request->input('tipo_laser') ?? null,
                'id_farmaco' => $request->input('id_farmaco') ?? null,
                'farmaco' => $request->input('farmaco') ?? null,
                'id_procedimento' => $request->input('id_procedimento') ?? null,
                'procedimento' => $request->input('procedimento') ?? null,
                'lateralidade' => $request->input('lateralidade') ?? null,
                'situacao' => $request->input('situacao') ?? 'pendente',
            ]);

            $retorno = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->with('doses')->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateDoseTratamento(Request $request, Agendamento $agendamento, $ID){

            ProntuarioTratamentoDose::where('id', $ID)
                ->update([
                    'via' => $request->input('via') ?? null,
                    'tipo_laser' => $request->input('tipo_laser') ?? null,
                    'id_farmaco' => $request->input('id_farmaco') ?? null,
                    'farmaco' => $request->input('farmaco') ?? null,
                    'id_procedimento' => $request->input('id_procedimento') ?? null,
                    'procedimento' => $request->input('procedimento') ?? null,
                    'lateralidade' => $request->input('lateralidade') ?? null,
                    'situacao' => $request->input('situacao') ?? 'pendente',
                ]);

            $retorno = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->with('doses')->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteDoseTratamento(Request $request, Agendamento $agendamento, $ID){

            ProntuarioTratamentoDose::where('id', $ID)->delete();

            $retorno = ProntuarioTratamento::where('cd_agendamento', $agendamento->cd_agendamento)
                ->with('doses')->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function storeTemplateTratamento(Request $request){

            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:150',
                'conteudo' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $retorno = ProntuarioTemplateTratamento::create([
                'nome' => $request->input('nome'),
                'conteudo' => $request->input('conteudo') ?? null,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            return response()->json(['retorno' => $retorno]);
    }

    public function updateTemplateTratamento(Request $request, $ID){

            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:150',
                'conteudo' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $registro = ProntuarioTemplateTratamento::findOrFail($ID);
            $registro->update([
                'nome' => $request->input('nome'),
                'conteudo' => $request->input('conteudo') ?? null,
            ]);

            return response()->json(['retorno' => $registro]);
    }

    public function deleteTemplateTratamento(Request $request, $ID){

            ProntuarioTemplateTratamento::where('id', $ID)->delete();

            return response()->json(['retorno' => true]);
    }

    public function saveApa(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'exame' => 'required|string',
                'id_exame' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioApa::create([
                'id_exame' => $request->input('id_exame') ?? null,
                'exame' => $request->input('exame'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioApa::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteApa(Request $request, Agendamento $agendamento, $ID){

            ProntuarioApa::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioApa::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveDadosAnestesia(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_anestesia' => 'required',
                'anestesia' => 'required',
                'anestesista' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioDadosAnestesia::create([
                'id_anestesia' => $request->input('id_anestesia'),
                'anestesia' => $request->input('anestesia'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'anestesista' => $request->input('anestesista') ?? null,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioDadosAnestesia::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateDadosAnestesia(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'id_anestesia' => 'required',
                'anestesia' => 'required',
                'anestesista' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioDadosAnestesia::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'id_anestesia' => $request->input('id_anestesia'),
                    'anestesia' => $request->input('anestesia'),
                    'anestesista' => $request->input('anestesista') ?? null,
                ]);

            $retorno = ProntuarioDadosAnestesia::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteDadosAnestesia(Request $request, Agendamento $agendamento, $ID){

            ProntuarioDadosAnestesia::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioDadosAnestesia::where('cd_agendamento', $agendamento->cd_agendamento)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveProdutoUtilizado(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_produto' => 'required',
                'produto' => 'required',
                'quantidade' => "nullable|numeric",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioProdutosUtilizados::create([
                'id_produto' => $request->input('id_produto'),
                'produto' => $request->input('produto'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'quantidade' => $request->input('quantidade') ?? null,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioProdutosUtilizados::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updateProdutoUtilizado(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'id_produto' => 'required',
                'produto' => 'required',
                'quantidade' => "nullable|numeric",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioProdutosUtilizados::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'id_produto' => $request->input('id_produto'),
                    'produto' => $request->input('produto'),
                    'quantidade' => $request->input('quantidade') ?? null,
                ]);

            $retorno = ProntuarioProdutosUtilizados::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteProdutoUtilizado(Request $request, Agendamento $agendamento, $ID){

            ProntuarioProdutosUtilizados::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioProdutosUtilizados::where('cd_agendamento', $agendamento->cd_agendamento)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function savePatologiaTratada(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'id_antecedente' => 'required',
                'patologia' => 'required',
                'lateralidade' => "nullable|string",
                'comentario' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioPatologiaTratada::create([
                'id_antecedente' => $request->input('id_antecedente'),
                'patologia' => $request->input('patologia'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'lateralidade' => $request->input('lateralidade') ?? null,
                'comentario' => $request->input('comentario') ?? null,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioPatologiaTratada::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updatePatologiaTratada(Request $request, Agendamento $agendamento, $ID){

            $validator = Validator::make($request->all(), [
                'id_antecedente' => 'required',
                'patologia' => 'required',
                'lateralidade' => "nullable|string",
                'comentario' => "nullable|string",
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioPatologiaTratada::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update([
                    'id_antecedente' => $request->input('id_antecedente'),
                    'patologia' => $request->input('patologia'),
                    'lateralidade' => $request->input('lateralidade') ?? null,
                    'comentario' => $request->input('comentario') ?? null,
                ]);

            $retorno = ProntuarioPatologiaTratada::where('cd_agendamento', $agendamento->cd_agendamento)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deletePatologiaTratada(Request $request, Agendamento $agendamento, $ID){

            ProntuarioPatologiaTratada::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioPatologiaTratada::where('cd_agendamento', $agendamento->cd_agendamento)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveAnotacaoCirurgica(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'conteudo' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioAnotacaoCirurgica::create([
                'conteudo' => $request->input('conteudo'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioAnotacaoCirurgica::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteAnotacaoCirurgica(Request $request, Agendamento $agendamento, $ID){

            ProntuarioAnotacaoCirurgica::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioAnotacaoCirurgica::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveIntercorrencia(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'conteudo' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioIntercorrencia::create([
                'conteudo' => $request->input('conteudo'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioIntercorrencia::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteIntercorrencia(Request $request, Agendamento $agendamento, $ID){

            ProntuarioIntercorrencia::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioIntercorrencia::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveDiagnostico(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'conteudo' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioDiagnostico::create([
                'conteudo' => $request->input('conteudo'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioDiagnostico::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteDiagnostico(Request $request, Agendamento $agendamento, $ID){

            ProntuarioDiagnostico::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioDiagnostico::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function buscarCid(Request $request){

            $termo = $request->input('termo');

            $cids = CID::query();

            if ($termo) {
                $cids->where(function($query) use ($termo) {
                    $query->where('cd_grupo', 'like', "%{$termo}%")
                        ->orWhere('cd_cid', 'like', "%{$termo}%")
                        ->orWhere('ds_cid', 'like', "%{$termo}%");
                });
            }

            $retorno = $cids->orderBy('ds_cid')->limit(20)->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveCid(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'cd_cid' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $existeAlgumCid = ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)->exists();

            ProntuarioCid::create([
                'cd_cid' => $request->input('cd_cid'),
                'ds_cid' => $request->input('ds_cid'),
                'predominante' => $existeAlgumCid ? 0 : 1,
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario ?? null,
            ]);

            $retorno = ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function updatePredominanteCid(Request $request, Agendamento $agendamento, $ID){

            ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)
                ->update(['predominante' => 0]);

            ProntuarioCid::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->update(['predominante' => 1]);

            $retorno = ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteCid(Request $request, Agendamento $agendamento, $ID){

            ProntuarioCid::where('id', $ID)
                ->where('cd_agendamento', $agendamento->cd_agendamento)
                ->delete();

            $retorno = ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)
                ->orderBy('id')
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveTemplateAnotacaoCirurgica(Request $request){

            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'template' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $retorno = ProntuarioTemplatesCirur::create([
                'id' => (string) Str::uuid(),
                'name' => $request->input('name'),
                'template' => $request->input('template'),
                'active' => 1,
            ]);

            return response()->json(['retorno' => $retorno]);
    }

    public function updateTemplateAnotacaoCirurgica(Request $request, $ID){

            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'template' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $registro = ProntuarioTemplatesCirur::where('id', $ID)->first();

            if (!$registro) {
                return response()->json(['message' => 'Modelo não encontrado','notice' =>true], 404);
            }

            $registro->update([
                'name' => $request->input('name'),
                'template' => $request->input('template'),
            ]);

            return response()->json(['retorno' => $registro]);
    }

    public function deleteTemplateAnotacaoCirurgica(Request $request, $ID){

            ProntuarioTemplatesCirur::where('id', $ID)->delete();

            return response()->json(['retorno' => true]);
    }

    public function saveHabito(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'habito' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioHabitos::create([
                'habito' => $request->input('habito'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario,
            ]);

            $retorno = ProntuarioHabitos::where('cd_paciente', $agendamento->cd_paciente)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function storeAparelhoCeratometria(Request $request){

            $validator = Validator::make($request->all(), [
                'nm_aparelho' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            $retorno = AparelhoCeratometria::create([
                'id' => Str::uuid(),
                'nm_aparelho' => $request->input('nm_aparelho'),
                'sn_ativo' => 'S',
            ]);

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteHabito(Request $request, Agendamento $agendamento, $ID){

            ProntuarioHabitos::where('cd_habito', $ID)
                ->where('cd_paciente', $agendamento->cd_paciente)
                ->delete();

            $retorno = ProntuarioHabitos::where('cd_paciente', $agendamento->cd_paciente)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveOutroMedicamento(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'descricao' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioOutroMedic::create([
                'descricao' => $request->input('descricao'),
                'cd_agendamento' => $agendamento->cd_agendamento,
                'tipo' => 'U',
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario,
            ]);

            $retorno = ProntuarioOutroMedic::where('cd_paciente', $agendamento->cd_paciente)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteOutroMedicamento(Request $request, Agendamento $agendamento, $ID){

            ProntuarioOutroMedic::where('id', $ID)
                ->where('cd_paciente', $agendamento->cd_paciente)
                ->delete();

            $retorno = ProntuarioOutroMedic::where('cd_paciente', $agendamento->cd_paciente)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function saveAlergia(Request $request, Agendamento $agendamento){

            $validator = Validator::make($request->all(), [
                'alergia' => 'required',
                'comentario' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->first(),'notice' =>true], 400);
            }

            ProntuarioAlergias::create([
                'alergia' => $request->input('alergia'),
                'comentario' => $request->input('comentario') ?? null,
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_paciente' => $agendamento->cd_paciente,
                'cd_usuario' => auth()->user()->cd_usuario,
            ]);

            $retorno = ProntuarioAlergias::where('cd_paciente', $agendamento->cd_paciente)
            ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function deleteAlergia(Request $request, Agendamento $agendamento, $ID){

            ProntuarioAlergias::where('id', $ID)
                ->where('cd_paciente', $agendamento->cd_paciente)
                ->delete();

            $retorno = ProntuarioAlergias::where('cd_paciente', $agendamento->cd_paciente)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    public function toggleOutroMedicamento(Request $request, Agendamento $agendamento, $ID){

            $item = ProntuarioOutroMedic::where('id', $ID)
                ->where('cd_paciente', $agendamento->cd_paciente)
                ->first();

            if ($item) {
                $item->update([
                    'tipo' => $item->tipo == 'U' ? 'A' : 'U'
                ]);
            }

            $retorno = ProntuarioOutroMedic::where('cd_paciente', $agendamento->cd_paciente)
                ->get();

            return response()->json(['retorno' => $retorno]);
    }

    /**
     * Histórico (coluna da direita): todos os blocos preenchidos de um atendimento, na ordem do menu do prontuário.
     * Cada bloco usa o mesmo conteúdo do modal de histórico do bloco (historico()), filtrado por este atendimento.
     */
    public function historicoAtendimento(Request $request, Agendamento $agendamento)
    {
        $agendamento->load('paciente', 'profissional', 'situacao');
        $paciente = $agendamento->paciente;
        if (!$paciente) {
            return response()->json(['message' => 'Paciente do atendimento não encontrado.'], 404);
        }

        // id da tela (div_id do menu) => id usado pelo historico()
        $tipoHistorico = function ($bloco) {
            return $bloco === 'form-microscopia-especular-corneana' ? 'bloco-microscopia-especular-corneana' : $bloco;
        };

        // Ordem e títulos do menu: [bloco => [grupo, título]]
        $ordemMenu = [];
        $menu = ProntuarioMenu::orderBy('order_menu')->where('sn_ativo', 'S')->with('itens')->get();
        foreach ($menu as $grupo) {
            foreach ($grupo->itens as $item) {
                $bloco = ltrim((string) $item->div_id, '#');
                if ($bloco !== '' && !isset($ordemMenu[$bloco])) {
                    $ordemMenu[$bloco] = [$grupo->menu, $item->title];
                }
            }
        }

        $preenchidos = $this->blocosPreenchidos($agendamento);
        $posicoes = array_flip(array_keys($ordemMenu));
        usort($preenchidos, function ($a, $b) use ($posicoes) {
            return ($posicoes[$a] ?? PHP_INT_MAX) <=> ($posicoes[$b] ?? PHP_INT_MAX);
        });

        $secoes = [];
        $this->historicoSomenteAtendimento = $agendamento->cd_agendamento;
        try {
            foreach ($preenchidos as $bloco) {
                [$grupo, $titulo] = $ordemMenu[$bloco] ?? ['Outros', null];
                // Bloco com documento próprio: botão de imprimir no modal (mesmo tipo de impressaoDocumentos)
                $imprimir = in_array($tipoHistorico($bloco), self::TIPOS_IMPRESSAO_BLOCO, true) ? $tipoHistorico($bloco) : null;

                if ($bloco === 'bloco-triagem-enfermagem') {
                    $conteudo = view('rpclinica.prontuario_eletronico.historico_atendimento_triagem', [
                        'informacoes' => $agendamento->informacoes_adicionais,
                        'anexos' => $this->triagemAnexos($agendamento),
                    ])->render();
                    $secoes[] = ['grupo' => $grupo, 'titulo' => $titulo ?: 'Triagem de Enfermagem', 'conteudo' => $conteudo, 'imprimir' => $imprimir];
                    continue;
                }

                // Sem "atendimento atual": as views do histórico não destacam nem marcam "Atendimento atual"
                $resposta = $this->historico($request, $tipoHistorico($bloco), $paciente, '');
                if (!$resposta) {
                    continue;
                }
                $dados = $resposta->getData(true);
                // Blocos do paciente (antecedentes, alergias...) só aparecem se foram registrados neste atendimento
                if (empty($dados['retorno']) || trim((string) ($dados['conteudo'] ?? '')) === '') {
                    continue;
                }
                $secoes[] = ['grupo' => $grupo, 'titulo' => $titulo ?: ($dados['title'] ?? $bloco), 'conteudo' => $dados['conteudo'], 'imprimir' => $imprimir];
            }
        } finally {
            $this->historicoSomenteAtendimento = null;
        }

        $conteudo = view('rpclinica.prontuario_eletronico.historico_atendimento', [
            'agendamento' => $agendamento,
            'secoes' => $secoes,
        ])->render();

        return response()->json([
            'title' => 'Atendimento ' . $agendamento->cd_agendamento,
            'blocos' => count($secoes),
            'conteudo' => $conteudo,
        ]);
    }

    /**
     * Quando preenchido, o historico() traz só os registros deste atendimento
     * (usado pelo modal do Histórico da coluna da direita, em historicoAtendimento()).
     */
    private $historicoSomenteAtendimento = null;

    public function historico(Request $request, $tipo, Paciente $paciente, $agendamento){

        $somenteAtendimento = $this->historicoSomenteAtendimento;
        $filtroAtendimento = function ($query) use ($somenteAtendimento) {
            if ($somenteAtendimento) {
                $query->where('cd_agendamento', $somenteAtendimento);
            }
        };

        if(($tipo=='bloco-historia-doenca-atual') || ($tipo=='bloco-anamnese')){
            $nm_campo=''; $campo=''; $title= '';
            if($tipo=='bloco-historia-doenca-atual') {$campo = 'hist_oft'; $nm_campo = 'hist_oft campo'; $title='História da Doença Atual';}
            if($tipo=='bloco-anamnese') {$campo = 'anamnese'; $nm_campo = 'anamnese campo'; $title='Anamnese';}
            $retorno = Agendamento::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)->whereRaw("$campo is not null")
            ->when(!$somenteAtendimento, function ($query) use ($agendamento) {
                $query->where('cd_agendamento', '<>', $agendamento);
            })
            ->with('profissional','paciente')
            ->selectRaw("$nm_campo, data_horario, cd_profissional")
            ->orderBy("data_horario","desc")->get();
            $conteudo =  view('rpclinica.prontuario_eletronico.anamnese_oftalmologica.historico_anamnese', ['bloco' => $tipo, 'retorno' => $retorno])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => $title,
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-antecedentes-oftalmologicos'){
            $retorno = ProntuarioAntecedentes::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.anamnese_oftalmologica.historico_anamnese', ['bloco' => $tipo, 'retorno' => $retorno])->render();
            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Antecedentes Oftalmológicos',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-cirurgias-oftalmologicas-anteriores'){
            $retorno = ProntuarioCirurgiasAnteriores::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.anamnese_oftalmologica.historico_anamnese', ['bloco' => $tipo, 'retorno' => $retorno])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Cirurgias Oftalmológicas Anteriores',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-habitos-de-vida'){
            $retorno = ProntuarioHabitos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.anamnese_oftalmologica.historico_anamnese', ['bloco' => $tipo, 'retorno' => $retorno])->render();
            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Hábitos de vida',
                'conteudo' => $conteudo ?? ''
            ]);

        }
        if($tipo=='bloco-outros-medicamentos-em-uso'){
            $retorno = ProntuarioOutroMedic::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.anamnese_oftalmologica.historico_anamnese', ['bloco' => $tipo, 'retorno' => $retorno])->render();
            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Outros medicamentos em uso',
                'conteudo' => $conteudo ?? ''
            ]);
        }
        if($tipo=='bloco-alergias'){
            $retorno = ProntuarioAlergias::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.anamnese_oftalmologica.historico_anamnese', ['bloco' => $tipo, 'retorno' => $retorno])->render();
            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Alergias',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-avsc'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'avsc')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'AVSC',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-avcc'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'avcc')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'AVCC',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-tonometria'){
            $retorno = ProntuarioTonometria::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'bloco-tonometria', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Tonometria',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-refracao-dinamica'){
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame', 'autoref_dinamica')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'autorrefracao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Autorrefração Dinâmica',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-refracao-estatica'){
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame', 'autoref_estatica')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'autorrefracao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Autorrefração Estática',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-refracao-estatica'){
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame', 'autoref_estatica')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'autorrefracao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Autorrefração Estática',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-refracao-dinamica-sugestiva'){
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame', 'refracao_dinamica')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'refracao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Refração Dinâmica',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-refracao-estatica-sugestiva'){
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame', 'refracao_estatica')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'refracao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Refração Estática',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-biomicroscopia'){
            $retorno = ProntuarioBiomicroscopia::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Biomicroscopia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-pressao-intraocular'){
            $retorno = ProntuarioPressaoIntraocular::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','aparelho','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Pressão Intraocular',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-curva-tensional'){
            $retorno = ProntuarioCurvaTensional::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','aparelho','agendamento','horas')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Curva Tensional',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-gonioscopia'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'gonioscopia')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Gonioscopia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-esquiascopia'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'esquiascopia')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Esquiascopia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-mapeamento-retina'){
            $retorno = ProntuarioMapeamentoRetina::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'bloco-mapeamento-retina', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Mapeamento de Retina',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-cover-test'){
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'cover_test')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'descricao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Cover test',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-motilidade-ocular-extrinseca'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'motilidade-ocular')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Motilidade ocular extrínseca',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-reflexos'){
            $retorno = ProntuarioReflexos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'bloco-reflexos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Reflexos',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-informacoes-adicionais'){
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'inf_adicionais')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'descricao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Informações adicionais',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-teste-sensibilidade-mimica-facial'){
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'teste_sensibilidade')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'descricao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Teste de sensibilidade / mímica facial',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-campo-confrontacao'){
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'campo_confrontacao')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'descricao', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Campo de Confrontação',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-biometria'){
            $retorno = ProntuarioBiometria::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();

            $conteudo = view('rpclinica.prontuario_eletronico.exames_complementares.historico_exames_complementares', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Biometria',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-retinografia'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'retinografia')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Retinografia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-paquimetria'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'paquimetria')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Paquimetria',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-campo-visual'){
            $retorno = ProntuarioCampoVisual::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_complementares.historico_exames_complementares', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Campo Visual',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-oct-macula'){
            $retorno = ProntuarioOctMacula::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_complementares.historico_exames_complementares', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'OCT de Mácula',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-oct-nervo-optico'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'oct_nervo_optico')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'OCT de Nervo Óptico',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-oct-segmento-anterior'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'oct_seg_anterior')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'OCT de Segmento Anterior',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-oct-a'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'oct_a')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'OCT-A',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-tomografia-corneana_pentacam'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'tomog_corn_pent')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Tomografia de Córnea (Pentacam)',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-microscopia-especular-corneana'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'micro_esp_cornea')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Microscopia Especular Corneana',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-indocianinografia-icg'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'indocianinog_icg')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Indocianinografia (ICG)',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-angiofluoresceinografia-afg'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'angiofluoresc_afg')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Angiofluoresceinografia (AFG)',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-usg-ocular'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'usg_ocular')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'USG Ocular',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-eletrorretinograma-erg-campo-total'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'erg_campo_total')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Eletrorretinograma (ERG) Campo Total',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-eletrorretinograma-erg-multifocal'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'erg_multifocal')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Eletrorretinograma (ERG) Multifocal',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-potencial-visual-evocado-pve'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'pve')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Potencial Visual Evocado (PVE)',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-pve-de-varredura'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'pve_varredura')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'PVE de Varredura',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-potencial-acuidade-macular'){
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho', 'pot_acuid_macular')
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_oftalmologica.historico_exames', ['bloco' => 'olhos', 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Potencial de Acuidade Macular',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-topografia'){
            $retorno = ProntuarioTopografia::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento','aparelhoOlho')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_complementares.historico_exames_complementares', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Topografia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-tomografia-corneana_galilei'){
            $retorno = ProntuarioTomogCornGalilei::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_complementares.historico_exames_complementares', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Tomografia de Córnea (Galilei)',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-ceratometria'){
            $retorno = ProntuarioCeratometria::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento','aparelho_ceratometria')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.exames_complementares.historico_exames_complementares', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Ceratometria',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-dados-cirurgia'){
            $retorno = ProntuarioDadosCirurgia::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.dados_cirurgia.historico_informacoes_cirurgicas', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Dados da Cirurgia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-anestesia'){
            $retorno = ProntuarioDadosAnestesia::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.dados_cirurgia.historico_informacoes_cirurgicas', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Anestesia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-produtos-utilizados'){
            $retorno = ProntuarioProdutosUtilizados::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.dados_cirurgia.historico_informacoes_cirurgicas', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Produtos Utilizados',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-patologia-tratada'){
            $retorno = ProntuarioPatologiaTratada::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.dados_cirurgia.historico_informacoes_cirurgicas', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Patologia Tratada',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-anotacao-cirurgica'){
            $retorno = ProntuarioAnotacaoCirurgica::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.dados_cirurgia.historico_informacoes_cirurgicas', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Anotação Cirúrgica',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-intercorrencias'){
            $retorno = ProntuarioIntercorrencia::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.dados_cirurgia.historico_informacoes_cirurgicas', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Intercorrências',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-hipotese-diagnostica'){
            $retorno = ProntuarioDiagnostico::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.diagnostico.historico_diagnostico', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Hipótese Diagnóstica',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-cid'){
            $retorno = ProntuarioCid::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.diagnostico.historico_diagnostico', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'CID-10',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-solicitacao-cirurgia'){
            $retorno = ProntuarioSolicitacaoCirurgias::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Solicitação de Cirurgia',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-encaminhamento'){
            $retorno = ProntuarioEncaminhamento::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Encaminhamento',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-prescricao-medicamentosa'){
            $retorno = ProntuarioPrescricao::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Prescrição Medicamentosa',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-solicitacao-exames'){
            $retorno = ProntuarioSolicitacaoExames::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $observacoes = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->where('cd_exame_olho','solic_exames_obs')
            ->get()->keyBy('cd_agendamento');
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'observacoes' => $observacoes, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Solicitação de Exames',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-solicitacao-tratamento'){
            $retorno = ProntuarioTratamento::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento','doses')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'Solicitação de Tratamento',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        if($tipo=='bloco-apa'){
            $retorno = ProntuarioApa::where('cd_paciente',$paciente->cd_paciente)->tap($filtroAtendimento)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'APA — Avaliação pré-anestésica',
                'conteudo' => $conteudo ?? ''
            ]);
        }

        // Blocos novos da conduta: modelo => título do modal
        $blocosConduta = [
            'bloco-receita-oculos' => [ProntuarioReceitaOculos::class, 'Receita de óculos'],
            'bloco-lentes-contato' => [ProntuarioLentesContato::class, 'Lentes de contato'],
            'bloco-orientacao-paciente' => [ProntuarioOrientacaoPaciente::class, 'Orientação ao paciente'],
            'bloco-mais-informacoes' => [ProntuarioMaisInformacoes::class, 'Mais informações'],
            'bloco-retorno' => [ProntuarioRetorno::class, 'Retorno'],
            'bloco-atestados-declaracoes' => [ProntuarioAtestado::class, 'Atestados e declarações'],
            'bloco-laudos' => [ProntuarioLaudo::class, 'Laudos'],
            'bloco-complemento-glaucoma' => [ProntuarioComplementoGlaucoma::class, 'Complemento de glaucoma'],
        ];
        if (isset($blocosConduta[$tipo])) {
            [$modelo, $title] = $blocosConduta[$tipo];
            $retorno = $modelo::where('cd_paciente', $paciente->cd_paciente)->tap($filtroAtendimento)
                ->with('agendamento')
                ->orderBy('created_at', 'desc')->orderBy('id')->get();
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => $title,
                'conteudo' => $conteudo ?? ''
            ]);
        }

    }


    /**
     * Modal "Finalizar depois" (sair do prontuário sem finalizar): troca a situação do atendimento conforme a opção.
     *   dilatando -> situação "dilatando"        exame    -> situação "exame"
     *   liberar   -> situação de atender='S' ("Atendido"), sem marcar como finalizado (exige CID)
     *   manter    -> continua em atendimento (não altera nada)
     *   cancelar  -> situação de cancelar='S' ("Cancelado")
     */
    public function finalizarDepois(Request $request, Agendamento $agendamento)
    {
        $acao = $request->input('acao');
        if (!in_array($acao, ['dilatando', 'exame', 'liberar', 'manter', 'cancelar'], true)) {
            return response()->json(['message' => 'Selecione uma opção válida.'], 422);
        }
        $redirect = route('lista.prontuario');

        if ($acao === 'manter') {
            return response()->json(['message' => 'Consulta mantida em andamento.', 'redirect' => $redirect]);
        }

        if ($agendamento->sn_finalizado === 'S') {
            return response()->json(['message' => 'Esta consulta já foi finalizada.'], 422);
        }

        // Liberar o paciente exige o CID, como o Finalizar consulta
        if ($acao === 'liberar' && !ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)->exists()) {
            return response()->json([
                'message' => 'Não é permitido liberar o paciente sem informar o CID. Informe ao menos um CID antes de liberar.',
            ], 422);
        }

        $situacoes = [
            'dilatando' => function () { return AgendamentoSituacao::where('cd_situacao', 'dilatando')->first(); },
            'exame' => function () { return AgendamentoSituacao::where('cd_situacao', 'exame')->first(); },
            'liberar' => function () { return AgendamentoSituacao::where('atender', 'S')->first(); },
            'cancelar' => function () { return AgendamentoSituacao::where('cancelar', 'S')->where('sn_ativo', 'S')->first(); },
        ];
        $situacao = $situacoes[$acao]();
        if (!$situacao) {
            return response()->json(['message' => 'Situação não configurada para essa ação!'], 400);
        }

        $mensagens = [
            'dilatando' => ['PACIENTE DILATANDO', 'Situação alterada para ' . $situacao->nm_situacao . '.'],
            'exame' => ['PACIENTE EM EXAMES', 'Situação alterada para ' . $situacao->nm_situacao . '.'],
            'liberar' => ['PACIENTE LIBERADO PARA FINALIZAR A CONSULTA DEPOIS', 'Paciente liberado. A consulta pode ser finalizada depois.'],
            'cancelar' => ['USUARIO CANCELOU A CONSULTA', 'Consulta cancelada.'],
        ];
        [$log, $mensagem] = $mensagens[$acao];

        try {
            if ($agendamento->getAttributes()['situacao'] !== $situacao->cd_situacao) {
                DB::transaction(function () use ($agendamento, $situacao, $request) {
                    $agendamento->update(['situacao' => $situacao->cd_situacao]);
                    AgendamentoSituacaoLog::create([
                        'cd_agendamento' => $agendamento->cd_agendamento,
                        'situacao' => $situacao->cd_situacao,
                        'cd_usuario' => $request->user()->cd_usuario,
                    ]);
                });
            }
            funcLogsAtendimentoHelpers($agendamento->cd_agendamento, $log);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }

        return response()->json(['message' => $mensagem, 'redirect' => $redirect]);
    }

    public function finalizarConsulta(Request $request, Agendamento $agendamento) {

        try {

            // CID é obrigatório para finalizar
            if (!ProntuarioCid::where('cd_agendamento', $agendamento->cd_agendamento)->exists()) {
                return response()->json(['message' => 'O CID é obrigatório. Informe ao menos um CID antes de finalizar a consulta.'], 422);
            }

            $situacao = AgendamentoSituacao::where('atender','S')->first();
            if(empty($situacao)){
                return response()->json(['message' => 'Situação não configurada para essa ação!'], 400);
            }

           $returno = Agendamento::where('cd_agendamento',$agendamento->cd_agendamento)->update(['situacao' => $situacao->cd_situacao,
                                'dt_finalizacao'=>date('Y-m-d H:i'),
                                'usuario_finalizacao'=>$request->user()->cd_usuario,
                                'sn_finalizado'=>'S']);


            funcLogsAtendimentoHelpers($agendamento->cd_agendamento,'USUARIO FINALIZOU ATENDIMENTO');

            // chamado via axios: o JS faz o redirecionamento
            return response()->json([
                'message' => 'Consulta finalizada com sucesso!',
                'redirect' => route('lista.prontuario'),
            ]);

        }
        catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }



}

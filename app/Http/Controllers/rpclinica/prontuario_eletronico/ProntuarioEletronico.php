<?php

namespace App\Http\Controllers\rpclinica\prontuario_eletronico;

use App\Bibliotecas\IaClaude;
use App\Http\Controllers\Controller;
use App\Http\Controllers\rpclinica\Prontuario;
use App\Model\rpclinica\Agendamento;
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
use App\Model\rpclinica\ProntuarioOctMacula;
use App\Model\rpclinica\ProntuarioOlhos;
use App\Model\rpclinica\ProntuarioPressaoIntraocular;
use App\Model\rpclinica\ProntuarioReflexos;
use App\Model\rpclinica\ProntuarioRefracoes;
use App\Model\rpclinica\ProntuarioReceitaOculos;
use App\Model\rpclinica\ProntuarioLentesContato;
use App\Model\rpclinica\OrientacaoPaciente;
use App\Model\rpclinica\ProntuarioOrientacaoPaciente;
use App\Model\rpclinica\ProntuarioMaisInformacoes;
use App\Model\rpclinica\ProntuarioTomogCornGalilei;
use App\Model\rpclinica\ProntuarioTonometria;
use App\Model\rpclinica\ProntuarioTopografia;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ProntuarioEletronico extends Controller
{


    public function index(Request $request)
    {


        $agendamento = Agendamento::where('cd_agendamento', 123)->with('paciente')->first();
        $aparelhoOlho = AparelhoOlho::where('sn_ativo', 'S')->orderBy('nm_aparelho')->get();
        $aparelhoMedicao = AparelhoMedicao::orderBy('nm_aparelho')->get();

        return view("rpclinica.prontuario_eletronico.prontuario", [
            'agendamento' => $agendamento,
            'aparelhoOlho' => $aparelhoOlho,
            'aparelhoMedicao' => $aparelhoMedicao,
        ]);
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
        $mais_informacoes = ProntuarioMaisInformacoes::where('cd_agendamento', $agendamento->cd_agendamento)->value('conteudo');
        $biometria = ProntuarioBiometria::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $campo_visual = ProntuarioCampoVisual::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $oct_macula = ProntuarioOctMacula::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $topografia = ProntuarioTopografia::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $tomografia_galilei = ProntuarioTomogCornGalilei::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $ceratometria = ProntuarioCeratometria::where('cd_agendamento', $agendamento->cd_agendamento)->get();
        $menu = ProntuarioMenu::orderByRaw("order_menu")->with('itens')
        ->where('sn_ativo','S')
        ->selectRaw("id,menu")->get();
        $aparelho_olho = AparelhoOlho::where('sn_ativo', 'S')->orderBy('nm_aparelho')->get();
        $aparelho_ceratometria = AparelhoCeratometria::where('sn_ativo', 'S')->orderBy('nm_aparelho')->get();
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
            'mais_informacoes' => $mais_informacoes,
            'aparelho_olho' => $aparelho_olho ?? [],
            'aparelho_ceratometria' => $aparelho_ceratometria ?? [],
        ]);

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
                    'tratamento' => $conteudo['tratamento'] ?? null,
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

    public function historico(Request $request, $tipo, Paciente $paciente, $agendamento){

        if(($tipo=='bloco-historia-doenca-atual') || ($tipo=='bloco-anamnese')){
            $nm_campo=''; $campo=''; $title= '';
            if($tipo=='bloco-historia-doenca-atual') {$campo = 'hist_oft'; $nm_campo = 'hist_oft campo'; $title='História da Doença Atual';}
            if($tipo=='bloco-anamnese') {$campo = 'anamnese'; $nm_campo = 'anamnese campo'; $title='Anamnese';}
            $retorno = Agendamento::where('cd_paciente',$paciente->cd_paciente)->whereRaw("$campo is not null")
            ->whereRaw("cd_agendamento <> ".$agendamento)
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
            $retorno = ProntuarioAntecedentes::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioCirurgiasAnteriores::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioHabitos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOutroMedic::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioAlergias::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioTonometria::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioRefracoes::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioBiomicroscopia::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioPressaoIntraocular::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioCurvaTensional::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioMapeamentoRetina::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioReflexos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioBiometria::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioCampoVisual::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOctMacula::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioOlhos::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioTopografia::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioTomogCornGalilei::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioCeratometria::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioDadosCirurgia::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioDadosAnestesia::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioProdutosUtilizados::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioPatologiaTratada::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioAnotacaoCirurgica::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioIntercorrencia::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioDiagnostico::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioCid::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioSolicitacaoCirurgias::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioEncaminhamento::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioPrescricao::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioSolicitacaoExames::where('cd_paciente',$paciente->cd_paciente)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $observacoes = ProntuarioDescricao::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioTratamento::where('cd_paciente',$paciente->cd_paciente)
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
            $retorno = ProntuarioApa::where('cd_paciente',$paciente->cd_paciente)
            ->with('usuario','agendamento')
            ->orderBy("created_at","desc")->get();
            $conteudo = view('rpclinica.prontuario_eletronico.conduta.historico_conduta', ['bloco' => $tipo, 'retorno' => $retorno, 'agendamento' => $agendamento ?? ''])->render();

            return response()->json([
                'retorno' => $retorno->toArray() ?? [],
                'title' => 'APA — Avaliação pré-anestésica',
                'conteudo' => $conteudo ?? ''
            ]);
        }

    }






}

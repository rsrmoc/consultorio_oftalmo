import axios from 'axios';
import moment from 'moment';
import Chart from 'chart.js/auto';

// "Excluir" do formulário (excluirFormulario): variáveis da tela que cada bloco usa, para voltarem ao valor inicial.
// "prontuario.x" são listas: esvaziadas, ou, nas do paciente (LISTAS_DO_PACIENTE), sem os itens deste atendimento.
// Editores de texto (summernote) do bloco são limpos à parte.
const ESTADO_DOS_BLOCOS = {
    'bloco-antecedentes-oftalmologicos': ['prontuario.antecedentes'],
    'bloco-cirurgias-oftalmologicas-anteriores': ['prontuario.cirurgias'],
    'bloco-habitos-de-vida': ['prontuario.habitos'],
    'bloco-outros-medicamentos-em-uso': ['prontuario.outrosMedicamentos'],
    'bloco-alergias': ['prontuario.alergias'],
    'bloco-avsc': ['avsc'],
    'bloco-avcc': ['avcc'],
    'bloco-tonometria': ['tonometria'],
    'bloco-refracao-dinamica': ['refracao'],
    'bloco-refracao-estatica': ['refracaoEstatica'],
    'bloco-refracao-dinamica-sugestiva': ['refracaoSugestiva'],
    'bloco-refracao-estatica-sugestiva': ['refracaoEstaticaSugestiva'],
    'bloco-biomicroscopia': ['biomicroscopia'],
    'bloco-pressao-intraocular': ['pressaoIntraocular'],
    'bloco-curva-tensional': ['curvaTensional'],
    'bloco-gonioscopia': ['gonioscopia'],
    'bloco-esquiascopia': ['esquiascopia'],
    'bloco-mapeamento-retina': ['mapeamentoRetina'],
    'bloco-motilidade-ocular-extrinseca': ['motilidadeOcularExtrinseca'],
    'bloco-cover-test': ['coverTest'],
    'bloco-reflexos': ['reflexos'],
    'bloco-informacoes-adicionais': ['informacoesAdicionais'],
    'bloco-campo-confrontacao': ['campoConfrontacao'],
    'bloco-teste-sensibilidade-mimica-facial': ['testeSensibilidadeMimicaFacial'],
    'bloco-biometria': ['biometria'],
    'bloco-retinografia': ['retinografia'],
    'bloco-paquimetria': ['paquimetria'],
    'bloco-campo-visual': ['campoVisual'],
    'bloco-oct-macula': ['octMacula'],
    'bloco-oct-nervo-optico': ['octNervoOptico'],
    'bloco-oct-segmento-anterior': ['octSegmentoAnterior'],
    'bloco-oct-a': ['octA'],
    'bloco-topografia': ['topografia'],
    'bloco-tomografia-corneana_pentacam': ['tomografiaCorneanaPentacam'],
    'bloco-tomografia-corneana_galilei': ['tomografiaCorneanaGalilei'],
    'bloco-microscopia-especular-corneana': ['microscopiaEspecularCorneana'],
    'form-microscopia-especular-corneana': ['microscopiaEspecularCorneana'],
    'bloco-indocianinografia-icg': ['indocianinografiaIcg'],
    'bloco-angiofluoresceinografia-afg': ['angiofluoresceinografiaAfg'],
    'bloco-usg-ocular': ['usgOcular'],
    'bloco-eletrorretinograma-erg-campo-total': ['eletrorretinogramaErgCampoTotal'],
    'bloco-eletrorretinograma-erg-multifocal': ['eletrorretinogramaErgMultifocal'],
    'bloco-potencial-visual-evocado-pve': ['potencialVisualEvocadoPve'],
    'bloco-pve-de-varredura': ['pveVarredura'],
    'bloco-potencial-acuidade-macular': ['potencialAcuidadeMacular'],
    'bloco-ceratometria': ['ceratometria'],
    'bloco-dados-cirurgia': ['prontuario.dadosCirurgia'],
    'bloco-anestesia': ['prontuario.dadosAnestesia'],
    'bloco-produtos-utilizados': ['prontuario.produtosUtilizados'],
    'bloco-patologia-tratada': ['prontuario.patologiaTratada'],
    'bloco-anotacao-cirurgica': ['prontuario.anotacaoCirurgica'],
    'bloco-intercorrencias': ['prontuario.intercorrencias'],
    'bloco-hipotese-diagnostica': ['prontuario.diagnosticos'],
    'bloco-cid': ['prontuario.cids'],
    'bloco-solicitacao-exames': ['prontuario.solicitacaoExames', 'solicitacaoExamesObservacao'],
    'bloco-solicitacao-tratamento': ['prontuario.tratamentos'],
    'bloco-solicitacao-cirurgia': ['prontuario.solicitacaoCirurgia'],
    'bloco-apa': ['prontuario.apa'],
    'bloco-encaminhamento': ['prontuario.encaminhamento'],
    'bloco-prescricao-medicamentosa': ['prontuario.prescricoes'],
    'bloco-receita-oculos': ['oculos'],
    'bloco-lentes-contato': ['lentesContato', 'lenteGelatinosa', 'lenteRigida'],
    'bloco-orientacao-paciente': ['prontuario.orientacoesPaciente'],
    'bloco-retorno': ['retornoData'],
    'bloco-atestados-declaracoes': ['atestados', 'atestadoCidBusca'],
    'bloco-laudos': ['prontuario.laudos'],
    'bloco-complemento-glaucoma': ['complementoGlaucoma'],
};
// Listas que a tela mostra por paciente (todas as consultas): a exclusão só tira os itens deste atendimento
const LISTAS_DO_PACIENTE = ['antecedentes', 'cirurgias', 'habitos', 'outrosMedicamentos', 'alergias'];

Alpine.data('appProntuario', (agendamento) => ({


    loading: 'neutro',
    menu_prontuario: [],
    // Modal "Impressão de documentos": [{ tipo, titulo, selecionado }]
    documentosImpressao: [],
    carregandoDocumentosImpressao: false,
    dadosAgendamento: agendamento,
    Agendamento: agendamento.cd_agendamento,
    Paciente: agendamento.cd_paciente,
    historicoModalHtml: '',
    historicoModalTitle: '',
    historicoGeral: [],
    historicoAtendimento: null,
    historicoAtendimentoUrl: '',
    historicoAtendimentoHtml: '',
    historicoAtendimentoCarregando: false,
    tabelas: {
        antecedentes: [],
        cirurgias: [],
        anestesias: [],
        produtosOlho: [],
        templatesAnotacaoCirurgica: [],
        modelosOrientacaoPaciente: [],
        modelosLaudo: [],
        alergias: [],
        aparelhoOlho: [],
        aparelhoCeratometria: [],
        exames: [],
        pacotesExames: [],
        farmacos: [],
        procedimentosOlho: [],
        templatesTratamento: [],
        especialistas: [],
        perfilPersonalizado: [],
    },
    perfilSelecionado: '',
    // Perfil com o menu aplicado e o escolhido no select aguardando a confirmação (modal-trocar-perfil)
    perfilAplicado: '',
    perfilPendente: '',
    finalizandoConsulta: false,
    // Modal "Finalizar depois" (sair do prontuário sem finalizar a consulta)
    opcoesFinalizarDepois: [
        { acao: 'dilatando', titulo: 'Paciente dilatando' },
        { acao: 'exame', titulo: 'Paciente em exames' },
        { acao: 'liberar', titulo: 'Liberar paciente e finalizar consulta depois' },
        { acao: 'manter', titulo: 'Sair e manter consulta em andamento' },
    ],
    finalizarDepoisAcao: 'manter',
    salvandoFinalizarDepois: false,
    saidaDestino: null,   // link que o usuário clicou (vai para lá depois de confirmar)
    saidaLiberada: false, // true quando a saída já foi tratada: não intercepta mais nem avisa ao fechar a aba
    antecedenteBusca: '',
    antecedenteAberto: false,
    antecedenteId: null,
    cirurgiaBusca: '',
    cirurgiaAberto: false,
    cirurgiaId: null,
    dadosCirurgiaBusca: '',
    dadosCirurgiaAberto: false,
    dadosCirurgiaId: null,
    dadosCirurgiaLateralidade: 'ambos',
    dadosCirurgiaEditId: null,
    solicitacaoCirurgiaBusca: '',
    solicitacaoCirurgiaAberto: false,
    solicitacaoCirurgiaId: null,
    solicitacaoCirurgiaLateralidade: 'ambos',
    solicitacaoCirurgiaEditId: null,
    solicitacaoCirurgiaComentarioAbertoId: null,
    encaminhamentoBusca: '',
    encaminhamentoAberto: false,
    encaminhamentoId: null,
    encaminhamentoData: '',
    encaminhamentoEditId: null,
    encaminhamentoComentarioAbertoId: null,
    prescricaoBusca: '',
    prescricaoAberto: false,
    prescricaoGrupos: [],
    prescricaoBuscando: false,
    protocoloPrescricaoNome: '',
    protocoloPrescricaoPrivacidade: 'privado',
    protocoloPrescricaoSalvando: false,
    protocolosBusca: '',
    protocolosLista: [],
    protocolosRestantes: 0,
    protocolosSelecionados: [],
    protocolosCarregando: false,
    protocolosAplicando: false,
    prescricaoViasFixas:['Ocular', 'Oral', 'Sublingual', 'Uso tópico', 'Intramuscular', 'Intravenosa', 'Inalatória'],
    prescricaoDoseUnidades: ['gotas', 'comprimidos', 'mls', 'saches', 'capsulas', 'pílulas', 'mg/kg'],
    prescricaoQuantidadeUnidades: ['frasco', 'caixa', 'comprimido', 'bisnaga', 'cápsula', 'flaconete', 'pílula'],
    prescricaoFrequenciasFixas: ['De 1 em 1 minuto', 'De 1 em 1 hora', 'De 1 em 1 dia', '1 vez ao dia', '1 vez por dia', 'De 1 em 1 semana', 'De 1 em 1 mês'],
    prescricaoDuracoesFixas: ['1 dia', '1 semana', '1 mês', '1 ano', 'Uso contínuo', 'Até o retorno'],
    solicitacaoExameBusca: '',
    solicitacaoExameAberto: false,
    solicitacaoExamesBulkPagina: '',
    solicitacaoExamesObservacao: '',
    pacotesExamesModalBusca: '',
    pacotesExamesSelecionados: [],
    pacotesExamesModalView: 'lista',
    modalPacoteExameModo: 'criar',
    modalPacoteExameId: null,
    modalPacoteExameNome: '',
    modalPacoteExameObservacao: '',
    modalPacoteExameItens: [],
    modalPacoteExameExameBusca: '',
    modalPacoteExameExameAberto: false,
    tratamentoTipo: '',
    tratamentoVia: '',
    tratamentoTipoLaser: '',
    tratamentoFarmacoBusca: '',
    tratamentoFarmacoId: null,
    tratamentoFarmacoAberto: false,
    tratamentoProcedimentoBusca: '',
    tratamentoProcedimentoId: null,
    tratamentoProcedimentoAberto: false,
    tratamentoPara: '',
    tratamentoParaAberto: false,
    tratamentoParasFixas: [
        'Ambliopia', 'Astigmatismo', 'Blefarite', 'Coroidopatia serosa central', 'Descolamento de retina',
        'Edema macular cistoide', 'Glaucoma de ângulo aberto', 'Glaucoma de ângulo fechado', 'Glaucoma refratário',
        'Hipermetropia', 'Miopia', 'Olho seco', 'Opacidade de cápsula posterior', 'Retinopatia da prematuridade',
        'Retinopatia diabética'
    ],
    tratamentoQuantidadeSessoes: 1,
    tratamentoIntervalo: '',
    tratamentoIntervaloAberto: false,
    tratamentoIntervalosFixos: ['1 dia', '1 semana', '1 mês', '1 ano', 'Personalizado (Treat and extend)'],
    tratamentoLateralidade: 'ambos',
    tratamentoDoseEditando: null,
    tratamentoDoseEditVia: '',
    tratamentoDoseEditTipoLaser: '',
    tratamentoDoseEditFarmacoBusca: '',
    tratamentoDoseEditFarmacoId: null,
    tratamentoDoseEditFarmacoAberto: false,
    tratamentoDoseEditProcedimentoBusca: '',
    tratamentoDoseEditProcedimentoId: null,
    tratamentoDoseEditProcedimentoAberto: false,
    tratamentoDoseEditLateralidade: 'ambos',
    tratamentoDoseEditSituacao: 'pendente',
    modalTemplateTratamentoModo: 'criar',
    modalTemplateTratamentoId: null,
    modalTemplateTratamentoNome: '',
    modalTemplateTratamentoConteudo: '',
    modalTemplateTratamentoAlvoId: null,
    apaBusca: '',
    apaAberto: false,
    apaQuickList: ['Hemograma', 'Glicemia', 'Sódio', 'Potássio', 'Creatinina', 'RX de Tórax', 'Eletrocardiograma'],
    dadosAnestesiaBusca: '',
    dadosAnestesiaAberto: false,
    dadosAnestesiaId: null,
    dadosAnestesiaAnestesista: '',
    dadosAnestesiaEditId: null,
    produtoUtilizadoBusca: '',
    produtoUtilizadoAberto: false,
    produtoUtilizadoId: null,
    produtoUtilizadoQuantidade: '',
    produtoUtilizadoEditId: null,
    patologiaBusca: '',
    patologiaAberto: false,
    patologiaId: null,
    patologiaLateralidade: 'ambos',
    patologiaComentario: '',
    patologiaEditId: null,
    anotacaoCirurgicaModeloBusca: '',
    anotacaoCirurgicaModeloAberto: false,
    anotacaoCirurgicaModeloId: null,
    modalTemplateCirurAberto: false,
    modalTemplateCirurModo: 'criar',
    modalTemplateCirurId: null,
    modalTemplateCirurNome: '',
    alergiaBusca: '',
    alergiaAberto: false,
    alergiaId: null,
    outroMedicamentoBusca: '',
    habitoBusca: '',
    habitoAberto: false,
    habitosDisponiveis: [
        'Pratica atividade física',
        'Dieta equilibrada',
        'Sedentarismo',
        'Tabagista',
        'Ex-tabagista',
        'Uso de drogas',
        'Má alimentação'
    ],
    prontuario: {
        antecedentes: [],
        cirurgias: [],
        dadosCirurgia: [],
        solicitacaoCirurgia: [],
        solicitacaoExames: [],
        tratamentos: [],
        apa: [],
        encaminhamento: [],
        prescricoes: [],
        dadosAnestesia: [],
        produtosUtilizados: [],
        patologiaTratada: [],
        anotacaoCirurgica: [],
        orientacoesPaciente: [],
        laudos: [],
        intercorrencias: [],
        diagnosticos: [],
        cids: [],
        habitos: [],
        pressaoIntraocular: [],
        outrosMedicamentos: [],
        alergias: [],
        reflexos: [],
        olhos: [],
        curvasTensionais: [],
        descricao: [],
        biomicroscopia: [],
        tonometria: [],
        mapeamentoRetina: [],
        refracoes: [],
        campoVisual: [],
        biometria: [],
        octMacula: [],
        topografia: [],
        tomografiaGalilei: [],
        ceratometria: [],
    },
    carregandoPagina: true,

    acuidadeLinhas: [
        ['20/10', '20/15', '20/20', '20/25', '20/30'],
        ['20/40', '20/50', '20/70', '20/100', '20/200'],
        ['20/400', 'CD 3m', 'CD 2m', 'CD 1m', 'CD 0,5m'],
        ['MM', 'PL', 'SPL']
    ],
    acuidadeAberta: null,
    avsc: {
        olho_direito: '',
        olho_esquerdo: ''
    },
    avcc: {
        olho_direito: '',
        olho_esquerdo: ''
    },

    // Cópia das variáveis dos blocos antes de carregar os dados: o "Excluir" do formulário volta a elas
    estadoInicialBlocos: {},

    init() {
      this.carregandoPagina = true;
      new Set(Object.values(ESTADO_DOS_BLOCOS).flat().filter((chave) => !chave.startsWith('prontuario.')))
        .forEach((chave) => { this.estadoInicialBlocos[chave] = JSON.parse(JSON.stringify(this[chave])); });
      this.carregar();
      this.monitorarSaidaProntuario();
    },

    consultaFinalizada() {
        return this.dadosAgendamento?.sn_finalizado === 'S';
    },

    // Sair do prontuário sem finalizar: links que saem da página abrem o modal "Finalizar depois";
    // fechar/recarregar a aba mostra o aviso padrão do navegador (ele não permite modal próprio)
    monitorarSaidaProntuario() {
        document.addEventListener('click', (e) => {
            if (this.saidaLiberada || this.consultaFinalizada()) return;
            if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

            const link = e.target.closest('a[href]');
            if (!link || link.closest('.modal')) return;
            if (link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-toggle')) return;

            const href = (link.getAttribute('href') || '').trim();
            if (!href || href.startsWith('#') || href.toLowerCase().startsWith('javascript:')) return;

            const destino = new URL(link.href, window.location.href);
            if (!['http:', 'https:'].includes(destino.protocol)) return;
            // só muda o #: continua na página
            if (destino.origin === window.location.origin && destino.pathname === window.location.pathname
                && destino.search === window.location.search) return;

            e.preventDefault();
            e.stopPropagation();
            this.abrirFinalizarDepois(destino.href);
        }, true);

        window.addEventListener('beforeunload', (e) => {
            if (this.saidaLiberada || this.consultaFinalizada()) return;
            e.preventDefault();
            e.returnValue = '';
        });
    },

    abrirFinalizarDepois(destino = null) {
        if (this.consultaFinalizada()) {
            toastr['info']('Esta consulta já foi finalizada.', 'Aviso');
            return;
        }
        this.saidaDestino = destino;
        this.finalizarDepoisAcao = 'manter';
        // fecha o painel "Finalizar atendimento", se estiver aberto
        document.querySelectorAll('.checkout--active').forEach((el) => el.classList.remove('checkout--active'));
        $('#modal-finalizar-depois').modal('show');
    },

    // Grava a opção escolhida e sai: para o link clicado ou, pelo botão, para a lista de prontuários
    enviarFinalizarDepois(acao) {
        if (this.salvandoFinalizarDepois) return Promise.resolve();
        this.salvandoFinalizarDepois = true;
        return axios.post(`/rpclinica/json/prontuario-eletronico-finalizar-depois/${this.Agendamento}`, { acao })
            .then((res) => {
                toastr['success'](res.data?.message ?? 'Situação atualizada.', 'Sucesso');
                this.saidaLiberada = true;
                $('#modal-finalizar-depois').modal('hide');
                window.location.href = this.saidaDestino || res.data?.redirect || '/rpclinica/lista-prontuario';
            })
            .catch((err) => {
                this.salvandoFinalizarDepois = false;
                toastr['error'](err.response?.data?.message ?? 'Não foi possível atualizar a situação da consulta.', 'Erro');
            });
    },

    confirmarFinalizarDepois() {
        if (!this.finalizarDepoisAcao) {
            toastr['warning']('Selecione uma opção.', 'Aviso');
            return;
        }

        // Liberar o paciente exige o CID (o servidor também valida)
        if (this.finalizarDepoisAcao === 'liberar' && !(this.prontuario.cids || []).length) {
            const modal = $('#modal-finalizar-depois');
            // fecha o modal antes do Swal (o foco do modal do Bootstrap atrapalha o Swal) e reabre depois
            modal.modal('hide');
            Swal.fire({
                title: 'CID obrigatório',
                text: 'Não é permitido liberar o paciente sem informar o CID. Informe ao menos um CID antes de liberar.',
                icon: 'warning',
                confirmButtonColor: '#22BAA0',
                confirmButtonText: 'Ok'
            }).then(() => modal.modal('show'));
            return;
        }

        this.enviarFinalizarDepois(this.finalizarDepoisAcao);
    },

    cancelarConsultaFinalizarDepois() {
        if (this.salvandoFinalizarDepois) return;
        const modal = $('#modal-finalizar-depois');
        // fecha o modal antes do Swal (o foco do modal do Bootstrap atrapalha os botões do Swal)
        modal.modal('hide');
        Swal.fire({
            title: 'Cancelar consulta',
            text: 'Tem certeza que deseja cancelar esta consulta? O atendimento não poderá mais ser aberto.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim, cancelar'
        }).then((result) => {
            if (!result.isConfirmed) {
                modal.modal('show');
                return;
            }
            this.enviarFinalizarDepois('cancelar');
        });
    },

    selecionarAcuidade(bloco, campo, valor) {
        this[bloco][campo] = valor;
        this.acuidadeAberta = null;
        if (bloco === 'avsc') this.salvarAvsc();
        if (bloco === 'avcc') this.salvarAvcc();
    },

    salvarAvsc() {
        clearTimeout(this._avscSaveTimer);
        this._avscSaveTimer = setTimeout(() => {
            this.saveText('bloco-avsc', JSON.stringify(this.avsc));
        }, 1000);
    },

    salvarAvcc() {
        clearTimeout(this._avccSaveTimer);
        this._avccSaveTimer = setTimeout(() => {
            this.saveText('bloco-avcc', JSON.stringify(this.avcc));
        }, 1000);
    },

    formatarHora(valor) {
        var digitos = (valor || '').replace(/\D/g, '').slice(0, 4);
        if (digitos.length >= 2) {
            var horas = parseInt(digitos.slice(0, 2), 10);
            if (horas > 23) horas = 23;
            digitos = (horas < 10 ? '0' : '') + horas + digitos.slice(2);
        }
        if (digitos.length === 4) {
            var minutos = parseInt(digitos.slice(2, 4), 10);
            if (minutos > 59) minutos = 59;
            digitos = digitos.slice(0, 2) + (minutos < 10 ? '0' : '') + minutos;
        }
        if (digitos.length > 2) {
            return digitos.slice(0, 2) + ':' + digitos.slice(2);
        }
        return digitos;
    },

    tonometria: {
        aparelho: '',
        horario: '',
        od: '',
        oe: ''
    },

    salvarTonometria() {
        clearTimeout(this._tonometriaSaveTimer);
        this._tonometriaSaveTimer = setTimeout(() => {
            this.saveText('bloco-tonometria', JSON.stringify(this.tonometria));
        }, 1000);
    },

    pressaoIntraocular: {
        medicoes: [
            { aparelho: '', horario: '', od: '', oe: '' }
        ]
    },
    adicionarMedicaoPressao() {
        this.pressaoIntraocular.medicoes.push({ aparelho: 'iCare', horario: '', od: '', oe: '' });
    },
    removerMedicaoPressao(idx) {
        this.pressaoIntraocular.medicoes.splice(idx, 1);
    },
    salvarPressaoIntraocular() {
        this.saveText('bloco-pressao-intraocular', JSON.stringify(this.pressaoIntraocular));
    },

    curvaTensional: {
        aparelho: '',
        laudo: '',
        medicoes: [
            { horario: '', od: '', oe: '' }
        ]
    },
    adicionarMedicaoCurvaTensional() {
        this.curvaTensional.medicoes.push({ horario: '', od: '', oe: '' });
        this.$nextTick(() => this.renderCurvaTensionalChart());
    },
    removerMedicaoCurvaTensional(idx) {
        this.curvaTensional.medicoes.splice(idx, 1);
        this.salvarCurvaTensional();
        this.$nextTick(() => this.renderCurvaTensionalChart());
    },
    salvarCurvaTensional() {
        clearTimeout(this._curvaTensionalSaveTimer);
        this._curvaTensionalSaveTimer = setTimeout(() => {
            this.saveText('bloco-curva-tensional', JSON.stringify(this.curvaTensional));
        }, 1000);
    },
    renderCurvaTensionalChart() {
        var canvas = document.getElementById('curvaTensionalChart');
        if (!canvas) return;
        var pontos = this.curvaTensional.medicoes.filter((m) => m.horario && (m.od !== '' || m.oe !== ''));
        var labels = pontos.map((m) => m.horario);
        var dadosOd = pontos.map((m) => m.od !== '' ? parseFloat((m.od + '').replace(',', '.')) : null);
        var dadosOe = pontos.map((m) => m.oe !== '' ? parseFloat((m.oe + '').replace(',', '.')) : null);
        if (this._curvaTensionalChart) {
            this._curvaTensionalChart.destroy();
        }
        this._curvaTensionalChart = new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    { label: 'O.D.', data: dadosOd, borderColor: '#1b63d2', backgroundColor: '#1b63d2', tension: 0.2 },
                    { label: 'O.E.', data: dadosOe, borderColor: '#e08a1b', backgroundColor: '#e08a1b', tension: 0.2 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    },

    biometria: {
        medidas: [
            { nome: 'AL', od: '', oe: '' },
            { nome: 'ACD', od: '', oe: '' }
        ]
    },
    novaMedidaBiometria: '',
    novaMedidaBiometriaAberto: false,
    medidasBiometriaDisponiveis: [
        'SN60WF',
        'TECNIS MF',
        'PANOPTIX',
        'VIVITY',
        'TORICA ASD',
        'SENSAR ONE'
    ],
    medidasBiometriaFiltradas() {
        var termo = (this.novaMedidaBiometria || '').toLowerCase().trim();
        if (!termo) return this.medidasBiometriaDisponiveis;
        return this.medidasBiometriaDisponiveis.filter((item) => item.toLowerCase().indexOf(termo) !== -1);
    },
    selecionarMedidaBiometria(item) {
        this.novaMedidaBiometria = item;
        this.novaMedidaBiometriaAberto = false;
    },
    adicionarMedidaBiometria() {
        var nome = (this.novaMedidaBiometria || '').trim();
        if (!nome) return;
        this.biometria.medidas.push({ nome: nome, od: '', oe: '' });
        this.novaMedidaBiometria = '';
        this.novaMedidaBiometriaAberto = false;
        this.salvarBiometria();
    },
    removerMedidaBiometria(idx) {
        this.biometria.medidas.splice(idx, 1);
        clearTimeout(this._biometriaSaveTimer);
        this.saveText('bloco-biometria', JSON.stringify(this.biometria));
    },
    salvarBiometria() {
        clearTimeout(this._biometriaSaveTimer);
        this._biometriaSaveTimer = setTimeout(() => {
            this.saveText('bloco-biometria', JSON.stringify(this.biometria));
        }, 1000);
    },

    retinografia: { od: '', oe: '' },
    salvarRetinografia() {
        clearTimeout(this._retinografiaSaveTimer);
        this._retinografiaSaveTimer = setTimeout(() => {
            this.saveText('bloco-retinografia', JSON.stringify(this.retinografia));
        }, 1000);
    },

    paquimetria: { od: '', oe: '' },
    salvarPaquimetria() {
        clearTimeout(this._paquimetriaSaveTimer);
        this._paquimetriaSaveTimer = setTimeout(() => {
            this.saveText('bloco-paquimetria', JSON.stringify(this.paquimetria));
        }, 1000);
    },

    campoVisual: {
        aparelho: '',
        observacao: '',
        od: { md: '', psd: '', laudo: '' },
        oe: { md: '', psd: '', laudo: '' }
    },
    salvarCampoVisual() {
        clearTimeout(this._campoVisualSaveTimer);
        this._campoVisualSaveTimer = setTimeout(() => {
            this.saveText('bloco-campo-visual', JSON.stringify(this.campoVisual));
        }, 1000);
    },

    octMacula: {
        od: { resultado: '', observacao: '' },
        oe: { resultado: '', observacao: '' }
    },
    salvarOctMacula() {
        clearTimeout(this._octMaculaSaveTimer);
        this._octMaculaSaveTimer = setTimeout(() => {
            this.saveText('bloco-oct-macula', JSON.stringify(this.octMacula));
        }, 1000);
    },

    octNervoOptico: { od: '', oe: '' },
    salvarOctNervoOptico() {
        clearTimeout(this._octNervoOpticoSaveTimer);
        this._octNervoOpticoSaveTimer = setTimeout(() => {
            this.saveText('bloco-oct-nervo-optico', JSON.stringify(this.octNervoOptico));
        }, 1000);
    },

    octSegmentoAnterior: { od: '', oe: '' },
    salvarOctSegmentoAnterior() {
        clearTimeout(this._octSegmentoAnteriorSaveTimer);
        this._octSegmentoAnteriorSaveTimer = setTimeout(() => {
            this.saveText('bloco-oct-segmento-anterior', JSON.stringify(this.octSegmentoAnterior));
        }, 1000);
    },

    octA: { od: '', oe: '' },
    salvarOctA() {
        clearTimeout(this._octASaveTimer);
        this._octASaveTimer = setTimeout(() => {
            this.saveText('bloco-oct-a', JSON.stringify(this.octA));
        }, 1000);
    },

    topografia: {
        visualizacaoSimplificada: true,
        aparelho: '',
        od: {
            k1: { curvatura: '', raio: '', eixo: '' },
            k2: { curvatura: '', raio: '', eixo: '' },
            kmax: { curvatura: '', raio: '', eixo: '' },
            kmedio: '',
            cilindro: '',
            esp_central_cornea: '',
            diametro_pupila: '',
            diametro_cornea: '',
            ang_kappa: '',
            ang_nasal: '',
            ang_temporal: '',
            kpi: '',
            impressao: ''
        },
        oe: {
            k1: { curvatura: '', raio: '', eixo: '' },
            k2: { curvatura: '', raio: '', eixo: '' },
            kmax: { curvatura: '', raio: '', eixo: '' },
            kmedio: '',
            cilindro: '',
            esp_central_cornea: '',
            diametro_pupila: '',
            diametro_cornea: '',
            ang_kappa: '',
            ang_nasal: '',
            ang_temporal: '',
            kpi: '',
            impressao: ''
        }
    },
    salvarTopografia() {
        clearTimeout(this._topografiaSaveTimer);
        this._topografiaSaveTimer = setTimeout(() => {
            this.saveText('bloco-topografia', JSON.stringify(this.topografia));
        }, 1000);
    },

    tomografiaCorneanaPentacam: { od: '', oe: '' },
    salvarTomografiaCorneanaPentacam() {
        clearTimeout(this._tomografiaCorneanaPentacamSaveTimer);
        this._tomografiaCorneanaPentacamSaveTimer = setTimeout(() => {
            this.saveText('bloco-tomografia-corneana_pentacam', JSON.stringify(this.tomografiaCorneanaPentacam));
        }, 1000);
    },

    tomografiaCorneanaGalilei: {
        od: { astigmatismo: '', curvo: '', plano: '', fino: '', kappa: '', kpi: '', kmax: '', kmedio: '', laudo: '' },
        oe: { astigmatismo: '', curvo: '', plano: '', fino: '', kappa: '', kpi: '', kmax: '', kmedio: '', laudo: '' }
    },
    salvarTomografiaCorneanaGalilei() {
        clearTimeout(this._tomografiaCorneanaGalileiSaveTimer);
        this._tomografiaCorneanaGalileiSaveTimer = setTimeout(() => {
            this.saveText('bloco-tomografia-corneana_galilei', JSON.stringify(this.tomografiaCorneanaGalilei));
        }, 1000);
    },

    microscopiaEspecularCorneana: { od: '', oe: '' },
    salvarMicroscopiaEspecularCorneana() {
        clearTimeout(this._microscopiaEspecularCorneanaSaveTimer);
        this._microscopiaEspecularCorneanaSaveTimer = setTimeout(() => {
            this.saveText('bloco-microscopia-especular-corneana', JSON.stringify(this.microscopiaEspecularCorneana));
        }, 1000);
    },

    indocianinografiaIcg: { od: '', oe: '' },
    salvarIndocianinografiaIcg() {
        clearTimeout(this._indocianinografiaIcgSaveTimer);
        this._indocianinografiaIcgSaveTimer = setTimeout(() => {
            this.saveText('bloco-indocianinografia-icg', JSON.stringify(this.indocianinografiaIcg));
        }, 1000);
    },

    angiofluoresceinografiaAfg: { od: '', oe: '' },
    salvarAngiofluoresceinografiaAfg() {
        clearTimeout(this._angiofluoresceinografiaAfgSaveTimer);
        this._angiofluoresceinografiaAfgSaveTimer = setTimeout(() => {
            this.saveText('bloco-angiofluoresceinografia-afg', JSON.stringify(this.angiofluoresceinografiaAfg));
        }, 1000);
    },

    usgOcular: { od: '', oe: '' },
    salvarUsgOcular() {
        clearTimeout(this._usgOcularSaveTimer);
        this._usgOcularSaveTimer = setTimeout(() => {
            this.saveText('bloco-usg-ocular', JSON.stringify(this.usgOcular));
        }, 1000);
    },

    eletrorretinogramaErgCampoTotal: { od: '', oe: '' },
    salvarEletrorretinogramaErgCampoTotal() {
        clearTimeout(this._eletrorretinogramaErgCampoTotalSaveTimer);
        this._eletrorretinogramaErgCampoTotalSaveTimer = setTimeout(() => {
            this.saveText('bloco-eletrorretinograma-erg-campo-total', JSON.stringify(this.eletrorretinogramaErgCampoTotal));
        }, 1000);
    },

    eletrorretinogramaErgMultifocal: { od: '', oe: '' },
    salvarEletrorretinogramaErgMultifocal() {
        clearTimeout(this._eletrorretinogramaErgMultifocalSaveTimer);
        this._eletrorretinogramaErgMultifocalSaveTimer = setTimeout(() => {
            this.saveText('bloco-eletrorretinograma-erg-multifocal', JSON.stringify(this.eletrorretinogramaErgMultifocal));
        }, 1000);
    },

    potencialVisualEvocadoPve: { od: '', oe: '' },
    salvarPotencialVisualEvocadoPve() {
        clearTimeout(this._potencialVisualEvocadoPveSaveTimer);
        this._potencialVisualEvocadoPveSaveTimer = setTimeout(() => {
            this.saveText('bloco-potencial-visual-evocado-pve', JSON.stringify(this.potencialVisualEvocadoPve));
        }, 1000);
    },

    pveVarredura: { od: '', oe: '' },
    salvarPveVarredura() {
        clearTimeout(this._pveVarreduraSaveTimer);
        this._pveVarreduraSaveTimer = setTimeout(() => {
            this.saveText('bloco-pve-de-varredura', JSON.stringify(this.pveVarredura));
        }, 1000);
    },

    potencialAcuidadeMacular: { od: '', oe: '' },
    salvarPotencialAcuidadeMacular() {
        clearTimeout(this._potencialAcuidadeMacularSaveTimer);
        this._potencialAcuidadeMacularSaveTimer = setTimeout(() => {
            this.saveText('bloco-potencial-acuidade-macular', JSON.stringify(this.potencialAcuidadeMacular));
        }, 1000);
    },

    ceratometria: {
        aparelho: '',
        od: {
            k1_curvatura: '', k1_eixo: '',
            k2_curvatura: '', k2_eixo: '',
            cilindro_curvatura: '', cilindro_eixo: '',
            kmax: '', impressao: ''
        },
        oe: {
            k1_curvatura: '', k1_eixo: '',
            k2_curvatura: '', k2_eixo: '',
            cilindro_curvatura: '', cilindro_eixo: '',
            kmax: '', impressao: ''
        }
    },
    ceratometriaAparelhoBusca: '',
    ceratometriaAparelhoAberto: false,
    ceratometriaAparelhoFiltrados() {
        var termo = (this.ceratometriaAparelhoBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.aparelhoCeratometria;
        return this.tabelas.aparelhoCeratometria.filter((item) => item.nm_aparelho.toLowerCase().indexOf(termo) !== -1);
    },
    ceratometriaAparelhoExiste() {
        var termo = (this.ceratometriaAparelhoBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.aparelhoCeratometria.some((item) => item.nm_aparelho.toLowerCase().trim() === termo);
    },
    selecionarCeratometriaAparelho(item) {
        this.ceratometria.aparelho = item.id;
        this.ceratometriaAparelhoBusca = item.nm_aparelho;
        this.ceratometriaAparelhoAberto = false;
        this.salvarCeratometria();
    },
    adicionarCeratometriaAparelho() {
        var nome = (this.ceratometriaAparelhoBusca || '').trim();
        if (!nome) return;
        this.loading = 'salvando';
        axios.post('/rpclinica/json/store-aparelho-ceratometria', { nm_aparelho: nome })
            .then((res) => {
                this.loading = 'salvo';
                this.tabelas.aparelhoCeratometria.push(res.data.retorno);
                this.ceratometria.aparelho = res.data.retorno.id;
                this.ceratometriaAparelhoBusca = res.data.retorno.nm_aparelho;
                this.ceratometriaAparelhoAberto = false;
                this.salvarCeratometria();
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                this.loading = 'erro';
            });
    },
    salvarCeratometria() {
        clearTimeout(this._ceratometriaSaveTimer);
        this._ceratometriaSaveTimer = setTimeout(() => {
            this.saveText('bloco-ceratometria', JSON.stringify(this.ceratometria));
        }, 1000);
    },

    gonioscopia: { od: '', oe: '' },
    salvarGonioscopia() {
        clearTimeout(this._gonioscopiaSaveTimer);
        this._gonioscopiaSaveTimer = setTimeout(() => {
            this.saveText('bloco-gonioscopia', JSON.stringify(this.gonioscopia));
        }, 1000);
    },

    esquiascopia: { od: '', oe: '' },
    salvarEsquiascopia() {
        clearTimeout(this._esquiascopiaSaveTimer);
        this._esquiascopiaSaveTimer = setTimeout(() => {
            this.saveText('bloco-esquiascopia', JSON.stringify(this.esquiascopia));
        }, 1000);
    },

    motilidadeOcularExtrinseca: { od: '', oe: '' },
    salvarMotilidadeOcularExtrinseca() {
        clearTimeout(this._motilidadeOcularExtrinsecaSaveTimer);
        this._motilidadeOcularExtrinsecaSaveTimer = setTimeout(() => {
            this.saveText('bloco-motilidade-ocular-extrinseca', JSON.stringify(this.motilidadeOcularExtrinseca));
        }, 1000);
    },

    coverTest: '',
    salvarCoverTest() {
        clearTimeout(this._coverTestSaveTimer);
        this._coverTestSaveTimer = setTimeout(() => {
            this.saveText('bloco-cover-test', JSON.stringify(this.coverTest));
        }, 1000);
    },

    informacoesAdicionais: '',
    salvarInformacoesAdicionais() {
        clearTimeout(this._informacoesAdicionaisSaveTimer);
        this._informacoesAdicionaisSaveTimer = setTimeout(() => {
            this.saveText('bloco-informacoes-adicionais', JSON.stringify(this.informacoesAdicionais));
        }, 1000);
    },

    campoConfrontacao: '',
    salvarCampoConfrontacao() {
        clearTimeout(this._campoConfrontacaoSaveTimer);
        this._campoConfrontacaoSaveTimer = setTimeout(() => {
            this.saveText('bloco-campo-confrontacao', JSON.stringify(this.campoConfrontacao));
        }, 1000);
    },

    testeSensibilidadeMimicaFacial: '',
    salvarTesteSensibilidadeMimicaFacial() {
        clearTimeout(this._testeSensibilidadeMimicaFacialSaveTimer);
        this._testeSensibilidadeMimicaFacialSaveTimer = setTimeout(() => {
            this.saveText('bloco-teste-sensibilidade-mimica-facial', JSON.stringify(this.testeSensibilidadeMimicaFacial));
        }, 1000);
    },

    adicionarIntercorrencia() {
        var conteudo = $('textarea[name="intercorrencias"]').next('.note-editor').find('.note-editable').html() || '';
        var textoSemTags = conteudo.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
        if (!textoSemTags) return;
        this.loading = 'salvando';
        axios.post(`/rpclinica/json/store-prontuario-intercorrencia/${this.Agendamento}`, { conteudo: conteudo })
            .then((res) => {
                toastr['success']('Formulario atualizado com sucesso!');
                this.loading = 'salvo';
                this.prontuario.intercorrencias = res.data.retorno ?? [];
                $('textarea[name="intercorrencias"]').next('.note-editor').find('.note-editable').html('');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                if(err.response.data.notice == true) {
                    this.loading = 'neutro';
                }else{
                    this.loading = 'erro';
                }
            });
    },

    // Confirmação padrão (SweetAlert) antes de excluir; resolve true quando o usuário clica em Sim
    confirmarExclusao(texto) {
        return Swal.fire({
            title: 'Confirmação',
            text: texto,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => !!result.isConfirmed);
    },

    async removerIntercorrencia(id) {
        if (!(await this.confirmarExclusao('Excluir esta intercorrência?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-intercorrencia/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Intercorrência excluída com sucesso!');
                this.prontuario.intercorrencias = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    adicionarDiagnostico() {
        var conteudo = $('textarea[name="hipotese_diagnostica"]').next('.note-editor').find('.note-editable').html() || '';
        var textoSemTags = conteudo.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
        if (!textoSemTags) return;
        this.loading = 'salvando';
        axios.post(`/rpclinica/json/store-prontuario-diagnostico/${this.Agendamento}`, { conteudo: conteudo })
            .then((res) => {
                toastr['success']('Formulario atualizado com sucesso!');
                this.loading = 'salvo';
                this.prontuario.diagnosticos = res.data.retorno ?? [];
                $('textarea[name="hipotese_diagnostica"]').next('.note-editor').find('.note-editable').html('');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                if(err.response.data.notice == true) {
                    this.loading = 'neutro';
                }else{
                    this.loading = 'erro';
                }
            });
    },

    async removerDiagnostico(id) {
        if (!(await this.confirmarExclusao('Excluir esta hipótese diagnóstica?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-diagnostico/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Item excluído com sucesso!');
                this.prontuario.diagnosticos = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    cidBusca: '',
    cidResultados: [],
    cidBuscaAberto: false,
    buscarCid() {
        this.cidBuscaAberto = true;
        clearTimeout(this._cidBuscaTimer);
        this._cidBuscaTimer = setTimeout(() => {
            axios.get(`/rpclinica/json/buscar-cid`, { params: { termo: this.cidBusca } })
                .then((res) => {
                    this.cidResultados = res.data.retorno ?? [];
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                });
        }, 300);
    },
    // Atualiza a lista de CIDs e mantém o CID do atestado acompanhando o predominante
    definirCids(lista) {
        var predominanteAnterior = this.cidPredominante();
        this.prontuario.cids = lista ?? [];
        this.sincronizarCidAtestado(predominanteAnterior);
    },

    // O atestado segue o CID predominante, a menos que o médico tenha escolhido outro CID manualmente
    sincronizarCidAtestado(predominanteAnterior) {
        var af = this.atestados.afastamento;
        var seguiaPredominante = !af.cd_cid || (predominanteAnterior && af.cd_cid === predominanteAnterior.cd_cid);
        if (!seguiaPredominante) return;
        var atual = this.cidPredominante();
        var novoCd = atual ? atual.cd_cid : '';
        if (novoCd === af.cd_cid) return;
        af.cd_cid = novoCd;
        af.ds_cid = atual ? atual.ds_cid : '';
        this.atestadoCidBusca = this._textoCidAtestado();
        if (af.ativo) this.salvarAtestados();
    },

    adicionarCid(item) {
        axios.post(`/rpclinica/json/store-prontuario-cid/${this.Agendamento}`, { cd_cid: item.cd_cid, ds_cid: item.ds_cid })
            .then((res) => {
                toastr['success']('CID adicionado com sucesso!');
                this.definirCids(res.data.retorno);
                this.cidBusca = '';
                this.cidResultados = [];
                this.cidBuscaAberto = false;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },
    tornarPredominanteCid(id) {
        axios.post(`/rpclinica/json/update-prontuario-cid-predominante/${this.Agendamento}/${id}`)
            .then((res) => {
                this.definirCids(res.data.retorno);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },
    removerCid(id) {
        axios.post(`/rpclinica/json/delete-prontuario-cid/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('CID removido com sucesso!');
                this.definirCids(res.data.retorno);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Autorrefração dinâmica / estática
    refracaoLinhas: [
        ['0,25', '0,50', '0,75', '1,00', '1,25'],
        ['1,50', '1,75', '2,00', '2,25', '2,50'],
        ['2,75', '3,00', '3,25', '3,50', '3,75'],
        ['4,00', '4,25', '4,50', '4,75', '5,00']
    ],
    refracaoAberto: null,
    refracaoSinal: {
        'refracao.OD.esferico': '-',
        'refracao.OD.cilindrico': '-',
        'refracao.OD.adicao': '+',
        'refracao.OE.esferico': '-',
        'refracao.OE.cilindrico': '-',
        'refracao.OE.adicao': '+',
        'refracaoEstatica.OD.esferico': '-',
        'refracaoEstatica.OD.cilindrico': '-',
        'refracaoEstatica.OD.adicao': '+',
        'refracaoEstatica.OE.esferico': '-',
        'refracaoEstatica.OE.cilindrico': '-',
        'refracaoEstatica.OE.adicao': '+',
        'refracaoSugestiva.OD.esferico': '-',
        'refracaoSugestiva.OD.cilindrico': '-',
        'refracaoSugestiva.OD.adicao': '+',
        'refracaoSugestiva.OE.esferico': '-',
        'refracaoSugestiva.OE.cilindrico': '-',
        'refracaoSugestiva.OE.adicao': '+',
        'refracaoEstaticaSugestiva.OD.esferico': '-',
        'refracaoEstaticaSugestiva.OD.cilindrico': '-',
        'refracaoEstaticaSugestiva.OD.adicao': '+',
        'refracaoEstaticaSugestiva.OE.esferico': '-',
        'refracaoEstaticaSugestiva.OE.cilindrico': '-',
        'refracaoEstaticaSugestiva.OE.adicao': '+',
        'oculos.OD.esferico': '-',
        'oculos.OD.cilindrico': '-',
        'oculos.OD.adicao': '+',
        'oculos.OD.prisma': '+',
        'oculos.OE.esferico': '-',
        'oculos.OE.cilindrico': '-',
        'oculos.OE.adicao': '+',
        'oculos.OE.prisma': '+',
        'lenteGelatinosa.OD.esferico': '-',
        'lenteGelatinosa.OD.cilindrico': '-',
        'lenteGelatinosa.OD.adicao': '+',
        'lenteGelatinosa.OE.esferico': '-',
        'lenteGelatinosa.OE.cilindrico': '-',
        'lenteGelatinosa.OE.adicao': '+'
    },
    refracao: {
        OD: { esferico: '', cilindrico: '', eixo: '', adicao: '' },
        OE: { esferico: '', cilindrico: '', eixo: '', adicao: '' }
    },
    refracaoEstatica: {
        OD: { esferico: '', cilindrico: '', eixo: '', adicao: '' },
        OE: { esferico: '', cilindrico: '', eixo: '', adicao: '' }
    },
    refracaoSugestiva: {
        OD: { esferico: '', cilindrico: '', eixo: '', dp: '', av: '', adicao: '' },
        OE: { esferico: '', cilindrico: '', eixo: '', dp: '', av: '', adicao: '' }
    },
    refracaoEstaticaSugestiva: {
        OD: { esferico: '', cilindrico: '', eixo: '', dp: '', av: '', adicao: '' },
        OE: { esferico: '', cilindrico: '', eixo: '', dp: '', av: '', adicao: '' }
    },

    definirSinalRefracao(chave, sinal) {
        this.refracaoSinal[chave] = sinal;
        var partes = chave.split('.');
        var alvo = this[partes[0]][partes[1]];
        var atual = alvo[partes[2]];
        if (atual) {
            var numero = Math.abs(parseFloat(atual.replace(',', '.')) || 0);
            alvo[partes[2]] = sinal + numero.toFixed(2).replace('.', ',');
        }
        this.salvarRefracao(partes[0]);
    },

    inverterSinalRefracao(chave) {
        var atual = this.refracaoSinal[chave] || '-';
        this.definirSinalRefracao(chave, atual === '-' ? '+' : '-');
    },

    selecionarRefracao(chave, valor) {
        var partes = chave.split('.');
        var sinal = this.refracaoSinal[chave] || '-';
        this[partes[0]][partes[1]][partes[2]] = sinal + valor;
        this.refracaoAberto = null;
        this.salvarRefracao(partes[0]);
    },

    ajustarRefracao(chave, delta) {
        var partes = chave.split('.');
        var alvo = this[partes[0]][partes[1]];
        var atual = alvo[partes[2]] || '0,00';
        var numero = (parseFloat(atual.replace(',', '.')) || 0) + delta;
        if (numero > 5) numero = 5;
        if (numero < -5) numero = -5;
        var sinal = numero < 0 ? '-' : '+';
        this.refracaoSinal[chave] = sinal;
        alvo[partes[2]] = sinal + Math.abs(numero).toFixed(2).replace('.', ',');
        this.salvarRefracao(partes[0]);
    },

    salvarRefracao(bloco) {
        bloco = bloco || 'refracao';
        // Lentes de contato: gelatinosa e rígida são gravadas juntas no mesmo bloco
        if (bloco === 'lenteGelatinosa' || bloco === 'lenteRigida') {
            this.salvarLentesContato();
            return;
        }
        var timerKey = '_refracaoSaveTimer_' + bloco;
        var blocoIds = {
            refracao: 'bloco-refracao-dinamica',
            refracaoEstatica: 'bloco-refracao-estatica',
            refracaoSugestiva: 'bloco-refracao-dinamica-sugestiva',
            refracaoEstaticaSugestiva: 'bloco-refracao-estatica-sugestiva',
            oculos: 'bloco-receita-oculos'
        };
        clearTimeout(this[timerKey]);
        this[timerKey] = setTimeout(() => {
            this.saveText(blocoIds[bloco], JSON.stringify(this[bloco]));
        }, 1000);
    },

    eixoLinhas: [
        ['5°', '10°', '15°', '20°', '25°', '30°'],
        ['35°', '40°', '45°', '50°', '55°', '60°'],
        ['65°', '70°', '75°', '80°', '85°', '90°'],
        ['95°', '100°', '105°', '110°', '115°', '120°'],
        ['125°', '130°', '135°', '140°', '145°', '150°'],
        ['155°', '160°', '165°', '170°', '175°', '180°']
    ],
    eixoAberto: null,

    selecionarEixo(chave, valor) {
        var partes = chave.split('.');
        this[partes[0]][partes[1]].eixo = valor;
        this.eixoAberto = null;
        this.salvarRefracao(partes[0]);
    },

    ajustarEixo(chave, delta) {
        var partes = chave.split('.');
        var alvo = this[partes[0]][partes[1]];
        var atual = parseInt((alvo.eixo || '0').replace('°', ''), 10) || 0;
        atual += delta;
        if (atual < 0) atual = 0;
        if (atual > 180) atual = 180;
        alvo.eixo = atual + '°';
        this.salvarRefracao(partes[0]);
    },

    dpLinhas: [
        ['3,0', '3,5', '4,0', '4,5'],
        ['5,0', '5,5', '6,0', '6,5'],
        ['7,0', '7,5', '8,0', '8,5'],
        ['9,0', '9,5', '10,0', '10,5']
    ],
    dpAberto: null,

    // chave: "bloco.grupo" (campo dp) ou "bloco.grupo.campo" (ex.: oculos.OD.vertice)
    selecionarDP(chave, valor) {
        var partes = chave.split('.');
        var campo = partes[2] || 'dp';
        this[partes[0]][partes[1]][campo] = valor;
        this.dpAberto = null;
        this.salvarRefracao(partes[0]);
    },

    ajustarDP(chave, delta) {
        var partes = chave.split('.');
        var campo = partes[2] || 'dp';
        var alvo = this[partes[0]][partes[1]];
        var atual = (parseFloat(String(alvo[campo] || '0').replace(',', '.')) || 0) + delta;
        if (atual < 0) atual = 0;
        if (atual > 10.5) atual = 10.5;
        alvo[campo] = atual.toFixed(1).replace('.', ',');
        this.salvarRefracao(partes[0]);
    },

    // Receita de óculos
    oculos: {
        OD: { esferico: '', cilindrico: '', eixo: '', dp: '', adicao: '', vertice: '', prisma: '', base: '' },
        OE: { esferico: '', cilindrico: '', eixo: '', dp: '', adicao: '', vertice: '', prisma: '', base: '' },
        distVertice: false,
        prismaticas: false,
        materiaPrima: '',
        tratamento: [], // multisseleção; gravado no banco separado por vírgula
        tipoLente: '',
        instrucoes: ''
    },
    oculosTratamentoAberto: false,
    oculosBases: ['Baixo', 'Cima', 'Direita', 'Esquerda'],
    oculosMateriasPrimas: ['Resina', 'Policarbonato', 'Alto Índice', 'Trivex'],
    oculosTratamentos: ['Antirreflexo', 'Antirrisco', 'Filtro de luz azul', 'Fotossensível', 'Proteção UV', 'Antiembaçante', 'Antiengordurante', 'Antivírus'],
    oculosTiposLente: ['Para Longe', 'Para Perto', 'Multifocal', 'Multifocal Intermediário/Perto', 'Bifocal', 'Longe e perto separados'],
    // Tabela de referência de adição por faixa etária (presbiopia)
    oculosTabelaAdicao: [
        { idade: '40 a 44 anos', adicao: '+1,00' },
        { idade: '45 a 49 anos', adicao: '+1,50' },
        { idade: '50 a 54 anos', adicao: '+2,00' },
        { idade: '55 a 59 anos', adicao: '+2,50' },
        { idade: '60 anos ou mais', adicao: '+3,00' }
    ],
    oculosTabelaAdicaoAberta: false,

    salvarOculos() {
        this.salvarRefracao('oculos');
    },

    // Tratamento da lente: marca/desmarca uma opção, mantendo a ordem da lista de opções
    alternarOculosTratamento(op) {
        var selecionados = this.oculos.tratamento.includes(op)
            ? this.oculos.tratamento.filter((t) => t !== op)
            : this.oculos.tratamento.concat(op);
        this.oculos.tratamento = this.oculosTratamentos.filter((t) => selecionados.includes(t))
            .concat(selecionados.filter((t) => !this.oculosTratamentos.includes(t)));
        this.salvarOculos();
    },

    onOculosInstrucoesChange(html) {
        this.oculos.instrucoes = html;
        this.salvarOculos();
    },

    // Copia valores da refração (estática/dinâmica) para outro bloco (óculos, lente gelatinosa...)
    copiarRefracaoPara(destino, origem, campos) {
        var fontes = {
            estatica: { dados: this.refracaoEstaticaSugestiva, nome: 'Refração estática' },
            dinamica: { dados: this.refracaoSugestiva, nome: 'Refração dinâmica' }
        };
        var fonte = fontes[origem];
        if (!fonte) {
            toastr['warning']('Nenhuma lensometria registrada neste atendimento.', 'Atenção');
            return;
        }
        var temValor = ['OD', 'OE'].some((g) => campos.some((c) => fonte.dados[g][c]));
        if (!temValor) {
            toastr['warning']('Nenhum valor preenchido em ' + fonte.nome + '.', 'Atenção');
            return;
        }
        ['OD', 'OE'].forEach((g) => {
            campos.forEach((c) => {
                this[destino][g][c] = fonte.dados[g][c] || '';
                if (['esferico', 'cilindrico', 'adicao'].includes(c) && this[destino][g][c]) {
                    this.refracaoSinal[destino + '.' + g + '.' + c] = String(this[destino][g][c]).trim().charAt(0) === '+' ? '+' : '-';
                }
            });
        });
        this.salvarRefracao(destino);
        toastr['success']('Valores copiados de ' + fonte.nome + '.');
    },

    copiarOculosDe(origem) {
        this.copiarRefracaoPara('oculos', origem, ['esferico', 'cilindrico', 'eixo', 'dp', 'adicao']);
    },

    // Lentes de contato
    lentesContato: { gelatinosa: false, rigida: false },
    lenteGelatinosa: {
        OD: { esferico: '', cilindrico: '', eixo: '', adicao: '', av: '' },
        OE: { esferico: '', cilindrico: '', eixo: '', adicao: '', av: '' },
        marca: '',
        orientacao: ''
    },
    lenteRigida: {
        OD: { modelo: '', curva_base: '', diametro: '', grau: '', fabricante: '', av: '' },
        OE: { modelo: '', curva_base: '', diametro: '', grau: '', fabricante: '', av: '' },
        orientacao: ''
    },

    salvarLentesContato() {
        clearTimeout(this._lentesContatoSaveTimer);
        this._lentesContatoSaveTimer = setTimeout(() => {
            this.saveText('bloco-lentes-contato', JSON.stringify({
                gelatinosa: this.lentesContato.gelatinosa,
                rigida: this.lentesContato.rigida,
                lenteGelatinosa: this.lenteGelatinosa,
                lenteRigida: this.lenteRigida
            }));
        }, 1000);
    },

    copiarLenteGelatinosaDe(origem) {
        this.copiarRefracaoPara('lenteGelatinosa', origem, ['esferico', 'cilindrico', 'eixo', 'adicao', 'av']);
    },

    copiarLenteODparaOE(destino) {
        Object.keys(this[destino].OD).forEach((c) => {
            this[destino].OE[c] = this[destino].OD[c];
            if (this.refracaoSinal[destino + '.OD.' + c]) {
                this.refracaoSinal[destino + '.OE.' + c] = this.refracaoSinal[destino + '.OD.' + c];
            }
        });
        this.salvarLentesContato();
    },

    onLenteGelatinosaOrientacaoChange(html) {
        this.lenteGelatinosa.orientacao = html;
        this.salvarLentesContato();
    },

    onLenteRigidaOrientacaoChange(html) {
        this.lenteRigida.orientacao = html;
        this.salvarLentesContato();
    },

    carregarLentesContato(dados) {
        if (!dados) return;
        this.lentesContato.gelatinosa = !!dados.sn_gelatinosa;
        this.lentesContato.rigida = !!dados.sn_rigida;
        ['OD', 'OE'].forEach((g) => {
            var s = g.toLowerCase();
            ['esferico', 'cilindrico', 'eixo', 'adicao', 'av'].forEach((c) => {
                this.lenteGelatinosa[g][c] = dados['gel_' + c + '_' + s] ?? '';
                var v = String(this.lenteGelatinosa[g][c] || '').trim();
                if (v && ['esferico', 'cilindrico', 'adicao'].includes(c)) {
                    this.refracaoSinal['lenteGelatinosa.' + g + '.' + c] = v.charAt(0) === '+' ? '+' : '-';
                }
            });
            ['modelo', 'curva_base', 'diametro', 'grau', 'fabricante', 'av'].forEach((c) => {
                this.lenteRigida[g][c] = dados['rig_' + c + '_' + s] ?? '';
            });
        });
        this.lenteGelatinosa.marca = dados.gel_marca ?? '';
        this.lenteGelatinosa.orientacao = dados.gel_orientacao ?? '';
        this.lenteRigida.orientacao = dados.rig_orientacao ?? '';
        this.$nextTick(() => {
            $('textarea[name="lente_gelatinosa_orientacao"]').next('.note-editor').find('.note-editable').html(this.lenteGelatinosa.orientacao || '');
            $('textarea[name="lente_rigida_orientacao"]').next('.note-editor').find('.note-editable').html(this.lenteRigida.orientacao || '');
        });
    },

    copiarOculosODparaOE() {
        Object.keys(this.oculos.OD).forEach((c) => {
            this.oculos.OE[c] = this.oculos.OD[c];
            if (this.refracaoSinal['oculos.OD.' + c]) {
                this.refracaoSinal['oculos.OE.' + c] = this.refracaoSinal['oculos.OD.' + c];
            }
        });
        this.salvarOculos();
    },

    aplicarAdicaoOculos(valor) {
        this.oculos.OD.adicao = valor;
        this.oculos.OE.adicao = valor;
        this.refracaoSinal['oculos.OD.adicao'] = '+';
        this.refracaoSinal['oculos.OE.adicao'] = '+';
        this.oculosTabelaAdicaoAberta = false;
        this.salvarOculos();
    },

    carregarOculos(dados) {
        if (!dados) return;
        ['OD', 'OE'].forEach((g) => {
            var s = g.toLowerCase();
            ['esferico', 'cilindrico', 'eixo', 'dp', 'adicao', 'vertice', 'prisma', 'base'].forEach((c) => {
                this.oculos[g][c] = dados[c + '_' + s] ?? '';
                var v = String(this.oculos[g][c] || '').trim();
                if (v && ['esferico', 'cilindrico', 'adicao', 'prisma'].includes(c)) {
                    this.refracaoSinal['oculos.' + g + '.' + c] = v.charAt(0) === '+' ? '+' : '-';
                }
            });
        });
        this.oculos.distVertice = !!dados.sn_dist_vertice;
        this.oculos.prismaticas = !!dados.sn_prismaticas;
        this.oculos.materiaPrima = dados.materia_prima ?? '';
        this.oculos.tratamento = String(dados.tratamento ?? '').split(',').map((t) => t.trim()).filter(Boolean);
        this.oculos.tipoLente = dados.tipo_lente ?? '';
        this.oculos.instrucoes = dados.instrucoes ?? '';
        this.$nextTick(() => {
            $('textarea[name="oculos_instrucoes"]').next('.note-editor').find('.note-editable').html(this.oculos.instrucoes || '');
        });
    },

    avAberto: null,

    selecionarAV(chave, valor) {
        var partes = chave.split('.');
        this[partes[0]][partes[1]].av = valor;
        this.avAberto = null;
        this.salvarRefracao(partes[0]);
    },

    // Biomicroscopia
    biomicroscopia: {
        marcarSemAlteracoes: false,
        registroPadrao: false,
        visualizacaoSimplificada: false,
        campos: {
            cilios: { od: '', oe: '' },
            conjuntiva: { od: '', oe: '' },
            cornea: { od: '', oe: '' },
            camaraAnterior: { od: '', oe: '' },
            iris: { od: '', oe: '' },
            pupila: { od: '', oe: '' },
            cristalino: { od: '', oe: '' },
            vitreoAnterior: { od: '', oe: '' },
            fundo: { od: '', oe: '' },
            simplificado: { od: '', oe: '' }
        }
    },

    preencherSemAlteracoes() {
        var campos = this.biomicroscopia.campos;
        Object.keys(campos).forEach((chave) => {
            if (chave === 'simplificado') return;
            campos[chave].od = 'sem alterações';
            campos[chave].oe = 'sem alterações';
        });
        this.salvarBiomicroscopia();
    },

    limparCamposBiomicroscopia() {
        var campos = this.biomicroscopia.campos;
        Object.keys(campos).forEach((chave) => {
            if (chave === 'simplificado') return;
            campos[chave].od = '';
            campos[chave].oe = '';
        });
        this.salvarBiomicroscopia();
    },

    salvarBiomicroscopia() {
        clearTimeout(this._biomicroscopiaSaveTimer);
        this._biomicroscopiaSaveTimer = setTimeout(() => {
            var conteudo = Object.assign({}, this.biomicroscopia.campos, {
                visualizacaoSimplificada: this.biomicroscopia.visualizacaoSimplificada
            });
            this.saveText('bloco-biomicroscopia', JSON.stringify(conteudo));
        }, 1000);
    },

    mapeamentoRetina: {
        marcarSemAlteracoes: false,
        registroPadrao: false,
        visualizacaoSimplificada: false,
        campos: {
            vitreo: { od: '', oe: '' },
            discoOptico: { od: '', oe: '' },
            escavacao: { od: '', oe: '' },
            macula: { od: '', oe: '' },
            vasos: { od: '', oe: '' },
            retina: { od: '', oe: '' },
            hipoteseDiagnostico: { od: '', oe: '' },
            simplificado: { od: '', oe: '' }
        }
    },

    preencherSemAlteracoesMapeamentoRetina() {
        var campos = this.mapeamentoRetina.campos;
        Object.keys(campos).forEach((chave) => {
            if (chave === 'simplificado') return;
            campos[chave].od = 'sem alterações';
            campos[chave].oe = 'sem alterações';
        });
        this.salvarMapeamentoRetina();
    },

    limparCamposMapeamentoRetina() {
        var campos = this.mapeamentoRetina.campos;
        Object.keys(campos).forEach((chave) => {
            if (chave === 'simplificado') return;
            campos[chave].od = '';
            campos[chave].oe = '';
        });
        this.salvarMapeamentoRetina();
    },

    salvarMapeamentoRetina() {
        clearTimeout(this._mapeamentoRetinaSaveTimer);
        this._mapeamentoRetinaSaveTimer = setTimeout(() => {
            var conteudo = Object.assign({}, this.mapeamentoRetina.campos, {
                visualizacaoSimplificada: this.mapeamentoRetina.visualizacaoSimplificada
            });
            this.saveText('bloco-mapeamento-retina', JSON.stringify(conteudo));
        }, 1000);
    },

    reflexos: {
        campos: {
            fotomotorDireto: { od: '', oe: '' },
            consensual: { od: '', oe: '' },
            dpar: { od: '', oe: '' }
        }
    },
    salvarReflexos() {
        clearTimeout(this._reflexosSaveTimer);
        this._reflexosSaveTimer = setTimeout(() => {
            this.saveText('bloco-reflexos', JSON.stringify(this.reflexos.campos));
        }, 1000);
    },

    // Hábitos de vida
    habitosFiltrados() {
        var termo = (this.habitoBusca || '').toLowerCase().trim();
        if (!termo) return this.habitosDisponiveis;
        return this.habitosDisponiveis.filter((item) => item.toLowerCase().indexOf(termo) !== -1);
    },

    habitoExiste() {
        var termo = (this.habitoBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.habitosDisponiveis.some((item) => item.toLowerCase().trim() === termo);
    },

    adicionarHabito() {
        var descricao = (this.habitoBusca || '').trim();
        if (!descricao) return;
        this.habitosDisponiveis.push(descricao);
        this.habitoBusca = descricao;
        this.habitoAberto = false;
    },

    selecionarHabito(item) {
        this.habitoBusca = item;
        this.habitoAberto = false;
    },

    storeHabito() {
        var descricao = (this.habitoBusca || '').trim();
        if (!descricao) return;
        this.loading = 'salvando';
        axios.post(`/rpclinica/json/store-prontuario-habito/${this.Agendamento}`, { habito: descricao })
            .then((res) => {
                toastr['success']('Formulario atualizado com sucesso!');
                this.loading = 'salvo';
                this.prontuario.habitos = res.data.retorno ?? [];
                this.habitoBusca = '';
                this.habitoAberto = false;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                if(err.response.data.notice == true) {
                    this.loading = 'neutro';
                }else{
                    this.loading = 'erro';
                }
            });
    },

    removerHabito(id) {
        axios.post(`/rpclinica/json/delete-prontuario-habito/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Hábito excluído com sucesso!');
                this.prontuario.habitos = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    formatarData(data) {
        if (!data) return '';
        return moment(data).format('DD/MM/YYYY');
    },

    // Antecedentes oftalmológicos
    antecedentesFiltrados() {
        var termo = (this.antecedenteBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.antecedentes;
        return this.tabelas.antecedentes.filter(function(item) {
            return (item.descricao || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    antecedenteExiste() {
        var termo = (this.antecedenteBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.antecedentes.some(function(item) {
            return (item.descricao || '').toLowerCase().trim() === termo;
        });
    },

    selecionarAntecedente(item) {
        this.antecedenteBusca = item.descricao;
        this.antecedenteId = item.id;
        this.antecedenteAberto = false;
    },

    adicionarNovoAntecedente() {
        var descricao = (this.antecedenteBusca || '').trim();
        if (!descricao) return;
        this.saveItem('antecedente', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.antecedentes.push(novoItem);
                this.antecedenteBusca = novoItem.descricao;
                this.antecedenteId = novoItem.id;
            }
            this.antecedenteAberto = false;
        });
    },

    resolverIdAntecedente() {
        var descricao = (this.antecedenteBusca || '').trim();
        if (this.antecedenteId || !descricao) {
            return Promise.resolve();
        }
        var existente = this.tabelas.antecedentes.find((item) => (item.descricao || '').toLowerCase().trim() === descricao.toLowerCase());
        if (existente) {
            this.antecedenteId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('antecedente', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.antecedentes.push(novoItem);
                this.antecedenteId = novoItem.id;
            }
        });
    },

    storeAntecedente() {
        this.loading = 'salvando';
        this.resolverIdAntecedente().then(() => {
            let formEl = document.querySelector('#form-antecedente');
            let form = new FormData(formEl);
            form.set('id_antecedente', this.antecedenteId);
            axios.post(`/rpclinica/json/store-prontuario-antecedente/${this.Agendamento}`, form)
                .then((res) => {
                    toastr['success']('Formulario atualizado com sucesso!');
                    this.loading = 'salvo';
                    this.prontuario.antecedentes = res.data.retorno ?? [];
                    formEl.reset();
                    let situacaoEl = formEl.querySelector('[name="situacao"]');
                    if (situacaoEl) {
                        situacaoEl.value = '';
                        situacaoEl.dispatchEvent(new Event('change'));
                    }
                    this.antecedenteBusca = '';
                    this.antecedenteId = null;
                    this.antecedenteAberto = false;
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                    if(err.response.data.notice == true) {
                        this.loading = 'neutro';
                    }else{
                        this.loading = 'erro';
                    }

                });
        });
    },

    deleteAntecedente(id) {
        axios.post(`/rpclinica/json/delete-prontuario-antecedente/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Antecedente excluído com sucesso!');
                this.prontuario.antecedentes = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
        this.antecedenteAberto = false;
    },

    // Outros medicamentos em uso
    storeOutroMedicamento() {
        var descricao = (this.outroMedicamentoBusca || '').trim();
        if (!descricao) return;
        this.loading = 'salvando';
        axios.post(`/rpclinica/json/store-prontuario-outro-medicamento/${this.Agendamento}`, { descricao: descricao })
            .then((res) => {
                toastr['success']('Formulario atualizado com sucesso!');
                this.loading = 'salvo';
                this.prontuario.outrosMedicamentos = res.data.retorno ?? [];
                this.outroMedicamentoBusca = '';
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                if(err.response.data.notice == true) {
                    this.loading = 'neutro';
                }else{
                    this.loading = 'erro';
                }
            });
    },

    // alergias
    storeAlergia() {
        this.loading = 'salvando';
        let formEl = document.querySelector('#form-alergia');
        let form = new FormData(formEl);
        axios.post(`/rpclinica/json/store-prontuario-alergia/${this.Agendamento}`, form)
            .then((res) => {
                toastr['success']('Formulario atualizado com sucesso!');
                this.loading = 'salvo';
                this.prontuario.alergias = res.data.retorno ?? [];
                formEl.reset();
                this.alergiaBusca = '';
                this.alergiaId = null;
                this.alergiaAberto = false;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                if(err.response.data.notice == true) {
                    this.loading = 'neutro';
                }else{
                    this.loading = 'erro';
                }
            });
    },

    removerAlergia(id) {
        axios.post(`/rpclinica/json/delete-prontuario-alergia/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Alergia excluída com sucesso!');
                this.prontuario.alergias = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    removerOutroMedicamento(id) {
        axios.post(`/rpclinica/json/delete-prontuario-outro-medicamento/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Medicamento excluído com sucesso!');
                this.prontuario.outrosMedicamentos = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    toggleOutroMedicamento(id) {
        axios.post(`/rpclinica/json/toggle-prontuario-outro-medicamento/${this.Agendamento}/${id}`)
            .then((res) => {
                this.prontuario.outrosMedicamentos = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Alergias
    alergiasFiltradas() {
        var termo = (this.alergiaBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.alergias;
        return this.tabelas.alergias.filter(function(item) {
            return (item.descricao || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    alergiaExiste() {
        var termo = (this.alergiaBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.alergias.some(function(item) {
            return (item.descricao || '').toLowerCase().trim() === termo;
        });
    },

    selecionarAlergia(item) {
        this.alergiaBusca = item.descricao;
        this.alergiaId = item.id;
        this.alergiaAberto = false;
    },

    adicionarNovaAlergia() {
        var descricao = (this.alergiaBusca || '').trim();
        if (!descricao) return;
        this.saveItem('alergia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.alergias.push(novoItem);
                this.alergiaBusca = novoItem.descricao;
                this.alergiaId = novoItem.id;
            }
            this.alergiaAberto = false;
        });
    },

    resolverIdAlergia() {
        var descricao = (this.alergiaBusca || '').trim();
        if (this.alergiaId || !descricao) {
            return Promise.resolve();
        }
        var existente = this.tabelas.alergias.find((item) => (item.descricao || '').toLowerCase().trim() === descricao.toLowerCase());
        if (existente) {
            this.alergiaId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('alergia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.alergias.push(novoItem);
                this.alergiaId = novoItem.id;
            }
        });
    },

    // Cirurgias oftalmológicas anteriores
    cirurgiasFiltradas() {
        var termo = (this.cirurgiaBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.cirurgias;
        return this.tabelas.cirurgias.filter(function(item) {
            return (item.descricao || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    cirurgiaExiste() {
        var termo = (this.cirurgiaBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.cirurgias.some(function(item) {
            return (item.descricao || '').toLowerCase().trim() === termo;
        });
    },

    selecionarCirurgia(item) {
        this.cirurgiaBusca = item.descricao;
        this.cirurgiaId = item.id;
        this.cirurgiaAberto = false;
    },

    adicionarNovaCirurgia() {
        var descricao = (this.cirurgiaBusca || '').trim();
        if (!descricao) return;
        this.saveItem('cirurgia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.cirurgias.push(novoItem);
                this.cirurgiaBusca = novoItem.descricao;
                this.cirurgiaId = novoItem.id;
            }
            this.cirurgiaAberto = false;
        });
    },

    resolverIdCirurgia() {
        var descricao = (this.cirurgiaBusca || '').trim();
        if (this.cirurgiaId || !descricao) {
            return Promise.resolve();
        }
        var existente = this.tabelas.cirurgias.find((item) => (item.descricao || '').toLowerCase().trim() === descricao.toLowerCase());
        if (existente) {
            this.cirurgiaId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('cirurgia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.cirurgias.push(novoItem);
                this.cirurgiaId = novoItem.id;
            }
        });
    },

    storeCirurgiaAnterior() {
        this.loading = 'salvando';
        this.resolverIdCirurgia().then(() => {
            let formEl = document.querySelector('#form-cirurgia-anterior');
            let form = new FormData(formEl);
            form.set('id_cirurgia', this.cirurgiaId);
            axios.post(`/rpclinica/json/store-prontuario-cirurgia-anterior/${this.Agendamento}`, form)
                .then((res) => {
                    toastr['success']('Formulario atualizado com sucesso!');
                    this.loading = 'salvo';
                    this.prontuario.cirurgias = res.data.retorno ?? [];
                    formEl.reset();
                    let lateralidadeEl = formEl.querySelector('[name="lateralidade"]');
                    if (lateralidadeEl) {
                        lateralidadeEl.value = '';
                        lateralidadeEl.dispatchEvent(new Event('change'));
                    }
                    this.cirurgiaBusca = '';
                    this.cirurgiaId = null;
                    this.cirurgiaAberto = false;
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                    if(err.response.data.notice == true) {
                        this.loading = 'neutro';
                    }else{
                        this.loading = 'erro';
                    }
                });
        });
    },

    deleteCirurgia(id) {
        axios.post(`/rpclinica/json/delete-prontuario-cirurgia-anterior/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Cirurgia excluída com sucesso!');
                this.prontuario.cirurgias = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
        this.cirurgiaAberto = false;
    },

    // Dados da cirurgia
    dadosCirurgiaFiltradas() {
        var termo = (this.dadosCirurgiaBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.cirurgias;
        return this.tabelas.cirurgias.filter(function(item) {
            return (item.descricao || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    dadosCirurgiaExiste() {
        var termo = (this.dadosCirurgiaBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.cirurgias.some(function(item) {
            return (item.descricao || '').toLowerCase().trim() === termo;
        });
    },

    selecionarDadosCirurgia(item) {
        this.dadosCirurgiaBusca = item.descricao;
        this.dadosCirurgiaId = item.id;
        this.dadosCirurgiaAberto = false;
    },

    adicionarNovaDadosCirurgia() {
        var descricao = (this.dadosCirurgiaBusca || '').trim();
        if (!descricao) return;
        this.saveItem('cirurgia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.cirurgias.push(novoItem);
                this.dadosCirurgiaBusca = novoItem.descricao;
                this.dadosCirurgiaId = novoItem.id;
            }
            this.dadosCirurgiaAberto = false;
        });
    },

    resolverIdDadosCirurgia() {
        var descricao = (this.dadosCirurgiaBusca || '').trim();
        if (this.dadosCirurgiaId || !descricao) {
            return Promise.resolve();
        }
        var existente = this.tabelas.cirurgias.find((item) => (item.descricao || '').toLowerCase().trim() === descricao.toLowerCase());
        if (existente) {
            this.dadosCirurgiaId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('cirurgia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.cirurgias.push(novoItem);
                this.dadosCirurgiaId = novoItem.id;
            }
        });
    },

    limparFormDadosCirurgia() {
        this.dadosCirurgiaBusca = '';
        this.dadosCirurgiaId = null;
        this.dadosCirurgiaAberto = false;
        this.dadosCirurgiaLateralidade = 'ambos';
        this.dadosCirurgiaEditId = null;
    },

    storeDadosCirurgia() {
        this.loading = 'salvando';
        this.resolverIdDadosCirurgia().then(() => {
            if (!this.dadosCirurgiaId) {
                this.loading = 'neutro';
                return;
            }
            var form = new FormData();
            form.set('id_cirurgia', this.dadosCirurgiaId);
            form.set('cirurgia', this.dadosCirurgiaBusca);
            form.set('lateralidade', this.dadosCirurgiaLateralidade);
            var url = this.dadosCirurgiaEditId
                ? `/rpclinica/json/update-prontuario-dados-cirurgia/${this.Agendamento}/${this.dadosCirurgiaEditId}`
                : `/rpclinica/json/store-prontuario-dados-cirurgia/${this.Agendamento}`;
            axios.post(url, form)
                .then((res) => {
                    toastr['success']('Formulario atualizado com sucesso!');
                    this.loading = 'salvo';
                    this.prontuario.dadosCirurgia = res.data.retorno ?? [];
                    this.limparFormDadosCirurgia();
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                    if(err.response.data.notice == true) {
                        this.loading = 'neutro';
                    }else{
                        this.loading = 'erro';
                    }
                });
        });
    },

    editarDadosCirurgia(item) {
        this.dadosCirurgiaEditId = item.id;
        this.dadosCirurgiaBusca = item.cirurgia;
        this.dadosCirurgiaId = item.id_cirurgia;
        this.dadosCirurgiaLateralidade = item.lateralidade || 'ambos';
        this.dadosCirurgiaAberto = false;
    },

    deleteDadosCirurgia(id) {
        axios.post(`/rpclinica/json/delete-prontuario-dados-cirurgia/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Cirurgia excluída com sucesso!');
                this.prontuario.dadosCirurgia = res.data.retorno ?? [];
                if (this.dadosCirurgiaEditId == id) {
                    this.limparFormDadosCirurgia();
                }
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Solicitação de exames
    solicitacaoCirurgiaFiltradas() {
        var termo = (this.solicitacaoCirurgiaBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.cirurgias;
        return this.tabelas.cirurgias.filter(function(item) {
            return (item.descricao || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    solicitacaoCirurgiaExiste() {
        var termo = (this.solicitacaoCirurgiaBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.cirurgias.some(function(item) {
            return (item.descricao || '').toLowerCase().trim() === termo;
        });
    },

    selecionarSolicitacaoCirurgia(item) {
        this.solicitacaoCirurgiaBusca = item.descricao;
        this.solicitacaoCirurgiaId = item.id;
        this.solicitacaoCirurgiaAberto = false;
    },

    adicionarNovaSolicitacaoCirurgia() {
        var descricao = (this.solicitacaoCirurgiaBusca || '').trim();
        if (!descricao) return;
        this.saveItem('cirurgia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.cirurgias.push(novoItem);
                this.solicitacaoCirurgiaBusca = novoItem.descricao;
                this.solicitacaoCirurgiaId = novoItem.id;
            }
            this.solicitacaoCirurgiaAberto = false;
        });
    },

    resolverIdSolicitacaoCirurgia() {
        var descricao = (this.solicitacaoCirurgiaBusca || '').trim();
        if (this.solicitacaoCirurgiaId || !descricao) {
            return Promise.resolve();
        }
        var existente = this.tabelas.cirurgias.find((item) => (item.descricao || '').toLowerCase().trim() === descricao.toLowerCase());
        if (existente) {
            this.solicitacaoCirurgiaId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('cirurgia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.cirurgias.push(novoItem);
                this.solicitacaoCirurgiaId = novoItem.id;
            }
        });
    },

    limparFormSolicitacaoCirurgia() {
        this.solicitacaoCirurgiaBusca = '';
        this.solicitacaoCirurgiaId = null;
        this.solicitacaoCirurgiaAberto = false;
        this.solicitacaoCirurgiaLateralidade = 'ambos';
        this.solicitacaoCirurgiaEditId = null;
        $('textarea[name="solicitacao_cirurgia_comentario"]').next('.note-editor').find('.note-editable').html('');
    },

    storeSolicitacaoCirurgia() {
        this.loading = 'salvando';
        this.resolverIdSolicitacaoCirurgia().then(() => {
            if (!this.solicitacaoCirurgiaId) {
                this.loading = 'neutro';
                return;
            }
            var comentario = $('textarea[name="solicitacao_cirurgia_comentario"]').next('.note-editor').find('.note-editable').html() || '';
            var form = new FormData();
            form.set('id_cirurgia', this.solicitacaoCirurgiaId);
            form.set('cirurgia', this.solicitacaoCirurgiaBusca);
            form.set('lateralidade', this.solicitacaoCirurgiaLateralidade);
            form.set('comentario', comentario);
            var url = this.solicitacaoCirurgiaEditId
                ? `/rpclinica/json/update-prontuario-solicitacao-cirurgia/${this.Agendamento}/${this.solicitacaoCirurgiaEditId}`
                : `/rpclinica/json/store-prontuario-solicitacao-cirurgia/${this.Agendamento}`;
            axios.post(url, form)
                .then((res) => {
                    toastr['success']('Formulario atualizado com sucesso!');
                    this.loading = 'salvo';
                    this.prontuario.solicitacaoCirurgia = res.data.retorno ?? [];
                    this.limparFormSolicitacaoCirurgia();
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                    if(err.response.data.notice == true) {
                        this.loading = 'neutro';
                    }else{
                        this.loading = 'erro';
                    }
                });
        });
    },

    editarSolicitacaoCirurgia(item) {
        this.solicitacaoCirurgiaEditId = item.id;
        this.solicitacaoCirurgiaBusca = item.cirurgia;
        this.solicitacaoCirurgiaId = item.id_cirurgia;
        this.solicitacaoCirurgiaLateralidade = item.lateralidade || 'ambos';
        this.solicitacaoCirurgiaAberto = false;
        this.$nextTick(() => {
            $('textarea[name="solicitacao_cirurgia_comentario"]').next('.note-editor').find('.note-editable').html(item.comentario || '');
        });
    },

    async deleteSolicitacaoCirurgia(id) {
        if (!(await this.confirmarExclusao('Excluir esta solicitação de cirurgia?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-solicitacao-cirurgia/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Item excluído com sucesso!');
                this.prontuario.solicitacaoCirurgia = res.data.retorno ?? [];
                if (this.solicitacaoCirurgiaEditId == id) {
                    this.limparFormSolicitacaoCirurgia();
                }
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    atualizarPaginaSolicitacaoCirurgia(item) {
        axios.post(`/rpclinica/json/update-pagina-prontuario-solicitacao-cirurgia/${this.Agendamento}/${item.id}`, { pagina: item.pagina })
            .then((res) => {
                this.prontuario.solicitacaoCirurgia = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    toggleComentarioSolicitacaoCirurgia(id) {
        this.solicitacaoCirurgiaComentarioAbertoId = (this.solicitacaoCirurgiaComentarioAbertoId == id) ? null : id;
    },

    // Encaminhamento
    encaminhamentoFiltrados() {
        var termo = (this.encaminhamentoBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.especialistas;
        return this.tabelas.especialistas.filter(function(item) {
            return (item.nome || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    encaminhamentoExiste() {
        var termo = (this.encaminhamentoBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.especialistas.some(function(item) {
            return (item.nome || '').toLowerCase().trim() === termo;
        });
    },

    selecionarEncaminhamento(item) {
        this.encaminhamentoBusca = item.nome;
        this.encaminhamentoId = item.id;
        this.encaminhamentoAberto = false;
    },

    adicionarNovoEncaminhamento() {
        var nome = (this.encaminhamentoBusca || '').trim();
        if (!nome) return;
        this.saveItem('especialista', nome).then((novoItem) => {
            if (novoItem) {
                this.tabelas.especialistas.push(novoItem);
                this.encaminhamentoBusca = novoItem.nome;
                this.encaminhamentoId = novoItem.id;
            }
            this.encaminhamentoAberto = false;
        });
    },

    resolverIdEncaminhamento() {
        var nome = (this.encaminhamentoBusca || '').trim();
        if (this.encaminhamentoId || !nome) {
            return Promise.resolve();
        }
        var existente = this.tabelas.especialistas.find((item) => (item.nome || '').toLowerCase().trim() === nome.toLowerCase());
        if (existente) {
            this.encaminhamentoId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('especialista', nome).then((novoItem) => {
            if (novoItem) {
                this.tabelas.especialistas.push(novoItem);
                this.encaminhamentoId = novoItem.id;
            }
        });
    },

    limparFormEncaminhamento() {
        this.encaminhamentoBusca = '';
        this.encaminhamentoId = null;
        this.encaminhamentoData = '';
        this.encaminhamentoAberto = false;
        this.encaminhamentoEditId = null;
        $('textarea[name="encaminhamento_comentario"]').next('.note-editor').find('.note-editable').html('');
    },

    storeEncaminhamento() {
        this.loading = 'salvando';
        this.resolverIdEncaminhamento().then(() => {
            if (!this.encaminhamentoId) {
                this.loading = 'neutro';
                return;
            }
            var comentario = $('textarea[name="encaminhamento_comentario"]').next('.note-editor').find('.note-editable').html() || '';
            var form = new FormData();
            form.set('id_especialista', this.encaminhamentoId);
            form.set('especialista', this.encaminhamentoBusca);
            form.set('data', this.encaminhamentoData || '');
            form.set('comentario', comentario);
            var url = this.encaminhamentoEditId
                ? `/rpclinica/json/update-prontuario-encaminhamento/${this.Agendamento}/${this.encaminhamentoEditId}`
                : `/rpclinica/json/store-prontuario-encaminhamento/${this.Agendamento}`;
            axios.post(url, form)
                .then((res) => {
                    toastr['success']('Formulario atualizado com sucesso!');
                    this.loading = 'salvo';
                    this.prontuario.encaminhamento = res.data.retorno ?? [];
                    this.limparFormEncaminhamento();
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                    if(err.response.data.notice == true) {
                        this.loading = 'neutro';
                    }else{
                        this.loading = 'erro';
                    }
                });
        });
    },

    editarEncaminhamento(item) {
        this.encaminhamentoEditId = item.id;
        this.encaminhamentoBusca = item.especialista;
        this.encaminhamentoId = item.id_especialista;
        this.encaminhamentoData = item.data ? item.data.substring(0, 10) : '';
        this.encaminhamentoAberto = false;
        this.$nextTick(() => {
            $('textarea[name="encaminhamento_comentario"]').next('.note-editor').find('.note-editable').html(item.comentario || '');
        });
    },

    async deleteEncaminhamento(id) {
        if (!(await this.confirmarExclusao('Excluir este encaminhamento?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-encaminhamento/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Item excluído com sucesso!');
                this.prontuario.encaminhamento = res.data.retorno ?? [];
                if (this.encaminhamentoEditId == id) {
                    this.limparFormEncaminhamento();
                }
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    atualizarPaginaEncaminhamento(item) {
        axios.post(`/rpclinica/json/update-pagina-prontuario-encaminhamento/${this.Agendamento}/${item.id}`, { pagina: item.pagina })
            .then((res) => {
                this.prontuario.encaminhamento = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    encaminhamentoComentarioPreview(item) {
        var texto = (item.comentario || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
        return texto;
    },

    // Prescrição medicamentosa
    prescricaoCapitalizar(texto) {
        texto = (texto || '').toLowerCase().trim();
        if (!texto) return '';
        return texto.charAt(0).toUpperCase() + texto.slice(1);
    },

    prepararPrescricoes(lista) {
        return (lista || []).map((item) => {
            item._doseAberto = false;
            item._qtdAberto = false;
            item._freqAberto = false;
            item._duracaoAberto = false;
            item._editandoTitulo = false;
            return item;
        });
    },

    togglePrescricaoEdicaoTitulo(item) {
        if (item._editandoTitulo) {
            this.atualizarPrescricao(item);
        } else {
            item._editandoTitulo = true;
        }
    },

    prescricaoNumeroSugestoes(texto, unidades) {
        var match = (texto || '').match(/^\s*(\d+([.,]\d+)?)/);
        if (!match) return [];
        var numero = match[1];
        return unidades.map(function(u) { return numero + ' ' + u; });
    },

    prescricaoDoseSugestoes(item) {
        return this.prescricaoNumeroSugestoes(item.dose, this.prescricaoDoseUnidades);
    },

    prescricaoQuantidadeSugestoes(item) {
        return this.prescricaoNumeroSugestoes(item.quantidade, this.prescricaoQuantidadeUnidades);
    },

    prescricaoFrequenciasFiltradas(item) {
        var termo = (item.frequencia || '').toLowerCase().trim();
        if (!termo) return this.prescricaoFrequenciasFixas;
        return this.prescricaoFrequenciasFixas.filter(function(op) {
            return op.toLowerCase().indexOf(termo) !== -1;
        });
    },

    prescricaoDuracoesFiltradas(item) {
        var termo = (item.duracao || '').toLowerCase().trim();
        if (!termo) return this.prescricaoDuracoesFixas;
        return this.prescricaoDuracoesFixas.filter(function(op) {
            return op.toLowerCase().indexOf(termo) !== -1;
        });
    },

    selecionarPrescricaoDose(item, valor) {
        item.dose = valor;
        item._doseAberto = false;
        this.atualizarPrescricao(item);
    },

    selecionarPrescricaoQuantidade(item, valor) {
        item.quantidade = valor;
        item._qtdAberto = false;
        this.atualizarPrescricao(item);
    },

    selecionarPrescricaoFrequencia(item, valor) {
        item.frequencia = valor;
        item._freqAberto = false;
        this.atualizarPrescricao(item);
    },

    selecionarPrescricaoDuracao(item, valor) {
        item.duracao = valor;
        item._duracaoAberto = false;
        this.atualizarPrescricao(item);
    },

    abrirModalSalvarProtocolo() {
        if (!this.prontuario.prescricoes.length) {
            toastr['error']('Nenhum medicamento prescrito para salvar no protocolo.', 'Erro');
            return;
        }
        this.protocoloPrescricaoNome = '';
        this.protocoloPrescricaoPrivacidade = 'privado';
        $('.modal-salvar-protocolo-prescricao').modal('show');
    },

    salvarProtocoloPrescricao() {
        var nome = (this.protocoloPrescricaoNome || '').trim();
        if (!nome) {
            toastr['error']('Informe o nome do protocolo.', 'Erro');
            return;
        }
        if (this.protocoloPrescricaoSalvando) return;
        this.protocoloPrescricaoSalvando = true;

        // Garante que alterações pendentes (salvamento com debounce) entrem no protocolo.
        var timers = this._prescricaoUpdateTimers || {};
        var pendentes = this.prontuario.prescricoes
            .filter((item) => timers[item.id])
            .map((item) => {
                clearTimeout(timers[item.id]);
                delete timers[item.id];
                return this.atualizarPrescricao(item);
            });

        Promise.all(pendentes)
            .then(() => axios.post(`/rpclinica/json/store-prontuario-protocolo-prescricao/${this.Agendamento}`, {
                nome: nome,
                privacidade: this.protocoloPrescricaoPrivacidade,
            }))
            .then(() => {
                $('.modal-salvar-protocolo-prescricao').modal('hide');
                toastr['success']('Protocolo salvo com sucesso!');
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao salvar protocolo.', 'Erro');
            })
            .finally(() => {
                this.protocoloPrescricaoSalvando = false;
            });
    },

    abrirModalCarregarProtocolos() {
        this.protocolosBusca = '';
        this.protocolosSelecionados = [];
        this.protocolosLista = [];
        this.protocolosRestantes = 0;
        $('.modal-carregar-protocolos-prescricao').modal('show');
        this.carregarProtocolos(false);
    },

    buscarProtocolosDebounced() {
        clearTimeout(this._protocolosBuscaTimer);
        this._protocolosBuscaTimer = setTimeout(() => this.carregarProtocolos(false), 400);
    },

    carregarProtocolos(maisItens) {
        var offset = maisItens ? this.protocolosLista.length : 0;
        var busca = this.protocolosBusca;
        this.protocolosCarregando = true;
        axios.post('/rpclinica/json/list-prontuario-protocolos-prescricao', { busca: busca, offset: offset })
            .then((res) => {
                // Ignora respostas de buscas antigas
                if (busca !== this.protocolosBusca) return;
                var novos = (res.data.retorno ?? []).map((p) => { p._aberto = false; return p; });
                this.protocolosLista = maisItens ? this.protocolosLista.concat(novos) : novos;
                this.protocolosRestantes = res.data.restantes ?? 0;
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao carregar protocolos.', 'Erro');
            })
            .finally(() => {
                this.protocolosCarregando = false;
            });
    },

    toggleProtocoloSelecionado(protocolo) {
        var idx = this.protocolosSelecionados.indexOf(protocolo.id);
        if (idx === -1) this.protocolosSelecionados.push(protocolo.id);
        else this.protocolosSelecionados.splice(idx, 1);
    },

    aplicarProtocolosSelecionados() {
        if (!this.protocolosSelecionados.length || this.protocolosAplicando) return;
        this.protocolosAplicando = true;
        axios.post(`/rpclinica/json/aplicar-prontuario-protocolos-prescricao/${this.Agendamento}`, {
            protocolos: this.protocolosSelecionados,
        })
            .then((res) => {
                this.prontuario.prescricoes = this.prepararPrescricoes(res.data.retorno ?? []);
                $('.modal-carregar-protocolos-prescricao').modal('hide');
                toastr['success']('Protocolos adicionados à prescrição!');
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao adicionar protocolos.', 'Erro');
            })
            .finally(() => {
                this.protocolosAplicando = false;
            });
    },

    salvarPrescricaoCampoDebounced(item) {
        if (!this._prescricaoUpdateTimers) this._prescricaoUpdateTimers = {};
        clearTimeout(this._prescricaoUpdateTimers[item.id]);
        this._prescricaoUpdateTimers[item.id] = setTimeout(() => {
            this.atualizarPrescricao(item);
        }, 600);
    },

    buscarMedicamentoDigitado() {
        this.prescricaoAberto = true;
        clearTimeout(this._prescricaoSearchTimer);
        var termo = (this.prescricaoBusca || '').trim();
        if (termo.length < 3) {
            this.prescricaoGrupos = [];
            return;
        }
        this._prescricaoSearchTimer = setTimeout(() => {
            this.prescricaoBuscando = true;
            axios.post('/rpclinica/json/buscar-medicamento', { termo: termo })
                .then((res) => {
                    this.prescricaoGrupos = res.data.grupos ?? [];
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                })
                .finally(() => {
                    this.prescricaoBuscando = false;
                });
        }, 400);
    },

    adicionarPrescricaoMolecula(grupo) {
        this.adicionarPrescricao({
            id_medicamento: null,
            titulo: grupo.substancia,
            produto: null,
            laboratorio: null,
            apresentacao: null,
            forma: null,
            oftalmologico: 0,
        });
    },

    adicionarPrescricaoLivre() {
        var titulo = (this.prescricaoBusca || '').trim();
        if (!titulo) return;
        this.adicionarPrescricao({
            id_medicamento: null,
            titulo: titulo,
            produto: null,
            laboratorio: null,
            apresentacao: null,
            forma: null,
            oftalmologico: 0,
            olho: null,
            via: null,
        });
    },

    adicionarPrescricaoItem(item) {
        this.adicionarPrescricao({
            id_medicamento: item.id,
            titulo: item.titulo,
            produto: item.produto,
            laboratorio: item.laboratorio,
            apresentacao: item.apresentacao,
            forma: item.forma,
            oftalmologico: item.oftalmologico ? 1 : 0,
            olho: null,
            via: null,
        });
    },

    adicionarPrescricao(payload) {
        var form = new FormData();
        form.set('id_medicamento', payload.id_medicamento ?? '');
        form.set('titulo', payload.titulo ?? '');
        form.set('produto', payload.produto ?? '');
        form.set('laboratorio', payload.laboratorio ?? '');
        form.set('apresentacao', payload.apresentacao ?? '');
        form.set('forma', payload.forma ?? '');
        form.set('oftalmologico', payload.oftalmologico ?? 0);
        form.set('olho', payload.olho ?? '');
        form.set('via', payload.via ?? '');
        axios.post(`/rpclinica/json/store-prontuario-prescricao/${this.Agendamento}`, form)
            .then((res) => {
                toastr['success']('Medicamento adicionado com sucesso!');
                this.prontuario.prescricoes = this.prepararPrescricoes(res.data.retorno ?? []);
                this.prescricaoBusca = '';
                this.prescricaoGrupos = [];
                this.prescricaoAberto = false;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    atualizarPrescricao(item) {
        return axios.post(`/rpclinica/json/update-prontuario-prescricao/${this.Agendamento}/${item.id}`, {
            titulo: item.titulo,
            olho: item.olho,
            informar_olho: item.informar_olho ? 1 : 0,
            via: item.via,
            dose: item.dose,
            frequencia: item.frequencia,
            duracao: item.duracao,
            quantidade: item.quantidade,
            orientacao_paciente: item.orientacao_paciente,
            antimicrobiano: item.antimicrobiano ? 1 : 0,
            controle_especial: item.controle_especial ? 1 : 0,
        })
            .then(() => {
                // Não substitui a lista: o item local já está atualizado e recriá-lo
                // fecharia os dropdowns (Dose/Frequência/Duração) e perderia o foco.
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    async deletePrescricao(id) {
        if (!(await this.confirmarExclusao('Excluir este medicamento da prescrição?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-prescricao/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Item excluído com sucesso!');
                this.prontuario.prescricoes = this.prepararPrescricoes(res.data.retorno ?? []);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Solicitação de exames
    solicitacaoExameFiltrados() {
        var termo = (this.solicitacaoExameBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.exames;
        return this.tabelas.exames.filter(function(item) {
            return (item.nm_exame || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    selecionarSolicitacaoExame(item) {
        this.solicitacaoExameAberto = false;
        this.solicitacaoExameBusca = '';
        axios.post(`/rpclinica/json/store-prontuario-solicitacao-exame/${this.Agendamento}`, {
            id_exame: item.id,
            exame: item.nm_exame,
        })
            .then((res) => {
                this.prontuario.solicitacaoExames = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    atualizarSolicitacaoExame(item) {
        axios.post(`/rpclinica/json/update-prontuario-solicitacao-exame/${this.Agendamento}/${item.id}`, {
            lateralidade: item.lateralidade,
            comentario: item.comentario,
            pagina: item.pagina,
        })
            .then((res) => {
                this.prontuario.solicitacaoExames = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    salvarComentarioSolicitacaoExame(item) {
        clearTimeout(this._solicitacaoExameComentarioTimer);
        this._solicitacaoExameComentarioTimer = setTimeout(() => {
            this.atualizarSolicitacaoExame(item);
        }, 800);
    },

    removerSolicitacaoExame(id) {
        axios.post(`/rpclinica/json/delete-prontuario-solicitacao-exame/${this.Agendamento}/${id}`)
            .then((res) => {
                this.prontuario.solicitacaoExames = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    limparSolicitacaoExames() {
        if (!confirm('Remover todos os exames desta solicitação?')) return;
        axios.post(`/rpclinica/json/clear-prontuario-solicitacao-exames/${this.Agendamento}`)
            .then((res) => {
                this.prontuario.solicitacaoExames = res.data.retorno ?? [];
                this.solicitacaoExamesBulkPagina = '';
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    aplicarBulkPaginaSolicitacaoExames() {
        if (!this.solicitacaoExamesBulkPagina) return;
        axios.post(`/rpclinica/json/bulk-pagina-prontuario-solicitacao-exames/${this.Agendamento}`, {
            pagina: this.solicitacaoExamesBulkPagina,
        })
            .then((res) => {
                this.prontuario.solicitacaoExames = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    salvarObservacaoSolicitacaoExames() {
        clearTimeout(this._solicitacaoExamesObsTimer);
        this._solicitacaoExamesObsTimer = setTimeout(() => {
            this.saveText('bloco-solicitacao-exames', JSON.stringify(this.solicitacaoExamesObservacao));
        }, 1000);
    },

    // Pacotes de exames
    abrirModalPacotesExames() {
        this.pacotesExamesModalBusca = '';
        this.pacotesExamesSelecionados = [];
        this.pacotesExamesModalView = 'lista';
        $('.modal-pacotes-exames').modal('show');
    },

    pacotesExamesFiltrados() {
        var termo = (this.pacotesExamesModalBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.pacotesExames;
        return this.tabelas.pacotesExames.filter(function(item) {
            return (item.nome || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    toggleSelecaoPacoteExame(id) {
        var idx = this.pacotesExamesSelecionados.indexOf(id);
        if (idx === -1) this.pacotesExamesSelecionados.push(id);
        else this.pacotesExamesSelecionados.splice(idx, 1);
    },

    usarPacotesNaConsulta() {
        if (!this.pacotesExamesSelecionados.length) return;
        axios.post(`/rpclinica/json/aplicar-pacote-prontuario-solicitacao-exames/${this.Agendamento}`, {
            pacote_ids: this.pacotesExamesSelecionados,
        })
            .then((res) => {
                this.prontuario.solicitacaoExames = res.data.retorno ?? [];
                $('.modal-pacotes-exames').modal('hide');
                toastr['success']('Exames do pacote adicionados!');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    excluirPacoteExame(id) {
        if (!confirm('Excluir este pacote?')) return;
        axios.post(`/rpclinica/json/delete-prontuario-pacote-exames/${id}`)
            .then((res) => {
                this.tabelas.pacotesExames = res.data.retorno ?? [];
                this.pacotesExamesSelecionados = this.pacotesExamesSelecionados.filter((pid) => pid != id);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    abrirModalCriarPacoteExame() {
        this.modalPacoteExameModo = 'criar';
        this.modalPacoteExameId = null;
        this.modalPacoteExameNome = '';
        this.modalPacoteExameObservacao = '';
        this.modalPacoteExameItens = [];
        this.modalPacoteExameExameBusca = '';
        this.modalPacoteExameExameAberto = false;
        this.pacotesExamesModalView = 'editor';
    },

    abrirModalEditarPacoteExame(pacote) {
        this.modalPacoteExameModo = 'editar';
        this.modalPacoteExameId = pacote.id;
        this.modalPacoteExameNome = pacote.nome;
        this.modalPacoteExameObservacao = pacote.observacao;
        this.modalPacoteExameItens = (pacote.itens || []).map((item) => ({
            id_exame: item.id_exame,
            exame: item.exame,
            lateralidade: item.lateralidade,
            comentario: item.comentario,
        }));
        this.modalPacoteExameExameBusca = '';
        this.modalPacoteExameExameAberto = false;
        this.pacotesExamesModalView = 'editor';
    },

    modalPacoteExameExameFiltrados() {
        var termo = (this.modalPacoteExameExameBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.exames;
        return this.tabelas.exames.filter(function(item) {
            return (item.nm_exame || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    adicionarExameAoPacote(item) {
        this.modalPacoteExameItens.push({
            id_exame: item.id,
            exame: item.nm_exame,
            lateralidade: 'ambos',
            comentario: '',
        });
        this.modalPacoteExameExameBusca = '';
        this.modalPacoteExameExameAberto = false;
    },

    removerExameDoPacote(index) {
        this.modalPacoteExameItens.splice(index, 1);
    },

    salvarPacoteExame() {
        var nome = (this.modalPacoteExameNome || '').trim();
        if (!nome) {
            toastr['error']('Informe o nome do pacote', 'Erro');
            return;
        }
        if (!this.modalPacoteExameItens.length) {
            toastr['error']('Adicione ao menos um exame', 'Erro');
            return;
        }
        var payload = {
            nome: nome,
            observacao: this.modalPacoteExameObservacao,
            itens: this.modalPacoteExameItens,
        };
        var url = this.modalPacoteExameModo === 'editar'
            ? `/rpclinica/json/update-prontuario-pacote-exames/${this.modalPacoteExameId}`
            : `/rpclinica/json/store-prontuario-pacote-exames`;
        axios.post(url, payload)
            .then((res) => {
                this.tabelas.pacotesExames = res.data.retorno ?? [];
                this.pacotesExamesModalView = 'lista';
                toastr['success']('Pacote salvo com sucesso!');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    fecharModalPacoteExame() {
        this.pacotesExamesModalView = 'lista';
    },

    // Solicitação de tratamento
    prepararTratamentos(lista) {
        return (lista || []).map((t) => {
            t._templateSelecionadoId = t.id_template_tratamento ?? null;
            return t;
        });
    },

    tratamentoFarmacosFiltrados() {
        var termo = (this.tratamentoFarmacoBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.farmacos;
        return this.tabelas.farmacos.filter(function(item) {
            return (item.medicine || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    selecionarTratamentoFarmaco(item) {
        this.tratamentoFarmacoBusca = item.medicine;
        this.tratamentoFarmacoId = item.id;
        this.tratamentoFarmacoAberto = false;
    },

    tratamentoProcedimentosFiltrados() {
        var termo = (this.tratamentoProcedimentoBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.procedimentosOlho;
        return this.tabelas.procedimentosOlho.filter(function(item) {
            return (item.medicine || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    selecionarTratamentoProcedimento(item) {
        this.tratamentoProcedimentoBusca = item.medicine;
        this.tratamentoProcedimentoId = item.id;
        this.tratamentoProcedimentoAberto = false;
    },

    tratamentoParasFiltradas() {
        var termo = (this.tratamentoPara || '').toLowerCase().trim();
        if (!termo) return this.tratamentoParasFixas;
        return this.tratamentoParasFixas.filter((item) => item.toLowerCase().indexOf(termo) !== -1);
    },

    selecionarTratamentoPara(item) {
        this.tratamentoPara = item;
        this.tratamentoParaAberto = false;
    },

    tratamentoIntervalosFiltrados() {
        var termo = (this.tratamentoIntervalo || '').toLowerCase().trim();
        if (!termo) return this.tratamentoIntervalosFixos;
        return this.tratamentoIntervalosFixos.filter((item) => item.toLowerCase().indexOf(termo) !== -1);
    },

    selecionarTratamentoIntervalo(item) {
        this.tratamentoIntervalo = item;
        this.tratamentoIntervaloAberto = false;
    },

    limparFormTratamento() {
        this.tratamentoTipo = '';
        this.tratamentoVia = '';
        this.tratamentoTipoLaser = '';
        this.tratamentoFarmacoBusca = '';
        this.tratamentoFarmacoId = null;
        this.tratamentoFarmacoAberto = false;
        this.tratamentoProcedimentoBusca = '';
        this.tratamentoProcedimentoId = null;
        this.tratamentoProcedimentoAberto = false;
        this.tratamentoPara = '';
        this.tratamentoParaAberto = false;
        this.tratamentoQuantidadeSessoes = 1;
        this.tratamentoIntervalo = '';
        this.tratamentoIntervaloAberto = false;
        this.tratamentoLateralidade = 'ambos';
    },

    storeTratamento() {
        if (!this.tratamentoTipo) return;
        var payload = {
            tipo_tratamento: this.tratamentoTipo,
            tratamento_para: this.tratamentoPara || null,
            intervalo_tipo: this.tratamentoIntervalo || null,
            quantidade_sessoes: this.tratamentoQuantidadeSessoes || 1,
            lateralidade: this.tratamentoLateralidade || null,
            via: this.tratamentoTipo === 'injecao' ? (this.tratamentoVia || null) : null,
            tipo_laser: this.tratamentoTipo === 'laserterapia' ? (this.tratamentoTipoLaser || null) : null,
            id_farmaco: this.tratamentoTipo === 'injecao' ? this.tratamentoFarmacoId : null,
            farmaco: this.tratamentoTipo === 'injecao' ? (this.tratamentoFarmacoBusca || null) : null,
            id_procedimento: this.tratamentoTipo === 'laserterapia' ? this.tratamentoProcedimentoId : null,
            procedimento: this.tratamentoTipo === 'laserterapia' ? (this.tratamentoProcedimentoBusca || null) : null,
        };
        axios.post(`/rpclinica/json/store-prontuario-tratamento/${this.Agendamento}`, payload)
            .then((res) => {
                toastr['success']('Tratamento adicionado com sucesso!');
                this.prontuario.tratamentos = this.prepararTratamentos(res.data.retorno);
                this.limparFormTratamento();
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    toggleEmAndamentoTratamento(tratamento) {
        axios.post(`/rpclinica/json/toggle-em-andamento-prontuario-tratamento/${this.Agendamento}/${tratamento.id}`)
            .then((res) => {
                this.prontuario.tratamentos = this.prepararTratamentos(res.data.retorno);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    deleteTratamento(id) {
        axios.post(`/rpclinica/json/delete-prontuario-tratamento/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Tratamento excluído com sucesso!');
                this.prontuario.tratamentos = this.prepararTratamentos(res.data.retorno);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    tratamentoDoseLabelIntervalo(tratamento, index) {
        if (index === 0) return 'Início do tratamento';
        var texto = tratamento.intervalo_tipo || 'Intervalo';
        return texto + ' após dose ' + index;
    },

    tratamentoDoseEmEdicao(tratamento, dose) {
        return !!this.tratamentoDoseEditando
            && this.tratamentoDoseEditando.tratamentoId == tratamento.id
            && this.tratamentoDoseEditando.doseId == dose.id;
    },

    tratamentoNovaDoseEmEdicao(tratamento) {
        return !!this.tratamentoDoseEditando
            && this.tratamentoDoseEditando.tratamentoId == tratamento.id
            && this.tratamentoDoseEditando.doseId === null;
    },

    iniciarNovaDoseTratamento(tratamento) {
        var doses = tratamento.doses || [];
        var ultima = doses.length ? doses[doses.length - 1] : null;
        this.tratamentoDoseEditando = { tratamentoId: tratamento.id, doseId: null };
        this.tratamentoDoseEditVia = ultima ? (ultima.via || '') : '';
        this.tratamentoDoseEditTipoLaser = ultima ? (ultima.tipo_laser || '') : '';
        this.tratamentoDoseEditFarmacoBusca = ultima ? (ultima.farmaco || '') : '';
        this.tratamentoDoseEditFarmacoId = ultima ? (ultima.id_farmaco || null) : null;
        this.tratamentoDoseEditFarmacoAberto = false;
        this.tratamentoDoseEditProcedimentoBusca = ultima ? (ultima.procedimento || '') : '';
        this.tratamentoDoseEditProcedimentoId = ultima ? (ultima.id_procedimento || null) : null;
        this.tratamentoDoseEditProcedimentoAberto = false;
        this.tratamentoDoseEditLateralidade = ultima ? (ultima.lateralidade || 'ambos') : 'ambos';
        this.tratamentoDoseEditSituacao = 'pendente';
    },

    iniciarEdicaoDoseTratamento(tratamento, dose) {
        this.tratamentoDoseEditando = { tratamentoId: tratamento.id, doseId: dose.id };
        this.tratamentoDoseEditVia = dose.via || '';
        this.tratamentoDoseEditTipoLaser = dose.tipo_laser || '';
        this.tratamentoDoseEditFarmacoBusca = dose.farmaco || '';
        this.tratamentoDoseEditFarmacoId = dose.id_farmaco || null;
        this.tratamentoDoseEditFarmacoAberto = false;
        this.tratamentoDoseEditProcedimentoBusca = dose.procedimento || '';
        this.tratamentoDoseEditProcedimentoId = dose.id_procedimento || null;
        this.tratamentoDoseEditProcedimentoAberto = false;
        this.tratamentoDoseEditLateralidade = dose.lateralidade || 'ambos';
        this.tratamentoDoseEditSituacao = dose.situacao || 'pendente';
    },

    cancelarEdicaoDoseTratamento() {
        this.tratamentoDoseEditando = null;
    },

    tratamentoDoseEditFarmacosFiltrados() {
        var termo = (this.tratamentoDoseEditFarmacoBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.farmacos;
        return this.tabelas.farmacos.filter(function(item) {
            return (item.medicine || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    selecionarTratamentoDoseEditFarmaco(item) {
        this.tratamentoDoseEditFarmacoBusca = item.medicine;
        this.tratamentoDoseEditFarmacoId = item.id;
        this.tratamentoDoseEditFarmacoAberto = false;
    },

    tratamentoDoseEditProcedimentosFiltrados() {
        var termo = (this.tratamentoDoseEditProcedimentoBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.procedimentosOlho;
        return this.tabelas.procedimentosOlho.filter(function(item) {
            return (item.medicine || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    selecionarTratamentoDoseEditProcedimento(item) {
        this.tratamentoDoseEditProcedimentoBusca = item.medicine;
        this.tratamentoDoseEditProcedimentoId = item.id;
        this.tratamentoDoseEditProcedimentoAberto = false;
    },

    confirmarDoseTratamento(tratamento) {
        if (!this.tratamentoDoseEditando) return;
        var payload = {
            via: tratamento.tipo_tratamento === 'injecao' ? (this.tratamentoDoseEditVia || null) : null,
            tipo_laser: tratamento.tipo_tratamento === 'laserterapia' ? (this.tratamentoDoseEditTipoLaser || null) : null,
            id_farmaco: tratamento.tipo_tratamento === 'injecao' ? this.tratamentoDoseEditFarmacoId : null,
            farmaco: tratamento.tipo_tratamento === 'injecao' ? (this.tratamentoDoseEditFarmacoBusca || null) : null,
            id_procedimento: tratamento.tipo_tratamento === 'laserterapia' ? this.tratamentoDoseEditProcedimentoId : null,
            procedimento: tratamento.tipo_tratamento === 'laserterapia' ? (this.tratamentoDoseEditProcedimentoBusca || null) : null,
            lateralidade: this.tratamentoDoseEditLateralidade || null,
            situacao: this.tratamentoDoseEditSituacao || 'pendente',
        };
        var url = this.tratamentoDoseEditando.doseId
            ? `/rpclinica/json/update-dose-prontuario-tratamento/${this.Agendamento}/${this.tratamentoDoseEditando.doseId}`
            : `/rpclinica/json/add-dose-prontuario-tratamento/${this.Agendamento}/${this.tratamentoDoseEditando.tratamentoId}`;
        axios.post(url, payload)
            .then((res) => {
                this.prontuario.tratamentos = this.prepararTratamentos(res.data.retorno);
                this.tratamentoDoseEditando = null;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    removerDoseTratamento(id) {
        axios.post(`/rpclinica/json/delete-dose-prontuario-tratamento/${this.Agendamento}/${id}`)
            .then((res) => {
                this.prontuario.tratamentos = this.prepararTratamentos(res.data.retorno);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    selecionarTemplateTratamento(tratamento) {
        var template = this.tabelas.templatesTratamento.find((t) => t.id == tratamento._templateSelecionadoId);
        var conteudo = template ? (template.conteudo || '') : '';
        var idTemplate = template ? template.id : null;
        tratamento.outras_informacoes = conteudo;
        tratamento.id_template_tratamento = idTemplate;
        axios.post(`/rpclinica/json/update-outras-informacoes-prontuario-tratamento/${this.Agendamento}/${tratamento.id}`, {
            outras_informacoes: conteudo,
            id_template_tratamento: idTemplate,
        })
            .then((res) => {
                this.prontuario.tratamentos = this.prepararTratamentos(res.data.retorno);
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    salvarOutrasInformacoesTratamento(tratamento) {
        if (!this._tratamentoOutrasInfoTimers) this._tratamentoOutrasInfoTimers = {};
        clearTimeout(this._tratamentoOutrasInfoTimers[tratamento.id]);
        this._tratamentoOutrasInfoTimers[tratamento.id] = setTimeout(() => {
            axios.post(`/rpclinica/json/update-outras-informacoes-prontuario-tratamento/${this.Agendamento}/${tratamento.id}`, {
                outras_informacoes: tratamento.outras_informacoes,
                id_template_tratamento: tratamento.id_template_tratamento,
            })
                .then((res) => {
                    this.prontuario.tratamentos = this.prepararTratamentos(res.data.retorno);
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                });
        }, 800);
    },

    abrirModalCriarTemplateTratamento(tratamento) {
        this.modalTemplateTratamentoModo = 'criar';
        this.modalTemplateTratamentoId = null;
        this.modalTemplateTratamentoNome = '';
        this.modalTemplateTratamentoConteudo = '';
        this.modalTemplateTratamentoAlvoId = tratamento.id;
        $('.modal-template-tratamento').modal('show');
    },

    salvarModalTemplateTratamento() {
        var nome = (this.modalTemplateTratamentoNome || '').trim();
        if (!nome) {
            toastr['error']('Informe o nome do modelo', 'Erro');
            return;
        }
        var url = this.modalTemplateTratamentoModo === 'editar'
            ? `/rpclinica/json/update-prontuario-template-tratamento/${this.modalTemplateTratamentoId}`
            : `/rpclinica/json/store-prontuario-template-tratamento`;
        axios.post(url, { nome: nome, conteudo: this.modalTemplateTratamentoConteudo || '' })
            .then((res) => {
                var item = res.data.retorno;
                if (this.modalTemplateTratamentoModo === 'editar') {
                    var idx = this.tabelas.templatesTratamento.findIndex((t) => t.id == item.id);
                    if (idx !== -1) this.tabelas.templatesTratamento.splice(idx, 1, item);
                } else {
                    this.tabelas.templatesTratamento.push(item);
                }
                var tratamento = this.prontuario.tratamentos.find((t) => t.id == this.modalTemplateTratamentoAlvoId);
                if (tratamento) {
                    tratamento._templateSelecionadoId = item.id;
                    this.selecionarTemplateTratamento(tratamento);
                }
                $('.modal-template-tratamento').modal('hide');
                toastr['success']('Modelo salvo com sucesso!');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // APA — Avaliação pré-anestésica
    apaJaAdicionado(nome) {
        var termo = (nome || '').toLowerCase().trim();
        return this.prontuario.apa.some((item) => (item.exame || '').toLowerCase().trim() === termo);
    },

    apaQuickFiltrados() {
        return this.apaQuickList.filter((nome) => !this.apaJaAdicionado(nome));
    },

    apaExamesFiltrados() {
        var termo = (this.apaBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.exames;
        return this.tabelas.exames.filter(function(item) {
            return (item.nm_exame || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    adicionarApa(idExame, exame) {
        if (this.apaJaAdicionado(exame)) return;
        axios.post(`/rpclinica/json/store-prontuario-apa/${this.Agendamento}`, {
            id_exame: idExame ?? null,
            exame: exame,
        })
            .then((res) => {
                this.prontuario.apa = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    selecionarApaExame(item) {
        this.adicionarApa(item.id, item.nm_exame);
        this.apaBusca = '';
        this.apaAberto = false;
    },

    adicionarApaPersonalizado() {
        var nome = (this.apaBusca || '').trim();
        if (!nome) return;
        this.adicionarApa(null, nome);
        this.apaBusca = '';
        this.apaAberto = false;
    },

    removerApa(id) {
        axios.post(`/rpclinica/json/delete-prontuario-apa/${this.Agendamento}/${id}`)
            .then((res) => {
                this.prontuario.apa = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Anestesia
    dadosAnestesiaFiltradas() {
        var termo = (this.dadosAnestesiaBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.anestesias;
        return this.tabelas.anestesias.filter(function(item) {
            return (item.nm_anestesia || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    dadosAnestesiaExiste() {
        var termo = (this.dadosAnestesiaBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.anestesias.some(function(item) {
            return (item.nm_anestesia || '').toLowerCase().trim() === termo;
        });
    },

    selecionarDadosAnestesia(item) {
        this.dadosAnestesiaBusca = item.nm_anestesia;
        this.dadosAnestesiaId = item.id;
        this.dadosAnestesiaAberto = false;
    },

    adicionarNovaDadosAnestesia() {
        var descricao = (this.dadosAnestesiaBusca || '').trim();
        if (!descricao) return;
        this.saveItem('anestesia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.anestesias.push(novoItem);
                this.dadosAnestesiaBusca = novoItem.nm_anestesia;
                this.dadosAnestesiaId = novoItem.id;
            }
            this.dadosAnestesiaAberto = false;
        });
    },

    resolverIdDadosAnestesia() {
        var descricao = (this.dadosAnestesiaBusca || '').trim();
        if (this.dadosAnestesiaId || !descricao) {
            return Promise.resolve();
        }
        var existente = this.tabelas.anestesias.find((item) => (item.nm_anestesia || '').toLowerCase().trim() === descricao.toLowerCase());
        if (existente) {
            this.dadosAnestesiaId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('anestesia', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.anestesias.push(novoItem);
                this.dadosAnestesiaId = novoItem.id;
            }
        });
    },

    limparFormDadosAnestesia() {
        this.dadosAnestesiaBusca = '';
        this.dadosAnestesiaId = null;
        this.dadosAnestesiaAberto = false;
        this.dadosAnestesiaAnestesista = '';
        this.dadosAnestesiaEditId = null;
    },

    storeDadosAnestesia() {
        this.loading = 'salvando';
        this.resolverIdDadosAnestesia().then(() => {
            if (!this.dadosAnestesiaId) {
                this.loading = 'neutro';
                return;
            }
            var form = new FormData();
            form.set('id_anestesia', this.dadosAnestesiaId);
            form.set('anestesia', this.dadosAnestesiaBusca);
            form.set('anestesista', this.dadosAnestesiaAnestesista);
            var url = this.dadosAnestesiaEditId
                ? `/rpclinica/json/update-prontuario-dados-anestesia/${this.Agendamento}/${this.dadosAnestesiaEditId}`
                : `/rpclinica/json/store-prontuario-dados-anestesia/${this.Agendamento}`;
            axios.post(url, form)
                .then((res) => {
                    toastr['success']('Formulario atualizado com sucesso!');
                    this.loading = 'salvo';
                    this.prontuario.dadosAnestesia = res.data.retorno ?? [];
                    this.limparFormDadosAnestesia();
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                    if(err.response.data.notice == true) {
                        this.loading = 'neutro';
                    }else{
                        this.loading = 'erro';
                    }
                });
        });
    },

    editarDadosAnestesia(item) {
        this.dadosAnestesiaEditId = item.id;
        this.dadosAnestesiaBusca = item.anestesia;
        this.dadosAnestesiaId = item.id_anestesia;
        this.dadosAnestesiaAnestesista = item.anestesista || '';
        this.dadosAnestesiaAberto = false;
    },

    deleteDadosAnestesia(id) {
        axios.post(`/rpclinica/json/delete-prontuario-dados-anestesia/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Anestesia excluída com sucesso!');
                this.prontuario.dadosAnestesia = res.data.retorno ?? [];
                if (this.dadosAnestesiaEditId == id) {
                    this.limparFormDadosAnestesia();
                }
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Produtos utilizados
    produtosUtilizadosFiltrados() {
        var termo = (this.produtoUtilizadoBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.produtosOlho;
        return this.tabelas.produtosOlho.filter(function(item) {
            return (item.nm_produto || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    produtoUtilizadoExiste() {
        var termo = (this.produtoUtilizadoBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.produtosOlho.some(function(item) {
            return (item.nm_produto || '').toLowerCase().trim() === termo;
        });
    },

    selecionarProdutoUtilizado(item) {
        this.produtoUtilizadoBusca = item.nm_produto;
        this.produtoUtilizadoId = item.id;
        this.produtoUtilizadoAberto = false;
    },

    adicionarNovoProdutoUtilizado() {
        var descricao = (this.produtoUtilizadoBusca || '').trim();
        if (!descricao) return;
        this.saveItem('produto', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.produtosOlho.push(novoItem);
                this.produtoUtilizadoBusca = novoItem.nm_produto;
                this.produtoUtilizadoId = novoItem.id;
            }
            this.produtoUtilizadoAberto = false;
        });
    },

    limparFormProdutoUtilizado() {
        this.produtoUtilizadoBusca = '';
        this.produtoUtilizadoId = null;
        this.produtoUtilizadoAberto = false;
        this.produtoUtilizadoQuantidade = '';
        this.produtoUtilizadoEditId = null;
    },

    storeProdutoUtilizado() {
        if (!this.produtoUtilizadoId) return;
        this.loading = 'salvando';
        var form = new FormData();
        form.set('id_produto', this.produtoUtilizadoId);
        form.set('produto', this.produtoUtilizadoBusca);
        form.set('quantidade', this.produtoUtilizadoQuantidade);
        var url = this.produtoUtilizadoEditId
            ? `/rpclinica/json/update-prontuario-produto-utilizado/${this.Agendamento}/${this.produtoUtilizadoEditId}`
            : `/rpclinica/json/store-prontuario-produto-utilizado/${this.Agendamento}`;
        axios.post(url, form)
            .then((res) => {
                toastr['success']('Formulario atualizado com sucesso!');
                this.loading = 'salvo';
                this.prontuario.produtosUtilizados = res.data.retorno ?? [];
                this.limparFormProdutoUtilizado();
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                if(err.response.data.notice == true) {
                    this.loading = 'neutro';
                }else{
                    this.loading = 'erro';
                }
            });
    },

    editarProdutoUtilizado(item) {
        this.produtoUtilizadoEditId = item.id;
        this.produtoUtilizadoBusca = item.produto;
        this.produtoUtilizadoId = item.id_produto;
        this.produtoUtilizadoQuantidade = item.quantidade ?? '';
        this.produtoUtilizadoAberto = false;
    },

    async deleteProdutoUtilizado(id) {
        if (!(await this.confirmarExclusao('Excluir este produto utilizado?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-produto-utilizado/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Produto excluído com sucesso!');
                this.prontuario.produtosUtilizados = res.data.retorno ?? [];
                if (this.produtoUtilizadoEditId == id) {
                    this.limparFormProdutoUtilizado();
                }
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Patologia a ser tratada
    patologiaFiltradas() {
        var termo = (this.patologiaBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.antecedentes;
        return this.tabelas.antecedentes.filter(function(item) {
            return (item.descricao || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    patologiaExiste() {
        var termo = (this.patologiaBusca || '').toLowerCase().trim();
        if (!termo) return true;
        return this.tabelas.antecedentes.some(function(item) {
            return (item.descricao || '').toLowerCase().trim() === termo;
        });
    },

    selecionarPatologia(item) {
        this.patologiaBusca = item.descricao;
        this.patologiaId = item.id;
        this.patologiaAberto = false;
    },

    adicionarNovaPatologia() {
        var descricao = (this.patologiaBusca || '').trim();
        if (!descricao) return;
        this.saveItem('antecedente', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.antecedentes.push(novoItem);
                this.patologiaBusca = novoItem.descricao;
                this.patologiaId = novoItem.id;
            }
            this.patologiaAberto = false;
        });
    },

    resolverIdPatologia() {
        var descricao = (this.patologiaBusca || '').trim();
        if (this.patologiaId || !descricao) {
            return Promise.resolve();
        }
        var existente = this.tabelas.antecedentes.find((item) => (item.descricao || '').toLowerCase().trim() === descricao.toLowerCase());
        if (existente) {
            this.patologiaId = existente.id;
            return Promise.resolve();
        }
        return this.saveItem('antecedente', descricao).then((novoItem) => {
            if (novoItem) {
                this.tabelas.antecedentes.push(novoItem);
                this.patologiaId = novoItem.id;
            }
        });
    },

    limparFormPatologia() {
        this.patologiaBusca = '';
        this.patologiaId = null;
        this.patologiaAberto = false;
        this.patologiaLateralidade = 'ambos';
        this.patologiaComentario = '';
        this.patologiaEditId = null;
    },

    storePatologiaTratada() {
        this.loading = 'salvando';
        this.resolverIdPatologia().then(() => {
            if (!this.patologiaId) {
                this.loading = 'neutro';
                return;
            }
            var form = new FormData();
            form.set('id_antecedente', this.patologiaId);
            form.set('patologia', this.patologiaBusca);
            form.set('lateralidade', this.patologiaLateralidade);
            form.set('comentario', this.patologiaComentario);
            var url = this.patologiaEditId
                ? `/rpclinica/json/update-prontuario-patologia-tratada/${this.Agendamento}/${this.patologiaEditId}`
                : `/rpclinica/json/store-prontuario-patologia-tratada/${this.Agendamento}`;
            axios.post(url, form)
                .then((res) => {
                    toastr['success']('Formulario atualizado com sucesso!');
                    this.loading = 'salvo';
                    this.prontuario.patologiaTratada = res.data.retorno ?? [];
                    this.limparFormPatologia();
                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                    if(err.response.data.notice == true) {
                        this.loading = 'neutro';
                    }else{
                        this.loading = 'erro';
                    }
                });
        });
    },

    editarPatologiaTratada(item) {
        this.patologiaEditId = item.id;
        this.patologiaBusca = item.patologia;
        this.patologiaId = item.id_antecedente;
        this.patologiaLateralidade = item.lateralidade || 'ambos';
        this.patologiaComentario = item.comentario || '';
        this.patologiaAberto = false;
    },

    async deletePatologiaTratada(id) {
        if (!(await this.confirmarExclusao('Excluir esta patologia?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-patologia-tratada/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Patologia excluída com sucesso!');
                this.prontuario.patologiaTratada = res.data.retorno ?? [];
                if (this.patologiaEditId == id) {
                    this.limparFormPatologia();
                }
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // Anotação cirúrgica
    // ---------- Retorno ----------
    retornoData: '',
    retornoPeriodos: [
        { label: '1 semana', dias: 7 },
        { label: '1 mês', meses: 1 },
        { label: '3 meses', meses: 3 },
        { label: '6 meses', meses: 6 },
        { label: '1 ano', meses: 12 }
    ],

    // Data (Y-m-d, horário local) a partir de hoje somando o período
    calcularDataRetorno(periodo) {
        var d = new Date();
        d.setHours(0, 0, 0, 0);
        if (periodo.dias) d.setDate(d.getDate() + periodo.dias);
        if (periodo.meses) {
            var dia = d.getDate();
            d.setDate(1);
            d.setMonth(d.getMonth() + periodo.meses);
            // Evita estourar para o mês seguinte (ex.: 31/01 + 1 mês = 28/02)
            var ultimoDia = new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate();
            d.setDate(Math.min(dia, ultimoDia));
        }
        var mm = String(d.getMonth() + 1).padStart(2, '0');
        var dd = String(d.getDate()).padStart(2, '0');
        return d.getFullYear() + '-' + mm + '-' + dd;
    },

    definirRetornoPeriodo(periodo) {
        this.retornoData = this.calcularDataRetorno(periodo);
        this.salvarRetorno();
    },

    salvarRetorno() {
        this.saveText('bloco-retorno', this.retornoData || '');
    },

    // ---------- Atestados / Declarações ----------
    pacienteCpf: '',
    atestadoLocais: ['Curso', 'Escola', 'Faculdade', 'Trabalho'],
    atestados: {
        afastamento: { ativo: false, data: '', cpf: '', periodo: '', cd_cid: '', ds_cid: '', locais: [] },
        comparecimento: { ativo: false, data: '', chegada: '', saida: '' },
        acompanhante: { ativo: false, nome: '', cpf: '' }, // data = comparecimento.data
        maisInformacoes: ''
    },

    _hojeISO() {
        var d = new Date();
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    },

    _horaAtual(offsetMin) {
        var d = new Date(Date.now() + (offsetMin || 0) * 60000);
        return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
    },

    mascaraCpf(valor) {
        var n = String(valor || '').replace(/\D/g, '').slice(0, 11);
        return n.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    },

    cidPredominante() {
        return (this.prontuario.cids || []).find((c) => c.predominante) || (this.prontuario.cids || [])[0] || null;
    },

    // Campo CID do atestado: busca igual ao "Informe o CID" do bloco CID
    atestadoCidBusca: '',
    atestadoCidResultados: [],
    atestadoCidAberto: false,

    _textoCidAtestado() {
        var af = this.atestados.afastamento;
        return af.cd_cid ? af.cd_cid + ' - ' + (af.ds_cid || '') : '';
    },

    // Campo vazio (ou mostrando o CID escolhido): sugere os CIDs do diagnóstico; digitando: busca geral
    atestadoCidMostrandoDiagnostico() {
        var termo = (this.atestadoCidBusca || '').trim();
        return !termo || termo === this._textoCidAtestado();
    },

    atestadoCidSugestoes() {
        if (this.atestadoCidMostrandoDiagnostico()) {
            return (this.prontuario.cids || []).map((c) => ({ cd_cid: c.cd_cid, ds_cid: c.ds_cid, predominante: !!c.predominante }));
        }
        return this.atestadoCidResultados;
    },

    buscarCidAtestado() {
        this.atestadoCidAberto = true;
        clearTimeout(this._atestadoCidBuscaTimer);
        if (this.atestadoCidMostrandoDiagnostico()) { this.atestadoCidResultados = []; return; }
        var termo = this.atestadoCidBusca;
        this._atestadoCidBuscaTimer = setTimeout(() => {
            axios.get(`/rpclinica/json/buscar-cid`, { params: { termo: termo } })
                .then((res) => {
                    if (termo === this.atestadoCidBusca) this.atestadoCidResultados = res.data.retorno ?? [];
                })
                .catch((err) => {
                    toastr['error'](err.response?.data?.message ?? 'Erro ao buscar CID.', 'Erro');
                });
        }, 300);
    },

    // Fecha o dropdown e volta o texto para o CID escolhido (descarta o que foi digitado sem selecionar)
    fecharBuscaCidAtestado() {
        this.atestadoCidAberto = false;
        this.atestadoCidBusca = this._textoCidAtestado();
    },

    selecionarCidAtestado(cid) {
        this.atestados.afastamento.cd_cid = cid ? cid.cd_cid : '';
        this.atestados.afastamento.ds_cid = cid ? cid.ds_cid : '';
        this.atestadoCidBusca = this._textoCidAtestado();
        this.atestadoCidResultados = [];
        this.atestadoCidAberto = false;
        this.salvarAtestados();
    },

    // Ao marcar uma seção, preenche os padrões (data de hoje, CPF, CID predominante, horários)
    toggleAtestado(secao, ativo) {
        var s = this.atestados[secao];
        s.ativo = (ativo === undefined) ? !s.ativo : !!ativo;
        if (s.ativo) {
            if (!s.data) s.data = this._hojeISO();
            if (secao === 'afastamento') {
                if (!s.cpf) s.cpf = this.mascaraCpf(this.pacienteCpf);
                if (!s.cd_cid) {
                    var cid = this.cidPredominante();
                    if (cid) { s.cd_cid = cid.cd_cid; s.ds_cid = cid.ds_cid; this.atestadoCidBusca = this._textoCidAtestado(); }
                }
            }
            if (secao === 'comparecimento' || secao === 'acompanhante') {
                var co = this.atestados.comparecimento;
                if (!co.data) co.data = this._hojeISO();
                if (!co.chegada) co.chegada = this._horaAtual(-60);
                if (!co.saida) co.saida = this._horaAtual(0);
            }
        }
        this.salvarAtestados();
    },

    toggleLocalAfastamento(local) {
        var locais = this.atestados.afastamento.locais;
        var idx = locais.indexOf(local);
        if (idx === -1) locais.push(local); else locais.splice(idx, 1);
        this.salvarAtestados();
    },

    salvarAtestados() {
        clearTimeout(this._atestadosSaveTimer);
        this._atestadosSaveTimer = setTimeout(() => {
            this.saveText('bloco-atestados-declaracoes', JSON.stringify(this.atestados));
        }, 800);
    },

    // ---------- Complemento de glaucoma ----------
    glaucomaMedicamentosOpcoes: [
        'Bimatoprost 0,03% 3ml',
        'Brimonidina tartarato 2 mg/ml',
        'Brinzolamida',
        'Cloridrato de dorzolamida 2%',
        'Latanoprost 0,005% 2,5ml',
        'Timolol 0,5%',
        'Travaprost 0,004% 2,5ml',
    ],
    complementoGlaucoma: {
        medicamentos: [0, 1, 2, 3].map(() => ({ medicamento: '', mes1: '', mes2: '', mes3: '', posologia: '', olho: '' })),
        anamnese: '',
        tratamentoPrevio: null,
        relato: '',
        incapaz: null,
    },

    _linhaGlaucomaVazia() {
        return { medicamento: '', mes1: '', mes2: '', mes3: '', posologia: '', olho: '' };
    },

    salvarComplementoGlaucoma() {
        clearTimeout(this._glaucomaSaveTimer);
        this._glaucomaSaveTimer = setTimeout(() => {
            this.saveText('bloco-complemento-glaucoma', JSON.stringify(this.complementoGlaucoma));
        }, 800);
    },

    // Clicar de novo na opção marcada desmarca a resposta
    definirSimNaoGlaucoma(campo, valor) {
        var cg = this.complementoGlaucoma;
        cg[campo] = cg[campo] === valor ? null : valor;
        if (campo === 'tratamentoPrevio' && cg.tratamentoPrevio !== true) cg.relato = '';
        this.salvarComplementoGlaucoma();
    },

    carregarComplementoGlaucoma(dados) {
        dados = dados || {};
        var salvos = Array.isArray(dados.medicamentos) ? dados.medicamentos : [];
        var linhas = [];
        for (var i = 0; i < 4; i++) {
            linhas.push(Object.assign(this._linhaGlaucomaVazia(), salvos[i] || {}));
            // null vindo do banco vira '' para os inputs/selects
            Object.keys(linhas[i]).forEach((k) => { if (linhas[i][k] == null) linhas[i][k] = ''; });
        }
        this.complementoGlaucoma = {
            medicamentos: linhas,
            anamnese: dados.anamnese || '',
            tratamentoPrevio: dados.sn_tratamento_previo ?? null,
            relato: dados.relato_tratamento || '',
            incapaz: dados.sn_incapaz ?? null,
        };
    },

    carregarAtestados(dados, pacienteCpf) {
        this.pacienteCpf = pacienteCpf || '';
        var hoje = this._hojeISO();
        var af = this.atestados.afastamento, co = this.atestados.comparecimento, ac = this.atestados.acompanhante;
        // Sem registro: datas já vêm com hoje e o CPF do cadastro
        af.data = co.data = hoje;
        af.cpf = this.mascaraCpf(this.pacienteCpf);
        if (!dados) return;
        af.ativo = !!dados.sn_afastamento;
        af.data = dados.afast_data || hoje;
        af.cpf = dados.afast_cpf || this.mascaraCpf(this.pacienteCpf);
        af.periodo = dados.afast_periodo || '';
        af.cd_cid = dados.afast_cd_cid || '';
        af.ds_cid = dados.afast_ds_cid || '';
        this.atestadoCidBusca = this._textoCidAtestado();
        af.locais = Array.isArray(dados.afast_locais) ? dados.afast_locais : [];
        co.ativo = !!dados.sn_comparecimento;
        co.data = dados.comp_data || dados.acomp_data || hoje;
        co.chegada = dados.comp_chegada || '';
        co.saida = dados.comp_saida || '';
        ac.ativo = !!dados.sn_acompanhante;
        ac.nome = dados.acomp_nome || '';
        ac.cpf = dados.acomp_cpf || '';
        this.atestados.maisInformacoes = dados.mais_informacoes || '';
    },

    // ---------- Orientação ao paciente ----------
    orientacaoBusca: '',
    orientacaoAberto: false,
    orientacaoModeloId: null,
    orientacaoEditandoId: null,
    orientacaoSalvando: false,
    orientacaoTemConteudo: false,
    modalOrientacaoModo: 'criar',
    modalOrientacaoId: null,
    modalOrientacaoNome: '',
    modalOrientacaoSalvando: false,

    _orientacaoEditor() {
        return $('textarea[name="orientacao_paciente_comentario"]').next('.note-editor').find('.note-editable');
    },

    _orientacaoModalEditor() {
        return $('textarea[name="modelo_orientacao_paciente"]').next('.note-editor').find('.note-editable');
    },

    _htmlTemTexto(html) {
        return !!(html || '').replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
    },

    // O comentário só é gravado ao clicar em Adicionar; aqui só atualiza o estado do botão
    onOrientacaoComentarioChange(html) {
        this.orientacaoTemConteudo = this._htmlTemTexto(html);
    },

    modeloOrientacaoSelecionado() {
        return this.tabelas.modelosOrientacaoPaciente.find((m) => m.id == this.orientacaoModeloId) || null;
    },

    modelosOrientacaoFiltrados() {
        var termo = (this.orientacaoBusca || '').toLowerCase().trim();
        var lista = this.tabelas.modelosOrientacaoPaciente;
        if (!termo || (this.orientacaoModeloId && this.modeloOrientacaoSelecionado()?.name === this.orientacaoBusca)) return lista;
        return lista.filter((m) => (m.name || '').toLowerCase().indexOf(termo) !== -1);
    },

    selecionarModeloOrientacao(modelo) {
        this.orientacaoModeloId = modelo.id;
        this.orientacaoBusca = modelo.name;
        this.orientacaoAberto = false;
        this._orientacaoEditor().html(modelo.template || '');
        this.orientacaoTemConteudo = this._htmlTemTexto(modelo.template);
    },

    limparFormOrientacao() {
        this.orientacaoBusca = '';
        this.orientacaoModeloId = null;
        this.orientacaoEditandoId = null;
        this.orientacaoTemConteudo = false;
        this._orientacaoEditor().html('');
    },

    adicionarOrientacaoPaciente() {
        var conteudo = this._orientacaoEditor().html() || '';
        if (!this._htmlTemTexto(conteudo) || this.orientacaoSalvando) return;
        var modelo = this.modeloOrientacaoSelecionado();
        var titulo = modelo ? modelo.name : ((this.orientacaoBusca || '').trim() || 'Orientação');
        var url = this.orientacaoEditandoId
            ? `/rpclinica/json/update-prontuario-orientacao-paciente/${this.Agendamento}/${this.orientacaoEditandoId}`
            : `/rpclinica/json/store-prontuario-orientacao-paciente/${this.Agendamento}`;
        this.orientacaoSalvando = true;
        axios.post(url, { titulo: titulo, conteudo: conteudo, id_modelo: modelo ? modelo.id : null })
            .then((res) => {
                this.prontuario.orientacoesPaciente = res.data.retorno ?? [];
                toastr['success'](this.orientacaoEditandoId ? 'Orientação atualizada!' : 'Orientação adicionada!');
                this.limparFormOrientacao();
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao salvar orientação.', 'Erro');
            })
            .finally(() => {
                this.orientacaoSalvando = false;
            });
    },

    editarOrientacaoPaciente(item) {
        this.orientacaoEditandoId = item.id;
        this.orientacaoModeloId = item.id_modelo && this.tabelas.modelosOrientacaoPaciente.some((m) => m.id == item.id_modelo) ? item.id_modelo : null;
        this.orientacaoBusca = item.titulo;
        this._orientacaoEditor().html(item.conteudo || '');
        this.orientacaoTemConteudo = this._htmlTemTexto(item.conteudo);
        document.getElementById('bloco-orientacao-paciente')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    },

    alterarPaginaOrientacao(item) {
        axios.post(`/rpclinica/json/update-prontuario-orientacao-paciente/${this.Agendamento}/${item.id}`, { pagina: item.pagina })
            .then((res) => {
                this.prontuario.orientacoesPaciente = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao alterar página.', 'Erro');
            });
    },

    async removerOrientacaoPaciente(id) {
        if (!(await this.confirmarExclusao('Remover esta orientação ao paciente?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-orientacao-paciente/${this.Agendamento}/${id}`)
            .then((res) => {
                this.prontuario.orientacoesPaciente = res.data.retorno ?? [];
                if (this.orientacaoEditandoId == id) this.limparFormOrientacao();
                toastr['success']('Orientação removida!');
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao remover orientação.', 'Erro');
            });
    },

    abrirModalModeloOrientacao(modo) {
        var modelo = this.modeloOrientacaoSelecionado();
        if (modo === 'editar' && (!modelo || modelo.sistema)) return;
        this.modalOrientacaoModo = modo;
        this.modalOrientacaoId = modo === 'editar' ? modelo.id : null;
        this.modalOrientacaoNome = modo === 'editar' ? modelo.name : '';
        // Ao criar, já sugere o texto que está no comentário
        var texto = modo === 'editar' ? (modelo.template || '') : (this._orientacaoEditor().html() || '');
        $('.modal-modelo-orientacao-paciente').modal('show');
        this._orientacaoModalEditor().html(texto);
    },

    salvarModeloOrientacao() {
        var nome = (this.modalOrientacaoNome || '').trim();
        var template = this._orientacaoModalEditor().html() || '';
        if (!nome) { toastr['error']('Informe o nome do modelo.', 'Erro'); return; }
        if (!this._htmlTemTexto(template)) { toastr['error']('Informe o texto da orientação.', 'Erro'); return; }
        if (this.modalOrientacaoSalvando) return;
        var editar = this.modalOrientacaoModo === 'editar';
        var url = editar
            ? `/rpclinica/json/update-prontuario-modelo-orientacao-paciente/${this.modalOrientacaoId}`
            : `/rpclinica/json/store-prontuario-modelo-orientacao-paciente`;
        this.modalOrientacaoSalvando = true;
        axios.post(url, { name: nome, template: template })
            .then((res) => {
                var item = res.data.retorno;
                var lista = this.tabelas.modelosOrientacaoPaciente.filter((m) => m.id != item.id);
                lista.push(item);
                lista.sort((a, b) => (a.name || '').localeCompare(b.name || '', 'pt-BR'));
                this.tabelas.modelosOrientacaoPaciente = lista;
                this.selecionarModeloOrientacao(item);
                $('.modal-modelo-orientacao-paciente').modal('hide');
                toastr['success'](editar ? 'Modelo atualizado!' : 'Modelo criado!');
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao salvar modelo.', 'Erro');
            })
            .finally(() => {
                this.modalOrientacaoSalvando = false;
            });
    },

    async excluirModeloOrientacao() {
        var modelo = this.modeloOrientacaoSelecionado();
        if (!modelo || modelo.sistema) return;
        if (!(await this.confirmarExclusao('Excluir o modelo "' + modelo.name + '" da biblioteca?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-modelo-orientacao-paciente/${modelo.id}`)
            .then(() => {
                this.tabelas.modelosOrientacaoPaciente = this.tabelas.modelosOrientacaoPaciente.filter((m) => m.id != modelo.id);
                this.orientacaoModeloId = null;
                this.orientacaoBusca = '';
                toastr['success']('Modelo excluído!');
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao excluir modelo.', 'Erro');
            });
    },

    // ---------- Laudos ----------
    laudoBusca: '',
    laudoAberto: false,
    laudoModeloId: null,
    laudoEditandoId: null,
    laudoSalvando: false,
    laudoTemConteudo: false,
    laudoObservacao: '',
    laudoExibirNome: false,
    modalLaudoModo: 'criar',
    modalLaudoId: null,
    modalLaudoNome: '',
    modalLaudoSalvando: false,

    _laudoEditor() {
        return $('textarea[name="laudo_descricao"]').next('.note-editor').find('.note-editable');
    },

    _laudoModalEditor() {
        return $('textarea[name="modelo_laudo"]').next('.note-editor').find('.note-editable');
    },

    // A descrição só é gravada ao clicar em Adicionar; aqui só atualiza o estado do botão
    onLaudoDescricaoChange(html) {
        this.laudoTemConteudo = this._htmlTemTexto(html);
    },

    modeloLaudoSelecionado() {
        return this.tabelas.modelosLaudo.find((m) => m.id == this.laudoModeloId) || null;
    },

    modelosLaudoFiltrados() {
        var termo = (this.laudoBusca || '').toLowerCase().trim();
        var lista = this.tabelas.modelosLaudo;
        if (!termo || (this.laudoModeloId && this.modeloLaudoSelecionado()?.nm_laudo === this.laudoBusca)) return lista;
        return lista.filter((m) => (m.nm_laudo || '').toLowerCase().indexOf(termo) !== -1);
    },

    selecionarModeloLaudo(modelo) {
        this.laudoModeloId = modelo.id;
        this.laudoBusca = modelo.nm_laudo;
        this.laudoAberto = false;
        this._laudoEditor().html(modelo.template || '');
        this.laudoTemConteudo = this._htmlTemTexto(modelo.template);
    },

    limparFormLaudo() {
        this.laudoBusca = '';
        this.laudoModeloId = null;
        this.laudoEditandoId = null;
        this.laudoTemConteudo = false;
        this.laudoObservacao = '';
        this.laudoExibirNome = false;
        this._laudoEditor().html('');
    },

    adicionarLaudo() {
        var conteudo = this._laudoEditor().html() || '';
        if (!this._htmlTemTexto(conteudo) || this.laudoSalvando) return;
        var modelo = this.modeloLaudoSelecionado();
        var editando = this.laudoEditandoId;
        var titulo = modelo ? modelo.nm_laudo : ((this.laudoBusca || '').trim() || 'Laudo');
        var url = editando
            ? `/rpclinica/json/update-prontuario-laudo/${this.Agendamento}/${editando}`
            : `/rpclinica/json/store-prontuario-laudo/${this.Agendamento}`;
        this.laudoSalvando = true;
        axios.post(url, {
            titulo: titulo,
            conteudo: conteudo,
            observacao: this.laudoObservacao,
            sn_exibir_nome: this.laudoExibirNome ? 1 : 0,
            id_modelo: modelo ? modelo.id : null,
        })
            .then((res) => {
                this.prontuario.laudos = res.data.retorno ?? [];
                toastr['success'](editando ? 'Laudo atualizado!' : 'Laudo adicionado!');
                this.limparFormLaudo();
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao salvar laudo.', 'Erro');
            })
            .finally(() => {
                this.laudoSalvando = false;
            });
    },

    editarLaudo(item) {
        this.laudoEditandoId = item.id;
        this.laudoModeloId = item.id_modelo && this.tabelas.modelosLaudo.some((m) => m.id == item.id_modelo) ? item.id_modelo : null;
        this.laudoBusca = item.titulo;
        this.laudoObservacao = item.observacao || '';
        this.laudoExibirNome = !!item.sn_exibir_nome;
        this._laudoEditor().html(item.conteudo || '');
        this.laudoTemConteudo = this._htmlTemTexto(item.conteudo);
        document.getElementById('bloco-laudos')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    },

    removerLaudo(id) {
        Swal.fire({
            title: 'Confirmação',
            text: 'Remover este laudo do atendimento?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (!result.isConfirmed) return;
            axios.post(`/rpclinica/json/delete-prontuario-laudo/${this.Agendamento}/${id}`)
                .then((res) => {
                    this.prontuario.laudos = res.data.retorno ?? [];
                    if (this.laudoEditandoId == id) this.limparFormLaudo();
                    toastr['success']('Laudo removido!');
                })
                .catch((err) => {
                    toastr['error'](err.response?.data?.message ?? 'Erro ao remover laudo.', 'Erro');
                });
        });
    },

    abrirModalModeloLaudo(modo) {
        var modelo = this.modeloLaudoSelecionado();
        if (modo === 'editar' && !modelo) return;
        this.modalLaudoModo = modo;
        this.modalLaudoId = modo === 'editar' ? modelo.id : null;
        this.modalLaudoNome = modo === 'editar' ? modelo.nm_laudo : '';
        // Ao criar, já sugere o texto que está na descrição
        var texto = modo === 'editar' ? (modelo.template || '') : (this._laudoEditor().html() || '');
        $('.modal-modelo-laudo').modal('show');
        this._laudoModalEditor().html(texto);
    },

    salvarModeloLaudo() {
        var nome = (this.modalLaudoNome || '').trim();
        var template = this._laudoModalEditor().html() || '';
        if (!nome) { toastr['error']('Informe o nome do modelo.', 'Erro'); return; }
        if (!this._htmlTemTexto(template)) { toastr['error']('Informe o texto do laudo.', 'Erro'); return; }
        if (this.modalLaudoSalvando) return;
        var editar = this.modalLaudoModo === 'editar';
        var url = editar
            ? `/rpclinica/json/update-prontuario-modelo-laudo/${this.modalLaudoId}`
            : `/rpclinica/json/store-prontuario-modelo-laudo`;
        this.modalLaudoSalvando = true;
        axios.post(url, { nm_laudo: nome, template: template })
            .then((res) => {
                var item = res.data.retorno;
                var lista = this.tabelas.modelosLaudo.filter((m) => m.id != item.id);
                lista.push(item);
                lista.sort((a, b) => (a.nm_laudo || '').localeCompare(b.nm_laudo || '', 'pt-BR'));
                this.tabelas.modelosLaudo = lista;
                this.selecionarModeloLaudo(item);
                $('.modal-modelo-laudo').modal('hide');
                toastr['success'](editar ? 'Modelo atualizado!' : 'Modelo criado!');
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao salvar modelo.', 'Erro');
            })
            .finally(() => {
                this.modalLaudoSalvando = false;
            });
    },

    async excluirModeloLaudo() {
        var modelo = this.modeloLaudoSelecionado();
        if (!modelo) return;
        if (!(await this.confirmarExclusao('Excluir o modelo "' + modelo.nm_laudo + '" da biblioteca?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-modelo-laudo/${modelo.id}`)
            .then(() => {
                this.tabelas.modelosLaudo = this.tabelas.modelosLaudo.filter((m) => m.id != modelo.id);
                this.laudoModeloId = null;
                this.laudoBusca = '';
                toastr['success']('Modelo excluído!');
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Erro ao excluir modelo.', 'Erro');
            });
    },

    templatesAnotacaoCirurgicaFiltrados() {
        var termo = (this.anotacaoCirurgicaModeloBusca || '').toLowerCase().trim();
        if (!termo) return this.tabelas.templatesAnotacaoCirurgica;
        return this.tabelas.templatesAnotacaoCirurgica.filter(function(item) {
            return (item.name || '').toLowerCase().indexOf(termo) !== -1;
        });
    },

    selecionarTemplateAnotacaoCirurgica(item) {
        this.anotacaoCirurgicaModeloBusca = item.name;
        this.anotacaoCirurgicaModeloId = item.id;
        this.anotacaoCirurgicaModeloAberto = false;
        $('textarea[name="anotacao_cirurgica"]').next('.note-editor').find('.note-editable').html(item.template || '');
    },

    adicionarAnotacaoCirurgica() {
        var conteudo = $('textarea[name="anotacao_cirurgica"]').next('.note-editor').find('.note-editable').html() || '';
        var textoSemTags = conteudo.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
        if (!textoSemTags) return;
        this.loading = 'salvando';
        axios.post(`/rpclinica/json/store-prontuario-anotacao-cirurgica/${this.Agendamento}`, { conteudo: conteudo })
            .then((res) => {
                toastr['success']('Formulario atualizado com sucesso!');
                this.loading = 'salvo';
                this.prontuario.anotacaoCirurgica = res.data.retorno ?? [];
                this.anotacaoCirurgicaModeloBusca = '';
                this.anotacaoCirurgicaModeloId = null;
                $('textarea[name="anotacao_cirurgica"]').next('.note-editor').find('.note-editable').html('');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
                if(err.response.data.notice == true) {
                    this.loading = 'neutro';
                }else{
                    this.loading = 'erro';
                }
            });
    },

    async removerAnotacaoCirurgica(id) {
        if (!(await this.confirmarExclusao('Excluir esta anotação cirúrgica?'))) return;
        axios.post(`/rpclinica/json/delete-prontuario-anotacao-cirurgica/${this.Agendamento}/${id}`)
            .then((res) => {
                toastr['success']('Anotação excluída com sucesso!');
                this.prontuario.anotacaoCirurgica = res.data.retorno ?? [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    abrirModalCriarTemplate() {
        this.modalTemplateCirurModo = 'criar';
        this.modalTemplateCirurId = null;
        this.modalTemplateCirurNome = '';
        this.modalTemplateCirurAberto = true;
        $('.modal-template-anotacao-cirurgica').modal('show');
        $('.modal-backdrop').css('z-index', 99998);
        $('textarea[name="modelo_anotacao_cirurgica"]').next('.note-editor').find('.note-editable').html('');
    },

    abrirModalEditarTemplate() {
        var template = this.tabelas.templatesAnotacaoCirurgica.find((item) => item.id == this.anotacaoCirurgicaModeloId);
        if (!template) return;
        this.modalTemplateCirurModo = 'editar';
        this.modalTemplateCirurId = template.id;
        this.modalTemplateCirurNome = template.name;
        this.modalTemplateCirurAberto = true;
        $('.modal-template-anotacao-cirurgica').modal('show');
        $('.modal-backdrop').css('z-index', 99998);
        $('textarea[name="modelo_anotacao_cirurgica"]').next('.note-editor').find('.note-editable').html(template.template || '');
    },

    salvarModalTemplate() {
        var nome = (this.modalTemplateCirurNome || '').trim();
        if (!nome) {
            toastr['error']('Informe o nome do modelo', 'Erro');
            return;
        }
        var conteudo = $('textarea[name="modelo_anotacao_cirurgica"]').next('.note-editor').find('.note-editable').html() || '';
        var url = this.modalTemplateCirurModo === 'editar'
            ? `/rpclinica/json/update-prontuario-template-anotacao-cirurgica/${this.modalTemplateCirurId}`
            : `/rpclinica/json/store-prontuario-template-anotacao-cirurgica`;
        axios.post(url, { name: nome, template: conteudo })
            .then((res) => {
                var item = res.data.retorno;
                if (this.modalTemplateCirurModo === 'editar') {
                    var idx = this.tabelas.templatesAnotacaoCirurgica.findIndex((t) => t.id == item.id);
                    if (idx !== -1) this.tabelas.templatesAnotacaoCirurgica.splice(idx, 1, item);
                } else {
                    this.tabelas.templatesAnotacaoCirurgica.push(item);
                }
                this.anotacaoCirurgicaModeloId = item.id;
                this.anotacaoCirurgicaModeloBusca = item.name;
                $('textarea[name="anotacao_cirurgica"]').next('.note-editor').find('.note-editable').html(item.template || '');
                $('.modal-template-anotacao-cirurgica').modal('hide');
                this.modalTemplateCirurAberto = false;
                toastr['success']('Modelo salvo com sucesso!');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    excluirTemplateSelecionado() {
        if (!this.anotacaoCirurgicaModeloId) return;
        var id = this.anotacaoCirurgicaModeloId;
        axios.post(`/rpclinica/json/delete-prontuario-template-anotacao-cirurgica/${id}`)
            .then(() => {
                toastr['success']('Modelo excluído com sucesso!');
                this.tabelas.templatesAnotacaoCirurgica = this.tabelas.templatesAnotacaoCirurgica.filter((t) => t.id != id);
                this.anotacaoCirurgicaModeloId = null;
                this.anotacaoCirurgicaModeloBusca = '';
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });
    },

    // ---------- Perfil de consulta (select da barra lateral) ----------

    // O perfil escolhido tem itens? Sem itens (ou sem perfil), nenhum bloco é escondido.
    get temPerfil() {
        return this.menu_prontuario.some((grupo) => (grupo.itens ?? []).some((subitem) => subitem.itens_perfil && subitem.itens_perfil.id_menu_item));
    },

    // Bloco visível: está no perfil escolhido ou já foi preenchido neste atendimento (subitem.preenchido, do backend)
    itemVisivelNoPerfil(subitem) {
        return !this.temPerfil || !!(subitem.itens_perfil && subitem.itens_perfil.id_menu_item) || !!subitem.preenchido;
    },

    // Troca no select: o select volta ao perfil atual até o usuário confirmar no modal "Trocar o tipo de consulta?"
    pedirTrocaPerfil() {
        if (String(this.perfilSelecionado) === String(this.perfilAplicado)) return;
        this.perfilPendente = this.perfilSelecionado;
        this.perfilSelecionado = this.perfilAplicado;
        $('#modal-trocar-perfil').modal('show');
    },

    confirmarTrocaPerfil() {
        this.perfilSelecionado = this.perfilPendente;
        this.perfilPendente = '';
        this.aplicarPerfilSelecionado();
        $('#modal-trocar-perfil').modal('hide');
    },

    // Troca de perfil: marca em cada item do menu se ele faz parte do perfil e mostra/esconde os blocos
    aplicarPerfilSelecionado() {
        this.perfilAplicado = this.perfilSelecionado;
        const perfil = this.tabelas.perfilPersonalizado
            .find((p) => String(p.cd_pronturario_perfil) === String(this.perfilSelecionado));
        const itensPerfil = new Set((perfil?.itens ?? []).map((item) => String(item.id_menu_item)));
        this.menu_prontuario.forEach((grupo) => (grupo.itens ?? []).forEach((subitem) => {
            subitem.itens_perfil = itensPerfil.has(String(subitem.id)) ? { id_menu_item: subitem.id } : null;
        }));
        // data-target do item do menu => bloco visível? (calculado aqui, sem esperar o Alpine atualizar o DOM)
        const visiveis = {};
        this.menu_prontuario.forEach((grupo) => (grupo.itens ?? []).forEach((subitem) => {
            visiveis[subitem.div_id] = this.itemVisivelNoPerfil(subitem);
        }));
        this.$nextTick(() => {
            if (window.prontuarioAplicarPerfilMenu) window.prontuarioAplicarPerfilMenu(visiveis);
        });
    },

    carregar() {
        var inicioCarregamento = Date.now();
        axios.get(`/rpclinica/json/json-prontuario-eletronico/${this.Agendamento}`)
            .then((res) => {
                this.historicoGeral = res.data.historico ?? [];
                this.tabelas.perfilPersonalizado = res.data.perfil_personalizado ?? [];
                // Seleciona o perfil padrão (sn_padrao = 'S') depois que as opções do select forem criadas
                const perfilPadrao = this.tabelas.perfilPersonalizado.find((perfil) => perfil.sn_padrao == 'S')
                    ?? this.tabelas.perfilPersonalizado[0];
                this.$nextTick(() => {
                    this.perfilSelecionado = perfilPadrao ? String(perfilPadrao.cd_pronturario_perfil) : '';
                    this.aplicarPerfilSelecionado();
                });
                this.tabelas.antecedentes = res.data.antecedentes ?? [];
                this.tabelas.cirurgias = res.data.cirurgias ?? [];
                this.tabelas.anestesias = res.data.anestesias ?? [];
                this.tabelas.produtosOlho = res.data.produtos_olho ?? [];
                this.tabelas.templatesAnotacaoCirurgica = res.data.templates_anotacao_cirurgica ?? [];
                this.tabelas.modelosOrientacaoPaciente = res.data.modelos_orientacao_paciente ?? [];
                this.prontuario.orientacoesPaciente = res.data.orientacoes_paciente ?? [];
                this.tabelas.modelosLaudo = res.data.modelos_laudo ?? [];
                this.prontuario.laudos = res.data.laudos ?? [];
                $('textarea[name="mais_informacoes"]').next('.note-editor').find('.note-editable').html(res.data.mais_informacoes || '');
                this.retornoData = res.data.retorno_data || '';
                this.carregarAtestados(res.data.atestados ?? null, res.data.paciente_cpf ?? '');
                this.carregarComplementoGlaucoma(res.data.complemento_glaucoma ?? null);
                this.tabelas.alergias = res.data.alergias ?? [];
                this.tabelas.aparelhoOlho = res.data.aparelho_olho ?? [];
                this.tabelas.aparelhoCeratometria = res.data.aparelho_ceratometria ?? [];
                this.prontuario.antecedentes = res.data.prontuario_antecedentes ?? [];
                this.prontuario.cirurgias = res.data.cirurgias_anteriores ?? [];
                this.prontuario.dadosCirurgia = res.data.dados_cirurgia ?? [];
                this.prontuario.solicitacaoCirurgia = res.data.solicitacao_cirurgia ?? [];
                this.tabelas.exames = res.data.exames_oftalmo ?? [];
                this.tabelas.pacotesExames = res.data.pacotes_exames ?? [];
                this.prontuario.solicitacaoExames = res.data.solicitacao_exames ?? [];
                this.tabelas.farmacos = res.data.farmacos ?? [];
                this.tabelas.procedimentosOlho = res.data.procedimentos_olhos ?? [];
                this.tabelas.templatesTratamento = res.data.templates_tratamento ?? [];
                this.prontuario.tratamentos = this.prepararTratamentos(res.data.tratamentos ?? []);
                this.prontuario.apa = res.data.apa ?? [];
                this.tabelas.especialistas = res.data.especialistas ?? [];
                this.prontuario.encaminhamento = res.data.encaminhamentos ?? [];
                this.prontuario.prescricoes = this.prepararPrescricoes(res.data.prescricoes ?? []);
                this.prontuario.dadosAnestesia = res.data.dados_anestesia ?? [];
                this.prontuario.produtosUtilizados = res.data.produtos_utilizados ?? [];
                this.prontuario.anotacaoCirurgica = res.data.anotacoes_cirurgicas ?? [];
                this.prontuario.intercorrencias = res.data.intercorrencias ?? [];
                this.prontuario.diagnosticos = res.data.diagnosticos ?? [];
                // Depois de carregarAtestados: preenche o CID do atestado com o predominante, se estiver vazio
                this.definirCids(res.data.cids);
                this.prontuario.patologiaTratada = res.data.patologia_tratada ?? [];
                this.prontuario.habitos = res.data.habitos ?? [];
                this.prontuario.outrosMedicamentos = res.data.outros_medicamentos ?? [];
                this.prontuario.alergias = res.data.prontuario_alergias ?? [];
                this.prontuario.pressaoIntraocular = res.data.pressao_intraocular ?? [];
                this.prontuario.curvasTensionais = res.data.curvas_tensionais ?? [];
                this.prontuario.reflexos = res.data.reflexos ?? [];
                this.prontuario.descricao = res.data.descricao ?? [];
                this.prontuario.biomicroscopia = res.data.biomicroscopia ?? [];
                this.prontuario.mapeamentoRetina = res.data.mapeamento_retina ?? [];
                this.prontuario.tonometria = res.data.tonometria ?? [];
                this.prontuario.refracoes = res.data.refracoes ?? [];
                this.carregarOculos(res.data.receita_oculos ?? null);
                this.carregarLentesContato(res.data.lentes_contato ?? null);
                this.prontuario.biometria = res.data.biometria ?? [];
                this.prontuario.campoVisual = res.data.campo_visual ?? [];
                this.prontuario.octMacula = res.data.oct_macula ?? [];
                this.prontuario.topografia = res.data.topografia ?? [];
                this.prontuario.tomografiaGalilei = res.data.tomografia_galilei ?? [];
                this.prontuario.ceratometria = res.data.ceratometria ?? [];

                if (this.prontuario.biomicroscopia.length) {
                    var biomicroscopia = this.prontuario.biomicroscopia[0];
                    this.biomicroscopia.visualizacaoSimplificada = biomicroscopia.sn_simplificado === 'S';
                    this.biomicroscopia.campos.cilios.od = biomicroscopia.cilios_od ?? '';
                    this.biomicroscopia.campos.cilios.oe = biomicroscopia.cilios_oe ?? '';
                    this.biomicroscopia.campos.conjuntiva.od = biomicroscopia.conjuntiva_od ?? '';
                    this.biomicroscopia.campos.conjuntiva.oe = biomicroscopia.conjuntiva_oe ?? '';
                    this.biomicroscopia.campos.cornea.od = biomicroscopia.cornea_od ?? '';
                    this.biomicroscopia.campos.cornea.oe = biomicroscopia.cornea_oe ?? '';
                    this.biomicroscopia.campos.camaraAnterior.od = biomicroscopia.camara_od ?? '';
                    this.biomicroscopia.campos.camaraAnterior.oe = biomicroscopia.camara_oe ?? '';
                    this.biomicroscopia.campos.iris.od = biomicroscopia.iris_od ?? '';
                    this.biomicroscopia.campos.iris.oe = biomicroscopia.iris_oe ?? '';
                    this.biomicroscopia.campos.pupila.od = biomicroscopia.pupila_od ?? '';
                    this.biomicroscopia.campos.pupila.oe = biomicroscopia.pupila_oe ?? '';
                    this.biomicroscopia.campos.cristalino.od = biomicroscopia.cristalino_od ?? '';
                    this.biomicroscopia.campos.cristalino.oe = biomicroscopia.cristalino_oe ?? '';
                    this.biomicroscopia.campos.vitreoAnterior.od = biomicroscopia.vitreo_od ?? '';
                    this.biomicroscopia.campos.vitreoAnterior.oe = biomicroscopia.vitreo_oe ?? '';
                    this.biomicroscopia.campos.fundo.od = biomicroscopia.biomicroscopia_od ?? '';
                    this.biomicroscopia.campos.fundo.oe = biomicroscopia.biomicroscopia_oe ?? '';
                    if (this.biomicroscopia.visualizacaoSimplificada) {
                        this.biomicroscopia.campos.simplificado.od = biomicroscopia.padrao_od ?? '';
                        this.biomicroscopia.campos.simplificado.oe = biomicroscopia.padrao_oe ?? '';
                    }
                }
                this.prontuario.mapeamentoRetina = res.data.mapeamento_retina ?? [];
                if (this.prontuario.mapeamentoRetina.length) {
                    var mapeamentoRetina = this.prontuario.mapeamentoRetina[0];
                    this.mapeamentoRetina.visualizacaoSimplificada = mapeamentoRetina.sn_simplificado === 'S';
                    this.mapeamentoRetina.campos.vitreo.od = mapeamentoRetina.vitreo_od ?? '';
                    this.mapeamentoRetina.campos.vitreo.oe = mapeamentoRetina.vitreo_oe ?? '';
                    this.mapeamentoRetina.campos.discoOptico.od = mapeamentoRetina.disco_optico_od ?? '';
                    this.mapeamentoRetina.campos.discoOptico.oe = mapeamentoRetina.disco_optico_oe ?? '';
                    this.mapeamentoRetina.campos.escavacao.od = mapeamentoRetina.escavacao_od ?? '';
                    this.mapeamentoRetina.campos.escavacao.oe = mapeamentoRetina.escavacao_oe ?? '';
                    this.mapeamentoRetina.campos.macula.od = mapeamentoRetina.macula_od ?? '';
                    this.mapeamentoRetina.campos.macula.oe = mapeamentoRetina.macula_oe ?? '';
                    this.mapeamentoRetina.campos.vasos.od = mapeamentoRetina.vasos_od ?? '';
                    this.mapeamentoRetina.campos.vasos.oe = mapeamentoRetina.vasos_oe ?? '';
                    this.mapeamentoRetina.campos.retina.od = mapeamentoRetina.retina_od ?? '';
                    this.mapeamentoRetina.campos.retina.oe = mapeamentoRetina.retina_oe ?? '';
                    this.mapeamentoRetina.campos.hipoteseDiagnostico.od = mapeamentoRetina.hip_diag_od ?? '';
                    this.mapeamentoRetina.campos.hipoteseDiagnostico.oe = mapeamentoRetina.hip_diag_oe ?? '';
                    if (this.mapeamentoRetina.visualizacaoSimplificada) {
                        this.mapeamentoRetina.campos.simplificado.od = mapeamentoRetina.od ?? '';
                        this.mapeamentoRetina.campos.simplificado.oe = mapeamentoRetina.oe ?? '';
                    }
                }
                if (this.prontuario.tonometria.length) {
                    var tonometria = this.prontuario.tonometria[0];
                    this.tonometria.aparelho = tonometria.cd_aparelho ?? '';
                    this.tonometria.horario = (tonometria.horario ?? '').slice(0, 5);
                    this.tonometria.od = tonometria.od ?? '';
                    this.tonometria.oe = tonometria.oe ?? '';
                }

                var refracaoDinamica = this.prontuario.refracoes.find((r) => r.cd_exame === 'autoref_dinamica');
                if (refracaoDinamica) {
                    this.refracao.OD.esferico = refracaoDinamica.esferico_od ?? '';
                    this.refracao.OE.esferico = refracaoDinamica.esferico_oe ?? '';
                    this.refracao.OD.cilindrico = refracaoDinamica.cilindrico_od ?? '';
                    this.refracao.OE.cilindrico = refracaoDinamica.cilindrico_oe ?? '';
                    this.refracao.OD.eixo = refracaoDinamica.eixo_od ?? '';
                    this.refracao.OE.eixo = refracaoDinamica.eixo_oe ?? '';
                    this.refracao.OD.adicao = refracaoDinamica.adicao_od ?? '';
                    this.refracao.OE.adicao = refracaoDinamica.adicao_oe ?? '';
                }

                var refracaoEstatica = this.prontuario.refracoes.find((r) => r.cd_exame === 'autoref_estatica');
                if (refracaoEstatica) {
                    this.refracaoEstatica.OD.esferico = refracaoEstatica.esferico_od ?? '';
                    this.refracaoEstatica.OE.esferico = refracaoEstatica.esferico_oe ?? '';
                    this.refracaoEstatica.OD.cilindrico = refracaoEstatica.cilindrico_od ?? '';
                    this.refracaoEstatica.OE.cilindrico = refracaoEstatica.cilindrico_oe ?? '';
                    this.refracaoEstatica.OD.eixo = refracaoEstatica.eixo_od ?? '';
                    this.refracaoEstatica.OE.eixo = refracaoEstatica.eixo_oe ?? '';
                    this.refracaoEstatica.OD.adicao = refracaoEstatica.adicao_od ?? '';
                    this.refracaoEstatica.OE.adicao = refracaoEstatica.adicao_oe ?? '';
                }

                var refracaoSugestiva = this.prontuario.refracoes.find((r) => r.cd_exame === 'refracao_dinamica');
                if (refracaoSugestiva) {
                    this.refracaoSugestiva.OD.esferico = refracaoSugestiva.esferico_od ?? '';
                    this.refracaoSugestiva.OE.esferico = refracaoSugestiva.esferico_oe ?? '';
                    this.refracaoSugestiva.OD.cilindrico = refracaoSugestiva.cilindrico_od ?? '';
                    this.refracaoSugestiva.OE.cilindrico = refracaoSugestiva.cilindrico_oe ?? '';
                    this.refracaoSugestiva.OD.eixo = refracaoSugestiva.eixo_od ?? '';
                    this.refracaoSugestiva.OE.eixo = refracaoSugestiva.eixo_oe ?? '';
                    this.refracaoSugestiva.OD.dp = refracaoSugestiva.dp_od ?? '';
                    this.refracaoSugestiva.OE.dp = refracaoSugestiva.dp_oe ?? '';
                    this.refracaoSugestiva.OD.av = refracaoSugestiva.av_od ?? '';
                    this.refracaoSugestiva.OE.av = refracaoSugestiva.av_oe ?? '';
                    this.refracaoSugestiva.OD.adicao = refracaoSugestiva.adicao_od ?? '';
                    this.refracaoSugestiva.OE.adicao = refracaoSugestiva.adicao_oe ?? '';
                }

                var refracaoEstaticaSugestiva = this.prontuario.refracoes.find((r) => r.cd_exame === 'refracao_estatica');
                if (refracaoEstaticaSugestiva) {
                    this.refracaoEstaticaSugestiva.OD.esferico = refracaoEstaticaSugestiva.esferico_od ?? '';
                    this.refracaoEstaticaSugestiva.OE.esferico = refracaoEstaticaSugestiva.esferico_oe ?? '';
                    this.refracaoEstaticaSugestiva.OD.cilindrico = refracaoEstaticaSugestiva.cilindrico_od ?? '';
                    this.refracaoEstaticaSugestiva.OE.cilindrico = refracaoEstaticaSugestiva.cilindrico_oe ?? '';
                    this.refracaoEstaticaSugestiva.OD.eixo = refracaoEstaticaSugestiva.eixo_od ?? '';
                    this.refracaoEstaticaSugestiva.OE.eixo = refracaoEstaticaSugestiva.eixo_oe ?? '';
                    this.refracaoEstaticaSugestiva.OD.dp = refracaoEstaticaSugestiva.dp_od ?? '';
                    this.refracaoEstaticaSugestiva.OE.dp = refracaoEstaticaSugestiva.dp_oe ?? '';
                    this.refracaoEstaticaSugestiva.OD.av = refracaoEstaticaSugestiva.av_od ?? '';
                    this.refracaoEstaticaSugestiva.OE.av = refracaoEstaticaSugestiva.av_oe ?? '';
                    this.refracaoEstaticaSugestiva.OD.adicao = refracaoEstaticaSugestiva.adicao_od ?? '';
                    this.refracaoEstaticaSugestiva.OE.adicao = refracaoEstaticaSugestiva.adicao_oe ?? '';
                }

                var descricaoCoverTest = this.prontuario.descricao.find((d) => d.cd_exame_olho === 'cover_test');
                if (descricaoCoverTest) this.coverTest = descricaoCoverTest.ds_exame ?? '';
                var descricaoInfAdicionais = this.prontuario.descricao.find((d) => d.cd_exame_olho === 'inf_adicionais');
                if (descricaoInfAdicionais) this.informacoesAdicionais = descricaoInfAdicionais.ds_exame ?? '';
                var descricaoCampoConfrontacao = this.prontuario.descricao.find((d) => d.cd_exame_olho === 'campo_confrontacao');
                if (descricaoCampoConfrontacao) this.campoConfrontacao = descricaoCampoConfrontacao.ds_exame ?? '';
                var descricaoTesteSensibilidade = this.prontuario.descricao.find((d) => d.cd_exame_olho === 'teste_sensibilidade');
                if (descricaoTesteSensibilidade) this.testeSensibilidadeMimicaFacial = descricaoTesteSensibilidade.ds_exame ?? '';
                var descricaoSolicitacaoExamesObs = this.prontuario.descricao.find((d) => d.cd_exame_olho === 'solic_exames_obs');
                if (descricaoSolicitacaoExamesObs) this.solicitacaoExamesObservacao = descricaoSolicitacaoExamesObs.ds_exame ?? '';
                if (this.prontuario.reflexos.length) {
                    var reflexos = this.prontuario.reflexos[0];
                    this.reflexos.campos.fotomotorDireto.od = reflexos.fotomotor_direto_od ?? '';
                    this.reflexos.campos.fotomotorDireto.oe = reflexos.fotomotor_direto_oe ?? '';
                    this.reflexos.campos.consensual.od = reflexos.consensual_od ?? '';
                    this.reflexos.campos.consensual.oe = reflexos.consensual_oe ?? '';
                    this.reflexos.campos.dpar.od = reflexos.dpar_od ?? '';
                    this.reflexos.campos.dpar.oe = reflexos.dpar_oe ?? '';
                }
                this.prontuario.olhos = res.data.olhos ?? [];
                var olhoAvsc = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'avsc');
                if (olhoAvsc) {
                    this.avsc.olho_direito = olhoAvsc.od ?? '';
                    this.avsc.olho_esquerdo = olhoAvsc.oe ?? '';
                }
                var olhoAvcc = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'avcc');
                if (olhoAvcc) {
                    this.avcc.olho_direito = olhoAvcc.od ?? '';
                    this.avcc.olho_esquerdo = olhoAvcc.oe ?? '';
                }
                var olhoGonioscopia = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'gonioscopia');
                if (olhoGonioscopia) {
                    this.gonioscopia.od = olhoGonioscopia.od ?? '';
                    this.gonioscopia.oe = olhoGonioscopia.oe ?? '';
                }
                var olhoEsquiascopia = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'esquiascopia');
                if (olhoEsquiascopia) {
                    this.esquiascopia.od = olhoEsquiascopia.od ?? '';
                    this.esquiascopia.oe = olhoEsquiascopia.oe ?? '';
                }
                var olhoMotilidade = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'motilidade-ocular');
                if (olhoMotilidade) {
                    this.motilidadeOcularExtrinseca.od = olhoMotilidade.od ?? '';
                    this.motilidadeOcularExtrinseca.oe = olhoMotilidade.oe ?? '';
                }
                var olhoRetinografia = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'retinografia');
                if (olhoRetinografia) {
                    this.retinografia.od = olhoRetinografia.od ?? '';
                    this.retinografia.oe = olhoRetinografia.oe ?? '';
                }
                var olhoPaquimetria = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'paquimetria');
                if (olhoPaquimetria) {
                    this.paquimetria.od = olhoPaquimetria.od ?? '';
                    this.paquimetria.oe = olhoPaquimetria.oe ?? '';
                }
                var olhoOctNervoOptico = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'oct_nervo_optico');
                if (olhoOctNervoOptico) {
                    this.octNervoOptico.od = olhoOctNervoOptico.od ?? '';
                    this.octNervoOptico.oe = olhoOctNervoOptico.oe ?? '';
                }
                var olhoOctSegmentoAnterior = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'oct_seg_anterior');
                if (olhoOctSegmentoAnterior) {
                    this.octSegmentoAnterior.od = olhoOctSegmentoAnterior.od ?? '';
                    this.octSegmentoAnterior.oe = olhoOctSegmentoAnterior.oe ?? '';
                }
                var olhoOctA = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'oct_a');
                if (olhoOctA) {
                    this.octA.od = olhoOctA.od ?? '';
                    this.octA.oe = olhoOctA.oe ?? '';
                }
                var olhoTomografiaPentacam = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'tomog_corn_pent');
                if (olhoTomografiaPentacam) {
                    this.tomografiaCorneanaPentacam.od = olhoTomografiaPentacam.od ?? '';
                    this.tomografiaCorneanaPentacam.oe = olhoTomografiaPentacam.oe ?? '';
                }
                var olhoMicroscopiaEspecular = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'micro_esp_cornea');
                if (olhoMicroscopiaEspecular) {
                    this.microscopiaEspecularCorneana.od = olhoMicroscopiaEspecular.od ?? '';
                    this.microscopiaEspecularCorneana.oe = olhoMicroscopiaEspecular.oe ?? '';
                }
                var olhoIndocianinografia = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'indocianinog_icg');
                if (olhoIndocianinografia) {
                    this.indocianinografiaIcg.od = olhoIndocianinografia.od ?? '';
                    this.indocianinografiaIcg.oe = olhoIndocianinografia.oe ?? '';
                }
                var olhoAngiofluoresceinografia = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'angiofluoresc_afg');
                if (olhoAngiofluoresceinografia) {
                    this.angiofluoresceinografiaAfg.od = olhoAngiofluoresceinografia.od ?? '';
                    this.angiofluoresceinografiaAfg.oe = olhoAngiofluoresceinografia.oe ?? '';
                }
                var olhoUsgOcular = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'usg_ocular');
                if (olhoUsgOcular) {
                    this.usgOcular.od = olhoUsgOcular.od ?? '';
                    this.usgOcular.oe = olhoUsgOcular.oe ?? '';
                }
                var olhoErgCampoTotal = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'erg_campo_total');
                if (olhoErgCampoTotal) {
                    this.eletrorretinogramaErgCampoTotal.od = olhoErgCampoTotal.od ?? '';
                    this.eletrorretinogramaErgCampoTotal.oe = olhoErgCampoTotal.oe ?? '';
                }
                var olhoErgMultifocal = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'erg_multifocal');
                if (olhoErgMultifocal) {
                    this.eletrorretinogramaErgMultifocal.od = olhoErgMultifocal.od ?? '';
                    this.eletrorretinogramaErgMultifocal.oe = olhoErgMultifocal.oe ?? '';
                }
                var olhoPve = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'pve');
                if (olhoPve) {
                    this.potencialVisualEvocadoPve.od = olhoPve.od ?? '';
                    this.potencialVisualEvocadoPve.oe = olhoPve.oe ?? '';
                }
                var olhoPveVarredura = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'pve_varredura');
                if (olhoPveVarredura) {
                    this.pveVarredura.od = olhoPveVarredura.od ?? '';
                    this.pveVarredura.oe = olhoPveVarredura.oe ?? '';
                }
                var olhoPotencialAcuidadeMacular = this.prontuario.olhos.find((o) => o.cd_exame_olho === 'pot_acuid_macular');
                if (olhoPotencialAcuidadeMacular) {
                    this.potencialAcuidadeMacular.od = olhoPotencialAcuidadeMacular.od ?? '';
                    this.potencialAcuidadeMacular.oe = olhoPotencialAcuidadeMacular.oe ?? '';
                }
                if (this.prontuario.curvasTensionais.length) {
                    var curvaTensional = this.prontuario.curvasTensionais[0];
                    this.curvaTensional.aparelho = curvaTensional.cd_aparelho ?? '';
                    this.curvaTensional.laudo = curvaTensional.ds_laudo ?? '';
                    if (curvaTensional.horas && curvaTensional.horas.length) {
                        this.curvaTensional.medicoes = curvaTensional.horas.map((hora) => ({
                            horario: (hora.horario ?? '').slice(0, 5),
                            od: hora.od ?? '',
                            oe: hora.oe ?? ''
                        }));
                    }
                    this.$nextTick(() => this.renderCurvaTensionalChart());
                }
                if (this.prontuario.pressaoIntraocular.length) {
                    this.pressaoIntraocular.medicoes = this.prontuario.pressaoIntraocular.map((medicao) => ({
                        aparelho: medicao.cd_aparelho ?? '',
                        horario: (medicao.horario ?? '').slice(0, 5),
                        od: medicao.od ?? '',
                        oe: medicao.oe ?? ''
                    }));
                }
                if (this.prontuario.biometria.length) {
                    this.biometria.medidas = this.prontuario.biometria.map((medida) => ({
                        nome: medida.descricao ?? '',
                        od: medida.od ?? '',
                        oe: medida.oe ?? ''
                    }));
                }
                if (this.prontuario.topografia.length) {
                    var topografia = this.prontuario.topografia[0];
                    this.topografia.visualizacaoSimplificada = topografia.sn_simplificada === 'S';
                    this.topografia.aparelho = topografia.cd_aparelho_olho ?? '';
                    this.topografia.od.k1.curvatura = topografia.k1_curvatura_d ?? '';
                    this.topografia.od.k1.raio = topografia.k1_raio_d ?? '';
                    this.topografia.od.k1.eixo = topografia.k1_eixo_d ?? '';
                    this.topografia.oe.k1.curvatura = topografia.k1_curvatura_e ?? '';
                    this.topografia.oe.k1.raio = topografia.k1_raio_e ?? '';
                    this.topografia.oe.k1.eixo = topografia.k1_eixo_e ?? '';
                    this.topografia.od.k2.curvatura = topografia.k2_curvatura_d ?? '';
                    this.topografia.od.k2.raio = topografia.k2_raio_d ?? '';
                    this.topografia.od.k2.eixo = topografia.k2_eixo_d ?? '';
                    this.topografia.oe.k2.curvatura = topografia.k2_curvatura_e ?? '';
                    this.topografia.oe.k2.raio = topografia.k2_raio_e ?? '';
                    this.topografia.oe.k2.eixo = topografia.k2_eixo_e ?? '';
                    this.topografia.od.kmax.curvatura = topografia.kmax_curvatura_d ?? '';
                    this.topografia.od.kmax.raio = topografia.kmax_raio_d ?? '';
                    this.topografia.od.kmax.eixo = topografia.kmax_eixo_d ?? '';
                    this.topografia.oe.kmax.curvatura = topografia.kmax_curvatura_e ?? '';
                    this.topografia.oe.kmax.raio = topografia.kmax_raio_e ?? '';
                    this.topografia.oe.kmax.eixo = topografia.kmax_eixo_e ?? '';
                    this.topografia.od.cilindro = topografia.cilindro_d ?? '';
                    this.topografia.oe.cilindro = topografia.cilindro_e ?? '';
                    this.topografia.od.kmedio = topografia.kmedio_d ?? '';
                    this.topografia.oe.kmedio = topografia.kmedio_e ?? '';
                    this.topografia.od.esp_central_cornea = topografia.esp_cornea_d ?? '';
                    this.topografia.oe.esp_central_cornea = topografia.esp_cornea_e ?? '';
                    this.topografia.od.diametro_pupila = topografia.pupila_d ?? '';
                    this.topografia.oe.diametro_pupila = topografia.pupila_e ?? '';
                    this.topografia.od.diametro_cornea = topografia.cornea_d ?? '';
                    this.topografia.oe.diametro_cornea = topografia.cornea_e ?? '';
                    this.topografia.od.ang_kappa = topografia.kappa_d ?? '';
                    this.topografia.oe.ang_kappa = topografia.kappa_e ?? '';
                    this.topografia.od.ang_nasal = topografia.nasal_d ?? '';
                    this.topografia.oe.ang_nasal = topografia.nasal_e ?? '';
                    this.topografia.od.ang_temporal = topografia.temporal_d ?? '';
                    this.topografia.oe.ang_temporal = topografia.temporal_e ?? '';
                    this.topografia.od.kpi = topografia.kpi_d ?? '';
                    this.topografia.oe.kpi = topografia.kpi_e ?? '';
                    this.topografia.od.impressao = topografia.impressao_d ?? '';
                    this.topografia.oe.impressao = topografia.impressao_e ?? '';
                }
                if (this.prontuario.ceratometria.length) {
                    var ceratometria = this.prontuario.ceratometria[0];
                    this.ceratometria.aparelho = ceratometria.id_aparelho_ceratometria ?? '';
                    var aparelhoCeratometria = this.tabelas.aparelhoCeratometria.find((item) => item.id === this.ceratometria.aparelho);
                    this.ceratometriaAparelhoBusca = aparelhoCeratometria ? aparelhoCeratometria.nm_aparelho : '';
                    this.ceratometria.od.k1_curvatura = ceratometria.k1_curvatura_d ?? '';
                    this.ceratometria.oe.k1_curvatura = ceratometria.k1_curvatura_e ?? '';
                    this.ceratometria.od.k1_eixo = ceratometria.k1_eixo_d ?? '';
                    this.ceratometria.oe.k1_eixo = ceratometria.k1_eixo_e ?? '';
                    this.ceratometria.od.k2_curvatura = ceratometria.k2_curvatura_d ?? '';
                    this.ceratometria.oe.k2_curvatura = ceratometria.k2_curvatura_e ?? '';
                    this.ceratometria.od.k2_eixo = ceratometria.k2_eixo_d ?? '';
                    this.ceratometria.oe.k2_eixo = ceratometria.k2_eixo_e ?? '';
                    this.ceratometria.od.cilindro_curvatura = ceratometria.cilindro_curvatura_d ?? '';
                    this.ceratometria.oe.cilindro_curvatura = ceratometria.cilindro_curvatura_e ?? '';
                    this.ceratometria.od.cilindro_eixo = ceratometria.cilindro_eixo_d ?? '';
                    this.ceratometria.oe.cilindro_eixo = ceratometria.cilindro_eixo_e ?? '';
                    this.ceratometria.od.kmax = ceratometria.kmax_d ?? '';
                    this.ceratometria.oe.kmax = ceratometria.kmax_e ?? '';
                    this.ceratometria.od.impressao = ceratometria.impressao_d ?? '';
                    this.ceratometria.oe.impressao = ceratometria.impressao_e ?? '';
                }
                if (this.prontuario.tomografiaGalilei.length) {
                    var tomografiaGalilei = this.prontuario.tomografiaGalilei[0];
                    this.tomografiaCorneanaGalilei.od.astigmatismo = tomografiaGalilei.astigmatismo_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.astigmatismo = tomografiaGalilei.astigmatismo_e ?? '';
                    this.tomografiaCorneanaGalilei.od.curvo = tomografiaGalilei.curvo_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.curvo = tomografiaGalilei.curvo_e ?? '';
                    this.tomografiaCorneanaGalilei.od.plano = tomografiaGalilei.plano_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.plano = tomografiaGalilei.plano_e ?? '';
                    this.tomografiaCorneanaGalilei.od.fino = tomografiaGalilei.fino_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.fino = tomografiaGalilei.fino_e ?? '';
                    this.tomografiaCorneanaGalilei.od.kappa = tomografiaGalilei.kappa_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.kappa = tomografiaGalilei.kappa_e ?? '';
                    this.tomografiaCorneanaGalilei.od.kpi = tomografiaGalilei.kpi_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.kpi = tomografiaGalilei.kpi_e ?? '';
                    this.tomografiaCorneanaGalilei.od.kmax = tomografiaGalilei.kmax_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.kmax = tomografiaGalilei.kmax_e ?? '';
                    this.tomografiaCorneanaGalilei.od.kmedio = tomografiaGalilei.kmedio_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.kmedio = tomografiaGalilei.kmedio_e ?? '';
                    this.tomografiaCorneanaGalilei.od.laudo = tomografiaGalilei.laudo_d ?? '';
                    this.tomografiaCorneanaGalilei.oe.laudo = tomografiaGalilei.laudo_e ?? '';
                }
                if (this.prontuario.octMacula.length) {
                    var octMacula = this.prontuario.octMacula[0];
                    this.octMacula.od.resultado = octMacula.resultado_od ?? '';
                    this.octMacula.od.observacao = octMacula.obs_od ?? '';
                    this.octMacula.oe.resultado = octMacula.resultado_oe ?? '';
                    this.octMacula.oe.observacao = octMacula.obs_oe ?? '';
                }
                if (this.prontuario.campoVisual.length) {
                    var campoVisual = this.prontuario.campoVisual[0];
                    this.campoVisual.aparelho = campoVisual.id_aparelho ?? '';
                    this.campoVisual.observacao = campoVisual.obs ?? '';
                    this.campoVisual.od.md = campoVisual.md_d ?? '';
                    this.campoVisual.oe.md = campoVisual.md_e ?? '';
                    this.campoVisual.od.psd = campoVisual.psd_d ?? '';
                    this.campoVisual.oe.psd = campoVisual.psd_e ?? '';
                    this.campoVisual.od.laudo = campoVisual.laudo_d ?? '';
                    this.campoVisual.oe.laudo = campoVisual.laudo_e ?? '';
                }
                this.menu_prontuario = res.data.menu ?? [];
                console.log(this.menu_prontuario);
                console.log(this.dadosAgendamento);
            })
            .catch((err) => {
                //console.error(err);
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {
                var decorrido = Date.now() - inicioCarregamento;
                var restante = Math.max(400 - decorrido, 0);
                setTimeout(() => { this.carregandoPagina = false; }, restante);
            });
    },

    saveItem(item, descricao) {
        this.loading = 'salvando';
        console.log(item, descricao);
        return axios.post(`/rpclinica/json/prontuario-eletronico-saveitem/${item}`, {   descricao: descricao })
            .then((res) => {
                this.loading = 'salvo';
                return res.data;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            });

    },

    saveText(blocoId, conteudo) {

        this.loading = 'salvando';
        axios.post(`/rpclinica/json/prontuario-eletronico-savetext/${this.Agendamento}/${blocoId}`, { conteudo: conteudo })
            .then((res) => {
                //console.log(res.data);
            })
            .catch((err) => {
                //console.error(err);
                    toastr['error'](err.response.data.message, 'Erro');
                    this.loading = 'erro';
            })

            .finally(() => {
                this.loading = 'salvo';
            });

    },

    modalHistorico(tipo) {

        axios.get(`/rpclinica/json/prontuario-eletronico-historico/${tipo}/${this.Paciente}/${this.Agendamento}`)
            .then((res) => {
                this.historicoModalHtml = res.data.conteudo;
                this.historicoModalTitle = res.data.title;
                $('.modal-historico').modal('show');
            })
            .catch((err) => {
                //console.error(err);
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {

            });

    },

    // Histórico (coluna da direita): mostra num modal todos os blocos preenchidos de um atendimento anterior
    // (mesmo conteúdo do modalHistorico de cada bloco, filtrado pelo atendimento)
    abrirHistoricoAtendimento(item) {
        if (!item?.cd_agendamento) return;
        const cdAgendamento = item.cd_agendamento;
        this.historicoAtendimento = item;
        this.historicoAtendimentoUrl = `/rpclinica/json/prontuario-eletronico-impressao/registro_atendimento_clinico/${cdAgendamento}`;
        this.historicoAtendimentoHtml = '';
        this.historicoAtendimentoCarregando = true;

        const modal = $('#modal-historico-atendimento');
        modal.off('hidden.bs.modal.historico').on('hidden.bs.modal.historico', () => {
            this.historicoAtendimentoHtml = '';
        });
        modal.modal('show');

        axios.get(`/rpclinica/json/prontuario-eletronico-historico-atendimento/${cdAgendamento}`)
            .then((res) => {
                // ignora a resposta se o usuário já abriu outro atendimento
                if (this.historicoAtendimento?.cd_agendamento !== cdAgendamento) return;
                this.historicoAtendimentoHtml = res.data.conteudo;
            })
            .catch((err) => {
                if (this.historicoAtendimento?.cd_agendamento !== cdAgendamento) return;
                this.historicoAtendimentoHtml = '<p class="text-danger">Não foi possível carregar o atendimento.</p>';
                toastr['error'](err.response?.data?.message ?? 'Erro ao carregar o atendimento.', 'Erro');
            })
            .finally(() => {
                if (this.historicoAtendimento?.cd_agendamento === cdAgendamento) {
                    this.historicoAtendimentoCarregando = false;
                }
            });
    },

    impressaoDocumentos(tipo) {
        window.open(`/rpclinica/json/prontuario-eletronico-impressao/${tipo}/${this.Agendamento}`, '_blank');
    },

    // Modal "Impressão de documentos": carrega o registro de atendimento e os documentos preenchidos (já marcados)
    abrirModalImpressao() {
        this.documentosImpressao = [];
        this.carregandoDocumentosImpressao = true;
        axios.get(`/rpclinica/json/prontuario-eletronico-documentos-impressao/${this.Agendamento}`)
            .then((res) => {
                this.documentosImpressao = (res.data.documentos ?? []).map((doc) => ({ ...doc, selecionado: !!doc.marcado }));
            })
            .catch((err) => {
                toastr['error'](err.response?.data?.message ?? 'Não foi possível carregar os documentos.', 'Erro');
            })
            .finally(() => {
                this.carregandoDocumentosImpressao = false;
            });
    },

    // Abre numa nova aba um PDF só com os documentos marcados, na ordem da lista
    imprimirDocumentosSelecionados() {
        const tipos = this.documentosImpressao.filter((doc) => doc.selecionado).map((doc) => doc.tipo);
        if (!tipos.length) {
            toastr['warning']('Selecione pelo menos um documento para imprimir.');
            return;
        }
        window.open(`/rpclinica/json/prontuario-eletronico-impressao-lote/${this.Agendamento}?tipos=${encodeURIComponent(tipos.join(','))}`, '_blank');
        $('#modal-imprimir-documentos').modal('hide');
    },

    // Depois do "Excluir": a tela do bloco volta ao estado inicial (vazio)
    limparEstadoDoBloco(tipo) {
        // Editores de texto do bloco: limpa direto o conteúdo, sem disparar o salvamento automático do summernote
        const bloco = document.getElementById(tipo);
        if (bloco) $(bloco).find('.note-editable').html('');

        (ESTADO_DOS_BLOCOS[tipo] ?? []).forEach((chave) => {
            if (chave.startsWith('prontuario.')) {
                const lista = chave.slice('prontuario.'.length);
                this.prontuario[lista] = LISTAS_DO_PACIENTE.includes(lista)
                    ? (this.prontuario[lista] ?? []).filter((item) => String(item.cd_agendamento) !== String(this.Agendamento))
                    : [];
            } else if (chave in this.estadoInicialBlocos) {
                this[chave] = JSON.parse(JSON.stringify(this.estadoInicialBlocos[chave]));
            }
        });

        // Blocos com valores iniciais montados na carga (datas de hoje, CPF, linhas de medicamentos, gráfico)
        if (tipo === 'bloco-atestados-declaracoes') this.carregarAtestados(null, this.pacienteCpf);
        if (tipo === 'bloco-complemento-glaucoma') this.carregarComplementoGlaucoma(null);
        if (tipo === 'bloco-curva-tensional') this.$nextTick(() => this.renderCurvaTensionalChart());
    },

    // Botão "Excluir" do cabeçalho do bloco: tipo = id do bloco (ex.: 'bloco-historia-doenca-atual').
    // Apaga o que o bloco salvou neste atendimento, limpa a tela do bloco e fecha o bloco (no menu fica fa-plus).
    excluirFormulario(tipo) {

        return Swal.fire({
            title: 'Confirmação',
            text: 'Deseja realmente excluir este formulário?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (!result.isConfirmed) return;

            return axios.post(`/rpclinica/json/prontuario-eletronico-excluir-formulario/${this.Agendamento}/${tipo}`)
                .then(() => {
                    this.limparEstadoDoBloco(tipo);

                    // Sem conteúdo, o bloco deixa de ficar visível só por estar preenchido (troca de perfil)
                    // (o div_id do menu pode apontar para um elemento dentro do bloco, ex.: #form-microscopia-especular-corneana)
                    this.menu_prontuario.forEach((grupo) => (grupo.itens ?? []).forEach((subitem) => {
                        const alvo = subitem.div_id ? document.querySelector(subitem.div_id) : null;
                        const blocoDoItem = alvo ? (alvo.closest('.prontuario-scroll-target') || alvo) : null;
                        if (subitem.div_id === `#${tipo}` || (blocoDoItem && blocoDoItem.id === tipo)) subitem.preenchido = false;
                    }));

                    if (window.prontuarioEsconderBloco) window.prontuarioEsconderBloco(tipo);
                    toastr['success']('Formulário excluído.', 'Sucesso');
                })
                .catch((err) => {
                    toastr['error'](err.response?.data?.message ?? 'Não foi possível excluir o formulário.', 'Erro');
                });
        });
    },

    finalizarConsulta() {
        if (this.finalizandoConsulta) return;

        // CID é obrigatório (o servidor também valida)
        if (!(this.prontuario.cids || []).length) {
            return Swal.fire({
                title: 'CID obrigatório',
                text: 'Informe ao menos um CID antes de finalizar a consulta.',
                icon: 'warning',
                confirmButtonColor: '#22BAA0',
                confirmButtonText: 'Ok'
            });
        }

        return Swal.fire({
            title: 'Finalizar consulta',
            text: 'Tem certeza que deseja finalizar esta consulta?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim, finalizar'
        }).then((result) => {
            if (!result.isConfirmed) return;

            this.finalizandoConsulta = true;
            return axios.post(`/rpclinica/json/prontuario-eletronico-finalizar/${this.Agendamento}`)
                .then((res) => {
                    toastr['success'](res.data?.message ?? 'Consulta finalizada com sucesso!', 'Sucesso');
                    if (res.data?.redirect) {
                        this.saidaLiberada = true; // consulta finalizada: sai sem o modal "Finalizar depois"
                        window.location.href = res.data.redirect;
                    } else {
                        this.finalizandoConsulta = false;
                    }
                })
                .catch((err) => {
                    this.finalizandoConsulta = false;
                    toastr['error'](err.response?.data?.message ?? 'Não foi possível finalizar a consulta.', 'Erro');
                });
        });
    }


}));



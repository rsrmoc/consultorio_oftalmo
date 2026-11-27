import axios from 'axios';
import moment from 'moment';

Alpine.data('appOftalmologia', () => ({

    telaAtiva: null,

    iconHistry: "<i class='fa fa-list'></i>",
    conteudo: '<div class="col-md-7"><div style="text-align: center;"> <img src="/assets/images/oftalmo.png" > </div> </div>',
    conteudoCarregando: '<div class="col-md-7"><div style="text-align: center;"> <img style="height: 80px;margin-top: 100px;" src="/assets/images/carregandoFormulario.gif" > </div> </div>',
    conteudoCarregandoModal: '<div class="col-md-12"><div style="text-align: center;"> <img style="height: 80px;margin-top: 100px;margin-bottom: 60px;" src="/assets/images/carregandoFormulario.gif" > </div> </div>',
    loading: false,
    buttonSalvar: " <i class='fa fa-check'></i>  Salvar ",
    buttonDisabled: false,
    modalTitulo: "",
    modalConteudo: "",

    ANAMNESE: {
        formData: {
            dt_anamnese: '',
            motivo: '',
            historia: '',
            medicamentos: '',
            alergias: '',
            conduta: ''
        },
        history: []
    },

    PRESCRICAO: {
        formData: [],
        formulario: [],
        history: []
    },

    EVOLUCAO: {
        formData: [],
        formulario: [],
        history: []
    },

    ANTIMICROBIANO: {
        formData: [],
        formulario: [],
        history: []
    },

    FICHA_CIRURGICA: {
        formData: [],
        formulario: [],
        history: []
    },

    EVOLUCAO_ENF: {
        formData: [],
        formulario: [],
        history: []
    },

    CHECKLIST_ADMISSAO: {
        formData: [],
        formulario: [],
        history: []
    },
    MODELOS_LAUDOS: [],
    MODELO_SELECIONADO: {
        NOME: '',
        CD_MODELO_LAUDO: '',
        COD_PROC: '',
        NM_PROC: '',
        DS_DIAG: '',
        CID: '',
        RESUMO: '',
        JUSTIFICATIVA: ''
    },


    init() {
        this.MODELOS_LAUDOS = modelosLaudos;

        $('#modelo_id').on('select2:select', (evt) => {
            this.selecionarModelo(evt.params.data.id);
        });

        this.editorDocumento = CKEDITOR.replace('editor-formulario-documento', {
            // Define the toolbar groups as it is a more accessible solution.
            toolbarGroups: [
                {
                    "name": "basicstyles",
                    "groups": ["basicstyles"]
                },

                {
                    "name": "undo",
                    "groups": ["Undo","Redo"]
                },
                {
                    "name": "paragraph",
                    "groups": ["list", "blocks" ]
                },
                {
                    "name": "insert",
                    "groups": ["insert"]
                },
                {
                    "name": "styles",
                    "groups": ["styles"]
                }
            ],
            // Remove the redundant buttons from toolbar groups defined above.
            removeButtons: 'Subscript,Superscript,',
            height:['300px'],
            resize_enabled : false,
            removePlugins: 'elementspath',
            enterMode: CKEDITOR.ENTER_BR, // Define Enter como <br>
            shiftEnterMode: CKEDITOR.ENTER_BR // Define Shift+Enter como <br>
        });


    },

    /* CARREGA FORMULARIOS */
    forms(form) {
        this.telaAtiva = form
            console.log('Passoiu aqui......POPO');
        /*
        if (form == 'LAUDO_SUS') {
            this.$nextTick(() => {
                if ($('#modelo_id').data('select2')) {
                    $('#modelo_id').select2('destroy');
                }
                $('#modelo_id').select2();
            });
        }
        */

        if (!idAgendamento) {
            toastr['Atenção']('Atendimento não Informado');
        } else {
            this.conteudo = this.conteudoCarregando;
            axios.get(`/rpclinica/prontuario-eletronico-formularios/${idAgendamento}/${form}`)
                .then((response) => {

                    if (form == 'ANAMNESE') { this.indexAnamnese(response.data) }
                    if (form == 'PRESCRICAO') { this.indexPrescricao(response.data) }
                    if (form == 'EVOLUCAO') { this.indexEvolucao(response.data) }
                    if (form == 'EVOLUCAO_ENF') { this.indexEvolucaoEnf(response.data) }
                    if (form == 'FICHA_CIRURGICA') { this.indexFichaCirurgica(response.data) }

                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                })
                .finally(() => this.loading = false);
        }
    },

    /* Anamnese Inicial */
    indexAnamnese(data = {}) {
        const retorno = data?.retorno && typeof data.retorno === 'object' ? data.retorno : {};
        const historico = Array.isArray(data?.historico) ? data.historico : [];

        this.ANAMNESE.formData = {
            dt_anamnese: '',
            motivo: '',
            historia: '',
            medicamentos: '',
            alergias: '',
            conduta: '',
            ...retorno
        };
        this.ANAMNESE.history = historico;
    },
    storeAnamnese() {
        this.buttonSalvar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ";
        this.buttonDisabled = true;
        let form = new FormData(document.querySelector('#form_ANAMNESE'));
        axios.post(`/rpclinica/store-prontuario-eletronico-anamnese/${idAgendamento}`, form)
            .then((res) => {
                this.forms('ANAMNESE');
                toastr['success']('Formulario atualizado com sucesso!');
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {
                this.loading = false;
                this.buttonDisabled = false;
                this.buttonSalvar = " Salvar ";
            });
    },
    deleteAnamnese(CodForm) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja deletar esse formulario?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
            .then((result) => {
                if (result.isConfirmed) {

                    axios.delete(`/rpclinica/delete-prontuario-eletronico-anamnese/${CodForm}`)
                        .then((res) => {
                            document.getElementById('reset-button').click();
                            this.forms('ANAMNESE');
                            toastr['success']('Formulario deletado com sucesso!');
                        })
                        .catch((err) => {
                            toastr['error'](err.response.data.message, 'Erro');
                        })
                        .finally(() => {
                        });
                }
            });
    },
    modalAnamnese(CodForm, Form) {
        var parametros = { 'cd_formulario': Form };
        $('.modalHistFormularios').modal('toggle');
        this.modalConteudo = this.conteudoCarregandoModal;
        axios.get(`/rpclinica/modal-prontuario-eletronico-anamnese/${CodForm}`, {
            params: parametros
        })
            .then((res) => {
                this.modalConteudo = res.data;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {

            });

    },
    imprimirAnamnese(CodForm) {
        if (!CodForm) {
            toastr['error']('Nenhuma anamnese salva para imprimir.', 'Erro');
            return;
        }
        window.open(`/rpclinica/imprimir-prontuario-eletronico-anamnese/${CodForm}`, '_blank');
    },

    /* Prescrição Medica */
    indexPrescricao(data = {}) {
        this.PRESCRICAO.formData = data.retorno;
        this.PRESCRICAO.history = data.historico;
    },
    editPrescricao(dados){
        this.PRESCRICAO.formulario = dados;
    },
    storePrescricao() {
        this.buttonSalvar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ";
        this.buttonDisabled = true;
        let form = new FormData(document.querySelector('#form_PRESCRICAO'));
        axios.post(`/rpclinica/store-prontuario-eletronico-prescricao/${idAgendamento}`, form)
            .then((res) => {
                document.querySelector('#form_PRESCRICAO').reset();
                this.forms('PRESCRICAO');
                toastr['success']('Formulario atualizado com sucesso!');
                this.PRESCRICAO.formData = res.data.retorno;
                this.PRESCRICAO.formulario = [];

            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {
                this.loading = false;
                this.buttonDisabled = false;
                this.buttonSalvar = " Salvar ";
            });
    },
    deletePrescricao(CodForm) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja deletar esse formulario?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
            .then((result) => {
                if (result.isConfirmed) {

                    axios.delete(`/rpclinica/delete-prontuario-eletronico-prescricao/${CodForm}`)
                        .then((res) => {
                            document.getElementById('reset-button').click();
                            this.forms('PRESCRICAO');
                            toastr['success']('Formulario deletado com sucesso!');
                            this.PRESCRICAO.formData = res.data.retorno;
                        })
                        .catch((err) => {
                            toastr['error'](err.response.data.message, 'Erro');
                        })
                        .finally(() => {
                        });
                }
            });
    },
    modalPrescricao(CodForm, Form) {
        var parametros = { 'cd_formulario': Form };
        $('.modalHistFormularios').modal('toggle');
        this.modalConteudo = this.conteudoCarregandoModal;
        axios.get(`/rpclinica/modal-anamnese/${CodForm}`, {
            params: parametros
        })
            .then((res) => {
                this.modalConteudo = res.data;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {

            });

    },
    imprimirPrescricao(CodForm) {
        if (!CodForm) {
            toastr['error']('Nenhuma prescricao salva para imprimir.', 'Erro');
            return;
        }
        window.open(`/rpclinica/imprimir-prontuario-eletronico-prescricao/${CodForm}`, '_blank');
    },

    /* Evolução Medica */
    indexEvolucao(data = {}) {
        this.EVOLUCAO.formData = data.retorno;
        this.EVOLUCAO.history = data.historico;
    },
    editEvolucao(dados){
        this.EVOLUCAO.formulario = dados;
    },
    storeEvolucao() {
        this.buttonSalvar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ";
        this.buttonDisabled = true;
        let form = new FormData(document.querySelector('#form_EVOLUCAO'));
        axios.post(`/rpclinica/store-prontuario-eletronico-evolucao/${idAgendamento}`, form)
            .then((res) => {
                document.querySelector('#form_EVOLUCAO').reset();
                this.forms('EVOLUCAO');
                toastr['success']('Formulario atualizado com sucesso!');
                this.EVOLUCAO.formData = res.data.retorno;
                this.EVOLUCAO.formulario = [];

            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {
                this.loading = false;
                this.buttonDisabled = false;
                this.buttonSalvar = " Salvar ";
            });
    },
    deleteEvolucao(CodForm) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja deletar esse formulario?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
            .then((result) => {
                if (result.isConfirmed) {

                    axios.delete(`/rpclinica/delete-prontuario-eletronico-evolucao/${CodForm}`)
                        .then((res) => {
                            document.getElementById('reset-button').click();
                            this.forms('EVOLUCAO');
                            toastr['success']('Formulario deletado com sucesso!');
                            this.EVOLUCAO.formData = res.data.retorno;
                        })
                        .catch((err) => {
                            toastr['error'](err.response.data.message, 'Erro');
                        })
                        .finally(() => {
                        });
                }
            });
    },
    modalEvolucao(CodForm, Form) {
        var parametros = { 'cd_formulario': Form };
        $('.modalHistFormularios').modal('toggle');
        this.modalConteudo = this.conteudoCarregandoModal;
        axios.get(`/rpclinica/modal-prontuario-eletronico-evolucao/${CodForm}`, {
            params: parametros
        })
            .then((res) => {
                this.modalConteudo = res.data;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {

            });

    },
    imprimirEvolucao(CodForm) {
        if (!CodForm) {
            toastr['error']('Nenhuma evolução salva para imprimir.', 'Erro');
            return;
        }
        window.open(`/rpclinica/imprimir-prontuario-eletronico-evolucao/${CodForm}`, '_blank');
    },

    /* Evolução de Enfermagem */
    indexEvolucaoEnf(data = {}) {
        this.EVOLUCAO_ENF.formData = data.retorno;
        this.EVOLUCAO_ENF.history = data.historico;
    },
    editEvolucaoEnf(dados){
        this.EVOLUCAO_ENF.formulario = dados;
    },
    storeEvolucaoEnf() {
        this.buttonSalvar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ";
        this.buttonDisabled = true;
        let form = new FormData(document.querySelector('#form_EVOLUCAO_ENF'));
        axios.post(`/rpclinica/store-prontuario-eletronico-evolucao-enf/${idAgendamento}`, form)
            .then((res) => {
                document.querySelector('#form_EVOLUCAO_ENF').reset();
                //this.forms('EVOLUCAO_ENF');
                toastr['success']('Formulario atualizado com sucesso!');
                this.EVOLUCAO_ENF.formData = res.data.retorno;
                this.EVOLUCAO_ENF.formulario = [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {
                this.loading = false;
                this.buttonDisabled = false;
                this.buttonSalvar = " Salvar ";
            });
    },
    deleteEvolucaoEnf(CodForm) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja deletar esse formulario?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
            .then((result) => {
                if (result.isConfirmed) {

                    axios.delete(`/rpclinica/delete-prontuario-eletronico-evolucao-enf/${CodForm}`)
                        .then((res) => {
                            document.getElementById('reset-button').click();
                            this.forms('EVOLUCAO');
                            toastr['success']('Formulario deletado com sucesso!');
                            this.EVOLUCAO.formData = res.data.retorno;
                        })
                        .catch((err) => {
                            toastr['error'](err.response.data.message, 'Erro');
                        })
                        .finally(() => {
                        });
                }
            });
    },
    modalEvolucaoEnf(CodForm, Form) {
        var parametros = { 'cd_formulario': Form };
        $('.modalHistFormularios').modal('toggle');
        this.modalConteudo = this.conteudoCarregandoModal;
        axios.get(`/rpclinica/modal-prontuario-eletronico-evolucao-enf/${CodForm}`, {
            params: parametros
        })
            .then((res) => {
                this.modalConteudo = res.data;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {

            });
    },
    imprimirEvolucaoEnf(CodForm) {
        if (!CodForm) {
            toastr['error']('Nenhuma evolução salva para imprimir.', 'Erro');
            return;
        }
        window.open(`/rpclinica/imprimir-prontuario-eletronico-evolucao-enf/${CodForm}`, '_blank');
    },


    /* Ficha Cirurgica e Anestesiológica  */
    indexFichaCirurgica(data = {}) {
        this.FICHA_CIRURGICA.formData = data.retorno;
        this.FICHA_CIRURGICA.history = data.historico;
    },
    editFichaCirurgica(dados){
        this.FICHA_CIRURGICA.formulario = dados;
    },
    storeFichaCirurgica() {
        this.buttonSalvar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ";
        this.buttonDisabled = true;
        let form = new FormData(document.querySelector('#form_FICHA_CIRURGICA'));
        axios.post(`/rpclinica/store-prontuario-eletronico-ficha-cirurgica/${idAgendamento}`, form)
            .then((res) => {
                document.querySelector('#form_FICHA_CIRURGICA').reset();
                this.forms('FICHA_CIRURGICA');
                toastr['success']('Formulario atualizado com sucesso!');
                this.FICHA_CIRURGICA.formData = res.data.retorno;
                this.FICHA_CIRURGICA.formulario = [];
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {
                this.loading = false;
                this.buttonDisabled = false;
                this.buttonSalvar = " Salvar ";
            });
    },
    deleteFichaCirurgica(CodForm) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja deletar esse formulario?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
            .then((result) => {
                if (result.isConfirmed) {

                    axios.delete(`/rpclinica/delete-prontuario-eletronico-ficha-cirurgica/${CodForm}`)
                        .then((res) => {
                            document.getElementById('reset-button').click();
                            this.forms('FICHA_CIRURGICA');
                            toastr['success']('Formulario deletado com sucesso!');
                            this.FICHA_CIRURGICA.formData = res.data.retorno;
                        })
                        .catch((err) => {
                            toastr['error'](err.response.data.message, 'Erro');
                        })
                        .finally(() => {
                        });
                }
            });
    },
    modalFichaCirurgica(CodForm, Form) {
        var parametros = { 'cd_formulario': Form };
        $('.modalHistFormularios').modal('toggle');
        this.modalConteudo = this.conteudoCarregandoModal;
        axios.get(`/rpclinica/modal-prontuario-eletronico-ficha-cirurgica/${CodForm}`, {
            params: parametros
        })
            .then((res) => {
                this.modalConteudo = res.data;
            })
            .catch((err) => {
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {

            });
    },
    imprimirFichaCirurgica(CodForm) {
        if (!CodForm) {
            toastr['error']('Nenhuma ficha cirurgica salva para imprimir.', 'Erro');
            return;
        }
        window.open(`/rpclinica/imprimir-prontuario-eletronico-ficha-cirurgica/${CodForm}`, '_blank');
    },

    selecionarModelo(cdModeloLaudo) {
        const modelo = this.MODELOS_LAUDOS.find((m) => m.cd_modelo_laudo == cdModeloLaudo) || {};
        this.MODELO_SELECIONADO.NOME = modelo.nm_modelo || '';
        this.MODELO_SELECIONADO.CD_MODELO_LAUDO = modelo.cd_modelo_laudo || '';
        this.MODELO_SELECIONADO.COD_PROC = modelo.cod_proc || '';
        this.MODELO_SELECIONADO.NM_PROC = modelo.nm_proc || '';
        this.MODELO_SELECIONADO.DS_DIAG = modelo.ds_diag || '';
        this.MODELO_SELECIONADO.CID = modelo.cid || '';
        this.MODELO_SELECIONADO.RESUMO = modelo.resumo || '';
        this.MODELO_SELECIONADO.JUSTIFICATIVA = modelo.justificativa || '';
    },

    storeModeloLaudo() {

        if(this.MODELO_SELECIONADO.CD_MODELO_LAUDO){
            var titulo =  'Editar o modelo de Laudo ( ' + this.MODELO_SELECIONADO.CD_MODELO_LAUDO + ' )';
        }else{
            var titulo =  'Adicionar modelo de Laudo';
        }
        Swal.fire({
            title: titulo,
            text: "Informe um nome para identificar esse modelo de laudo:",
            icon: 'warning',
            input: 'text',
            inputPlaceholder: 'Nome do modelo',
            inputValue: this.MODELO_SELECIONADO.NOME ,
            inputValidator: (value) => {
                if (!value) {
                    return 'Informe um nome para o modelo!';
                }
            },
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Salvar'
        })
            .then((result) => {
                if (result.isConfirmed) {
                    let form = new FormData(document.querySelector('#form_LAUDO_SUS'));
                    form.append('nm_modelo', result.value);
                    axios.post(`/rpclinica/store-modelo-laudo`, form)
                        .then((res) => {
                            this.MODELOS_LAUDOS = res.data.modelos_laudos;
                            toastr['success']('Modelo de laudo salvo com sucesso!');
                        })
                        .catch((err) => {
                            toastr['error'](err.response.data.message, 'Erro');
                        })
                        .finally(() => {
                        });
                }
            });

    },

    FormatData(data) {
        var dt = data.split(" ")[0];
        var dia = dt.split("-")[2];
        var mes = dt.split("-")[1];
        var ano = dt.split("-")[0];

        return ("0" + dia).slice(-2) + '/' + ("0" + mes).slice(-2) + '/' + ano;

    }


}));



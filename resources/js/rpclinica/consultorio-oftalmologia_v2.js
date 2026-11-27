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
    ANAMNESE:{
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
    init() {

    },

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

    /* CARREGA FORMULARIOS */
    forms(form) {
        this.telaAtiva = form
        if (!idAgendamento) {
            toastr['Atenção']('Atendimento não Informado');
        } else {
            this.conteudo = this.conteudoCarregando;
            axios.get(`/rpclinica/consultorio-formularios-oftalmo/${idAgendamento}/${form}`)
                .then((response) => {

                    if( form == 'ANAMNESE') { this.indexAnamnese(response.data) }

                })
                .catch((err) => {
                    toastr['error'](err.response.data.message, 'Erro');
                })
                .finally(() => this.loading = false);
        }
    },

    storeAnamnese() {
        this.buttonSalvar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ";
        this.buttonDisabled = true;
        let form = new FormData(document.querySelector('#form_ANAMNESE'));
        axios.post(`/rpclinica/store-oftalmo-anamnese/${idAgendamento}`, form)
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

}));



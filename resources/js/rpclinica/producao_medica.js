import axios from 'axios';
import moment from 'moment';

Alpine.data('app', () => ({
    loadingProducao: false,
    loadingProducaoModal: false,
    QueryProducao: null,
    profissional: null,
    data_comp: null,
    dti: null,
    dtf: null,
    qtde_paciente: '0',
    qtde_escala: '0',
    valor_repasse: '0,00',
    perc_nf: '',
    QueryEscala: null,
    selectedEscalas: [],
    selectAll: false,
    dadosModal: null,
    loadingAcao: null,
    // Variáveis de paginação
    currentPage: 1,
    lastPage: 1,
    perPage: 30,
    total: 0,
    from: 0,
    to: 0,
    init() {

        this.dti = /^\d{4}-\d{2}-\d{2}$/.test(datai || '') ? datai : null;
        this.dtf = /^\d{4}-\d{2}-\d{2}$/.test(dataf || '') ? dataf : null;
        $('#form-Repasse #IdProfissional').on('select2:select', (evt) => {

           this.profissional=evt.params.data.id;
           this.getEscala();
        });

        // Executar getProducoes ao carregar a página
        this.$nextTick(() => {
            this.getProducoes(1);
        });

        // Watcher para calcular totais quando selectedEscalas mudar
        this.$watch('selectedEscalas', () => {
            console.log('Escalas selecionadas:', this.selectedEscalas);
            this.calculateTotals();
        });

        // Watcher para selectAll
        this.$watch('selectAll', (value) => {
            console.log('SelectAll mudou:', value);
            this.calculateTotals();
        });

    },

    modalCadastro(){
        $('#modalCadastro').modal('toggle');
        this.QueryEscala = null;

        document.getElementById('form-Repasse').reset();
        $('#form-Repasse #IdProfissional').val(null).trigger('change');
        this.profissional = null;
        this.data_comp = null;
        this.dti = null;
        this.dtf = null;
        this.qtde_paciente = '0';
        this.qtde_escala = '0';
        this.valor_repasse = '0,00';
    },

    calculateTotals(){
        console.log('Calculando totais...');
        console.log('QueryEscala:', this.QueryEscala);
        console.log('selectedEscalas:', this.selectedEscalas);

        if(!this.QueryEscala || this.selectedEscalas.length === 0){
            this.qtde_paciente = '0';
            this.qtde_escala = '0';
            this.valor_repasse = '0,00';
            return;
        }

        let totalPacientes = 0;
        let totalEscalas = 0;
        let totalValor = 0;

        this.selectedEscalas.forEach(escalaId => {
            const escala = this.QueryEscala.find(e => e.cd_escala_medica == escalaId);
            console.log('Escala encontrada:', escala);
            if(escala){
                // Somar quantidade de escalas
                totalEscalas += 1;

                // Somar quantidade de pacientes (tab_escala_medica ou qtde_final)
                if(escala.tab_escala_medica && escala.tab_escala_medica.length > 0){
                    totalPacientes += escala.tab_escala_medica.length;
                } else if(escala.qtde_final){
                    totalPacientes += parseInt(escala.qtde_final);
                }

                // Somar valor (vl_escala)
                if(escala.vl_escala){
                    totalValor += parseFloat(escala.vl_escala);
                }
            }
        });

        console.log('Totais calculados:', { totalPacientes, totalEscalas, totalValor });

        this.qtde_paciente = totalPacientes.toString();
        this.qtde_escala = totalEscalas.toString();

        // Formatar valor para brasileiro (1234.56 -> 1.234,56)
        this.valor_repasse = totalValor.toFixed(2)
            .replace('.', ',')
            .replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');

        console.log('Valores finais:', {
            qtde_paciente: this.qtde_paciente,
            qtde_escala: this.qtde_escala,
            valor_repasse: this.valor_repasse
        });
    },

    getEscala(){

        if(!this.profissional || !this.dti || !this.dtf){
            console.warn('Profissional e competência são obrigatórios');
            return;
        }

        this.loadingProducaoModal = true;
        this.QueryEscala = [];

        let formData = new FormData();
        formData.append('dti', this.dti);
        formData.append('dtf', this.dtf);
        formData.append('profissional', this.profissional);

        axios.post('/rpclinica/producao-medica-get-escalas', formData)
            .then((res) => {
                console.log(res.data);
                this.QueryEscala = res.data.request.query;
                // Resetar seleções e totais
                this.selectedEscalas = [];
                this.selectAll = false;
                this.calculateTotals();
            })
            .catch((err) => {
                console.error('Erro ao buscar escalas:', err);
                if(err.response && err.response.data && err.response.data.message){
                    toastr['error'](err.response.data.message[0]);
                }
            })
            .finally(() => {
                this.loadingProducaoModal = false;
            });
    },

    getProducoes(page = 1){

        const form = document.getElementById('form-pesquisa-producao');

        if(!form){
            console.error('Formulário form-pesquisa-producao não encontrado');
            return;
        }

        this.loadingProducao = true;
        this.QueryProducao = [];

        let formData = new FormData(form);
        formData.append('page', page);
        formData.append('per_page', this.perPage);

        axios.post('/rpclinica/json-producao-medica', formData)
            .then((res) => {
                console.log(res.data);
                this.QueryProducao = res.data.data;
                this.currentPage = res.data.current_page;
                this.lastPage = res.data.last_page;
                this.perPage = res.data.per_page;
                this.total = res.data.total;
                this.from = res.data.from;
                this.to = res.data.to;
            })
            .catch((err) => {
                console.error('Erro ao buscar escalas:', err);
                if(err.response && err.response.data && err.response.data.message){
                    toastr['error'](err.response.data.message[0],"Atenção!");
                }
            })
            .finally(() => {
                this.loadingProducao = false;
            });
    },

    goToPage(page) {
        if (page >= 1 && page <= this.lastPage) {
            this.getProducoes(page);
        }
    },

    nextPage() {
        if (this.currentPage < this.lastPage) {
            this.getProducoes(this.currentPage + 1);
        }
    },

    prevPage() {
        if (this.currentPage > 1) {
            this.getProducoes(this.currentPage - 1);
        }
    },

    getPaginationRange() {
        const range = [];
        const delta = 2; // Número de páginas antes e depois da atual

        for (let i = Math.max(2, this.currentPage - delta); i <= Math.min(this.lastPage - 1, this.currentPage + delta); i++) {
            range.push(i);
        }

        if (this.currentPage - delta > 2) {
            range.unshift('...');
        }

        if (this.currentPage + delta < this.lastPage - 1) {
            range.push('...');
        }

        range.unshift(1);
        if (this.lastPage !== 1) {
            range.push(this.lastPage);
        }

        return range;
    },

    modalRepasse(dados){
        this.dadosModal = dados;
        $('#IdSituacao').val(dados.situacao).trigger('change');
        $('#modalDadosRepasse').modal('toggle');
        console.log(this.dadosModal);

    },

    saveRepasse(){

        if(this.selectedEscalas.length === 0){
            toastr['warning']('Selecione pelo menos uma escala para gerar o repasse');
            return;
        }

        const formData = new FormData(document.getElementById('form-Repasse'));

        // Adicionar as escalas selecionadas
        /*
        this.selectedEscalas.forEach((escalaId, index) => {
            formData.append(`escalas[${index}]`, escalaId);
        });
        */

        this.loadingProducao = true;

        axios.post('/rpclinica/producao-medica-repasse', formData)
            .then((res) => {
                console.log(res.data);
                toastr['success'](res.data.message || 'Repasse criado com sucesso!');
                $('#modalCadastro').modal('hide');

                // Limpar formulário e seleções
                document.getElementById('form-Repasse').reset();
                $('#form-Repasse #IdProfissional').val(null).trigger('change');
                this.profissional = null;
                this.selectedEscalas = [];
                this.selectAll = false;
                this.QueryEscala = null;
                this.data_comp = null;
                // Atualizar a listagem
                this.getProducoes();
            })
            .catch((err) => {
                console.error('Erro ao salvar repasse:', err);
                if(err.response && err.response.data && err.response.data.message){
                    toastr['error'](err.response.data.message[0]);
                } else {
                    toastr['error']('Erro ao salvar repasse');
                }
            })
            .finally(() => {
                this.loadingProducao = false;
            });
    },

    editRepasse(){
        if(!this.dadosModal || !this.dadosModal.cd_repasse){
            toastr['error']('Nenhum repasse selecionado');
            return;
        }

        // Validar campos obrigatórios

        const cd_repasse = this.dadosModal.cd_repasse;

        // Coletar dados do formulário
        const dt_previsao_input = document.querySelector('#modalDadosRepasse input[name="dt_previsao"]');
        const vl_repasse_input = document.querySelector('#modalDadosRepasse input[name="valor"]');
        const dt_pagamento = document.querySelector('#modalDadosRepasse input[name="dt_pagamento"]');
        const situacao = document.querySelector('#modalDadosRepasse #IdSituacao');
        const obs = document.querySelector('#modalDadosRepasse textarea[name="obs"]');

        // Remover formatação do valor (R$ 1.234,56 -> 1234.56)
        let valor = '';
        if(vl_repasse_input && vl_repasse_input.value){
            valor = vl_repasse_input.value
                .replace('R$', '')
                .replace(/\s/g, '')
                .replace(/\./g, '')
                .replace(',', '.');
        }

        this.loadingProducaoModal = true;


        const formData = new FormData(document.querySelector('#form-pagamento-repasse'));
        formData.append('_method', 'PUT');
        formData.append('dt_previsao', dt_previsao_input?.value ||  '');
        formData.append('vl_repasse', valor);
        formData.append('dt_pagamento', dt_pagamento?.value || '');
        formData.append('situacao', situacao?.value || '');
        formData.append('obs', obs?.value || '');

        axios.post(`/rpclinica/producao-medica-repasse/${cd_repasse}`, formData)
            .then((res) => {
                console.log(res.data);
                toastr['success'](res.data.message || 'Repasse atualizado com sucesso!');
                $('#modalDadosRepasse').modal('hide');
                this.dadosModal = null;
                // Atualizar a listagem
                this.getProducoes();
            })
            .catch((err) => {
                console.error('Erro ao atualizar repasse:', err);
                if(err.response && err.response.data && err.response.data.message){
                    toastr['error'](err.response.data.message[0]);
                } else {
                    toastr['error']('Erro ao atualizar repasse');
                }
            })
            .finally(() => {
                this.loadingProducaoModal = false;
            });
    },

    deleteRepasse(){
        if(!this.dadosModal || !this.dadosModal.cd_repasse){
            toastr['error']('Nenhum repasse selecionado');
            return;
        }

        const cd_repasse = this.dadosModal.cd_repasse;
        const nm_profissional = this.dadosModal.profissional?.nm_profissional || 'Profissional';

        Swal.fire({
            title: 'Confirmar Exclusão',
            html: `Deseja realmente deletar o repasse <b>#${cd_repasse}</b> do profissional <b>${nm_profissional}</b>?<br><br><small class="text-muted">Esta ação não poderá ser desfeita.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22baa0',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sim, deletar!',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.loadingProducao = true;

                axios.delete(`/rpclinica/producao-medica-repasse/${cd_repasse}`)
                    .then((res) => {
                        console.log(res.data);
                        toastr['success'](res.data.message || 'Repasse deletado com sucesso!');
                        $('#modalDadosRepasse').modal('hide');
                        this.dadosModal = null;
                        // Atualizar a listagem
                        this.getProducoes();
                    })
                    .catch((err) => {
                        console.error('Erro ao deletar repasse:', err);
                        if(err.response && err.response.data && err.response.data.message){
                            toastr['error'](err.response.data.message[0]);
                        } else {
                            toastr['error']('Erro ao deletar repasse');
                        }
                    })
                    .finally(() => {
                        this.loadingProducao = false;
                    });
            }
        });
    },

    deletePagamento(){
        if(!this.dadosModal || !this.dadosModal.cd_repasse){
            toastr['error']('Nenhum repasse selecionado');
            return;
        }

        const cd_repasse = this.dadosModal.cd_repasse;
        const nm_profissional = this.dadosModal.profissional?.nm_profissional || 'Profissional';

        Swal.fire({
            title: 'Confirmar Remoção do Pagamento',
            html: `Deseja realmente remover o pagamento do repasse <b>#${cd_repasse}</b> do profissional <b>${nm_profissional}</b>?<br><br><small class="text-muted">A situação será alterada para Confirmada e a data de pagamento será removida.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22baa0',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sim, remover!',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.loadingProducaoModal = true;

                axios.put(`/rpclinica/producao-medica-repasse-deletar-pagamento/${cd_repasse}`)
                    .then((res) => {
                        console.log(res.data);
                        toastr['success'](res.data.message || 'Pagamento removido com sucesso!');
                        // Atualizar o modal com os novos dados
                        this.dadosModal.dt_pagamento = null;
                        this.dadosModal.situacao = 'Confirmada';
                        $('#IdSituacao').val('Confirmada').trigger('change');
                        document.querySelector('#modalDadosRepasse input[name="dt_pagamento"]').value = '';
                        // Atualizar a listagem
                        this.getProducoes(this.currentPage);
                    })
                    .catch((err) => {
                        console.error('Erro ao remover pagamento:', err);
                        if(err.response && err.response.data && err.response.data.message){
                            toastr['error'](err.response.data.message[0]);
                        } else {
                            toastr['error']('Erro ao remover pagamento');
                        }
                    })
                    .finally(() => {
                        this.loadingProducaoModal = false;
                    });
            }
        });
    },

    getPlanilhas(){
        console.log
        $('#modalPlanilhas').modal('toggle');
    },

    modalConfigRepasse(){
        axios.get('/rpclinica/escalas-config-repasse')
            .then(response => {
                if (response.data.query) {
                    this.perc_nf = this.formatDecimal(response.data.query.perc_nf) || '';
                } else {
                    this.perc_nf = '';
                }
            })
            .catch(error => {
                console.log('Erro ao carregar configuração:', error);
                this.perc_nf = '';
            })
            .finally(() => {
                $('#repasse-config').modal('toggle');
            });
    },

    formatDecimal(value) {
        if (!value || value === '') return '';
        // Remove tudo exceto números, vírgula e ponto
        let num = value.toString().replace(/[^\d,\.]/g, '');
        // Substitui vírgula por ponto
        num = num.replace(',', '.');
        // Converte para número e formata com 2 casas decimais
        let parsed = parseFloat(num);
        if (isNaN(parsed)) return '';
        return parsed.toFixed(2).replace('.', ',');
    },

    formatPercNf() {
        if (this.perc_nf) {
            this.perc_nf = this.formatDecimal(this.perc_nf);
        }
    },

    storeConfigRepasse(){
        const formData = new FormData(document.getElementById('form-config-repasse'));

        axios.post('/rpclinica/escalas-config-repasse', formData)
            .then(response => {
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso!',
                    text: response.data.message || 'Configuração salva com sucesso!',
                    timer: 3000
                });
                $('#repasse-config').modal('hide');
            })
            .catch(error => {
                const message = error.response?.data?.message?.[0] || 'Erro ao salvar configuração';
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: message
                });
            });
    },


    excluirComprovante(dados){
        if(!dados || !dados.cd_repasse){
            toastr['error']('Repasse não encontrado');
            return;
        }

        Swal.fire({
            title: 'Excluir comprovante?',
            text: 'Esta ação remove o arquivo do armazenamento.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22baa0',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }

            this.loadingProducaoModal = true;

            let formData = new FormData();
            formData.append('cd_repasse', dados.cd_repasse);

            axios.post('/rpclinica/delete-comprovante', formData)
                .then((res) => {
                    toastr['success'](res.data.message || 'Comprovante removido com sucesso!');

                    if (this.dadosModal) {
                        this.dadosModal.caminho_comprovante = null;
                        this.dadosModal.arq_comprovante = null;
                    }

                    const imageInput = document.querySelector('#modalDadosRepasse input[name="image"]');
                    if (imageInput) {
                        imageInput.value = '';
                    }

                    this.getProducoes(this.currentPage);
                })
                .catch((err) => {
                    const message = err.response?.data?.message?.[0] || 'Erro ao excluir comprovante';
                    toastr['error'](message);
                })
                .finally(() => {
                    this.loadingProducaoModal = false;
                });
        });
    },

}));



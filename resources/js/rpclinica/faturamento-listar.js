import axios from 'axios';
import moment from 'moment';


Alpine.data('app', () => ({
    query: [],
    dataFaturamento: [],
    dataConta: {
        guia: [],
    },
    currentGuia: {
        nr_guia: '',
        senha: '',
        dt_solicitacao: '',
        tp_guia: '',
        situacao: '',
        itens: [],
        movimento_guia: [],
        cd_agendamento_guia: null,
    },
    idxConta: null,
    idxGuia: 0,
    loadingModal: false,
    paginatedData: [],
    paginatedDataFaturamento: [],
    retornoLista: [],
    loadingPesq: false,
    buttonSalvar: " <i class='fa fa-check'></i>  Salvar ",
    buttonPesquisar: "  <span class='glyphicon glyphicon-search' aria-hidden='true'></span> ",
    buttonTempleatePesquisar: "  <span class='glyphicon glyphicon-search' aria-hidden='true'></span> ",
    currentPage: 1,
    totalPages: 0,
    currentPageFaturamento: 1,
    totalPagesFaturamento: 0,
    totalLinhas:0,
    itemsPerPage: 50,
    loadingAcao: null,
    dadosItem: null,

    init() {
        $(document)
            .off('change.faturamentoItemGuia', '#ModalGuia #idItemGuia')
            .on('change.faturamentoItemGuia', '#ModalGuia #idItemGuia', (evt) => {
                const selectedId = $(evt.currentTarget).val();

                if (!selectedId) {
                    this.dadosItem = {
                        qtde: '',
                        vl_item: '',
                        vl_total: '',
                    };
                    return;
                }

                axios.get(`/rpclinica/json/faturamento-item/${selectedId}`)
                    .then((res) => {
                        this.dadosItem = res.data.item ?? null;
                    })
                    .catch((err) => {
                        toastr['error'](this.getErrorMessage(err), 'Erro');
                    });
            });
        //this.getPage();
        this.getPageFaturamento();
    },

    formatMoney(value) {
        if (value === null || value === undefined || value === '') {
            return '';
        }

        let normalized = value;



        const number = Number(normalized);

        if (Number.isNaN(number)) {
            return value;
        }

        return number.toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    },

    getErrorMessage(err, fallback = 'Erro ao processar a solicitacao.') {
        return err?.response?.data?.message || err?.message || fallback;
    },

    createEmptyGuia() {
        return {
            nr_guia: '',
            senha: '',
            dt_solicitacao: '',
            tp_guia: '',
            situacao: '',
            itens: [],
            movimento_guia: [],
            cd_agendamento_guia: null,
        };
    },

    normalizeContaData(dados) {
        const conta = JSON.parse(JSON.stringify(dados ?? {}));

        if (!Array.isArray(conta.guia)) {
            conta.guia = [];
        }

        if (!conta.guia.length) {
            conta.guia.push(this.createEmptyGuia());
        }

        return conta;
    },

    syncCurrentGuia() {
        if (this.dataConta?.guia?.[this.idxGuia]) {
            this.currentGuia = this.dataConta.guia[this.idxGuia];
            return;
        }

        this.currentGuia = this.createEmptyGuia();
    },

    goToPageFaturamento(page) {
        if (page >= 1 && page <= this.totalPagesFaturamento) {
            this.currentPageFaturamento = page;
            this.getPageFaturamento();
        }
    },

    goToPageFaturamento(page) {
        if (page >= 1 && page <= this.totalPagesFaturamento) {
            this.currentPageFaturamento = page;
            this.getPageFaturamento();
        }
    },

    nextPageFaturamento() {
        if (this.currentPageFaturamento < this.totalPagesFaturamento) {
            this.currentPageFaturamento++;
            this.getPageFaturamento();
        }
    },

    previousPageFaturamento() {
        if (this.currentPageFaturamento > 1) {
            this.currentPageFaturamento--;
            this.getPageFaturamento();
        }
    },

    getPageFaturamento(){
        this.loadingPesq = true;
        this.buttonPesquisar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i>  ";

        let form = new FormData(document.querySelector('#form-parametros-faturamento'));

        axios.post(`/rpclinica/json/faturamento-atend-json?page=${ this.currentPageFaturamento }&itemsPerPage=${ this.itemsPerPage }`, form)
            .then((res) => {
                this.paginatedDataFaturamento = res.data.query.data ?? [];
                this.totalPagesFaturamento = res.data.query.last_page ?? 0;
                this.totalLinhasFaturamento = res.data.query.total ?? 0;

            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                this.buttonPesquisar = this.buttonTempleatePesquisar;
                this.loadingPesq = false;
            });
    },

    syncModalSelect(selector, field) {
        const $select = $(selector);

        if (!$select.length) {
            return;
        }

        if (this.idxGuia === null || !this.dataConta?.guia?.[this.idxGuia]) {
            return;
        }

        const guiaSelecionada = this.dataConta.guia[this.idxGuia];

        $select.off('.faturamentoGuia');

        if ($.fn.select2 && !$select.data('select2')) {
            $select.select2();
        }

        $select.val(guiaSelecionada[field] ?? '').trigger('change');

        $select.on('change.faturamentoGuia', () => {
            guiaSelecionada[field] = $select.val();
        });
    },

    refreshItemGuiaSelect() {
        const $select = $('#ModalGuia #idItemGuia');

        if (!$select.length) {
            return;
        }

        if ($select.data('select2')) {
            $select.select2('destroy');
        }

        $select.select2();
        $select.val('').trigger('change');
    },

    syncItemGuiaDados() {
        const $select = $('#ModalGuia #idItemGuia');

        if (!$select.length) {
            return;
        }

        $select.off('.itemGuiaDados');
        $select.on('change.itemGuiaDados', () => {
            const selected = $select.find('option:selected');

            this.dadosItem = {
                qtde: selected.data('qtde') ?? '',
                vl_item: selected.data('valor') ?? '',
                vl_total: selected.data('total') ?? '',
            };
        });

        if (!$select.val()) {
            this.dadosItem = {
                qtde: '',
                vl_item: '',
                vl_total: '',
            };
        }
    },

    syncGuiaHeaderFields() {
        const guiaAtual = this.dataConta?.guia?.[this.idxGuia];

        if (!guiaAtual) {
            return;
        }

        const $tpGuia = $('#idTpGuia');
        const $situacao = $('#ModalGuia #idSituacaoGuia');

        if ($tpGuia.length) {
            guiaAtual.tp_guia = $tpGuia.val() ?? '';
        }

        if ($situacao.length) {
            guiaAtual.situacao = $situacao.val() ?? '';
        }

        this.currentGuia = guiaAtual;
    },

    syncItensFormChecks() {
        const form = document.querySelector('#form-item-guia');

        if (!form) {
            return;
        }

        const guiaAtual = Number(this.currentGuia?.cd_agendamento_guia ?? 0);
        const itensMap = new Map((this.dataConta.itens ?? []).map((item) => [String(item.cd_agendamento_item), item]));

        form.querySelectorAll('input[name="cd_item[]"]').forEach((input) => {
            const item = itensMap.get(input.value);

            if (!item) {
                input.checked = false;
                input.disabled = false;
                return;
            }

            const guiaItem = item.cd_agendamento_guia === null ? null : Number(item.cd_agendamento_guia);
            input.checked = guiaItem === guiaAtual;
            input.disabled = guiaItem !== null && guiaItem !== guiaAtual;
        });
    },

    clickModal(dados,index) {
        console.log(dados);
        this.dadosItem = null;
        this.dataConta = this.normalizeContaData(dados);
        this.idxConta = index;
        this.idxGuia = 0;
        this.syncCurrentGuia();
        this.syncItemGuiaDados();
        console.log('Modal aberto para conta:');
        console.log(this.dataConta.itens);

    },

    clickModalGuia(dados,index,idx_guia) {

        console.log(dados);
        this.dadosItem = null;
        this.dataConta = this.normalizeContaData(dados);
        this.idxConta = index;
        this.idxGuia = Number.isInteger(idx_guia) ? idx_guia : 0;


        if (!this.dataConta.guia[this.idxGuia]) {
            this.idxGuia = 0;
        }

        this.syncCurrentGuia();

        this.$nextTick(() => {
            const formItemGuia = document.querySelector('#form-item-guia');

            if (formItemGuia) {
                formItemGuia.reset();
            }

            this.syncModalSelect('#idTpGuia', 'tp_guia');
            this.syncModalSelect('#ModalGuia #idSituacaoGuia', 'situacao');
            setTimeout(() => {
                this.refreshItemGuiaSelect();
            }, 0);
            this.syncItensFormChecks();
            this.syncItemGuiaDados();
        });
        console.log('Modal aberto para Guia:');
        console.log(this.dataConta.itens);
    },

    storefaturamento(){
        this.syncGuiaHeaderFields();
        const guiaAtual = this.dataConta?.guia?.[this.idxGuia];

        if (!guiaAtual) {
            toastr['error']('Guia selecionada nao encontrada para salvar.', 'Erro');
            return;
        }

        if (!guiaAtual.cd_agendamento_guia) {
            toastr['error']('Guia sem identificador para salvar.', 'Erro');
            return;
        }

        this.loadingAcao = "Salvando Informação...";
        $('.absolute-loading').show();

        const payload = {
            nr_guia: guiaAtual.nr_guia ?? '',
            senha: guiaAtual.senha ?? '',
            dt_solicitacao: guiaAtual.dt_solicitacao ?? '',
            tp_guia: guiaAtual.tp_guia ?? '',
            situacao: guiaAtual.situacao ?? '',
        };

        axios.post(`/rpclinica/json/faturamento-store/${guiaAtual.cd_agendamento_guia}`, payload)
            .then((res) => {
                console.log(res.data.query);
                this.dataConta.guia[this.idxGuia] = res.data.query ?? [];

                if (this.paginatedDataFaturamento?.[this.idxConta]?.guia?.[this.idxGuia] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].guia[this.idxGuia] = res.data.query ?? [];
                }

                this.syncCurrentGuia();
                this.syncItemGuiaDados();

                toastr['success'](res.data.message);

            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                $('.absolute-loading').hide();
            });

    },

    addItemGuia(){

        this.loadingAcao = "Salvando Informação...";
        $('.absolute-loading').show();

        let form = new FormData(document.querySelector('#form-item-guia'));
        axios.post(`/rpclinica/json/faturamento-add-itens-guia/${this.dataConta.cd_agendamento}`, form)
            .then((res) => {

                this.dataConta.itens = res.data.itens ?? [];



                if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].itens = res.data.itens ?? [];
                }

                this.dataConta.guia[this.idxGuia] = res.data.query ?? [];

                if (this.paginatedDataFaturamento?.[this.idxConta]?.guia?.[this.idxGuia] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].guia[this.idxGuia] = res.data.query ?? {};
                }

                this.syncCurrentGuia();
                this.$nextTick(() => {
                    this.syncItensFormChecks();
                });

                toastr['success'](res.data.message);
            })

            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                $('.absolute-loading').hide();
                console.log(this.dataConta);
            });

    },

    recebeGuiaFaturamento(){

        const guiaAtual = this.dataConta?.guia?.[this.idxGuia];

        if (!guiaAtual) {
            toastr['error']('Guia selecionada nao encontrada para receber movimento.', 'Erro');
            return;
        }

        if (!guiaAtual.cd_agendamento_guia) {
            toastr['error']('Guia sem identificador para receber movimento.', 'Erro');
            return;
        }

        this.loadingAcao = "Recebendo Guia...";
        $('.absolute-loading').show();

        const formEl = document.querySelector('#form-Guia-Recebe');
        let form = new FormData(formEl);
        form.append('vl_movimento', form.get('vl_movimento').replace(/\./g, '').replace(',', '.'));
        form.append('cd_guia', guiaAtual.cd_agendamento_guia);
        axios.post(`/rpclinica/json/faturamento-recebe-guia`, form)
            .then((res) => {
                toastr['success'](res.data.message);
                const guiaAtualizada = res.data.query ?? {};


                if (this.paginatedDataFaturamento?.[this.idxConta]?.guia?.[this.idxGuia] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].guia[this.idxGuia] = guiaAtualizada;
                }

                if (this.dataConta?.guia?.[this.idxGuia] !== undefined) {
                    this.dataConta.guia[this.idxGuia] = guiaAtualizada;
                }

                this.dataConta.itens = res.data.itens ?? [];

                if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].itens = res.data.itens ?? [];
                }

                this.syncCurrentGuia();

                if (formEl) {
                    formEl.reset();
                }

                const $itemGuia = $('#ModalGuia #idItemGuia');
                if ($itemGuia.length) {
                    $itemGuia.val('').trigger('change');
                }

                const $tpMovimento = $('#idTpMovimento');
                if ($tpMovimento.length) {
                    $tpMovimento.val('').trigger('change');
                }

                this.dadosItem = {
                    qtde: '',
                    vl_item: '',
                    vl_total: '',
                };
            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                $('.absolute-loading').hide();
            });

    },

    deleteMovimento(codigo){
        const guiaAtual = this.dataConta?.guia?.[this.idxGuia];

        if (!guiaAtual) {
            toastr['error']('Guia selecionada nao encontrada para excluir movimento.', 'Erro');
            return;
        }

        if (!guiaAtual.cd_agendamento_guia) {
            toastr['error']('Guia sem identificador para excluir movimento.', 'Erro');
            return;
        }

        Swal.fire({
            title: 'Confirmar Exclusão',
            text: 'Tem certeza que deseja excluir este movimento?',
            icon: 'warning',
            target: document.body,
            zIndex: 200001,
            didOpen: () => {
                const container = Swal.getContainer();

                if (container) {
                    container.style.zIndex = '200002';
                }
            },
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                this.loadingAcao = "Excluindo Movimento...";
                $('.absolute-loading').show();

                axios.delete(`/rpclinica/json/faturamento-delete-movimento/${codigo}/${guiaAtual.cd_agendamento_guia}`)
                    .then((res) => {
                        toastr['success'](res.data.message);
                        const guiaAtualizada = res.data.query ?? {};


                        if (this.paginatedDataFaturamento?.[this.idxConta]?.guia?.[this.idxGuia] !== undefined) {
                            this.paginatedDataFaturamento[this.idxConta].guia[this.idxGuia] = guiaAtualizada;
                        }

                        if (this.dataConta?.guia?.[this.idxGuia] !== undefined) {
                            this.dataConta.guia[this.idxGuia] = guiaAtualizada;
                        }

                        this.syncCurrentGuia();

                    })
                    .catch((err) => {
                        toastr['error'](this.getErrorMessage(err), 'Erro');
                    })

                    .finally(() => {
                        $('.absolute-loading').hide();
                    });
            }
        });

    },

    submitItensConta(){

        this.loadingAcao = "Salvando Informação...";
        $('.absolute-loading').show();

        const formEl = document.querySelector('#form-Conta-Itens');
        let form = new FormData(formEl);
        form.append('vl_item', form.get('vl_item').replace(/\./g, '').replace(',', '.'));
        axios.post(`/rpclinica/json/conta-item/${this.dataConta.cd_agendamento}`, form)
            .then((res) => {

                 console.log(res.data);

                this.dataConta.itens = res.data.itens ?? [];

                if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].itens = res.data.itens ?? [];
                    this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];
                }

                if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].itens = res.data.itens ?? [];
                    this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];
                }

                this.dataConta.guia = res.data.query ?? [];
                this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];

                if (formEl) {
                    formEl.reset();
                }

                const $itemGuia = $('#ModalAtendimento #idGuia');
                if ($itemGuia.length) {
                    $itemGuia.val('').trigger('change');
                }

                const $tpMovimento = $('#ModalAtendimento #idItemGuia');
                if ($tpMovimento.length) {
                    $tpMovimento.val('').trigger('change');
                }

                toastr['success'](res.data.message);

                console.log('Funcao submitItensConta:');
                console.log(this.dataConta.itens);
            })

            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                $('.absolute-loading').hide();
            });

    },

    deleteItemConta(codigo){

        Swal.fire({
            title: 'Confirmar Exclusão',
            text: 'Tem certeza que deseja excluir este Item da conta?',
            icon: 'warning',
            target: document.body,
            zIndex: 200001,
            didOpen: () => {
                const container = Swal.getContainer();

                if (container) {
                    container.style.zIndex = '200002';
                }
            },
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                this.loadingAcao = "Excluindo Item da conta...";
                $('.absolute-loading').show();

                axios.delete(`/rpclinica/json/delete-item/${codigo}`)
                    .then((res) => {

                        toastr['success'](res.data.message);
                        this.dataConta.itens = res.data.itens ?? [];

                        if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                            this.paginatedDataFaturamento[this.idxConta].itens = res.data.itens ?? [];
                            this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];
                        }

                        this.dataConta.guia = res.data.query ?? [];
                        this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];
                        console.log('Funcao deleteItemConta:');
                        console.log(this.dataConta.itens);

                    })
                    .catch((err) => {
                        toastr['error'](this.getErrorMessage(err), 'Erro');
                    })

                    .finally(() => {
                        $('.absolute-loading').hide();
                    });
            }
        });

    },

    submitItensGuia(){

        this.loadingAcao = "Salvando Informação...";
        $('.absolute-loading').show();


        const formEl = document.querySelector('#form-Guia-Itens');
        let form = new FormData(formEl);
        axios.post(`/rpclinica/json/Guia-item/${this.dataConta.cd_agendamento}`, form)
            .then((res) => {

                 console.log(res.data);

                this.dataConta.itens = res.data.itens ?? [];
                this.dataConta.guia = res.data.query ?? [];

                if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta].itens = res.data.itens ?? [];
                    this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];
                }

                this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];

                this.syncCurrentGuia();
                this.syncItemGuiaDados();

                if (formEl) {
                    formEl.reset();
                }

                const $idTipo = $('#ModalAtendimento #idTipo');
                if ($idTipo.length) {
                    $idTipo.val('').trigger('change');
                }

                const $idSituacao = $('#ModalAtendimento #idSituacao');
                if ($idSituacao.length) {
                    $idSituacao.val('').trigger('change');
                }

                const $idItensGuia = $('#ModalAtendimento #idItensGuia');
                if ($idItensGuia.length) {
                    $idItensGuia.val('').trigger('change');
                }

                toastr['success'](res.data.message);
            })

            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                $('.absolute-loading').hide();
                console.log(this.dataConta);
            });

    },

    deleteItemGuia(codigo){

        Swal.fire({
            title: 'Confirmar Exclusão',
            text: 'Tem certeza que deseja excluir esta Guia?',
            icon: 'warning',
            target: document.body,
            zIndex: 200001,
            didOpen: () => {
                const container = Swal.getContainer();

                if (container) {
                    container.style.zIndex = '200002';
                }
            },
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                this.loadingAcao = "Excluindo Guia...";
                $('.absolute-loading').show();

                axios.delete(`/rpclinica/json/delete-guia-item/${codigo}`)
                    .then((res) => {
                        toastr['success'](res.data.message);

                        this.dataConta.itens = res.data.itens ?? [];

                        if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                            this.paginatedDataFaturamento[this.idxConta].itens = res.data.itens ?? [];
                            this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];
                        }

                        this.dataConta.guia = res.data.query ?? [];
                        this.paginatedDataFaturamento[this.idxConta].guia = res.data.query ?? [];

                        this.syncCurrentGuia();
                        this.syncItemGuiaDados();

                    })
                    .catch((err) => {
                        toastr['error'](this.getErrorMessage(err), 'Erro');
                    })

                    .finally(() => {
                        $('.absolute-loading').hide();
                    });
            }
        });

    },

    impressaoGuiaFaturamento(codigo){
        window.open(`/rpclinica/faturamento-impressao-guia/${codigo}`, '_blank');
    },
    impressaoGuiaRecebimento(codigo){
        window.open(`/rpclinica/impressao-guia-receb/${codigo}`, '_blank');
    },

    recalcularConta(dados){
        this.loadingAcao="Recalculando Conta";
        this.loading = true;
        axios.post(`/rpclinica/json/tesouraria-recalcular/${dados.cd_agendamento}?faturamento=S`)
            .then((res) => {
                console.log(res.data);
                this.dataConta = res.data.itens ?? [];
                if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                    this.paginatedDataFaturamento[this.idxConta] = res.data.itens ?? [];
                }

                toastr["success"]("Conta recalculada com sucesso");
            })
            .catch((err) => {
                toastr["error"](err.response.data.message);
            })
            .finally(() => this.loading = false);
    },

    fecharAbrirConta(dados,tipo){
        if(tipo=='F'){
            var texto="Tem certeza que deseja fechar essa Conta?";
            var textoAcao = "Fechando a Conta";
            var textoFinal = "Conta fechada com sucesso";
        }
        if(tipo=='A'){
            var texto="Tem certeza que deseja reabrir essa Conta?";
            var textoAcao = "Reabrindo a Conta";
            var textoFinal = "Conta reaberta com sucesso";
        }
        Swal.fire({
            title: 'Confirmação',
            text: texto,
            icon: 'warning',
            target: document.body,
            zIndex: 200001,
            didOpen: () => {
                const container = Swal.getContainer();

                if (container) {
                    container.style.zIndex = '200002';
                }
            },
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {

                this.loadingAcao=textoAcao;
                console.log(dados);
                this.loading = true;
                axios.post(`/rpclinica/json/tesouraria-fechar-conta/${dados.cd_agendamento}/${tipo}?faturamento=S`)
                    .then((res) => {
                        console.log(res.data);
                        this.dataConta = res.data.itens ?? [];
                        if (this.paginatedDataFaturamento?.[this.idxConta] !== undefined) {
                            this.paginatedDataFaturamento[this.idxConta] = res.data.itens ?? [];
                        }
                        toastr["success"](textoFinal);
                    })
                    .catch((err) => parseErrorsAPI(err))
                    .finally(() => this.loading = false);
            }
        });


    },

}));

$(document).ready(() => {
    $('#modal-resumo-paciente,#modal-historico-paciente').modal({
        backdrop: 'static',
        show: false
    });

    $('#ModalGuia').on('hide.bs.modal', function () {
        const activeEl = document.activeElement;

        if (activeEl && this.contains(activeEl) && typeof activeEl.blur === 'function') {
            activeEl.blur();
        }
    });
})

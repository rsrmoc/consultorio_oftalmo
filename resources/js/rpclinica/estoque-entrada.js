Alpine.data('app', () => ({
    lotes: [],
    inputsEntrada: {
        cd_produto: null,
        unidade: null,
        unidade_text: null,
        cd_lote_produto: null,
        qtde: null,
        valor: null
    },
    produtosEntrada: [],
    inputsLoteRequired: false,
    inputsLote: {
        nm_lote: null,
        cd_produto: null,
        validade: null
    },
    loadingModalLote: false,

    init() {
        this.lotes = lotes;
        if (typeof entradaProdutos !== 'undefined') {
            this.produtosEntrada = entradaProdutos
        }
        $('#select-formulario-produto').on('select2:select', (evt) => {
            console.log(evt.params.data.id)
            this.inputsEntrada.cd_produto = evt.params.data.id
            this.inputsLoteRequired = (evt.params.data.element.dataset.lote == 'S')
            this.changeOptionsInputLotes()
        })

        $('#select-formulario-unidade').on('select2:select', (evt) => {

            this.inputsEntrada.unidade = evt.params.data.id ?? ''
            this.inputsEntrada.unidade_text = evt.params.data.element.dataset.unidade ?? ''
        })

        $('#entradaLotes').on('select2:select', (evt) => {
            this.inputsEntrada.cd_lote_produto = evt.params.data.id
        })

        // modal cadastro de lotes
        $(this.$refs.modalLote).on('hidden.bs.modal', () => {
            this.inputsLote = {
                nm_lote: null,
                cd_produto: null,
                validade: null
            };
            $(this.$refs.inputProdutoModalLotes).val(null).trigger('change');
        })

        $(this.$refs.inputProdutoModalLotes).on('select2:select', (evt) => this.inputsLote.cd_produto = evt.params.data.id)


    },

    submit() {
        if (this.produtosEntrada.length == 0) {
            toastr['error']('Adicione no mínimo 1 produto!')
            return;
        }

        this.$refs.formEntrada.submit();
    },
    changeOptionsInputLotes() {
        console.log(this.inputsEntrada)
        console.log(this.lotes)
        let lotesOptions = this.lotes.filter((lote) => lote.cd_produto == this.inputsEntrada.cd_produto);

        lotesOptions = lotesOptions.map((lote) => ({id: lote.cd_lote, text: lote.nm_lote}));
        lotesOptions.unshift({ id: '', text: 'SELECIONE'});

        console.log(lotesOptions)
        $('#entradaLotes').empty().trigger('change');
        $('#entradaLotes').select2({
            data: lotesOptions
        });
    },

    openModalLote: () => $('#modal-lote').modal('show'),

    addLoteProduto() {
        this.loadingModalLote = true

        axios.post('/rpclinica/json/produto-lote', this.inputsLote)
            .then((res) => {
                this.lotes.push(res.data.lote);
                this.changeOptionsInputLotes()
                toastr['success'](res.data.message);
                $(this.$refs.modalLote).modal('hide')
            })
            .catch((err) => toastr['error'](err.response.data.message))
            .finally(() => this.loadingModalLote = false)
    },

    addEntradaProduto() {
        if (this.inputsLoteRequired && !this.inputsEntrada.cd_lote_produto) {
            toastr['error']('Escolha um lote!');
            return;
        }

        this.produtosEntrada.push(Object.assign({}, this.inputsEntrada))
        this.inputsEntrada = {
            cd_produto: null,
            unidade: null,
            cd_lote_produto: null,
            qtde: null,
            valor: null
        }

        $('#select-formulario-produto').val(null).trigger('change');
        $('#select-formulario-unidade').val(null).trigger('change');

        $('#entradaLotes').empty().trigger('change');
        $('#entradaLotes').select2({ data: [{id: '', text:'SELECIONE'}] });
    },

    maskValor4Casas(input) {
        const [inteiro, decimal = ''] = String(input).split(',');
        const inteiroLimpo = (inteiro || '').replace(/\D/g, '').slice(0, 15);
        const decimalLimpo = decimal.replace(/\D/g, '').slice(0, 4);

        if (String(input).includes(',')) {
            return `${'9'.repeat(Math.max(inteiroLimpo.length, 1))},${'9'.repeat(Math.max(decimalLimpo.length, 1))}`;
        }

        return '9'.repeat(Math.max(inteiroLimpo.length, 1));
    },

    nomeDoProduto(cdProduto) {
        return produtos.find((produto) => produto.cd_produto == cdProduto)?.nm_produto
    },
    nomeDoLote(cdLote) {
        if (!cdLote) return '<label class="label label-warning">Lote não Info.</label>';

        return lotes.find((lote) => lote.cd_lote == cdLote)?.nm_lote
    },

    delete_entrada(url, el) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir essa entrada?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.post(url)
                    .then((res) => {
                        toastr['success'](res?.data?.message ?? 'Entrada excluída com sucesso!');

                        const row = document.querySelector(el);
                        if (row) row.remove();
                    })
                    .catch((err) => toastr['error'](err?.response?.data?.message ?? 'Não foi possível excluir a entrada.'))
            }
        });
    },


    deleteEntradaProduto(indice) {

        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir esse agendamento?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                if (this.produtosEntrada[indice].cd_entrada_produto) {
                    axios.post(`/rpclinica/estoque-entrada-prod-delete/${this.produtosEntrada[indice].cd_entrada_produto}`)
                        .then((res) => {
                            toastr['success']('Entrada do produto excluída com sucesso!')
                            this.produtosEntrada.splice(indice, 1)
                        })
                        .catch((err) => toastr['error'](err.response.data.message))
                    return;
                }

                this.produtosEntrada.splice(indice, 1)
            }
        });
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
}))

$(document).ready(() => {
    $('#modal-lote').modal({
        backdrop: 'static',
        show: false
    })
})

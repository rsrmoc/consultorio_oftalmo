import axios from 'axios';
import moment from 'moment';



Alpine.data('app', () => ({
    INDEX: null,
    loading: false,
    loadingAcao: null,
    horarios: null,
    tituloModal: null,
    modalConta: null,
    modalRecebimento: null,
    valorConta: 0,
    modalCompleto: { boleto: [] },
    resumo: null,

    buttonGerarAtend: ' <i  class="fa fa-check"></i> Gerar Atendimento ',
    tempGerarAtend: ' <i  class="fa fa-check"></i> Gerar Atendimento ',
    buttonDisabled: false,
    buttonSalvarGuia: ' <span class="glyphicon glyphicon-check" aria-hidden="true"></span> Salvar ',
    buttonSalvarItem: ' <span class="glyphicon glyphicon-check" aria-hidden="true"></span> Salvar ',
    tempSalvar: '<span class="glyphicon glyphicon-check" aria-hidden="true"></span> Salvar ',
    buttonSalvando : " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ",

    classStatus: {
        'Recebido': 'label-recebido',
        'A receber': 'label-warning',
        'Pago': 'label-info',
        'Vencido': 'label-danger',
        'A vencer': 'label-aguardando'
    },
    inputsConta: [],
    inputsLancamentoValorRestante: {
        valor_restante: null
    },
    inputsLancamento: {
        parcelado: false,
        cd_agendamento: null,
        cd_convenio: null,
        cd_empresa: null,
        nm_empresa: null,
        cd_categoria: null,
        cd_conta: null,
        cd_forma: null,
        cd_fornecedor: null,
        cd_setor: null,
        cd_marca: null,
        descricao: null,
        documento: null,
        dt_emissao: null,
        tp_lancamento: 'receita',
        data_vencimento: null,
        data_compra: null,
        valor: null,
        data_pagamento: null,
        valor_pago: null,
        parcelar: false,
        dividir_parcelas: '1',
        periodicidade: 'mensal',
        qtde_parcelas: 1,
        cd_turma: null,
        cd_evento: null,
        data: null,
        profissional: null,
        parcelas: []
    },
    loadingSearch: false,
    loadingLancamento: false,
    loadingSalveFinanceiro: false,
    header_abertas : null,
    header_fechadas : null,
    header_recebidas : null,

    clear() {

        this.inputsLancamento.parcelado =false;
        this.inputsLancamento.cd_conta =null;
        this.inputsLancamento.cd_forma =null;
        this.inputsLancamento.cd_setor =null;
        this.inputsLancamento.cd_marca =null;
        this.inputsLancamento.dt_emissao =null;
        this.inputsLancamento.data_vencimento =null;
        this.inputsLancamento.data_compra =null;
        this.inputsLancamento.valor = null;
        this.inputsLancamento.data_pagamento = null;
        this.inputsLancamento.valor_pago = null;
        this.inputsLancamento.parcelar = false;
        this.inputsLancamento.dividir_parcelas = '1';
        this.inputsLancamento.periodicidade = 'mensal';
        this.inputsLancamento.qtde_parcelas = 1;
        this.inputsLancamento.cd_turma = null;
        this.inputsLancamento.cd_evento = null;
        this.inputsLancamento.parcelas = []

    },

    init() {
        this.getAtendimentos()

    },

    getAtendimentos() {

        this.header_abertas = '<i class="fa fa-refresh fa-spin "></i>';
        this.header_fechadas = '<i class="fa fa-refresh fa-spin color-confirmado "></i>';
        this.header_recebidas = '<i class="fa fa-refresh fa-spin "></i>';
        this.loading = true;
        this.loadingSearch = true;
        let form = new FormData(document.querySelector('#form-horario'));
        axios.post('/rpclinica/json/show-tesouraria', form)
            .then((res) => {
                console.log(res.data);
                this.horarios=res.data.retorno;
                this.resumo = res.data.resumo;
                this.inputsLancamento.cd_empresa = res.data.empresa.cd_empresa;
                this.inputsLancamento.nm_empresa = res.data.empresa.nm_empresa;

                this.inputsLancamento.data= res.data.request.data;
                this.inputsLancamento.profissional= res.data.request.profissional;
                this.header(this.horarios);

            })
            .catch((err) => this.messageDanger = err.response.data.message)
            .finally(() => {
                this.loading = false;
                this.loadingSearch = false;
            });

    },

    clickAtendimento(dados,idx) {


        this.INDEX = idx;
        this.modalConta = dados.itens;
        this.modalCompleto = { ...dados, boleto: dados.boleto ?? [] };
        this.inputsLancamento.descricao = 'Rec. Conta Paciente Atend.: ' + (this.modalCompleto.paciente ? this.modalCompleto.paciente?.nm_paciente : '');
        this.inputsLancamento.cd_agendamento = this.modalCompleto.cd_agendamento;
        this.inputsLancamento.cd_convenio = this.modalCompleto.cd_convenio;
        this.inputsLancamento.cd_categoria = this.modalCompleto.convenio?.categoria?.cd_categoria;
        this.inputsLancamento.cd_fornecedor = this.modalCompleto.convenio?.fornecedor?.cd_fornecedor;
        this.inputsLancamento.documento = this.modalCompleto.cd_agendamento;

        const valorContaNumero = this.parseMoeda(this.modalCompleto.vl_conta);
        const valorContaFormatado = valorContaNumero === null ? '' : this.formatValorPuro(valorContaNumero);
        this.modalCompleto.vl_conta = valorContaFormatado;
        this.inputsLancamento.valor = valorContaFormatado;

        console.log(this.modalCompleto);

    },

    addItem(){
        this.loadingLancamento = true;
        const formEl = document.querySelector('#form-faturamento');
        let form = new FormData(formEl);
        axios.post(`/rpclinica/json/agendamento-item/${this.modalCompleto.cd_agendamento}`, form)
            .then((res) => {
                this.modalConta = res.data.itens ?? [];
                this.horarios[this.INDEX].itens = res.data.itens ?? [];
                formEl?.reset();
                $('#idExame').val('').trigger('change');
                toastr["success"]("Item adicionado com sucesso!");

            })
            .catch((err) => {
                toastr["error"](err.response.data.errors);
            })
            .finally(() => this.loadingLancamento = false);
    },

    excluirItem(ITEM){

        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir esse Item?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
        .then((result) => {

            if (result.isConfirmed) {
                axios.delete(`/rpclinica/json/agendamento-item/${ITEM.cd_agendamento_item}`)
                .then((res) => {
                    this.modalConta = res.data.retorno.itens ?? [];
                this.horarios[this.INDEX].itens = res.data.retorno.itens ?? [];
                    toastr["success"]("Item excluído com sucesso!");
                })
                .catch((err) => toastr['error'](err.response.data.message));
            }

        });
    },

    liberarAtendimento(){
        console.log(this.modalCompleto);
        if(this.modalCompleto.recebido == 'S'){ var texto = 'Tem certeza que deseja bloquear esse atendimento?'}
        if(this.modalCompleto.recebido == 'N'){ var texto = 'Tem certeza que deseja liberar esse atendimento?'}
        Swal.fire({
            title: 'Confirmação',
            text: texto,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {

                this.loading = true;
                axios.post(`/rpclinica/json/liberar-tesouraria-financeiro/${this.modalCompleto.cd_agendamento}`)
                    .then((res) => {
                        console.log(res.data);

                        this.modalCompleto.recebido=res.data.agendamento.recebido;
                        this.modalCompleto.dt_receb=res.data.agendamento.dt_receb;
                        this.modalCompleto.usuario_receb=res.data.agendamento.usuario_receb;

                        this.horarios[this.INDEX].recebido=res.data.agendamento.recebido;
                        this.horarios[this.INDEX].dt_receb=res.data.agendamento.dt_receb;
                        this.horarios[this.INDEX].usuario_receb=res.data.agendamento.usuario_receb;

                        toastr["success"]("Conta liberada com sucesso!");
                    })
                    .catch((err) => parseErrorsAPI(err))
                    .finally(() => this.loading = false);
            }
        });
    },

    excluirLancamentoFinanceiro(dados) {

        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir essa parcela?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {

            if (result.isConfirmed) {

                this.loading = true;
                axios.delete(`/rpclinica/json/tesouraria-excluir-parcela/${dados.cd_documento_boleto}/${dados.cd_agendamento}`)
                    .then((res) => {
                        toastr["success"]("Parcela excluida com sucesso!");
                        this.modalRecebimento = res.data.retorno.boleto;
                        this.inputsConta=res.data.request.dadosConta;
                        this.inputsLancamento.valor_pago = this.inputsConta.vRestante;
                    })
                    .catch((err) => parseErrorsAPI(err))
                    .finally(() => this.loading = false);
            }

        });
    },

    excluirDesconto() {

        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir o Desconto?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {

            if (result.isConfirmed) {

                this.loading = true;
                axios.delete(`/rpclinica/json/tesouraria-excluir-desconto/${this.inputsLancamento.cd_agendamento}`)
                    .then((res) => {
                        toastr["success"]("Desconto excluido com sucesso!");
                        this.inputsConta=res.data.request.dadosConta;
                        this.inputsLancamento.valor_pago = this.inputsConta.vRestante;
                    })
                    .catch((err) => parseErrorsAPI(err))
                    .finally(() => this.loading = false);
            }

        });
    },

    lancarDesconto() {

        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja conceder desconto de R$ " + this.inputsConta.vRestante + " ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {

            if (result.isConfirmed) {

                this.loading = true;
                axios.post(`/rpclinica/json/tesouraria-desconto/${this.inputsLancamento.cd_agendamento}`)
                    .then((res) => {
                        toastr["success"]("Desconto concedido com sucesso!");
                        this.inputsConta=res.data.request.dadosConta;
                        this.inputsLancamento.valor_pago = this.inputsConta.vRestante;
                    })
                    .catch((err) => parseErrorsAPI(err))
                    .finally(() => this.loading = false);

            }

        });
    },

    getRandomIntInclusive(min, max) {
        min = Math.ceil(min);
        max = Math.floor(max);
        return Math.floor(Math.random() * (max - min + 1)) + min;
    },

    excluirParcela(index) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir essa parcela?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                this.inputsLancamento.parcelas.splice(index, 1);
            }
        });
    },


    FormatData(data) {
        var dt = data.split(" ")[0];
        var dia  = dt.split("-")[2];
        var mes  = dt.split("-")[1];
        var ano  = dt.split("-")[0];

        return ("0"+dia).slice(-2) + '/' + ("0"+mes).slice(-2) + '/' + ano;

    },

    formatValor(valor) {
        return Intl.NumberFormat('pt-br', {style: 'currency', currency: 'BRL'}).format(valor);
    },

    formatValorPuro(valor) {
        return Intl.NumberFormat('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(valor);
    },

    parseMoeda(valor) {
        if (valor === null || valor === undefined || valor === '') {
            return null;
        }

        if (typeof valor === 'number') {
            return Number.isNaN(valor) ? null : valor;
        }

        const texto = String(valor).trim();
        if (!texto) {
            return null;
        }

        let normalizado = texto;

        if (normalizado.includes(',')) {
            normalizado = normalizado.replace(/\./g, '').replace(',', '.');
        } else {
            const partes = normalizado.split('.');
            if (partes.length > 2) {
                const decimal = partes.pop();
                normalizado = `${partes.join('')}.${decimal}`;
            }
        }

        const numero = parseFloat(normalizado);
        return Number.isNaN(numero) ? null : numero;
    },

    vlConta(Array,tipo){

        var vlTotal=0;
        Array.forEach((item) => {
            vlTotal = (parseFloat( ( (item.vl_total) ? item.vl_total : 0 ) ) + parseFloat(vlTotal) );
        });
        if(tipo == 'F'){
            return this.formatValor(vlTotal);
        }else{
            return vlTotal;
        }
    },

    situacaoConta(Array){

        var situacao='<code style="  font-style: italic; font-weight: 600; color: #0062a5;background-color: #f2f5f9;"> Ok</code>';
        Array.forEach((item) => {
            if(item.vl_item == ''){
                situacao='<code style="  font-style: italic; font-weight: 600"> Pendências</code>';
            }
        });

        return situacao;

    },

    valorFinanceiro(Array,tipo){

        var vlRec=0;
        var vlReceb=0;
        Array.forEach((item) => {
            vlRec = ( parseFloat(item.vl_boleto ?? 0) + parseFloat(vlRec) )
            vlReceb = ( parseFloat(item.vl_pagrec ?? 0) + parseFloat(vlReceb) )
        });
        if(tipo == 'F'){
            return this.formatValor(vlRec);
        }
        if(tipo == 'R'){
            return this.formatValor(vlReceb);
        }
        if(tipo == 'T'){
            return vlRec;
        }

        return  this.formatValor(0);

    },

    tableTotal(Array,tipo){
        if (!Array || !Array.length) {
            return this.formatValor(0);
        }

        let valor = 0;

        Array.forEach((item) => {
            if (tipo == 'F') {
                const itens = item.itens ?? [];
                itens.forEach((val) => {
                    valor += parseFloat(val.vl_total ?? 0);
                });
            }

            if (tipo == 'B') {
                const boletos = item.boleto ?? [];
                boletos.forEach((val) => {
                    valor += parseFloat(val.vl_boleto ?? 0);
                });
            }

            if (tipo == 'R') {
                const boletos = item.boleto ?? [];
                boletos.forEach((val) => {
                    valor += parseFloat(val.vl_pagrec ?? 0);
                });
            }
        });

        return this.formatValor(valor);
    },

    valorDesconto(Array,vlFatura,situacao){

        if(situacao === 'A'){
            return this.formatValor(0);
        }
        var vlRec=0;
        var vlReceb=0;
        Array.forEach((item) => {
            vlRec = ( parseFloat(item.vl_boleto ?? 0) + parseFloat(vlRec) )
            vlReceb = ( parseFloat(item.vl_pagrec ?? 0) + parseFloat(vlReceb) )
        });

        return this.formatValor( (vlFatura - vlRec) );
    },

    tableTotalDesconto(Array){
        if (!Array || !Array.length) {
            return this.formatValor(0);
        }

        let totalDesconto = 0;

        Array.forEach((item) => {
            if (item.situacao_conta === 'A') {
                return;
            }

            let totalFatura = 0;
            let totalFinanceiro = 0;

            const itens = item.itens ?? [];
            itens.forEach((val) => {
                totalFatura += parseFloat(val.vl_total ?? 0);
            });

            const boletos = item.boleto ?? [];
            boletos.forEach((val) => {
                totalFinanceiro += parseFloat(val.vl_boleto ?? 0);
            });

            totalDesconto += (totalFatura - totalFinanceiro);
        });

        return this.formatValor(totalDesconto);
    },

    ico_financeiro(Array){

        if(Array.length == 0){
            return ' ico-aberto';
        }

        var situacao = ' ico-fechado';
        Array.forEach((item) => {
            console.log(item.situacao);
            if(item.situacao === 'ABERTO'){
                situacao = ' ico-parcial';
            }
        });

        return situacao;

    },

    header(Array){

        var vl_total_abertas = 0;
        var qtde_total_abertas = 0;
        var vl_total_fechadas = 0;
        var qtde_total_fechadas = 0;
        var vl_total_receb = 0;
        Array.forEach((item) => {

            if(item.situacao_conta=='A'){
                var ItensA = item.itens;
                ItensA.forEach((itemA) => {
                    vl_total_abertas = ( parseFloat(itemA.vl_total ?? 0) + parseFloat(vl_total_abertas) )
                });
                qtde_total_abertas = (qtde_total_abertas+1);
            }
            if(item.situacao_conta=='F'){
                var ItensF = item.itens;
                ItensF.forEach((itemF) => {
                    vl_total_fechadas = ( parseFloat(itemF.vl_total ?? 0) + parseFloat(vl_total_fechadas) )
                });
                qtde_total_fechadas = (qtde_total_fechadas+1);
            }
            var ItensFI = item.boleto;
            ItensFI.forEach((ItensFI) => {
                vl_total_receb = ( parseFloat(ItensFI.vl_pagrec ?? 0) + parseFloat(vl_total_receb) )
            });

        });


        this.header_abertas = '( ' + qtde_total_abertas + ' ) ' + this.formatValor(vl_total_abertas);
        this.header_fechadas = '( ' + qtde_total_fechadas + ' ) ' + this.formatValor(vl_total_fechadas);
        this.header_recebidas =  this.formatValor(vl_total_receb);

    },

    difFinanceiro(vlFinan,vlConta){
       if(((vlConta) ? vlConta : 0) > ((vlFinan) ? vlFinan : 0)){
         return '<code style="  font-style: italic; font-weight: 600; "> Pendente</code>';
       }else{
        return '<code style="  font-style: italic; font-weight: 600; color: #0062a5;background-color: #f2f5f9;"> Quitado</code>';
       }
    },

    recalcularConta(dados){
        this.loadingAcao="Recalculando Conta";
        console.log(dados);
        this.loading = true;
        axios.post(`/rpclinica/json/tesouraria-recalcular/${dados.cd_agendamento}`)
            .then((res) => {
                console.log(res.data);
                this.horarios[this.INDEX] = res.data.retorno
                this.modalConta = res.data.retorno.itens;
                this.modalCompleto = { ...res.data.retorno, boleto: res.data.retorno?.boleto ?? [] };
                this.modalRecebimento = res.data.retorno.boleto;
                this.inputsConta=res.data.request.dadosConta;
                this.inputsLancamento.valor_pago = this.inputsConta.vRestante;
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
                axios.post(`/rpclinica/json/tesouraria-fechar-conta/${dados.cd_agendamento}/${tipo}`)
                    .then((res) => {
                        console.log(res.data);
                        this.horarios[this.INDEX] = res.data.retorno
                        this.modalConta = res.data.retorno.itens;
                    this.modalCompleto = { ...res.data.retorno, boleto: res.data.retorno?.boleto ?? [] };
                        this.modalRecebimento = res.data.retorno.boleto;
                        this.inputsConta=res.data.request.dadosConta;
                        this.inputsLancamento.valor_pago = this.inputsConta.vRestante;
                        toastr["success"](textoFinal);
                    })
                    .catch((err) => parseErrorsAPI(err))
                    .finally(() => this.loading = false);

            }
        });


    },

    calcularParcelas(){

            if (!this.inputsLancamento.descricao?.trim()) {
                $('#nrParcelas').val(null).trigger('change');
                toastr['error']('Preencha o campo de descrição!');
                return;
            }

            if (!this.inputsLancamento.documento) {
                 this.inputsLancamento.documento = this.getRandomIntInclusive('1000','99999');
            }

            if (!this.inputsLancamento.data_vencimento?.trim()) {
                $('#nrParcelas').val(null).trigger('change');
                toastr['error']('Preencha o campo de vencimento!');
                return;
            }

            if (!this.inputsLancamento.valor?.trim()) {
                $('#nrParcelas').val(null).trigger('change');
                toastr['error']('Preencha o campo de valor!');
                return;
            }

            if (!this.inputsLancamento.periodicidade?.trim()) {
                $('#nrParcelas').val(null).trigger('change');
                toastr['error']('Preencha o campo de periodicidade!');
                return;
            }

            this.inputsLancamento.qtde_parcelas = parseInt(this.inputsLancamento.qtde_parcelas, 10);

            const valorBase = this.parseMoeda(this.inputsLancamento.valor);
            if (valorBase === null) {
                $('#nrParcelas').val(null).trigger('change');
                toastr['error']('Valor invalido para parcelamento!');
                return;
            }

            let valor = (this.inputsLancamento.dividir_parcelas == 1)
                ? valorBase / this.inputsLancamento.qtde_parcelas
                : valorBase;

            let dtVencimento = moment(this.inputsLancamento.data_vencimento ?? new Date().getTime());
            let dtCompra = dtVencimento;
            let optionsDiasPeriodicidade = { 'mensal': 30, 'quinzenal': 15, 'semanal': 7 };
            let dias = optionsDiasPeriodicidade[this.inputsLancamento.periodicidade] ?? 30;

            if (this.inputsLancamento.qtde_parcelas) this.inputsLancamento.parcelas = new Array(this.inputsLancamento.qtde_parcelas).fill().map((val, index) => {
                let parcela = {
                    descricao: `${this.inputsLancamento.descricao} ${index + 1}/${this.inputsLancamento.qtde_parcelas}`,
                    documento: this.inputsLancamento.documento + ' - ' + (index + 1) + '/' + this.inputsLancamento.qtde_parcelas,
                    data_vencimento: dtVencimento.format('YYYY-MM-DD'),
                    // data_pagamento: dtPagamento.format('YYYY-MM-DD'),
                    data_pagamento: null,
                    valor: this.formatValor(valor).toString().replace('R$ ', ''),
                    valor_pago: null,
                    //data_compra: (dtCompra) ? dtCompra.add(0, 'days')._i : null
                    data_compra:   this.inputsLancamento.data_vencimento

                };

                dtVencimento = dtVencimento.add(dias, 'days');
                if(this.tp_conta == 'CA'){
                    dtCompra = dtCompra;
                }else{

                    dtCompra = null;

                }

                // dtPagamento = dtPagamento.add(dias, 'days');
                console.log(parcela);
                return parcela;
            });
            this.inputsLancamento.parcelar = true;
    },

    salvarLancamento(testValor = true) {


        this.loadingSalveFinanceiro = true;
        let valor = this.parseMoeda(this.inputsLancamento.valor) ?? 0;
        let valor_pago = this.parseMoeda(this.inputsLancamento.valor_pago);

        if (testValor && valor_pago !== null && valor_pago < valor) {
            this.inputsLancamentoValorRestante.valor_restante = valor - valor_pago;
            this.loadingSalveFinanceiro = false;
            return;
        }

        let data = Object.assign({}, this.inputsLancamento);
        data.valor = this.inputsLancamento.valor;
        data.valor_pago = this.inputsLancamento.valor_pago;

        axios.post('/rpclinica/json/financeiro-store-lancamento', data)
            .then((res) => {
                this.horarios[this.INDEX].boleto = res.data.agendamento ?? [];
                this.modalCompleto.boleto = res.data.agendamento ?? [];
                this.clear();
                toastr['success'](res.data.message);
            })
            .catch((err) => {
                parseErrorsAPI(err);
                toastr['error'](err.response.data.message);
            })
            .finally(() => {
                this.loadingSalveFinanceiro = false
            });

    },

    submitUpdateParcela(form,dados){

            this.loading = true;
            console.log(form.vl_boleto);
            form.vl_boleto = this.parseMoeda(form.vl_boleto);
            form.vl_pagrec = this.parseMoeda(form.vl_pagrec);

            if (form.vl_boleto === null) {
                toastr['error']('Valor da parcela invalido!');
                this.loading = false;
                return;
            }
            console.log(form);
            axios.post('/rpclinica/json/financeiro-update-lancamento', form)
            .then((res) => {
              console.log(res.data.request);
              this.horarios[this.INDEX].boleto = res.data.agendamento ?? [];
              this.modalCompleto =this.horarios[this.INDEX];

              toastr['success'](res.data.message);
            })
            .catch((err) => {
              parseErrorsAPI(err);
            })
            .finally(() => this.loading = false);


    },

    excluirParcela(cd_documento_boleto) {

        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir essa parcela?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {

                axios.delete(`/rpclinica/json/financeiro-excluir-parcela/${cd_documento_boleto}`)
                    .then((res) => {
                        this.horarios[this.INDEX].boleto = res.data.agendamento ?? [];
                        this.modalCompleto =this.horarios[this.INDEX];
                        toastr['success'](res.data.message);
                    })
                    .catch((err) => parseErrorsAPI(err))
                    .finally(() => {});
            }
        });
    },

    impressaoContaFaturamento(){
        window.open(`/rpclinica/impressao-conta-faturamento/${this.modalCompleto.cd_agendamento}`, '_blank');
    },

    impressaoContaFinanceiro(){
        window.open(`/rpclinica/impressao-conta-financeiro/${this.modalCompleto.cd_agendamento}`, '_blank');

    },
}));

$(document).ready(function() {
    $.fn.datepicker.dates['en'] = {
        days: ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sabadao'],
        daysShort: ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sab"],
        daysMin: ["Do", "Se", "Te", "Qa", "Qi", "Se", "Sa"],
        months: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
        monthsShort: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
    };

    $('#calendar').datepicker({
        language: 'pt',
        format: 'yyyy-mm-dd',




    });

    $('#cadastro-consulta').modal({
        backdrop: 'static',
        show: false
    });

    $('#agendamento-manual').modal({
        backdrop: 'static',
        show: false
    });

    $(document).on('shown.bs.modal', '.modalFaturamento', function() {
        $(this).find('[data-toggle="tooltip"]').tooltip('destroy').tooltip({
            container: 'body',
            trigger: 'hover focus'
        });
    });

    $(document).on('hidden.bs.modal', '.modalFaturamento', function() {
        $(this).find('[data-toggle="tooltip"]').tooltip('destroy');
    });
});

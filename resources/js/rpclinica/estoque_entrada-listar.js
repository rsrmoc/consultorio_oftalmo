import axios from 'axios';
import moment from 'moment';


Alpine.data('app', () => ({
    idx: null,
    loadingModal: false,
    paginatedData: [],
    loadingPesq: false,
    buttonSalvar: " <i class='fa fa-check'></i>  Salvar ",
    buttonPesquisar: "  <span class='glyphicon glyphicon-search' aria-hidden='true'></span> ",
    buttonTempleatePesquisar: "  <span class='glyphicon glyphicon-search' aria-hidden='true'></span> ",
    currentPage: 1,
    totalPages: 0,
    totalLinhas:0,
    itemsPerPage: 50,

    init() {

        this.getPage();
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

    goToPage(page) {
        if (page >= 1 && page <= this.totalPages) {
            this.currentPage = page;
            this.getPage();
        }
    },

    goToPage(page) {
        if (page >= 1 && page <= this.totalPages) {
            this.currentPage = page;
            this.getPage();
        }
    },

    nextPage() {
        if (this.currentPage < this.totalPages) {
            this.currentPage++;
            this.getPage();
        }
    },

    previousPage() {
        if (this.currentPage > 1) {
            this.currentPage--;
            this.getPage();
        }
    },

    getPage(){
        this.loadingPesq = true;
        this.buttonPesquisar = " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i>  ";
        let form = new FormData(document.querySelector('#form-parametros-entrada-estoque'));
        axios.post(`/rpclinica/json/estoque-entrada-lista?page=${ this.currentPage }&itemsPerPage=${ this.itemsPerPage }`, form)
            .then((res) => {
                this.paginatedData = res.data.query.data
                this.totalPages = res.data.query.last_page;
                this.totalLinhas = res.data.query.total;
                console.log(this.paginatedData)
            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                this.buttonPesquisar = this.buttonTempleatePesquisar;
                this.loadingPesq = false;
            });
    },

    getErrorMessage(err, fallback = 'Erro ao processar a solicitacao.') {
        return err?.response?.data?.message || err?.message || fallback;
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

/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!************************************************!*\
  !*** ./resources/js/rpclinica/procedimento.js ***!
  \************************************************/
Alpine.data('app', function () {
  return {
    dadosModal: null,
    init: function init() {},
    modalValor: function modalValor(dados) {
      this.dadosModal = dados;
      console.log(dados);
      $('#modalValor').modal('toggle');
    },
    salvarValor: function salvarValor() {
      var _this = this;

      var formData = new FormData(document.querySelector('#formValor')); // Adicionar o cd_proc do modal

      formData.append('cd_proc', this.dadosModal.cd_proc);
      axios.post('/rpclinica/procedimento-valor', formData).then(function (response) {
        if (response.data.success) {
          toastr['success'](response.data.message);
          document.querySelector('#formValor').reset();
          _this.dadosModal.valor_proc = response.data.retorno; // Recarregar a página para atualizar a lista

          /*
          setTimeout(() => {
              window.location.reload();
          }, 1000);
          */
        }
      })["catch"](function (error) {
        var _error$response, _error$response$data;

        var message = ((_error$response = error.response) === null || _error$response === void 0 ? void 0 : (_error$response$data = _error$response.data) === null || _error$response$data === void 0 ? void 0 : _error$response$data.message) || 'Erro ao salvar valor';
        toastr['error'](message);
      });
    },
    excluirValor: function excluirValor() {},
    excluirEntradaProcedimento: function excluirEntradaProcedimento(indice) {
      var _this2 = this;

      Swal.fire({
        title: 'Confirmação',
        text: "Tem certeza que deseja excluir esse procedimento?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#22BAA0',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Não',
        confirmButtonText: 'Sim'
      }).then(function (result) {
        if (result.isConfirmed) {
          if (_this2.entradasProcedimentos[indice].cd_procedimento_convenio) {
            _this2.deletingEntradaProcedimento = true;
            axios.post("/rpclinica/procedimento-convenio-delete/".concat(_this2.entradasProcedimentos[indice].cd_procedimento_convenio)).then(function () {
              _this2.entradasProcedimentos.splice(indice, 1);

              toastr['success']('Procedimento excluído com sucesso!');
            })["catch"](function (err) {
              return toastr['error']('Houve um error ao excluir o procedimento.');
            })["finally"](function () {
              return _this2.deletingEntradaProcedimento = false;
            });
            return;
          }

          _this2.entradasProcedimentos.splice(indice, 1);
        }
      });
    },
    formatValor: function formatValor(valor) {
      return Intl.NumberFormat('pt-br', {
        style: 'currency',
        currency: 'BRL'
      }).format(valor);
    },
    formatData: function formatData(data) {
      if (!data) return '';
      var date = new Date(data);
      var dia = String(date.getDate()).padStart(2, '0');
      var mes = String(date.getMonth() + 1).padStart(2, '0');
      var ano = date.getFullYear();
      return "".concat(dia, "/").concat(mes, "/").concat(ano);
    }
  };
});
/******/ })()
;
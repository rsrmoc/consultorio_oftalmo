/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!**********************************************!*\
  !*** ./resources/js/rpclinica/localidade.js ***!
  \**********************************************/
Alpine.data('app', function () {
  return {
    dadosModal: null,
    init: function init() {},
    modalValor: function modalValor(dados) {
      this.dadosModal = dados;
      console.log(dados);
      $('#modalUsuarios').modal('toggle');
    },
    salvarUsuario: function salvarUsuario() {
      var _this = this;

      var formData = new FormData(document.querySelector('#formValor')); // Adicionar o cd_localidade do modal

      formData.append('cd_localidade', this.dadosModal.cd_escala_localidade);
      axios.post('/rpclinica/localidade-usuario', formData).then(function (response) {
        if (response.data.success) {
          toastr['success'](response.data.message || 'Usuário associado à localidade com sucesso!');
          $('#formValor select#idUsuario').val(null).trigger('change'); // Resetar o formulário

          document.querySelector('#formValor').reset(); // Resetar o select

          _this.dadosModal.usuario_selecionado = ''; // Atualizar lista de usuários se retornar na resposta

          if (response.data.usuarios) {
            _this.dadosModal.usuarios = response.data.usuarios;
          }
        }
      })["catch"](function (error) {
        var _error$response, _error$response$data;

        var message = ((_error$response = error.response) === null || _error$response === void 0 ? void 0 : (_error$response$data = _error$response.data) === null || _error$response$data === void 0 ? void 0 : _error$response$data.message) || 'Erro ao salvar Usuario';
        toastr['error'](message);
      });
    },
    excluirUsuario: function excluirUsuario(usuario, event) {
      var _this2 = this;

      axios.post('/rpclinica/localidade-usuario-remover', {
        cd_usuario: usuario.cd_usuario,
        cd_localidade: this.dadosModal.cd_escala_localidade
      }).then(function (response) {
        console.log('Resposta:', response.data);

        if (response.data.success) {
          toastr['success'](response.data.message || 'Usuário removido da localidade com sucesso!'); // Atualizar lista de usuários

          if (response.data.usuarios) {
            _this2.dadosModal.usuarios = response.data.usuarios;
          }
        }
      })["catch"](function (error) {
        var _error$response2, _error$response2$data;

        console.error('Erro na requisição:', error);
        var message = ((_error$response2 = error.response) === null || _error$response2 === void 0 ? void 0 : (_error$response2$data = _error$response2.data) === null || _error$response2$data === void 0 ? void 0 : _error$response2$data.message) || 'Erro ao remover usuário';
        toastr['error'](message);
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
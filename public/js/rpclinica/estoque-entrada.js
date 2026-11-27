/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!***************************************************!*\
  !*** ./resources/js/rpclinica/estoque-entrada.js ***!
  \***************************************************/
function _slicedToArray(arr, i) { return _arrayWithHoles(arr) || _iterableToArrayLimit(arr, i) || _unsupportedIterableToArray(arr, i) || _nonIterableRest(); }

function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }

function _unsupportedIterableToArray(o, minLen) { if (!o) return; if (typeof o === "string") return _arrayLikeToArray(o, minLen); var n = Object.prototype.toString.call(o).slice(8, -1); if (n === "Object" && o.constructor) n = o.constructor.name; if (n === "Map" || n === "Set") return Array.from(o); if (n === "Arguments" || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n)) return _arrayLikeToArray(o, minLen); }

function _arrayLikeToArray(arr, len) { if (len == null || len > arr.length) len = arr.length; for (var i = 0, arr2 = new Array(len); i < len; i++) { arr2[i] = arr[i]; } return arr2; }

function _iterableToArrayLimit(arr, i) { var _i = arr == null ? null : typeof Symbol !== "undefined" && arr[Symbol.iterator] || arr["@@iterator"]; if (_i == null) return; var _arr = []; var _n = true; var _d = false; var _s, _e; try { for (_i = _i.call(arr); !(_n = (_s = _i.next()).done); _n = true) { _arr.push(_s.value); if (i && _arr.length === i) break; } } catch (err) { _d = true; _e = err; } finally { try { if (!_n && _i["return"] != null) _i["return"](); } finally { if (_d) throw _e; } } return _arr; }

function _arrayWithHoles(arr) { if (Array.isArray(arr)) return arr; }

Alpine.data('app', function () {
  return {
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
    init: function init() {
      var _this = this;

      this.lotes = lotes;

      if (typeof entradaProdutos !== 'undefined') {
        this.produtosEntrada = entradaProdutos;
      }

      $('#select-formulario-produto').on('select2:select', function (evt) {
        console.log(evt.params.data.id);
        _this.inputsEntrada.cd_produto = evt.params.data.id;
        _this.inputsLoteRequired = evt.params.data.element.dataset.lote == 'S';

        _this.changeOptionsInputLotes();
      });
      $('#select-formulario-unidade').on('select2:select', function (evt) {
        var _evt$params$data$id, _evt$params$data$elem;

        _this.inputsEntrada.unidade = (_evt$params$data$id = evt.params.data.id) !== null && _evt$params$data$id !== void 0 ? _evt$params$data$id : '';
        _this.inputsEntrada.unidade_text = (_evt$params$data$elem = evt.params.data.element.dataset.unidade) !== null && _evt$params$data$elem !== void 0 ? _evt$params$data$elem : '';
      });
      $('#entradaLotes').on('select2:select', function (evt) {
        _this.inputsEntrada.cd_lote_produto = evt.params.data.id;
      }); // modal cadastro de lotes

      $(this.$refs.modalLote).on('hidden.bs.modal', function () {
        _this.inputsLote = {
          nm_lote: null,
          cd_produto: null,
          validade: null
        };
        $(_this.$refs.inputProdutoModalLotes).val(null).trigger('change');
      });
      $(this.$refs.inputProdutoModalLotes).on('select2:select', function (evt) {
        return _this.inputsLote.cd_produto = evt.params.data.id;
      });
    },
    submit: function submit() {
      if (this.produtosEntrada.length == 0) {
        toastr['error']('Adicione no mínimo 1 produto!');
        return;
      }

      this.$refs.formEntrada.submit();
    },
    changeOptionsInputLotes: function changeOptionsInputLotes() {
      var _this2 = this;

      console.log(this.inputsEntrada);
      console.log(this.lotes);
      var lotesOptions = this.lotes.filter(function (lote) {
        return lote.cd_produto == _this2.inputsEntrada.cd_produto;
      });
      lotesOptions = lotesOptions.map(function (lote) {
        return {
          id: lote.cd_lote,
          text: lote.nm_lote
        };
      });
      lotesOptions.unshift({
        id: '',
        text: 'SELECIONE'
      });
      console.log(lotesOptions);
      $('#entradaLotes').empty().trigger('change');
      $('#entradaLotes').select2({
        data: lotesOptions
      });
    },
    openModalLote: function openModalLote() {
      return $('#modal-lote').modal('show');
    },
    addLoteProduto: function addLoteProduto() {
      var _this3 = this;

      this.loadingModalLote = true;
      axios.post('/rpclinica/json/produto-lote', this.inputsLote).then(function (res) {
        _this3.lotes.push(res.data.lote);

        _this3.changeOptionsInputLotes();

        toastr['success'](res.data.message);
        $(_this3.$refs.modalLote).modal('hide');
      })["catch"](function (err) {
        return toastr['error'](err.response.data.message);
      })["finally"](function () {
        return _this3.loadingModalLote = false;
      });
    },
    addEntradaProduto: function addEntradaProduto() {
      if (this.inputsLoteRequired && !this.inputsEntrada.cd_lote_produto) {
        toastr['error']('Escolha um lote!');
        return;
      }

      this.produtosEntrada.push(Object.assign({}, this.inputsEntrada));
      this.inputsEntrada = {
        cd_produto: null,
        unidade: null,
        cd_lote_produto: null,
        qtde: null,
        valor: null
      };
      $('#select-formulario-produto').val(null).trigger('change');
      $('#select-formulario-unidade').val(null).trigger('change');
      $('#entradaLotes').empty().trigger('change');
      $('#entradaLotes').select2({
        data: [{
          id: '',
          text: 'SELECIONE'
        }]
      });
    },
    maskValor4Casas: function maskValor4Casas(input) {
      var _String$split = String(input).split(','),
          _String$split2 = _slicedToArray(_String$split, 2),
          inteiro = _String$split2[0],
          _String$split2$ = _String$split2[1],
          decimal = _String$split2$ === void 0 ? '' : _String$split2$;

      var inteiroLimpo = (inteiro || '').replace(/\D/g, '').slice(0, 15);
      var decimalLimpo = decimal.replace(/\D/g, '').slice(0, 4);

      if (String(input).includes(',')) {
        return "".concat('9'.repeat(Math.max(inteiroLimpo.length, 1)), ",").concat('9'.repeat(Math.max(decimalLimpo.length, 1)));
      }

      return '9'.repeat(Math.max(inteiroLimpo.length, 1));
    },
    nomeDoProduto: function nomeDoProduto(cdProduto) {
      var _produtos$find;

      return (_produtos$find = produtos.find(function (produto) {
        return produto.cd_produto == cdProduto;
      })) === null || _produtos$find === void 0 ? void 0 : _produtos$find.nm_produto;
    },
    nomeDoLote: function nomeDoLote(cdLote) {
      var _lotes$find;

      if (!cdLote) return '<label class="label label-warning">Lote não Info.</label>';
      return (_lotes$find = lotes.find(function (lote) {
        return lote.cd_lote == cdLote;
      })) === null || _lotes$find === void 0 ? void 0 : _lotes$find.nm_lote;
    },
    delete_entrada: function delete_entrada(url, el) {
      Swal.fire({
        title: 'Confirmação',
        text: "Tem certeza que deseja excluir essa entrada?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#22BAA0',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Não',
        confirmButtonText: 'Sim'
      }).then(function (result) {
        if (result.isConfirmed) {
          axios.post(url).then(function (res) {
            var _res$data$message, _res$data;

            toastr['success']((_res$data$message = res === null || res === void 0 ? void 0 : (_res$data = res.data) === null || _res$data === void 0 ? void 0 : _res$data.message) !== null && _res$data$message !== void 0 ? _res$data$message : 'Entrada excluída com sucesso!');
            var row = document.querySelector(el);
            if (row) row.remove();
          })["catch"](function (err) {
            var _err$response$data$me, _err$response, _err$response$data;

            return toastr['error']((_err$response$data$me = err === null || err === void 0 ? void 0 : (_err$response = err.response) === null || _err$response === void 0 ? void 0 : (_err$response$data = _err$response.data) === null || _err$response$data === void 0 ? void 0 : _err$response$data.message) !== null && _err$response$data$me !== void 0 ? _err$response$data$me : 'Não foi possível excluir a entrada.');
          });
        }
      });
    },
    deleteEntradaProduto: function deleteEntradaProduto(indice) {
      var _this4 = this;

      Swal.fire({
        title: 'Confirmação',
        text: "Tem certeza que deseja excluir esse agendamento?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#22BAA0',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Não',
        confirmButtonText: 'Sim'
      }).then(function (result) {
        if (result.isConfirmed) {
          if (_this4.produtosEntrada[indice].cd_entrada_produto) {
            axios.post("/rpclinica/estoque-entrada-prod-delete/".concat(_this4.produtosEntrada[indice].cd_entrada_produto)).then(function (res) {
              toastr['success']('Entrada do produto excluída com sucesso!');

              _this4.produtosEntrada.splice(indice, 1);
            })["catch"](function (err) {
              return toastr['error'](err.response.data.message);
            });
            return;
          }

          _this4.produtosEntrada.splice(indice, 1);
        }
      });
    },
    formatMoney: function formatMoney(value) {
      if (value === null || value === undefined || value === '') {
        return '';
      }

      var normalized = value;
      var number = Number(normalized);

      if (Number.isNaN(number)) {
        return value;
      }

      return number.toLocaleString('pt-BR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }
  };
});
$(document).ready(function () {
  $('#modal-lote').modal({
    backdrop: 'static',
    show: false
  });
});
/******/ })()
;
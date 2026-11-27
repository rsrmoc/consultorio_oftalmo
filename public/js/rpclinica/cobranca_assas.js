/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!**************************************************!*\
  !*** ./resources/js/rpclinica/cobranca_assas.js ***!
  \**************************************************/
Alpine.data('app', function () {
  return {
    loading: false,
    loadingQrCode: false,
    QrCode: null,
    loadingPesqCliente: false,
    loadingAddCliente: false,
    loadingAddModelo: false,
    loadingCobrancas: false,
    loadingEnvios: false,
    buttonPesquisarClientes: "  <span class='glyphicon glyphicon-search' aria-hidden='true'></span> ",
    clientes: [],
    cobrancas: [],
    boletos_abertos: [],
    boletos_cliente: [],
    valores_cliente: [],
    clienteSelecionado: {},
    cobrancaSelecionada: {},
    envios: [],
    Modelos: [],
    cad_modelo: {
      cd_modelo: '',
      nm_modelo: '',
      conteudo: ''
    },
    swalWithBootstrapButtons: Swal.mixin({
      customClass: {
        confirmButton: "btn btn-success swal-button",
        cancelButton: "btn btn-danger swal-button",
        input: "form-control"
      },
      buttonsStyling: false
    }),
    init: function init() {
      var _this = this;

      console.log('Initializing app...');
      this.getClientes();
      $(document).on('click', '#tableClientes tbody .action-ver-cliente', function (e) {
        var table = $('#tableClientes').DataTable();
        _this.clienteSelecionado = table.row($(e.currentTarget).closest('tr')).data();
        $('.modalClientes').modal('show');
      });
      $(document).on('click', '#tableCobrancas tbody .action-ver-cobranca', function (e) {
        var table = $('#tableCobrancas').DataTable();

        _this.modalCobranca(table.row($(e.currentTarget).closest('tr')).data());
      });
      this.Modelos = modelos;
      $('#modeloId').on('select2:select select2:clear change', function (e) {
        var _modelo$conteudo;

        var modelo = _this.Modelos.find(function (m) {
          return String(m.cd_modelo) === String(e.target.value);
        });

        _this.$refs.conteudoCobranca.value = (_modelo$conteudo = modelo === null || modelo === void 0 ? void 0 : modelo.conteudo) !== null && _modelo$conteudo !== void 0 ? _modelo$conteudo : '';
      });
      $('#modeloCodigo').on('select2:select select2:clear change', function (e) {
        var _modelo$conteudo2;

        var modelo = _this.Modelos.find(function (m) {
          return String(m.cd_modelo) === String(e.target.value);
        });

        _this.$refs.conteudoSend.value = (_modelo$conteudo2 = modelo === null || modelo === void 0 ? void 0 : modelo.conteudo) !== null && _modelo$conteudo2 !== void 0 ? _modelo$conteudo2 : '';
      });
    },
    getClientes: function getClientes() {
      var _this2 = this;

      this.loadingPesqCliente = true;
      axios.post("/rpclinica/json/cobranca-assas-json").then(function (res) {
        console.log(res.data);
        _this2.clientes = res.data.clientes || [];
        _this2.boletos_abertos = res.data.boletos_abertos || [];
        _this2.boletos_cliente = res.data.boletos_cliente || [];
        _this2.valores_cliente = res.data.valores_cliente || [];

        _this2.$nextTick(function () {
          if ($.fn.DataTable.isDataTable('#tableClientes')) {
            $('#tableClientes').DataTable().destroy();
            $('#tableClientes tbody').empty();
          }

          $('#tableClientes').DataTable({
            data: _this2.clientes,
            pageLength: 25,
            order: [[6, 'desc']],
            columns: [{
              data: 'id',
              className: 'text-center',
              orderable: false,
              render: function render(id) {
                return "<input type=\"checkbox\" name=\"cliente[]\" value=\"".concat(id, "\">");
              }
            }, {
              data: 'name'
            }, {
              data: 'personType'
            }, {
              data: 'cpfCnpj'
            }, {
              data: 'mobilePhone'
            }, {
              data: 'email'
            }, {
              data: 'boletos_abertos',
              className: 'text-right'
            }, {
              data: 'boletos_valor',
              className: 'text-right',
              render: function render(value) {
                return Number(value || 0).toLocaleString('pt-BR', {
                  style: 'currency',
                  currency: 'BRL'
                });
              }
            }, {
              data: null,
              className: 'text-center',
              orderable: false,
              render: function render() {
                return '<i class="fa fa-file-text action-ver-cliente" style="cursor:pointer;" aria-hidden="true"></i>';
              }
            }],
            language: {
              search: 'Pesquisar:',
              lengthMenu: 'Mostrar _MENU_ Clientes',
              info: 'Mostrando _START_ até _END_ de _TOTAL_ Clientes',
              infoEmpty: 'Mostrando 0 até 0 de 0 Clientes',
              infoFiltered: '( filtrado de _MAX_ Clientes Totais )',
              zeroRecords: 'Nenhum Cliente encontrado',
              paginate: {
                first: 'Primeiro',
                last: 'Último',
                next: 'Próximo',
                previous: 'Anterior'
              }
            },
            drawCallback: function drawCallback() {
              $('.dataTables_paginate .paginate_button.previous, .dataTables_paginate .paginate_button.next').addClass('btn btn-default');
            }
          });
        });
      })["catch"](function (err) {
        toastr['error'](_this2.getErrorMessage(err), 'Erro');
      })["finally"](function () {
        _this2.loadingPesqCliente = false;
      });
    },
    updateCliente: function updateCliente() {
      var _this3 = this;

      var form = new FormData(document.querySelector('#form-cliente'));
      axios.post("/rpclinica/json/cobranca-assas-update-cliente/".concat(this.clienteSelecionado.id), form).then(function (res) {
        toastr['success']('Cliente salvo com sucesso', 'Sucesso');
      })["catch"](function (err) {
        toastr['error'](_this3.getErrorMessage(err), 'Erro');
      })["finally"](function () {
        _this3.loadingPesqCliente = false;
      });
    },
    saveCliente: function saveCliente() {
      var _this4 = this;

      this.loadingAddCliente = true;
      var form = new FormData(document.querySelector('#form-add-cliente'));
      axios.post("/rpclinica/json/cobranca-assas-add-cliente", form).then(function (res) {
        toastr['success']('Cliente salvo com sucesso', 'Sucesso');
        document.querySelector('#form-add-cliente').reset();
      })["catch"](function (err) {
        toastr['error'](_this4.getErrorMessage(err), 'Erro');
      })["finally"](function () {
        _this4.loadingAddCliente = false;
      });
    },
    getCobrancas: function getCobrancas() {
      var _this5 = this;

      this.loadingCobrancas = true;
      this.cobrancas = [];
      var form = new FormData(document.querySelector('#form-parametros-cobranca'));
      axios.post("/rpclinica/json/cobranca-assas-get-cobrancas", form).then(function (res) {
        _this5.cobrancas = res.data.cobrancas;

        _this5.$nextTick(function () {
          if ($.fn.DataTable.isDataTable('#tableCobrancas')) {
            $('#tableCobrancas').DataTable().destroy();
            $('#tableCobrancas tbody').empty();
          }

          $('#tableCobrancas').DataTable({
            data: _this5.cobrancas,
            pageLength: 25,
            order: [[5, 'desc']],
            columns: [{
              data: 'id',
              className: 'text-center',
              orderable: false,
              render: function render(id, type, row) {
                return ['PENDING', 'OVERDUE'].includes(row.cd_status) ? "<input type=\"checkbox\" name=\"boleto[]\" value=\"".concat(id, "\">") : '';
              }
            }, {
              data: 'customer'
            }, {
              data: 'cpfCnpj'
            }, {
              data: 'invoiceNumber'
            }, {
              data: 'nossoNumero'
            }, {
              data: 'dueDate'
            }, {
              data: 'paymentDate'
            }, {
              data: 'value',
              className: 'text-right',
              render: function render(value) {
                return Number(value || 0).toLocaleString('pt-BR', {
                  style: 'currency',
                  currency: 'BRL'
                });
              }
            }, {
              data: 'status',
              className: 'text-center',
              orderable: false //render: () => '<i class="fa fa-file-text action-ver-cliente" style="cursor:pointer;" aria-hidden="true"></i>'

            }],
            language: {
              search: 'Pesquisar:',
              lengthMenu: 'Mostrar _MENU_ Cobranças',
              info: 'Mostrando _START_ até _END_ de _TOTAL_ Cobranças',
              infoEmpty: 'Mostrando 0 até 0 de 0 Cobranças',
              infoFiltered: '( filtrado de _MAX_ Cobranças Totais )',
              zeroRecords: 'Nenhuma Cobrança encontrada',
              paginate: {
                first: 'Primeiro',
                last: 'Último',
                next: 'Próximo',
                previous: 'Anterior'
              }
            },
            drawCallback: function drawCallback() {
              $('.dataTables_paginate .paginate_button.previous, .dataTables_paginate .paginate_button.next').addClass('btn btn-default');
            }
          });
        });
      })["catch"](function (err) {
        toastr['error'](_this5.getErrorMessage(err), 'Erro');
      })["finally"](function () {
        _this5.loadingCobrancas = false;
      });
    },
    quitarCobranca: function quitarCobranca(dados) {
      var _this6 = this;

      this.swalWithBootstrapButtons.fire({
        title: 'Confirmação',
        html: "<p>Deseja quitar a cobran\xE7a?</p>\n                <label for=\"swal-data-pagamento\" style=\"display:block; margin-top: 10px; font-weight: bold;\">Data de Pagamento</label>\n                <input type=\"date\" id=\"swal-data-pagamento\" class=\"form-control\" value=\"".concat(new Date().toISOString().split('T')[0], "\">"),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#22BAA0',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Não',
        confirmButtonText: 'Sim',
        preConfirm: function preConfirm() {
          var dataPagamento = document.getElementById('swal-data-pagamento').value;

          if (!dataPagamento) {
            Swal.showValidationMessage('Informe a data de pagamento');
            return false;
          }

          return dataPagamento;
        }
      }).then(function (result) {
        if (result.isConfirmed) {
          axios.post("/rpclinica/json/cobranca-assas-quitar-cobrancas", {
            id: dados.id,
            value: dados.value,
            paymentDate: result.value
          }).then(function (res) {
            console.log(res.data);
            toastr['success']('Recebimento salvo com sucesso', 'Sucesso');
          })["catch"](function (err) {
            console.log(err.response.data);
            toastr['error'](_this6.getErrorMessage(err), 'Erro');
          })["finally"](function () {});
        }
      });
    },
    deleteCobranca: function deleteCobranca(id) {
      var _this7 = this;

      this.swalWithBootstrapButtons.fire({
        title: 'Confirmação',
        html: "Deseja quitar a cobrança?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#22BAA0',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Não',
        confirmButtonText: 'Sim'
      }).then(function (result) {
        if (result.isConfirmed) {
          axios["delete"]("/rpclinica/json/cobranca-assas-delete-cobrancas/".concat(id)).then(function (res) {
            console.log(res.data);
          })["catch"](function (err) {
            console.log(err.response.data);
            toastr['error'](_this7.getErrorMessage(err), 'Erro');
          })["finally"](function () {});
        }
      });
    },
    modalCobranca: function modalCobranca(dados) {
      this.cobrancaSelecionada = dados;
      $('#modalCobranca').modal('show');
    },
    getQrcode: function getQrcode() {
      var _this8 = this;

      this.loadingQrCode = true;
      this.QrCode = null;
      $('.modalQqrcode').modal('show');
      axios.post("/rpclinica/json/cobranca-assas-qr-code").then(function (res) {
        var _res$data$retorno;

        console.log(res.data);
        _this8.QrCode = (_res$data$retorno = res.data.retorno) !== null && _res$data$retorno !== void 0 ? _res$data$retorno : null;
      })["catch"](function (err) {
        console.log(err.response.data);
        toastr['error'](_this8.getErrorMessage(err), 'Erro');
      })["finally"](function () {
        _this8.loadingQrCode = false;
      });
    },
    getEnvios: function getEnvios() {
      var _this9 = this;

      this.loadingEnvios = true;
      this.envios = [];
      var form = new FormData(document.querySelector('#form-parametros-envio'));
      axios.post("/rpclinica/json/cobranca-assas-get-envios", form).then(function (res) {
        var _res$data$retorno2;

        console.log(res.data);
        _this9.envios = (_res$data$retorno2 = res.data.retorno) !== null && _res$data$retorno2 !== void 0 ? _res$data$retorno2 : [];

        _this9.$nextTick(function () {
          if ($.fn.DataTable.isDataTable('#tableEnvios')) {
            $('#tableEnvios').DataTable().destroy();
            $('#tableEnvios tbody').empty();
          }

          $('#tableEnvios').DataTable({
            data: _this9.envios,
            pageLength: 25,
            order: [[5, 'desc']],
            columns: [{
              data: 'cd_log'
            }, {
              data: 'tipo'
            }, {
              data: 'dt_envio'
            }, {
              data: 'nm_cliente'
            }, {
              data: 'celular'
            }, {
              data: 'dt_vencimento'
            }, {
              data: 'valor'
            }, {
              data: 'conteudo',
              className: 'conteudo-pre-line'
            }, {
              data: 'obs'
            }, {
              data: 'sn_file'
            }, {
              data: 'status',
              className: 'text-center',
              orderable: false //render: () => '<i class="fa fa-file-text action-ver-cliente" style="cursor:pointer;" aria-hidden="true"></i>'

            }],
            language: {
              search: 'Pesquisar:',
              lengthMenu: 'Mostrar _MENU_ Cobranças',
              info: 'Mostrando _START_ até _END_ de _TOTAL_ Cobranças',
              infoEmpty: 'Mostrando 0 até 0 de 0 Cobranças',
              infoFiltered: '( filtrado de _MAX_ Cobranças Totais )',
              zeroRecords: 'Nenhuma Cobrança encontrada',
              paginate: {
                first: 'Primeiro',
                last: 'Último',
                next: 'Próximo',
                previous: 'Anterior'
              }
            },
            drawCallback: function drawCallback() {
              $('.dataTables_paginate .paginate_button.previous, .dataTables_paginate .paginate_button.next').addClass('btn btn-default');
            }
          });
        });
      })["catch"](function (err) {
        console.log(err.response.data);
        toastr['error'](_this9.getErrorMessage(err), 'Erro');
      })["finally"](function () {
        _this9.loadingEnvios = false;
      });
    },
    saveModelo: function saveModelo() {
      var _this10 = this;

      this.loadingAddModelo = true;
      var form = new FormData(document.querySelector('#form-add-modelo'));
      axios.post('/rpclinica/json/add-modelos-assas', form).then(function (res) {
        var _res$data$retorno3;

        _this10.Modelos = (_res$data$retorno3 = res.data.retorno) !== null && _res$data$retorno3 !== void 0 ? _res$data$retorno3 : [];
        toastr['success']('Modelo salvo com sucesso', 'Sucesso');
        document.querySelector('#form-add-modelo').reset();
        _this10.cad_modelo.cd_modelo = null;
        _this10.cad_modelo.nm_modelo = null;
        _this10.cad_modelo.conteudo = null;
      })["catch"](function (err) {
        console.log(err.response.data);
        toastr['error'](err.response.data.message, 'Erro');
      })["finally"](function () {
        _this10.loadingAddModelo = false;
      });
    },
    editModelo: function editModelo(modelo) {
      this.cad_modelo.cd_modelo = modelo.cd_modelo;
      this.cad_modelo.nm_modelo = modelo.nm_modelo;
      this.cad_modelo.conteudo = modelo.conteudo;
    },
    deleteModelo: function deleteModelo(modelo) {
      var _this11 = this;

      this.swalWithBootstrapButtons.fire({
        title: 'Confirmação',
        html: "Deseja deletar o modelo?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#22BAA0',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Não',
        confirmButtonText: 'Sim'
      }).then(function (result) {
        if (result.isConfirmed) {
          axios["delete"]('/rpclinica/json/delete-modelos-assas/' + modelo.cd_modelo).then(function (res) {
            var _res$data$retorno4, _res$data$retorno5;

            _this11.Modelos = (_res$data$retorno4 = res.data.retorno) !== null && _res$data$retorno4 !== void 0 ? _res$data$retorno4 : [];
            toastr['success']('Modelo deletado com sucesso', 'Sucesso');
            _this11.Modelos = (_res$data$retorno5 = res.data.retorno) !== null && _res$data$retorno5 !== void 0 ? _res$data$retorno5 : [];
          })["catch"](function (err) {
            console.log(err.response.data);
            toastr['error'](err.response.data.message, 'Erro');
          });
        }
      });
    },
    enviarCobrancaCliente: function enviarCobrancaCliente() {
      var _this12 = this;

      this.loadingAddModelo = true;
      var form = new FormData(document.querySelector('#form-send-clientes'));
      axios.post('/rpclinica/json/enviar-cobranca-cliente', form).then(function (res) {
        toastr['success']('Cobrança enviada com sucesso', 'Sucesso');
        document.querySelector('#form-send-clientes').reset();
      })["catch"](function (err) {
        console.log(err.response.data);
        toastr['error'](_this12.getErrorMessage(err), 'Erro');
      })["finally"](function () {
        _this12.loadingAddModelo = false;
      });
    }
  };
});
/******/ })()
;
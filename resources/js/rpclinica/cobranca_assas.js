

Alpine.data('app', () => ({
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

    init() {
        console.log('Initializing app...');
        this.getClientes();

        $(document).on('click', '#tableClientes tbody .action-ver-cliente', (e) => {
            let table = $('#tableClientes').DataTable();
            this.clienteSelecionado = table.row($(e.currentTarget).closest('tr')).data();
            $('.modalClientes').modal('show');
        });

        $(document).on('click', '#tableCobrancas tbody .action-ver-cobranca', (e) => {
            let table = $('#tableCobrancas').DataTable();
            this.modalCobranca(table.row($(e.currentTarget).closest('tr')).data());
        });
        this.Modelos = modelos;

        $('#modeloId').on('select2:select select2:clear change', (e) => {
            let modelo = this.Modelos.find(m => String(m.cd_modelo) === String(e.target.value));
            this.$refs.conteudoCobranca.value = modelo?.conteudo ?? '';
        });

        $('#modeloCodigo').on('select2:select select2:clear change', (e) => {
            let modelo = this.Modelos.find(m => String(m.cd_modelo) === String(e.target.value));
            this.$refs.conteudoSend.value = modelo?.conteudo ?? '';
        });
    },

    getClientes() {
        this.loadingPesqCliente = true;
        axios.post(`/rpclinica/json/cobranca-assas-json`)
            .then((res) => {
                console.log(res.data);
                this.clientes = res.data.clientes || [];
                this.boletos_abertos = res.data.boletos_abertos || [];
                this.boletos_cliente = res.data.boletos_cliente || [];
                this.valores_cliente = res.data.valores_cliente || [];

                this.$nextTick(() => {
                    if ($.fn.DataTable.isDataTable('#tableClientes')) {
                        $('#tableClientes').DataTable().destroy();
                        $('#tableClientes tbody').empty();
                    }
                    $('#tableClientes').DataTable({
                        data: this.clientes,
                        pageLength: 25,
                        order: [[6, 'desc']],
                        columns: [
                            {
                                data: 'id',
                                className: 'text-center',
                                orderable: false,
                                render: (id) => `<input type="checkbox" name="cliente[]" value="${id}">`
                            },
                            { data: 'name' },
                            { data: 'personType' },
                            { data: 'cpfCnpj' },
                            { data: 'mobilePhone' },
                            { data: 'email' },
                            { data: 'boletos_abertos', className: 'text-right' },
                            {
                                data: 'boletos_valor',
                                className: 'text-right',
                                render: (value) => Number(value || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
                            },
                            {
                                data: null,
                                className: 'text-center',
                                orderable: false,
                                render: () => '<i class="fa fa-file-text action-ver-cliente" style="cursor:pointer;" aria-hidden="true"></i>'
                            }
                        ],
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
                        drawCallback: function () {
                            $('.dataTables_paginate .paginate_button.previous, .dataTables_paginate .paginate_button.next')
                                .addClass('btn btn-default');
                        }
                    });
                });

            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                this.loadingPesqCliente = false;
            });
    },

    updateCliente(){
        let form = new FormData(document.querySelector('#form-cliente'));
        axios.post(`/rpclinica/json/cobranca-assas-update-cliente/${this.clienteSelecionado.id}`, form)
            .then((res) => {
                toastr['success']('Cliente salvo com sucesso', 'Sucesso');
            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })

            .finally(() => {
                this.loadingPesqCliente = false;
            });
    },

    saveCliente(){
        this.loadingAddCliente = true;
        let form = new FormData(document.querySelector('#form-add-cliente'));
        axios.post(`/rpclinica/json/cobranca-assas-add-cliente`, form)
            .then((res) => {
                toastr['success']('Cliente salvo com sucesso', 'Sucesso');
                document.querySelector('#form-add-cliente').reset();
            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })
            .finally(() => {
                this.loadingAddCliente = false;
            });
    },

    getCobrancas(){
        this.loadingCobrancas = true;
        this.cobrancas = [];
        let form = new FormData(document.querySelector('#form-parametros-cobranca'));
        axios.post(`/rpclinica/json/cobranca-assas-get-cobrancas`, form)
            .then((res) => {
                this.cobrancas = res.data.cobrancas;


                this.$nextTick(() => {
                    if ($.fn.DataTable.isDataTable('#tableCobrancas')) {
                        $('#tableCobrancas').DataTable().destroy();
                        $('#tableCobrancas tbody').empty();
                    }
                    $('#tableCobrancas').DataTable({
                        data: this.cobrancas,
                        pageLength: 25,
                        order: [[5, 'desc']],
                        columns: [
                            {
                                data: 'id',
                                className: 'text-center',
                                orderable: false,
                                render: (id, type, row) => (['PENDING', 'OVERDUE'].includes(row.cd_status))
                                    ? `<input type="checkbox" name="boleto[]" value="${id}">`
                                    : ''
                            },
                            { data: 'customer' },
                            { data: 'cpfCnpj' },
                            { data: 'invoiceNumber' },
                            { data: 'nossoNumero' },
                            { data: 'dueDate' },
                            { data: 'paymentDate' },
                            {
                                data: 'value',
                                className: 'text-right',
                                render: (value) => Number(value || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
                            },
                            {
                                data: 'status',
                                className: 'text-center',
                                orderable: false,
                                //render: () => '<i class="fa fa-file-text action-ver-cliente" style="cursor:pointer;" aria-hidden="true"></i>'
                            }
                        ],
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
                        drawCallback: function () {
                            $('.dataTables_paginate .paginate_button.previous, .dataTables_paginate .paginate_button.next')
                                .addClass('btn btn-default');
                        }
                    });
                });

            })
            .catch((err) => {
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })
            .finally(() => {
                this.loadingCobrancas = false;
            });
    },

    quitarCobranca(dados){


        this.swalWithBootstrapButtons.fire({
            title: 'Confirmação',
            html: `<p>Deseja quitar a cobrança?</p>
                <label for="swal-data-pagamento" style="display:block; margin-top: 10px; font-weight: bold;">Data de Pagamento</label>
                <input type="date" id="swal-data-pagamento" class="form-control" value="${new Date().toISOString().split('T')[0]}">`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim',
            preConfirm: () => {
                const dataPagamento = document.getElementById('swal-data-pagamento').value;
                if (!dataPagamento) {
                    Swal.showValidationMessage('Informe a data de pagamento');
                    return false;
                }
                return dataPagamento;
            }
        }).then((result) => {
            if (result.isConfirmed) {

                axios.post(`/rpclinica/json/cobranca-assas-quitar-cobrancas`, {
                    id: dados.id,
                    value: dados.value,
                    paymentDate: result.value,
                })
                    .then((res) => {
                         console.log(res.data);
                        toastr['success']('Recebimento salvo com sucesso', 'Sucesso');
                    })
                    .catch((err) => {
                        console.log(err.response.data);
                        toastr['error'](this.getErrorMessage(err), 'Erro');
                    })
                    .finally(() => {

                    });

            }
        });

    },

    deleteCobranca(id){


        this.swalWithBootstrapButtons.fire({
            title: 'Confirmação',
            html: "Deseja quitar a cobrança?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {

                axios.delete(`/rpclinica/json/cobranca-assas-delete-cobrancas/${id}`)
                    .then((res) => {
                         console.log(res.data);
                    })
                    .catch((err) => {
                        console.log(err.response.data);
                        toastr['error'](this.getErrorMessage(err), 'Erro');
                    })
                    .finally(() => {

                    });

            }
        });

    },

    modalCobranca(dados){
        this.cobrancaSelecionada = dados;
        $('#modalCobranca').modal('show');
    },

    getQrcode(){
        this.loadingQrCode = true;
        this.QrCode = null;
        $('.modalQqrcode').modal('show');
        axios.post(`/rpclinica/json/cobranca-assas-qr-code`)
                    .then((res) => {
                         console.log(res.data);
                         this.QrCode = res.data.retorno  ?? null;
                    })
                    .catch((err) => {
                        console.log(err.response.data);
                        toastr['error'](this.getErrorMessage(err), 'Erro');
                    })
                    .finally(() => {
                        this.loadingQrCode = false;
                    });
    },

    getEnvios(){
        this.loadingEnvios = true;
        this.envios = [];
        let form = new FormData(document.querySelector('#form-parametros-envio'));
        axios.post(`/rpclinica/json/cobranca-assas-get-envios`, form)
            .then((res) => {
                console.log(res.data);
                this.envios = res.data.retorno ?? [];

                this.$nextTick(() => {
                    if ($.fn.DataTable.isDataTable('#tableEnvios')) {
                        $('#tableEnvios').DataTable().destroy();
                        $('#tableEnvios tbody').empty();
                    }
                    $('#tableEnvios').DataTable({
                        data: this.envios,
                        pageLength: 25,
                        order: [[5, 'desc']],
                        columns: [
                            { data: 'cd_log'},
                            { data: 'tipo'},
                            { data: 'dt_envio' },
                            { data: 'nm_cliente' },
                            { data: 'celular' },
                            { data: 'dt_vencimento' },
                            { data: 'valor' },
                            { data: 'conteudo', className: 'conteudo-pre-line' },
                            { data: 'obs' },
                            { data: 'sn_file' },
                            {
                                data: 'status',
                                className: 'text-center',
                                orderable: false,
                                //render: () => '<i class="fa fa-file-text action-ver-cliente" style="cursor:pointer;" aria-hidden="true"></i>'
                            }
                        ],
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
                        drawCallback: function () {
                            $('.dataTables_paginate .paginate_button.previous, .dataTables_paginate .paginate_button.next')
                                .addClass('btn btn-default');
                        }
                    });
                });

            })
            .catch((err) => {
                console.log(err.response.data);
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })
            .finally(() => {
                this.loadingEnvios = false;
            });
    },

    saveModelo() {
        this.loadingAddModelo = true;
        let form = new FormData(document.querySelector('#form-add-modelo'));
        axios.post('/rpclinica/json/add-modelos-assas', form)
            .then((res) => {
                this.Modelos = res.data.retorno ?? [];
                toastr['success']('Modelo salvo com sucesso', 'Sucesso');
                document.querySelector('#form-add-modelo').reset();
                this.cad_modelo.cd_modelo = null;
                this.cad_modelo.nm_modelo = null;
                this.cad_modelo.conteudo = null;
            })
            .catch((err) => {
                console.log(err.response.data);
                toastr['error'](err.response.data.message, 'Erro');
            })
            .finally(() => {
                this.loadingAddModelo = false;
            });
    },

    editModelo(modelo) {
        this.cad_modelo.cd_modelo = modelo.cd_modelo;
        this.cad_modelo.nm_modelo = modelo.nm_modelo;
        this.cad_modelo.conteudo = modelo.conteudo;
    },

    deleteModelo(modelo) {

        this.swalWithBootstrapButtons.fire({
            title: 'Confirmação',
            html: "Deseja deletar o modelo?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete('/rpclinica/json/delete-modelos-assas/' + modelo.cd_modelo)
                    .then((res) => {
                        this.Modelos = res.data.retorno ?? [];
                        toastr['success']('Modelo deletado com sucesso', 'Sucesso');
                        this.Modelos = res.data.retorno ?? [];
                    })
                    .catch((err) => {
                        console.log(err.response.data);
                        toastr['error'](err.response.data.message, 'Erro');
                    });
            }
        });
    },

    enviarCobrancaCliente() {
        this.loadingAddModelo = true;
        let form = new FormData(document.querySelector('#form-send-clientes'));
        axios.post('/rpclinica/json/enviar-cobranca-cliente', form)
            .then((res) => {
                toastr['success']('Cobrança enviada com sucesso', 'Sucesso');
                document.querySelector('#form-send-clientes').reset();
            })
            .catch((err) => {
                console.log(err.response.data);
                toastr['error'](this.getErrorMessage(err), 'Erro');
            })
            .finally(() => {
                this.loadingAddModelo = false;
            });
    },



}));

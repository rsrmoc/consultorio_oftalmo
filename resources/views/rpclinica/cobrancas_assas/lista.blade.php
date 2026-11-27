@extends('rpclinica.layout.layout')


@section('content')
    <link href="{{ asset('assets/plugins/datatables/css/jquery.datatables.min.css') }}" rel="stylesheet">
    <style>
        .nav-tabs>li>a {
            border-bottom: 0px;
        }

        .nav-tabs>li>a {
            margin-right: 0px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: #312c2c !important;
            font-weight: bold;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.1em 0.7em;
        }

        .select2-container.select2-container--default.select2-container--open,
        .swal2-container {
            z-index: 9999;
        }

        .label-received {
            background: #2ecc71;
            color: #fff;
        }

        .label-pendente {
            background: #F19958;
            color: #fff;
        }

        #tableEnvios td.conteudo-pre-line {
            white-space: pre-line;
        }
    </style>
    <div class="page-title">
        <h3>Relação de Contas</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">
                <li><a href="index-2.html">Relação</a></li>
            </ol>
        </div>
    </div>
    <div id="main-wrapper" x-data="app">

        <div class="col-md-12 ">
            <div class="panel panel-white"><br>

                <div class="panel-body" style="padding-top: 5px;">


                    <div role="tabpanel">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" class="active"><a href="#tabClientes" role="tab" data-toggle="tab"
                                    aria-expanded="false">Clientes</a></li>
                            <li role="presentation" class=""><a href="#tabCobrancas" role="tab" data-toggle="tab"
                                    aria-expanded="false">Cobranças</a></li>
                            <li role="presentation" class=""><a href="#tabEnvios" role="tab" data-toggle="tab"
                                    aria-expanded="false">Envios</a></li>
                            <li role="presentation" class=""><a href="#tabModelos" role="tab" data-toggle="tab"
                                    aria-expanded="false">Modelos</a></li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">


                            <div role="tabpanel" class="tab-pane fade in active" id="tabClientes">

                                <div style="text-align: right; ">
                                    <i class="fa fa-plus text-primary" data-toggle="modal" data-target="#modalCliente"
                                        style="cursor:pointer;" aria-hidden="true"></i>
                                    <i x-bind:class="(loadingPesqCliente) ? 'fa fa-refresh fa-spin text-success' :
                                    'fa fa-refresh text-success'"
                                        style="cursor:pointer;" aria-hidden="true" @click="getClientes()"></i>
                                </div>

                                <div class="modal fade" id="modalCliente" tabindex="-1" role="dialog"
                                    aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span aria-hidden="true">×</span></button>
                                                <h4 class="modal-title" id="myModalLabel">Cadastrar Clientes</h4>
                                            </div>
                                            <form role="form" id="form-add-cliente" x-on:submit.prevent="saveCliente"
                                                method="post">
                                                @csrf
                                                <div class="modal-body">

                                                    <div class="row">
                                                        <div class="col-md-8" style="padding-right: 5px;">
                                                            <div class="form-group">
                                                                <label for="fname">Nome: <span class="red normal">
                                                                        *</span></label>
                                                                <input type="text" class="form-control required"
                                                                    name="nome" maxlength="100" aria-required="true"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4" style="padding-left: 5px;">
                                                            <div class="form-group">
                                                                <label for="fname">CpfCnpj: <span class="red normal">
                                                                        *</span></label>
                                                                <input type="text" class="form-control required"
                                                                    value="" required name="cpf" maxlength="100"
                                                                    aria-required="true" required>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4" style="padding-right: 5px;">
                                                            <div class="form-group">
                                                                <label for="fname">Celular: <span
                                                                        class="red normal"></span></label>
                                                                <input type="text" class="form-control required" required
                                                                    name="celular" maxlength="100" aria-required="true"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8" style="padding-left: 5px;">
                                                            <div class="form-group">
                                                                <label for="fname">Email: <span
                                                                        class="red normal"></span></label>
                                                                <input type="email" class="form-control required"
                                                                    value="" name="email" maxlength="100"
                                                                    aria-required="true" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">Fechar</button>
                                                    <template x-if="loadingAddCliente">
                                                        <button class="btn btn-success">
                                                            <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                                                            Salvando...
                                                        </button>
                                                    </template>
                                                    <template x-if="!loadingAddCliente">
                                                        <button type="submit" class="btn btn-success"><i
                                                                class="fa fa-save"></i>
                                                            &nbsp;Salvar</button>
                                                    </template>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <form id="form-send-clientes">

                                    <table id="tableClientes" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 20px;">#</th>
                                                <th style="min-width: 200px;">Nome</th>
                                                <th>Tipo</th>
                                                <th>cpfCnpj</th>
                                                <th>Celular</th>
                                                <th>Email</th>
                                                <th style="text-align: right">Boletos Em Aberto &nbsp;&nbsp;&nbsp;&nbsp;</th>
                                                <th style="text-align: right">Valor Em Aberto &nbsp;&nbsp;&nbsp;&nbsp;</th>
                                                <th style="text-align: center">Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody x-show="!loadingPesqCliente">
                                        </tbody>
                                    </table>

                                    <div style="text-align: center; padding: 10px;" x-show="loadingPesqCliente">
                                        <i class="fa fa-spinner fa-spin fa-2x" aria-hidden="true"></i><br>Carregando...
                                    </div>

                                    <div style="text-align: left;  " x-show="!loadingPesqCliente">

                                        <span style="font-weight: bold; "><i class="fa fa-asterisk"></i>Total: <span
                                                x-text="Number(clientes.reduce((acc, c) => acc + Number(c.boletos_valor || 0), 0)).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span></span>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-md-offset-3">
                                            <div class="col-md-12">
                                                <div class="form-group" style="margin-bottom: 2px;">
                                                    <label for="fname">Modelo: <span class="red normal"> *</span></label>
                                                    <select class="form-control  " name="modelo" required id="modeloId" style="width: 100%;" aria-required="true">
                                                        <option value="dueDate">...</option>
                                                        <template x-for="modelo in Modelos" :key="modelo.cd_modelo">
                                                            <option :value="modelo.cd_modelo" x-text="modelo.nm_modelo"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group" style="margin-bottom: 2px;">
                                                    <label for="fname">Conteudo: <span class="red normal"> *</span></label>
                                                    <textarea class="form-control" name="conteudo" rows="4" required="" x-ref="conteudoCobranca"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6" style="text-align: left;">
                                                <button type="button" class="btn btn-primary" @click="enviarCobrancaCliente"><i class="fa fa-paper-plane"></i> Enviar Cobrança</button>
                                            </div>
                                        </div>

                                    </div>

                                </form>

                                <div class="modal fade modalClientes" tabindex="-1" role="dialog"
                                    aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span aria-hidden="true">×</span></button>
                                                <h4 class="modal-title" id="myLargeModalLabel">Detalhes do Cliente</h4>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6"><strong>Nome:</strong> <span
                                                            x-text="clienteSelecionado.name"></span></div>
                                                    <div class="col-md-3"><strong>Tipo:</strong> <span
                                                            x-text="clienteSelecionado.personType"></span></div>
                                                    <div class="col-md-3"><strong>cpfCnpj:</strong> <span
                                                            x-text="clienteSelecionado.cpfCnpj"></span></div>
                                                </div>
                                                <div class="row" style="margin-top: 10px;">
                                                    <div class="col-md-6"><strong>Celular:</strong> <span
                                                            x-text="clienteSelecionado.mobilePhone"></span></div>
                                                    <div class="col-md-3"><strong>Boletos em Aberto:</strong> <span
                                                            x-text="clienteSelecionado.boletos_abertos"></span></div>
                                                    <div class="col-md-3"><strong>Valor em Aberto:</strong> <span
                                                            x-text="Number(clienteSelecionado.boletos_valor || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span>
                                                    </div>
                                                </div>
                                                <hr><br>

                                                <div role="tabpanel">
                                                    <!-- Nav tabs -->
                                                    <ul class="nav nav-tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tab1Cobrancas"
                                                                role="tab" data-toggle="tab">Cobranças em Aberto</a>
                                                        </li>
                                                        <li role="presentation"><a href="#tabCadastrais" role="tab"
                                                                data-toggle="tab">Dados Cadastrais</a></li>
                                                    </ul>
                                                    <!-- Tab panes -->
                                                    <div class="tab-content">
                                                        <div role="tabpanel" class="tab-pane active" id="tab1Cobrancas">
                                                            <table class="table table-striped table-condensed">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Vencimento</th>
                                                                        <th>Descrição</th>
                                                                        <th>Forma</th>
                                                                        <th style="text-align: right">Valor</th>
                                                                        <th>Boleto</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <template
                                                                        x-for="boleto in Object.values(clienteSelecionado.boletos || {})"
                                                                        :key="boleto.id">
                                                                        <tr>
                                                                            <td
                                                                                x-text="boleto.dueDate ? new Date(boleto.dueDate + 'T00:00:00').toLocaleDateString('pt-BR') : ''">
                                                                            </td>
                                                                            <td x-text="boleto.description"></td>
                                                                            <td x-text="boleto.billingType"></td>
                                                                            <td style="text-align: right"
                                                                                x-text="Number(boleto.value || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })">
                                                                            </td>
                                                                            <td style="text-align: center">
                                                                                <a :href="boleto.bankSlipUrl"
                                                                                    target="_blank"><i
                                                                                        style="  font-weight: bold;"
                                                                                        class="fa fa-file-text-o text-primary"></i>
                                                                                </a>

                                                                                <a href="#"
                                                                                    x-on:click="quitarCobranca(boleto)"><i
                                                                                        style="  font-weight: bold;"
                                                                                        class="fa fa-check-circle text-success"></i>
                                                                                </a>

                                                                                <a href="#"
                                                                                    x-on:click="deleteCobranca(boleto.id)"><i
                                                                                        style="  font-weight: 600;"
                                                                                        class="fa fa-trash text-danger"></i>
                                                                                </a>

                                                                            </td>
                                                                        </tr>
                                                                    </template>
                                                                </tbody>
                                                            </table>
                                                            <div class="modal-footer"
                                                                style="padding-right: 0px; padding-bottom: 0px;">
                                                                <button type="button" class="btn btn-default"
                                                                    data-dismiss="modal">Fechar</button>
                                                            </div>
                                                        </div>
                                                        <div role="tabpanel" class="tab-pane" id="tabCadastrais">
                                                            <form role="form" id="form-cliente"
                                                                x-on:submit.prevent="updateCliente" method="post">
                                                                @csrf
                                                                <div class="row">
                                                                    <div class="col-md-4" style="padding-right: 5px;">
                                                                        <div class="form-group">
                                                                            <label for="fname">Celular: <span
                                                                                    class="red normal"></span></label>
                                                                            <input type="text"
                                                                                class="form-control required"
                                                                                x-model="clienteSelecionado.mobilePhone"
                                                                                name="celular" maxlength="100"
                                                                                aria-required="true" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-8" style="padding-left: 5px;">
                                                                        <div class="form-group">
                                                                            <label for="fname">Email: <span
                                                                                    class="red normal"></span></label>
                                                                            <input type="email"
                                                                                class="form-control required"
                                                                                value=""
                                                                                x-model="clienteSelecionado.email"
                                                                                name="email" maxlength="100"
                                                                                aria-required="true" required>
                                                                        </div>
                                                                    </div>

                                                                </div>

                                                                <div class="modal-footer"
                                                                    style="padding-right: 0px; padding-bottom: 0px;">
                                                                    <button type="submit" class="btn btn-success"><i
                                                                            class="fa fa-save"></i> &nbsp;Salvar</button>
                                                                    <button type="button" class="btn btn-default"
                                                                        data-dismiss="modal">Fechar</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div role="tabpanel" class="tab-pane fade" id="tabCobrancas">
                                <form id="form-parametros-cobranca" x-on:submit.prevent="getCobrancas">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-1" style="padding-right: 5px;">
                                            <div class="form-group">
                                                <label for="fname">Tipo: <span class="red normal"> *</span></label>
                                                <select class="form-control  " name="tipo" required
                                                    style="width: 100%;" aria-required="true">
                                                    <option value="dueDate">Venc.</option>
                                                    <option value="paymentDate">Pag.</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 5px;">
                                            <div class="form-group">
                                                <label for="fname">Data Inicial: <span class="red normal">
                                                        *</span></label>
                                                <input type="date" class="form-control required" name="dti"
                                                    aria-required="true" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-left: 5px;">
                                            <div class="form-group">
                                                <label for="fname">Data Final: <span class="red normal">
                                                        *</span></label>
                                                <input type="date" class="form-control required" value=""
                                                    required name="dtf" maxlength="100" aria-required="true">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="padding-right: 5px;">
                                            <div class="form-group">
                                                <label for="fname">Cliente: <span class="red normal"></span></label>
                                                <select class="form-control  " name="cliente" style="width: 100%;"
                                                    aria-required="true">
                                                    <option value="">Selecione o cliente</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 5px;">
                                            <div class="form-group">
                                                <label for="fname">Status: <span class="red normal"></span></label>
                                                <select class="form-control  " name="status" style="width: 100%;"
                                                    aria-required="true">
                                                    <option value="">Todos Status</option>
                                                    <option value="RECEIVED">Recebido</option>
                                                    <option value="RECEIVED_IN_CASH">Dinheiro</option>
                                                    <option value="ABERTO">Em Abertos</option>
                                                    <option value="PENDING">Pendente</option>
                                                    <option value="OVERDUE">Vencido</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 5px;">
                                            <div class="form-group">
                                                <label for="fname" style="text-align: right;"> &nbsp; </label>
                                                <button type="submit" class="btn btn-success"
                                                    style=" margin-top: 1px; width: 100%;"
                                                    x-html="(loadingCobrancas ? '<i class=\'fa fa-spinner fa-spin\'></i> Pesquisando...' : '<i class=\'fa fa-search\'></i> Pesquisar')"></button>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                                <form id="form-cobrancas" method="post" action="{{ route('cobranca.assas.enviar') }}">
                                    @csrf
                                    <table id="tableCobrancas" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th style="text-align: center">#</th>
                                                <th style="min-width: 180px;">Cliente</th>
                                                <th>CpfCnpj</th>
                                                <th>Nr.Documento</th>
                                                <th>Nosso Número</th>
                                                <th>Vencimento</th>
                                                <th>Pagamento</th>
                                                <th style="text-align: right">Valor &nbsp;&nbsp;&nbsp;&nbsp;</th>
                                                <th style="text-align: center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody x-show="!loadingPesqCliente">
                                        </tbody>
                                    </table>
                                    <div style="text-align: center; padding: 10px;" x-show="loadingCobrancas">
                                        <i class="fa fa-spinner fa-spin fa-2x" aria-hidden="true"></i><br>Carregando...
                                    </div>

                                    <div style="text-align: left;" x-show="!loadingCobrancas">
                                        <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                                            <span class="label label-default" x-on:click="getQrcode()"
                                                style="font-size: 11px; padding: 5px 8px; cursor: pointer; background: #E094B7; color: #fff;">
                                                <i class="fa fa-qrcode" style="margin-left: 4px;" aria-hidden="true"></i>
                                            </span>
                                            <span class="label label-default" data-toggle="modal"
                                                data-target="#envioCobranca"
                                                style="font-size: 11px; padding: 5px 8px; cursor: pointer; background: #848484; color: #fff;">
                                                <i class="fa fa-paper-plane" style="margin-left: 4px;"
                                                    aria-hidden="true"></i>
                                            </span>
                                            <span class="label label-received"
                                                style="font-size: 11px; padding: 5px 8px; cursor: pointer;">Recebido:
                                                <span
                                                    x-text="Number(cobrancas.filter(c => c.cd_status === 'RECEIVED').reduce((acc, c) => acc + Number(c.value || 0), 0)).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span>
                                            </span>
                                            <span class="label label-primary"
                                                style="font-size: 11px; padding: 5px 8px; cursor: pointer;">Confirmado:
                                                <span
                                                    x-text="Number(cobrancas.filter(c => c.cd_status === 'CONFIRMED').reduce((acc, c) => acc + Number(c.value || 0), 0)).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span>
                                            </span>
                                            <span class="label label-info"
                                                style="font-size: 11px; padding: 5px 8px; cursor: pointer;">Dinheiro:
                                                <span
                                                    x-text="Number(cobrancas.filter(c => c.cd_status === 'RECEIVED_IN_CASH').reduce((acc, c) => acc + Number(c.value || 0), 0)).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span>
                                            </span>
                                            <span class="label label-pendente"
                                                style="font-size: 11px; padding: 5px 8px; cursor: pointer;">Pendente:
                                                <span
                                                    x-text="Number(cobrancas.filter(c => c.cd_status === 'PENDING').reduce((acc, c) => acc + Number(c.value || 0), 0)).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span>
                                            </span>
                                            <span class="label label-danger"
                                                style="font-size: 11px; padding: 5px 8px; cursor: pointer;">Vencido:
                                                <span
                                                    x-text="Number(cobrancas.filter(c => c.cd_status === 'OVERDUE').reduce((acc, c) => acc + Number(c.value || 0), 0)).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="envioCobranca" tabindex="-1" role="dialog"
                                        aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span aria-hidden="true">×</span></button>
                                                    <h4 class="modal-title" id="myModalLabel">Envio de Cobrança</h4>
                                                </div>
                                                <div class="modal-body">

                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group" style="margin-bottom: 2px;">
                                                                <label for="fname">Modelo: <span class="red normal"> *</span></label>
                                                                <select class="form-control" name="modelo" required id="modeloCodigo"
                                                                        style="width: 100%;" aria-required="true">
                                                                    <option value="dueDate">...</option>
                                                                    <template x-for="modelo in Modelos" :key="modelo.cd_modelo">
                                                                        <option :value="modelo.cd_modelo" x-text="modelo.nm_modelo"></option>
                                                                    </template>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12"  >
                                                            <div class="form-group" style="margin-bottom: 2px;">
                                                                <label for="fname">Conteudo: <span class="red normal">
                                                                        *</span></label>
                                                                <textarea class="form-control" name="conteudo" x-ref="conteudoSend" rows="6" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12" style="padding-right: 5px;">
                                                            <div class="form-group">
                                                                <label for="fname">
                                                                    <input type="checkbox" class="form-control"
                                                                        name="enviar_boleto" value="S" required>
                                                                    Enviar Boleto </label> <br>@NmCliente - Nome do Cliente
                                                            </div>

                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">Fechar</button>
                                                    <button type="submit" class="btn btn-success">Enviar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </form>

                                <div class="modal fade modalQqrcode" tabindex="-1" role="dialog"
                                    aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span aria-hidden="true">×</span></button>
                                                <h4 class="modal-title" id="mySmallModalLabel">QR Code</h4>
                                            </div>
                                            <div class="modal-body" style="text-align: center;">
                                                <br><br>
                                                <template x-if="QrCode.phoneConnected == true">
                                                    <h1><i class="fa fa-check-circle"
                                                            style="font-size: 30px"></i><br>Celular Conectado!</h1>
                                                </template>
                                                <template x-if="QrCode.phoneConnected == false">
                                                    <img :src="QrCode.qrcode" x-show="!loadingQrCode"
                                                        style="max-width: 100%; height: auto;">
                                                </template>

                                                <i class="fa fa-spinner fa-spin" style=" font-size: 5.6rem;"
                                                    x-show="loadingQrCode"></i><br>
                                                <span x-show="loadingQrCode">Carregando QR Code...</span>
                                                <br><br>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Fechar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalCobranca" tabindex="-1" role="dialog"
                                    aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span aria-hidden="true">×</span></button>
                                                <h4 class="modal-title" id="modalCobrancaLabel">Detalhes da Cobrança</h4>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-8"><strong>Cliente:</strong><br> <span
                                                            x-text="cobrancaSelecionada.customer"></span></div>
                                                    <div class="col-md-4"><strong>CpfCnpj:</strong><br> <span
                                                            x-text="cobrancaSelecionada.cpfCnpj"></span></div>
                                                </div>
                                                <div class="row" style="margin-top: 10px;">
                                                    <div class="col-md-4"><strong>Nr.Documento:</strong><br> <span
                                                            x-text="cobrancaSelecionada.invoiceNumber"></span></div>
                                                    <div class="col-md-4"><strong>Nosso Número:</strong><br> <span
                                                            x-text="cobrancaSelecionada.nossoNumero"></span></div>
                                                    <div class="col-md-4"><strong>Vencimento:</strong><br> <span
                                                            x-text="cobrancaSelecionada.dueDate"></span></div>
                                                </div>
                                                <div class="row" style="margin-top: 10px;">
                                                    <div class="col-md-4"><strong>Pagamento:</strong><br> <span
                                                            x-text="cobrancaSelecionada.paymentDate"></span></div>
                                                    <div class="col-md-4"><strong>Valor:</strong><br> <span
                                                            x-text="Number(cobrancaSelecionada.value || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })"></span>
                                                    </div>
                                                    <div class="col-md-4"><strong>Status:</strong><br> <span
                                                            x-html="cobrancaSelecionada.status"></span></div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <a x-show="cobrancaSelecionada.cd_status !== 'RECEIVED'"
                                                    :href="cobrancaSelecionada.bankSlipUrl" target="_blank"
                                                    class="btn btn-primary">
                                                    <i class="fa fa-eye"></i> &nbsp;Visualizar
                                                </a>

                                                <button type="button" class="btn btn-danger"
                                                    x-on:click="deleteCobranca(cobrancaSelecionada.id)"><i
                                                        class="fa fa-trash"></i> &nbsp;Excluir</button>
                                                <button type="button" class="btn btn-success"
                                                    x-show="cobrancaSelecionada.cd_status !== 'RECEIVED'"
                                                    x-on:click="quitarCobranca(cobrancaSelecionada)"><i
                                                        class="fa fa-check"></i> &nbsp;Quitar</button>
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Fechar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div role="tabpanel" class="tab-pane fade" id="tabEnvios">
                                <form id="form-parametros-envio" x-on:submit.prevent="getEnvios">
                                    @csrf
                                    <div class="row">

                                        <div class="col-md-2" style="padding-right: 5px;">
                                            <div class="form-group" style="margin-bottom: 2px;">
                                                <label for="fname">Data Inicial: <span class="red normal">
                                                        *</span></label>
                                                <input type="date" class="form-control required" name="dti"
                                                    aria-required="true" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-left: 5px; padding-right: 5px;">
                                            <div class="form-group"  style="margin-bottom: 2px;">
                                                <label for="fname">Data Final: <span class="red normal">
                                                        *</span></label>
                                                <input type="date" class="form-control required" value=""
                                                    required name="dtf" maxlength="100" aria-required="true">
                                            </div>
                                        </div>
                                        <div class="col-md-4" style="padding-right: 5px; padding-left: 5px;">
                                            <div class="form-group"  style="margin-bottom: 2px;">
                                                <label for="fname">Cliente: <span class="red normal"></span></label>
                                                <input type="text" class="form-control" name="cliente"
                                                    maxlength="100" aria-required="true">
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-left: 5px;padding-right: 5px;">
                                            <div class="form-group"  style="margin-bottom: 2px;">
                                                <label for="fname">Status: <span class="red normal"></span></label>
                                                <select class="form-control  " name="status" style="width: 100%;"
                                                    aria-required="true">
                                                    <option value="">Todos Status</option>
                                                    <option value="A">Aguardando</option>
                                                    <option value="F">Enviado</option>
                                                    <option value="E">Erro</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-left: 5px; padding-right: 5px;">
                                            <div class="form-group"  style="margin-bottom: 2px;">
                                                <label for="fname" style="text-align: right;"> &nbsp; </label>
                                                <button type="submit" class="btn btn-success"
                                                    style=" margin-top: 1px; width: 100%;"
                                                    x-html="(loadingEnvios ? '<i class=\'fa fa-spinner fa-spin\'></i> Pesquisando...' : '<i class=\'fa fa-search\'></i> Pesquisar')"></button>
                                            </div>
                                        </div>
                                    </div>
                                     <code style="margin-bottom: 8px;" href="{{ $url }}/rpclinica/rotina-assas">{{ $url }}/rpclinica/rotina-assas</code>
                                </form>
                                <table id="tableEnvios" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Log</th>
                                            <th>Tipo</th>
                                            <th>Envio</th>
                                            <th style="min-width: 80px">Cliente</th>
                                            <th>Celular</th>
                                            <th>Vencimento</th>
                                            <th>Valor</th>
                                            <th style="min-width: 150px">Mensagem</th>
                                            <th>Obs</th>
                                            <th>Arquivo</th>
                                            <th style="text-align: center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <div style="text-align: center; padding: 10px;" x-show="loadingEnvios">
                                    <i class="fa fa-spinner fa-spin fa-2x" aria-hidden="true"></i><br>Carregando...
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane fade " id="tabModelos">
                                            <form role="form" id="form-add-modelo" x-on:submit.prevent="saveModelo"
                                                method="post">
                                                @csrf
                                                <div class="modal-body">
                                                    <input type="hidden" x-model="cad_modelo.cd_modelo" name="cd_modelo">
                                                    <div class="row" x-show="cad_modelo.cd_modelo">
                                                        <div class="col-md-3" style="padding-left: 5px;" >
                                                            <div class="form-group">
                                                                <label for="fname">Codigo: <span class="red normal">
                                                                        *</span></label>
                                                                <span class="form-control required" x-text="cad_modelo.cd_modelo"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-8" style="padding-left: 5px;">
                                                            <div class="form-group">
                                                                <label for="fname">Nome: <span class="red normal">
                                                                        *</span></label>
                                                                <input type="text" class="form-control required"
                                                                    x-model="cad_modelo.nm_modelo"
                                                                    name="nome" maxlength="100" aria-required="true"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8" style="padding-left: 5px;">
                                                            <div class="form-group">
                                                                <label for="fname">Coteudo: <span
                                                                        class="red normal"></span></label>
                                                                <textarea class="form-control required" rows="8"
                                                                    x-model="cad_modelo.conteudo"
                                                                    name="conteudo" aria-required="true"
                                                                    required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4" style="padding-left: 5px;">
                                                            <br>@NmCliente - Nome do Cliente<br>
                                                            @RelacaoBoletos - Relação de Boletos<br>
                                                            @BoletoUnico - Informar Boleto Único<br>
                                                        </div>

                                                        <div class="col-md-8" style="padding-left: 5px;">
                                                            <template x-if="loadingAddModelo">
                                                                <button class="btn btn-success">
                                                                    <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                                                                    Salvando...
                                                                </button>
                                                            </template>
                                                            <template x-if="!loadingAddModelo">
                                                                <button type="submit" class="btn btn-success"><i
                                                                        class="fa fa-save"></i>
                                                                    &nbsp;Salvar</button>
                                                            </template>
                                                        </div>
                                                    </div>


                                                </div>
                                            </form>
                                            <table  class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th >Codigo</th>
                                                        <th >Nome</th>
                                                        <th>Conteudo</th>
                                                        <th style="text-align: center; width: 80px;">Ação</th>
                                                    </tr>
                                                </thead>
                                                <tbody x-show="!loadingAddModelo">
                                                    <template x-for="modelo in Modelos" :key="modelo.cd_modelo">
                                                        <tr>
                                                            <th x-text="modelo.cd_modelo"></th>
                                                            <td x-text="modelo.nm_modelo"></td>
                                                            <td style="white-space: pre-line;" x-text="modelo.conteudo"></td>
                                                            <td style="text-align: center">
                                                                <i class="fa fa-edit" style="cursor:pointer;" aria-hidden="true" x-on:click="editModelo(modelo)"></i>
                                                                &nbsp;
                                                                <i class="fa fa-trash" style="cursor:pointer;" aria-hidden="true" x-on:click="deleteModelo(modelo)"></i>
                                                            </td>
                                                        </tr>
                                                    </template>

                                                </tbody>
                                            </table>

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const empresa = @js('');
        const modelos = @js($modelos);
    </script>
    <script src="{{ asset('assets/plugins/datatables/js/jquery.datatables.min.js') }}"></script>
    <script
        src="{{ asset('js/rpclinica/cobranca_assas.js') }}?v={{ file_exists(public_path('js/rpclinica/cobranca_assas.js')) ? filemtime(public_path('js/rpclinica/cobranca_assas.js')) : time() }}">
    </script>
@endsection

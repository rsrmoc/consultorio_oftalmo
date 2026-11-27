@extends('rpclinica.layout.layout')

@section('content')
    <style>
        .server-load>.server-stat {
            display: inline-block;
            margin-right: 20px;
            margin-bottom: 10px;
        }

        .h1,
        .h2,
        .h3,
        h1,
        h2,
        h3 {
            margin-top: 0px;
            margin-bottom: 0px;
        }

        .list-paciente-info {
            margin-bottom: 3px;
        }

        .label-black {
            background: #34425a;
        }

        .ms-settings-toggle {
            position: fixed;
            bottom: 35px;
            right: 15px;
            z-index: 4;
            width: 120px;
            height: 60px;
            margin-right: -40px;
            cursor: pointer;
            -webkit-transition: 0.3s;
            transition: 0.3s;
        }

        .ms-d-block-lg {
            display: block;
        }

        .ms-settings-toggle i {
            width: 50%;
            height: 100%;
            border-radius: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #22baa0;
            color: #fff;
            -webkit-box-shadow: 0 -2px 16px rgba(0, 0, 0, .1);
            box-shadow: 0 -2px 16px rgba(0, 0, 0, .1);
            font-size: 2.5em;
        }
    </style>

    <div class="page-title">
        <div class="row">
            <div class="col-md-8">
                <h3>Agendamentos Externos</h3>
                <div class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('consultorio') }}">Relação</a></li>
                    </ol>
                </div>
            </div>

            <div class="col-md-4 panel-body" style="text-align: right;">
                <div class="btn-group">

                        <div class="btn-group">

                            <a  href="{{ route('app.agendamento.externo') }}"
                                class="btn btn-default"
                                data-toggle="tooltip"
                                data-placement="top"
                                target= _blank
                                data-original-title="Link Externo para Solicitação">
                            <span aria-hidden="true" class="icon-link"></span>
                            </a>

                        </div>

                </div>
            </div>

        </div>

    </div>


    <style>
        .loader {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            display: inline-block;
            border-top: 3px solid #FFF;
            border-right: 3px solid transparent;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .server-load .server-stat p {
            font-weight: 300;
            font-size: 18px;
            margin-bottom: 3px;
            margin-right: 10px;
        }

        #form-pesquisa-pac label {
            margin-bottom: 0px;
        }

        #form-pesquisa-pac .form-group {
            margin-bottom: 5px;
        }

        .nav-tabs>li>a {
            border-bottom: 0px;
        }

        .nav-tabs>li>a {
            margin-right: 0px;
        }

        .nav-pills>li.active>a,
        .nav-pills>li.active>a:focus,
        .nav-pills>li.active>a:hover {
            color: #777;
            background-color: white;
        }

        .nav-pills>li.active>a,
        .nav-pills>li.active>a:focus,
        .nav-pills>li.active {
            color: #777;
            background-color: #e9edf2;
            font-weight: 700;
        }
    </style>

    <div id="app" x-data="app">
        <div id="main-wrapper" class="">
            <div class="col-md-12 " style="padding-right: 5px; padding-left: 5px;">



                <div class="panel panel-white">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="tab-pane active" role="tabpanel" id="TabLaudos">

                                <form x-on:submit.prevent="getPage" id="form-parametros" style="">
                                    <div class="row">
                                        <div class="col-md-4" style="padding-right: 0px; padding-left: 0px;">

                                            <div class="col-md-4" style="padding-right: 5px; padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>Data Inicio: <span class="red normal">*</span></label>
                                                    <input type="date" class="form-control required"
                                                        value="{{ $request['dti'] }}" name="dti" maxlength="10"
                                                        aria-required="true" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4" style="padding-right: 5px; padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>Data Fim: <span class="red normal">*</span></label>
                                                    <input type="date" class="form-control required"
                                                        value="{{ $request['dtf'] }}" name="dtf" maxlength="10"
                                                        aria-required="true" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4" style="padding-right: 5px; padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>Situação: <span class="red normal"></span></label>
                                                    <select class="form-control " name="situacao">
                                                        <option value="">Todos</option>
                                                        <option value="aberta">Aberta</option>
                                                        <option value="finalizada">Finalizada</option>
                                                        <option value="cancelada">Cancelada</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8" style="padding-right: 0px; padding-left: 0px;">

                                            <div class="col-md-3" style="padding-right: 5px; padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>Nome do Paciente: <span class="red normal"></span></label>
                                                    <input type="text" class="form-control required" name="paciente"
                                                        maxlength="100" aria-required="true">
                                                </div>
                                            </div>

                                            <div class="col-md-4" style="padding-right: 5px; padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>Agenda: <span class="red normal"></span></label>
                                                    <select class="form-control " name="agenda">
                                                        <option value="">Todos</option>
                                                        @foreach ($request['agendas'] ?? [] as $key => $val)
                                                            <option value="{{ $val->cd_agenda }}">{{ $val->nm_agenda }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4" style="padding-right: 5px; padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>Convênio: <span class="red normal"></span></label>
                                                    <select class="form-control " name="convenio">
                                                        <option value="">Todos</option>
                                                        @foreach ($request['convenios'] ?? [] as $key => $val)
                                                            <option value="{{ $val->cd_convenio }}">{{ $val->nm_convenio }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="padding-right: 5px; padding-left: 5px;">
                                                <button type="submit"
                                                    style="font-size: 15px; margin-top: 23px; width: 100%;"
                                                    class="btn btn-success" x-html="buttonPesquisar"> </button>
                                            </div>
                                        </div>

                                    </div>
                                </form>

                                <div class="row">
                                    <div class="col-md-12" style="padding-right: 5px; padding-left: 5px;">
                                        <form class="form-horizontal" action="{{ route('logs.rotina.lote') }}"
                                            method="post">
                                            @csrf
                                            <table class="table table-hover" style="padding-right: 5px; padding-left: 5px;">
                                                <thead>
                                                    <tr class="active">
                                                        <th>Codigo</th>
                                                        <th>Cadastro</th>
                                                        <th>Agenda</th>
                                                        <th>Data</th>
                                                        <th>Hora</th>
                                                        <th>Paciente</th>
                                                        <th>Nasc.</th>
                                                        <th>Celular</th>
                                                        <th>Convenio</th>
                                                        <th>Situação</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr x-show="loadingPesq">
                                                        <td colspan="10">
                                                            <div class="line">
                                                                <div class="loading"></div>
                                                                <span>Processando Informação...</span>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <template x-if="retornoLista">

                                                        <template x-for=" (query, index)  in paginatedData">
                                                            <tr x-show="!loadingPesq">

                                                                <th>
                                                                    <span x-html="query.cd_agendamento_externo"></span>
                                                                </th>
                                                                <td>
                                                                    <span x-html="query.dt_cadastro"></span>
                                                                </td>
                                                                <td>
                                                                    <span x-html="query.agenda?.nm_agenda"></span>
                                                                </td>
                                                                <td>
                                                                    <span x-html="query.data"></span>
                                                                </td>
                                                                <td>
                                                                    <span x-html="query.agenda_hora?.cd_horario"></span>
                                                                </td>
                                                                <td>
                                                                    <span x-html="query.nm_paciente"></span>
                                                                </td>
                                                                <td>
                                                                    <span x-html="query.nasc"></span>
                                                                </td>
                                                                <td>
                                                                    <span x-html="query.fone_contato"></span>
                                                                </td>
                                                                <td>
                                                                    <span x-html="query.convenios?.nm_convenio"></span>
                                                                </td>
                                                                <td style="width: 100px;  ">
                                                                    <template x-if="query.situacao =='aberta'">
                                                                        <code
                                                                            style="width: 100%; cursor: pointer; font-weight: 600; color: #337ab7; border: 1px solid #337ab7; background-color: #f2f4f9;"
                                                                            x-on:click='clickModal(query,index)';
                                                                            x-html="'Aberta'">
                                                                        </code>
                                                                    </template>
                                                                    <template x-if="query.situacao =='finalizada'">
                                                                        <code
                                                                            style="width: 100%; cursor: pointer; color: #009688; border: 1px solid #009688; background-color: #eefdfc;font-weight: 600;  "
                                                                            x-on:click='clickModal(query,index)';
                                                                            x-html="'Finalizada'">
                                                                        </code>
                                                                    </template>
                                                                    <template x-if="query.situacao =='cancelada'">
                                                                        <code
                                                                            style="width: 100%; cursor: pointer; font-weight: 600; border: 1px solid #c7254e;"
                                                                            x-on:click='clickModal(query,index)';
                                                                            x-html="'Cancelada'">
                                                                        </code>
                                                                    </template>
                                                                </td>
                                                            </tr>
                                                        </template>

                                                    </template>

                                                </tbody>
                                            </table>


                                            <div class="row">
                                                <div class="col-md-6">

                                                </div>

                                                <div class="col-md-6">
                                                    <!-- Botões de Paginação -->
                                                    <div align="right">

                                                        <ul class="pagination"
                                                            style="border-radius: 4px; margin-bottom: 0px;">
                                                            <li>
                                                                <button type="button" class="btn btn-default"
                                                                    @click="goToPage(1)"
                                                                    style="border-radius: 4px 0px 0px 4px;"
                                                                    :disabled="currentPage === 1">
                                                                    <i class="fa fa-angle-double-left"></i>
                                                                </button>
                                                            </li>
                                                            <li>
                                                                <button type="button" class="btn btn-default"
                                                                    @click="previousPage()" :disabled="currentPage === 1">
                                                                    <i class="fa fa-angle-left"></i>
                                                                </button>
                                                            </li>
                                                            <li>
                                                                <button type="button" class="btn btn-default"
                                                                    @click="nextPage()"
                                                                    :disabled="currentPage === totalPages">
                                                                    <i class="fa fa-angle-right"></i>

                                                                </button>
                                                            </li>
                                                            <li>
                                                                <button type="button" class="btn btn-default"
                                                                    @click="goToPage(totalPages)"
                                                                    style="border-radius: 0px 4px 4px 0px;"
                                                                    :disabled="currentPage === totalPages">
                                                                    <i class="fa fa-angle-double-right"></i>
                                                                </button>
                                                            </li>

                                                        </ul><br>
                                                        <span style="font-style: italic"
                                                            x-html="'<strong>Pagina </strong> ' + currentPage + ' <strong> de </strong> ' + totalPages">
                                                        </span> <br>
                                                        <span style="font-style: italic"
                                                            x-html="'<strong>Total de Linhas</strong> ' + totalLinhas ">
                                                        </span>

                                                    </div>
                                                </div>
                                            </div>

                                        </form>

                                    </div>
                                </div>


                                <div class="modal fade modalDetalhes">
                                    <div class="modal-dialog modal-lg">

                                        <div class="modal-content">
                                            <div class="modal-header m-b-sm">
                                                <div class="line" style="justify-content: space-between">
                                                    <h4 class="modal-title"
                                                        x-html=" 'Codigo: '+ infoModal.cd_agendamento_externo ">
                                                    </h4>

                                                    <div class="linee">
                                                        <template x-if="infoModal.situacao == 'aberta'">
                                                            <button type="button" class="btn btn-default btn-rounded"
                                                            x-on:click="cancelarSolicitacao()"
                                                                style="color: red">
                                                                <i class="fa fa-ban"></i> Cancelar Solicitação
                                                            </button>
                                                        </template>
                                                        <button type="button" class="close m-l-sm" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true" style="padding-top: 20px;">
                                                                <span class="glyphicon glyphicon-remove-circle"
                                                                    style="padding-top: 6px;"
                                                                    aria-hidden="true"></span>

                                                            </span>
                                                        </button>


                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal-body">

                                                <div class="line" x-show="loadingModal" style="padding: 10px;">
                                                    <div class="loading"></div>
                                                    <span>Processando Informação...</span>
                                                </div>


                                                <div role="tabpanel">
                                                    <!-- Nav tabs -->
                                                    <ul class="nav nav-tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tabSolicitacao"
                                                                role="tab" data-toggle="tab"
                                                                aria-expanded="false">Dados da Solicitação</a></li>
                                                        <li role="presentation" class=""><a href="#tabCadastro"
                                                                role="tab" data-toggle="tab"
                                                                aria-expanded="true">Cadastro</a></li>
                                                    </ul>
                                                    <!-- Tab panes -->
                                                    <div class="tab-content">
                                                        <div role="tabpanel" class="tab-pane active" id="tabSolicitacao">

                                                            <table class="table table-hover"
                                                                style="padding-right: 5px; padding-left: 5px;">
                                                                <thead>
                                                                    <tr class="active">
                                                                        <td style="width: 50%;"><b>Data:</b>
                                                                            <spam x-html="infoModal.data"></spam>
                                                                        </td>
                                                                        <td style="width: 50%;"><b> Hora:</b>
                                                                            <spam
                                                                                x-html="infoModal.agenda_hora?.cd_horario">
                                                                            </spam>
                                                                        </td>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr class=" ">
                                                                        <td style="width: 100%;" colspan="2">
                                                                            <b>Agenda:</b>
                                                                            <spam x-html="infoModal.agenda?.nm_agenda">
                                                                            </spam>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="active">
                                                                        <td style="width: 100%;" colspan="2">
                                                                            <b>Convênio:</b>
                                                                            <spam
                                                                                x-html="infoModal.convenios?.nm_convenio">
                                                                            </spam>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class=" ">
                                                                        <td style="width: 100%;" colspan="2">
                                                                            <b>Paciente:</b>
                                                                            <spam x-html="infoModal.nm_paciente"></spam>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="active">
                                                                        <td style="width: 50%;"><b>Data Nasc.:</b>
                                                                            <spam x-html="infoModal.nasc"></spam>
                                                                        </td>
                                                                        <td style="width: 50%;"><b>CPF:</b>
                                                                            <spam x-html="infoModal.cpf"></spam>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class=" ">
                                                                        <td style="width: 50%;"><b>Contato:</b>
                                                                            <spam x-html="infoModal.fone_contato"></spam>
                                                                        </td>
                                                                        <td style="width: 50%;"><b>Situação:</b>
                                                                            <spam
                                                                                x-html="infoModal.situacao ? infoModal.situacao.charAt(0).toUpperCase() + infoModal.situacao.slice(1) : ''">
                                                                            </spam>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>

                                                            </table>

                                                            <template x-if="imgTipo == 'pdf'">
                                                                <iframe :src="imgConteudo"
                                                                    style="width: 100%; height: 500px;"
                                                                    frameborder="0"></iframe>
                                                            </template>

                                                            <template x-if="imgTipo == 'imagem'">
                                                                <div style="text-align: center;">
                                                                    <img :src="imgConteudo"
                                                                        style="height: auto; max-width: 100%; display: inline-block;"
                                                                        alt="Anexo">
                                                                </div>
                                                            </template>

                                                            <template x-if="imgTipo == 'outro'">
                                                                <p style="color: red; font-weight: 600;">Tipo de arquivo
                                                                    não suportado
                                                                    para visualização.</p>
                                                                Click aqui para baixar: <a :href="imgConteudo"
                                                                    target="_blank"
                                                                    style="color: #337ab7; font-weight: 600;">Download do
                                                                    Anexo</a>
                                                            </template>

                                                        </div>

                                                        <div role="tabpanel" class="tab-pane " id="tabCadastro">
                                                            <div
                                                                x-show="!infoModal.cd_agendamento || infoModal.cd_agendamento === ''">

                                                                <form class="form-horizontal" id="formAgendamento"
                                                                    x-on:submit.prevent="finalizarAgendamento()">
                                                                    <input type="hidden" name="cd_agendamento_externo"
                                                                        x-model="infoModal.cd_agendamento_externo">
                                                                    <div class="row">
                                                                        <div class="col-md-6"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">Agenda:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="text"
                                                                                    class="form-control required" readonly
                                                                                    x-model="infoModal.agenda?.nm_agenda"
                                                                                    name="agenda" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-2"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">Data:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="date"
                                                                                    class="form-control required" readonly
                                                                                    x-model="infoModal.dt_agenda"
                                                                                    name="data" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-2"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">Hora
                                                                                    Inicial: <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="text"
                                                                                    class="form-control required" readonly
                                                                                    name="hora_inicial" maxlength="100"
                                                                                    x-model="infoModal.agenda_hora?.cd_horario"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-2"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">Hora
                                                                                    Final:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="text"
                                                                                    class="form-control required" readonly
                                                                                    name="hora_final" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row" style="margin-top: 10px;">
                                                                        <div class="col-md-3"
                                                                            style="padding-right: 5px; padding-left: 5px;">

                                                                            <label
                                                                                style="margin-bottom: 0px;">Profissional:
                                                                                <span class="red normal"></span></label>
                                                                            <input type="text"
                                                                                class="form-control required" readonly
                                                                                name="profissional"    maxlength="100"
                                                                                aria-required="true">

                                                                        </div>
                                                                        <div class="col-md-3"
                                                                            style="padding-right: 5px; padding-left: 5px;">

                                                                            <label style="margin-bottom: 0px;">Local de
                                                                                atendimento: <span
                                                                                    class="red normal"></span></label>
                                                                            <select class="form-control"
                                                                                style="width: 100%" required
                                                                                id="local_atendimento"
                                                                                name="local_atendimento">
                                                                                style="width: 100%">
                                                                                <option value="">...</option>
                                                                                @foreach ($request['localAtendimentos'] as $val)
                                                                                    <option value="{{ $val->cd_local }}">
                                                                                        {{ $val->nm_local }}</option>
                                                                                @endforeach
                                                                            </select>

                                                                        </div>
                                                                        <div class="col-md-3"
                                                                            style="padding-right: 5px; padding-left: 5px;">

                                                                            <label style="margin-bottom: 0px;">Tipo de
                                                                                Atendimento: <span
                                                                                    class="red normal"></span></label>
                                                                            <select class="form-control"
                                                                                style="width: 100%" required
                                                                                id="tipo_atendimento"
                                                                                name="tipo_atendimento">
                                                                                style="width: 100%">
                                                                                <option value="">...</option>
                                                                                @foreach ($request['tipoAtendimentos'] as $val)
                                                                                    <option
                                                                                        value="{{ $val->cd_tipo_atendimento }}">
                                                                                        {{ $val->nm_tipo_atendimento }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>

                                                                        </div>
                                                                        <div class="col-md-3"
                                                                            style="padding-right: 5px; padding-left: 5px;">

                                                                            <label
                                                                                style="margin-bottom: 0px;">Especialidade:
                                                                                <span class="red normal"></span></label>
                                                                            <select class="form-control" required
                                                                                id="especialidade"
                                                                                style="width: 100%" name="especialidade">
                                                                                style="width: 100%">
                                                                                <option value="">...</option>
                                                                                @foreach ($request['especialidades'] as $val)
                                                                                    <option
                                                                                        value="{{ $val->cd_especialidade }}">
                                                                                        {{ $val->nm_especialidade }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>

                                                                        </div>
                                                                    </div>

                                                                    <div class="row" style="margin-top: 10px;">
                                                                        <div class="col-md-6"
                                                                            style="padding-right: 5px; padding-left: 5px;">

                                                                            <label style="margin-bottom: 0px;">Paciente:
                                                                                <span class="red normal"></span></label>
                                                                            <br><code
                                                                                x-html="infoModal.nm_paciente ?? '--'"
                                                                                style="color: #0a7d72;background-color: #f3f5f5;font-weight: 600;">
                                                                            </code>
                                                                            <select class="form-control " name="paciente"
                                                                                id="agendamento-paciente"
                                                                                style="width: 100%">
                                                                                <option value="">Todos</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-2"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">Nasc.:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <br><code x-html="infoModal.nasc ?? '--'"
                                                                                    style="color: #0a7d72;background-color: #f3f5f5;font-weight: 600;"></code>
                                                                                <input type="date" id="data-de-nasc"
                                                                                    class="form-control required"
                                                                                    name="dt_nasc" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-2"
                                                                            style="padding-right: 5px; padding-left: 5px;">

                                                                            <label style="margin-bottom: 0px;">Sexo: <span
                                                                                    class="red normal"></span></label>
                                                                            <br><code
                                                                                style="color: #0a7d72;background-color: #f3f5f5;font-weight: 600;">....</code>
                                                                            <select class="form-control " name="sexo"

                                                                                id="id-sexo" style="width: 100%">
                                                                                <option value="">...</option>
                                                                                <option value="M">Feminino</option>
                                                                                <option value="H">Masculino</option>

                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-2"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">CPF:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <br><code x-model="infoModal.cpf ?? '--'"
                                                                                    style="color: #0a7d72;background-color: #f3f5f5;font-weight: 600;">--</code>
                                                                                <input type="text" id="cpf"
                                                                                    class="form-control required"
                                                                                    name="cpf" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row" style="margin-top: 10px;">
                                                                        <div class="col-md-6"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">Nome da
                                                                                    mãe:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="text"
                                                                                    id="nome-mae-paciente"
                                                                                    class="form-control required"
                                                                                    name="mae" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label style="margin-bottom: 0px;">Nome do
                                                                                    Pai:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="text"
                                                                                    id="nome-pai-paciente"
                                                                                    class="form-control required"
                                                                                    name="pai" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row" style="margin-top: 10px;">
                                                                        <div class="col-md-6"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label
                                                                                    style="margin-bottom: 0px;">Convênio:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="text"
                                                                                    class="form-control required" readonly
                                                                                    name="convenio" maxlength="100"
                                                                                    x-model="infoModal.convenios?.nm_convenio"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6"
                                                                            style="padding-right: 5px; padding-left: 5px;">
                                                                            <div>
                                                                                <label
                                                                                    style="margin-bottom: 0px;">Carteira:
                                                                                    <span
                                                                                        class="red normal"></span></label>
                                                                                <input type="text"
                                                                                    id="agendamento-cartao"
                                                                                    class="form-control required"
                                                                                    name="carteira" maxlength="100"
                                                                                    aria-required="true">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row" style="margin-top:20px;">
                                                                        <div class="col-md-4"></div>
                                                                        <div class="col-md-4">
                                                                            <button type="submit"
                                                                                style="font-size: 15px; margin-top: 23px; width: 100%;"
                                                                                x-html="buttonSalvarAgendamento"
                                                                                x-bind:disabled="buttonDisable"
                                                                                class="btn btn-success"> </button>
                                                                        </div>
                                                                    </div>
                                                            </div>
                                                            <div x-show="infoModal.cd_agendamento">
                                                                <div class="alert alert-info" role="alert">
                                                                    <h4 class="alert-heading">Agendamento já realizado!
                                                                    </h4>
                                                                    <p>Esta Solicitação já foi finalizada e possui um
                                                                        agendamento vinculado. </p>

                                                                    <p class="mb-0">Segue abaixo os detalhes do
                                                                        agendamento.</p>
                                                                </div>

                                                                <table class="table table-hover table-striped"
                                                                    style="padding-right: 5px; padding-left: 5px;">
                                                                    <thead>
                                                                        <tr>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary">
                                                                                    <i class="fa fa-calendar mr-1"></i>
                                                                                    Data:
                                                                                </span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.data ?? '--'"></span>
                                                                            </td>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary">
                                                                                    <i class="fa fa-clock-o mr-1"></i>
                                                                                    Hora:
                                                                                </span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.hr_agenda ?? '--'"></span>
                                                                            </td>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr class=" ">
                                                                            <td style="width: 100%;" colspan="2">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-user mr-1"></i>
                                                                                    Paciente:</span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.paciente?.nm_paciente ?? '--'"></span>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 100%;" colspan="2">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-user-md mr-1"></i>
                                                                                    Profissional:</span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.profissional?.nm_profissional ?? '--'"></span>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-stethoscope mr-1"></i>
                                                                                    Especialidade:</span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.especialidade?.nm_especialidade ?? '--'"></span>
                                                                            </td>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-credit-card mr-1"></i>
                                                                                    Convênio:</span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.convenio?.nm_convenio ?? '--'"></span>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-hospital-o mr-1"></i>
                                                                                    Local de
                                                                                    Atendimento:</span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.local?.nm_local ?? '--'"></span>
                                                                            </td>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-info-circle mr-1"></i>
                                                                                    Situação:</span>
                                                                                <span
                                                                                    class="badge badge-pill badge-info ml-1"
                                                                                    style="font-size:1em;"
                                                                                    x-html="agendamento?.tab_situacao?.nm_situacao ?? '--'"></span>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-user-plus mr-1"></i>
                                                                                    Usuário que
                                                                                    Gerou:</span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.usuarioGeracao?.nm_usuario ?? '--'"></span>
                                                                            </td>
                                                                            <td style="width: 50%;">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-user-circle-o mr-1"></i>
                                                                                    Usuário que
                                                                                    Atendeu:</span>
                                                                                <span class="font-weight-bold ml-1"
                                                                                    x-html="agendamento?.usuarioAtendimento?.nm_usuario ?? '--'"></span>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 100%;" colspan="2">
                                                                                <span class="text-secondary"><i
                                                                                        class="fa fa-sticky-note-o mr-1"></i>
                                                                                    Observações:</span>
                                                                                <span class="font-italic ml-1"
                                                                                    x-html="agendamento?.observacao ?? '--'"></span>
                                                                            </td>
                                                                        </tr>


                                                                    </tbody>
                                                                </table>


                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>

            </div>




        </div>




    </div>
    </div>
    </div>
    </div>
@endsection

@section('scripts')
    <style>
        .box-btn-float {
            position: fixed;
            bottom: 2em;
            right: 2em;
            z-index: 999;
        }

        .text-aguardando {
            color: #FF9800;
        }

        .box-btn-float button {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 3.5em;
            width: 3.5em;
            background-color: #22baa0;
            color: #ffffff;
            border: none;
            border-radius: 100%;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }

        .box-btn-float button i {
            margin: 0;
            font-size: 2rem;
        }

        .box-btn-float button:hover,
        .box-btn-float button:focus {
            background-color: #1be1bf;
            transform: translateX(0px) scale(1.1);
            transition: transform 0.3s;

        }

        .text-success {
            font-weight: bold;
        }

        #calendar .datepicker.datepicker-inline {
            width: 100%;
        }

        #calendar .datepicker.datepicker-inline table {
            margin: 0 auto;
            width: 100%;
        }

        .select2-container.select2-container--default.select2-container--open,
        .swal2-container {
            z-index: 9999;
        }
    </style>

    <script>
        const profLogado = @js(auth()->guard('rpclinica')->user()->cd_profissional);
    </script>
    <script src="{{ asset('js/rpclinica/agendamento-externo.js') }}"></script>
@endsection

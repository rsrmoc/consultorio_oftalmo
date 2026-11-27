@extends('rpclinica.layout.layout')

@section('content')
    <style>
        .ModalAgendamento .modal {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            overflow: hidden;
        }

        .ModalAgendamento .modal-dialog {
            position: fixed;
            margin: 0;
            width: 100%;
            height: 100%;
            padding: 0;
        }

        .ModalAgendamento .modal-content {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            border: 1px solid #ddd;
            border-radius: 0;
            box-shadow: none;
        }

        .ModalAgendamento .modal-header {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 60px;
            padding: 10px;
            background: #f1f3f5;
            border: 0;
        }

        .ModalAgendamento .modal-title {
            font-weight: 300;
            font-size: 2em;
            color: #444444;
            line-height: 30px;
        }

        .ModalAgendamento .modal-body {
            position: absolute;
            top: 50px;
            bottom: 0px;
            width: 100%;
            overflow: auto;
            background: #f1f3f5;
        }

        .ModalAgendamento .modal-footer {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            /*padding: 2px;*/
            background: #f1f3f5;
        }

        .ModalAgendamento .form-group {
            margin-bottom: 10px;
        }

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

        .PreExamePendente {
            color: #a94442
        }

        .PreExameRealizado {
            color: #3c763d;
        }

        .etapaRealizado {
            color: #3c763d;
            border: 1px solid #3c763d;
        }

        .btn-rounded {
            padding-left: 10px;
            padding-right: 10px;
            border-radius: 40px;
        }

        .nav-tabs>li>a {
            border-bottom: 0px;
        }

        .nav-tabs>li>a {
            margin-right: 0px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            border-right: 0px;
        }

        .select2-container .select2-selection--multiple {
            min-height: 55px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            margin-top: 2px;
            padding-right: 5px;
        }

        .select2-container .select2-search--inline .select2-search__field,
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            margin-top: none;
        }

        .label-Agendado {
            background: #F19958;
            color: #fff;
        }

        .label-Confirmado {
            background: #7a6fbe;
            color: #fff;
        }

        .label-Finalizado {
            background: #12AFCB;
            color: #fff;
        }

        .label-Pago {
            background: #2ecc71;
            color: #fff;
        }

        .label-Cancelado {
            background: #d1382d;
            color: #fff;
        }
    </style>


    <div id="app" x-data="app">

        <div class="page-title">
            <div class="row">
                <div class="col-md-10 ">
                    <h3>Tela de Escala Médica</h3>
                    <div class="page-breadcrumb">
                        <ol class="breadcrumb">
                            <li><a href="{{ route('pre-exame.listar') }}">Agendamento</a></li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-2" style="text-align: right; ">
                    <div class="row">
                        <div class="col-md-6 col-md-offset-6" style="text-align: right;">

                            <div class="btn-group">

                                <a x-on:click="getPlanilhas()" class="btn btn-default" data-toggle="tooltip"
                                    data-placement="top" title="" data-original-title="Gerar Planilhas de Escalas"
                                    x-on:click="getPlanilhas">
                                    <span aria-hidden="true" class="fa fa-file-excel-o"></span>
                                </a>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>

        <style>
            .panel-body-livre {
                box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
                transition: box-shadow 0.2s ease-in-out;
                border-top: 3px solid #2ecc71;
            }

            .info-box .color-livre i {
                color: #2ecc71;
            }

            .whastValido {
                color: #2ecc71;
            }

            .whastInvalido {
                color: #ee6414;
            }

            .whastNeutro {
                color: #333;

            }

            .panel-body-agendado {
                box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
                transition: box-shadow 0.2s ease-in-out;
                border-top: 3px solid #7a6fbe;
            }

            .info-box .color-agendado i {
                color: #7a6fbe;
            }

            .panel-body-confirmado {
                box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
                transition: box-shadow 0.2s ease-in-out;
                border-top: 3px solid #12AFCB;
            }

            .info-box .color-confirmado i {
                color: #12AFCB;
            }

            .panel-body-aguardando {
                box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
                transition: box-shadow 0.2s ease-in-out;
                border-top: 3px solid #FF9800;
            }

            .info-box .color-aguardando i {
                color: #FF9800;
            }

            .panel-body-atendido {
                box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
                transition: box-shadow 0.2s ease-in-out;
                border-top: 3px solid #f6d433;
            }

            .info-box .color-atendido i {
                color: #f6d433;
            }

            .panel-body-cancelado {
                box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
                transition: box-shadow 0.2s ease-in-out;
                border-top: 3px solid #f25656;
            }

            .info-box .color-cancelado i {
                color: #f25656;
            }

            .info-box .color-atendido i {
                color: #F19958;
            }


            .panel-body-atendido {
                box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
                transition: box-shadow 0.2s ease-in-out;
                border-top: 3px solid #F19958;
            }



            .label-black {
                background: #34425a;
            }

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

            .info-box .info-box-stats p {
                margin-bottom: 4px;
            }

            .info-box .info-box-stats span.info-box-title {
                margin-bottom: 0px;
            }

            .text-danger {
                color: #f25656;
            }

            .text-info {
                color: #12AFCB;
            }
        </style>

        <div id="main-wrapper">



            <div class="col-md-12 ">

                <div class="panel panel-white">

                    <div class="panel-body">

                        <div role="tabpanel">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs nav-justified" role="tablist">

                                <li role="presentation" class="active"><a href="#tabConsultorio" role="tab"
                                        data-toggle="tab" id="buttonTabAgendamentos"> <i class="fa fa-pencil-square-o"></i>
                                        Cadastro de Escala</a></li>

                                <li role="presentation"><a href="#tabPesquisar" role="tab" data-toggle="tab"> <i
                                            class="fa fa-folder-open"></i> Controle de Escalas</a></li>

                                <li role="presentation"><a href="#tabLogs" role="tab" data-toggle="tab"> <i
                                            class="fa fa-file-text"></i> Logs de Envio</a></li>

                                <!-- Tab panes -->
                                <div class="tab-content">

                                    <div role="tabpanel" class="tab-pane active fade in" id="tabConsultorio">

                                        @if ($errors->has('message'))
                                            <div class="alert alert-danger">
                                                {{ $errors->first('message') }}
                                            </div>
                                        @endif
                                        <div class="row">

                                            <form x-on:submit.prevent="getAgendamentos" id="form-horario" class="col-md-3"
                                                style="margin-bottom: 22px">
                                                @csrf
                                                <div id="calendar"></div>
                                                <input type="hidden" name="data" id="data-input" />
                                                <input type="hidden" name="tela" value="consultorio" />

                                                <div style="text-align: right">
                                                    <div class="btn-group" role="group" style="margin-top: 5px;"
                                                        aria-label="Third group">

                                                        <button type="button" class="btn btn-twitter m-b-xs"
                                                            x-on:click="getModalManual" style="margin-left: 5px;"
                                                            aria-hidden="true" data-toggle="tooltip" title=""
                                                            data-placement="top" data-original-title="Cadastrar">
                                                            <span aria-hidden="true" class="icon-note"></span>
                                                        </button>

                                                        <button type="button" class="btn btn-primary m-b-xs"
                                                            style="margin-left: 5px;" aria-hidden="true"
                                                            data-toggle="tooltip" title="" data-placement="top"
                                                            x-on:click="cadProfissionais"
                                                            data-original-title="Profissionais">
                                                            <span aria-hidden="true" class="icon-users"></span>
                                                        </button>

                                                        <button type="button" class="btn btn-danger m-b-xs"
                                                            style="margin-left: 5px;" aria-hidden="true"
                                                            data-toggle="tooltip" title="" data-placement="top"
                                                            x-on:click="getConfigEscala(1)"
                                                            data-original-title="Configuração">
                                                            <span aria-hidden="true" class="icon-settings"></span>
                                                        </button>

                                                        <button type="button" class="btn btn-rss m-b-xs"
                                                            style="margin-left: 5px;" aria-hidden="true"
                                                            data-toggle="tooltip" title="" data-placement="top"
                                                            x-on:click="getModalConfirmacao"
                                                            data-original-title="Envio de mensagens">
                                                            <span aria-hidden="true" class="icon-cursor"></span>

                                                        </button>


                                                        <button type="button" class="btn btn-success m-b-xs"
                                                            x-on:click="getAgendamentos()" data-toggle="tooltip"
                                                            title="" data-placement="top"
                                                            data-original-title="Atualizar" style="margin-left: 5px;">
                                                            <span style="   font-size: 14px;" aria-hidden="true"
                                                                class="icon-refresh"></span>
                                                        </button>

                                                    </div>

                                                </div>

                                                <hr style="margin-top: 7px;" />

                                                <label>Profissional:</label>
                                                <div class="form-data" style="margin-bottom: 7px">
                                                    <select class="form-control" name="profissional">
                                                        <option value="">Todos os Profissionais</option>
                                                        @foreach ($parametros['profissionais'] as $key => $prof)
                                                            <option value="{{ $prof->cd_profissional }}">
                                                                {{ $prof->nm_profissional }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <label>Localidade:</label>
                                                <div class="form-data" style="margin-bottom: 7px">
                                                    <select class="form-control" name="localidade">
                                                        <option value="">Todas as Localidades</option>
                                                        @foreach ($parametros['localidade'] as $localidade)
                                                            <option value="{{ $localidade->cd_escala_localidade }}">
                                                                {{ $localidade->nm_localidade }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>



                                                <label>Tipo de Atendimento:</label>
                                                <div class="form-data" style="margin-bottom: 7px">
                                                    <select class="form-control" name="tipo_escala">
                                                        <option value="">Todos os Tipos</option>
                                                        @foreach ($parametros['tipo_escala'] as $tipo)
                                                            <option value="{{ $tipo->cd_escala_tipo }}">
                                                                {{ $tipo->nm_tipo_escala }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <label>Situação:</label>
                                                <div class="form-data" style="margin-bottom: 7px">
                                                    <select id="select-situacao" class="form-control"
                                                        style="width: 100%; z-index: 5000" name="situacao" required>
                                                        <option value="">Todos as Situação</option>
                                                        <option value="Agendado">Agendado</option>
                                                        <option value="Confirmado">Confirmado</option>
                                                        <option value="Finalizado">Finalizado</option>
                                                        <option value="Pago">Pago</option>
                                                    </select>
                                                </div>


                                            </form>

                                            <div class="col-md-9">

                                                <div class="row">


                                                    <div class="col-lg-3 col-md-4"
                                                        style="padding-right: 5px; padding-left: 5px;">
                                                        <div class="panel info-box panel-white"
                                                            style="margin-bottom: 10px;">
                                                            <div class="panel-body panel-body-atendido"
                                                                style="padding: 10px;">
                                                                <div class="info-box-stats">
                                                                    <p class="counter" x-html="headerAgendados"></p>
                                                                    <span class="info-box-title">Agendados</span>
                                                                </div>
                                                                <div class="info-box-icon color-atendido">

                                                                    <i class="fa fa-calendar"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 col-md-4" style="  ">
                                                        <div class="panel info-box panel-white"
                                                            style="margin-bottom: 10px;">
                                                            <div class="panel-body panel-body-agendado"
                                                                style="padding: 10px;">
                                                                <div class="info-box-stats">
                                                                    <p class="counter" x-html="headerConfirmados"></p>
                                                                    <span class="info-box-title">Confirmados</span>
                                                                </div>
                                                                <div class="info-box-icon color-agendado">

                                                                    <i class="glyphicon glyphicon-ok"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 col-md-4"
                                                        style="padding-right: 5px; padding-left: 5px;">
                                                        <div class="panel info-box panel-white"
                                                            style="margin-bottom: 10px;">
                                                            <div class="panel-body panel-body-confirmado "
                                                                style="padding: 10px;">
                                                                <div class="info-box-stats">
                                                                    <p class="counter" x-html="headerFinalizados"></p>
                                                                    <span class="info-box-title">Finalizado</span>
                                                                </div>
                                                                <div class="info-box-icon color-confirmado">
                                                                    <i class="glyphicon glyphicon-check"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-3 col-md-4"
                                                        style="padding-right: 5px; padding-left: 5px;">
                                                        <div class="panel info-box panel-white"
                                                            style="margin-bottom: 10px;">
                                                            <div class="panel-body panel-body-livre"
                                                                style="padding: 10px;">
                                                                <div class="info-box-stats">
                                                                    <p><span class="counter color-livre"
                                                                            x-html="headerPagos"></span>
                                                                    </p>
                                                                    <span class="info-box-title">Pago</span>
                                                                </div>
                                                                <div class="info-box-icon color-livre">
                                                                    <i class="glyphicon glyphicon-usd"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <template x-if="messageDanger">
                                                    <div class="alert alert-danger">
                                                        <span x-text="messageDanger"></span>
                                                        <button x-on:click="messageDanger = null" type="button"
                                                            class="close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                </template>

                                                <template x-if="( inicioIcone == false )">

                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr class="active">
                                                                <th class="text-center">Escala</th>
                                                                <th>Data</th>
                                                                <th>Horario</th>
                                                                <th>Profissional</th>
                                                                <th>Localidade</th>
                                                                <th>Especialidade</th>
                                                                <th style="text-align: center;">Qtde. Escala</th>
                                                                <th style="text-align: center;">Situação</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <tr x-show="loading">
                                                                <td colspan="6">
                                                                    <div class="line">
                                                                        <div class="loading"></div>
                                                                        <span>Buscando Escalas...</span>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                            <template x-for="(item, idx) in lista">
                                                                <tr style="cursor: pointer">

                                                                    <th class="text-center">
                                                                        <span class="btn btn-default btn-rounded btn-xs "
                                                                            :style="'font-weight: 600; background-color: ' +
                                                                            item.localidade.cor"
                                                                            x-text="item.cd_escala_medica"> </span>
                                                                    </th>

                                                                    <td x-text="item.data"> </td>

                                                                    <td x-text="item.hri+' - '+item.hrf"> </td>

                                                                    <td x-text="item.profissional?.nm_profissional"> </td>

                                                                    <td x-text="item.localidade?.nm_localidade"> </td>

                                                                    <td x-text="item.especialidade?.nm_especialidade">
                                                                    </td>

                                                                    <td style="text-align: center;"
                                                                        x-text="item.qtde_escala"> </td>


                                                                    <td style="width: 80px;text-align: center;">
                                                                        <span x-bind:class="'label label-' + item.situacao"
                                                                            x-on:click="getModal(item,idx)"
                                                                            x-html="item.situacao"
                                                                            style="cursor: pointer;display: block;font-size: 11px; padding-bottom: 5px; padding-top: 3px; margin-bottom: 2px;">
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            </template>

                                                        </tbody>
                                                    </table>

                                                </template>

                                                <template x-if="lista.length === 0 && !loading ">
                                                    <div
                                                        style="display: flex; justify-content: center; align-items: center; margin-top: 40px; margin-bottom: 40px;">
                                                        <div class="text-center text-muted">
                                                            <img src="{{ asset('assets\images\escala_medica.png') }}"
                                                                style="max-width: 100%; height: auto;">
                                                        </div>
                                                    </div>
                                                </template>


                                                <template>
                                                    <p class="text-center" style="padding: 1.5em">Não há Atendimentos para
                                                        essa data
                                                    </p>
                                                </template>
                                            </div>

                                        </div>

                                    </div>

                                    <div role="tabpanel" class="tab-pane" id="tabPesquisar">

                                        <form x-on:submit.prevent="getEscalas" id="form-pesquisa-escalas">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Data Inicial: <span class="red normal">*</span></label>
                                                        <input type="date" class="form-control required"
                                                            name="dti" maxlength="100" aria-required="true" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Data Final: <span class="red normal">*</span></label>
                                                        <input type="date" class="form-control required"
                                                            name="dtf" maxlength="100" aria-required="true" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Profissional: <span class="red normal"></span></label>
                                                        <select class="form-control" tabindex="-1" style="width: 100%"
                                                            name="profissional">
                                                            <option value="">Todos os Profissionais</option>
                                                            @foreach ($parametros['profissionais'] as $key => $prof)
                                                                <option value="{{ $prof->cd_profissional }}">
                                                                    {{ $prof->nm_profissional }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Localidade: <span class="red normal"></span></label>
                                                        <select class="form-control" tabindex="-1" style="width: 100%"
                                                            name="localidade">
                                                            <option value="">Todas as Localidades</option>
                                                            @foreach ($parametros['localidade'] as $localidade)
                                                                <option value="{{ $localidade->cd_escala_localidade }}">
                                                                    {{ $localidade->nm_localidade }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Situação: <span class="red normal"></span></label>
                                                        <select class="form-control" tabindex="-1" style="width: 100%"
                                                            name="situacao">
                                                            <option value="">Selecione</option>
                                                            <option value="Agendado">Agendado</option>
                                                            <option value="Confirmado">Confirmado</option>
                                                            <option value="Finalizado">Finalizado</option>
                                                            <option value="Pago">Pago</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-1">
                                                    <button type="submit"
                                                        style="font-size: 15px; margin-top: 22px; width: 100%;"
                                                        class="btn btn-success">

                                                        <template x-if="loadingPesqEscalas">
                                                            <i class="fa fa-refresh fa-spin "></i>
                                                        </template>
                                                        <template x-if="!loadingPesqEscalas">
                                                            <span class="glyphicon glyphicon-search"
                                                                aria-hidden="true"></span>
                                                        </template>

                                                    </button>
                                                </div>

                                            </div>

                                        </form>

                                        <table class="table table-hover">
                                            <thead>
                                                <tr class="active">
                                                    <th>Escala</th>
                                                    <th>Pag.</th>
                                                    <th>Data</th>
                                                    <th>Horario</th>
                                                    <th>Profissional</th>
                                                    <th>Localidade</th>
                                                    <th>Especialidade</th>
                                                    <th>Qtde.Agend.</th>
                                                    <th>Qtde.Local</th>
                                                    <th>Qtde.Prof.</th>
                                                    <th>Qtde.Escala</th>
                                                    <th style="text-align: right">Valor Escala</th>
                                                    <th>Situação</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr x-show="loadingPesqEscalas" style="display: none;">
                                                    <td colspan="12">
                                                        <div class="line">
                                                            <div class="loading"></div>
                                                            <span>Processando Informação...</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <template x-if="QueryPesqEscalas">
                                                    <template x-for="(query, idx) in QueryPesqEscalas">
                                                        <tr style="cursor: pointer">
                                                            <th x-text="query.cd_escala_medica"> </th>
                                                            <td
                                                                x-text="(query.pagamento) ? (query.pagamento || '').toUpperCase() : '--'">
                                                            </td>
                                                            <td x-text="query.data"> </td>
                                                            <td x-text="' [ ' + query.hri + ' - ' + query.hrf + ' ] '">
                                                            </td>
                                                            <td x-text="query.profissional.nm_profissional"> </td>
                                                            <td x-text="query.localidade.nm_localidade"> </td>
                                                            <td x-text="query.especialidade.nm_especialidade"> </td>
                                                            <td x-text="query.qtde_escala ?? 0"> </td>
                                                            <td x-text="query.qtde_localidade ?? 0"> </td>
                                                            <td x-text="query.qtde_profissional ?? 0"> </td>
                                                            <td x-text="query.qtde_final ?? 0"> </td>
                                                            <td style="text-align: right"
                                                                x-text="  parseFloat(query.vl_escala || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })">
                                                            </td>
                                                            <td data-toggle="modal" class="text-center"
                                                                style="padding: 3px!important;">
                                                                <span x-bind:class="'label label-' + query.situacao"
                                                                    x-on:click="getConfEscala(query,idx)"
                                                                    x-html="query.situacao"
                                                                    style="cursor: pointer;display: block;font-size: 11px; padding-bottom: 5px; padding-top: 3px; margin-bottom: 2px;">
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>

                                            </tbody>

                                            <tfoot>
                                                <tr class="active"
                                                    x-show="QueryPesqEscalas && QueryPesqEscalas.length > 0">
                                                    <th colspan="7" class="text-right">Total:</th>
                                                    <th
                                                        x-text="QueryPesqEscalas ? QueryPesqEscalas.reduce((sum, item) => sum + parseInt(item.qtde_escala || 0), 0) : 0">
                                                    </th>
                                                    <th
                                                        x-text="QueryPesqEscalas ? QueryPesqEscalas.reduce((sum, item) => sum + parseInt(item.qtde_localidade || 0), 0) : 0">
                                                    </th>
                                                    <th
                                                        x-text="QueryPesqEscalas ? QueryPesqEscalas.reduce((sum, item) => sum + parseInt(item.qtde_profissional || 0), 0) : 0">
                                                    </th>
                                                    <th
                                                        x-text="QueryPesqEscalas ? QueryPesqEscalas.reduce((sum, item) => sum + parseInt(item.qtde_final || 0), 0) : 0">
                                                    </th>
                                                    <th style="text-align: right"
                                                        x-text="QueryPesqEscalas ? 'R$ ' + QueryPesqEscalas.reduce((sum, item) => sum + parseFloat(item.vl_escala || 0), 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : 'R$ 0,00'">
                                                    </th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>

                                        </table>


                                    </div>

                                    <div role="tabpanel" class="tab-pane" id="tabLogs">

                                        <form x-on:submit.prevent="getLogs" id="form-pesquisa-logs">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Data Inicial: <span class="red normal">*</span></label>
                                                        <input type="date" class="form-control required"
                                                            name="dti" maxlength="100" aria-required="true" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Data Final: <span class="red normal">*</span></label>
                                                        <input type="date" class="form-control required"
                                                            name="dtf" maxlength="100" aria-required="true" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Escala: <span class="red normal"></span></label>
                                                        <input type="text" class="form-control required"
                                                            name="escala" maxlength="100" aria-required="true">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Profissional: <span class="red normal"></span></label>
                                                        <select class="form-control" tabindex="-1" style="width: 100%"
                                                            name="profissional">
                                                            <option value="">Todos os Profissionais</option>
                                                            @foreach ($parametros['profissionais'] as $key => $prof)
                                                                <option value="{{ $prof->cd_profissional }}">
                                                                    {{ $prof->nm_profissional }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Tipo: <span class="red normal"> </span></label>
                                                        <select class="form-control" tabindex="-1" style="width: 100%"
                                                            name="tipo">
                                                            <option value="">Todos</option>
                                                            <option value="Email">Email</option>
                                                            <option value="Whatsapp">Whats</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-1">
                                                    <button type="submit"
                                                        style="font-size: 15px; margin-top: 22px; width: 100%;"
                                                        class="btn btn-success">

                                                        <template x-if="loadingPesqLogs">
                                                            <i class="fa fa-refresh fa-spin "></i>
                                                        </template>
                                                        <template x-if="!loadingPesqLogs">
                                                            <span class="glyphicon glyphicon-search"
                                                                aria-hidden="true"></span>
                                                        </template>

                                                    </button>
                                                </div>

                                            </div>

                                        </form>
                                        <table class="table table-hover">
                                            <thead>
                                                <tr class="active">
                                                    <th>Codigo</th>
                                                    <th>Id</th>
                                                    <th>Tipo</th>
                                                    <th>Contato</th>
                                                    <th>Data Envio</th>
                                                    <th>Enviado</th>
                                                    <th>Erro</th>
                                                    <th>Escala</th>
                                                    <th>Localidade</th>
                                                    <th>Usuario</th>
                                                    <th>Mensagem</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr x-show="loadingPesqLogs" style="display: none;">
                                                    <td colspan="6">
                                                        <div class="line">
                                                            <div class="loading"></div>
                                                            <span>Processando Informação...</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <template x-if="QueryPesqlogs">
                                                    <template x-for="query in QueryPesqlogs">
                                                        <tr>
                                                            <th x-html="query.cd_escala_send"> </th>
                                                            <td x-html="query.id"> </td>
                                                            <td x-text="query.tp_envio"> </td>
                                                            <td x-text="query.contato"> </td>
                                                            <td x-text="query.data"> </td>
                                                            <td>
                                                                <template x-if="query.status=='Nao'">
                                                                    <code style="font-weight: 600;" data-toggle="tooltip"
                                                                        title="" data-placement="top"
                                                                        data-original-title="Atualizar">Não</code>
                                                                </template>
                                                                <template x-if="query.status=='Sim'">
                                                                    <code
                                                                        style="color: #1b9b1d; background-color: #f3f9f2; font-weight: 600;">Sim</code>
                                                                </template>
                                                            </td>
                                                            <td>
                                                                <template x-if="query.status=='Nao'">
                                                                    <template x-if="query.retorno">
                                                                        <code x-text="query.retorno"></code>
                                                                    </template>
                                                                </template>
                                                            </td>
                                                            <td x-text="query.cd_escala_medica"> </td>
                                                            <td
                                                                x-text="(query.escala.localidade) ? query.escala.localidade.nm_localidade : ''">
                                                            </td>
                                                            <td x-text="query.usuario.email"> </td>
                                                            <td style="max-width: 200px;" x-text="query.msg"> </td>
                                                        </tr>
                                                    </template>
                                                </template>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>
                            </ul>
                        </div>

                        @include('rpclinica.escalas_medica.modal-profissionais', [$request, $parametros])

                        @include('rpclinica.escalas_medica.modal-escala', [$request, $parametros])


                        @include('rpclinica.escalas_medica.modal-config', [$request, $parametros])

                        @include('rpclinica.escalas_medica.modal-planilhas', [$request, $parametros])

                        <div class="ModalAgendamento">

                            @include('rpclinica.escalas_medica.modal-add', [$request, $parametros])

                            @include('rpclinica.escalas_medica.modal-confirmacao', [$request, $parametros])

                            {{--
                        @include('rpclinica.agendamento-lista.modal-bloqueio',[$request,$parametros])
                        --}}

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

        const profissionais = @js($parametros['profissionais']);
        const localidades = @js($parametros['localidade']);
        const tipo_escala = @js($parametros['tipo_escala']);
        const especialidades = @js($parametros['especialidades']);
    </script>

    <script src="{{ asset('js/simple-calendar/simple-calendar.js') }}"></script>
    <script src="{{ asset('js/rpclinica/escala_medica.js') }}"></script>
@endsection

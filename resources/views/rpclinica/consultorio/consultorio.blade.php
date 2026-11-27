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
    </style>

    <div class="page-title">
        <h3>Consultório</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">
                <li><a href="{{ route('consultorio') }}">Relação</a></li>
            </ol>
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

        .etapaExame {
            color: #2557c7;
            background-color: #f2f4f9;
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
    </style>

    <div id="app" x-data="app">

        <div id="main-wrapper">
            <div class="col-md-12 ">
                <div class="panel panel-white">
                    <div class="panel-body">

                        <div x-show="loadingModal">
                            <p class="text-center">
                                <br><br> <img style="margin-top: 50px; height: 80px;"
                                    src="{{ asset('assets\images\carregandoFormulario.gif') }}"><br><br><br>
                            </p>
                        </div>

                        <div class="absolute-loading" x-show="loading">
                            <div class="line">
                                <div class="loading"></div>
                                <span style="font-weight: bold; font-size: 1.3em; font-style: italic"
                                    x-html="'Carregando Informação...'"></span>
                            </div>
                        </div>


                        <div role="tabpanel">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs nav-justified" role="tablist">

                                <li role="presentation" class="active"><a href="#tabConsultorio" role="tab"
                                        data-toggle="tab" id="buttonTabAgendamentos"><i class="fa fa-stethoscope"></i>
                                        Consultório</a></li>

                                <li role="presentation"><a href="#tabAtendimento" role="tab" data-toggle="tab"> <i
                                            class="fa fa-pencil-square-o"></i> Cadastrar Atendimento </a></li>

                                <li role="presentation"><a href="#tabPesquisa" role="tab" data-toggle="tab"> <i
                                            class="fa fa-search-plus"></i> Pesquisar Paciente </a></li>

                                <!-- Tab panes -->
                                <div class="tab-content">

                                    <div role="tabpanel" class="tab-pane active fade in" id="tabConsultorio">

                                        <div class="row">

                                            <form x-on:submit.prevent="getHorarios" id="form-horario" class="col-md-3"
                                                style="margin-bottom: 22px">

                                                <div id="calendar"></div>
                                                <input type="hidden" name="data" id="data-input" />
                                                <input type="hidden" name="tela" value="consultorio" />

                                                <hr />

                                                <label>Situação:</label>
                                                <div class="form-data" style="margin-bottom: 16px">
                                                    <select id="select-status" class="form-control"
                                                        style="width: 100%; z-index: 5000" name="status" required>
                                                        <option value="">Todos</option>
                                                        <option value="A">Abertos</option>
                                                        <option value="F">Finalizados</option>
                                                        <!--
                                                                    @foreach ($situacao as $val)
    <option value="{{ $val->cd_situacao }}">{!! $val->icone . ' ' . $val->nm_situacao !!}</option>
    @endforeach
                                                                    -->
                                                    </select>
                                                </div>

                                                <label>Ordenação:</label>
                                                <div class="form-data" style="margin-bottom: 16px">
                                                    <select id="select-ordenacao" class="form-control"
                                                        style="width: 100%; z-index: 5000" name="ordenacao" required>
                                                        <option value="agenda">Por Ordem de Agendamento</option>
                                                        <option value="presenca">Por Ordem de Chegada</option>
                                                    </select>
                                                </div>


                                            </form>

                                            <div class="col-md-9"
                                                style="    padding-right: 0px;
                                            padding-left: 0px;">
                                                <template x-if="messageDanger">
                                                    <div class="alert alert-danger">
                                                        <span x-text="messageDanger"></span>
                                                        <button x-on:click="messageDanger = null" type="button"
                                                            class="close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                </template>


                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr class="active">
                                                            <th class="text-center">Atendimento</th>
                                                            <th>Paciente</th>
                                                            <th>Tipo Atend</th>
                                                            <th>Convênio</th>
                                                            <th>Procedimentos</th>
                                                            <template x-if="(empresa?.sn_pre_exame=='SIM')">
                                                                <th class="text-center">Pre-Exames</th>
                                                            </template>
                                                            <th>Situação</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>

                                                        <template x-for="(item, index) in horarios">

                                                            <tr>

                                                                <th class="text-center">
                                                                    <span style="font-size: 1.2em; font-style: italic;"
                                                                        class="btn btn-default btn-rounded btn-xs "
                                                                        x-on:click="clickLog(item,index)"
                                                                        x-bind:class="(item.sn_pre_exame == true) ? 'btn-success' : ''"
                                                                        x-html="(item.sn_atendimento=='S') ? item.cd_agendamento : '#####' "></span>
                                                                    <br><span style="font-weight: 400">
                                                                        <i class="fa fa-calendar"
                                                                            style="margin-right: 1px;"></i>
                                                                        <span x-text="item.hr_agenda"> </span>
                                                                    </span>

                                                                </th>

                                                                <td>
                                                                    <span x-text="item.paciente?.nm_paciente"></span>
                                                                    <span
                                                                        style="font-size: 12px; font-style: italic;"><br><b>Nome
                                                                            Social: </b>
                                                                        <span
                                                                            x-text="(item.paciente?.nome_social) ? item.paciente?.nome_social : ' -- '">
                                                                        </span>
                                                                    </span>
                                                                </td>

                                                                <td>
                                                                    <span
                                                                        x-text="item.tipo_atend?.nm_tipo_atendimento"></span>
                                                                    <span
                                                                        style="font-size: 12px; font-style: italic;"><br><b>Idade:
                                                                        </b>
                                                                        <span x-text="item.paciente?.idade_resumido">
                                                                        </span>
                                                                    </span>
                                                                </td>

                                                                <td>
                                                                    <span x-text="item.convenio?.nm_convenio"></span>
                                                                    <span
                                                                        style="font-size: 12px; font-style: italic;"><br><b>Profissional:
                                                                        </b>
                                                                        <span x-text="item.profissional?.nm_profissional">
                                                                        </span>
                                                                    </span>
                                                                </td>

                                                                <td>
                                                                    <template x-for="(valor, index2) in item.itens">
                                                                        <code style=" margin-bottom: 5px;"
                                                                            class="etapaExame">
                                                                            <span x-text="valor.exame?.nm_exame"> </span>
                                                                        </code>
                                                                    </template>
                                                                </td>

                                                                <template x-if="(empresa?.sn_pre_exame=='SIM')">
                                                                    <td class="text-center">
                                                                        <code style=" margin-bottom: 7px;"
                                                                            x-bind:class="(item.auto_refracao?.dt_liberacao != null) ?
                                                                            'PreExameRealizado' : 'PreExamePendente'">
                                                                            AutoRefração</code>
                                                                        <code style=" margin-bottom: 7px;"
                                                                            x-bind:class="(item.ceratometria?.dt_liberacao != null) ?
                                                                            'PreExameRealizado' : 'PreExamePendente'">
                                                                            Ceratometria</code>
                                                                        <code style=" margin-bottom: 5px;"
                                                                            x-bind:class="(item.formularios_imagens_ceratometria_comp
                                                                                ?.dt_exame != null) ?
                                                                            'PreExameRealizado' :
                                                                            'PreExamePendente'">
                                                                            CeratoscopiaComp.</code>
                                                                    </td>
                                                                </template>

                                                                <td style="min-width: 80px; text-align: center; cursor: pointer;"
                                                                    x-on:click="clickHorario(item,index)">

                                                                    <span
                                                                        x-html="item.situacao?.icone+' '+item.situacao?.nm_situacao"
                                                                        x-bind:class="'label ' + item.situacao?.class"
                                                                        style="cursor: pointer;display: block;font-size: 11px; padding-bottom: 5px; padding-top: 3px;">
                                                                    </span>
                                                                    <template x-if="item.sn_atendimento=='S'">
                                                                        <code> <span class="glyphicon glyphicon-time"
                                                                                aria-hidden="true"></span> <span
                                                                                x-text="item.data_atend"></span> </code>
                                                                    </template>

                                                                </td>
                                                            </tr>

                                                        </template>


                                                    </tbody>
                                                </table>

                                                <template x-if="horarios.length == 0 && !loading">
                                                    <p class="text-center" style="padding: 1.5em">Não há Atendimentos para
                                                        essa data
                                                    </p>
                                                </template>

                                            </div>
                                        </div>
                                    </div>

                                    <div role="tabpanel" class="tab-pane" id="tabPesquisa">

                                       @include('rpclinica.consultorio.consultorio_pesquisa')

                                    </div>

                                    <div role="tabpanel" class="tab-pane" id="tabAtendimento">

                                       @include('rpclinica.consultorio.consultorio_atendimento' )

                                    </div>

                                </div>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade " id="modalHistoricoLog" tabindex="-1" role="dialog"
            aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header" style="padding-left: 8px; padding-right: 8px; padding-top: 8px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h5 class="modal-title">
                            <span style="font-style: italic"
                                x-html=" '{ ' + (modalData.horario?.cd_agendamento ?? '--') +' } &nbsp;&nbsp; ' + titleize(modalData.horario?.paciente?.nm_paciente)"></span>
                        </h5>
                    </div>
                    <div class="modal-body" style="padding-left: 8px; padding-right: 8px;">

                        <table class="table ">
                            <thead>
                                <tr style="font-size: 11px;" class="active">
                                    <th>Usuário</th>
                                    <th>Situação</th>
                                    <th class="text-center">Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="log in modalData.logs">
                                    <tr style="font-size: 11px;">
                                        <th scope="row" style="font-size: 11px;">
                                            <span x-html="log.tab_usuario?.nm_usuario"></span>
                                        </th>
                                        <td>
                                            <span x-html="log.tab_situacao?.nm_situacao"></span>
                                        </td>
                                        <td class="text-center">
                                            <span x-html="log.data"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade " id="cadastro-consulta" tabindex="-1" role="dialog"
            aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title">
                            <template x-if="viewVip">
                                <i class="fa fa-star" x-on:click="vip('N')"
                                    style="color: #f8ac59;cursor: pointer;  "></i>
                            </template>
                            <template x-if="!viewVip">
                                <i class="fa fa-star-o" x-on:click="vip('S')" style=" cursor: pointer;  "></i>
                            </template>
                            <span style="font-style: italic"
                                x-html="titleize(modalData.horario?.paciente?.nm_paciente)"></span>
                        </h4>
                    </div>
                    <div class="modal-body">

                        <div class="server-stat">
                            <span
                                x-html="` <b style='font-style: italic'>Nome Social:&nbsp;&nbsp; </b> ` + ( modalData.horario.paciente?.nome_social ? titleize(modalData.horario.paciente?.nome_social) : 'Não Informado' ) ">
                            </span><br>
                            <span
                                x-html="` <b style='font-style: italic'>idade:&nbsp;&nbsp; </b> ` + ( modalData.horario.paciente?.idade_paciente ? titleize(modalData.horario.paciente?.idade_paciente) : 'Não Informado' ) ">
                            </span><br>
                            <span
                                x-html="` <b style='font-style: italic'>Profissão:&nbsp;&nbsp; </b> ` + ( modalData.horario.paciente?.profissao ? titleize(modalData.horario.paciente?.profissao) : 'Não Informado' ) ">
                            </span><br>
                            <span
                                x-html="` <b style='font-style: italic'>Convênio:&nbsp;&nbsp; </b> ` + ( modalData.horario.convenio?.nm_convenio ? titleize(modalData.horario.convenio?.nm_convenio) : 'Não Informado' ) ">
                            </span><br>
                            <span
                                x-html="`  <b style='font-style: italic'>Profissional:&nbsp;&nbsp; </b> ` + ( modalData.horario.profissional?.nm_profissional ? titleize(modalData.horario.profissional?.nm_profissional) : 'Não Informado' ) ">
                            </span><br>
                            <span
                                x-html="`  <b style='font-style: italic'>Tipo de atendimento: </b> ` + ( modalData.horario.tipo_atend?.nm_tipo_atendimento ? titleize(modalData.horario.tipo_atend?.nm_tipo_atendimento) : 'Não Informado' ) ">
                            </span>
                            <hr>

                            <span
                                x-html="`  <b style='font-style: italic'>Data Atend.: </b> ` + ( modalData.horario.data_atendimento  ? titleize(modalData.horario.data_atendimento) : 'Não Informado' ) ">
                            </span><br>
                            <span
                                x-html="`  <b style='font-style: italic'>Data Alta: </b> ` +( modalData.horario.data_finalizacao  ? titleize(modalData.horario.data_finalizacao) : 'Não Informado' ) ">
                            </span><br>
                            <span
                                x-html="`  <b style='font-style: italic'>Usuario: </b> ` +( modalData.horario.user_finalizacao?.nm_usuario  ? titleize(modalData.horario.user_finalizacao?.nm_usuario) : 'Não Informado' ) ">
                            </span>
                        </div>

                    </div>
                    <div class="modal-footer" style="text-align: center;">
                        <template x-if="modalData.horario?.tab_situacao?.permite_atender == 'S'">
                            <template x-if="modalData.horario.cd_profissional == PROF_LOGADO">
                                <div>
                                    <template x-if="modalData.horario.sn_finalizado=='S'">
                                        <a x-bind:href="`/rpclinica/consultorio-formularios/${modalData.horario.cd_agendamento}`"
                                            type="submit" class="btn btn-primary"><i class="fa fa-sign-in"
                                                style="margin-right: 10px;"></i> Reabrir Consulta</a>
                                    </template>

                                    <template x-if="!modalData.horario.sn_finalizado">
                                        <a x-bind:href="`/rpclinica/consultorio-formularios/${modalData.horario.cd_agendamento}`"
                                            type="submit" class="btn btn-success"><i class="fa fa-stethoscope"
                                                style="margin-right: 10px;"></i> Iniciar Consulta</a>
                                    </template>
                                </div>
                            </template>
                        </template>

                        <template x-if="modalData.horario?.tab_situacao?.permite_atender == 'N'">
                            <code> A situação do atendimento não permite o profissional Iniciar a Consulta! </code>
                        </template>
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
        window.empresa = @js($empresa ?? null);
    </script>
    <script src="{{ asset('js/simple-calendar/simple-calendar.js') }}"></script>
    <script src="{{ asset('js/rpclinica/consultorio.js') }}"></script>
@endsection

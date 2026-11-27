@extends('rpclinica.layout.layout')

@section('content')
    <div class="page-title">
        <h3>Tela da Tesouraria</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">
                <li><a href="{{ route('tesouraria') }}">Atendimento Particular</a></li>
            </ol>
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

        .panel-body-abertas {
            box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.2s ease-in-out;
            border-top: 3px solid #ff5722;
        }

        .info-box .color-atendido i {
            color: #f6d433;
        }

        .info-box .color-abertas i {
            color: #ff5722;
        }

        .panel-body-cancelado {
            box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.2s ease-in-out;
            border-top: 3px solid #f25656;
        }

        .info-box .color-cancelado i {
            color: #f25656;
        }

        .label-black {
            background: #34425a;
        }

        <style>.ModalAgendamento .modal {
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

        .form-control[disabled],
        .form-control[readonly],
        fieldset[disabled] .form-control {
            background-color: #f1f3f5;
            opacity: 1;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            border-right: 0px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            padding-right: 5px;
        }

        .stats-info ul li {
            padding: 5px 0;
        }
    </style>

    <style>
        .btn-group>.btn {
            padding: 6px 10px;
        }

        .btn-default.active {
            background-color: #b7ebe2;
            font-weight: 900;
        }

        .label-recebido {
            background-color: #5cb85c;
        }

        label {
            margin-bottom: 0px;
        }

        .redNot {
            color: #a94442;
            font-weight: bold;
        }
        .info-box .info-box-stats p{
            font-size: 25px;
            font-style: italic;
        }
        .ico-fechado{
            color: #1bb198;
            border: 1px solid #a7e2df;
            background-color: #f1fdf2;
            border-radius: 4px;
        }
        .ico-aberto{
            color: #a94442;
            border: 1px solid #edbece;
            background-color: #fdf5f9;
            border-radius: 4px;
        }
        .ico-parcial{
            color: #ff8f00;
            border: 1px solid #e9c497;
            background-color: #fbf6ee;
            border-radius: 4px;
        }
    </style>

    <div id="app" x-data="app">
        <div id="main-wrapper">

            <div class="row">
                <div class="col-lg-4 col-md-4" style="padding-right: 5px; padding-left: 5px;">
                    <div class="panel info-box panel-white" style="margin-bottom: 10px;">
                        <div class="panel-body panel-body-abertas" style="padding: 10px;">
                            <div class="info-box-stats">
                                <p class="counter color-abertas" x-html=" header_abertas "></p>
                                <span class="info-box-title">Abertas</span>
                            </div>
                            <div class="info-box-icon color-abertas">

                                <i class="glyphicon glyphicon-edit"  ></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4" style="padding-right: 5px; padding-left: 5px;">
                    <div class="panel info-box panel-white" style="margin-bottom: 10px;">
                        <div class="panel-body panel-body-confirmado " style="padding: 10px;">
                            <div class="info-box-stats">
                                <p class="counter color-confirmado" x-html=" header_fechadas "></p>
                                <span class="info-box-title">Faturadas</span>
                            </div>
                            <div class="info-box-icon color-confirmado">
                                <i class="glyphicon glyphicon-check"></i>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4 col-md-4" style="padding-right: 5px; padding-left: 5px;">
                    <div class="panel info-box panel-white" style="margin-bottom: 10px;">
                        <div class="panel-body panel-body-livre" style="padding: 10px;">
                            <div class="info-box-stats">
                                <p><span class="counter color-livre" x-html=" header_recebidas "></span>
                                </p>
                                <span class="info-box-title">Recebidas</span>
                            </div>
                            <div class="info-box-icon color-livre">
                                <i class="glyphicon glyphicon-usd"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="panel panel-white">
                    <div class="panel-body">

                        <form x-on:submit.prevent="getAtendimentos" id="form-horario">
                            @csrf
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Data Inicial: <span class="red normal">*</span></label>
                                        <input type="date" class="form-control required" name="dti" required
                                            value="{{ $request['dti'] }}"  >
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Data Final: <span class="red normal">*</span></label>
                                        <input type="date" class="form-control required" name="dtf"
                                            value="{{ $request['dtf'] }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Atendimento: <span class="red normal"></span></label>
                                        <input type="text" class="form-control required" name="repasse" maxlength="100"
                                            aria-required="true">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Profissional: <span class="red normal"></span></label>
                                        <select class="form-control" style="width: 100%" name="profissional">
                                            <option value="">Todos os Profissionais</option>
                                            @foreach ($profissionais ?? [] as $key => $prof)
                                                <option value="{{ $prof->cd_profissional }}"> {{ $prof->nm_profissional }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Situação: <span class="red normal"></span></label>
                                        <select class="form-control" tabindex="-1" style="width: 100%" name="situacao">
                                            <option value="">Selecione</option>
                                            <option value="Aberta">Aberta</option>
                                            <option value="Fechada">Fechada</option>
                                            <option value="Paga">Paga</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <button type="submit" style="font-size: 15px; margin-top: 18px; width: 100%;"
                                        class="btn btn-success">

                                        <template x-if="loadingSearch">
                                            <i class="fa fa-refresh fa-spin "></i>
                                        </template>
                                        <template x-if="!loadingSearch">
                                            <span class="glyphicon glyphicon-search" aria-hidden="true"></span>
                                        </template>

                                    </button>
                                </div>

                            </div>

                        </form>

                        <table class="table table-striped table-hover">
                            <thead>
                                <tr class="active">
                                    <th class="text-center">Atendimento</th>
                                    <th>Paciente</th>
                                    <th>Convênio</th>
                                    <th>Agenda</th>
                                    <th>Profissional</th>
                                    <th>Tipo Atend.</th>
                                    <th class="text-right">Vlr.Conta</th>
                                    <th class="text-right">Vlr.Financeiro</th>
                                    <th class="text-right">Vlr.Recebido</th>
                                    <th class="text-right">Descontos</th>
                                    <th class="text-center">Controle</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr x-show="loading">
                                    <td colspan="11" class="text-center" style="vertical-align: middle;">
                                        <div class="line"
                                            style="display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%;">
                                            <div class="loading"></div>
                                            <span style="font-size: 1.2em; font-style: italic;">Atualizando
                                                Atendimentos...</span>
                                        </div>
                                    </td>
                                </tr>
                                <template x-if="horarios">
                                    <template x-for="(horario, index) in horarios">

                                        <tr style="cursor: pointer" >

                                            <th class="text-center">
                                                <span   x-html="horario.cd_agendamento ?? ''"></span>
                                            </th>

                                            <td>
                                                <span x-text="horario.paciente?.nm_paciente ?? ''"></span>
                                            </td>
                                            <td>
                                                <span x-text="horario.convenio?.nm_convenio ?? ''"></span>
                                            </td>
                                            <td>
                                                <span x-text="horario.agenda?.nm_agenda ?? ' -- '"></span>
                                            </td>

                                            <td>
                                                <span x-text="horario.profissional?.nm_profissional ?? ''"></span>
                                            </td>

                                            <td>
                                                <span x-text="horario.tipo_atend?.nm_tipo_atendimento ?? ''"></span>
                                            </td>

                                            <td class="text-right  ">
                                                <span style="  font-style: italic; font-weight: 600"
                                                    x-html="vlConta(horario.itens,'F')"></span>
                                            </td>

                                            <td class="text-right ">
                                                <span style="  font-style: italic; font-weight: 600"
                                                    x-html="valorFinanceiro(horario.boleto,'F')"> </span>
                                            </td>

                                             <td class="text-right ">
                                                <span style="  font-style: italic; font-weight: 600"
                                                    x-html="valorFinanceiro(horario.boleto,'R')"> </span>
                                            </td>

                                             <td class="text-right ">
                                                <span style="  font-style: italic; font-weight: 600"
                                                    x-html="valorDesconto(horario.boleto,vlConta(horario.itens,'T') ?? 0,horario.situacao_conta)"> </span>
                                            </td>


                                            <td class="text-center  ">
                                                <line>
                                                    <i class="fa fa-file-text-o ico-fechado" x-bind:class="(horario.situacao_conta=='A') ? 'fa fa-file-text-o ico-aberto' : 'fa fa-file-text-o ico-fechado' "
                                                        data-toggle="modal" data-target=".modalFaturamento"
                                                        x-on:click="clickAtendimento(horario,index)"
                                                        style="margin-right: 0px; padding: 4px 6px;"
                                                        title="Conta médica"></i>

                                                    <i
                                                        x-bind:class="'fa fa-money ' + ico_financeiro(horario.boleto)"
                                                        style="margin-right: 0px; padding: 4px 5px; "
                                                        data-toggle="modal" data-target=".modalFinanceiro"
                                                        x-on:click="clickAtendimento(horario,index)"
                                                        title="Conta médica"></i>
                                                </line>
                                            </td>


                                        </tr>
                                    </template>
                                </template>
                                <template x-if="horarios.length > 0">
                                    <tr>
                                        <td colspan="6" style=" text-align: right; font-style: italic; font-weight: 600">Total</td>
                                        <td   style="text-align: right;" >
                                            <span style="  font-style: italic; font-weight: 600" x-html="tableTotal(horarios,'F')"></span>
                                        </td>
                                        <td   style="text-align: right;" >
                                            <span style="  font-style: italic; font-weight: 600" x-html="tableTotal(horarios,'B')"></span>
                                        </td>
                                        <td   style="text-align: right;" >
                                            <span style="  font-style: italic; font-weight: 600" x-html="tableTotal(horarios,'R')"></span>
                                        </td>
                                        <td style="text-align: right;">
                                            <span style="font-style: italic; font-weight: 600" x-html="tableTotalDesconto(horarios)"></span>
                                        </td>
                                        <td   style="text-align: right;"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <template x-if="!horarios || horarios.length === 0">
                            <p class="text-center"
                                style="padding: 1.5em; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('assets\images\conta_aberta.png') }}" width="200"
                                    style="display: block; margin: 0 auto;">
                                Não há atendimentos para esse dia
                            </p>
                        </template>







                        <div>
                            @include('rpclinica.recepcao.modal.modal_tesouraria_faturamento')
                        </div>
                        <div>
                            @include('rpclinica.recepcao.modal.modal_tesouraria_financeiro')
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>
@endsection

@section('scripts')
       <script src="{{ asset('assets/js/pages/table-data.js') }}"></script>
        <script src="{{ asset('assets/plugins/3d-bold-navigation/js/main.js') }}"></script>
        <script src="{{ asset('assets/plugins/jquery-mockjax-master/jquery.mockjax.js') }}"></script>
        <script src="{{ asset('assets/plugins/moment/moment.js') }}"></script>
        <script src="{{ asset('assets/plugins/datatables/js/jquery.datatables.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/x-editable/bootstrap3-editable/js/bootstrap-editable.js') }}"></script>
        <script src="{{ asset('assets/js/pages/table-data.js') }}"></script>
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

        #cadastro-consulta .tabpanel .nav.nav-tabs li {

            text-align: center;
        }

        #cadastro-consulta .tabpanel .nav.nav-tabs li.active {
            font-weight: bold;
        }
    </style>

    <script src="{{ asset('js/simple-calendar/simple-calendar.js') }}"></script>
    <script src="{{ asset('js/rpclinica/tesouraria.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#examplepopo').dataTable();
        $('#examplepopo-editable').DataTable();
        });
        function moeda(a, e, r, t) {
            let n = "",
                h = j = 0,
                u = tamanho2 = 0,
                l = ajd2 = "",
                o = window.Event ? t.which : t.keyCode;
            if (13 == o || 8 == o)
                return !0;
            if (n = String.fromCharCode(o),
                -1 == "0123456789".indexOf(n))
                return !1;
            for (u = a.value.length,
                h = 0; h < u && ("0" == a.value.charAt(h) || a.value.charAt(h) == r); h++);
            for (l = ""; h < u; h++) - 1 != "0123456789".indexOf(a.value.charAt(h)) && (l += a.value.charAt(h));
            if (l += n, 0 == (u = l.length) && (a.value = ""), 1 == u && (a.value = "0" + r + "0" + l), 2 == u && (a.value =
                    "0" + r + l), u > 2) {
                for (ajd2 = "",
                    j = 0,
                    h = u - 3; h >= 0; h--)
                    3 == j && (ajd2 += e,
                        j = 0),
                    ajd2 += l.charAt(h),
                    j++;
                for (a.value = "",
                    tamanho2 = ajd2.length,
                    h = tamanho2 - 1; h >= 0; h--)
                    a.value += ajd2.charAt(h);
                a.value += r + l.substr(u - 2, u)
            }
            return !1
        }
    </script>
@endsection

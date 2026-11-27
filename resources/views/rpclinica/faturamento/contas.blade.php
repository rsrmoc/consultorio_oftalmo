@extends('rpclinica.layout.layout')

@section('content')
    <div class="page-title">
        <table style="width: 100%">
            <tr>
                <td style="width: 60%">
                    <h3>Relação de Contas</h3>
                    <div class="page-breadcrumb">
                        <ol class="breadcrumb">
                            <li><a href="{{ route('paciente.listar') }}">Relação</a></li>
                        </ol>
                    </div>
                </td>
                <td style="width: 40%; text-align: right; font-size: 300">
                    <div class="panel-body">
                        <div class="btn-group">




                        </div>
                    </div>
                </td>
            </tr>
        </table>



    </div>
    <style>
        #form-parametros .col-lg-1,
        .col-lg-10,
        .col-lg-11,
        .col-lg-12,
        .col-lg-2,
        .col-lg-3,
        .col-lg-4,
        .col-lg-5,
        .col-lg-6,
        .col-lg-7,
        .col-lg-8,
        .col-lg-9,
        .col-md-1,
        .col-md-10,
        .col-md-11,
        .col-md-12,
        .col-md-2,
        .col-md-3,
        .col-md-4,
        .col-md-5,
        .col-md-6,
        .col-md-7,
        .col-md-8,
        .col-md-9,
        .col-sm-1,
        .col-sm-10,
        .col-sm-11,
        .col-sm-12,
        .col-sm-2,
        .col-sm-3,
        .col-sm-4,
        .col-sm-5,
        .col-sm-6,
        .col-sm-7,
        .col-sm-8,
        .col-sm-9,
        .col-xs-1,
        .col-xs-10,
        .col-xs-11,
        .col-xs-12,
        .col-xs-2,
        .col-xs-3,
        .col-xs-4,
        .col-xs-5,
        .col-xs-6,
        .col-xs-7,
        .col-xs-8,
        .col-xs-9 {
            padding-right: 3px;
            padding-left: 3px;
        }
        .nav-tabs>li>a {
            border-bottom: 0px;
            margin-right: 0;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice{
            padding-right: 5px;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove{
            border-right: none;
        }
    </style>
    <div id="main-wrapper" x-data="app">
        <div class="row">
            <div class="col-md-12 ">

                <div role="tabpanel">
                    <!-- Nav tabs -->

                    <div class="tab-content">
                        <!--tabFaturamento-->
                        <div role="tabpanel" class="tab-pane active fade in" id="tabFaturamento">

                            <div class="panel-heading clearfix"
                                style="padding-bottom: 4px; height: auto; padding-top: 5px;">

                                <form x-on:submit.prevent="getPageFaturamento" id="form-parametros-faturamento"
                                    style="width: 100%">
                                    <div class="row">
                                        <div class="col-xs-2 " style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Data Inicial: <spam class="red"> *</spam> </label>
                                                <input type="date" name="dti" value="{{ $parametros['dti'] }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-xs-2 " style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Data Final: <spam class="red"> *</spam> </label>
                                                <input type="date" name="dtf" value="{{ $parametros['dtf'] }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-xs-2 " style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Atendimento: </label>
                                                <input type="text" name="atendimento" placeholder="Atendimento"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-xs-2" style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Beneficiário: </label>
                                                <input type="text" name="beneficiario" placeholder="Beneficiário"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-xs-2 " style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Nr.Guia: </label>
                                                <input type="text" name="guia" placeholder="Nr Guia"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-xs-2 "style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Situação do Atendimento: </label>
                                                <select class="form-control m-b-sm" style="width: 100%" name="situacao">
                                                    <option value="">Todas Situações</option>
                                                    @foreach ($parametros['situacao_atendimento'] as $val)
                                                        <option value="{{ $val->cd_situacao }}">{{ $val->nm_situacao }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>



                                        <div class="col-xs-3 "style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Convênio: </label>
                                                <select class="form-control m-b-sm" style="width: 100%" name="convenio">
                                                    <option value="">Todos Convênios</option>
                                                    @foreach ($parametros['convenio'] as $val)
                                                        <option value="{{ $val->cd_convenio }}">{{ $val->nm_convenio }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-3" style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Agenda: </label>
                                                <select class="form-control m-b-sm" style="width: 100%" name="agenda">
                                                    <option value="">Todas Agendas</option>
                                                    @foreach ($parametros['agenda'] as $val)
                                                        <option value="{{ $val->cd_agenda }}">{{ $val->nm_agenda }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-3" style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Profissional: </label>
                                                <select class="form-control m-b-sm" style="width: 100%"
                                                    name="profissional">
                                                    <option value="">Todos Proofissionais</option>
                                                    @foreach ($parametros['profissional'] as $val)
                                                        <option value="{{ $val->cd_profissional }}">
                                                            {{ $val->nm_profissional }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-2" style="padding-left: 10px;">
                                            <div class="form-group" style="margin-bottom: 5px;">
                                                <label>Situação Guia: </label>
                                                <select class="form-control m-b-sm" style="width: 100%"
                                                    name="situacao_guia">
                                                    <option value="">Todas Guias</option>
                                                    @foreach ($parametros['situacao_guia'] as $val)
                                                        <option value="{{ $val->cd_situacao_guia }}">{{ $val->nm_situacao }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-1">
                                            <button type="submit" class="btn btn-success" x-html="buttonPesquisar"
                                                style="width: 100%; margin-top: 25px;"></button>
                                        </div>
                                        <div class="col-xs-2">
                                            <div class="form-group" style="margin-bottom: 0px;">
                                                <div class="checkbox" style="  margin-top: 0px;  margin-bottom: 0px;">
                                                    <label style="padding-left: 7px;">
                                                        <div class="checker"><span><input type="checkbox" name="sem_guia" value="1"></span></div> Atendimentos Sem Guias
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-2">
                                            <div class="form-group" style="margin-bottom: 0px;">
                                                <div class="checkbox" style="  margin-top: 0px;  margin-bottom: 0px;">
                                                    <label style="padding-left: 7px;">
                                                        <div class="checker"><span><input type="checkbox" name="com_guia" value="1"></span></div> Atendimentos Com Guias
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </form>

                            </div>

                            <div class="row">
                                <div class="col-md-12 ">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="display table dataTable table-striped">
                                                <thead>
                                                    <tr class="active">
                                                        <th>Atendimento</th>
                                                        <th>Data</th>
                                                        <th>Paciente</th>
                                                        <th>Profissional</th>
                                                        <th>Convênio</th>
                                                        <th>Tipo</th>
                                                        <th class="text-right">Total</th>
                                                        <th class="text-right">Recebido</th>
                                                        <th class="text-right">Glosado</th>
                                                        <th class="text-center">Guias</th>
                                                        <th class="text-center">Situação</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr x-show="loadingPesq">
                                                        <td colspan="11">
                                                            <div class="line">
                                                                <div class="loading"></div>
                                                                <span>Processando Informação...</span>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <template x-if="paginatedDataFaturamento">
                                                        <template x-for=" (query, index)  in paginatedDataFaturamento">

                                                            <tr x-show="!loadingPesq">
                                                                <th>
                                                                    <i x-bind:class="'text-' + (query.situacao_conta === 'A' ? 'success fa fa-unlock' : 'danger fa fa-unlock-alt')"></i>
                                                                    <span x-html="query.cd_agendamento"></span>
                                                                </th>
                                                                <td>
                                                                    <span x-html=" query.data ?? ' -- '"></span>
                                                                </td>
                                                                <td x-html="query.paciente?.nm_paciente ?? ' -- ' ">
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        x-html="query.profissional?.nm_profissional ?? ' -- '"></span>
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        x-html="query.convenio?.nm_convenio ?? ' -- '"></span>
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        x-html="query.tipo_atend?.nm_tipo_atendimento ?? ' -- '"></span>
                                                                </td>

                                                                <td class="text-right" style="font-weight: 900">
                                                                    <span x-html=" formatMoney((query.itens ?? []).reduce((total, mov) => total + (parseFloat(mov.vl_total) || 0), 0)) "></span>
                                                                </td>
                                                                <td class="text-right" style="font-weight: 900">
                                                                    <span
                                                                        x-html="formatMoney((query.itens ?? []).reduce((total, mov) => total + (parseFloat(mov.vl_recebido) || 0), 0)) "></span>
                                                                </td>
                                                                <td class="text-right" style="font-weight: 900">
                                                                    <span
                                                                        x-html="formatMoney((query.itens ?? []).reduce((total, mov) => total + (parseFloat(mov.vl_glosado) || 0), 0))"></span>
                                                                </td>
                                                                <td class="text-right" style="font-weight: 900">

                                                                    <template x-for="(guia, guia_index) in query.guia" :key="index">

                                                                        <span class="label" data-toggle="modal"
                                                                            data-target="#ModalGuia"
                                                                            x-on:click="clickModalGuia(query,index,guia_index)"
                                                                            x-html="'&nbsp;'+guia.situacao_guia?.icone + ' &nbsp;' + guia.nr_guia + '&nbsp;'"
                                                                            x-bind:style="'cursor: pointer;display: block;font-size: 11px; margin: 2px; padding-bottom: 3px; padding-top: 3px; border:1px solid ' + (guia.situacao_guia?.cor ?? '#ffffff') + '; color: ' + (guia.situacao_guia?.cor ?? '#ffffff')">
                                                                        </span>

                                                                    </template>
                                                                </td>
                                                                <td class="text-center" style="width: 80px;">
                                                                    <span class="label" data-toggle="modal"
                                                                        data-target="#ModalAtendimento"
                                                                        style="width: 100%; display: block; box-sizing: border-box; cursor: pointer; display: block; font-size: 11px; padding-bottom: 5px; padding-top: 3px;"
                                                                        x-on:click="clickModal(query,index)"
                                                                        x-html="query.situacao.icone + ' '+ query.situacao.nm_situacao"
                                                                        x-bind:class="query.situacao.class" ></span>

                                                                </td>

                                                            </tr>

                                                        </template>
                                                    </template>
                                                </tbody>

                                            </table>
                                            <!-- Botões de Paginação -->
                                            <div align="right">

                                                <ul class="pagination" style="border-radius: 4px; margin-bottom: 0px;">
                                                    <li>
                                                        <button type="button" class="btn btn-default"
                                                            @click="goToPageFaturamento(1)"
                                                            style="border-radius: 4px 0px 0px 4px;"
                                                            :disabled="currentPage === 1">
                                                            <i class="fa fa-angle-double-left"></i>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button type="button" class="btn btn-default"
                                                            @click="previousPageFaturamento()"
                                                            :disabled="currentPage === 1">
                                                            <i class="fa fa-angle-left"></i>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button type="button" class="btn btn-default"
                                                            @click="nextPageFaturamento()"
                                                            :disabled="currentPage === totalPages">
                                                            <i class="fa fa-angle-right"></i>

                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button type="button" class="btn btn-default"
                                                            @click="goToPageFaturamento(totalPagesFaturamento)"
                                                            style="border-radius: 0px 4px 4px 0px;"
                                                            :disabled="currentPageFaturamento === totalPagesFaturamento">
                                                            <i class="fa fa-angle-double-right"></i>
                                                        </button>
                                                    </li>

                                                </ul><br>
                                                <span style="font-style: italic"
                                                    x-html="'<strong>Pagina </strong> ' + currentPageFaturamento + ' <strong> de </strong> ' + totalPagesFaturamento">
                                                </span> <br>
                                                <span style="font-style: italic"
                                                    x-html="'<strong>Total de Linhas</strong> ' + totalPagesFaturamento ">
                                                </span>

                                            </div>

                                            <div class="box-footer clearfix"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>


            </div>
        </div>

        @include('rpclinica.faturamento.modal_atendimento')

        @include('rpclinica.faturamento.modal_guia')




    </div>
@endsection

@if (auth()->guard('rpclinica')->user()->cd_profissional)
    @section('scripts')
        <style>
            #calendar .datepicker.datepicker-inline {
                width: 100%;
            }

            #calendar .datepicker.datepicker-inline table {
                margin: 0 auto;
                width: 100%;
            }

            /* Mantem dropdowns de select acima do backdrop do modal */
            .modal-open #select2-drop,
            .modal-open .select2-drop,
            .modal-open .select2-drop-mask,
            .modal-open .select2-container--open,
            .modal-open .dropdown-menu {
                z-index: 200000 !important;
            }

            .select2-container.select2-container--default.select2-container--open,
            .swal2-container {}
        </style>
        <script>
            const query = null;
        </script>

        <script src="{{ asset('js/rpclinica/faturamento-listar.js') }}"></script>
    @endsection
@endif

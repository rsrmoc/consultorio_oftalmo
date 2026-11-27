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

    .label-Aberta {
        background: #F19958;
        color: #fff;
    }

    .label-Confirmada {
        background: #7a6fbe;
        color: #fff;
    }

    .label-Fechada {
        background: #12AFCB;
        color: #fff;
    }

    .label-Paga {
        background: #2ecc71;
        color: #fff;
    }

    .label-Cancelada {
        background: #d1382d;
        color: #fff;
    }

</style>


<div id="app" x-data="app">

    <div class="page-title">
        <div class="row">
            <div class="col-md-8 ">
                <h3>Repasse Médico</h3>
                <div class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('pre-exame.listar') }}">Relação</a></li>
                    </ol>
                </div>
            </div>
            <div class="col-md-4" style="text-align: right; ">
                <div class="row">
                    <div class="col-md-6 col-md-offset-6" style="text-align: right;">

                        <div class="btn-group">

                            <a href="#" class="btn btn-default" data-toggle="tooltip" x-on:click="modalCadastro()" data-placement="top" title="" data-original-title="Cadastrar Repasse">
                                <span aria-hidden="true" class="icon-note"></span>
                            </a>

                            <a href="#" class="btn btn-default" data-toggle="tooltip" x-on:click="getPlanilhas()" data-placement="top" title="" data-original-title="Gerar Relatório XLS">
                                <span aria-hidden="true" class="icon-cloud-download"></span>
                            </a>

                            <a href="#" class="btn btn-default" data-toggle="tooltip" x-on:click="modalConfigRepasse()" data-placement="top" title="" data-original-title="Configuração Repasse">
                                <span aria-hidden="true" class="icon-settings"></span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            @include('rpclinica.escalas_medica.modal-add-repasse',[$request,$parametros])

            @include('rpclinica.escalas_medica.modal-repasse',[$request,$parametros])

            @include('rpclinica.escalas_medica.modal-planilhas-repasse',[$request,$parametros])

            @include('rpclinica.escalas_medica.modal-repasse-config',[$request,$parametros])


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

                            <!-- Tab panes -->
                            <div class="tab-content">

                                <div role="tabpanel" class="tab-pane active fade in" id="tabPesquisar">

                                    <form x-on:submit.prevent="getProducoes(1)" id="form-pesquisa-producao">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Competência Inicial: <span class="red normal">*</span></label>
                                                       <input type="text" class="form-control required" name="dti" value="{{$request['dti']}}" maxlength="07"  required
                                                           x-on:keyup="$event.target.value = $event.target.value.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1/$2').substr(0, 7)"
                                                           x-on:blur="$event.target.value = $event.target.value.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1/$2').substr(0, 7)">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Competência Final: <span class="red normal">*</span></label>
                                                       <input type="text" class="form-control required" name="dtf" value="{{$request['dtf']}}" maxlength="07"  required
                                                           x-on:keyup="$event.target.value = $event.target.value.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1/$2').substr(0, 7)"
                                                           x-on:blur="$event.target.value = $event.target.value.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1/$2').substr(0, 7)">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Repasse: <span class="red normal"></span></label>
                                                    <input type="text" class="form-control required" name="repasse" maxlength="100" aria-required="true">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Profissional: <span class="red normal"></span></label>
                                                    <select class="form-control"  style="width: 100%" name="profissional">
                                                        <option value="">Todos os Profissionais</option>
                                                        @foreach($parametros['profissionais'] as $key => $prof)
                                                        <option value="{{ $prof->cd_profissional }}"> {{ $prof->nm_profissional }}</option>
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
                                                <button type="submit" style="font-size: 15px; margin-top: 22px; width: 100%;" class="btn btn-success">

                                                    <template x-if="loadingProducao">
                                                        <i class="fa fa-refresh fa-spin "></i>
                                                    </template>
                                                    <template x-if="!loadingProducao">
                                                        <span class="glyphicon glyphicon-search" aria-hidden="true"></span>
                                                    </template>

                                                </button>
                                            </div>

                                        </div>

                                    </form>

                                    <table class="table table-hover">
                                        <thead>
                                            <tr class="active">
                                                <th>Repasse</th>
                                                <th>Competencia</th>
                                                <th>Profissional</th>
                                                <th>Usuario</th>
                                                <th>Dt.Cadastro</th>
                                                <th>Dt.Previsão</th>
                                                <th>Dt.Pagamento</th>
                                                <th>Escalas</th>
                                                <th>Qtde. Pacientes</th>
                                                <th>Valor</th>
                                                <th>Situação</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr x-show="loadingProducao" style="display: none;">
                                                <td colspan="11">
                                                    <div class="line">
                                                        <div class="loading"></div>
                                                        <span>Processando Informação...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <template x-if="QueryProducao">
                                                <template x-for="(query, idx) in QueryProducao" :key="idx">
                                                    <tr>
                                                        <th>
                                                            <a :href="'{{ route('producao.medica.doc', '') }}/' + query.cd_repasse" x-text="query.cd_repasse" target="_blank"></a>
                                                        </th>
                                                        <td x-text="query.data"></td>
                                                        <td x-text="query.profissional?.nm_profissional || '-'"></td>
                                                        <td x-text="query.usuario.email || '--'"></td>
                                                        <td x-text="query.data_cadastro || '--'"></td>
                                                        <td x-text="query.data_previsao || '--'"></td>
                                                        <td x-text="query.data_pagamento || '--'"></td>
                                                        <td x-text="query.qtde_escalas || 0"></td>
                                                        <td x-text="query.qtde_pacientes || 0"></td>
                                                        <td x-text="(parseFloat(query.vl_repasse || 0).toFixed(2).replace('.', ','))"></td>

                                                        <td class="text-center" style="width: 80px;">
                                                            <span x-on:click="modalRepasse(query)" x-bind:class="'label label-' + (query.situacao || 'default')" x-text="query.situacao || 'N/A'" style="font-size: 11px; padding-bottom: 5px; display: block; cursor: pointer;"></span>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>

                                        </tbody>

                                    </table>

                                    <template x-if="(!QueryProducao || QueryProducao.length === 0) && !loadingProducao">
                                        <div style="display: flex; justify-content: center; align-items: center; margin-top: 40px; margin-bottom: 40px;">
                                            <div class="text-center text-muted">
                                                <img src="{{ asset('assets\images\repasse_medica.png') }}" style="max-width: 100%; height: auto;">
                                            </div>
                                        </div>
                                    </template>

                                    <!-- Paginação -->
                                    <div class="row" x-show="QueryProducao && QueryProducao.length > 0" style="margin-top: 20px;">
                                        <div class="col-md-5">
                                            <div class="dataTables_info" role="status" aria-live="polite">
                                                <span x-text="`Mostrando ${from || 0} até ${to || 0} de ${total || 0} registros`"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="dataTables_paginate paging_simple_numbers" style="text-align: right;">
                                                <ul class="pagination" style="margin: 0;">
                                                    <!-- Botão Anterior -->
                                                    <li :class="{'disabled': currentPage === 1}">
                                                        <a href="#" x-on:click.prevent="prevPage()" aria-label="Anterior" :disabled="currentPage === 1">
                                                            <span aria-hidden="true">&laquo;</span>
                                                        </a>
                                                    </li>

                                                    <!-- Páginas -->
                                                    <template x-for="page in getPaginationRange()" :key="page">
                                                        <li :class="{'active': page === currentPage, 'disabled': page === '...'}">
                                                            <template x-if="page === '...'">
                                                                <span>...</span>
                                                            </template>
                                                            <template x-if="page !== '...'">
                                                                <a href="#" x-on:click.prevent="goToPage(page)" x-text="page"></a>
                                                            </template>
                                                        </li>
                                                    </template>

                                                    <!-- Botão Próximo -->
                                                    <li :class="{'disabled': currentPage === lastPage}">
                                                        <a href="#" x-on:click.prevent="nextPage()" aria-label="Próximo" :disabled="currentPage === lastPage">
                                                            <span aria-hidden="true">&raquo;</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </ul>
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
    const datai = @js($request['dti']);
    const dataf = @js($request['dtf']);
</script>

<script src="{{ asset('js/rpclinica/producao_medica.js') }}"></script>

@endsection

@extends('rpclinica.layout.layout')

@section('filterHeader')
    <li>
        <a href="javascript:void(0);" class="waves-effect waves-button waves-classic " data-toggle="modal" data-target=".modalParametros"><i class="fa fa-filter"></i></a>
    </li>
@endsection

@section('content')


    <div id="app" x-data="app">
        <div id="main-wrapper">
            <style>
                .info-box .info-box-stats span.info-box-title {
                    font-size: 17px;
                    margin-bottom: 0px;
                }

                .stats-info ul li {
                    border-bottom: 1px solid #eee;
                    padding: 8px 0;
                }
                .bold{
                    font-weight: bold;
                }

                /* Reduzir fonte nos cards de escala médica */
                .col-lg-2 .info-box-title {
                    font-size: 1em !important;
                }
            </style>

            <!-- Cards -->
            @if(($user->perfil?->dashboard_inicial=='exame')||($user->perfil?->dashboard_inicial=='consultorio'))
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="headerAtendimento"></p>
                                    <span class="info-box-title" x-html="cardUm">Atendimentos</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #7a6fbe;" class="fa fa-user-md"></i>
                                </div>
                                <span class="info-box-title"
                                    style=" margin-left: 20px; font-size:16px;margin-bottom: 10px;color: #B0B0B0;" x-html="dt"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="headerExame"></p>
                                    <span class="info-box-title" x-html="cardDois">Total de Exames</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #12AFCB;" class="fa fa-stethoscope"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p><span class="counter" x-html="headerPendente"></span></p>
                                    <span class="info-box-title" x-html="cardTres">Exames Pendentes</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #f25656;" class="fa fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="headerLaudado"></p>
                                    <span class="info-box-title" x-html="cardQuatro">Exames Laudados</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #22BAA0;" class="fa fa-check-square"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif


            @if( ($user->perfil?->dashboard_inicial=='escala_medica') )
                <!-- Cards -->
                <div class="row">
                    <div class="col-lg-2 col-md-4 col-sm-6" style="    padding-right: 0px;">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="escalaAberta || '0'"></p>
                                    <span class="info-box-title">Escala Aberta</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #7a6fbe;" class="fa fa-calendar-o"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6" style="    padding-right: 0px;">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="escalaConfirmada || '0'"></p>
                                    <span class="info-box-title">Escala Confirmada</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #12AFCB;" class="fa fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6" style="    padding-right: 0px;">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="escalaFinalizada || '0'"></p>
                                    <span class="info-box-title">Escala Finalizada</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #22BAA0;" class="fa fa-check-square-o"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6" style="    padding-right: 0px;">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="repasseAberto || '0'"></p>
                                    <span class="info-box-title">Repasse Aberto</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #f39c12;" class="fa fa-money"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6" style="    padding-right: 0px;">
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="repasseFechado || '0'"></p>
                                    <span class="info-box-title">Repasse Fechado</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #f25656;" class="fa fa-lock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6"  >
                        <div class="panel info-box panel-white">
                            <div class="panel-body">
                                <div class="info-box-stats">
                                    <p class="counter" x-html="repassePago || '0'"></p>
                                    <span class="info-box-title">Repasse Pago</span>
                                </div>
                                <div class="info-box-icon">
                                    <i style="color: #009b88;" class="fa fa-credit-card"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <!-- Grafico Escalas Medicas -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title">Escalas por Situação</h3>
                            </div>
                            <div class="panel-body">
                                <div id="flotPieEscala" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title">Escalas por Localidade</h3>
                            </div>
                            <div class="panel-body">
                                <div id="flotPieLocalidade" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title">Repasses por Situação</h3>
                            </div>
                            <div class="panel-body">
                                <div id="flotPieRepasse" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h4 class="panel-title" style="font-size: 13px;">Repasses por Profissional</h4>
                            </div>
                            <div class="panel-body">
                                <div id="flotPieRepasseProfissional" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h4 class="panel-title" style="font-size: 13px;">Repasses por Localidade</h4>
                            </div>
                            <div class="panel-body">
                                <div id="flotPieRepasseLocalidade" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOP 10 Profissionais -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title">TOP 10 Profissionais por Valor de Repasse</h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px; text-align: center;">#</th>
                                                <th>Profissional</th>
                                                <th style="text-align: right;">Pendente</th>
                                                <th style="text-align: right;">Pago</th>
                                                <th style="text-align: right;">Valor Total</th>
                                            </tr>
                                        </thead>
                                        <tbody x-show="topProfissionais && topProfissionais.length > 0">
                                            <template x-for="(prof, index) in topProfissionais" :key="index">
                                                <tr>
                                                    <td style="text-align: center; font-weight: bold;" x-text="index + 1"></td>
                                                    <td x-text="prof.nm_profissional"></td>
                                                    <td style="text-align: right; font-weight: bold; color: #c53d07;" x-text="'R$ ' + parseFloat((prof.total_repasse - prof.total_pago)).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                    <td style="text-align: right; font-weight: bold; color: #22BAA0;" x-text="'R$ ' + parseFloat(prof.total_pago).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                    <td style="text-align: right; font-weight: bold; color: #2c22ba;" x-text="'R$ ' + parseFloat(prof.total_repasse).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tbody x-show="!topProfissionais || topProfissionais.length === 0">
                                            <tr>
                                                <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                                    <i class="fa fa-folder-open-o" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                                    Sem dados para exibir
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title">TOP 10 Localidades por Valor de Repasse</h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px; text-align: center;">#</th>
                                                <th>Localidade</th>
                                                <th style="text-align: right;">Pendente</th>
                                                <th style="text-align: right;">Pago</th>
                                                <th style="text-align: right;">Valor Total</th>
                                            </tr>
                                        </thead>
                                        <tbody x-show="topLocalidades && topLocalidades.length > 0">
                                            <template x-for="(loc, index) in topLocalidades" :key="index">
                                                <tr>
                                                    <td style="text-align: center; font-weight: bold;" x-text="index + 1"></td>
                                                    <td x-text="loc.nm_localidade"></td>
                                                    <td style="text-align: right; font-weight: bold; color: #c53d07;" x-text="'R$ ' + parseFloat((loc.total_repasse - loc.total_pago)).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                    <td style="text-align: right; font-weight: bold; color: #22BAA0;" x-text="'R$ ' + parseFloat(loc.total_pago).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                    <td style="text-align: right; font-weight: bold; color: #2c22ba;" x-text="'R$ ' + parseFloat(loc.total_repasse).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tbody x-show="!topLocalidades || topLocalidades.length === 0">
                                            <tr>
                                                <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                                    <i class="fa fa-folder-open-o" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                                    Sem dados para exibir
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endif

            @if($user->perfil?->dashboard_inicial=='exame')

                <!-- Grafico exame -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title" x-html="'Atendimentos - ' + dt_extenso + '<small> ' + nmProfissional + ' </small>'"></h3>
                            </div>
                            <div class="panel-body">
                                <div id="flot1" style="text-align: center"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title" x-html="'Pendência de Laudos <small> ' + nmProfissional + ' </small>' "></h3>
                            </div>
                            <div class="panel-body">
                                <div id="flot3" style="text-align: center"></div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Lista exame -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="panel panel-white" >
                            <style>
                                .pac_atend::-webkit-scrollbar {
                                    display: none;
                                }
                            </style>
                            <div class="stats-info" style="width: 100%;">
                                <div class="panel-heading" style="width: 100%;">
                                    <h4 class="panel-title" style="width: 100%;">
                                        <table style="width: 100%;">
                                            <tr>
                                                <td style=" width: 70%;">
                                                    <i class="fa fa-exclamation-triangle" style="color: #D6464B; margin-right: 7px;" aria-hidden="true"></i>  Laudos Pendentes
                                                </td>
                                                <td style=" width: 30%; text-align: right;">
                                                    <a   x-bind:href="'/rpclinica/inicio-xls-laudo/'+data+'/0'">  <i style="color: #D6464B; font-weight: bold;margin-right:0px"  class="fa fa-file-excel-o"></i> </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </h4>
                                </div>
                                <div class="panel-body pac_atend"  style="  width: 100%; height: 300px;   overflow-y: scroll; ">
                                    <ul class="list-unstyled">

                                        <template x-if="examePendente">
                                            <template x-for=" (val, index)  in examePendente">
                                                <li><span x-html="val.nome"></span>
                                                    <div class="  bold pull-right" style="color:#0062a5;" x-html="val.laudado"></div>
                                                    <div class="  bold pull-right" style="color:#4e5e6f;" x-html="'&nbsp;/&nbsp;'"></div>
                                                    <div class="  bold pull-right" style="color:#D6464B;" x-html="val.qtde"></div>
                                                </li>
                                            </template>
                                        </template>
                                        <template x-if="!examePendente">
                                            <div style="text-align: center; width: 100%;display: flex;align-items: center;justify-content: center;padding: 20px;">
                                                <img  style="text-align: center; margin-top: 100px;"   src="{{ asset('assets\images\vazio.png') }}">
                                            </div>
                                        </template>

                                        <div style="text-align: center;" x-show="loadListaExame" >
                                            <i style="  font-size: 4em; margin-top: 100px;" class="fa fa-spinner fa-spin"></i>
                                        </div>


                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="display: flex; align-items: center; justify-content: center; padding: 20px;  ">
                            @if ($emp->type_logo)
                                <img src = "data:{{ $emp->type_logo }};base64,{{ $emp->logo }}" class="img-fluid">
                            @else
                                <img height="100" src="{{ asset('assets\images\logo_inicial.svg') }}">
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-white">

                            <div class="stats-info" style="width: 100%;">
                                <div class="panel-heading" style="width: 100%;">
                                    <h4 class="panel-title" style="width: 100%;">
                                        <table style="width: 100%;">
                                            <tr>
                                                <td style=" width: 70%;">
                                                    <i class="fa fa-check-square-o" style="color: #0062a5; margin-right: 7px;" aria-hidden="true"></i>  Laudos Realizados
                                                </td>
                                                <td style=" width: 30%; text-align: right;">
                                                    <a   x-bind:href="'/rpclinica/inicio-xls-laudo/'+data+'/1'">  <i style="color: #0062a5; font-weight: bold;margin-right:0px"  class="fa fa-file-excel-o"></i> </a>
                                                </td>
                                            </tr>
                                        </table>


                                    </h4>
                                </div>
                                <div class="panel-body pac_atend"  style="  width: 100%; height: 300px;   overflow-y: scroll; ">
                                    <ul class="list-unstyled">
                                        <template x-if="exameLaudado">
                                            <template x-for=" (val, index)  in exameLaudado">
                                                    <li><span x-html="val.nome"></span>
                                                        <div class="  bold pull-right" style="color: #0062a5" x-html="val.qtde"></div>
                                                    </li>
                                            </template>
                                        </template>
                                        <template x-if="!exameLaudado">
                                            <div style="text-align: center; width: 100%;display: flex;align-items: center;justify-content: center;padding: 20px;">
                                                <img  style="text-align: center;margin-top: 100px;" src="{{ asset('assets\images\vazio.png') }}">
                                            </div>
                                        </template>
                                        <div style="text-align: center;" x-show="loadListaExame" >
                                            <i style="  font-size: 4em;margin-top: 100px;" class="fa fa-spinner fa-spin"></i>
                                        </div>


                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

            @if($user->perfil?->dashboard_inicial=='consultorio')
                <!-- Grafico consultorio -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h3 class="panel-title" x-html="'Atendimentos - ' + dt_extenso + ' <small> ' + nmProfissional +'</samall>'"></h3>
                            </div>
                            <div class="panel-body">
                                <div id="flot1" style="text-align: center"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="panel panel-white" >
                            <style>
                                .pac_atend::-webkit-scrollbar {
                                    display: none;
                                }
                            </style>
                            <div class="stats-info">
                                <div class="panel-heading">
                                    <h4 class="panel-title"><i style="color: #009b88;" class="fa fa-medkit"></i> Pacientes Atendidos</h4>
                                </div>
                                <div class="panel-body pac_atend"  style="  width: 100%; height: 300px;   overflow-y: scroll; ">
                                    <ul class="list-unstyled">

                                        <template x-if="exameLaudado">
                                            <template x-for=" (val, index)  in exameLaudado">
                                                <li><span x-html="val.paciente"></span>
                                                    <div class="text-success bold pull-right" x-html="val.data"></div>
                                                </li>
                                            </template>
                                        </template>
                                        <template x-if="!exameLaudado">
                                            <div style="text-align: center; width: 100%">
                                                <img  style="text-align: center; margin-top: 100px;"   src="{{ asset('assets\images\vazio.png') }}">
                                            </div>
                                        </template>

                                        <div style="text-align: center;" x-show="loadListaExame" >
                                            <i style="  font-size: 4em; margin-top: 100px;" class="fa fa-spinner fa-spin"></i>
                                        </div>


                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-4" style="-webkit-box-shadow: 0 5px 5px -5px rgba(0, 0, 0, .1); -moz-box-shadow: 0 5px 5px -5px rgba(0, 0, 0, .1);
                    box-shadow: 0 5px 5px -5px rgba(0, 0, 0, .1); margin-bottom: 25px;   border-radius: 0;" >
                        <div style="display: flex; align-items: center; justify-content: center; padding: 20px; background: white;  ">

                            @if ($emp->type_logo)
                                <img src = "data:{{ $emp->type_logo }};base64,{{ $emp->logo }}" class="img-fluid" style="max-width: 350px;" >
                            @else
                                <img   src="{{ asset('assets\images\logo_inicial.svg') }}" >
                            @endif

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-white">

                            <div class="stats-info">
                                <div class="panel-heading">
                                    <h4 class="panel-title"> <span class="glyphicon glyphicon-calendar" style="color: #0062a5; margin-right: 7px;" aria-hidden="true"></span>  Pacientes Agendados</h4>
                                </div>
                                <div class="panel-body pac_atend"  style="  width: 100%; height: 300px;   overflow-y: scroll; ">
                                    <ul class="list-unstyled">
                                        <template x-if="examePendente">
                                            <template x-for=" (val, index)  in examePendente">
                                                    <li><span x-html="val.paciente"></span>
                                                        <div class="  bold pull-right" style="color: #0062a5" x-html="val.data"></div>
                                                    </li>
                                            </template>
                                        </template>
                                        <template x-if="!examePendente">
                                            <div style="text-align: center; width: 100%">
                                                <img  style="text-align: center;margin-top: 100px;" src="{{ asset('assets\images\vazio.png') }}">
                                            </div>
                                        </template>
                                        <div style="text-align: center;" x-show="loadListaExame" >
                                            <i style="  font-size: 4em;margin-top: 100px;" class="fa fa-spinner fa-spin"></i>
                                        </div>


                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


            @endif


            @if($user->perfil?->dashboard_inicial=='logo')
                <div class="row">
                    <div class="col-md-4 col-md-offset-4">
                        <div style="display: flex; align-items: center; justify-content: center; padding: 20px; padding-top: 80px;  ">
                            @if ($emp->type_logo)
                                <img src = "data:{{ $emp->type_logo }};base64,{{ $emp->logo }}"  >
                            @else
                                <img height="100" src="{{ asset('assets\images\logo_inicial.svg') }}">
                            @endif
                        </div>
                    </div>
                </div>

            @endif

            <div class="modal fade modalParametros" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="mySmallModalLabel">Parametros de Pesquisa</h4>
                        </div>
                        <div class="modal-body">
                            <div class="row" style="margin-bottom: 10px; margin-top: 15px;">

                                <div class="col-md-offset-2 col-md-8 col-sm-12 col-xs-12 ">
                                    <div class="form-group  ">
                                        <label>Competência: <span class="red normal"></span></label>
                                        <input type="month" class="form-control " x-model="data"  maxlength="10" aria-required="true">
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                            <button type="button" x-on:click="getDataPanel" data-dismiss="modal" class="btn btn-success">Pesquisar</button>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>

@endsection

@section('scripts')
    <script src="{{ asset('assets/plugins/flot/jquery.flot.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/flot/jquery.flot.time.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/flot/jquery.flot.symbol.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/flot/jquery.flot.resize.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/flot/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/flot/jquery.flot.pie.min.js') }}"></script>

    <script>

        const data = @js($request['data']);
        const msgWhast = @js($msgZap);

    </script>

    @if($user->perfil?->dashboard_inicial=='exame')
        <script src="{{ asset('js/rpclinica/inicial-dashboard-exames.js') }}"></script>
    @endif

    @if($user->perfil?->dashboard_inicial=='consultorio')
        <script src="{{ asset('js/rpclinica/inicial-dashboard-consultorio.js') }}"></script>
    @endif

    @if($user->perfil?->dashboard_inicial=='escala_medica')
        <script src="{{ asset('js/rpclinica/inicial-dashboard-escala-medica.js') }}"></script>
    @endif

@endsection

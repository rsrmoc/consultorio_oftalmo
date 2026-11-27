<form x-on:submit.prevent="getPesquisaPac" id="form-pesquisa-pac" style="">
    <div class="row">
        <div class="col-md-2">
            <div class="form-group">
                <label>Data Inicial: <span class="red normal">*</span></label>
                <input type="date" class="form-control required" value="{{ old('dti') }}" name="dti"
                    maxlength="100" aria-required="true" required>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label>Data Final: <span class="red normal">*</span></label>
                <input type="date" class="form-control required" value="{{ old('dtf') }}" name="dtf"
                    maxlength="100" aria-required="true" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>Nome do Paciente: <span class="red normal"></span></label>
                <input type="text" class="form-control required" value="{{ old('paciente') }}" name="paciente"
                    maxlength="100" aria-required="true">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Nome do Profissional: <span class="red normal"></span></label>
                <input type="text" class="form-control required" value="{{ old('profissional') }}"
                    name="profissional" maxlength="100" aria-required="true">
            </div>
        </div>
        <div class="col-md-1">
            <button type="submit" style="font-size: 15px; margin-top: 22px;" class="btn btn-success"><span
                    class="glyphicon glyphicon-search" aria-hidden="true"></span> </button>
        </div>
    </div>
</form>

<table class="table table-hover">
    <thead>
        <tr class="active">
            <th>Código</th>
            <th>Data</th>
            <th>Paciente</th>
            <th>Profissional</th>
            <th>Especialidade</th>
            <th>Situação</th>
        </tr>
    </thead>

    <tbody>
        <tr x-show="loadingPesq">
            <td colspan="6">
                <div class="line">
                    <div class="loading"></div>
                    <span>Processando Informação...</span>
                </div>
            </td>
        </tr>
        <template x-for="query in QueryPesqPac">
            <tr style="cursor: pointer" x-on:click="clickPesquisaPac(query)">
                <th>
                    <span x-text="query.cd_agendamento"></span>
                </th>
                <th>
                    <span x-text="query.dt_agenda"></span>
                </th>
                <td>
                    <span x-text="query.nm_paciente"></span>
                </td>
                <td>
                    <span x-text="query.nm_profissional"></span>
                </td>
                <td>
                    <span x-text="query.nm_especialidade"></span>
                </td>
                <td>
                    <span x-text="query.situacao" class="label"
                        x-bind:class="classLabelSituacao[query.situacao.toLocaleLowerCase()]">
                </td>
            </tr>
        </template>
    </tbody>
</table>

<div class="ModalAgendamento">
    <div class="modal" id="agendamento-pesq-pac">
        <div class="modal-dialog modal-lg">

            <div class="absolute-loading" x-show="loadingPesqPac">
                <div class="line">
                    <div class="loading"></div>
                    <span style="font-weight: bold; font-size: 1.3em; font-style: italic"
                        x-html="'Carregando Informação...'"></span>
                </div>
            </div>

            <div class="modal-header">

                <div class="line" style="justify-content: space-between">

                    <h4 class="modal-title"
                        x-html="'&nbsp;'+modalPac.atend.nm_paciente+' [ #'+ modalPac.atend.cd_agendamento+' ]  '  ">
                    </h4>

                    <div class="line">
                        <template x-if="modalPac.agendamento.permite_atender=='S'">
                            <template x-if="profLogado == modalPac.agendamento.cd_profissional">
                                <button type="button" class="btn btn-default btn-rounded" style="color: #22BAA0"
                                    x-on:click="reabrirAtend(modalPac.agendamento.cd_agendamento)">
                                    <i class="fa fa-stethoscope"></i>
                                    Reabrir Atendimento
                                </button>
                            </template>
                        </template>

                        <button type="button" class="close m-l-sm" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                    class="icon-close"></span></span>
                        </button>
                    </div>
                </div>

            </div>

            <div class="modal-body ">

                <div class="tab-content">

                    <div class="tab-pane active">

                        <h2 class="no-m m-b-lg" style="margin-bottom: 0px;"> <span aria-hidden="true"
                                class="icon-user"></span> Dados
                            do Paciente
                        </h2>
                        <hr style="color: #333; margin-top: 10px;">

                        <ul class="list-paciente-info" style="gap: 1rem;">

                            <li class="col-md-5">
                                <strong>Nome do Paciente:</strong><br>
                                <span x-text="modalPac.agendamento.nm_paciente" class="upper"></span>
                            </li>

                            <li class="col-md-3">
                                <strong> Data de Nascimento:</strong><br>
                                <span x-text="modalPac.agendamento.dt_nascimento" class="upper"></span>
                            </li>

                            <li class="col-md-3">
                                <strong> Sexo:</strong><br>
                                <span x-text="modalPac.agendamento.ds_sexo" class="upper"></span>
                            </li>

                            <li class="col-md-2">
                                <strong>CPF do Paciente:</strong><br>
                                <span x-text="modalPac.agendamento.cpf" class="upper"></span>
                            </li>

                            <li class="col-md-2">
                                <strong>RG do Paciente:</strong><br>
                                <span x-text="modalPac.agendamento.rg" class="upper"></span>
                            </li>

                            <li class="col-md-3">
                                <strong>Celular do Paciente:</strong><br>
                                <span x-text="modalPac.agendamento.celular" class="upper"></span>
                            </li>

                            <li class="col-md-4">
                                <strong>Email do Paciente:</strong><br>
                                <span x-text="modalPac.agendamento.email" class="upper"></span>
                            </li>

                        </ul>
                        <br><br>

                        <h2 class="no-m m-b-lg" style="margin-bottom: 0px;"> <span aria-hidden="true"
                                class="icon-docs"></span> Dados
                            do
                            Atendimento</h2>
                        <hr style="color: #333; margin-top: 10px;">

                        <ul class="list-paciente-info" style="gap: 1rem;">

                            <li class="col-md-3">
                                <strong>Codigo do Atendimento:</strong><br>
                                <span x-text="modalPac.agendamento.cd_agendamento" class="upper"></span>
                            </li>

                            <li class="col-md-3">
                                <strong> Data do Atendimento:</strong><br>
                                <span x-text="modalPac.agendamento.dt_agendamento" class="upper"></span>
                            </li>

                            <li class="col-md-5">
                                <strong> Profissional do
                                    Atendimento:</strong><br>
                                <span x-text="modalPac.agendamento.nm_profissional" class="upper"></span>
                            </li>

                            <li class="col-md-4">
                                <strong> Especialidade do
                                    Atendimento:</strong><br>
                                <span x-text="modalPac.agendamento.nm_especialidade" class="upper"></span>
                            </li>

                            <li class="col-md-4">
                                <strong> Local de Atendimento:</strong><br>
                                <span x-text="modalPac.agendamento.nm_especialidade" class="upper"></span>
                            </li>

                            <li class="col-md-3">
                                <strong> Tipo de Atendimento:</strong><br>
                                <span x-text="modalPac.agendamento.tipo" class="upper"></span>
                            </li>

                            <li class="col-md-4">
                                <strong> Descrição do
                                    Procedimento:</strong><br>
                                <span x-text="modalPac.agendamento.nm_proc" class="upper"></span>
                            </li>

                            <li class="col-md-4">
                                <strong> Convênio do
                                    Atendimento:</strong><br>
                                <span x-text="modalPac.agendamento.nm_convenio" class="upper"></span>
                            </li>

                            <li class="col-md-3">
                                <strong> Valor:</strong><br>
                                <span x-text="modalPac.agendamento.valor" class="upper"></span>
                            </li>
                        </ul>
                        <br><br>
                        <div class="row">
                            <div class="col-md-8">
                                <h2 class="no-m m-b-lg" style="margin-bottom: 0px;"> <span aria-hidden="true"
                                        class="icon-docs"></span> Anamnese
                                </h2>
                            </div>
                            <div class="col-md-4" style="text-align: right">
                                <button type="button" class="btn btn-success m-b-xs"
                                    style="padding: 2px 12px; font-size: 15px; margin-bottom: 0px;"
                                    x-html="loading_btn === true ? `<span class='loader'></span>` : `<i class='fa fa-print' style='margin-right: 0px;''></i>`"
                                    x-on:click="imprimirAnamnese(modalPac.agendamento.cd_agendamento)">
                                </button>
                            </div>
                        </div>

                        <hr style="color: #333; margin-top: 10px;">

                        <ul class="list-paciente-info" style="gap: 1rem;">
                            <li class="col-md-11">
                                <strong>Anamnese:</strong><br>
                                <span x-html="nl2br(modalPac.agendamento.anamnese)"></span>
                            </li>

                            <li class="col-md-11">
                                <strong>Exame Fisico:</strong><br>
                                <span x-html="nl2br(modalPac.agendamento.exame_fisico)"></span>
                            </li>

                            <li class="col-md-11">
                                <strong>Hipótese Diagnóstica:</strong><br>
                                <span x-html="nl2br(modalPac.agendamento.hipotese_diagnostica)"></span>
                            </li>

                            <li class="col-md-11">
                                <strong>Conduta:</strong><br>
                                <span x-html="modalPac.agendamento.conduta"></span>
                            </li>

                        </ul>
                        <br><br>

                        <h2 class="no-m m-b-lg" style="margin-bottom: 0px;"> <span aria-hidden="true"
                                class="icon-doc"></span>
                            Documentos</h2>
                        <hr style="color: #333; margin-top: 10px;">

                        <table class="table table-hover">
                            <thead>
                                <tr class="active">
                                    <th>Codigo do Documento</th>
                                    <th>Descrição do Documento</th>
                                    <th>Data do Documento</th>
                                    <th class="text-center">Imprimir</th>
                                </tr>
                            </thead>

                            <tbody>
                                <template x-for="query in modalPac.doc">
                                    <tr>
                                        <th>
                                            <span x-text="query.cd_documento"></span>
                                        </th>
                                        <td>
                                            <span x-text="query.formulario?.nm_formulario"></span>
                                        </td>
                                        <td>
                                            <span x-text="query.dt_doc"></span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success m-b-xs"
                                                style="padding: 2px 12px; font-size: 15px;     margin-bottom: 0px;"
                                                x-html="loading_btn && query.cd_documento === codDoc ? `<span class='loader'></span>` : `<i class='fa fa-print' style='margin-right: 0px;''></i>`"
                                                x-on:click="imprimirDocumento(query.cd_documento,query.cd_agendamento)">
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>

                        </table>

                        <br><br>

                        <h2 class="no-m m-b-lg" style="margin-bottom: 0px;"> <span aria-hidden="true"
                                class="icon-tag"></span> Exames
                        </h2>
                        <hr style="color: #333; margin-top: 10px;">

                        <ul class="list-paciente-info" style="gap: 1rem;">
                            <li class="col-md-11">
                                <span x-html="modalPac.agendamento.historico_exames"></span>
                            </li>
                        </ul>

                        <br><br>

                        <h2 class="no-m m-b-lg" style="margin-bottom: 0px;"> <span aria-hidden="true"
                                class="icon-bag"></span> Anexos
                        </h2>
                        <hr style="color: #333; margin-top: 10px;">

                        <table class="table table-hover">
                            <thead>
                                <tr class="active">
                                    <th>Codigo do Anexo</th>
                                    <th>Descrição do Anexo</th>
                                    <th>Data do Anexo</th>
                                    <th class="text-center">Visualizar</th>
                                </tr>
                            </thead>

                            <tbody>
                                <template x-for="query in modalPac.anexos">
                                    <tr>
                                        <th>
                                            <span x-text="query.cd_anexo"></span>
                                        </th>
                                        <th>
                                            <span x-text="query.nome"></span>
                                        </th>
                                        <th>
                                            <span x-text="query.dt_anexo"></span>
                                        </th>
                                        <td class="text-center">

                                            <a class="btn btn-success" x-bind:href="query.url_arquivo"
                                                x-bind:download="query.nome"
                                                style="padding: 2px 12px; font-size: 15px;     margin-bottom: 0px;">
                                                <i class="fa fa-cloud-download" style="margin-right: 0px;"></i>
                                            </a>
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

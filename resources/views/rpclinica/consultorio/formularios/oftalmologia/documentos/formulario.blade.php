<div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Documentos
                    </h3>
                    <div class="panel-control">
                        <span class="label label-primary" x-show="CHECKLIST_ADMISSAO.formulario?.cd_formulario">
                            <i class="fa fa-pencil"></i> Edição do formulário com ID:
                            <span x-text="CHECKLIST_ADMISSAO.formulario?.cd_formulario ?? '--'"></span>
                        </span>
                    </div>

                </div>
            </div>
        </div>
        <div class="panel-body" x-data="{ index: 0, showHistory: false }">
            <form class="form-horizontal" x-on:submit.prevent="storeDocumento" id="form_DOCUMENTO" method="post">
                @csrf
                <input type="hidden" name="cdDocumento" x-model="Anamnese.cdDocumento">
                <div class="form-group" style="margin-bottom: 5px;">

                    <div class="col-md-6">
                        <label class="mat-label"><strong>Lista de Documentos</strong> <span
                                class="red normal">*</span></label>
                        <select class="form-control input-sm" style="width: 100%;" id="modeloDocumento"
                            name="cd_formulario">
                            <option value="">...</option>
                            <template x-for="item in modeloDocumento">
                                <option :value="item.cd_formulario" x-text="item.nm_formulario">
                                </option>
                            </template>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="mat-label"><strong>Titulo</strong> <span class="red normal"></span></label>
                        <input type="text" class="form-control  " style="height: 30px;" name="titulo"
                            maxlength="100" aria-required="true" x-model="Anamnese.Titulo">
                    </div>
                    <div class="col-md-12" style="margin-top: 5px;">


                        <textarea id="editor-formulario-documento" name="documento"></textarea>




                    </div>
                </div>
                <div class="panel-footer col-md-12">

                    <div class="row">
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success" x-html="buttonSalvar"
                                x-bind:disabled="buttonDisabled"> </button>

                            <button type="button" class="btn btn-primary " x-on:click="cancelarEdicao"
                                x-show="(snEdicaoDoc==true)"><i class="fa fa-mail-reply"></i> Cancelar Edição</button>

                        </div>
                        <div class="col-md-5" style="text-align: center">

                            <code style=""
                                x-html="'Documento ' + Anamnese.Titulo + ' {codigo: ' + Anamnese.cdDocumento + '} esta sendo editado!'"
                                x-show="(snEdicaoDoc==true)">
                            </code>
                        </div>
                        <div class="col-md-3" style="text-align: right">

                            <button type="button" class="btn btn-default btn-rounded" style="color: #12AFCB"
                                  x-bind:disabled="buttonModeloDisabled"
                                x-on:click.prevent="storeModelo('DOC')">
                                &nbsp;<span aria-hidden="true" class="icon-tag"></span>&nbsp;&nbsp; Salvar Modelo&nbsp;
                            </button>
                        </div>

                    </div>

                </div>
            </form>

            <template x-if="CHECKLIST_ADMISSAO.formData.length > 0">

                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profissional</th>
                            <th>Data</th>
                            <th class="text-center">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in CHECKLIST_ADMISSAO.formData" :key="index">
                            <tr>
                                <th scope="row" x-text="item.cd_formulario"></th>
                                <td x-text="item.profissional?.nm_profissional"></td>
                                <td x-text="item.data"></td>
                                <td class="text-center">
                                    <i class="fa fa-print text-success"
                                        x-on:click="imprimirChecklistAdmissao(item.cd_formulario)" style="cursor: pointer"
                                        aria-hidden="true"></i>
                                    <i class="fa fa-pencil text-info" x-on:click="editChecklistAdmissao(item)"
                                        style="cursor: pointer" aria-hidden="true"></i>
                                    <i class="fa fa-trash text-danger"
                                        x-on:click="deleteChecklistAdmissao(item.cd_formulario)" style="cursor: pointer"
                                        aria-hidden="true"></i>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

            </template>


        </div>
    </div>

</div>

<div class="col-md-2 col-sm-2 col-xs-12 col-lg-3">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title">Histórico</h3>
                    <div class="panel-control">
                        <a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title=""
                            data-original-title="Histórico Completo"><i class="icon-docs"
                                x-on:click="modalChecklistAdmissao({{ $agendamento->cd_paciente }},null)"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-group" role="tablist" aria-multiselectable="true">
        <template x-if="CHECKLIST_ADMISSAO.history.length > 0">
            <div class="panel panel-default" style="    border-radius: 0px;">
                <template x-for="item in CHECKLIST_ADMISSAO.history">
                    <div class="panel-heading" role="tab" id="headHist" style="margin: 1px; padding: 10px; ">
                        <h4 class="panel-title"
                            style=" font-size: 12px; cursor: pointer; padding-top:1px; padding-bottom:1px; "
                            x-html=" iconHistry + ' ' + FormatData(item.dt_formulario)+ ' -  { ' + item.cd_agendamento + ' } ' "
                            x-on:click="modalChecklistAdmissao({{ $agendamento->cd_paciente }},item.cd_formulario)">
                        </h4>
                    </div>
                </template>
            </div>
        </template>

    </div>
</div>

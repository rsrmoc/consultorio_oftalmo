<div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Ficha Cirurgica e Anestesiológica
                    </h3>
                    <div class="panel-control">
                        <span class="label label-primary" x-show="FICHA_CIRURGICA.formulario?.cd_formulario">
                            <i class="fa fa-pencil"></i> Edição do formulário com ID:
                            <span x-text="FICHA_CIRURGICA.formulario?.cd_formulario ?? '--'"></span>
                        </span>
                    </div>

                </div>
            </div>
        </div>
        <div class="panel-body" x-data="{ index: 0, showHistory: false }">
            <form class="form-horizontal" x-on:submit.prevent="storeFichaCirurgica" id="form_FICHA_CIRURGICA" method="post">
                @csrf
                <input type="hidden" name="id" x-model="FICHA_CIRURGICA.formulario.cd_formulario">

                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-sm-4" style="padding-left: 2px; padding-right: 2px;">
                        <label for="input-Default" class="control-label">Data da Anamnese: <span class="red normal" >*</span></label>
                        <input type="date" class="form-control input-sm text-center" name="data" required x-model="FICHA_CIRURGICA.formulario.data_formulario">
                    </div>
                    <div class="col-sm-8" style="padding-left: 2px; padding-right: 2px;">
                        <label for="input-help-block" class="control-label">Profissional: <span class="red normal">*</span></label>
                        <select class="form-control " name="cd_profissional" required style="width: 100%">
                        <option value="{{ $agendamento->cd_profissional }}">{{ $agendamento->profissional->nm_profissional }}</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-7" style="padding-left: 2px; padding-right: 2px;">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Cirurgia:</label>
                        <input type="text" class="form-control"  x-model="FICHA_CIRURGICA.formulario.cirurgia" name="cirurgia" >
                    </div>
                    <div class="col-md-5" style="padding: 0px;">
                        <div class="col-md-6" style="padding-left: 2px; padding-right: 2px;">
                            <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Inicio:</label>
                            <input type="date" class="form-control" name="c_inicio" x-model="FICHA_CIRURGICA.formulario.data_inicio_cirurgia">
                        </div>
                        <div class="col-md-6" style="padding-left: 2px; padding-right: 2px;">
                            <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Termino:</label>
                            <input type="date" class="form-control" name="c_termino" x-model="FICHA_CIRURGICA.formulario.data_fim_cirurgia">
                        </div>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-6" style="padding-left: 2px; padding-right: 2px;">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Cirurgião:</label>
                        <input type="text" class="form-control" name="cirurgiao" x-model="FICHA_CIRURGICA.formulario.cirurgiao">
                    </div>
                    <div class="col-md-6" style="padding-left: 2px; padding-right: 2px;">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Anestesista:</label>
                        <input type="text" class="form-control" name="anestesista" x-model="FICHA_CIRURGICA.formulario.anestesista">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-7" style="padding-left: 2px; padding-right: 2px;">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Anestesia:</label>
                        <input type="text" class="form-control" name="anestesia"  x-model="FICHA_CIRURGICA.formulario.tp_anestesia">
                    </div>
                    <div class="col-md-5" style="padding: 0px;">
                        <div class="col-md-6" style="padding-left: 2px; padding-right: 2px;">
                            <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Inicio:</label>
                            <input type="date" class="form-control" name="a_inicio" x-model="FICHA_CIRURGICA.formulario.data_inicio_anestesia">
                        </div>
                        <div class="col-md-6" style="padding-left: 2px; padding-right: 2px;">
                            <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Termino:</label>
                            <input type="date" class="form-control" name="a_termino" x-model="FICHA_CIRURGICA.formulario.data_fim_anestesia">
                        </div>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-12" style="padding-left: 2px; padding-right: 2px;">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Descrição:</label>
                        <textarea rows="8" class="form-control" name="conteudo" x-model="FICHA_CIRURGICA.formulario.conteudo"></textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="panel-footer col-md-12" style="padding-left: 2px; padding-right: 2px;" >

                        <div class="col-md-6"  >
                            <button type="submit" class="btn btn-success" x-html="buttonSalvar"
                                x-bind:disabled="buttonDisabled"> </button>
                            <button type="reset" id="reset-button" x-on:click="EVOLUCAO.formulario = []" class="btn btn-default"  ><i
                                    class="fa fa-ban"></i> Limpar</button>
                        </div>
                        <div class="col-md-6" >

                        </div>

                    </div>

                </div>

            </form>

            <template x-if="FICHA_CIRURGICA.formData.length > 0">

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
                        <template x-for="(item, index) in FICHA_CIRURGICA.formData" :key="index">
                            <tr>
                                <th scope="row" x-text="item.cd_formulario"></th>
                                <td x-text="item.profissional?.nm_profissional"></td>
                                <td x-text="item.data"></td>
                                <td class="text-center">
                                    <i class="fa fa-print text-success"
                                        x-on:click="imprimirFichaCirurgica(item.cd_formulario)" style="cursor: pointer"
                                        aria-hidden="true"></i>
                                    <i class="fa fa-pencil text-info" x-on:click="editFichaCirurgica(item)"
                                        style="cursor: pointer" aria-hidden="true"></i>
                                    <i class="fa fa-trash text-danger"
                                        x-on:click="deleteFichaCirurgica(item.cd_formulario)" style="cursor: pointer"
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
                                x-on:click="modalFichaCirurgica({{ $agendamento->cd_paciente }},null)"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-group" role="tablist" aria-multiselectable="true">
        <template x-if="FICHA_CIRURGICA.history.length > 0">
            <div class="panel panel-default" style="    border-radius: 0px;">
                <template x-for="item in FICHA_CIRURGICA.history">
                    <div class="panel-heading" role="tab" id="headHist" style="margin: 1px; padding: 10px; ">
                        <h4 class="panel-title"
                            style=" font-size: 12px; cursor: pointer; padding-top:1px; padding-bottom:1px; "
                            x-html=" iconHistry + ' ' + FormatData(item.dt_formulario)+ ' -  { ' + item.cd_agendamento + ' } ' "
                            x-on:click="modalFichaCirurgica({{ $agendamento->cd_paciente }},item.cd_formulario)">
                        </h4>
                    </div>
                </template>
            </div>
        </template>

    </div>
</div>

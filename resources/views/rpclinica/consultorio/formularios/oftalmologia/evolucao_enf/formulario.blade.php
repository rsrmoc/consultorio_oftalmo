<div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Evolução
                        de Enfermagem
                    </h3>
                    <div class="panel-control">
                            <span class="label label-primary" x-show="EVOLUCAO_ENF.formulario?.cd_formulario">
                                <i class="fa fa-pencil"></i> Edição do formulário com ID:
                                    <span x-text="EVOLUCAO_ENF.formulario?.cd_formulario ?? '--'"></span>
                            </span>
                    </div>

                </div>
            </div>
        </div>
        <div class="panel-body" x-data="{ index: 0, showHistory: false }">
            <form class="form-horizontal" x-on:submit.prevent="storeEvolucaoEnf" id="form_EVOLUCAO_ENF" method="post">
                @csrf
                <input type="hidden" name="id" x-model="EVOLUCAO_ENF.formulario.cd_formulario">
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-sm-4" style="padding-right: 5px;">
                        <label for="input-Default" class="control-label">Data da Evolução: <span
                                class="red normal">*</span></label>
                        <input type="date" class="form-control input-sm text-center"  name="data"
                            x-model="EVOLUCAO_ENF.formulario.data_formulario">
                    </div>
                    <div class="col-sm-8">
                        <label for="input-help-block" class="control-label">Profissional: <span
                                class="red normal">*</span></label>
                        <div class="form-control "  style="height: 31px; background-color: #eee;">{{ $agendamento->profissional->nm_profissional }}</div>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-12">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Conteúdo:</label>
                        <textarea rows="10" class="form-control" name="conteudo" x-model="EVOLUCAO_ENF.formulario.conteudo"></textarea>
                    </div>
                </div>


                <div class="panel-footer col-md-12">

                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-success" x-html="buttonSalvar"
                                x-bind:disabled="buttonDisabled"> </button>
                            <button type="reset" id="reset-button" x-on:click="EVOLUCAO_ENF.formulario = []" class="btn btn-default"  ><i
                                    class="fa fa-ban"></i> Limpar</button>
                        </div>
                        <div class="col-md-6" style="text-align: right">

                        </div>

                    </div>

                </div>
            </form>

            <template x-if="EVOLUCAO_ENF.formData.length > 0">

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
                        <template x-for="(item, index) in EVOLUCAO_ENF.formData" :key="index">
                            <tr>
                                <th scope="row" x-text="item.cd_formulario"></th>
                                <td x-text="item.profissional?.nm_profissional"></td>
                                <td x-text="item.data"></td>
                                <td class="text-center">
                                    <i class="fa fa-print text-success" x-on:click="imprimirEvolucaoEnf(item.cd_formulario)" style="cursor: pointer" aria-hidden="true"></i>
                                    <i class="fa fa-pencil text-info" x-on:click="editEvolucaoEnf(item)" style="cursor: pointer" aria-hidden="true"></i>
                                    <i class="fa fa-trash text-danger" x-on:click="deleteEvolucaoEnf(item.cd_formulario)" style="cursor: pointer" aria-hidden="true"></i>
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
                                x-on:click="modalEvolucaoEnf({{ $agendamento->cd_paciente }},null)"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-group" role="tablist" aria-multiselectable="true">
        <template x-if="EVOLUCAO_ENF.history.length > 0">
            <div class="panel panel-default" style="    border-radius: 0px;">
                <template x-for="item in EVOLUCAO_ENF.history">
                    <div class="panel-heading" role="tab" id="headHist" style="margin: 1px; padding: 10px; ">
                        <h4 class="panel-title"
                            style=" font-size: 12px; cursor: pointer; padding-top:1px; padding-bottom:1px; "
                            x-html=" iconHistry + ' ' + FormatData(item.dt_formulario)+ ' -  { ' + item.cd_agendamento + ' } ' "
                            x-on:click="modalEvolucaoEnf({{ $agendamento->cd_paciente }},item.cd_formulario)">
                        </h4>
                    </div>
                </template>
            </div>
        </template>

    </div>
</div>

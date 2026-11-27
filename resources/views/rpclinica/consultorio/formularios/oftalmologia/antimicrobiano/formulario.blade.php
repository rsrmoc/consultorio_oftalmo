<div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Solicitação de Antimicrobianos de uso restrito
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

 
 


            </form>

            <template x-if="ANTIMICROBIANO.formData.length > 0">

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
                        <template x-for="(item, index) in ANTIMICROBIANO.formData" :key="index">
                            <tr>
                                <th scope="row" x-text="item.cd_formulario"></th>
                                <td x-text="item.profissional?.nm_profissional"></td>
                                <td x-text="item.data"></td>
                                <td class="text-center">
                                    <i class="fa fa-print text-success"
                                        x-on:click="imprimirAntimicrobiano(item.cd_formulario)" style="cursor: pointer"
                                        aria-hidden="true"></i>
                                    <i class="fa fa-pencil text-info" x-on:click="editAntimicrobiano(item)"
                                        style="cursor: pointer" aria-hidden="true"></i>
                                    <i class="fa fa-trash text-danger"
                                        x-on:click="deleteAntimicrobiano(item.cd_formulario)" style="cursor: pointer"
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
                                x-on:click="modalAntimicrobiano({{ $agendamento->cd_paciente }},null)"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-group" role="tablist" aria-multiselectable="true">
        <template x-if="ANTIMICROBIANO.history.length > 0">
            <div class="panel panel-default" style="    border-radius: 0px;">
                <template x-for="item in ANTIMICROBIANO.history">
                    <div class="panel-heading" role="tab" id="headHist" style="margin: 1px; padding: 10px; ">
                        <h4 class="panel-title"
                            style=" font-size: 12px; cursor: pointer; padding-top:1px; padding-bottom:1px; "
                            x-html=" iconHistry + ' ' + FormatData(item.dt_formulario)+ ' -  { ' + item.cd_agendamento + ' } ' "
                            x-on:click="modalAntimicrobiano({{ $agendamento->cd_paciente }},item.cd_formulario)">
                        </h4>
                    </div>
                </template>
            </div>
        </template>

    </div>
</div>

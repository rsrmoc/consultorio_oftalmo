<div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Prescrição
                        Eletrônica
                    </h3>
                    <div class="panel-control">
                            <span class="label label-primary" x-show="PRESCRICAO.formulario?.cd_formulario">
                                <i class="fa fa-pencil"></i> Edição do formulário com ID:
                                    <span x-text="PRESCRICAO.formulario?.cd_formulario ?? '--'"></span>
                            </span>
                    </div>

                </div>
            </div>
        </div>
        <div class="panel-body" x-data="{ index: 0, showHistory: false }">
            <form class="form-horizontal" x-on:submit.prevent="storePrescricao" id="form_PRESCRICAO" method="post">
                @csrf
                <input type="hidden" name="id" x-model="PRESCRICAO.formulario.cd_formulario">
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-sm-4" style="padding-right: 5px;">
                        <label for="input-Default" class="control-label">Data da Prescrição: <span
                                class="red normal">*</span></label>
                        <input type="date" class="form-control input-sm text-center"  name="data"
                            x-model="PRESCRICAO.formulario.data_formulario">
                    </div>
                    <div class="col-sm-8">
                        <label for="input-help-block" class="control-label">Profissional: <span
                                class="red normal">*</span></label>
                        <div class="form-control "  style="height: 31px; background-color: #eee;">{{ $agendamento->profissional->nm_profissional }}</div>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-6" style="padding-right:2px; ">
                        <label for="input-help-block" class="control-label">Item:  </label>
                    </div>
                    <div class="col-md-2" style="padding-right:2px; padding-left:2px">
                        <label for="input-help-block" class="control-label">Via: </label>
                    </div>
                    <div class="col-md-2" style="padding-right:2px; padding-left:2px">
                        <label for="input-help-block" class="control-label">Dose: </label>
                    </div>
                    <div class="col-md-2" style="  padding-left:2px">
                        <label for="input-help-block" class="control-label">Intervalo: </label>
                    </div>
                    @foreach ($tabelas['itensPrescricao'] as $item)
                        <div class="col-md-6" style="padding-right:2px; margin-bottom: 4px; ">
                            <label style="background-color: #eee;" class="form-control input-sm text-left" >{{ $item->nm_item }}</label>
                            <input type="hidden" name="item[]" value="{{ $item->cd_it_prescricao }}" >
                            <input type="hidden" name="nm_item[]" value="{{ $item->nm_item }}" >
                        </div>
                        <div class="col-md-2" style="padding-right:2px; padding-left:2px; margin-bottom: 4px;">
                            <input type="text" class="form-control input-sm text-left" name="via[]" >
                        </div>
                        <div class="col-md-2" style="padding-right:2px; padding-left:2px; margin-bottom: 4px;">
                            <input type="text" class="form-control input-sm text-left"   name="dose[]" >
                        </div>
                        <div class="col-md-2" style="  padding-left:2px; margin-bottom: 4px;">
                            <input type="text" class="form-control input-sm text-left" name="intervalo[]" >
                        </div>
                    @endforeach

                </div>
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-12" style="  ">
                        <label for="input-help-block" class="control-label">Dados da Dieta:   </label>
                        <input type="text" class="form-control input-sm text-left" name="dieta" >
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-md-12" style="  ">
                        <label for="input-help-block" class="control-label">Observação:   </label>
                        <textarea class="form-control input-sm text-left" name="obs" rows="3"></textarea>
                    </div>
                </div>

                <div class="panel-footer col-md-12">

                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-success" x-html="buttonSalvar"
                                x-bind:disabled="buttonDisabled"> </button>
                            <button type="reset" id="reset-button" x-on:click="PRESCRICAO.formulario = []" class="btn btn-default"  ><i
                                    class="fa fa-ban"></i> Limpar</button>

                        </div>
                        <div class="col-md-6" style="text-align: right">

                        </div>

                    </div>

                </div>
            </form>

            <template x-if="PRESCRICAO.formData.length > 0">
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
                        <template x-for="(item, index) in PRESCRICAO.formData" :key="index">
                            <tr>
                                <th scope="row" x-text="item.cd_prescricao"></th>
                                <td x-text="item.profissional?.nm_profissional"></td>
                                <td x-text="item.data"></td>
                                <td class="text-center">
                                    <i class="fa fa-print text-success" x-on:click="imprimirPrescricao(item.cd_prescricao)" style="cursor: pointer" aria-hidden="true"></i>
                                    <i class="fa fa-pencil text-info" x-on:click="editPrescricao(item)" style="cursor: pointer" aria-hidden="true"></i>
                                    <i class="fa fa-trash text-danger" x-on:click="deletePrescricao(item.cd_prescricao)" style="cursor: pointer" aria-hidden="true"></i>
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
                                x-on:click="modalAnamnese({{ $agendamento->cd_paciente }},null)"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-group" role="tablist" aria-multiselectable="true">
        <template x-if="ANAMNESE.history.length > 0">
            <div class="panel panel-default" style="    border-radius: 0px;">
                <template x-for="item in ANAMNESE.history">
                    <div class="panel-heading" role="tab" id="headHist" style="margin: 1px; padding: 10px; ">
                        <h4 class="panel-title"
                            style=" font-size: 12px; cursor: pointer; padding-top:1px; padding-bottom:1px; "
                            x-html=" iconHistry + ' ' + FormatData(item.dt_anamnese)+ ' -  { ' + item.cd_agendamento + ' } ' "
                            x-on:click="modalAnamnese({{ $agendamento->cd_paciente }},item.cd_anamnese)">
                        </h4>
                    </div>
                </template>
            </div>
        </template>

    </div>
</div>

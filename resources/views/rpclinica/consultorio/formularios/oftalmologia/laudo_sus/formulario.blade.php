<div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">
    <style>
        .btn-vk:active, .btn-vk:focus, .btn-vk:hover {
            background: #55837f;
            color: #fff;
        }
        .btn-vk {
            background: #96a7a5;
            color: #fff;
        }
    </style>
    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Laudos SUS
                    </h3>
                </div>
            </div>
        </div>
        <div class="panel-body" x-data="{ index: 0, showHistory: false }">
            <form class="form-horizontal" id="form_LAUDO_SUS" method="get" target="_blank" action="{{ route('imprimir.laudo.bpa', $agendamento->cd_agendamento) }}">
                @csrf
                <input type="hidden" name="cd_modelo_laudo" x-model="MODELO_SELECIONADO.CD_MODELO_LAUDO">
                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-sm-5" style="padding-right: 5px;">
                        <label for="input-Default" class="control-label">Laudo: <span class="red normal">*</span></label>
                        <select class="form-control" name="laudo" required style="width: 100% ">
                            <option value="">Selecione um Laudo</option>
                            <option value="BPA-I">Laudo BPA-I</option>
                            <option value="AMB">Laudo Ambulatorial</option>
                            <option value="AIH">Laudo AIH</option>
                        </select>
                    </div>
                    <div class="col-sm-7">
                        <label for="input-help-block" class="control-label">Modelos: <span class="red normal"></span></label>
                        <select class="form-control " name="modelo" id="modelo_id"  style="width: 100%" x-on:change="selecionarModelo($event.target.value)">
                            <option value="">Selecione um Laudo</option>
                            <template x-for="modelo in MODELOS_LAUDOS" :key="modelo.cd_modelo_laudo">
                                <option :value="modelo.cd_modelo_laudo" x-text="modelo.nm_modelo"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 5px;">
                    <div class="col-sm-4" style="padding-right: 5px;">
                        <label for="input-Default" class="control-label">Código do Procedimento: <span
                                class="red normal"></span></label>
                        <input type="text" class="form-control input-sm text-left" x-model="MODELO_SELECIONADO.COD_PROC" name="cod_proc"  >
                    </div>
                    <div class="col-sm-8"  >
                        <label for="input-Default" class="control-label">Nome do Procedimento: <span
                                class="red normal"></span></label>
                        <input type="text" class="form-control input-sm text-left" x-model="MODELO_SELECIONADO.NM_PROC" name="nm_proc"  >
                    </div>
                    <div class="col-sm-9" style="padding-right: 5px;">
                        <label for="input-Default" class="control-label">Descrição do Diagnóstico: <span
                                class="red normal"></span></label>
                        <input type="text" class="form-control input-sm text-left" x-model="MODELO_SELECIONADO.DS_DIAG" name="ds_diag"  >
                    </div>
                    <div class="col-sm-3"  >
                        <label for="input-Default" class="control-label">CID: <span
                                class="red normal"></span></label>
                        <input type="text" class="form-control input-sm text-left" x-model="MODELO_SELECIONADO.CID" name="cid"  >
                    </div>
                    <div class="col-md-12">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Resumo da Anamnese e Exame Físico / Observações / Principals Sinals e Sintomas Clinicos :</label>
                        <textarea rows="4" class="form-control" name="resumo" x-model="MODELO_SELECIONADO.RESUMO"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label for="input-placeholder" class="control-label" style="padding-top: 0px;">Justificativa do Procedimento / Condições que Justüficam a Internação : </label>
                        <textarea rows="4" class="form-control" name="justificativa" x-model="MODELO_SELECIONADO.JUSTIFICATIVA"></textarea>
                    </div>
                </div>

                <div class="panel-footer col-md-12">

                <div class="row">
                    <div class="col-md-6">
                    <button type="submit" class="btn btn-success"  > <i class="fa fa-print"></i> &nbsp; Imprimir </button>
                    <button type="reset" id="reset-button" class="btn btn-default" style="display:none;"><i class="fa fa-ban"></i> Limpar</button>


                    </div>
                    <div class="col-md-6" style="text-align: right">
                        <button x-on:click="storeModeloLaudo()" type="button" class="btn btn-vk m-b-xs"><i class="fa fa-check"></i></button>
                    </div>

                </div>

                </div>
            </form>




        </div>
    </div>

</div>

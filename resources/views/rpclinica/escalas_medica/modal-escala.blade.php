<div class="modal fade" id="confir-escala">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                <h4 class="modal-title" id="myLargeModalLabel" x-html="'Escala ' + (modalPesqEscalas?.cd_escala_medica || '')"> </h4>
            </div>
            <div class="modal-body">


                <div role="tabpanel">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-justified" role="tablist">
                        <li role="presentation" class="active"><a href="#tabEscala" role="tab" data-toggle="tab">Escala</a></li>
                        <li role="presentation"><a href="#tabProcedimento" role="tab" data-toggle="tab">Procedimento</a></li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active fade in" id="tabEscala">

                            <table class="table table-hover" width="100%">
                                <thead>
                                    <tr class="active">
                                        <th colspan="4" style="text-align: center">Dados da Escala</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td colspan="2"><b>Codigo</b> <span x-html="modalPesqEscalas?.cd_escala_medica || ''"></span> </td>
                                        <td><b>Data</b> <span x-html="modalPesqEscalas?.data || ''"></span> </td>
                                        <td><b>Horario</b> <span x-html="modalPesqEscalas ? ' [ ' + modalPesqEscalas.hri + ' - ' + modalPesqEscalas.hrf + ' ] ' : ''"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"><b>Profissional</b> <span x-html="modalPesqEscalas?.profissional?.nm_profissional || ''"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><b>Localidade</b> <span x-html="modalPesqEscalas?.localidade?.nm_localidade || ''"></span> </td>
                                        <td colspan="2"><b>Tipo de Escala</b> <span x-html="modalPesqEscalas?.tipo_escala?.nm_tipo_escala || ''"></span> </td>
                                    </tr>
                                    <tr>
                                        <td width="25%"><b>Qtde.Agendado</b> <span x-html="modalPesqEscalas?.qtde_escala || 0"></span> </td>
                                        <td width="25%"><b>Qtde.Localidade </b> <span x-html="modalPesqEscalas?.qtde_localidade || 0"></span> </td>
                                        <td width="25%"><b>Qtde.Profissional </b> <span x-html="modalPesqEscalas?.qtde_profissional || 0"></span> </td>
                                        <td width="25%"><b>Qtde.Escala </b> <span x-html="modalPesqEscalas?.qtde_final || 0"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"><b>Observações (Localidades)</b> <span x-html="modalPesqEscalas.obs_localidade ?? ' -- '"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"><b>Observações (Profissional)</b> <span x-html="modalPesqEscalas.obs_profissional ?? ' -- '"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><b>Forma de Pagamento</b> <span x-html="modalPesqEscalas ? ((modalPesqEscalas.pagamento=='re') ? 'Remunerado' :  ((modalPesqEscalas.pagamento=='nr') ? 'Não Remunerado' : ' -- ' )) : ' -- '"></span> </td>
                                        <td colspan="2"><b>Situação</b> <span x-html="modalPesqEscalas?.situacao || ''"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><b>Repasse</b> <span x-html="modalPesqEscalas?.cd_repasse ?? ' -- '"></span> </td>
                                        <td colspan="2"><b>Data</b> <span x-html="modalPesqEscalas?.dt_cad_repasse ? new Date(modalPesqEscalas.dt_cad_repasse).toLocaleDateString('pt-BR') + ' - ' + modalPesqEscalas?.usuario_repasse?.email : ' -- '"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"><b>Observações</b> <span x-html="modalPesqEscalas?.obs || ''"></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"><b>Informativos</b> <span x-html="modalPesqEscalas?.informativo || ''"></span> </td>
                                    </tr>
                                </tbody>
                                <thead>
                                    <tr class="active">
                                        <th colspan="4" style="text-align: center">Finalizar Escala</th>
                                    </tr>
                                </thead>
                            </table>


                            <template x-if="!modalPesqEscalas?.cd_repasse">

                                <form x-on:submit.prevent="finalyEscala(modalPesqEscalas.cd_escala_medica)" id="form-finaliza-escalas">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <label>Dados Adicionais</label>
                                            <textarea rows="5" class="form-control" name="obs"></textarea>
                                        </div>
                                        <div class="col-md-5" style="padding: 0px;">
                                            <div class="col-md-6" style="padding-right: 5px;">
                                                <div class="form-group">
                                                    <label>Situação: <span class="red normal"> * </span></label>
                                                    <select class="form-control" tabindex="-1" style="width: 100%" name="situacao" id="confimSituacao" required>
                                                        <option value="">Selecione</option>
                                                        <option value="Agendado">Agendado</option>
                                                        <option value="Confirmado">Confirmado</option>
                                                        <option value="Finalizado">Finalizado</option>
                                                        <option value="Cancelado">Cancelado</option>

                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6"  style=" padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>Forma de Pagamento : <span class="red normal">*</span></label>
                                                    <select class="form-control" tabindex="-1" style="width: 100%" required name="forma_pagamento" id="idFormaPagamento">
                                                        <option value="">Selecione</option>
                                                        <option value="re">Remunerado</option>
                                                        <option value="nr">Não Remunerado</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4" style="padding-right: 5px; ">
                                                <div class="form-group">
                                                    <label>Qtde.Total: <span class="red normal">*</span></label>
                                                    <input type="text" class="form-control "  :value="modalPesqEscalas?.qtde_final || 0" maxlength="10" aria-required="true" readonly  >
                                                </div>
                                            </div>
                                            <div class="col-md-4" style="padding-right: 5px; padding-left: 5px;">
                                                <div class="form-group">
                                                    <label>valor Escala: <span class="red normal">*</span></label>
                                                    <input type="text" class="form-control " :value="parseFloat(modalPesqEscalas?.vl_escala || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })" maxlength="10" aria-required="true" readonly >
                                                </div>
                                            </div>
                                            <div class="col-md-4" style="text-align: center; ">

                                                <label>&nbsp;</label>
                                                <button type="submit" class="btn btn-success" style="width: 100%" x-bind:disabled="modalPesqEscalas?.cd_repasse"> <i class="fa fa-check" style="margin-right: 5px;"></i> Salvar </button>

                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </template>

                            <template x-if="modalPesqEscalas?.cd_repasse">

                                <table style="text-align: center;   width: 100%;" >
                                    <tr>
                                        <td style="text-align: center; width: 100%;">
                                            <b style="color: #0062a5; font-size: 18px; font-style: italic; text-align: center; font-weight: 400">
                                                <img src="{{ asset('assets/images/finalizado.png') }}" style=" margin-left: 400px; width:64px;" >
                                                Escala Finalizada e Repassada</b>
                                        </td>
                                    </tr>
                                </table>

                            </template>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="tabProcedimento">

                            <form x-show="!modalPesqEscalas?.cd_repasse"  x-on:submit.prevent="saveProcEscala()" id="form-procedimento-escalas">
                                <div class="row">

                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label>Procedimentos: <span class="red normal"> * </span></label>
                                            <select class="form-control" tabindex="-1" style="width: 100%" name="procedimento" id="idprocedimento" required>
                                                    <option value="">Selecione</option>
                                                    @foreach($parametros['procedimentos'] as $key => $proc)
                                                        @if($proc->valor_proc_vigente)
                                                            <option value="{{ $proc->cd_proc }}"> {{ $proc->nm_proc . ' ( '.$proc->cod_proc.' )' . ' [ R$ '.$proc->valor_proc_vigente?->vl_proc.' ]' }}</option>
                                                        @endif
                                                    @endforeach

                                            </select>

                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Qtde.: <span class="red normal">*</span></label>
                                            <input type="text" class="form-control " name="qtde" maxlength="10" aria-required="true" required>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="text-align: center; margin-top: 22px;">

                                        <button type="submit" class="btn btn-success" style="width: 100%" >
                                                <template x-if="loadingFinalyLogs">
                                                    <i class="fa fa-refresh fa-spin "></i> Salvando...
                                                </template>
                                                <template x-if="!loadingFinalyLogs">
                                                    <i class="fa fa-check" style="margin-right: 5px;"></i> Salvar
                                                </template>

                                        </button>

                                    </div>
                                </div>
                            </form>


                                <table  class="table table-striped table-hover " style="margin-top: 40px;">
                                    <thead>
                                        <tr class="active">
                                            <th class="text-left">Codigo</th>
                                            <th class="text-left">Procedimento</th>
                                            <th class="text-left">Descrição</th>
                                            <th class="text-left">Qtde</th>
                                            <th class="text-left">Valor</th>
                                            <th class="text-left">Total</th>
                                            <th class="text-center">Excluir</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <template x-if="modalPesqEscalas?.tab_procedimentos">
                                            <template x-for="item in modalPesqEscalas.tab_procedimentos">

                                                <tr>

                                                    <th class="text-left"> <span x-text="item.cd_escala_proc"></span> </th>
                                                    <th class="text-left"> <span x-text="item.cod_proc"></span> </th>
                                                    <td class="text-left"> <span x-text="item.nm_proc"></span>  </td>
                                                    <td class="text-left"> <span x-text="item.qtde"></span> </td>
                                                    <td class="text-left"> <span x-text="'R$ ' + parseFloat(item.vl_proc || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span> </td>
                                                    <td class="text-left">
                                                        <span x-text="'R$ ' + (parseFloat(item.vl_proc || 0) * parseInt(item.qtde || 0)).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span>
                                                    </td>
                                                    <td class="text-center">
                                                        <template x-if="!modalPesqEscalas?.cd_repasse">
                                                            <span class="glyphicon glyphicon-trash" style="color: brown; font-weight: 600; cursor: pointer;" x-on:click="deleteProcEscala(item)" aria-hidden="true"></span>
                                                        </template>
                                                    </td>
                                                </tr>

                                            </template>
                                        </template>
                                    </tbody>
                                    <tfoot>
                                        <tr class="active">
                                            <th colspan="3" class="text-right">Total:</th>
                                            <th class="text-left">
                                                <span x-text="modalPesqEscalas?.tab_procedimentos ? modalPesqEscalas.tab_procedimentos.reduce((sum, item) => sum + parseInt(item.qtde || 0), 0) : 0"></span>
                                            </th>
                                            <th  class="text-right"> </th>
                                            <th   class="text-left">
                                                <span x-text="modalPesqEscalas?.tab_procedimentos ? 'R$ ' + modalPesqEscalas.tab_procedimentos.reduce((sum, item) => sum + (parseFloat(item.vl_proc || 0) * parseInt(item.qtde || 0)), 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : 'R$ 0,00'"></span>
                                            </th>
                                            <th  ></th>
                                        </tr>
                                    </tfoot>
                                </table>
                        </div>
                    </div>
                </div>




            </div>

        </div>
    </div>

</div>

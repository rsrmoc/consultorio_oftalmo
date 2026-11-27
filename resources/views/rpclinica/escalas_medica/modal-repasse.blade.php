            <div class="modal fade " id="modalDadosRepasse" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
                aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">

                            <button type="button" class="close m-l-sm" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                        class="icon-close"></span></span>
                            </button>

                            <h4 class="modal-title" style="font-style: italic" id="myLargeModalLabel"
                                x-text="dadosModal ? 'Repasse #' + dadosModal.cd_repasse : ''"></h4>
                        </div>
                        <div class="modal-body">

                            <div role="tabpanel">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs nav-justified" role="tablist">
                                    <li role="presentation" class="active"><a href="#tabDadosRepasse" role="tab"
                                            data-toggle="tab" aria-expanded="false"><i class="fa fa-file-text-o"></i>
                                            Dados do Repasse</a></li>
                                    <li role="presentation" class=""><a href="#tabRateio" role="tab"
                                            data-toggle="tab" aria-expanded="true"><i class="fa fa-share-alt"></i>
                                            Rateio</a></li>
                                    <li role="presentation" class=""><a href="#tabPagamento" role="tab"
                                            data-toggle="tab" aria-expanded="true"><i class="fa fa-money"></i>
                                            Pagamento</a></li>

                                </ul>
                                <!-- Tab panes -->
                                <div class="tab-content">

                                    <div role="tabpanel" class="tab-pane fad " id="tabRateio">
                                        <table class="table table-hover" width="100%">
                                            <thead>
                                                <tr class="active">
                                                    <th colspan="5" class="text-center" width="100%;"> Dados do
                                                        Rateio </th>
                                                </tr>
                                                <tr>
                                                    <th>Localidade </th>
                                                    <th>Procedimento </th>
                                                    <th style="text-align: right">Qtde </th>
                                                    <th style="text-align: right">Valor </th>
                                                    <th style="text-align: right">Total </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template
                                                    x-if="dadosModal && dadosModal.tab_rateio && dadosModal.tab_rateio.length > 0">
                                                    <template x-for="(rateio, idx) in dadosModal.tab_rateio"
                                                        :key="idx">
                                                        <tr>
                                                            <td x-text="rateio.nm_localidade || '-'"></td>
                                                            <td
                                                                x-text="rateio.nm_proc + ' ( ' + rateio.cod_proc + ' )'">
                                                            </td>
                                                            <td style="text-align: right" x-text="rateio.qtde || 0">
                                                            </td>
                                                            <td style="text-align: right"
                                                                x-text="  (parseFloat(rateio.vl_proc || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'))">
                                                            </td>
                                                            <td style="text-align: right"
                                                                x-text="  (parseFloat(rateio.vl_total || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'))">
                                                            </td>
                                                    </template>
                                                </template>

                                            </tbody>
                                            <tfoot>
                                                <tr class="active" style="font-weight: bold;">
                                                    <td colspan="2" style="text-align: right;">
                                                        <strong>TOTAL:</strong></td>
                                                    <td style="text-align: right;"
                                                        x-text="dadosModal && dadosModal.tab_rateio ? dadosModal.tab_rateio.reduce((sum, r) => sum + parseFloat(r.qtde || 0), 0) : 0">
                                                    </td>
                                                    <td style="text-align: right;"></td>
                                                    <td style="text-align: right;"
                                                        x-text="dadosModal && dadosModal.tab_rateio ? (dadosModal.tab_rateio.reduce((sum, r) => sum + (parseFloat(r.vl_proc || 0) * parseInt(r.qtde || 0)), 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.')) : '0,00'">
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div role="tabpanel" class="tab-pane fade active in" id="tabDadosRepasse">

                                        <table class="table table-hover" width="100%">
                                            <thead>
                                                <tr class="active">
                                                    <th colspan="2" class="text-center" width="100%;"> Dados do
                                                        Repasse
                                                        <button type="button" x-show="dadosModal?.situacao !== 'Paga'"
                                                            x-on:click="deleteRepasse()"
                                                            style="background: none; border: none; color: #d9534f; opacity: 0.7; transition: opacity 0.2s; float: right;"
                                                            onmouseover="this.style.opacity='1'"
                                                            onmouseout="this.style.opacity='0.7'"
                                                            title="Deletar Repasse">
                                                            <i class="fa fa-trash fa-lg"></i>
                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><b>Codigo:</b> <span
                                                            x-html="dadosModal?.cd_repasse || '-'"></span> </td>
                                                    <td><b>Competencia:</b> <span
                                                            x-html="dadosModal?.data || '-'"></span> </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><b>Profissional:</b> <span
                                                            x-html="dadosModal?.profissional?.nm_profissional"></span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><b>Valor:</b> <span
                                                            x-text="'R$ ' + (parseFloat(dadosModal?.vl_repasse || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'))"></span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><b>Usuario:</b> <span
                                                            x-html="dadosModal?.usuario?.email || '-'"></span> </td>
                                                    <td><b>Data do cadastro:</b> <span
                                                            x-html="dadosModal?.data_cadastro || '-'"></span> </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><b>Observações:</b> <span
                                                            x-html="dadosModal?.obs || '-'"></span> </td>
                                                </tr>
                                            </tbody>
                                            <thead>
                                                <tr class="active">
                                                    <th colspan="2" style="text-align: center">Dados da Escala</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>

                                        <table class="table table-striped table-hover " style="margin-top: 20px;">
                                            <thead>
                                                <tr class="active">
                                                    <th class="text-left">Escala</th>
                                                    <th class="text-left">Data</th>
                                                    <th class="text-left">Localidade</th>
                                                    <th class="text-left">Pagamento</th>
                                                    <th class="text-right">Qtde</th>
                                                    <th class="text-right">Valor</th>
                                                    <th class="text-center">Situação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template
                                                    x-if="dadosModal && dadosModal.tab_escala_medica && dadosModal.tab_escala_medica.length > 0">
                                                    <template x-for="(escala, idx) in dadosModal.tab_escala_medica"
                                                        :key="idx">
                                                        <tr>

                                                            <th x-text="escala.cd_escala_medica"></th>
                                                            <td
                                                                x-text="escala.dt_escala ? new Date(escala.dt_escala).toLocaleDateString('pt-BR') : '-'">
                                                            </td>
                                                            <td x-text="escala.localidade?.nm_localidade || '-'"></td>
                                                            <td
                                                                x-text="(escala.pagamento=='re') ? 'Remunerado' :  ((escala.pagamento=='nr') ? 'Não Remunerado' : ' -- ' ) ">
                                                            </td>
                                                            <td style="text-align: right" x-text="escala.qtde_final">
                                                            </td>
                                                            <td style="text-align: right"
                                                                x-text="  (parseFloat(escala.vl_escala || 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.'))">
                                                            </td>
                                                            <td class="text-center" style="width: 80px;">
                                                                <span
                                                                    x-bind:class="'label label-' + (escala.situacao || 'default')"
                                                                    x-text="escala.situacao || 'N/A'"
                                                                    style="font-size: 11px; padding-bottom: 5px; display: block;"></span>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </tbody>
                                            <tfoot>
                                                <tr class="active" style="font-weight: bold;">
                                                    <td colspan="4" style="text-align: right;">
                                                        <strong>TOTAL:</strong></td>
                                                    <td style="text-align: right;"
                                                        x-text="dadosModal && dadosModal.tab_escala_medica ? dadosModal.tab_escala_medica.reduce((sum, e) => sum + parseFloat(e.qtde_final || 0), 0) : 0">
                                                    </td>
                                                    <td style="text-align: right;"
                                                        x-text="dadosModal && dadosModal.tab_escala_medica ? (dadosModal.tab_escala_medica.reduce((sum, e) => sum + parseFloat(e.vl_escala || 0), 0).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.')) : '0,00'">
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>

                                    </div>

                                    <div role="tabpanel" class="tab-pane fade " id="tabPagamento">


                                        <table class="table table-striped table-hover ">
                                            <thead>
                                                <tr class="active">
                                                    <th class="text-right" width="10%;"> </th>
                                                    <th class="text-center" width="80%;"> Controle de Repasse</th>
                                                    <th class="text-right" width="10%;">
                                                        <button type="button" x-show="dadosModal?.situacao == 'Paga'"
                                                            x-on:click="deletePagamento()"
                                                            style=" background: none; text-align: right; border: none; color: #d9534f; opacity: 0.7; transition: opacity 0.2s;"
                                                            onmouseover="this.style.opacity='1'"
                                                            onmouseout="this.style.opacity='0.7'"
                                                            data-toggle="tooltip" data-placement="left"
                                                            title="Excluir Pagamento">
                                                            <i class="fa fa-trash fa-lg"></i>
                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                        </table>


                                        <form  id="form-pagamento-repasse">

                                            <div class="row">

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Previsao de Pagamento: <span
                                                                class="red normal"></span></label>
                                                        <input type="date" class="form-control required"
                                                            name="dt_previsao" maxlength="100"
                                                            :value="dadosModal?.dt_previsao" aria-required="true">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Data de Pagamento: <span class="red normal"></span></label>
                                                        <input type="date" class="form-control required"
                                                            name="dt_pagamento" maxlength="10"
                                                            :value="dadosModal?.dt_pagamento" aria-required="true">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>Valor: <span class="red normal"> </span></label>
                                                        <input type="text" style="text-align: center"
                                                            class="form-control required" name="valor" maxlength="100"
                                                            readonly aria-required="true"
                                                            :value="dadosModal?.vl_repasse ? 'R$ ' + parseFloat(dadosModal
                                                                .vl_repasse).toFixed(2).replace('.', ',').replace(
                                                                /\B(?=(\d{3})+(?!\d))/g, '.') : ''"
                                                            x-on:input="$event.target.value = 'R$ ' + $event.target.value.replace(/\D/g, '').replace(/(\d)(\d{2})$/, '$1,$2').replace(/(?=(\d{3})+(\D))\B/g, '.')"
                                                            placeholder="R$ 0,00">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Situação: <span class="red normal"> *</span></label>
                                                        <select class="form-control" tabindex="-1" style="width: 100%"
                                                            required name="situacao" id="IdSituacao">
                                                            <option value="">Selecione</option>
                                                            <option value="Aberta">Aberta</option>
                                                            <option value="Fechada">Fechada</option>
                                                            <option value="Paga">Paga</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <label>Observação do Repasse:</label>
                                                    <textarea rows="5" class="form-control" name="obs" id="obs" :value="dadosModal?.obs || ''"
                                                        x-on:input="dadosModal.obs = $event.target.value"></textarea>
                                                </div>
                                                <template x-if="!dadosModal || !dadosModal.caminho_comprovante">
                                                    <div class="col-md-12">
                                                        <div class="form-group" style="margin-top: 10px;">
                                                            <label>Comprovante:</label>
                                                            <input type="file" class="form-control" name="image">
                                                        </div>
                                                    </div>
                                                </template>

                                                <template x-if="dadosModal && dadosModal.caminho_comprovante">
                                                    <div class="col-md-12" style="margin-top: 10px;">
                                                        <div class="col-md-7">
                                                            <a class="form-control col-md-7" style="    background-color: #eee;" :href="'/rpclinica/visualizar-comprovante/'+dadosModal.cd_repasse" target="_blank" x-text="dadosModal.arq_comprovante"></a>
                                                        </div>
                                                        <div class="col-md-1 " style=" text-align: center;">
                                                            <i class="fa fa-trash text-danger form-control" style="cursor: pointer;" x-on:click="excluirComprovante(dadosModal)"></i>
                                                        </div>
                                                    </div>
                                                </template>

                                            </div>

                                            <div class="row" style="margin-top: 20px;">
                                                <div class="col-md-12 text-center">
                                                    <button type="button" class="btn btn-success"
                                                        style="  font-size: 13px;" x-bind:disabled="loadingProducaoModal"
                                                        x-on:click="editRepasse()">
                                                        <template x-if="loadingProducaoModal">
                                                            <i class="fa fa-refresh fa-spin"></i>
                                                        </template>
                                                        <template x-if="!loadingProducaoModal">
                                                            <i class="fa fa-check"></i>
                                                        </template>
                                                        Atualizar Repasse
                                                    </button>
                                                </div>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>





                        </div>
                    </div>
                </div>
            </div>

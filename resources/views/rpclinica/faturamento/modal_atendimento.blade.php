        <div class="modal fade" id="ModalAtendimento" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="absolute-loading" style="display: none">
                        <div class="line">
                            <div class="loading"></div>
                            <span style="font-weight: bold; font-size: 1.3em; font-style: italic"
                                x-html="loadingAcao"></span>
                        </div>
                    </div>

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="padding-top: 20px;">
                                <span aria-hidden="true" class="icon-close"></span>
                            </span>
                        </button>
                        <h4 class="modal-title" id="myModalLabel">
                            <span x-html="dataConta.paciente?.nm_paciente ?? '--'"></span>
                            <small x-html="' Atend.: ' + (dataConta.cd_agendamento ?? '--') "> </small>
                        </h4>
                    </div>
                    <div class="modal-body">

                        <div role="tabpanel">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li role="presentation" class="active"><a href="#tabConta" role="tab"
                                        data-toggle="tab" aria-expanded="false">Itens da Conta</a></li>
                                <li role="presentation" class=""><a href="#tabGuia" role="tab"
                                        data-toggle="tab" aria-expanded="true">Dados da Guia</a></li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">

                                <div role="tabpanel" class="tab-pane fade active in" id="tabConta">

                                    <!-- Incluir Item na Conta-->
                                    <form x-on:submit.prevent="submitItensConta" id="form-Conta-Itens"
                                        style="width: 100%">

                                        <div class="row" style="padding-left: 5px;" x-show="dataConta.situacao_conta === 'A'">
                                            <div class="col-md-6" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Selecione o item <spam  class="red">*  </spam></label>
                                                <select class="form-control " style="width: 100%" required id="idItemGuia"
                                                    name="item">
                                                    <option value="">Selecione</option>
                                                    @foreach ($parametros['itens'] as $item)
                                                        <option value="{{ $item->cd_exame }}">
                                                            {{ $item->nm_exame . ($item->cod_proc ? (' { ' . ($item->cod_proc ?? ' -- ') . ' }') : '' )  }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-1" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Qtde. <spam  class="red">*  </spam></label>
                                                <input type="text" name="qtde" class="form-control">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Valor Item <spam  class="red">*  </spam></label>
                                                <input type="text" name="vl_item" required class="form-control"
                                                    x-mask:dynamic="$money($input, ',')" inputmode="decimal"
                                                    value="">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Guia <spam class="red">  </spam></label>
                                                <select class="form-control " style="width: 100%"    id="idGuia" name="guia">
                                                    <option value="">Selecione</option>
                                                    <template x-for="item in (dataConta.guia ?? [])">
                                                        <option :value="item.cd_agendamento_guia"
                                                            x-html="  (item.nr_guia ?? ' --')   ">
                                                        </option>
                                                    </template>
                                                </select>
                                            </div>
                                            <div class="col-md-1" style="padding-right: 7px; padding-left: 0px;">

                                                <button type="submit" class="btn btn-success"
                                                    style="width: 100%; margin-top: 18px; font-size: 14px; font-weight: 600;">
                                                    <i class="glyphicon glyphicon-check"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row" style="padding-left: 5px;" x-show="dataConta.situacao_conta === 'F'">

                                            <div class="col-md-12" style="padding-right: 7px; padding-left: 0px; ">
                                                <label class="alert alert-warning" style="margin-bottom: 0px; text-align: center; width: 100%;"> <i class="fa fa-warning"></i> A conta está fechada. Para incluir novos itens, reabra a conta. </label>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="row" style="padding-left: 5px; padding-top: 15px;">
                                        <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">
                                            <table class="display table dataTable table-striped">
                                                <thead>
                                                    <tr class="active">
                                                        <th>Item</th>
                                                        <th>Procedimento</th>
                                                        <th>Guia</th>
                                                        <th class="text-right">Qtde</th>
                                                        <th class="text-right">Valor</th>
                                                        <th class="text-right">Total</th>
                                                        <th class="text-right">Recebido</th>
                                                        <th class="text-right">Glosado</th>
                                                        <th class="text-center">Ação</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template x-for="item in (dataConta.itens ?? [])">
                                                        <tr>
                                                            <td x-html="item.exame?.nm_exame"></td>
                                                            <td x-html="item.cd_procedimento ?? '--'"></td>
                                                            <td x-html="item.cd_agendamento_guia ?? '--'"></td>
                                                            <td class="text-right" x-html="item.qtde ?? '--'"></td>
                                                            <td class="text-right" x-html="formatMoney(item.vl_item ?? 0)"></td>
                                                            <td class="text-right" x-html="formatMoney(item.vl_total ?? 0)"></td>
                                                            <td class="text-right" x-html="formatMoney(item.vl_recebido ?? 0)"></td>
                                                            <td class="text-right" x-html="formatMoney(item.vl_glosado ?? 0)"></td>
                                                            <td class="text-center">
                                                                    <i class="glyphicon glyphicon-trash text-danger"
                                                                    style="cursor: pointer"
                                                                    x-on:click="deleteItemConta(item.cd_agendamento_item)"></i>

                                                            </td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                                <thead>
                                                    <tr class="active">
                                                        <th>
                                                            <template x-if="dataConta.situacao_conta === 'A'">
                                                                <label class="label label-success">Conta Aberta</label>
                                                            </template>
                                                            <template x-if="dataConta.situacao_conta === 'F'">
                                                                <label class="label label-danger">Conta Fechada</label>
                                                            </template>
                                                        </th>
                                                        <th colspan="2"  class="text-right" style="font-style: italic"><i class="fa fa-arrow-right"></i> Total da Conta : &nbsp;&nbsp;&nbsp;&nbsp;</th>
                                                        <th class="text-right" x-html="(dataConta.itens ?? []).reduce((total, item) => total + (parseFloat(item.qtde) || 0), 0)"></th>
                                                        <th class="text-right" x-html="formatMoney((dataConta.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_item) || 0), 0))"></th>
                                                        <th class="text-right" x-html="formatMoney((dataConta.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_total) || 0), 0))"></th>
                                                        <th class="text-right" x-html="formatMoney((dataConta.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_recebido) || 0), 0))"></th>
                                                        <th class="text-right" x-html="formatMoney((dataConta.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_glosado) || 0), 0))"></th>
                                                        <th class="text-center"></th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>

                                        <div class="col-md-2 col-md-offset-10" style="padding-right: 7px; padding-left: 0px; text-align: right;"  >
                                            <div class="btn-group">

                                                <span >
                                                    <button type="button" style="  font-style: italic;"
                                                        x-on:click="recalcularConta(dataConta)" class="btn btn-default"
                                                        data-toggle="tooltip" data-placement="top" data-container="body" title="Recalcular Conta">
                                                        <span aria-hidden="true" class="icon-refresh text-success"></span>
                                                    </button>
                                                    <button type="button" style="  font-style: italic;"
                                                        x-on:click="fecharAbrirConta(dataConta,'F')" class="btn btn-default"
                                                        data-toggle="tooltip" data-placement="top" data-container="body" title="Fechar Conta">
                                                        <span aria-hidden="true" class="icon-check text-info "></span>
                                                    </button>
                                                    <button type="button" style="  font-style: italic;"
                                                        x-on:click="fecharAbrirConta(dataConta,'A')"
                                                        class="btn btn-default"
                                                        data-toggle="tooltip" data-placement="top" data-container="body" title="Reabrir Conta">
                                                        <span aria-hidden="true" class="icon-logout text-warning"></span>
                                                    </button>
                                                </span>


                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div role="tabpanel" class="tab-pane fade" id="tabGuia">

                                    <!--Cadastrar/Atualizar dados da Guia-->
                                    <form x-on:submit.prevent="submitItensGuia" id="form-Guia-Itens"
                                        style="width: 100%">

                                        <div class="row" style="padding-left: 5px;">

                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Solicitação <spam  class="red">*  </spam></label>
                                                <input type="date" name="solicitacao" class="form-control">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Nr.Guia <spam  class="red"> *  </spam></label>
                                                <input type="text" name="nr_guia" required class="form-control"  value="">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Senha <spam  class="red"> *  </spam></label>
                                                <input type="text" name="senha" required class="form-control"  value="">
                                            </div>
                                            <div class="col-md-3" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Tipo <spam class="red"> * </spam></label>
                                                <select class="form-control " style="width: 100%"  required  id="idTipo" name="tipo">
                                                    <option value="">Selecione</option>
                                                    <option value="consulta">Consulta</option>
                                                    <option value="internacao">Internação</option>
                                                    <option value="procedimento">Procedimento</option>
                                                    <option value="opme">OPME</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Situação <spam class="red"> * </spam></label>
                                                <select class="form-control " style="width: 100%" required   id="idSituacao" name="situacao">
                                                   <option value="">Selecione</option>
                                                    @foreach ($parametros['situacao_guia'] as $val)
                                                        <option value="{{ $val->cd_situacao_guia }}">{{ $val->nm_situacao }}</option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Itens da Guia <spam class="red">  </spam></label>
                                                <select class="form-control " style="width: 100%"  multiple  id="idItensGuia" name="itens[]">

                                                    <template x-for="item in (dataConta.itens ?? [])">
                                                        <template x-if="item.cd_agendamento_guia == null">
                                                            <option :value="item.cd_agendamento_item"
                                                                x-html=" item.exame.nm_exame  ">
                                                            </option>
                                                        </template>
                                                    </template>
                                                </select>
                                            </div>
                                            <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">

                                                <button type="submit" class="btn btn-success"
                                                    style="width: 100%; margin-top: 10px; font-size: 14px; font-weight: 600;">
                                                    <i class="glyphicon glyphicon-check"></i> Salvar Guia
                                                </button>
                                                </div>

                                        </div>
                                    </form>

                                    <div class="row" style="padding-left: 5px; padding-top: 15px;">
                                        <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">
                                            <table class="display table dataTable table-striped">
                                                <thead>
                                                    <tr class="active">
                                                        <th>Guia</th>
                                                        <th>Numero</th>
                                                        <th>Data</th>
                                                        <th>Tipo</th>
                                                        <th>Situação</th>
                                                        <th class="text-right">Qtde</th>
                                                        <th class="text-right">Total</th>
                                                        <th class="text-right">Recebido</th>
                                                        <th class="text-right">Glosado</th>
                                                        <th class="text-center">Ação</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template x-if="(dataConta.guia).length > 0">

                                                        <template x-for="item in (dataConta.guia ?? [])">
                                                            <tr>
                                                                <td x-html="item.cd_agendamento_guia"></td>
                                                                <td x-html="item.nr_guia"></td>
                                                                <td x-html="formatDate(item.dt_solicitacao) ?? '--'"></td>
                                                                <td x-html="item.tp_guia ? item.tp_guia.charAt(0).toUpperCase() + item.tp_guia.slice(1) : '--'"></td>
                                                                <td x-html="item.situacao_guia?.nm_situacao ?? '--'"></td>
                                                                <td class="text-right"
                                                                    x-html="formatMoney((item.itens ?? []).reduce((total, item) => total + (parseFloat(item.qtde) || 0), 0))"></td>
                                                                <td class="text-right"
                                                                    x-html="formatMoney((item.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_total) || 0), 0))"></td>
                                                                <td class="text-right"
                                                                    x-html="formatMoney((item.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_recebido) || 0), 0))"></td>
                                                                <td class="text-right"
                                                                    x-html="formatMoney((item.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_glosado) || 0), 0))"></td>
                                                                <td class="text-center">
                                                                        <i class="glyphicon glyphicon-trash text-danger"
                                                                        style="cursor: pointer"
                                                                        x-on:click="deleteItemGuia(item.cd_agendamento_guia)"></i>
                                                                </td>
                                                            </tr>
                                                        </template>

                                                    </template>
                                                </tbody>

                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>




                    </div>

                </div>
            </div>
        </div>

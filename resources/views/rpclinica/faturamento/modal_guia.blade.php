        <div class="modal fade" id="ModalGuia" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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

                            <div class="line" style="justify-content: space-between">
                                <h4 class="modal-title" id="myModalLabel">
                                    <span x-html="dataConta.paciente?.nm_paciente ?? '--'"></span>
                                    <small x-html="'Atend.: ' + (dataConta.cd_agendamento ?? '--') + ' Guia: ' + (currentGuia.cd_agendamento_guia ?? '--')"> </small>
                                </h4>
                                <div class="line">

                                    <button type="button" class="close m-l-sm"   aria-label="Imprimir Conta" x-on:click="impressaoGuiaFaturamento(currentGuia.cd_agendamento_guia)">
                                        <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                                class="glyphicon glyphicon-print text-primary "></span></span>
                                    </button>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true" style="padding-top: 20px;">
                                            <span aria-hidden="true" class="icon-close"></span>
                                        </span>
                                    </button>
                                </div>
                            </div>


                    </div>
                    <div class="modal-body">

                        <div role="tabpanel">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li role="presentation" class="active"><a href="#tabGuiaRec" role="tab"
                                        data-toggle="tab" aria-expanded="true">Dados da Guia</a></li>
                                <li role="presentation" class=""><a href="#tabGuiaItens" role="tab"
                                        data-toggle="tab" aria-expanded="false">Itens da Conta</a></li>

                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div role="tabpanel" class="tab-pane fade active in" id="tabGuiaRec">

                                    <!-- Atualizar dados da Guia-->
                                    <form x-on:submit.prevent="storefaturamento" id="form-faturamento" style="width: 100%">

                                        <div class="row" style="padding-left: 5px;">
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Atendimento</label>
                                                <span class="form-control"
                                                    style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                                    x-html="dataConta.cd_agendamento">
                                                </span>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Data Atendimento</label>
                                                <span class="form-control"
                                                    style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                                    x-html="dataConta?.dt_agenda ? formatDate(dataConta.dt_agenda) : ''">
                                                </span>
                                            </div>
                                            <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;"> Profissional</label>
                                                <span class="form-control" style="  background-color: #f1f3f5; text-align: left;"
                                                    x-html="dataConta?.profissional?.nm_profissional ?? ''">
                                                </span>
                                            </div>
                                            <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;"> Convênio</label>
                                                <span class="form-control" style="  background-color: #f1f3f5; text-align: left;"
                                                    x-html="dataConta?.convenio?.nm_convenio ?? ''">

                                                </span>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Nr.Guia</label>
                                                <input type="text" name="nr_guia" class="form-control"
                                                    x-model="currentGuia.nr_guia" >
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Senha</label>
                                                <input type="text" name="senha" class="form-control" x-model="currentGuia.senha"
                                                    value="">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Data Solicitação</label>
                                                <input type="date" name="dt_solicitacao" class="form-control"
                                                    x-model="currentGuia.dt_solicitacao" value="">
                                            </div>

                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;" >Tipo</label>
                                                <select class="form-control " style="width: 100%" name="tp_guia" id="idTpGuia"
                                                    x-model="currentGuia.tp_guia">
                                                    <option value="">Selecione</option>
                                                    <option value="consulta">Consulta</option>
                                                    <option value="internacao">Internacao</option>
                                                    <option value="procedimento">Procedimento</option>
                                                    <option value="opme">Opme</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Situação</label>
                                                <select class="form-control " style="width: 100%" name="situacao" id="idSituacaoGuia"
                                                    x-model="currentGuia.situacao">
                                                    <option value="">Selecione</option>
                                                    @foreach ($parametros['situacao_guia'] as $val)
                                                        <option value="{{ $val->cd_situacao_guia }}">{{ $val->nm_situacao }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-1" style="padding-right: 7px; padding-left: 0px;">
                                                <button type="submit" class="btn btn-info"
                                                    style="width: 100%; margin-top: 18px; font-size: 14px;">
                                                    <i class="glyphicon glyphicon-edit"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </form>

                                    <h4 class="modal-header"
                                        style="text-align: center;font-size: 18px;font-weight: 400;font-style: italic; padding-bottom: 10px;">
                                        <span>Itens da Guia</span>
                                    </h4>

                                    <!--Cadastro de Movimentos da Guia-->
                                    <form x-on:submit.prevent="recebeGuiaFaturamento" id="form-Guia-Recebe" style="width: 100%">

                                        <div class="row" style="padding-left: 5px;">
                                            <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Selecione o item da Guia <spam class="red">*
                                                    </spam></label>
                                                <select class="form-control " style="width: 100%" required id="idItemGuia"
                                                    name="item_guia">
                                                    <option value="">Selecione</option>
                                                    <template x-for="item in (currentGuia.itens ?? [])">
                                                        <option :value="item.cd_agendamento_item"
                                                            x-html="item.exame.nm_exame + ' {  '+ (item.cd_procedimento ?? ' Procedimento não informado ') +'  } - ' + item.cd_agendamento_item">
                                                        </option>
                                                    </template>
                                                </select>
                                            </div>
                                            <div class="col-md-1" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Qtde</label>
                                                <input type="text" :value="dadosItem?.qtde ?? ''" name="qtde" readonly
                                                    class="form-control">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Valor Item</label>
                                                <input type="text" :value="formatMoney(dadosItem?.vl_item)" name="vl_item"
                                                    readonly class="form-control">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Valor Total</label>
                                                <input type="text" :value="formatMoney(dadosItem?.vl_total)" name="vl_total"
                                                    readonly class="form-control">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Data Movimento <spam class="red">*</spam>
                                                </label>
                                                <input type="date" name="dt_movimento" required class="form-control">
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Tipo Movimento <spam class="red">*</spam>
                                                </label>
                                                <select class="form-control " style="width: 100%" required id="idTpMovimento"
                                                    name="tp_movimento">
                                                    <option value="">Selecione</option>
                                                    <option value="recebimento">Recebimento</option>
                                                    <option value="glosa">Glosa</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <label style="margin-bottom: 0px;">Valor do Movimento <spam class="red">*</spam>
                                                </label>
                                                <input type="text" name="vl_movimento" required class="form-control"
                                                    x-mask:dynamic="$money($input, ',')" inputmode="decimal" value="">
                                            </div>
                                            <div class="col-md-1" style="padding-right: 7px; padding-left: 0px;">

                                                <button type="submit" class="btn btn-success"
                                                    style="width: 100%; margin-top: 18px; font-size: 14px; font-weight: 600;">
                                                    <i class="glyphicon glyphicon-check"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </form>

                                    <div class="row" style="padding-left: 5px; padding-top: 15px;">
                                        <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">
                                            <table class="display table dataTable table-striped">
                                                <thead>
                                                    <tr class="active">
                                                        <th>ID</th>
                                                        <th>Item</th>
                                                        <th>Data</th>
                                                        <th>Tipo</th>
                                                        <th class="text-right">Valor Movimento</th>
                                                        <th class="text-center">Ação</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template x-for="movimento in (currentGuia.movimento_guia ?? [])">
                                                        <tr>
                                                            <td x-html="movimento.cd_agendamento_rec"></td>
                                                            <td x-html="movimento.exame.nm_exame"></td>
                                                            <td x-html="formatDate(movimento.dt_movimento)"></td>
                                                            <td>
                                                                <label
                                                                    x-bind:class="movimento.tp_movimento == 'recebimento' ?
                                                                        'label label-success' : 'label label-danger'"
                                                                    data-toggle="tooltip" data-placement="top"
                                                                    title="Excluir Movimento"
                                                                    x-html="movimento.tp_movimento.charAt(0).toUpperCase() + movimento.tp_movimento.slice(1)">
                                                                </label>
                                                            </td>
                                                            <td class="text-right" x-html="formatMoney(movimento.vl_movimento)"></td>
                                                            <td class="text-center">
                                                                <i @click="deleteMovimento(movimento.cd_agendamento_rec)"
                                                                    style="cursor: pointer;"
                                                                    class="glyphicon glyphicon-trash text-danger"></i>
                                                            </td>
                                                        </tr>
                                                    </template>

                                                </tbody>
                                                <thead>
                                                    <tr class="active">
                                                        <th colspan="6">
                                                            <div class="row">
                                                                <div class="col-md-3" style="text-align: center;">
                                                                    <span class="text-info"
                                                                        style="font-style: italic; font-weight: 600; text-align: center;"
                                                                        x-html="'Faturadas<br>R$ ' + formatMoney((currentGuia.itens ?? []).reduce((total, item) => total + (parseFloat(item.vl_total) || 0), 0))">
                                                                    </span>
                                                                </div>
                                                                <div class="col-md-3" style="text-align: center;">
                                                                    <span class="text-primary"
                                                                        style="font-style: italic; font-weight: 600; text-align: center;"
                                                                        x-html="'Movimento<br>R$ ' + formatMoney((currentGuia.movimento_guia ?? []).reduce((total, mov) => total + (parseFloat(mov.vl_movimento) || 0), 0))">
                                                                    </span>
                                                                </div>
                                                                <div class="col-md-3" style="text-align: center;">
                                                                    <span class="text-danger"
                                                                        style="font-style: italic; font-weight: 600; text-align: center;"
                                                                        x-html="'Glosas<br>R$ ' + formatMoney((currentGuia.movimento_guia ?? []).reduce((total, mov) => mov.tp_movimento === 'glosa' ? total + (parseFloat(mov.vl_movimento) || 0) : total, 0))">
                                                                    </span>
                                                                </div>
                                                                <div class="col-md-3" style="text-align: center;">
                                                                    <span class="text-success"
                                                                        style="font-style: italic; font-weight: 600; text-align: center;"
                                                                        x-html="'Recebimentos<br>R$ ' + formatMoney((currentGuia.movimento_guia ?? []).reduce((total, mov) => mov.tp_movimento === 'recebimento' ? total + (parseFloat(mov.vl_movimento) || 0) : total, 0))">
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </th>
                                                    </tr>
                                                </thead>
                                            </table>
                                            <div style="text-align: right">
                                                <button type="button" class="close m-l-sm"   aria-label="Imprimir Conta" x-on:click="impressaoGuiaRecebimento(currentGuia.cd_agendamento_guia)">
                                                    <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                                            class="glyphicon glyphicon-print " style="color: #22BAA0;"></span></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div role="tabpanel" class="tab-pane fade" id="tabGuiaItens">

                                    <div class="row" style="padding-left: 5px; padding-top: 15px;">
                                        <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">

                                            <!--Incluir ou retirar Item da Guia-->
                                            <form x-on:submit.prevent="addItemGuia" id="form-item-guia" style="width: 100%">
                                                @csrf
                                                <input type="hidden" name="cd_guia" :value="currentGuia.cd_agendamento_guia">
                                                <table class="display table dataTable table-striped">
                                                    <thead>
                                                        <tr class="active">
                                                            <th>#</th>
                                                            <th>Item</th>
                                                            <th>Procedimento</th>
                                                            <th>Guia</th>
                                                            <th>Qtde</th>
                                                            <th class="text-right">Faturado</th>
                                                            <th class="text-right">Recebido</th>
                                                            <th class="text-right">Glosado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template x-for="item in (dataConta.itens ?? [])" :key="item.cd_agendamento_item">
                                                            <tr>
                                                                <td>
                                                                    <input type="checkbox" name="cd_item[]"
                                                                        :value="item.cd_agendamento_item"
                                                                        :checked="item.cd_agendamento_guia == currentGuia.cd_agendamento_guia"
                                                                        :disabled="item.cd_agendamento_guia != null && item.cd_agendamento_guia != currentGuia.cd_agendamento_guia">
                                                                </td>
                                                                <td x-html="item.exame.nm_exame"></td>
                                                                <td x-html="item.cd_procedimento ?? '--'"></td>
                                                                <td x-html="item.cd_agendamento_guia ?? '--'"></td>
                                                                <td x-html="item.qtde"></td>
                                                                <td class="text-primary text-right" style="font-weight: 600" x-html="formatMoney(item.vl_total ?? 0)"></td>
                                                                <td style="font-weight: 600" class="text-right text-success" x-html="formatMoney(item.vl_recebido ?? 0)"></td>
                                                                <td style="font-weight: 600" class="text-right text-danger" x-html="formatMoney(item.vl_glosado ?? 0)"></td>

                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>

                                                <div class="row" style="padding-left: 5px; ">
                                                    <div class="col-md-2 col-md-offset-5" >

                                                        <button type="submit" class="btn btn-success"
                                                            style="width: 100%; margin-top: 18px; font-size: 14px; font-weight: 600;     margin-top: 8px;">
                                                            <i class="glyphicon glyphicon-check"></i> Salvar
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
            </div>
        </div>

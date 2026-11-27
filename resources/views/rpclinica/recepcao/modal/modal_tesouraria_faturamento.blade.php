<div class="modal fade modalFaturamento" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    style="display: none;">
    <style>
        .tooltip {
            z-index: 99999 !important;
        }
    </style>
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">

                <div class="line" style="justify-content: space-between">
                    <h4 class="modal-title" style="margin-left: 10px; ">Faturamento</h4>

                    <div class="line">

                        <button type="button" class="close m-l-sm"   aria-label="Imprimir Conta" x-on:click="impressaoContaFaturamento()">
                            <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                    class="glyphicon glyphicon-print text-primary "></span></span>
                        </button>
                        <button type="button" class="close m-l-sm" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                    class="icon-close"></span></span>
                        </button>

                    </div>
                </div>
            </div>
            <div class="modal-body">
                <form x-on:submit.prevent="addItem" id="form-faturamento">
                    @csrf
                    <div class="row">
                        <div class="col-md-2" style="padding-right: 7px; ">
                            <label>Atendimento</label>
                            <span class="form-control"
                                style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                x-html="modalCompleto && modalCompleto.cd_agendamento ? modalCompleto.cd_agendamento : ''"></span>
                        </div>
                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                            <label> Paciente</label>
                            <span class="form-control" style="  background-color: #f1f3f5; text-align: left;"
                                x-html="modalCompleto && modalCompleto.paciente ? modalCompleto.paciente.nm_paciente : ''"></span>
                        </div>
                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                            <label>Profissional</label>
                            <span class="form-control" style="  background-color: #f1f3f5; text-align: left;"
                                x-html="modalCompleto && modalCompleto.profissional ? modalCompleto.profissional.nm_profissional : ''"></span>
                        </div>
                        <div class="col-md-2" style="  padding-left: 0px;">
                            <label>Data</label>
                            <span class="form-control" style="  background-color: #f1f3f5; text-align: left;"
                                x-html="modalCompleto && modalCompleto.data ? modalCompleto.data : ''"></span>
                        </div>
                    </div>

                    <template x-if="modalCompleto.situacao_conta=='A'">
                        <div class="row" style="margin-top: 10px;">
                            <div class="col-md-9" style="padding-right: 7px; ">
                                <div class="form-group">
                                    <label>Itens do Atendimento: <span class="red normal"></span></label>
                                    <select class="form-control" style="width: 100%" name="exame" id="idExame">
                                        <option value="">Selecione</option>
                                        @foreach ($parametrosFaturamento['exames'] ?? [] as $key => $exame)
                                            <option value="{{ $exame->cd_exame }}"> {{ $exame->nm_exame }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                <div class="form-group">
                                    <label>Qtde: <span class="red normal">*</span></label>
                                    <input type="text" class="form-control required" name="qtde">
                                </div>
                            </div>
                            <div class="col-md-1" style=" padding-left: 0px;">
                                <button type="submit" style="font-size: 15px; margin-top: 18px; width: 100%;"
                                    class="btn btn-success">

                                    <template x-if="loadingSearch">
                                        <i class="fa fa-refresh fa-spin "></i>
                                    </template>
                                    <template x-if="!loadingSearch">
                                        <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                                    </template>

                                </button>
                            </div>
                        </div>
                    </template>

                    <template x-if="modalCompleto.situacao_conta=='F'">
                          <br><br><br>
                    </template>
                </form>

                <table class="table table-striped table-hover">
                    <thead>
                        <tr class="active">
                            <th class="text-center">Item</th>
                            <th>Nome</th>
                            <th>Procedimento</th>
                            <th>Qtde</th>
                            <th>valor</th>
                            <th class="text-center">Situação</th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>

                    <tbody>

                        <template x-if="modalConta">
                            <template x-for="(item, index) in modalConta">

                                <tr style="cursor: pointer">

                                    <th class="text-center">
                                        <span x-html="item.cd_agendamento_item ?? ''"></span>
                                    </th>

                                    <td>
                                        <span x-text="item.exame?.nm_exame ?? ''"></span>
                                    </td>
                                    <td>
                                        <span x-text="item.cd_procedimento ?? ' -- '"></span>
                                    </td>
                                    <td>
                                        <span x-text="item.qtde ?? ' -- '"></span>
                                    </td>
                                    <td>
                                        <span x-text="item.vl_total ? formatValor(item.vl_total) : ' -- '"></span>
                                    </td>

                                    <td class="text-center  ">
                                        <template x-if="item.sn_anomalia=='S'">
                                            <code class="label label-danger">Erro</code>
                                        </template>
                                        <template x-if="item.sn_anomalia =='N'">
                                            <code class="label label-success">Faturado</code>
                                        </template>
                                    </td>
                                    <td class="text-center  ">
                                        <template x-if="modalCompleto.situacao_conta=='A'">
                                            <i class="fa fa-trash-o" x-on:click="excluirItem(item)" aria-hidden="true"
                                                style="cursor: pointer; color: #f25656; font-size: 16px;"></i>
                                        </template>
                                    </td>

                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
                <hr style="margin-top: 20px; margin-bottom: 20px;" />
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-2" style="padding-right: 7px; ">
                        <label>Situação da Conta</label>
                        <span class="form-control"
                            style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                            x-html="(modalCompleto.situacao_conta=='A') ? '<span class=text-danger>Aberta</span>' : ((modalCompleto.situacao_conta=='F') ? '<span class=text-success>Fechada</span>' : ' -- '  )"></span>
                    </div>
                    <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                        <label> Usuario Fechamento</label>
                        <span class="form-control" style="  background-color: #ededed; text-align: left;"
                            x-html="(modalCompleto.usuario_conta?.nm_usuario) ?? ' -- '"></span>
                    </div>
                    <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                        <label> Data Fechamento</label>
                        <span class="form-control" style="  background-color: #ededed; text-align: left;"
                            x-html="(modalCompleto && modalCompleto.dt_conta) ? FormatData(modalCompleto.dt_conta) : ' -- '"></span>
                    </div>
                    <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                        <label> Valor</label>
                        <span class="form-control" style="  background-color: #ededed; text-align: left;"
                            x-html="(modalCompleto.vl_conta) ? (modalCompleto.vl_conta) : ' -- '"></span>
                    </div>
                    <div class="col-md-2" style="padding-right: 7px; padding-left: 0px; text-align: center;">
                        <label> Ações</label>
                        <div class="btn-group">

                            <span x-show="modalCompleto.boleto.length == 0">
                                <button type="button" style="  font-style: italic;"
                                    x-on:click="recalcularConta(modalCompleto)" class="btn btn-default"
                                    data-toggle="tooltip" data-placement="top" data-container="body" title="Recalcular Conta">
                                    <span aria-hidden="true" class="icon-refresh text-success"></span>
                                </button>
                                <button type="button" style="  font-style: italic;"
                                    x-on:click="fecharAbrirConta(modalCompleto,'F')" class="btn btn-default"
                                    data-toggle="tooltip" data-placement="top" data-container="body" title="Fechar Conta">
                                    <span aria-hidden="true" class="icon-check text-info "></span>
                                </button>
                                <button type="button" style="  font-style: italic;"
                                    x-on:click="fecharAbrirConta(modalCompleto,'A')"
                                     class="btn btn-default"
                                    data-toggle="tooltip" data-placement="top" data-container="body" title="Reabrir Conta">
                                    <span aria-hidden="true" class="icon-logout text-warning"></span>
                                </button>
                            </span>

                            <span x-show="modalCompleto.boleto.length > 0">
                                <button type="button" style="  font-style: italic;"
                                    class="btn btn-default"
                                    data-toggle="tooltip" data-placement="top" data-container="body" title="Recalcular Conta">
                                    <span aria-hidden="true" class="icon-refresh text-default"></span>
                                </button>
                                <button type="button" style="  font-style: italic;"
                                    class="btn btn-default"
                                    data-toggle="tooltip" data-placement="top" data-container="body" title="Fechar Conta">
                                    <span aria-hidden="true" class="icon-check text-default "></span>
                                </button>
                                <button type="button" style="  font-style: italic;"
                                     class="btn btn-default"
                                    data-toggle="tooltip" data-placement="top" data-container="body" title="Reabrir Conta">
                                    <span aria-hidden="true" class="icon-logout text-default"></span>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>
                <spam  x-show="modalCompleto.boleto.length > 0">
                    <div class="alert alert-info" role="alert" style="font-style: italic; font-weight: 600;">
                        Esta conta possui boleto(s) gerado(s). Para realizar alterações nesta conta, é necessário excluir os boletos vinculados e gerar novos boletos após as alterações.
                    </div>
                </spam>
            </div>

        </div>
    </div>

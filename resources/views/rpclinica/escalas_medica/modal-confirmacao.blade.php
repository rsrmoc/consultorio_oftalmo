<div class="modal fade" id="cadastro-confirmacao">

    <div class="modal-dialog modal-fullscreen">

        <div class="modal-content">

            <div class="absolute-loading" style="display: none">
                <div class="line">
                    <div class="loading"></div>
                    <span style="font-weight: bold; font-size: 1.3em; font-style: italic" x-html="loadingAcao"></span>
                </div>
            </div>

            <div class="modal-header m-b-sm">

                <div class="line" style="justify-content: space-between">
                    <h4 class="modal-title" x-html="  ' &nbsp;  Envio de Mensagens '  "> </h4>

                    <div class="line">


                        <button type="button" class="close m-l-sm" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                    class="icon-close"></span></span>
                        </button>

                    </div>

                </div>

            </div>

            <div class="modal-body">

                <template x-if="modalData.errors.length > 0">
                    <div class="alert alert-danger">
                        <h5>Houve alguns erros:</h5>
                        <ul>
                            <template x-for="error in modalData.errors">
                                <li x-html="error"></li>
                            </template>
                        </ul>
                    </div>
                </template>

                <div class="tab-content">

                    <div class="tab-pane active" role="tabpanel" id="TabSobre">

                        <style>
                            .class_enviado{ color: #08bd0f }
                            .class_aguardando{color: #c8c6c6 }
                            </style>

                            <form x-on:submit.prevent="pesquisaConfirmacao" id="form-pesquisa-escala"   style="">

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Data Inicial: <span class="red normal">*</span></label>
                                            <input type="date" class="form-control required"
                                                name="dti" maxlength="100" aria-required="true" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2"  >
                                        <div class="form-group">
                                            <label>Data Final: <span class="red normal">*</span></label>
                                            <input type="date" class="form-control required"
                                                name="dtf" maxlength="100" aria-required="true" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Profissional: <span class="red normal"></span></label>
                                            <select class="form-control"  tabindex="-1" style="width: 100%"  name="profissional"  >
                                                <option value="">Todos os Profissionais</option>
                                                    @foreach($parametros['profissionais'] as $key => $prof)
                                                        <option value="{{ $prof->cd_profissional }}"> {{ $prof->nm_profissional }}</option>
                                                    @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Localidade: <span class="red normal"></span></label>
                                            <select class="form-control"  tabindex="-1" style="width: 100%"  name="localidade"  >
                                                <option value="">Todas as Localidades</option>
                                                    @foreach ($parametros['localidade'] as $localidade)
                                                        <option value="{{ $localidade->cd_escala_localidade }}"> {{ $localidade->nm_localidade }}</option>
                                                    @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Situação: <span class="red normal"></span></label>
                                            <select class="form-control"  tabindex="-1" style="width: 100%"  name="situacao"  >
                                                <option value="">Selecione</option>
                                                <option value="Agendado">Agendado</option>
                                                <option value="Confirmado">Confirmado</option>
                                                <option value="Finalizado">Finalizado</option>
                                                <option value="Pago">Pago</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <button type="submit" style="font-size: 15px; margin-top: 22px; width: 100%;" class="btn btn-success">

                                            <template x-if="buttonPesqAvanc">
                                                <i class="fa fa-refresh fa-spin "></i>
                                            </template>
                                            <template x-if="!buttonPesqAvanc">
                                                <span class="glyphicon glyphicon-search" aria-hidden="true"></span>
                                            </template>

                                        </button>
                                    </div>

                                </div>

                            </form>

                            <form x-on:submit.prevent="EnvioMensagem" id="form-envio-confirmacao"   style=" padding: 0px; margin: 0px;">
                                <table  class="table table-striped table-hover " style="margin-top: 40px;">
                                    <thead>
                                        <tr class="active">
                                            <th class="text-center"> # </th>
                                            <th class="text-left">Escala</th>
                                            <th class="text-left">Data</th>
                                            <th class="text-left">Horario</th>
                                            <th class="text-left">Profissional</th>
                                            <th class="text-left">Localidade</th>
                                            <th class="text-left">Tipo de Escala</th>
                                            <th class="text-left">Celular</th>
                                            <th class="text-left">Email</th>
                                            <th class="text-center">Situação</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <template x-if="tablePesqConfir">
                                            <template x-for="item in tablePesqConfir">
                                                <tr>
                                                    <th class="text-center">
                                                        <input type="checkbox" name="escala[]" class="marcar" x-bind:value="item.cd_escala_medica">
                                                    </th>
                                                    <th class="text-left">
                                                        <span x-text="item.cd_escala_medica"></span>
                                                    </th>
                                                    <td class="text-left">
                                                        <span x-text="item.data"></span>
                                                    </td>
                                                    <td class="text-left">
                                                        <span x-text="' [ ' + item.hri + ' - ' + item.hrf + ' ] '"></span>
                                                    </td>
                                                    <td class="text-left">
                                                        <span x-text="item.profissional?.nm_profissional"></span>
                                                    </td>
                                                    <td class="text-left">
                                                        <span x-text="item.localidade?.nm_localidade"></span>
                                                    </td>
                                                    <td class="text-left">
                                                        <span x-text="item.tipo_escala?.nm_tipo_escala"></span>
                                                    </td>
                                                    <td class="text-left">
                                                        <span x-text="item.profissional.whatsapp"></span>
                                                    </td>
                                                    <td class="text-left">
                                                        <span x-text="item.profissional.email"></span>
                                                    </td>
                                                    <td style="width: 80px;text-align: center;" >
                                                        <span x-bind:class="'label label-'+item.situacao"

                                                              x-html="item.situacao"
                                                              style="cursor: pointer;display: block;font-size: 11px; padding-bottom: 5px; padding-top: 3px; margin-bottom: 2px;">
                                                        </span>
                                                    </td>

                                                </tr>
                                            </template>
                                        </template>
                                    </tbody>
                                </table>

                                <div class="row" x-show="tablePesqConfir && tablePesqConfir.length>0">
                                    <div class="col-md-10">
                                        <label>Conteudo do Envio</label>
                                        <textarea rows="5" class="form-control" name="obs" id="obs-agendamento" x-model="modalEscala.informativo"></textarea>
                                    </div>
                                    <div class="col-md-2" style="padding: 0px">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Tipo de Envio: <span class="red normal"> * </span></label>
                                                <select class="form-control"  tabindex="-1" style="width: 100%" id="confirmTipo" required name="tipo"  >
                                                    <option value="">Selecione</option>
                                                    <option value="E">Email</option>
                                                    <option value="W">WhatsApp</option>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="col-md-12" style="text-align: center">
                                            <button type="submit" class="btn btn-info btn-addon m-b-sm btn-rounded">

                                                <template x-if="buttonEnvioAvanc">
                                                    <span>
                                                        <span class="glyphicon glyphicon-send" style="margin-right: 3px;" aria-hidden="true"></span>  Enviar Mensagem
                                                    </span>
                                                </template>
                                                <template x-if="!buttonEnvioAvanc">
                                                    <span>
                                                        <span class="glyphicon glyphicon-send" style="margin-right: 3px;" aria-hidden="true"></span> Enviar Mensagem
                                                    </span>
                                                </template>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </form>


                            <template x-if="!tablePesqConfir">
                                <p class="text-center" style="padding: 1.7em">
                                    <img src="{{ asset('assets\images\file-transfer.png') }}"> <br>
                                    <span style="font-weight: bold; font-size: 1.2em; font-style: italic" > Envio de Mensagens</span>
                                </p>
                            </template>



                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

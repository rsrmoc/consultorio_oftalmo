  <form x-on:submit.prevent="getPesquisaAtend" id="form-pesquisa-atend">
      <div class="row">

          <div class="col-md-3">
              <div class="form-group">
                  <label>Nome do Paciente: <span class="red normal"></span></label>
                  <input type="text" class="form-control required" value="" name="paciente" maxlength="100"
                      aria-required="true">
              </div>
          </div>
          <div class="col-md-3">
              <div class="form-group">
                  <label>Nome da Mãe: <span class="red normal"></span></label>
                  <input type="text" class="form-control required" value="" name="mae" maxlength="100"
                      aria-required="true">
              </div>
          </div>
          <div class="col-md-2">
              <div class="form-group">
                  <label>Nome do Pai: <span class="red normal"></span></label>
                  <input type="text" class="form-control required" value="" name="pai" maxlength="100"
                      aria-required="true">
              </div>
          </div>
          <div class="col-md-2">
              <div class="form-group">
                  <label>Nascimento: <span class="red normal"></span></label>
                  <input type="date" class="form-control required" value="" name="nasc" maxlength="100"
                      aria-required="true">
              </div>
          </div>
          <div class="col-md-1">
              <button type="submit" style="font-size: 15px; margin-top: 22px;" class="btn btn-success"><span
                      class="glyphicon glyphicon-search" aria-hidden="true"></span> </button>
          </div>
          <div class="col-md-1">
              <a href="{{ route('paciente.create') }}" style="font-size: 15px; margin-top: 22px;"
                  class="btn btn-success"><span class="glyphicon glyphicon-user" data-toggle="tooltip"
                      data-placement="top" title="Cadastrar Paciente" aria-hidden="true"></span> </a>
          </div>
      </div>
  </form>

  <table class="table table-hover">
      <thead>
          <tr class="active">
              <th>Codigo</th>
              <th>Paciente</th>
              <th>Nascimento</th>
              <th>Nome da Mãe</th>
              <th>Nome do Pai</th>
              <th>Atender</th>
          </tr>
      </thead>

      <tbody>
          <tr x-show="loadingPesqAtend">
              <td colspan="6">
                  <div class="line">
                      <div class="loading"></div>
                      <span>Processando Informação...</span>
                  </div>
              </td>
          </tr>
          <template x-for="query in QueryPesqPacAtend">
              <tr style="cursor: pointer" x-on:click="getPacAtend(query)">
                  <td x-text="query.cd_paciente"> </td>
                  <td x-text="query.nm_paciente">
                  </td>
                  <td x-text="formatDate(query.dt_nasc)"> </td>
                  <td x-text="query.nm_mae"> </td>
                  <td x-text="query.nm_pai"> </td>
                  <td data-toggle="modal" class="text-center" data-target="#atendimento-pesq-pac"
                      style="padding: 3px!important;">
                      <button type="button" style="padding: 2px 10px; font-size: 15px; "
                          class="btn btn-default btn-sm"><i class="fa fa-stethoscope text-success"
                              style="font-weight: normal"></i></button>
                  </td>

              </tr>
          </template>
      </tbody>
  </table>

  <div class="modal fade" id="atendimento-pesq-pac">
      <div class="modal-dialog modal-lg">
          <div class="modal-content">
              <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h4 class="modal-title"><span aria-hidden="true" class="icon-note"></span> Gerar Atendimento</h4>
              </div>

              <div class="modal-body">

                  <form action="{{ route('consulta.atendimento') }}" method="post">
                      @csrf
                      <input type="hidden" name="paciente" x-bind:value="infoPac?.cd_paciente ?? ''">
                      <div class="row">

                          <div class="col-md-8">
                              <div class="form-group">
                                  <label>Nome do Paciente: <span class="red normal"></span></label>
                                  <div class="form-control required" x-text="infoPac?.nm_paciente ?? '--'"
                                      style="background-color: #eee;"></div>
                              </div>
                          </div>
                          <div class="col-md-4">
                              <div class="form-group">
                                  <label>Data de Nascimento: <span class="red normal"></span></label>
                                  <div class="form-control required"
                                      x-text="infoPac?.dt_nasc ? formatDate(infoPac.dt_nasc) : '--'"
                                      style="background-color: #eee;"></div>
                              </div>
                          </div>
                          <div class="col-md-6">
                              <div class="form-group">
                                  <label>Nome da Mãe: <span class="red normal"></span></label>
                                  <div class="form-control required" x-text="infoPac?.nm_mae ?? '--'"
                                      style="background-color: #eee;"></div>
                              </div>
                          </div>
                          <div class="col-md-6">
                              <div class="form-group">
                                  <label>Nome do Pai: <span class="red normal"></span></label>
                                  <div class="form-control required" x-text="infoPac?.nm_pai ?? '--'"
                                      style="background-color: #eee;"></div>
                              </div>
                          </div>

                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Convênio: <span class="red normal"></span></label>
                                  <div class="form-data" style="margin-bottom: 16px; width: 100%;">
                                      <select class="form-control" name="convenio" style="  width: 100%;">
                                          <option value="">SELECIONE
                                          </option>
                                          @foreach ($convenios as $val)
                                              <option value="{{ $val->cd_convenio }}"
                                                  @if ($val->cd_convenio == $empresa->atend_convenio) selected @endif>
                                                  {{ mb_strtoupper($val->nm_convenio) }}
                                              </option>
                                          @endforeach
                                      </select>
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Tipo de Atendimento: <span class="red normal"></span></label>
                                  <div class="form-data" style="margin-bottom: 16px; width: 100%;">
                                      <select class="form-control" name="tipo" style="  width: 100%;">
                                          <option value="">SELECIONE
                                          </option>
                                          @foreach ($tipoAtend as $val)
                                              <option value="{{ $val->cd_tipo_atendimento }}"
                                                  @if ($val->cd_tipo_atendimento == $empresa->atend_tipo) selected @endif>
                                                  {{ mb_strtoupper($val->nm_tipo_atendimento) }}
                                              </option>
                                          @endforeach
                                      </select>
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Local de Atendimento: <span class="red normal"></span></label>
                                  <div class="form-data" style="margin-bottom: 16px; width: 100%;">
                                      <select class="form-control" name="local" style="  width: 100%;">
                                          <option value="">SELECIONE
                                          </option>
                                          @foreach ($localAtend as $val)
                                              <option value="{{ $val->cd_local }}"
                                                  @if ($val->cd_local == $empresa->atend_local) selected @endif>
                                                  {{ mb_strtoupper($val->nm_local) }}
                                              </option>
                                          @endforeach
                                      </select>
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  <label>Especialidade: <span class="red normal"></span></label>
                                  <div class="form-data" style="margin-bottom: 16px; width: 100%;">
                                      <select class="form-control" name="especialidade" style="  width: 100%;">
                                          <option value="" name="agenda">
                                              SELECIONE</option>
                                          @foreach ($especialidades as $val)
                                              <option value="{{ $val->cd_especialidade }}"
                                                  @if ($val->cd_especialidade == $empresa->atend_espec) selected @endif>
                                                  {{ mb_strtoupper($val->nm_especialidade) }}
                                              </option>
                                          @endforeach
                                      </select>
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12" style="text-align: right">
                              <button type="submit" style="font-size: 15px; margin-top: 22px;"
                                  class="btn btn-success"><i class="fa fa-stethoscope"></i>
                                  &nbsp;&nbsp;Gerar
                                  Atendimento </button>
                          </div>
                      </div>
                  </form>


              </div>

              <div class="modal-footer">
                  <template x-if="modalData.horario.sn_atende == 'S'">
                      <a x-bind:href="`/rpclinica/consulta/${modalData.horario.cd_agendamento}`" type="submit"
                          class="btn btn-success">Iniciar
                          consulta</a>
                  </template>
              </div>
          </div>
      </div>
  </div>

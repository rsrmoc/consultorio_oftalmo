            <div class="modal fade " id="modalCadastro"   role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">

                            <button type="button" class="close m-l-sm" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true" class="icon-close"></span></span>
                            </button>
                            <h4 class="modal-title" id="myLargeModalLabel">Cadastro de Repasse</h4>
                        </div>
                        <form id="form-Repasse" @submit.prevent="saveRepasse">
                            @csrf
                            <div class="modal-body">
                                <table class="table table-striped table-hover ">
                                    <thead>
                                        <tr class="active">
                                            <th class="text-center">Cadastro de Repasse</th>
                                        </tr>
                                    </thead>
                                </table>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Profissional: <span class="red normal"> *</span></label>
                                            <select class="form-control"  style="width: 100%" name="profissional" id="IdProfissional">
                                                <option value="">Todos os Profissionais</option>
                                                @foreach($parametros['profissionais'] as $key => $prof)
                                                <option value="{{ $prof->cd_profissional }}"> {{ $prof->nm_profissional }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Data Inicial: <span class="red normal">*</span></label>
                                            <input type="date" class="form-control required" x-model="dti" name="dti" maxlength="10" aria-required="true" required x-on:change="getEscala()">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Data Final: <span class="red normal">*</span></label>
                                            <input type="date" class="form-control required" x-model="dtf" name="dtf" maxlength="10" aria-required="true" required x-on:change="getEscala()">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Competência do Repasse: <span class="red normal">*</span></label>
                                            <input type="text" style="text-align: center" class="form-control required" x-model="data_comp" name="comp" maxlength="7" placeholder="MM/AAAA" aria-required="true" required
                                                x-on:keyup="data_comp = $event.target.value.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1/$2').substr(0, 7)"
                                                x-on:blur="data_comp = $event.target.value.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1/$2').substr(0, 7)">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Qtde.Pacientes: <span class="red normal">*</span></label>
                                            <input type="text" style="text-align: center" x-model="qtde_paciente" class="form-control required"  name="qtde_paciente" readonly maxlength="7" aria-required="true" required >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Qtde.Escalas: <span class="red normal">*</span></label>
                                            <input type="text" style="text-align: center" class="form-control required" x-model="qtde_escala" name="qtde_escala" readonly maxlength="7" aria-required="true" required >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label style="font-weight: 700">Valor Repasse: <span class="red normal">*</span></label>
                                            <input style="font-weight: 700; text-align: center" x-model="valor_repasse" type="text" class="form-control required"   name="valor_repasse" readonly  aria-required="true" required >
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label>Observação do Repasse:</label>
                                        <textarea rows="5" class="form-control" name="obs" id="obs"></textarea>
                                    </div>
                                </div>

                                <table class="table table-striped table-hover " style="margin-top: 20px;">
                                    <thead>
                                        <tr class="active">
                                            <th class="text-center" style="width: 30px;">
                                                {{-- <input type="checkbox" x-model="selectAll" x-on:change="selectedEscalas = selectAll ? QueryEscala.map(e => e.cd_escala_medica) : []"> --}}
                                            </th>
                                            <th class="text-left">Escala</th>
                                            <th class="text-left">Repasse</th>
                                            <th class="text-left">Data</th>
                                            <th class="text-left">Profissional</th>
                                            <th class="text-left">Localidade</th>
                                            <th class="text-left">Qtde</th>
                                            <th class="text-left">Valor</th>
                                            <th class="text-center">Situação</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr x-show="loadingProducaoModal" style="display: none;">
                                            <td colspan="9" class="text-center">
                                                <i class="fa fa-refresh fa-spin"></i> Carregando escalas...
                                            </td>
                                        </tr>
                                        <tr x-show="!loadingProducaoModal && (!QueryEscala || QueryEscala.length === 0)" style="display: none;">
                                            <td colspan="9" class="text-center text-muted">
                                                <i class="fa fa-inbox"></i> Nenhuma escala encontrada
                                            </td>
                                        </tr>
                                        <template x-if="QueryEscala && QueryEscala.length > 0">
                                            <template x-for="(escala, idx) in QueryEscala" :key="idx">
                                                <tr>
                                                    <td class="text-center">
                                                        <template x-if="escala.situacao === 'Finalizado' && !escala.cd_repasse">
                                                            <input type="checkbox" :value="escala.cd_escala_medica" x-model="selectedEscalas" name="escalas[]">
                                                        </template>
                                                    </td>
                                                    <td x-text="escala.cd_escala_medica"></td>
                                                    <td x-text="escala.cd_repasse"></td>
                                                    <td x-text="escala.data"></td>
                                                    <td x-text="escala.profissional?.nm_profissional || '-'"></td>
                                                    <td x-text="escala.localidade?.nm_localidade || '-'"></td>
                                                    <td x-text="escala.qtde_final ?? 0"></td>
                                                    <td x-text="  (parseFloat(escala.vl_escala || 0).toFixed(2).replace('.', ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.'))"></td>
                                                    <td class="text-center" style="width: 80px;">
                                                        <span x-bind:class="'label label-' + (escala.situacao || 'default')" x-text="escala.situacao || 'N/A'" style="font-size: 11px; padding-bottom: 5px; display: block;"></span>
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                    </tbody>
                                </table>

                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" x-bind:disabled="loadingProducao">
                                    <template x-if="loadingProducao">
                                        <i class="fa fa-refresh fa-spin"></i>
                                    </template>
                                    <template x-if="!loadingProducao">
                                        <i class="fa fa-check"></i>
                                    </template>
                                    Gerar Repasse
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

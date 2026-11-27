            <div class="modal fade" id="modalPlanilhas">

                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="myLargeModalLabel"><i class="fa fa-arrow-right"></i> Geração de
                                Planilhas</h4>
                        </div>
                        <div class="modal-body">



                            <form method="post" action="{{ route('producao.relacao.xls') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Data Inicial: <span class="red normal">*</span></label>
                                            <input type="date" class="form-control " name="dti" maxlength="10"
                                                aria-required="true" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Data Final: <span class="red normal">*</span></label>
                                            <input type="date" class="form-control " name="dtf" maxlength="10"
                                                aria-required="true" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Profissional: <span class="red normal"> </span></label>
                                            <select class="form-control" tabindex="-1" style="width: 100%"
                                                name="profissional">
                                                <option value="">Todos os Profissionais</option>
                                                @foreach ($parametros['profissionais'] as $key => $prof)
                                                    <option value="{{ $prof->cd_profissional }}">
                                                        {{ $prof->nm_profissional }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Situação : <span class="red normal"></span></label>
                                            <select class="form-control" tabindex="-1" style="width: 100%"
                                                name="situacao">
                                                <option value="">Todas Situações</option>
                                                <option value="Aberta">Aberta</option>
                                                <option value="Fechada">Fechada</option>
                                                <option value="Paga">Paga</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Produção : <span class="red normal"></span></label>
                                            <input type="text" class="form-control " name="codigo" maxlength="10"
                                                aria-required="true">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>Tipo de Planilha : <span class="red normal">*</span></label>
                                            <select class="form-control" tabindex="-1" style="width: 100%" required
                                                name="tipo_planilha">
                                                <option value="">Selecione</option>
                                                <option value="1">Relação de Produção</option>
                                                <option value="2">Relação de Produção Detalhada</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12" style="text-align: center; margin-top: 22px;">

                                        <button type="submit" class="btn btn-success"> <i class="fa fa-check"
                                                style="margin-right: 5px;"></i> Gerar Relatorio </button>

                                    </div>
                                </div>
                            </form>

                        </div>

                    </div>
                </div>

            </div>

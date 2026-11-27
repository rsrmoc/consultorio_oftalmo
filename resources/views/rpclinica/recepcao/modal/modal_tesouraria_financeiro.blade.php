<div class="modal fade modalFinanceiro" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true"
    style="display: none;">
    <style>
        .tooltip {
            z-index: 99999 !important;
        }

        #form-financeiro .form-group {
            margin-bottom: 10px;
        }
    </style>
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">


                <div class="line" style="justify-content: space-between">
                    <h4 class="modal-title" style="margin-left: 10px; ">Financeiro</h4>

                    <div class="line">

                        <button type="button" class="close m-l-sm"  x-on:click="impressaoContaFinanceiro" aria-label="Imprimir Conta" >
                            <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                    class="glyphicon glyphicon-print text-primary "></span></span>

                        <button type="button" class="close m-l-sm" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true"
                                    class="icon-close"></span></span>
                        </button>

                    </div>
                </div>
            </div>

            <div class="modal-body">

                <div x-show="modalCompleto.situacao_conta=='F'" >
                    <div class="row" style="padding-left: 5px;">
                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                            <label>Atendimento</label>
                            <span class="form-control"
                                style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                x-html="modalCompleto && modalCompleto.cd_agendamento ? modalCompleto.cd_agendamento : ' -- '"></span>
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
                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                            <label>Data</label>
                            <span class="form-control" style="  background-color: #f1f3f5; text-align: left;"
                                x-html="modalCompleto && modalCompleto.data ? modalCompleto.data : ''"></span>
                        </div>
                    </div>

                    <div class="row" style="padding-left: 5px;">
                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                            <label>Empresa</label>
                            <span class="form-control" style=" background-color: #f1f3f5; "
                                x-html="inputsLancamento.nm_empresa ? inputsLancamento.nm_empresa : '--'"></span>
                        </div>
                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;  ">
                            <label>Cliente</label>
                            <span class="form-control"
                                x-bind:style="modalCompleto.convenio?.fornecedor ? 'background-color: #f1f3f5; text-align: left;' :
                                    'background-color: #f1f3f5; text-align: left; border: 1px solid #a94442; '"
                                x-html="modalCompleto && modalCompleto.convenio?.fornecedor ? modalCompleto.convenio?.fornecedor?.nm_fornecedor : ''"></span>
                        </div>
                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                            <label> Categoria</label>
                            <span class="form-control"
                                x-bind:style="modalCompleto.convenio?.categoria ? 'background-color: #f1f3f5; text-align: left;' :
                                    'background-color: #f1f3f5; text-align: left; border: 1px solid #a94442; '"
                                x-html="modalCompleto && modalCompleto.convenio?.categoria ? modalCompleto.convenio?.categoria?.nm_categoria : '--'"></span>
                        </div>

                    </div>

                    <form x-on:submit.prevent="salvarLancamento" id="form-financeiro" style="padding-left: 5px;">
                        @csrf

                        <!-- Cadastrar um Novo Boleto -->
                        <template x-if="!modalCompleto.boleto || modalCompleto.boleto.length == 0">
                            <div>

                                <div class="row">
                                    <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                        <label>Emissão</label>
                                        <span class="form-control"
                                            style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                            x-html="new Date().toLocaleDateString('pt-BR')"></span>
                                    </div>
                                    <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                        <label>Documento</label>
                                        <span class="form-control" style="font-weight: 600; background-color: #f1f3f5; "
                                            x-html="modalCompleto && modalCompleto.cd_agendamento ? modalCompleto.cd_agendamento : ''"></span>
                                    </div>
                                    <div class="col-md-8" style="padding-right: 7px; padding-left: 0px;">
                                        <div class="form-group">
                                            <label>Descrição: <span class="red normal"> *</span></label>
                                            <input type="text" class="form-control required" name="descricao" required
                                                maxlength="100" x-model="inputsLancamento.descricao"
                                                placeholder="Descrição do lançamento" aria-required="true">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                        <div class="form-group">
                                            <label>Conta ou Cartão: <span class="red normal"> *</span></label>
                                            <select class="form-control" style="width: 100%" name="conta" id="idConta"
                                                x-model="inputsLancamento.cd_conta" required>
                                                <option value="">...</option>
                                                @foreach ($parametrosFinananceiro['contasBancaria'] ?? [] as $key => $conta)
                                                    <option value="{{ $conta->cd_conta }}"> {{ $conta->nm_conta }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                        <div class="form-group">
                                            <label>Forma de Pagamento : <span class="red normal"> *</span></label>
                                            <select class="form-control" style="width: 100%" name="forma_pagamento"
                                                id="idFormaPagamento" x-model="inputsLancamento.cd_forma">
                                                <option value="">...</option>
                                                @foreach ($parametrosFinananceiro['formaPagamento'] ?? [] as $key => $forma)
                                                    <option value="{{ $forma->cd_forma_pag }}"> {{ $forma->nm_forma_pag }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                        <div class="form-group">
                                            <label>Setor: <span class="red normal"> *</span></label>
                                            <select class="form-control" style="width: 100%" name="setor"
                                                id="idSetor" x-model="inputsLancamento.cd_setor">
                                                <option value="">...</option>
                                                @foreach ($parametrosFinananceiro['setor'] ?? [] as $key => $setor)
                                                    <option value="{{ $setor->cd_setor }}"> {{ $setor->nm_setor }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                        <div class="form-group">
                                            <label>Vencimento: <span class="red normal">*</span></label>
                                            <input type="date" class="form-control required" required
                                                x-model="inputsLancamento.data_vencimento">
                                        </div>
                                    </div>
                                    <div class="col-md-3" style="padding-right: 7px; padding-left: 0px;">
                                        <div class="form-group">
                                            <label>Valor: <span class="red normal">*</span></label>
                                            <input type="text" class="form-control required" required readonly
                                                x-model="modalCompleto.vl_conta">
                                        </div>
                                    </div>
                                    <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                        <div class="form-group">
                                            <label style="font-weight: 900;">Parcelas: <span
                                                    class="red normal">*</span></label>
                                            <select class="form-control" style="width: 100%" name="parcela"
                                                id="nrParcelas" x-model="inputsLancamento.qtde_parcelas"
                                                x-on:change="inputsLancamento.parcelado = Number(inputsLancamento.qtde_parcelas) > 1; if (inputsLancamento.parcelado) { calcularParcelas(); } else { inputsLancamento.parcelas = []; }">
                                                <option value="" style="font-weight: bold">Selecione</option>
                                                <option value="1" style="font-weight: bold">1 Parcela</option>
                                                @for ($i = 2; $i <= 24; $i++)
                                                    <option value="{{ $i }}" style="font-weight: bold">
                                                        {{ $i . ' Parcelas' }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>

                                    <div x-show="inputsLancamento.parcelado == true">
                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Periodicidade: <span class="red normal">*</span></label>
                                                <select class="form-control" style="width: 100%" name="exame" required
                                                    id="idPeriodicidade" x-model="inputsLancamento.periodicidade"
                                                    x-on:change="if (Number(inputsLancamento.qtde_parcelas) > 1) { calcularParcelas(); }">
                                                    <option value="mensal">Mensal</option>
                                                    <option value="quinzenal">Quinzenal</option>
                                                    <option value="semanal">Semanal</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Divisão das Parcelas: <span class="red normal">*</span></label>
                                                <select class="form-control" style="width: 100%" name="periodicidade"
                                                    id="idDivisaoParcela" x-model="inputsLancamento.dividir_parcelas"
                                                    x-on:change="if (Number(inputsLancamento.qtde_parcelas) > 1) { calcularParcelas(); }" required>
                                                    <option value="1">Valor Total</option>
                                                    <option value="">Valor da Parcela</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div x-show="inputsLancamento.parcelado == false">
                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Data Recebimento: <span class="red normal"></span></label>
                                                <input type="date" class="form-control required"
                                                    x-model="inputsLancamento.data_pagamento" name="dt_recebimento">
                                            </div>
                                        </div>
                                        <div class="col-md-3" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Vlr. Recebimento: <span class="red normal"></span></label>
                                                <input type="text" class="form-control required" name="vl_recebimento"
                                                    x-model="inputsLancamento.valor_pago">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <template x-if="inputsLancamento.parcelas.length > 0">
                                    <div class="row" style=" text-align: center;">
                                        <div class="col-md-12"
                                            style="padding-right: 7px; padding-left: 0px;text-align: center;">
                                            <div class="page-title" style="padding: 15px;">
                                                <h3 style="font-size: 20px;">Parcelamento da Conta</h3>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <template x-for="parcela, index in inputsLancamento.parcelas">
                                    <div>

                                        <div class="row" style="margin-top: 20px;">
                                            <div class="col-md-1" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label
                                                        style="font-weight: 900; text-align: center; padding-left: 8px;">
                                                        Parcela </label>
                                                    <span class="form-control"
                                                        style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                                        x-text="index + 1"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label>Data Lançamento: <span class="red normal">*</span></label>
                                                    <input type="date" class="form-control required" readonly
                                                        name="parcelas[][data_compra]" maxlength="10"
                                                        aria-required="true" placeholder="Descrição"
                                                        x-model="parcela.data_compra">
                                                </div>
                                            </div>
                                            <div class="col-md-9" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label>Descrição: <span class="red normal">*</span></label>
                                                    <input type="text" class="form-control required" required
                                                        name="parcelas[][descricao]" maxlength="100" aria-required="true"
                                                        placeholder="Descrição" x-model="parcela.descricao">
                                                </div>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label>Documento: <span class="red normal">*</span></label>
                                                    <input type="text" class="form-control required" required
                                                        name="parcelas[][documento]" maxlength="100" aria-required="true"
                                                        placeholder="Doc." x-model="parcela.documento">
                                                </div>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label>Vencimento: <span class="red normal">*</span></label>
                                                    <input type="date" class="form-control required" required
                                                        name="parcelas[][data_vencimento]" maxlength="10"
                                                        aria-required="true" placeholder="Descrição"
                                                        x-model="parcela.data_vencimento">
                                                </div>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label>Valor Parcela: <span class="red normal">*</span></label>
                                                    <input type="text" class="form-control required" required
                                                        name="parcelas[][valor]" maxlength="100" aria-required="true"
                                                        placeholder="Valor" x-model="parcela.valor">
                                                </div>
                                            </div>

                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label>Dt. Recebimento: <span class="red normal"></span></label>
                                                    <input type="date" class="form-control required"
                                                        name="parcelas[][data_pagamento]" maxlength="100"
                                                        aria-required="true" placeholder="Descrição"
                                                        x-model="parcela.data_pagamento">
                                                </div>
                                            </div>
                                            <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                                <div class="form-group">
                                                    <label>Recebimento: <span class="red normal"></span></label>
                                                    <input type="text" class="form-control required"
                                                        name="parcelas[][valor_pago]" maxlength="100"
                                                        aria-required="true" placeholder="Valor"
                                                        x-model="parcela.valor_pago">
                                                </div>
                                            </div>
                                            <div class="col-md-2"
                                                style="padding-right: 7px; padding-left: 0px; text-align: center;">
                                                <label> Ações</label><br>
                                                <div class="btn-group">
                                                    <span>
                                                        <button type="button" style="  font-style: italic;"
                                                            class="btn btn-default">
                                                            <span aria-hidden="true"
                                                                class="glyphicon glyphicon-trash text-danger"></span>
                                                        </button>
                                                        <button type="button" style="  font-style: italic;"
                                                            class="btn btn-default">
                                                            <span aria-hidden="true"
                                                                class="glyphicon glyphicon-floppy-saved text-info "></span>
                                                        </button>

                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </template>

                                <div class="row">
                                    <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;">
                                        <button type="submit" style="font-size: 15px; margin-top: 18px; width: 100%;"
                                            class="btn btn-success">

                                            <template x-if="loadingSalveFinanceiro">
                                                <span>
                                                    <i class="fa fa-refresh fa-spin "></i> Salvando Cadastro...
                                                </span>
                                            </template>
                                            <template x-if="!loadingSalveFinanceiro">
                                                <span>
                                                    <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                                                    Salvar
                                                </span>
                                            </template>

                                        </button>
                                    </div>
                                </div>

                            </div>
                        </template>

                    </form>

                    <template x-if="modalCompleto.boleto && modalCompleto.boleto.length > 0">
                        <div style="padding-left: 5px;">
                            <div class="row" style=" text-align: center; margin-top: 20px;">
                                <div class="col-md-12" style="padding-right: 7px; padding-left: 0px;text-align: center;">
                                    <div class="page-title" style="padding: 15px;">
                                        <h3 style="font-size: 20px;">Parcelamento da Conta</h3>
                                    </div>
                                </div>
                            </div>

                            <template x-for="parcela, index in modalCompleto.boleto" >
                                <div>
                                <form  style="padding-left: 5px;">
                                    @csrf
                                    <input type="hidden" name="id" x-model="parcela.cd_documento_boleto">
                                    <input type="hidden" name="cd_categoria" x-model="parcela.cd_categoria">
                                    <input type="hidden" name="dt_emissao" x-model="parcela.dt_emissao">
                                    <input type="hidden" name="cd_fornecedor" x-model="parcela.cd_fornecedor">
                                    <input type="hidden" name="tipo" value="receita">
                                    <input type="hidden" name="cd_agendamento" x-model="parcela.cd_agendamento">

                                    <div class="row" style="margin-top: 20px;">
                                        <div class="col-md-1" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label style="font-weight: 900; text-align: center; padding-left: 8px;">
                                                    Codigo </label>
                                                <span class="form-control"
                                                    style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                                    x-text="parcela.cd_documento_boleto"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Data Emissão: <span class="red normal">*</span></label>
                                                <input type="date" class="form-control required" readonly
                                                    name="emissao" maxlength="10" aria-required="true"
                                                    placeholder="Descrição" x-model="parcela.dt_emissao">
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Documento: <span class="red normal">*</span></label>
                                                <input type="text" class="form-control required" required
                                                    name="documento" maxlength="100" aria-required="true"
                                                    placeholder="Doc." x-model="parcela.doc_boleto">
                                            </div>
                                        </div>
                                        <div class="col-md-7" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Descrição: <span class="red normal">*</span></label>
                                                <input type="text" class="form-control required" required
                                                    name="ds_boleto" maxlength="100" aria-required="true"
                                                    placeholder="Descrição" x-model="parcela.ds_boleto">
                                            </div>
                                        </div>

                                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Conta ou Cartão: <span class="red normal"> *</span></label>
                                                <select class="form-control" style="width: 100%" name="cd_conta"  required>
                                                    <option value="">...</option>
                                                    @foreach ($parametrosFinananceiro['contasBancaria'] ?? [] as $key => $conta)
                                                        <option value="{{ $conta->cd_conta }}"
                                                            x-bind:selected="parcela.cd_conta === {{ $conta->cd_conta }}">
                                                            {{ $conta->nm_conta }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Forma de Pagamento : <span class="red normal"> *</span></label>
                                                <select class="form-control" style="width: 100%" name="cd_forma" >
                                                    <option value="">...</option>
                                                    @foreach ($parametrosFinananceiro['formaPagamento'] ?? [] as $key => $forma)
                                                        <option value="{{ $forma->cd_forma_pag }}"
                                                            x-bind:selected="parcela.cd_forma === {{ $forma->cd_forma_pag }}">
                                                            {{ $forma->nm_forma_pag }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Setor: <span class="red normal"> *</span></label>
                                                <select class="form-control" style="width: 100%" name="cd_setor" >
                                                    <option value="">...</option>
                                                    @foreach ($parametrosFinananceiro['setor'] ?? [] as $key => $setor)
                                                        <option value="{{ $setor->cd_setor }}"
                                                            x-bind:selected="parcela.cd_setor === {{ $setor->cd_setor }}">
                                                            {{ $setor->nm_setor }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Vencimento: <span class="red normal">*</span></label>
                                                <input type="date" class="form-control required" required
                                                    name="dt_vencimento" maxlength="10"
                                                    aria-required="true" placeholder="Descrição"
                                                    x-model="parcela.dt_vencimento">
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Valor Parcela: <span class="red normal">*</span></label>
                                                <input type="text" class="form-control required" required
                                                    name="vl_boleto" maxlength="100" aria-required="true"
                                                    placeholder="Valor" x-model="parcela.vl_boleto"
                                                    x-init="if (parcela.vl_boleto !== null && parcela.vl_boleto !== undefined && parcela.vl_boleto !== '') { let raw = String(parcela.vl_boleto).trim(); if (raw.includes(',') && raw.includes('.')) { raw = raw.replace(/\./g, '').replace(',', '.'); } else { raw = raw.replace(',', '.'); } const num = parseFloat(raw); parcela.vl_boleto = Number.isNaN(num) ? '' : num.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }"
                                                    x-on:input="let digits = $event.target.value.replace(/\D/g, ''); parcela.vl_boleto = digits ? (parseInt(digits, 10) / 100).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '';">
                                            </div>
                                        </div>

                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Dt. Recebimento: <span class="red normal"></span></label>
                                                <input type="date" class="form-control required"
                                                    name="dt_pagrec" maxlength="100"
                                                    aria-required="true" placeholder="Descrição"
                                                    x-model="parcela.dt_pagrec">
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label>Recebimento: <span class="red normal"></span></label>
                                                <input type="text" class="form-control required"
                                                    name="vl_pagrec" maxlength="100" aria-required="true"
                                                    placeholder="Valor" x-model="parcela.vl_pagrec"
                                                    x-init="if (parcela.vl_pagrec !== null && parcela.vl_pagrec !== undefined && parcela.vl_pagrec !== '') { let raw = String(parcela.vl_pagrec).trim(); if (raw.includes(',') && raw.includes('.')) { raw = raw.replace(/\./g, '').replace(',', '.'); } else { raw = raw.replace(',', '.'); } const num = parseFloat(raw); parcela.vl_pagrec = Number.isNaN(num) ? '' : num.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }"
                                                    x-on:input="let digits = $event.target.value.replace(/\D/g, ''); parcela.vl_pagrec = digits ? (parseInt(digits, 10) / 100).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '';" >
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 7px; padding-left: 0px;">
                                            <div class="form-group">
                                                <label style="font-weight: 900; text-align: center; ">
                                                    Situação </label>
                                                <span class=""
                                                    x-bind:class="() => {
                                                        if (parcela.situacao === 'QUITADO') {
                                                            return 'text-success form-control';
                                                        } else if (parcela.situacao === 'ABERTO') {
                                                            return 'text-danger form-control';
                                                        }
                                                    }"
                                                    style="font-weight: 600; background-color: #f1f3f5; text-align: center;"
                                                    x-text="parcela.situacao"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2"
                                            style="padding-right: 7px; padding-left: 0px; text-align: center;">
                                            <label> Ações</label><br>
                                            <div class="btn-group">
                                                <span>
                                                    <button type="button" style="  font-style: italic; color: #12AFCB; font-weight: 600;   background-color: #fbfbfb;"
                                                        x-on:click="submitUpdateParcela(Object.fromEntries(new FormData($event.target.closest('form')).entries()),parcela)"
                                                        class="btn btn-default">
                                                        <span>
                                                            <span aria-hidden="true"
                                                            class="glyphicon glyphicon-floppy-saved text-info "></span> Salvar
                                                        </span>
                                                    </button>
                                                    <button type="button" style="  font-style: italic;"
                                                        x-on:click="excluirParcela(parcela.cd_documento_boleto)"
                                                        class="btn btn-default">
                                                        <span aria-hidden="true"

                                                            class="glyphicon glyphicon-trash text-danger"></span>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <br>

                                    </div>
                                </form>
                                </div>
                            </template>

                        </div>
                    </template>

                </div>

                <div x-show="modalCompleto.situacao_conta=='A'" style="padding-left: 5px; text-align: center;">
                     <img src="{{ asset('assets/images/conta.png') }}"
                          style="width: 200px; height: auto; display: block; margin: 0 auto; margin-top: 60px;">

                            <spam style="font-style: italic; font-size: 15px; font-weight: 600">#Conta em Aberto - Aguardando Faturamento</spam>

                </div>
                <br><br>

            </div>

        </div>
    </div>

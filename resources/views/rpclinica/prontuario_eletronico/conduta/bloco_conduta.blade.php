<h3 class="prontuario-section-title" style=" padding-left: 25px;">Conduta</h3>

{{-- Solicitação de exames --}}
<div id="bloco-solicitacao-exames" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Solicitação de exames</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-solicitacao-exames')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-solicitacao-exames')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-solicitacao-exames')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div style="margin-left: 15px; margin-right: 15px;">
            <div class="row">
                <div class="col-md-8" style="position: relative;">
                    <label class="control-label">Exame</label>
                    <div class="input-group">
                        <input type="text" class="form-control" autocomplete="off"
                            x-model="solicitacaoExameBusca" @focus="solicitacaoExameAberto = true"
                            @input="solicitacaoExameAberto = true"
                            @click.outside="solicitacaoExameAberto = false" placeholder="Pesquisar exame">
                        <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                    </div>
                    <ul class="prontuario-antecedente-dropdown" x-show="solicitacaoExameAberto" style="display: none;">
                        <template x-for="item in solicitacaoExameFiltrados()" :key="item.id">
                            <li @click="selecionarSolicitacaoExame(item)" x-text="item.nm_exame"></li>
                        </template>
                        <template x-if="solicitacaoExameFiltrados().length <= 0">
                            <li class="text-muted" style="cursor: default;">Nenhum exame encontrado.</li>
                        </template>
                    </ul>
                </div>
                <div class="col-md-4" style="padding-top: 24px;">
                    <button type="button" class="btn btn-default btn-rounded" @click="abrirModalPacotesExames()">
                        <i class="fa fa-plus"></i> Usar pacote
                    </button>
                </div>
            </div>

            <template x-if="prontuario.solicitacaoExames.length <= 0">
                <p class="text-muted" style="margin-top: 15px;">Nenhum exame.</p>
            </template>

            <template x-if="prontuario.solicitacaoExames.length > 0">
                <div style="margin-top: 15px;">
                    <div class="row" style="align-items: center; margin-bottom: 10px;">
                        <div class="col-md-6">
                            <label class="control-label" style="margin-bottom: 0;  margin-top: 12px; font-weight: 900;">Exames avulsos</label>
                        </div>
                        <div class="col-md-6 text-right">
                            <label class="control-label" style="margin-bottom: 0; margin-right: 6px;">Impressão:</label>
                            <select class="form-control" style="display: inline-block; width: auto;"
                                x-model="solicitacaoExamesBulkPagina" @change="aplicarBulkPaginaSolicitacaoExames()">
                                <option value="">Selecionar</option>
                                @for ($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}">Página {{ $i }}</option>
                                @endfor
                            </select>
                            &nbsp;
                            <a href="javascript:void(0);" style="color: #d9534f;" @click="limparSolicitacaoExames()">Remover pacote</a>
                        </div>
                    </div>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Exame</th>
                                <th style="width: 150px;">Lateralidade</th>
                                <th>Comentário</th>
                                <th style="width: 110px;">Impressão</th>
                                <th style="width: 40px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="item in prontuario.solicitacaoExames" :key="item.id">
                                <tr>
                                    <td x-text="item.exame"></td>
                                    <td>
                                        <select class="form-control" x-model="item.lateralidade" @change="atualizarSolicitacaoExame(item)">
                                            <option value="">—</option>
                                            <option value="od">Olho Direito</option>
                                            <option value="oe">Olho Esquerdo</option>
                                            <option value="ambos">Ambos os Olhos</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" x-model="item.comentario"
                                            @input="salvarComentarioSolicitacaoExame(item)">
                                    </td>
                                    <td>
                                        <select class="form-control" x-model.number="item.pagina" @change="atualizarSolicitacaoExame(item)">
                                            @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}">Página {{ $i }}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="javascript:void(0);" title="Remover" @click="removerSolicitacaoExame(item.id)">
                                            <i class="fa fa-trash text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </template>

            <div class="form-group" style="margin-top: 15px;">
                <label class="control-label">Observação</label>
                <textarea class="form-control" rows="3" x-model="solicitacaoExamesObservacao"
                    @input="salvarObservacaoSolicitacaoExames()" placeholder="Observação"></textarea>
            </div>
        </div>
    </div>
</div>


{{-- Solicitação de tratamento --}}
<div id="bloco-solicitacao-tratamento" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Solicitação de tratamento</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-solicitacao-tratamento')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-solicitacao-tratamento')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-solicitacao-tratamento')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="storeTratamento" id="form-solicitacao-tratamento"
            style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group" style="margin-bottom: 5px;">
                        <label class="control-label" style="margin-bottom: 3px;">Tipo de tratamento</label>
                        <select class="form-control" x-model="tratamentoTipo">
                            <option value="">Selecionar</option>
                            <option value="injecao">Injeção</option>
                            <option value="laserterapia">Laserterapia</option>
                        </select>
                    </div>
                </div>

                <template x-if="tratamentoTipo === 'injecao'">
                    <div class="col-md-3">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Via</label>
                            <select class="form-control" x-model="tratamentoVia">
                                <option value="">Selecionar</option>
                                <option value="intravitrea">Intravítrea</option>
                                <option value="subconjuntival">Subconjuntival</option>
                                <option value="subtenoniana">Subtenoniana</option>
                                <option value="intracameral">Intracameral</option>
                                <option value="peribulbar">Peribulbar</option>
                                <option value="retrobulbar">Retrobulbar</option>
                                <option value="intralesional">Intralesional</option>
                                <option value="perilesional">Perilesional</option>
                                <option value="subcutanea">Subcutânea</option>
                                <option value="intramuscular">Intramuscular</option>
                            </select>
                        </div>
                    </div>
                </template>

                <template x-if="tratamentoTipo === 'laserterapia'">
                    <div class="col-md-3">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Tipo de laser</label>
                            <select class="form-control" x-model="tratamentoTipoLaser">
                                <option value="">Selecionar</option>
                                <option value="argonio">Argônio</option>
                                <option value="co2">CO2</option>
                                <option value="diodo">Diodo</option>
                                <option value="excimer">Excimer</option>
                                <option value="femtosegundo">Femtosegundo</option>
                                <option value="infravermelho">Infravermelho</option>
                                <option value="ndyag">Nd:YAG</option>
                            </select>
                        </div>
                    </div>
                </template>

                <template x-if="tratamentoTipo === 'injecao'">
                    <div class="col-md-3" style="position: relative;">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Fármaco</label>
                            <div class="input-group">
                                <input type="text" class="form-control" autocomplete="off"
                                    x-model="tratamentoFarmacoBusca" @focus="tratamentoFarmacoAberto = true"
                                    @input="tratamentoFarmacoAberto = true; tratamentoFarmacoId = null"
                                    @click.outside="tratamentoFarmacoAberto = false" placeholder="Pesquisar">
                                <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                            </div>
                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoFarmacoAberto" style="display: none;">
                                <template x-for="item in tratamentoFarmacosFiltrados()" :key="item.id">
                                    <li @click="selecionarTratamentoFarmaco(item)" x-text="item.medicine"></li>
                                </template>
                                <template x-if="tratamentoFarmacosFiltrados().length <= 0">
                                    <li class="text-muted" style="cursor: default;">Nenhum fármaco encontrado.</li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>

                <template x-if="tratamentoTipo === 'laserterapia'">
                    <div class="col-md-3" style="position: relative;">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Procedimento</label>
                            <div class="input-group">
                                <input type="text" class="form-control" autocomplete="off"
                                    x-model="tratamentoProcedimentoBusca" @focus="tratamentoProcedimentoAberto = true"
                                    @input="tratamentoProcedimentoAberto = true; tratamentoProcedimentoId = null"
                                    @click.outside="tratamentoProcedimentoAberto = false" placeholder="Pesquisar">
                                <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                            </div>
                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoProcedimentoAberto" style="display: none;">
                                <template x-for="item in tratamentoProcedimentosFiltrados()" :key="item.id">
                                    <li @click="selecionarTratamentoProcedimento(item)" x-text="item.medicine"></li>
                                </template>
                                <template x-if="tratamentoProcedimentosFiltrados().length <= 0">
                                    <li class="text-muted" style="cursor: default;">Nenhum procedimento encontrado.</li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>

                <template x-if="tratamentoTipo">
                    <div class="col-md-3" style="position: relative;">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Tratamento para</label>
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="tratamentoPara" @focus="tratamentoParaAberto = true"
                                @input="tratamentoParaAberto = true"
                                @click.outside="tratamentoParaAberto = false" placeholder="Selecionar ou digitar">
                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoParaAberto" style="display: none;">
                                <template x-for="item in tratamentoParasFiltradas()" :key="item">
                                    <li @click="selecionarTratamentoPara(item)" x-text="item"></li>
                                </template>
                                <template x-if="tratamentoParasFiltradas().length <= 0">
                                    <li class="text-muted" style="cursor: default;">Nenhum item encontrado.</li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>
            </div>

            <template x-if="tratamentoTipo">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Quantidade de sessões</label>
                            <select class="form-control" x-model.number="tratamentoQuantidadeSessoes">
                                @for ($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3" style="position: relative;">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Intervalo entre as sessões</label>
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="tratamentoIntervalo" @focus="tratamentoIntervaloAberto = true"
                                @input="tratamentoIntervaloAberto = true"
                                @click.outside="tratamentoIntervaloAberto = false" placeholder="Selecionar ou digitar">
                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoIntervaloAberto" style="display: none;">
                                <template x-for="item in tratamentoIntervalosFiltrados()" :key="item">
                                    <li @click="selecionarTratamentoIntervalo(item)" x-text="item"></li>
                                </template>
                                <template x-if="tratamentoIntervalosFiltrados().length <= 0">
                                    <li class="text-muted" style="cursor: default;">Nenhum item encontrado.</li>
                                </template>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group" style="margin-bottom: 5px;">
                            <label class="control-label" style="margin-bottom: 3px;">Lateralidade</label>
                            <select class="form-control" x-model="tratamentoLateralidade">
                                <option value="ambos">Ambos os olhos</option>
                                <option value="od">Olho direito</option>
                                <option value="oe">Olho esquerdo</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3" style="padding-top: 24px;">

                        <button type="submit" class="btn btn-sm"
                        style="width: 100%; background: #eefdf4; color: #237b6c; border: none; font-weight: bold;"  >
                        <i class="fa fa-plus"></i> Adicionar
                    </button>
                    </div>
                </div>
            </template>

            <label class="control-label" style="margin-top: 10px;">Solicitações adicionadas</label>

            <template x-if="prontuario.tratamentos.length <= 0">
                <p class="text-muted">Nenhum tratamento.</p>
            </template>

            <template x-for="tratamento in prontuario.tratamentos" :key="tratamento.id">
                <div style="border: 1px solid #eee; border-radius: 6px; padding: 15px; margin-bottom: 15px; background: #fbfbfb;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <div>
                            <strong x-text="tratamento.tipo_tratamento === 'injecao' ? 'Injeção' : 'Laserterapia'"></strong>
                            <template x-if="tratamento.tratamento_para">
                                <span class="text-muted" x-text="' · Tratamento para ' + tratamento.tratamento_para"></span>
                            </template>
                        </div>
                        @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                            'model' => 'tratamento.em_andamento',
                            'label' => 'Em andamento',
                            'onClick' => 'toggleEmAndamentoTratamento(tratamento)',
                        ])
                    </div>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 70px;" x-text="tratamento.tipo_tratamento === 'injecao' ? 'Dose' : 'Sessão'"></th>
                                <th x-text="tratamento.tipo_tratamento === 'injecao' ? 'Via' : 'Tipo'"></th>
                                <th x-text="tratamento.tipo_tratamento === 'injecao' ? 'Fármaco' : 'Procedimento'"></th>
                                <th style="width: 140px;">Lateral.</th>
                                <th style="width: 180px;">Intervalos</th>
                                <th style="width: 120px;">Situação</th>
                                <th style="width: 70px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(dose, index) in tratamento.doses" :key="dose.id">
                                <tr>
                                    <td x-text="index + 1"></td>

                                    <template x-if="!tratamentoDoseEmEdicao(tratamento, dose)">
                                        <td x-text="tratamento.tipo_tratamento === 'injecao' ? dose.via : dose.tipo_laser"></td>
                                    </template>
                                    <template x-if="tratamentoDoseEmEdicao(tratamento, dose) && tratamento.tipo_tratamento === 'injecao'">
                                        <td>
                                            <select class="form-control" x-model="tratamentoDoseEditVia">
                                                <option value="">Selecionar</option>
                                                <option value="intravitrea">Intravítrea</option>
                                                <option value="subconjuntival">Subconjuntival</option>
                                                <option value="subtenoniana">Subtenoniana</option>
                                                <option value="intracameral">Intracameral</option>
                                                <option value="peribulbar">Peribulbar</option>
                                                <option value="retrobulbar">Retrobulbar</option>
                                                <option value="intralesional">Intralesional</option>
                                                <option value="perilesional">Perilesional</option>
                                                <option value="subcutanea">Subcutânea</option>
                                                <option value="intramuscular">Intramuscular</option>
                                            </select>
                                        </td>
                                    </template>
                                    <template x-if="tratamentoDoseEmEdicao(tratamento, dose) && tratamento.tipo_tratamento === 'laserterapia'">
                                        <td>
                                            <select class="form-control" x-model="tratamentoDoseEditTipoLaser">
                                                <option value="">Selecionar</option>
                                                <option value="argonio">Argônio</option>
                                                <option value="co2">CO2</option>
                                                <option value="diodo">Diodo</option>
                                                <option value="excimer">Excimer</option>
                                                <option value="femtosegundo">Femtosegundo</option>
                                                <option value="infravermelho">Infravermelho</option>
                                                <option value="ndyag">Nd:YAG</option>
                                            </select>
                                        </td>
                                    </template>

                                    <template x-if="!tratamentoDoseEmEdicao(tratamento, dose)">
                                        <td x-text="tratamento.tipo_tratamento === 'injecao' ? dose.farmaco : dose.procedimento"></td>
                                    </template>
                                    <template x-if="tratamentoDoseEmEdicao(tratamento, dose) && tratamento.tipo_tratamento === 'injecao'">
                                        <td style="position: relative;">
                                            <input type="text" class="form-control" autocomplete="off"
                                                x-model="tratamentoDoseEditFarmacoBusca" @focus="tratamentoDoseEditFarmacoAberto = true"
                                                @input="tratamentoDoseEditFarmacoAberto = true; tratamentoDoseEditFarmacoId = null"
                                                @click.outside="tratamentoDoseEditFarmacoAberto = false">
                                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoDoseEditFarmacoAberto" style="display: none;">
                                                <template x-for="item in tratamentoDoseEditFarmacosFiltrados()" :key="item.id">
                                                    <li @click="selecionarTratamentoDoseEditFarmaco(item)" x-text="item.medicine"></li>
                                                </template>
                                            </ul>
                                        </td>
                                    </template>
                                    <template x-if="tratamentoDoseEmEdicao(tratamento, dose) && tratamento.tipo_tratamento === 'laserterapia'">
                                        <td style="position: relative;">
                                            <input type="text" class="form-control" autocomplete="off"
                                                x-model="tratamentoDoseEditProcedimentoBusca" @focus="tratamentoDoseEditProcedimentoAberto = true"
                                                @input="tratamentoDoseEditProcedimentoAberto = true; tratamentoDoseEditProcedimentoId = null"
                                                @click.outside="tratamentoDoseEditProcedimentoAberto = false">
                                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoDoseEditProcedimentoAberto" style="display: none;">
                                                <template x-for="item in tratamentoDoseEditProcedimentosFiltrados()" :key="item.id">
                                                    <li @click="selecionarTratamentoDoseEditProcedimento(item)" x-text="item.medicine"></li>
                                                </template>
                                            </ul>
                                        </td>
                                    </template>

                                    <template x-if="!tratamentoDoseEmEdicao(tratamento, dose)">
                                        <td x-text="(dose.lateralidade=='od') ? 'Olho direito' : (dose.lateralidade=='oe') ? 'Olho esquerdo' : 'Ambos os olhos'"></td>
                                    </template>
                                    <template x-if="tratamentoDoseEmEdicao(tratamento, dose)">
                                        <td>
                                            <select class="form-control" x-model="tratamentoDoseEditLateralidade">
                                                <option value="ambos">Ambos os olhos</option>
                                                <option value="od">Olho direito</option>
                                                <option value="oe">Olho esquerdo</option>
                                            </select>
                                        </td>
                                    </template>

                                    <td x-text="tratamentoDoseLabelIntervalo(tratamento, index)"></td>

                                    <template x-if="!tratamentoDoseEmEdicao(tratamento, dose)">
                                        <td>
                                            <span :style="dose.situacao === 'realizada' ? 'color:#1b9c87;font-weight:600;' : 'color:#6c7a89;'"
                                                x-text="dose.situacao === 'realizada' ? 'Realizada' : 'Pendente'"></span>
                                        </td>
                                    </template>
                                    <template x-if="tratamentoDoseEmEdicao(tratamento, dose)">
                                        <td>
                                            <select class="form-control" x-model="tratamentoDoseEditSituacao">
                                                <option value="pendente">Pendente</option>
                                                <option value="realizada">Realizada</option>
                                            </select>
                                        </td>
                                    </template>

                                    <td style="text-align: center; white-space: nowrap;">
                                        <template x-if="!tratamentoDoseEmEdicao(tratamento, dose)">
                                            <span>
                                                <a href="javascript:void(0);" title="Editar" @click="iniciarEdicaoDoseTratamento(tratamento, dose)">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="javascript:void(0);" title="Remover" @click="removerDoseTratamento(dose.id)">
                                                    <i class="fa fa-trash text-danger"></i>
                                                </a>
                                            </span>
                                        </template>
                                        <template x-if="tratamentoDoseEmEdicao(tratamento, dose)">
                                            <span>
                                                <a href="javascript:void(0);" title="Salvar" @click="confirmarDoseTratamento(tratamento)">
                                                    <i class="fa fa-check text-success"></i>
                                                </a>
                                                <a href="javascript:void(0);" title="Cancelar" @click="cancelarEdicaoDoseTratamento()">
                                                    <i class="fa fa-times"></i>
                                                </a>
                                            </span>
                                        </template>
                                    </td>
                                </tr>
                            </template>

                            <template x-if="tratamentoNovaDoseEmEdicao(tratamento)">
                                <tr>
                                    <td x-text="(tratamento.doses ? tratamento.doses.length : 0) + 1"></td>

                                    <template x-if="tratamento.tipo_tratamento === 'injecao'">
                                        <td>
                                            <select class="form-control" x-model="tratamentoDoseEditVia">
                                                <option value="">Selecionar</option>
                                                <option value="intravitrea">Intravítrea</option>
                                                <option value="subconjuntival">Subconjuntival</option>
                                                <option value="subtenoniana">Subtenoniana</option>
                                                <option value="intracameral">Intracameral</option>
                                                <option value="peribulbar">Peribulbar</option>
                                                <option value="retrobulbar">Retrobulbar</option>
                                                <option value="intralesional">Intralesional</option>
                                                <option value="perilesional">Perilesional</option>
                                                <option value="subcutanea">Subcutânea</option>
                                                <option value="intramuscular">Intramuscular</option>
                                            </select>
                                        </td>
                                    </template>
                                    <template x-if="tratamento.tipo_tratamento === 'laserterapia'">
                                        <td>
                                            <select class="form-control" x-model="tratamentoDoseEditTipoLaser">
                                                <option value="">Selecionar</option>
                                                <option value="argonio">Argônio</option>
                                                <option value="co2">CO2</option>
                                                <option value="diodo">Diodo</option>
                                                <option value="excimer">Excimer</option>
                                                <option value="femtosegundo">Femtosegundo</option>
                                                <option value="infravermelho">Infravermelho</option>
                                                <option value="ndyag">Nd:YAG</option>
                                            </select>
                                        </td>
                                    </template>

                                    <template x-if="tratamento.tipo_tratamento === 'injecao'">
                                        <td style="position: relative;">
                                            <input type="text" class="form-control" autocomplete="off"
                                                x-model="tratamentoDoseEditFarmacoBusca" @focus="tratamentoDoseEditFarmacoAberto = true"
                                                @input="tratamentoDoseEditFarmacoAberto = true; tratamentoDoseEditFarmacoId = null"
                                                @click.outside="tratamentoDoseEditFarmacoAberto = false">
                                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoDoseEditFarmacoAberto" style="display: none;">
                                                <template x-for="item in tratamentoDoseEditFarmacosFiltrados()" :key="item.id">
                                                    <li @click="selecionarTratamentoDoseEditFarmaco(item)" x-text="item.medicine"></li>
                                                </template>
                                            </ul>
                                        </td>
                                    </template>
                                    <template x-if="tratamento.tipo_tratamento === 'laserterapia'">
                                        <td style="position: relative;">
                                            <input type="text" class="form-control" autocomplete="off"
                                                x-model="tratamentoDoseEditProcedimentoBusca" @focus="tratamentoDoseEditProcedimentoAberto = true"
                                                @input="tratamentoDoseEditProcedimentoAberto = true; tratamentoDoseEditProcedimentoId = null"
                                                @click.outside="tratamentoDoseEditProcedimentoAberto = false">
                                            <ul class="prontuario-antecedente-dropdown" x-show="tratamentoDoseEditProcedimentoAberto" style="display: none;">
                                                <template x-for="item in tratamentoDoseEditProcedimentosFiltrados()" :key="item.id">
                                                    <li @click="selecionarTratamentoDoseEditProcedimento(item)" x-text="item.medicine"></li>
                                                </template>
                                            </ul>
                                        </td>
                                    </template>

                                    <td>
                                        <select class="form-control" x-model="tratamentoDoseEditLateralidade">
                                            <option value="ambos">Ambos os olhos</option>
                                            <option value="od">Olho direito</option>
                                            <option value="oe">Olho esquerdo</option>
                                        </select>
                                    </td>

                                    <td x-text="tratamentoDoseLabelIntervalo(tratamento, tratamento.doses ? tratamento.doses.length : 0)"></td>

                                    <td>
                                        <select class="form-control" x-model="tratamentoDoseEditSituacao">
                                            <option value="pendente">Pendente</option>
                                            <option value="realizada">Realizada</option>
                                        </select>
                                    </td>

                                    <td style="text-align: center; white-space: nowrap;">
                                        <a href="javascript:void(0);" title="Salvar" @click="confirmarDoseTratamento(tratamento)">
                                            <i class="fa fa-check text-success"></i>
                                        </a>
                                        <a href="javascript:void(0);" title="Cancelar" @click="cancelarEdicaoDoseTratamento()">
                                            <i class="fa fa-times"></i>
                                        </a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    <template x-if="!tratamentoNovaDoseEmEdicao(tratamento)">
                        <button type="button" style="padding: 3px;padding-left: 7px;padding-right: 7px;" class="btn btn-default btn-xs" @click="iniciarNovaDoseTratamento(tratamento)">
                            <i class="fa fa-plus"></i> <span x-text="tratamento.tipo_tratamento === 'injecao' ? 'Adicionar dose' : 'Adicionar sessão'"></span>
                        </button>
                    </template>

                    <div class="row" style="margin-top: 15px;">
                        <div class="col-md-8">
                            <label class="control-label" style="margin-bottom: 5px;">Outras informações <span class="text-muted">(opcional)</span></label>
                            <div style="display: flex; gap: 8px;">
                                <select class="form-control" x-model="tratamento._templateSelecionadoId" @change="selecionarTemplateTratamento(tratamento)">
                                    <option value="">Selecionar modelo</option>
                                    <template x-for="item in tabelas.templatesTratamento" :key="item.id">
                                        <option :value="item.id" x-text="item.nome"></option>
                                    </template>
                                </select>
                                <button type="button" class="btn btn-default" style="white-space: nowrap;" @click="abrirModalCriarTemplateTratamento(tratamento)">
                                    <i class="fa fa-plus"></i> Criar modelo
                                </button>
                            </div>
                            <textarea class="form-control" rows="3" style="margin-top: 8px;"
                                x-model="tratamento.outras_informacoes" @input="salvarOutrasInformacoesTratamento(tratamento)"
                                placeholder="Digite outras informações sobre o tratamento..."></textarea>
                        </div>
                    </div>

                    <div style="text-align: right; margin-top: 10px;">

                        <a href="javascript:void(0);" style="color: #d9534f; font-weight: bold;" @click="deleteTratamento(tratamento.id)">Excluir tratamento</a>
                    </div>
                </div>
            </template>
        </form>
    </div>
</div>


{{-- APA — Avaliação pré-anestésica --}}
<div id="bloco-apa" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">APA — Avaliação pré-anestésica</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-apa')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-apa')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-apa')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-apa"
            style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <template x-if="prontuario.apa.length <= 0">
                <p class="text-muted">Nenhum item.</p>
            </template>

            <template x-if="prontuario.apa.length > 0">
                <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
                    <template x-for="item in prontuario.apa" :key="item.id">
                        <span style="background: #eaf2ff; background-color: #f3f9f8; font-weight: 900; border: 1px solid #b7e4d8; color: #1b9c87;   border-radius: 20px; padding: 6px 12px; display: inline-flex; align-items: center; gap: 8px;">
                            <span x-text="item.exame"></span>
                            <a href="javascript:void(0);" style="color: #1b9c87;" @click="removerApa(item.id)">×</a>
                        </span>
                    </template>
                </div>
            </template>

            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 15px;">
                <template x-for="nome in apaQuickFiltrados()" :key="nome">
                    <button type="button" class="btn btn-default btn-rounded btn-sm" @click="adicionarApa(null, nome)">
                        <i class="fa fa-plus"></i> <span x-text="nome"></span>
                    </button>
                </template>
            </div>

            <div class="row">
                <div class="col-md-10" style="position: relative;">
                    <input type="text" class="form-control" autocomplete="off"
                        x-model="apaBusca" @focus="apaAberto = true"
                        @input="apaAberto = true"
                        @click.outside="apaAberto = false"
                        @keydown.enter.prevent="adicionarApaPersonalizado()"
                        placeholder="Adicionar personalizado">
                    <ul class="prontuario-antecedente-dropdown" x-show="apaAberto && apaBusca" style="display: none;">
                        <template x-for="item in apaExamesFiltrados()" :key="item.id">
                            <li @click="selecionarApaExame(item)" x-text="item.nm_exame"></li>
                        </template>
                        <template x-if="apaExamesFiltrados().length <= 0">
                            <li class="text-muted" style="cursor: default;">Nenhum exame encontrado.</li>
                        </template>
                    </ul>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-default" style="width: 100%;" @click="adicionarApaPersonalizado()">
                        Adicionar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


{{-- Solicitação de cirurgia --}}
<div id="bloco-solicitacao-cirurgia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Solicitação de cirurgia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-solicitacao-cirurgia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-solicitacao-cirurgia')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-solicitacao-cirurgia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="storeSolicitacaoCirurgia" id="form-solicitacao-cirurgia" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-md-8" style="padding-right: 0;">
                        <div class="form-group" style="position: relative;">
                            <label class="control-label">Cirurgia</label>
                            <div class="input-group">
                                <input type="text" class="form-control" autocomplete="off"
                                    x-model="solicitacaoCirurgiaBusca" @focus="solicitacaoCirurgiaAberto = true"
                                    @input="solicitacaoCirurgiaAberto = true; solicitacaoCirurgiaId = null"
                                    @click.outside="solicitacaoCirurgiaAberto = false" placeholder="Pesquisar">
                                <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                            </div>

                            <ul class="prontuario-antecedente-dropdown" x-show="solicitacaoCirurgiaAberto" style="display: none;">
                                <template x-if="!solicitacaoCirurgiaExiste()">
                                    <li class="prontuario-antecedente-add" @click="adicionarNovaSolicitacaoCirurgia()">
                                        <i class="fa fa-plus"></i> Adicionar "<span x-text="solicitacaoCirurgiaBusca"></span>"
                                    </li>
                                </template>
                                <template x-for="item in solicitacaoCirurgiaFiltradas()" :key="item.id">
                                    <li @click="selecionarSolicitacaoCirurgia(item)" x-text="item.descricao"></li>
                                </template>
                            </ul>
                        </div>
                </div>
                <div class="col-md-4" >
                    <div class="form-group">
                        <label class="control-label">Lateralidade</label>
                        <select class="form-control" x-model="solicitacaoCirurgiaLateralidade">
                            <option value="ambos">Ambos os olhos</option>
                            <option value="od">Olho direito</option>
                            <option value="oe">Olho esquerdo</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label">Comentário</label>
                <textarea class="summernote-prontuario" name="solicitacao_cirurgia_comentario" data-placeholder="Digite o conteúdo..."></textarea>
            </div>

            <button type="submit" class="btn btn-success btn-rounded" style="  ">
              <i class="fa fa-plus"></i> <span x-text="solicitacaoCirurgiaEditId ? 'Salvar' : 'Adicionar'"></span>
            </button>

            <template x-if="prontuario.solicitacaoCirurgia.length <= 0">
                <p class="text-muted" style="margin-top: 15px;">Nenhum item.</p>
            </template>

            <template x-if="prontuario.solicitacaoCirurgia.length > 0">
                <div style="margin-top: 15px;">
                    <label class="control-label">Adicionados
                        <span class="badge" style="background: #eefdf4; color: #027b70; font-weight: 900;" x-text="prontuario.solicitacaoCirurgia.length"></span>
                    </label>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <template x-for="item in prontuario.solicitacaoCirurgia" :key="item.id">
                            <div style="border: 1px solid #dff1e6; border-radius: 20px; padding: 6px 14px; display: flex; align-items: center; gap: 10px; background: #fafafa;">
                                <span>
                                    <strong x-text="item.cirurgia"></strong>
                                    <span class="text-muted"
                                        x-text="' · ' + ((item.lateralidade=='od') ? 'Olho direito' : (item.lateralidade=='oe') ? 'Olho esquerdo' : 'Ambos os olhos')"></span>
                                </span>
                                <select x-model.number="item.pagina" @change="atualizarPaginaSolicitacaoCirurgia(item)"
                                    style="border: none; background: transparent; color: #6b7280;">
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}">Página {{ $i }}</option>
                                    @endfor
                                </select>
                                <a href="javascript:void(0);" title="Comentário" @click="toggleComentarioSolicitacaoCirurgia(item.id)">
                                    <i class="fa fa-comment-o"></i>
                                </a>
                                <a href="javascript:void(0);" title="Editar" @click="editarSolicitacaoCirurgia(item)">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <a href="javascript:void(0);" title="Remover" @click="deleteSolicitacaoCirurgia(item.id)">
                                    <i class="fa fa-times"></i>
                                </a>
                            </div>
                        </template>
                    </div>
                    <template x-for="item in prontuario.solicitacaoCirurgia" :key="'comentario-' + item.id">
                        <div x-show="solicitacaoCirurgiaComentarioAbertoId == item.id"
                            style="border: 1px solid #eee; border-radius: 6px; padding: 10px 12px; margin-top: 8px;">
                            <template x-if="!(item.comentario || '').replace(/<[^>]*>/g, '').trim()">
                                <span class="text-muted">Sem comentário.</span>
                            </template>
                            <div x-html="item.comentario"></div>
                        </div>
                    </template>
                </div>
            </template>
        </form>
    </div>
</div>


{{-- Encaminhamento --}}
<div id="bloco-encaminhamento" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Encaminhamento</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-encaminhamento')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-encaminhamento')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-encaminhamento')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="storeEncaminhamento" id="form-encaminhamento"
            style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <div class="row">
                <div class="col-md-8" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Especialidade / especialista</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="encaminhamentoBusca" @focus="encaminhamentoAberto = true"
                                @input="encaminhamentoAberto = true; encaminhamentoId = null"
                                @click.outside="encaminhamentoAberto = false" placeholder="Pesquisar">
                            <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="encaminhamentoAberto" style="display: none;">
                            <template x-if="!encaminhamentoExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarNovoEncaminhamento()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="encaminhamentoBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in encaminhamentoFiltrados()" :key="item.id">
                                <li @click="selecionarEncaminhamento(item)" x-text="item.nome"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label">Data</label>
                        <input type="date" class="form-control" x-model="encaminhamentoData">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label">Comentário</label>
                <textarea class="summernote-prontuario" name="encaminhamento_comentario" data-placeholder="Digite o conteúdo..."></textarea>
            </div>

            <button type="submit" class="btn btn-success btn-rounded" style="  ">
              <i class="fa fa-plus"></i> <span x-text="encaminhamentoEditId ? 'Atualizar' : 'Adicionar'"></span>
            </button>
            <template x-if="encaminhamentoEditId">
                <a href="javascript:void(0);" class="btn btn-default btn-rounded" @click="limparFormEncaminhamento()">Cancelar</a>
            </template>

            <template x-if="prontuario.encaminhamento.length <= 0">
                <div class="text-muted" style="margin-top: 15px; border: 1px dashed #ddd; border-radius: 6px; padding: 15px; text-align: center;">
                    <div><strong>Nenhum item adicionado</strong></div>
                    <div>Preencha o formulário acima e clique em Adicionar.</div>
                </div>
            </template>

            <template x-if="prontuario.encaminhamento.length > 0">
                <div style="margin-top: 15px;">
                    <label class="control-label">Adicionados
                        <span class="badge" style="background: #eefdf4; color: #027b70; font-weight: 900;" x-text="prontuario.encaminhamento.length"></span>
                    </label>
                    <template x-for="(item, index) in prontuario.encaminhamento" :key="item.id">
                        <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px 14px; margin-top: 8px;
                          border: 1px solid #eee;  border-radius: 6px;  padding: 10px 70px 10px 12px;  margin-bottom: 10px;"
                            :style="encaminhamentoEditId == item.id ? 'border-color: #4f8ef7; background: #f7faff;' : 'background: #fbfbfb;'">
                            <div style="display: flex; align-items: flex-start; gap: 10px; border: 1px solid #eee;  border-radius: 6px;  padding: 10px 70px 10px 12px;  margin-bottom: 10px; ">
                                <span style="flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: #eee; color: #555; display: flex; align-items: center; justify-content: center; font-size: 12px;" x-text="index + 1"></span>
                                <div style="flex: 1; min-width: 0;">
                                    <template x-if="encaminhamentoEditId == item.id">
                                        <span class="label label-info" style="margin-bottom: 4px; display: inline-block;">Editando no formulário acima</span>
                                    </template>
                                    <div>
                                        <strong x-text="item.especialista"></strong>
                                        <template x-if="item.data">
                                            <span class="text-muted" x-text="' · ' + formatarData(item.data)"></span>
                                        </template>
                                    </div>
                                    <div class="text-muted" x-text="encaminhamentoComentarioPreview(item)"></div>
                                </div>
                                <div style="flex-shrink: 0; display: flex; align-items: center; gap: 10px;">
                                    <span class="text-muted">Impressão</span>
                                    <select x-model.number="item.pagina" @change="atualizarPaginaEncaminhamento(item)"
                                        style="border: 1px solid #ddd; border-radius: 4px;">
                                        @for ($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}">Página {{ $i }}</option>
                                        @endfor
                                    </select>
                                    <template x-if="encaminhamentoEditId != item.id">
                                        <a href="javascript:void(0);" title="Editar" @click="editarEncaminhamento(item)">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                    </template>
                                    <a href="javascript:void(0);" title="Remover" @click="deleteEncaminhamento(item.id)">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </form><br>
    </div>
</div>


{{-- Prescrição medicamentosa --}}
<div id="bloco-prescricao-medicamentosa" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Prescrição medicamentosa</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-prescricao-medicamentosa')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-prescricao-medicamentosa')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-prescricao-medicamentosa')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-prescricao-medicamentosa"
            style="margin-left: 15px; margin-right: 15px;" x-on:submit.prevent>
            @csrf

            <div class="form-group" style="display: flex; align-items: flex-start; gap: 8px; flex-wrap: wrap;">
              <div style="position: relative; flex: 1 1 300px; min-width: 0;">
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                    <input type="text" class="form-control" autocomplete="off"
                        x-model="prescricaoBusca" @focus="prescricaoAberto = true"
                        @input="buscarMedicamentoDigitado()"
                        @click.outside="prescricaoAberto = false"
                        placeholder="Adicionar medicamento: busque por molécula ou marca">
                </div>

                <ul class="prontuario-antecedente-dropdown" x-show="prescricaoAberto && prescricaoBusca.trim().length >= 3" style="display: none; max-height: 350px; overflow-y: auto;">
                    <template x-if="prescricaoBuscando">
                        <li class="text-muted" style="cursor: default;">Buscando...</li>
                    </template>
                    <template x-if="!prescricaoBuscando && prescricaoGrupos.length <= 0">
                        <li class="text-muted" style="cursor: default;">Nenhum medicamento encontrado.</li>
                    </template>
                    <template x-if="!prescricaoBuscando && prescricaoGrupos.length <= 0">
                        <li @click="adicionarPrescricaoLivre()">
                            <i class="fa fa-plus"></i> Adicionar "<span x-text="prescricaoBusca"></span>" (campo livre)
                        </li>
                    </template>
                    <template x-for="grupo in prescricaoGrupos" :key="grupo.substancia">
                        <div>
                            <li class="text-muted" style="cursor: default; font-size: 11px; text-transform: uppercase; background: #f7f7f7;">
                                <span x-text="grupo.substancia"></span>
                                <span x-show="grupo.classe_terapeutica"> · <span x-text="grupo.classe_terapeutica"></span></span>
                                <span x-text="' · ' + grupo.total_apresentacoes + ' apresentação(ões)'"></span>
                            </li>
                            <li @click="adicionarPrescricaoMolecula(grupo)">
                                <i class="fa fa-plus"></i> Prescrever pelo nome da molécula
                                <div class="text-muted" style="font-size: 12px;">Sem marca · <span x-text="grupo.substancia"></span></div>
                            </li>
                            <template x-for="item in grupo.itens" :key="item.id">
                                <li @click="adicionarPrescricaoItem(item)">
                                    <strong x-text="item.titulo"></strong>
                                    <span class="text-muted" x-text="' · ' + item.forma"></span>
                                    <div class="text-muted" style="font-size: 12px;" x-text="prescricaoCapitalizar(item.produto) + (item.embalagem ? ' · ' + item.embalagem : '')"></div>
                                </li>
                            </template>
                        </div>
                    </template>
                </ul>
              </div>


              <button type="button" class="btn btn-default" style="white-space: nowrap;" title="Protocolos" @click="abrirModalCarregarProtocolos()">
                  <i class="fa fa-book"></i> Protocolos
              </button>
            </div>

            <template x-if="prontuario.prescricoes.length <= 0">
                <p class="text-muted">Nenhum medicamento prescrito. Busque acima para adicionar.</p>
            </template>

            <template x-if="prontuario.prescricoes.length > 0">
                <div>
                    <template x-for="item in prontuario.prescricoes" :key="item.id">
                        <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px 14px; margin-bottom: 10px; background-color: #fafafa;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px 14px;">
                                <label style="font-weight: normal; margin-bottom: 0; white-space: nowrap;">
                                    <input type="checkbox" class="switchery prontuario-checkbox" x-model="item.antimicrobiano" @change="atualizarPrescricao(item)"> Antimicrobiano
                                </label>
                                <label style="font-weight: normal; margin-bottom: 0; white-space: nowrap;">
                                    <input type="checkbox" class="switchery prontuario-checkbox" x-model="item.controle_especial" @change="atualizarPrescricao(item)"> Controle especial
                                </label>

                                <a href="javascript:void(0);" title="Editar nome do medicamento" @click="togglePrescricaoEdicaoTitulo(item)">
                                    <i class="fa" :class="item._editandoTitulo ? 'fa-check text-success' : 'fa-pencil text-info'"></i>
                                </a>
                                <a href="javascript:void(0);" title="Remover" @click="deletePrescricao(item.id)">
                                    <i class="fa fa-trash text-danger"></i>
                                </a>
                            </div>
                            <div>
                                <template x-if="!item._editandoTitulo">
                                    <strong x-text="item.titulo"></strong>
                                </template>
                                <template x-if="item._editandoTitulo">
                                    <input type="text" class="form-control" style="display: inline-block; width: auto; max-width: 100%;"
                                        x-model="item.titulo" @keydown.enter="togglePrescricaoEdicaoTitulo(item)">
                                </template>
                                <span class="text-muted" x-show="item.titulo" ></span><br>
                                <span class="text-muted"
                                    x-text=" [ prescricaoCapitalizar(item.laboratorio), item.forma, item.embalagem].filter(Boolean).join(' · ')"></span>
                            </div>

                            <template x-if="!item.oftalmologico && item.via == 'Ocular'">
                                <div class="row" style="margin-top: 10px;">
                                    <div class="col-md-6">
                                        <label class="control-label" style="display: block; margin-bottom: 0px;">Olho</label>
                                        <template x-if="item.via == 'Ocular'">
                                            <div class="btn-group" role="group" style="vertical-align: middle;">
                                                <button type="button" class="btn btn-default btn-sm"
                                                    :class="item.olho == 'od' ? 'btn-success' : ''"
                                                    @click="item.olho = 'od'; atualizarPrescricao(item)">OD</button>
                                                <button type="button" class="btn btn-default btn-sm"
                                                    :class="item.olho == 'oe' ? 'btn-success' : ''"
                                                    @click="item.olho = 'oe'; atualizarPrescricao(item)">OE</button>
                                                <button type="button" class="btn btn-default btn-sm"
                                                    :class="item.olho == 'ao' ? 'btn-success' : ''"
                                                    @click="item.olho = 'ao'; atualizarPrescricao(item)">AO</button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div class="row" style="margin-top: 10px;">
                                <div class="col-md-2">
                                    <template x-if="item.oftalmologico">
                                        <div>
                                            <label class="control-label" style="display: block;">Olho</label>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-default"
                                                    :class="item.olho == 'ao' ? 'btn-primary' : ''"
                                                    @click="item.olho = 'ao'; atualizarPrescricao(item)">AO</button>
                                                <button type="button" class="btn btn-default"
                                                    :class="item.olho == 'od' ? 'btn-primary' : ''"
                                                    @click="item.olho = 'od'; atualizarPrescricao(item)">OD</button>
                                                <button type="button" class="btn btn-default"
                                                    :class="item.olho == 'oe' ? 'btn-primary' : ''"
                                                    @click="item.olho = 'oe'; atualizarPrescricao(item)">OE</button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!item.oftalmologico">
                                        <div class="form-group" style="margin-bottom: 0;">
                                            <label class="control-label" style="margin-bottom: 0px;">Via</label>
                                            <select class="form-control" x-model="item.via"
                                                @change="item.informar_olho = (item.via == 'Ocular'); if (item.via != 'Ocular') { item.olho = null; } atualizarPrescricao(item)">
                                                <option value="">Selecionar</option>
                                                <template x-for="via in prescricaoViasFixas" :key="via">
                                                    <option :value="via" x-text="via" :selected="via == item.via"></option>
                                                </template>
                                            </select>
                                        </div>
                                    </template>
                                </div>

                                <div class="col-md-2" style="position: relative;">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="control-label" style="margin-bottom: 0px;">Dose</label>
                                        <input type="text" class="form-control" autocomplete="off"
                                            x-model="item.dose" @focus="item._doseAberto = true"
                                            @input="item._doseAberto = true; salvarPrescricaoCampoDebounced(item)"
                                            @click.outside="item._doseAberto = false">
                                    </div>
                                    <ul class="prontuario-antecedente-dropdown" x-show="item._doseAberto && prescricaoDoseSugestoes(item).length > 0" style="display: none;">
                                        <template x-for="sug in prescricaoDoseSugestoes(item)" :key="sug">
                                            <li @click="selecionarPrescricaoDose(item, sug)" x-text="sug"></li>
                                        </template>
                                    </ul>
                                </div>

                                <div class="col-md-3" style="position: relative;">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="control-label" style="margin-bottom: 0px;">Frequência</label>
                                        <input type="text" class="form-control" autocomplete="off"
                                            x-model="item.frequencia" @focus="item._freqAberto = true"
                                            @input="item._freqAberto = true; salvarPrescricaoCampoDebounced(item)"
                                            @click.outside="item._freqAberto = false" placeholder="Descrever">
                                    </div>
                                    <ul class="prontuario-antecedente-dropdown" x-show="item._freqAberto" style="display: none;">
                                        <template x-for="sug in prescricaoFrequenciasFiltradas(item)" :key="sug">
                                            <li @click="selecionarPrescricaoFrequencia(item, sug)" x-text="sug"></li>
                                        </template>
                                        <template x-if="prescricaoFrequenciasFiltradas(item).length <= 0">
                                            <li class="text-muted" style="cursor: default;">Nenhuma opção encontrada.</li>
                                        </template>
                                    </ul>
                                </div>

                                <div class="col-md-3" style="position: relative;">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="control-label" style="margin-bottom: 0px;">Duração</label>
                                        <input type="text" class="form-control" autocomplete="off"
                                            x-model="item.duracao" @focus="item._duracaoAberto = true"
                                            @input="item._duracaoAberto = true; salvarPrescricaoCampoDebounced(item)"
                                            @click.outside="item._duracaoAberto = false" placeholder="Descrever">
                                    </div>
                                    <ul class="prontuario-antecedente-dropdown" x-show="item._duracaoAberto" style="display: none;">
                                        <template x-for="sug in prescricaoDuracoesFiltradas(item)" :key="sug">
                                            <li @click="selecionarPrescricaoDuracao(item, sug)" x-text="sug"></li>
                                        </template>
                                        <template x-if="prescricaoDuracoesFiltradas(item).length <= 0">
                                            <li class="text-muted" style="cursor: default;">Nenhuma opção encontrada.</li>
                                        </template>
                                    </ul>
                                </div>

                                <div class="col-md-2" style="position: relative;">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="control-label" style="margin-bottom: 0px;">Quantidade</label>
                                        <input type="text" class="form-control" autocomplete="off"
                                            x-model="item.quantidade" @focus="item._qtdAberto = true"
                                            @input="item._qtdAberto = true; salvarPrescricaoCampoDebounced(item)"
                                            @click.outside="item._qtdAberto = false" placeholder="Selecionar">
                                    </div>
                                    <ul class="prontuario-antecedente-dropdown" x-show="item._qtdAberto && prescricaoQuantidadeSugestoes(item).length > 0" style="display: none;">
                                        <template x-for="sug in prescricaoQuantidadeSugestoes(item)" :key="sug">
                                            <li @click="selecionarPrescricaoQuantidade(item, sug)" x-text="sug"></li>
                                        </template>
                                    </ul>
                                </div>
                            </div>

                            <div class="form-group" style="margin-top: 10px; margin-bottom: 0;">
                                <label class="control-label" style="margin-bottom: 0px;">Orientação ao paciente <span class="text-muted">(opcional)</span></label>
                                <textarea class="form-control" rows="2"
                                    x-model="item.orientacao_paciente"
                                    @input="salvarPrescricaoCampoDebounced(item)"
                                    placeholder="Orientações para o paciente"></textarea>
                            </div>
                        </div>
                    </template>

                    <div style="border-top: 1px solid #eee; padding-top: 12px; margin-top: 4px; display: flex; justify-content: flex-end;">
                        <button type="button" class="btn btn-default" @click="abrirModalSalvarProtocolo()">
                            <i class="fa fa-book"></i> Salvar em meus protocolos
                        </button>
                    </div>
                </div>
            </template>
        </form><br>
    </div>
</div>


{{-- Óculos --}}
<div id="bloco-receita-oculos" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Óculos</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-receita-oculos')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-receita-oculos')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-receita-oculos')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-receita-oculos" x-on:submit.prevent>
            @csrf

            <style>
                #bloco-receita-oculos .oculos-linha { display: flex; align-items: center; gap: 6px; margin-bottom: 6px; }
                #bloco-receita-oculos .oculos-olho { width: 36px; flex: 0 0 36px; color: #009688; white-space: nowrap; }
                #bloco-receita-oculos .oculos-campo { flex: 1 1 0; min-width: 0; position: relative; }
                #bloco-receita-oculos .oculos-campo .form-group { margin-bottom: 0; }
                #bloco-receita-oculos .oculos-acao { width: 28px; flex: 0 0 28px; text-align: center; }
                #bloco-receita-oculos .oculos-cabecalho .oculos-campo { text-align: center; color: #777; font-size: 12px; }
                #bloco-receita-oculos .oculos-topo { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 15px; }
                #bloco-receita-oculos .oculos-topo .prontuario-switch-row { margin-bottom: 0; }
            </style>

            {{-- Copiar valores / toggles --}}
            <div class="oculos-topo">
                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    <span class="text-muted">Copiar valores de: &nbsp;</span>
                    <button type="button" class="btn btn-success btn-sm btn-rounded" @click="copiarOculosDe('estatica')">Refração estática</button>&nbsp;
                    <button type="button" class="btn btn-success btn-sm btn-rounded" @click="copiarOculosDe('dinamica')">Refração dinâmica</button>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                        'model' => 'oculos.distVertice',
                        'label' => 'Dist. vértice',
                        'onClick' => 'salvarOculos()',
                    ])
                    @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                        'model' => 'oculos.prismaticas',
                        'label' => 'Prismáticas',
                        'onClick' => 'salvarOculos()',
                    ])
                </div>
            </div>

            {{-- Cabeçalho --}}
            <div class="oculos-linha oculos-cabecalho">
                <div class="oculos-olho"></div>
                <div class="oculos-campo">Esférico</div>
                <div class="oculos-campo">Cilíndrico</div>
                <div class="oculos-campo">Eixo</div>
                <div class="oculos-campo">D.P.</div>
                <div class="oculos-campo">Adição</div>
                <div class="oculos-campo" x-show="oculos.distVertice" style="display: none;">Vértice</div>
                <div class="oculos-campo" x-show="oculos.prismaticas" style="display: none;">Prisma &Delta;</div>
                <div class="oculos-campo" x-show="oculos.prismaticas" style="display: none;">Base</div>
                <div class="oculos-acao"></div>
            </div>

            {{-- Linhas OD / OE --}}
            @foreach (['OD' => 'D', 'OE' => 'E'] as $grupo => $rotulo)
                <div class="oculos-linha">
                    <div class="oculos-olho"><i class="fa fa-eye"></i> {{ $rotulo }}</div>
                    <div class="oculos-campo prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', ['bloco' => 'oculos', 'grupo' => $grupo, 'campo' => 'esferico'])
                    </div>
                    <div class="oculos-campo prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', ['bloco' => 'oculos', 'grupo' => $grupo, 'campo' => 'cilindrico'])
                    </div>
                    <div class="oculos-campo prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', ['bloco' => 'oculos', 'grupo' => $grupo])
                    </div>
                    <div class="oculos-campo prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.dp_dropdown', ['bloco' => 'oculos', 'grupo' => $grupo])
                    </div>
                    <div class="oculos-campo prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', ['bloco' => 'oculos', 'grupo' => $grupo, 'campo' => 'adicao', 'alinhar' => 'direita'])
                    </div>
                    <div class="oculos-campo prontuario-acuidade-wrapper" x-show="oculos.distVertice" style="display: none;">
                        @include('rpclinica.prontuario_eletronico.partials.dp_dropdown', ['bloco' => 'oculos', 'grupo' => $grupo, 'campo' => 'vertice', 'alinhar' => 'direita'])
                    </div>
                    <div class="oculos-campo prontuario-acuidade-wrapper" x-show="oculos.prismaticas" style="display: none;">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', ['bloco' => 'oculos', 'grupo' => $grupo, 'campo' => 'prisma', 'alinhar' => 'direita'])
                    </div>
                    <div class="oculos-campo" x-show="oculos.prismaticas" style="display: none;">
                        <select class="form-control input-sm" x-model="oculos.{{ $grupo }}.base" @change="salvarOculos()">
                            <option value=""></option>
                            <template x-for="base in oculosBases" :key="base">
                                <option :value="base" x-text="base" :selected="base == oculos.{{ $grupo }}.base"></option>
                            </template>
                        </select>
                    </div>
                    <div class="oculos-acao">
                        @if ($grupo === 'OD')
                            <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                                style="cursor: pointer; font-size: 16px;" @click="copiarOculosODparaOE()"></i>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- Tabela adição --}}
            <div style="text-align: right; margin: 6px 0 15px; position: relative;" @click.outside="oculosTabelaAdicaoAberta = false">
                <a href="javascript:void(0);" @click="oculosTabelaAdicaoAberta = !oculosTabelaAdicaoAberta">
                    <i class="fa fa-table"></i> Tabela adição
                </a>
                <div x-show="oculosTabelaAdicaoAberta" style="display: none; position: absolute; right: 0; top: 24px; z-index: 20; background: #fff; border: 1px solid #ddd; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,.12); min-width: 240px; text-align: left;">
                    <div class="text-muted" style="padding: 8px 12px; font-size: 12px; border-bottom: 1px solid #eee;">Adição sugerida por idade (aplica em AO)</div>
                    <table class="table table-condensed table-hover" style="margin-bottom: 0;">
                        <template x-for="linha in oculosTabelaAdicao" :key="linha.idade">
                            <tr style="cursor: pointer;" @click="aplicarAdicaoOculos(linha.adicao)">
                                <td style="padding-left: 12px;" x-text="linha.idade"></td>
                                <td class="text-right" style="padding-right: 12px;"><strong x-text="linha.adicao"></strong></td>
                            </tr>
                        </template>
                    </table>
                </div>
            </div>

            {{-- Lente --}}
            <div class="row" style="display: flex; align-items: flex-end; flex-wrap: wrap;">
                <div class="col-md-3 ">
                    <div class="form-group">
                        <label class="control-label">Matéria-prima da lente</label>
                        <select class="form-control" x-model="oculos.materiaPrima" @change="salvarOculos()">
                            <option value="">Selecionar</option>
                            <template x-for="op in oculosMateriasPrimas" :key="op">
                                <option :value="op" x-text="op" :selected="op == oculos.materiaPrima"></option>
                            </template>
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    {{-- Multisseleção: lista com caixas de marcar no lugar do select simples --}}
                    <div class="form-group" style="position: relative;" @click.outside="oculosTratamentoAberto = false">
                        <label class="control-label">Tratamento da lente</label>
                        <div class="form-control" style="cursor: pointer; height: auto; min-height: 34px; padding-right: 24px; position: relative;"
                            :title="oculos.tratamento.join(', ')" @click="oculosTratamentoAberto = !oculosTratamentoAberto">
                            <span x-show="oculos.tratamento.length <= 0" class="text-muted">Selecionar</span>
                            <span x-show="oculos.tratamento.length > 0" x-text="oculos.tratamento.join(', ')"></span>
                            <i class="fa fa-caret-down" style="position: absolute; right: 10px; top: 10px;"></i>
                        </div>
                        <ul class="prontuario-antecedente-dropdown" x-show="oculosTratamentoAberto" style="display: none;">
                            <template x-for="op in oculosTratamentos" :key="op">
                                <li @click="alternarOculosTratamento(op)">
                                    <i class="fa" :class="oculos.tratamento.includes(op) ? 'fa-check-square-o text-success' : 'fa-square-o text-muted'"
                                        style="width: 16px;"></i>
                                    <span x-text="op"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label">Tipo de lente</label>
                        <select class="form-control" x-model="oculos.tipoLente" @change="salvarOculos()">
                            <option value="">Selecionar</option>
                            <template x-for="op in oculosTiposLente" :key="op">
                                <option :value="op" x-text="op" :selected="op == oculos.tipoLente"></option>
                            </template>
                        </select>
                    </div>
                </div>
                {{-- <div class="col-md-3">
                    <div class="form-group">
                        <button type="button" class="btn btn-default btn-block" title="Protocolos de óculos">Protocolo(s)</button>
                    </div>
                </div> --}}
            </div>

            {{-- Instruções --}}
            <div class="form-group" style="margin-bottom: 0;">
                <label class="control-label">Instruções</label>
                <textarea class="summernote-prontuario" name="oculos_instrucoes" data-onchange="onOculosInstrucoesChange"
                    data-placeholder="Instruções da receita"></textarea>
            </div><br>
        </form><br>
    </div>
</div>


{{-- Lentes de contato --}}
<div id="bloco-lentes-contato" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Lentes de contato</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-lentes-contato')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-lentes-contato')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-lentes-contato')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-lentes-contato" x-on:submit.prevent>
            @csrf

            <style>
                #bloco-lentes-contato .lc-linha { display: flex; align-items: center; gap: 6px; margin-bottom: 6px; }
                #bloco-lentes-contato .lc-olho { width: 36px; flex: 0 0 36px; color: #009688; white-space: nowrap; }
                #bloco-lentes-contato .lc-campo { flex: 1 1 0; min-width: 0; position: relative; }
                #bloco-lentes-contato .lc-acao { width: 28px; flex: 0 0 28px; text-align: center; }
                #bloco-lentes-contato .lc-cabecalho .lc-campo { text-align: center; color: #777; font-size: 12px; }
                #bloco-lentes-contato .lc-titulo { color: #009688; margin: 12px 0 10px; font-weight: 900; font-size: 14px; margin-top: 20px; }
                #bloco-lentes-contato .prontuario-switch-row { margin-bottom: 0; }
            </style>

            <div style="display: flex; align-items: center; gap: 15px;">
                @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                    'model' => 'lentesContato.gelatinosa',
                    'label' => 'Gelatinosa',
                    'onClick' => 'salvarLentesContato()',
                ])
                @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                    'model' => 'lentesContato.rigida',
                    'label' => 'Rígida',
                    'onClick' => 'salvarLentesContato()',
                ])
            </div>

            <p class="text-muted" style="margin: 12px 0 0;" x-show="!lentesContato.gelatinosa && !lentesContato.rigida">
                Ative gelatinosa e/ou rígida para prescrever.
            </p>

            {{-- Lente gelatinosa --}}
            <div x-show="lentesContato.gelatinosa" style="display: none;">
                <div class="lc-titulo">Lente gelatinosa</div>

                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 15px;">
                    <span class="text-muted">Copiar valores de:</span>
                    <button type="button" class="btn btn-default btn-sm btn-rounded" @click="copiarLenteGelatinosaDe('estatica')">Refração estática</button>
                    <button type="button" class="btn btn-default btn-sm btn-rounded" @click="copiarLenteGelatinosaDe('dinamica')">Refração dinâmica</button>
                </div>

                <div class="lc-linha lc-cabecalho">
                    <div class="lc-olho"></div>
                    <div class="lc-campo">Esférico</div>
                    <div class="lc-campo">Cilíndrico</div>
                    <div class="lc-campo">Eixo</div>
                    <div class="lc-campo">Adição</div>
                    <div class="lc-campo">Acuidade visual</div>
                    <div class="lc-acao"></div>
                </div>
                @foreach (['OD' => 'D', 'OE' => 'E'] as $grupo => $rotulo)
                    <div class="lc-linha">
                        <div class="lc-olho"><i class="fa fa-eye"></i> {{ $rotulo }}</div>
                        <div class="lc-campo prontuario-acuidade-wrapper">
                            @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', ['bloco' => 'lenteGelatinosa', 'grupo' => $grupo, 'campo' => 'esferico'])
                        </div>
                        <div class="lc-campo prontuario-acuidade-wrapper">
                            @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', ['bloco' => 'lenteGelatinosa', 'grupo' => $grupo, 'campo' => 'cilindrico'])
                        </div>
                        <div class="lc-campo prontuario-acuidade-wrapper">
                            @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', ['bloco' => 'lenteGelatinosa', 'grupo' => $grupo])
                        </div>
                        <div class="lc-campo prontuario-acuidade-wrapper">
                            @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', ['bloco' => 'lenteGelatinosa', 'grupo' => $grupo, 'campo' => 'adicao', 'alinhar' => 'direita'])
                        </div>
                        <div class="lc-campo prontuario-acuidade-wrapper">
                            @include('rpclinica.prontuario_eletronico.partials.av_dropdown', ['bloco' => 'lenteGelatinosa', 'grupo' => $grupo, 'alinhar' => 'direita'])
                        </div>
                        <div class="lc-acao">
                            @if ($grupo === 'OD')
                                <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                                    style="cursor: pointer; font-size: 16px;" @click="copiarLenteODparaOE('lenteGelatinosa')"></i>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="form-group" style="margin-top: 10px;">
                    <label class="control-label">Marca da lente</label>
                    <input type="text" class="form-control" placeholder="Marca da Lente" maxlength="255"
                        x-model="lenteGelatinosa.marca" @input="salvarLentesContato()">
                </div>

                <div class="form-group">
                    <label class="control-label">Orientação</label>
                    <textarea class="summernote-prontuario" name="lente_gelatinosa_orientacao"
                        data-onchange="onLenteGelatinosaOrientacaoChange"
                        data-placeholder="Orientações da lente gelatinosa"></textarea>
                </div>
            </div><br>

            {{-- Lente rígida --}}
            <div x-show="lentesContato.rigida" style="display: none;">
                <div class="lc-titulo">Lente rígida</div>

                <div class="lc-linha lc-cabecalho">
                    <div class="lc-olho"></div>
                    <div class="lc-campo">Modelo</div>
                    <div class="lc-campo">Curva base (CB)</div>
                    <div class="lc-campo">Diâmetro</div>
                    <div class="lc-campo">Grau</div>
                    <div class="lc-campo">Fabricante</div>
                    <div class="lc-campo">Acuidade visual</div>
                    <div class="lc-acao"></div>
                </div>
                @foreach (['OD' => 'D', 'OE' => 'E'] as $grupo => $rotulo)
                    <div class="lc-linha">
                        <div class="lc-olho"><i class="fa fa-eye"></i> {{ $rotulo }}</div>
                        @foreach (['modelo' => 100, 'curva_base' => 20, 'diametro' => 20, 'grau' => 20, 'fabricante' => 100] as $campo => $max)
                            <div class="lc-campo">
                                <input type="text" class="form-control input-sm text-center" autocomplete="off" maxlength="{{ $max }}"
                                    x-model="lenteRigida.{{ $grupo }}.{{ $campo }}" @input="salvarLentesContato()">
                            </div>
                        @endforeach
                        <div class="lc-campo prontuario-acuidade-wrapper">
                            @include('rpclinica.prontuario_eletronico.partials.av_dropdown', ['bloco' => 'lenteRigida', 'grupo' => $grupo, 'alinhar' => 'direita'])
                        </div>
                        <div class="lc-acao">
                            @if ($grupo === 'OD')
                                <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                                    style="cursor: pointer; font-size: 16px;" @click="copiarLenteODparaOE('lenteRigida')"></i>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="form-group" style="margin-top: 10px; margin-bottom: 0;">
                    <label class="control-label">Orientação</label>
                    <textarea class="summernote-prontuario" name="lente_rigida_orientacao"
                        data-onchange="onLenteRigidaOrientacaoChange"
                        data-placeholder="Orientações da lente rígida"></textarea>
                </div>
            </div>
            <br>
        </form><br>
    </div>
</div>


{{-- Orientação ao paciente--}}
<div id="bloco-orientacao-paciente" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Orientação ao paciente</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-orientacao-paciente')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-orientacao-paciente')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);"  data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-orientacao-paciente')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-orientacao-paciente" x-on:submit.prevent>
            @csrf

            <div class="row">
                <div class="col-md-8" style="position: relative;">
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="control-label" style="margin-bottom: 0px;">Orientação</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off" placeholder="Pesquisar"
                                x-model="orientacaoBusca" @focus="orientacaoAberto = true"
                                @input="orientacaoAberto = true; orientacaoModeloId = null"
                                @click.outside="orientacaoAberto = false"
                                @keydown.escape="orientacaoAberto = false">
                            <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                        </div>
                        <ul class="prontuario-antecedente-dropdown" x-show="orientacaoAberto" style="display: none; max-height: 260px; overflow-y: auto;">
                            <template x-for="modelo in modelosOrientacaoFiltrados()" :key="modelo.id">
                                <li @click="selecionarModeloOrientacao(modelo)" :style="{ background: modelo.id == orientacaoModeloId ? '#eef3ff' : '' }">
                                    <div x-text="modelo.name"></div>
                                    <div class="text-muted" style="font-size: 12px;" x-text="modelo.sistema ? 'Modelo padrão do sistema' : 'Modelo da clínica'"></div>
                                </li>
                            </template>
                            <template x-if="modelosOrientacaoFiltrados().length <= 0">
                                <li class="text-muted" style="cursor: default;">Nenhum modelo encontrado.</li>
                            </template>
                        </ul>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 6px;">
                        <button type="button" class="btn btn-default btn-sm" @click="abrirModalModeloOrientacao('criar')">
                            <i class="fa fa-plus"></i> Criar modelo
                        </button>
                        <template x-if="orientacaoModeloId">
                            <button type="button" class="btn btn-default btn-sm" :disabled="modeloOrientacaoSelecionado()?.sistema"
                                @click="abrirModalModeloOrientacao('editar')">
                                <i class="fa fa-pencil"></i> Editar modelo
                            </button>
                        </template>
                        <template x-if="orientacaoModeloId">
                            <button type="button" class="btn btn-default btn-sm" style="color: #d9534f;" :disabled="modeloOrientacaoSelecionado()?.sistema"
                                @click="excluirModeloOrientacao()">
                                <i class="fa fa-trash"></i> Excluir modelo
                            </button>
                        </template>
                    </div>
                    <p class="text-muted" style="font-size: 12px;" x-show="modeloOrientacaoSelecionado()?.sistema">
                        Modelo padrão do sistema: vale para todas as clínicas e não pode ser alterado aqui.
                    </p>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label">Comentário</label>
                <textarea class="summernote-prontuario" name="orientacao_paciente_comentario"
                    data-onchange="onOrientacaoComentarioChange"
                    data-placeholder="Digite o conteúdo..."></textarea>
            </div>

            <div style="display: flex; gap: 8px; margin-bottom: 15px;">
                <button type="button" class="btn btn-success btn-sm" :disabled="!orientacaoTemConteudo || orientacaoSalvando"
                    @click="adicionarOrientacaoPaciente()">
                    <i class="fa fa-spinner fa-spin" x-show="orientacaoSalvando"></i>
                    <span x-text="orientacaoEditandoId ? 'Salvar alteração' : ' Adicionar'"></span>

                </button>
                <button type="button" class="btn btn-default btn-sm" x-show="orientacaoEditandoId" @click="limparFormOrientacao()">Cancelar edição</button>
            </div>

            <template x-if="prontuario.orientacoesPaciente.length <= 0">
                <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px 16px; background: #fafafa;">
                    <div>Nenhum item adicionado</div>
                    <div class="text-muted" style="font-size: 12px;">Preencha o formulário acima e clique em Adicionar.</div>
                </div>
            </template>

            <template x-if="prontuario.orientacoesPaciente.length > 0">
                {{-- x-if renderiza só o primeiro elemento filho: manter este wrapper --}}
                <div>
                    <div style="border-bottom: 1px solid #eee; padding-bottom: 6px; margin-bottom: 10px;">
                        <strong>Adicionados</strong>
                        <span class="badge" style="background: #e7edff; color: #3b5bdb;" x-text="prontuario.orientacoesPaciente.length"></span>
                    </div>
                    <template x-for="(item, idx) in prontuario.orientacoesPaciente" :key="item.id">
                        <div style="margin-bottom: 10px; ">
                            <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px 14px; margin-bottom: 10px; background: #fff; display: flex; gap: 12px; border: 1px solid #eee;border-radius: 6px; padding: 12px 14px; margin-bottom: 10px;background-color: #fafafa;"
                                :style="{ borderColor: orientacaoEditandoId == item.id ? '#9fb6f5' : '' }">
                                <span class="badge" style="background: #f0f0f0; color: #555; height: 20px;" x-text="idx + 1"></span>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap;">
                                        <strong x-text="item.titulo"></strong>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <span class="text-muted" style="font-size: 12px;">Impressão</span>
                                            <select class="form-control input-sm" style="width: auto;" x-model.number="item.pagina" @change="alterarPaginaOrientacao(item)">
                                                <template x-for="p in Math.max(prontuario.orientacoesPaciente.length, item.pagina || 1)" :key="p">
                                                    <option :value="p" x-text="'Página ' + p" :selected="p == item.pagina"></option>
                                                </template>
                                            </select>
                                            <a href="javascript:void(0);" title="Editar" @click="editarOrientacaoPaciente(item)"><i class="fa fa-pencil text-info"></i></a>
                                            <a href="javascript:void(0);" title="Remover" @click="removerOrientacaoPaciente(item.id)"><i class="fa fa-trash text-danger"></i></a>
                                        </div>
                                    </div>
                                    <div style="max-height: 220px; overflow-y: auto; margin-top: 6px;" x-html="item.conteudo"></div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </form><br>
    </div>
</div>


{{-- Mais informações--}}
<div id="bloco-mais-informacoes" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Mais informações</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-mais-informacoes')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-mais-informacoes')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-mais-informacoes" x-on:submit.prevent>
            @csrf

            {{-- Salvo automaticamente pelo summernote (saveText do bloco) --}}
            <textarea class="summernote-prontuario" name="mais_informacoes" data-placeholder="Digite o conteúdo..."></textarea>
            <br>
        </form><br>
    </div>
</div>


{{-- Retorno --}}
<div id="bloco-retorno" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Retorno</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-retorno')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-retorno')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-retorno" x-on:submit.prevent>
            @csrf

            <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 15px;">
                <template x-for="periodo in retornoPeriodos" :key="periodo.label">
                    <button type="button" class="btn btn-sm" style="border-radius: 20px; padding: 6px 12px;"
                        :class="retornoData && retornoData === calcularDataRetorno(periodo) ? 'btn-success' : 'btn-default'"
                        @click="definirRetornoPeriodo(periodo)" x-text="periodo.label"></button>
                </template>
            </div>

            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="control-label">Data de retorno</label>
                        <input type="date" class="form-control" x-model="retornoData" @change="salvarRetorno()">
                    </div>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Atestados / Declarações --}}
<div id="bloco-atestados-declaracoes" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Atestados / Declarações</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-atestados-declaracoes')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-atestados-declaracoes')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-atestados-declaracoes')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-atestados-declaracoes" x-on:submit.prevent>
            @csrf

            <style>
                #bloco-atestados-declaracoes .atest-check { display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; margin: 0 0 10px; }
                /* Visual do checkbox: classe global .prontuario-checkbox (prontuario.blade.php) */
                #bloco-atestados-declaracoes .atest-check input[type=checkbox] { margin: 0; }
                #bloco-atestados-declaracoes .atest-cid select.form-control { display: block; width: 100%; }
                #bloco-atestados-declaracoes .atest-cid .control-label { display: block; }
                #bloco-atestados-declaracoes .atest-secao { border-left: 2px solid #e5e5e5; padding: 2px 0 2px 16px; margin: 0 0 14px 6px; }
                #bloco-atestados-declaracoes .atest-chip { border: 1px solid #ddd; border-radius: 16px; padding: 4px 14px; background: #fff; color: #666; margin: 0 6px 6px 0; }
                #bloco-atestados-declaracoes .atest-chip.ativo { background: #e7edff; border-color: #c5d3ff; color: #3b5bdb; }
            </style>

            {{-- class="switchery": evita o plugin Uniform do tema, que não acompanha o :checked do Alpine --}}

            {{-- Atestado de afastamento --}}
            <label class="atest-check">
                <input type="checkbox" class="switchery prontuario-checkbox" :checked="atestados.afastamento.ativo" @change="toggleAtestado('afastamento', $event.target.checked)">
                Emitir atestado de afastamento
            </label>
            <div class="atest-secao" x-show="atestados.afastamento.ativo" style="display: none;">
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group">
                            <label class="control-label">Data</label>
                            <input type="date" class="form-control" x-model="atestados.afastamento.data" @change="salvarAtestados()">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group">
                            <label class="control-label">CPF do paciente</label>
                            <input type="text" class="form-control" maxlength="14" placeholder="000.000.000-00"
                                x-model="atestados.afastamento.cpf"
                                @input="atestados.afastamento.cpf = mascaraCpf($event.target.value); salvarAtestados()">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Período de afastamento</label>
                            <input type="text" class="form-control" maxlength="100" placeholder="Ex.: 7 dias"
                                x-model="atestados.afastamento.periodo" @input="salvarAtestados()">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            {{-- Mesma busca do campo "Informe o CID" do bloco CID (/rpclinica/json/buscar-cid) --}}
                            <div class="atest-cid" style="position: relative;" @click.outside="if (atestadoCidAberto) fecharBuscaCidAtestado()">
                                <label class="control-label">CID</label>
                                <input type="text" class="form-control" autocomplete="off"
                                    placeholder="Buscar CID (código ou descrição)"
                                    x-model="atestadoCidBusca"
                                    @focus="atestadoCidAberto = true; $event.target.select()"
                                    @input="buscarCidAtestado()"
                                    @keydown.escape="fecharBuscaCidAtestado()">

                                <ul class="prontuario-antecedente-dropdown" x-show="atestadoCidAberto && atestadoCidSugestoes().length > 0"
                                    style="display: none; max-height: 260px; overflow-y: auto;">
                                    <template x-if="atestadoCidMostrandoDiagnostico()">
                                        <li class="text-muted" style="cursor: default; font-size: 11px; text-transform: uppercase; background: #f7f7f7;">CIDs do diagnóstico</li>
                                    </template>
                                    <template x-for="item in atestadoCidSugestoes()" :key="item.cd_cid">
                                        <li @click="selecionarCidAtestado(item)"
                                            :style="{ background: item.cd_cid === atestados.afastamento.cd_cid ? '#eef3ff' : '' }">
                                            <span x-text="item.cd_cid + ' - ' + item.ds_cid"></span>
                                            <span x-show="item.predominante" class="label label-success" style="margin-left: 6px;">Predominante</span>
                                        </li>
                                    </template>
                                </ul>

                                <a href="javascript:void(0);" class="text-danger" style="font-size: 12px;" x-show="atestados.afastamento.cd_cid"
                                    @click="selecionarCidAtestado(null)">Limpar</a>
                            </div>
                        </div>
                    </div>
                </div>
                <label class="control-label" style="display: block;">Afastar de</label>
                <template x-for="local in atestadoLocais" :key="local">
                    <button type="button" class="btn btn-sm atest-chip" :class="{ ativo: atestados.afastamento.locais.includes(local) }"
                        @click="toggleLocalAfastamento(local)" x-text="local"></button>
                </template>
            </div>

            {{-- Declaração de comparecimento --}}
            <label class="atest-check">
                <input type="checkbox" class="switchery prontuario-checkbox" :checked="atestados.comparecimento.ativo" @change="toggleAtestado('comparecimento', $event.target.checked)">
                Declaração de comparecimento
            </label>
            {{-- Horários também valem para a declaração de acompanhante --}}
            <div class="atest-secao" x-show="atestados.comparecimento.ativo || atestados.acompanhante.ativo" style="display: none;">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Data</label>
                            <input type="date" class="form-control" x-model="atestados.comparecimento.data" @change="salvarAtestados()">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Horário de chegada</label>
                            <input type="time" class="form-control" x-model="atestados.comparecimento.chegada" @change="salvarAtestados()">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">Horário de saída</label>
                            <input type="time" class="form-control" x-model="atestados.comparecimento.saida" @change="salvarAtestados()">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Declaração para acompanhante --}}
            <label class="atest-check">
                <input type="checkbox" class="switchery prontuario-checkbox" :checked="atestados.acompanhante.ativo" @change="toggleAtestado('acompanhante', $event.target.checked)">
                Declaração para acompanhante
            </label>
            {{-- Sem data própria: usa a data da declaração de comparecimento (bloco acima) --}}
            <div class="atest-secao" x-show="atestados.acompanhante.ativo" style="display: none;">
                <div class="row">
                    <div class="col-md-9">
                        <div class="form-group">
                            <label class="control-label">Nome do acompanhante</label>
                            <input type="text" class="form-control" maxlength="255"
                                x-model="atestados.acompanhante.nome" @input="salvarAtestados()">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label">CPF do acompanhante</label>
                            <input type="text" class="form-control" maxlength="14" placeholder="000.000.000-00"
                                x-model="atestados.acompanhante.cpf"
                                @input="atestados.acompanhante.cpf = mascaraCpf($event.target.value); salvarAtestados()">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="control-label">Mais informações</label>
                <textarea class="form-control" rows="3" x-model="atestados.maisInformacoes" @input="salvarAtestados()"></textarea>
            </div>
        </form><br>
    </div>
</div>


{{-- Laudos --}}
<div id="bloco-laudos" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Laudos</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-laudos')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-laudos')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-laudos')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-laudos" x-on:submit.prevent>
            @csrf

            <template x-if="prontuario.laudos.length <= 0">
                <p class="text-muted" style="margin-bottom: 12px;">Nenhum laudo.</p>
            </template>

            <template x-if="prontuario.laudos.length > 0">
                {{-- x-if renderiza só o primeiro elemento filho: manter este wrapper --}}
                <div style="margin-bottom: 6px;">
                    <template x-for="item in prontuario.laudos" :key="item.id">
                        <div style="border: 1px solid #eee; border-radius: 6px; padding: 10px 14px; margin-bottom: 10px; background-color: #fafafa; display: flex; gap: 12px;"
                            :style="{ borderColor: laudoEditandoId == item.id ? '#9fb6f5' : '' }">
                            <div style="flex: 1; min-width: 0;">
                                <strong x-text="item.titulo"></strong>
                                <div style="max-height: 220px; overflow-y: auto; margin-top: 4px;" x-html="item.conteudo"></div>
                                <div x-show="item.observacao" class="text-muted" style="margin-top: 4px;" x-text="item.observacao"></div>
                            </div>
                            <div style="display: flex; gap: 14px; align-items: flex-start; white-space: nowrap;">
                                <a style="cursor: pointer; color: #12AFCB; font-weight: 900;" href="javascript:void(0);" @click="editarLaudo(item)"> <i class="fa fa-pencil text-info"></i> </a>
                                <a style="cursor: pointer; color: #f25656; font-weight: 900;" href="javascript:void(0);" @click="removerLaudo(item.id)"> <i class="fa fa-trash" style="margin-right: 4px;"></i> </a>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <div class="row">
                <div class="col-md-8" style="position: relative;">
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="control-label" style="margin-bottom: 0px;">Modelo de laudo</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off" placeholder="Pesquisar laudo médico"
                                x-model="laudoBusca" @focus="laudoAberto = true"
                                @input="laudoAberto = true; laudoModeloId = null"
                                @click.outside="laudoAberto = false"
                                @keydown.escape="laudoAberto = false">
                            <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                        </div>
                        <ul class="prontuario-antecedente-dropdown" x-show="laudoAberto" style="display: none; max-height: 260px; overflow-y: auto;">
                            <template x-for="modelo in modelosLaudoFiltrados()" :key="modelo.id">
                                <li @click="selecionarModeloLaudo(modelo)" :style="{ background: modelo.id == laudoModeloId ? '#eef3ff' : '' }"
                                    x-text="modelo.nm_laudo"></li>
                            </template>
                            <template x-if="modelosLaudoFiltrados().length <= 0">
                                <li class="text-muted" style="cursor: default;">Nenhum modelo encontrado.</li>
                            </template>
                        </ul>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px;">
                        <button type="button" class="btn btn-default btn-sm" @click="abrirModalModeloLaudo('criar')">
                            <i class="fa fa-plus"></i> Criar modelo
                        </button>
                        <template x-if="laudoModeloId">
                            <button type="button" class="btn btn-default btn-sm" @click="abrirModalModeloLaudo('editar')">
                                <i class="fa fa-pencil"></i> Editar modelo
                            </button>
                        </template>
                        <template x-if="laudoModeloId">
                            <button type="button" class="btn btn-default btn-sm" style="color: #d9534f;" @click="excluirModeloLaudo()">
                                <i class="fa fa-trash"></i> Excluir modelo
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" style="margin-bottom: 0px;">Descrição do laudo</label>
                <textarea class="summernote-prontuario" name="laudo_descricao"
                    data-onchange="onLaudoDescricaoChange"
                    data-placeholder="Digite o conteúdo..."></textarea>
            </div>

            <div class="form-group">
                <label class="control-label" style="margin-bottom: 0px;">Observação</label>
                <textarea class="form-control" x-model="laudoObservacao" rows="4"
                    data-placeholder="Digite o conteúdo..."></textarea>
            </div>

            <div class="form-group">
                <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; margin: 0;">
                    <input type="checkbox" class="switchery prontuario-checkbox" x-model="laudoExibirNome">
                    Exibir nome do laudo na impressão
                </label>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn btn-success btn-sm" :disabled="!laudoTemConteudo || laudoSalvando"
                    @click="adicionarLaudo()">
                    <i class="fa fa-spinner fa-spin" x-show="laudoSalvando"></i>
                    <span x-text="laudoEditandoId ? 'Salvar alteração' : 'Adicionar laudo'"></span>
                </button>
                <button type="button" class="btn btn-default btn-sm" x-show="laudoEditandoId" @click="limparFormLaudo()">Cancelar edição</button>
            </div>
        </form><br>
    </div>
</div>


{{-- Complemento de glaucoma --}}
<div id="bloco-complemento-glaucoma" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Complemento de glaucoma</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-complemento-glaucoma')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-complemento-glaucoma')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-complemento-glaucoma')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form  id="form-complemento-glaucoma" x-on:submit.prevent>
            @csrf

            <style>
                #form-complemento-glaucoma .glauc-tabela { width: 100%; border-collapse: separate; border-spacing: 6px 6px; margin-left: -6px; }
                #form-complemento-glaucoma .glauc-tabela th { font-weight: normal; color: #666; font-size: 12px; padding: 0 0 0 2px; }
                #form-complemento-glaucoma .glauc-tabela td { padding: 0; }
                #form-complemento-glaucoma .glauc-sn { border-radius: 20px; padding: 5px 14px; }
            </style>

            <label class="control-label">Medicamentos</label>
            <div class="table-responsive" style="border: 0; margin-bottom: 10px;">
                <table class="glauc-tabela">
                    <thead>
                        <tr>
                            <th style="width: 24%;">Medicamento</th>
                            <th>1º Mês</th>
                            <th>2º Mês</th>
                            <th>3º Mês</th>
                            <th>Posologia</th>
                            <th style="width: 80px;">Olho(s)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(linha, i) in complementoGlaucoma.medicamentos" :key="i">
                            <tr>
                                <td>
                                    <select class="form-control" style="min-width: 170px;" x-model="linha.medicamento" @change="salvarComplementoGlaucoma()" :title="linha.medicamento">
                                        <option value="" :selected="!linha.medicamento">Selecionar</option>
                                        <template x-for="op in glaucomaMedicamentosOpcoes" :key="op">
                                            <option :value="op" x-text="op" :selected="op === linha.medicamento"></option>
                                        </template>
                                    </select>
                                </td>
                                <td><input type="text" class="form-control" maxlength="50" style="min-width: 80px;" x-model="linha.mes1" @input="salvarComplementoGlaucoma()"></td>
                                <td><input type="text" class="form-control" maxlength="50" style="min-width: 80px;" x-model="linha.mes2" @input="salvarComplementoGlaucoma()"></td>
                                <td><input type="text" class="form-control" maxlength="50" style="min-width: 80px;" x-model="linha.mes3" @input="salvarComplementoGlaucoma()"></td>
                                <td><input type="text" class="form-control" maxlength="255" style="min-width: 100px;" x-model="linha.posologia" @input="salvarComplementoGlaucoma()"></td>
                                <td>
                                    <select class="form-control" style="min-width: 70px;" x-model="linha.olho" @change="salvarComplementoGlaucoma()">
                                        <option value="" :selected="!linha.olho">—</option>
                                        <template x-for="op in ['OE', 'OD', 'AO']" :key="op">
                                            <option :value="op" x-text="op" :selected="op === linha.olho"></option>
                                        </template>
                                    </select>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div class="form-group">
                <label class="control-label">Anamnese</label>
                <textarea class="form-control" rows="3" placeholder="Descrever" x-model="complementoGlaucoma.anamnese" @input="salvarComplementoGlaucoma()"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 8px;">
                <label class="control-label" style="display: block;">Paciente realizou tratamento prévio ou está em tratamento da doença</label>
                <button type="button" class="btn btn-sm glauc-sn" :class="complementoGlaucoma.tratamentoPrevio === true ? 'btn-success' : 'btn-default'"
                    @click="definirSimNaoGlaucoma('tratamentoPrevio', true)">Sim</button>
                <button type="button" class="btn btn-sm glauc-sn" :class="complementoGlaucoma.tratamentoPrevio === false ? 'btn-success' : 'btn-default'"
                    @click="definirSimNaoGlaucoma('tratamentoPrevio', false)">Não</button>
            </div>

            <div class="form-group">
                <label class="control-label">Relatar</label>
                <textarea class="form-control" rows="3" placeholder="Descrever" x-model="complementoGlaucoma.relato"
                    :disabled="complementoGlaucoma.tratamentoPrevio !== true" @input="salvarComplementoGlaucoma()"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="control-label" style="display: block;">O paciente é considerado incapaz?</label>
                <button type="button" class="btn btn-sm glauc-sn" :class="complementoGlaucoma.incapaz === true ? 'btn-success' : 'btn-default'"
                    @click="definirSimNaoGlaucoma('incapaz', true)">Sim</button>
                <button type="button" class="btn btn-sm glauc-sn" :class="complementoGlaucoma.incapaz === false ? 'btn-success' : 'btn-default'"
                    @click="definirSimNaoGlaucoma('incapaz', false)">Não</button>
            </div>

        </form><br>
    </div>
</div>

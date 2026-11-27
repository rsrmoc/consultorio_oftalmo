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
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Baixar">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir">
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
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Baixar">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir">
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
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Baixar">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir">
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
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Baixar">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir">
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
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Baixar">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir">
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
        </form>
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
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Baixar">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir">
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

            <div class="form-group" style="position: relative;">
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

            <template x-if="prontuario.prescricoes.length <= 0">
                <p class="text-muted">Nenhum medicamento prescrito. Busque acima para adicionar.</p>
            </template>

            <template x-if="prontuario.prescricoes.length > 0">
                <div>
                    <template x-for="item in prontuario.prescricoes" :key="item.id">
                        <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px 14px; margin-bottom: 10px; background-color: #fafafa;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px 14px;">
                                <label style="font-weight: normal; margin-bottom: 0; white-space: nowrap;">
                                    <input type="checkbox" x-model="item.antimicrobiano" @change="atualizarPrescricao(item)"> Antimicrobiano
                                </label>
                                <label style="font-weight: normal; margin-bottom: 0; white-space: nowrap;">
                                    <input type="checkbox" x-model="item.controle_especial" @change="atualizarPrescricao(item)"> Controle especial
                                </label>
                                <a href="javascript:void(0);" title="Olho" >
                                    <i class="fa fa-eye text-primary "></i>
                                </a>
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

                            <template x-if="!item.oftalmologico">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label style="font-weight: normal;">
                                            <input type="checkbox" x-model="item.informar_olho" @change="atualizarPrescricao(item)">
                                            Informar olho
                                        </label><br>
                                        <template x-if="item.informar_olho">
                                            <div class="btn-group" role="group" style="margin-left: 10px; vertical-align: middle;">
                                                <button type="button" class="btn btn-default btn-sm"
                                                    :class="item.olho == 'od' ? 'btn-primary' : ''"
                                                    @click="item.olho = 'od'; atualizarPrescricao(item)">OD</button>
                                                <button type="button" class="btn btn-default btn-sm"
                                                    :class="item.olho == 'oe' ? 'btn-primary' : ''"
                                                    @click="item.olho = 'oe'; atualizarPrescricao(item)">OE</button>
                                                <button type="button" class="btn btn-default btn-sm"
                                                    :class="item.olho == 'ao' ? 'btn-primary' : ''"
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
                                            <select class="form-control" x-model="item.via" @change="atualizarPrescricao(item)">
                                                <option value="">Selecionar</option>
                                                <template x-for="via in prescricaoViasFixas" :key="via">
                                                    <option :value="via" x-text="via"></option>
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
                </div>
            </template>
        </form>
    </div>
</div>

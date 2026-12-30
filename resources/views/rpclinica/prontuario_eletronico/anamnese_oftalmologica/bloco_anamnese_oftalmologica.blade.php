<h3 class="prontuario-section-title" style=" padding-left: 25px;">Anamnese oftalmológica</h3>

{{-- Triagem Enfermagem --}}
<div id="bloco-triagem-enfermagem" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Triagem Enfermagem</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" x-on:click="modalHistorico('bloco-triagem-enfermagem')" data-toggle="tooltip" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-triagem-enfermagem')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-triagem-enfermagem')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        @php
            $triagemAnexos = $triagemAnexos ?? collect();
            $triagemInformacoes = trim((string) ($agendamento->informacoes_adicionais ?? ''));
            // mesmo card do bloco "Anotação cirúrgica"
            $triagemCard = 'background: #fbfbfb; position: relative; border: 1px solid #eee; border-radius: 6px; padding: 10px 110px 10px 12px; margin-bottom: 10px;';
            $triagemConteudo = 'max-height: 160px; overflow-y: auto; border-left: 3px solid #dbf5f3; padding-left: 10px; white-space: pre-line;'; // texto livre (mantém quebras)
        @endphp

        <div style="margin-left: 15px; margin-right: 15px;">
            @if ($triagemInformacoes === '' && $triagemAnexos->isEmpty())
                <p class="text-muted">Nenhuma informação registrada na triagem.</p>
            @endif

            @if ($triagemInformacoes !== '')
                <div style="{{ $triagemCard }}">
                    <span style="position: absolute; top: 10px; right: 12px; color: #009688;">Informações</span>
                    <div style="{{ $triagemConteudo }}">{{ $triagemInformacoes }}</div>
                </div>
            @endif

            @foreach ($triagemAnexos as $anexo)
                @php
                    $extensao = strtolower(pathinfo((string) $anexo->arquivo, PATHINFO_EXTENSION));
                    $icone = $extensao === 'pdf' ? 'fa-file-pdf-o'
                        : (in_array($extensao, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg']) ? 'fa-file-image-o' : 'fa-file-o');
                @endphp
                <div style="{{ $triagemCard }}">
                    <a href="{{ url('/rpclinica/json/pre-exame-triagem-anexo/' . $anexo->id . '/arquivo') }}" target="_blank"
                        style="position: absolute; top: 10px; right: 12px; color: #009688;" title="Abrir em nova aba">
                        <i class="fa {{ $icone }}"></i> {{ $icone === 'fa-file-image-o' ? 'Abrir Imagem' : 'Abrir Documento' }}
                    </a>
                    <div style="max-height: 160px; overflow-y: auto; border-left: 3px solid #dbf5f3; padding-left: 10px;">
                        <div style="font-weight: 600;">{{ $anexo->nm_exame ?? 'Anexo' }}</div>
                        @if (trim((string) $anexo->obs) !== '')
                            <div style="white-space: pre-line;">{{ trim($anexo->obs) }}</div>
                        @endif
                        <small class="text-muted">{{ $anexo->nm_usuario ?? $anexo->cd_usuario }} · {{ optional($anexo->created_at)->format('d/m/Y H:i') }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- História da doença atual --}}
<div id="bloco-historia-doenca-atual" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">História da doença atual</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" x-on:click="modalHistorico('bloco-historia-doenca-atual')" data-toggle="tooltip" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-historia-doenca-atual')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="form-group">
            <textarea class="summernote-prontuario" name="historia_atual" data-placeholder="Digite o conteúdo...">{{ $agendamento->hist_oft }}</textarea>
        </div>
    </div>
</div>

{{-- Anamnese --}}
<div id="bloco-anamnese" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Anamnese</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-anamnese')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-anamnese')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="form-group">
            <textarea class="summernote-prontuario" name="anamnese" data-placeholder="Digite o conteúdo...">{{ $agendamento->anamnese }}</textarea>
        </div>
    </div>
</div>

{{-- Antecedentes oftalmológicos --}}
<div id="bloco-antecedentes-oftalmologicos" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">

                <h3 class="panel-title">Antecedentes oftalmológicos</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-antecedentes-oftalmologicos')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-antecedentes-oftalmologicos')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="panel-body">
        <template x-if="prontuario.antecedentes.length > 0">
            <ul class="prontuario-chip-list" aria-label="itens">
                <template x-for="item in prontuario.antecedentes" :key="item.cd_antec_oft">
                    <li>
                        <span class="prontuario-chip" :title="item.antecedente">
                            <span class="truncate" x-text="item.antecedente" style="font-weight: bold;"></span>
                            <template x-if="item.situacao">
                                <span class="prontuario-chip-situacao" x-text="'· ' + item.situacao"></span>
                            </template>
                            <button type="button" class="prontuario-chip-remove"
                                :aria-label="'Remover ' + item.antecedente"
                                @click="deleteAntecedente(item.cd_antec_oft)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18"></path>
                                    <path d="m6 6 12 12"></path>
                                </svg>
                            </button>
                        </span>
                    </li>
                </template>
            </ul>
        </template>
        <template x-if="prontuario.antecedentes.length <= 0">
            <p class="text-muted">Nenhum item.</p>
        </template>
        <form x-on:submit.prevent="storeAntecedente" id="form-antecedente">
            @csrf
            <div class="row">
                <div class="col-md-6" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Antecedente <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="hidden" name="id_antecedente" x-model="antecedenteId">
                            <input type="text" class="form-control" name="antecedente" autocomplete="off"
                                x-model="antecedenteBusca" @focus="antecedenteAberto = true"
                                @input="antecedenteAberto = true; antecedenteId = null"
                                @click.outside="antecedenteAberto = false" placeholder="Pesquisar antecedente">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="antecedenteAberto"
                            style="display: none;">
                            <template x-if="!antecedenteExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarNovoAntecedente()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="antecedenteBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in antecedentesFiltrados()" :key="item.id">
                                <li @click="selecionarAntecedente(item)" x-text="item.descricao"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Situação</label>
                        <select class="form-control" name="situacao" style="width: 100%;">
                            <option value="">Selecione</option>
                            <option value="Descompensado">Descompensado</option>
                            <option value="Em Tratamento">Em Tratamento</option>
                            <option value="Resolvido">Resolvido</option>
                            <option value="Sem Tratamento">Sem Tratamento</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn btn-success" style="width: 100%;"><i class="fa fa-plus"
                            style="margin-right: 4px;"></i>
                        Adicionar</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Cirurgias oftalmologicas anteriores --}}
<div id="bloco-cirurgias-oftalmologicas-anteriores" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Cirurgias oftalmológicas anteriores</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-cirurgias-oftalmologicas-anteriores')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-cirurgias-oftalmologicas-anteriores')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <template x-if="prontuario.cirurgias.length > 0">
            <ul class="prontuario-chip-list" aria-label="itens">
                <template x-for="item in prontuario.cirurgias" :key="item.cd_cirg_ant_oft">
                    <li>
                        <span class="prontuario-chip" :title="item.cirurgia">
                            <span class="truncate" x-text="item.cirurgia" style="font-weight: bold;"></span>
                            <template x-if="item.lateralidade">
                                <span class="prontuario-chip-situacao"
                                    x-text="'· ' + ( (item.lateralidade=='od') ? 'Olho Direito' : (item.lateralidade=='oe') ? 'Olho Esquerdo' : 'Ambos Olhos' )"></span>
                            </template>
                            <template x-if="item.data">
                                <span class="prontuario-chip-situacao" x-text="'· ' + formatarData(item.data)"></span>
                            </template>
                            <button type="button" class="prontuario-chip-remove"
                                :aria-label="'Remover ' + item.cirurgia" @click="deleteCirurgia(item.cd_cirg_ant_oft)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18"></path>
                                    <path d="m6 6 12 12"></path>
                                </svg>
                            </button>
                        </span>
                    </li>
                </template>
            </ul>
        </template>
        <template x-if="prontuario.cirurgias.length <= 0">
            <p class="text-muted">Nenhum item.</p>
        </template>

        <form x-on:submit.prevent="storeCirurgiaAnterior" id="form-cirurgia-anterior">
            @csrf
            <div class="row">
                <div class="col-md-5" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Cirurgia <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="hidden" name="id_cirurgia" x-model="cirurgiaId">
                            <input type="text" class="form-control" name="cirurgia" autocomplete="off"
                                x-model="cirurgiaBusca" @focus="cirurgiaAberto = true"
                                @input="cirurgiaAberto = true; cirurgiaId = null"
                                @click.outside="cirurgiaAberto = false" placeholder="Pesquisar Cirurgia">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="cirurgiaAberto" style="display: none;">
                            <template x-if="!cirurgiaExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarNovaCirurgia()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="cirurgiaBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in cirurgiasFiltradas()" :key="item.id">
                                <li @click="selecionarCirurgia(item)" x-text="item.descricao"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Lateralidade</label>
                        <select class="form-control" name="lateralidade" style="width: 100%;">
                            <option value="ambos">Ambos os olhos</option>
                            <option value="od">Olho direito</option>
                            <option value="oe">Olho esquerdo</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Data</label>
                        <input type="date" class="form-control" name="data">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn btn-success" style="width: 100%;"><i class="fa fa-plus"
                            style="margin-right: 4px;"></i>
                        Adicionar</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Hábitos de vida --}}
<div id="bloco-habitos-de-vida" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Hábitos de vida</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-habitos-de-vida')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-habitos-de-vida')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <template x-if="prontuario.habitos.length > 0">
            <ul class="prontuario-chip-list" aria-label="itens">
                <template x-for="item in prontuario.habitos" :key="item.cd_habito">
                    <li>
                        <span class="prontuario-chip" :title="item.habito">
                            <span class="truncate" x-text="item.habito" style="font-weight: bold;"></span>
                            <button type="button" class="prontuario-chip-remove"
                                :aria-label="'Remover ' + item.habito" @click="removerHabito(item.cd_habito)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18"></path>
                                    <path d="m6 6 12 12"></path>
                                </svg>
                            </button>
                        </span>
                    </li>
                </template>
            </ul>
        </template>
        <template x-if="prontuario.habitos.length <= 0">
            <p class="text-muted">Nenhum item.</p>
        </template>

        <form x-on:submit.prevent="storeHabito" id="form-habito">
            <div class="row">
                <div class="col-md-10" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Hábitos de vida</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="habito" autocomplete="off"
                                x-model="habitoBusca" @focus="habitoAberto = true" @input="habitoAberto = true"
                                @click.outside="habitoAberto = false" placeholder="Pesquisar Hábitos ">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="habitoAberto" style="display: none;">
                            <template x-if="!habitoExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarHabito()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="habitoBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in habitosFiltrados()" :key="item">
                                <li @click="selecionarHabito(item)" x-text="item"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn btn-success" style="width: 100%;">
                        <i class="fa fa-plus" style="margin-right: 4px;"></i> Adicionar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Outros medicamentos em uso --}}
<div id="bloco-outros-medicamentos-em-uso" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Outros medicamentos em uso</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-outros-medicamentos-em-uso')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-outros-medicamentos-em-uso')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <template x-if="prontuario.outrosMedicamentos.length > 0">
            <ul class="prontuario-chip-list" aria-label="itens">
                <template x-for="item in prontuario.outrosMedicamentos" :key="item.id">
                    <li>
                        <span class="prontuario-chip" :title="item.descricao" style="font-weight: bold;">
                            <span class="truncate" x-text="item.descricao"
                                :style="item.tipo === 'A' ? 'text-decoration: line-through; opacity: .55;' : ''"></span>
                            <button type="button" class="prontuario-chip-status"
                                :class="item.tipo === 'A' ? 'cessado' : 'em-uso'"
                                :aria-label="'outros-medicamentos-em-uso-status-' + item.id"
                                :title="item.tipo === 'A' ? 'Cessado — clique para reativar' :
                                    'Em uso — clique para cessar'"
                                @click="toggleOutroMedicamento(item.id)">
                                <template x-if="item.tipo !== 'A'">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5"></path>
                                    </svg>
                                </template>
                                <span x-text="item.tipo === 'A' ? 'Cessado' : 'Em uso'"></span>
                            </button>

                            <button type="button" class="prontuario-chip-remove"
                                :aria-label="'Remover ' + item.descricao" @click="removerOutroMedicamento(item.id)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18"></path>
                                    <path d="m6 6 12 12"></path>
                                </svg>
                            </button>
                        </span>
                    </li>
                </template>
            </ul>
        </template>
        <template x-if="prontuario.outrosMedicamentos.length <= 0">
            <p class="text-muted">Nenhum item.</p>
        </template>
        <form x-on:submit.prevent="storeOutroMedicamento" id="form-outro-medicamento">
            @csrf
            <div class="row">
                <div class="col-md-10" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Outros medicamentos em uso</label>
                        <input type="text" class="form-control" x-model="outroMedicamentoBusca"
                            placeholder="Nome do medicamento">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn btn-success" style="width: 100%;">
                        <i class="fa fa-plus" style="margin-right: 4px;"></i> Adicionar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- alergias --}}
<div id="bloco-alergias" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Alergias</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-alergias')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-alergias')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <template x-if="prontuario.alergias.length > 0">
            <ul class="prontuario-chip-list" aria-label="itens">
                <template x-for="item in prontuario.alergias" :key="item.id">
                    <li>
                        <span class="prontuario-chip" :title="item.alergia">
                            <span class="truncate" x-text="item.alergia" style="font-weight: bold; "></span>
                            <template x-if="item.comentario">
                                <span class="prontuario-chip-situacao" x-text="'· ' + item.comentario"></span>
                            </template>
                            <button type="button" class="prontuario-chip-remove"
                                :aria-label="'Remover ' + item.alergia" @click="removerAlergia(item.id)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18"></path>
                                    <path d="m6 6 12 12"></path>
                                </svg>
                            </button>
                        </span>
                    </li>
                </template>
            </ul>
        </template>
        <template x-if="prontuario.alergias.length <= 0">
            <p class="text-muted">Nenhum item.</p>
        </template>
        <form x-on:submit.prevent="storeAlergia" id="form-alergia">
            @csrf
            <div class="form-group" style="margin-bottom: 10px; position: relative;">
                <label class="control-label">Alergias</label>
                <div class="input-group">
                    <input type="hidden" name="id_alergia" x-model="alergiaId">
                    <input type="text" class="form-control" name="alergia" autocomplete="off"
                        x-model="alergiaBusca" @focus="alergiaAberto = true"
                        @input="alergiaAberto = true; alergiaId = null" @click.outside="alergiaAberto = false"
                        placeholder="Pesquisar">
                    <span class="input-group-addon"><i class="fa fa-search" style="margin-right: 0px;"></i></span>
                </div>

                <ul class="prontuario-antecedente-dropdown" x-show="alergiaAberto" style="display: none;">
                    <template x-if="!alergiaExiste()">
                        <li class="prontuario-antecedente-add" @click="adicionarNovaAlergia()">
                            <i class="fa fa-plus"></i> Adicionar "<span x-text="alergiaBusca"></span>"
                        </li>
                    </template>
                    <template x-for="item in alergiasFiltradas()" :key="item.id">
                        <li @click="selecionarAlergia(item)" x-text="item.descricao"></li>
                    </template>
                </ul>
            </div>
            <div class="form-group" style="margin-bottom: 5px;">
                <label class="control-label">Comentário</label>
                <textarea class="form-control" name="comentario" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fa fa-plus" style="margin-right: 4px;"></i> Adicionar
            </button>
        </form>
    </div>
</div>




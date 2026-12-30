<h4 class="prontuario-section-title" style=" padding-left: 25px;">Informações cirúrgicas</h4>

{{-- avsc --}}
<div id="bloco-avsc" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">AVSC • Acuidade visual sem correção</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-avsc')"
                        title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-avsc')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-avsc">
            @csrf
            <div class="row">
                <div class="col-sm-10">
                    <div class="col-sm-5 form-group prontuario-acuidade-wrapper">
                        <label class="control-label"><span aria-hidden="true" class="icon-eye"></span> Olho
                            Direito</label>
                        <input type="text" name="olho_direito" class="form-control" autocomplete="off"
                            x-model="avsc.olho_direito" @input="salvarAvsc()"
                            @focus="acuidadeAberta = 'avsc.olho_direito'"
                            @click.outside="if (acuidadeAberta === 'avsc.olho_direito') acuidadeAberta = null">
                        <div class="prontuario-acuidade-dropdown" x-show="acuidadeAberta === 'avsc.olho_direito'"
                            style="display: none;">
                            <template x-for="(linha, idx) in acuidadeLinhas" :key="idx">
                                <div class="prontuario-acuidade-linha">
                                    <template x-for="opcao in linha" :key="opcao">
                                        <span class="prontuario-acuidade-opcao"
                                            :class="{ selecionado: avsc.olho_direito === opcao }"
                                            @click="selecionarAcuidade('avsc', 'olho_direito', opcao)"
                                            x-text="opcao"></span>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="col-sm-5 form-group prontuario-acuidade-wrapper">
                        <label class="control-label"><span aria-hidden="true" class="icon-eye"></span> Olho
                            Esquerdo</label>
                        <input type="text" name="olho_esquerdo" class="form-control" autocomplete="off"
                            x-model="avsc.olho_esquerdo" @input="salvarAvsc()"
                            @focus="acuidadeAberta = 'avsc.olho_esquerdo'"
                            @click.outside="if (acuidadeAberta === 'avsc.olho_esquerdo') acuidadeAberta = null">
                        <div class="prontuario-acuidade-dropdown" x-show="acuidadeAberta === 'avsc.olho_esquerdo'"
                            style="display: none;">
                            <template x-for="(linha, idx) in acuidadeLinhas" :key="idx">
                                <div class="prontuario-acuidade-linha">
                                    <template x-for="opcao in linha" :key="opcao">
                                        <span class="prontuario-acuidade-opcao"
                                            :class="{ selecionado: avsc.olho_esquerdo === opcao }"
                                            @click="selecionarAcuidade('avsc', 'olho_esquerdo', opcao)"
                                            x-text="opcao"></span>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="col-sm-2 form-group">

                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                            style="cursor: pointer; margin-top: 33px; font-size: 18px;"
                            @click="avsc.olho_esquerdo = avsc.olho_direito; salvarAvsc();"></i>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>


{{-- avcc --}}
<div id="bloco-avcc" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">AVCC • Acuidade visual com correção</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-avcc')"
                        title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-avcc')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-avcc">
            @csrf
            <div class="row">
                <div class="col-sm-10">
                    <div class="col-sm-5 form-group prontuario-acuidade-wrapper">
                        <label class="control-label"><span aria-hidden="true" class="icon-eye"></span> Olho
                            Direito</label>
                        <input type="text" name="olho_direito" class="form-control" autocomplete="off"
                            x-model="avcc.olho_direito" @input="salvarAvcc()"
                            @focus="acuidadeAberta = 'avcc.olho_direito'"
                            @click.outside="if (acuidadeAberta === 'avcc.olho_direito') acuidadeAberta = null">
                        <div class="prontuario-acuidade-dropdown" x-show="acuidadeAberta === 'avcc.olho_direito'"
                            style="display: none;">
                            <template x-for="(linha, idx) in acuidadeLinhas" :key="idx">
                                <div class="prontuario-acuidade-linha">
                                    <template x-for="opcao in linha" :key="opcao">
                                        <span class="prontuario-acuidade-opcao"
                                            :class="{ selecionado: avcc.olho_direito === opcao }"
                                            @click="selecionarAcuidade('avcc', 'olho_direito', opcao)"
                                            x-text="opcao"></span>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="col-sm-5 form-group prontuario-acuidade-wrapper">
                        <label class="control-label"><span aria-hidden="true" class="icon-eye"></span> Olho
                            Esquerdo</label>
                        <input type="text" name="olho_esquerdo" class="form-control" autocomplete="off"
                            x-model="avcc.olho_esquerdo" @input="salvarAvcc()"
                            @focus="acuidadeAberta = 'avcc.olho_esquerdo'"
                            @click.outside="if (acuidadeAberta === 'avcc.olho_esquerdo') acuidadeAberta = null">
                        <div class="prontuario-acuidade-dropdown" x-show="acuidadeAberta === 'avcc.olho_esquerdo'"
                            style="display: none;">
                            <template x-for="(linha, idx) in acuidadeLinhas" :key="idx">
                                <div class="prontuario-acuidade-linha">
                                    <template x-for="opcao in linha" :key="opcao">
                                        <span class="prontuario-acuidade-opcao"
                                            :class="{ selecionado: avcc.olho_esquerdo === opcao }"
                                            @click="selecionarAcuidade('avcc', 'olho_esquerdo', opcao)"
                                            x-text="opcao"></span>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="col-sm-2 form-group">

                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                            style="cursor: pointer; margin-top: 33px; font-size: 18px;"
                            @click="avcc.olho_esquerdo = avcc.olho_direito; salvarAvcc();"></i>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>


{{-- tonometria --}}
<div id="bloco-tonometria" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Tonometria</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-tonometria')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-tonometria')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-tonometria">
            @csrf
            <div class="row">
                <div class="col-sm-6 form-group">
                    <label class="control-label">Aparelho de medição</label>
                    <div class="form-control" style="background-color: #eef5f5; font-weight: bold;" readonly>Tonômetro
                        de sopro</div>
                </div>
                <div class="col-sm-2 form-group">
                    <label class="control-label">Horário</label>
                    <input type="text" class="form-control" autocomplete="off" maxlength="5"
                        placeholder="00:00" x-model="tonometria.horario"
                        @input="tonometria.horario = formatarHora(tonometria.horario); salvarTonometria();">
                </div>
                <div class="col-sm-2 form-group">
                    <label class="control-label">Olho direito</label>
                    <input type="text" class="form-control" autocomplete="off" x-model="tonometria.od"
                        @input="salvarTonometria()">
                </div>
                <div class="col-sm-2 form-group">
                    <label class="control-label">Olho esquerdo</label>
                    <input type="text" class="form-control" autocomplete="off" x-model="tonometria.oe"
                        @input="salvarTonometria()">
                </div>
            </div>
        </form>

    </div>
</div>


{{-- Autorrefração dinâmica --}}
<div id="bloco-refracao-dinamica" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Autorrefração dinâmica</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-refracao-dinamica')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-refracao-dinamica')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-refracao-dinamica">
            @csrf

            <div class="row">
                <div class="col-sm-1"></div>
                <div class="col-sm-2 text-center"><label class="control-label">Esférico</label></div>
                <div class="col-sm-2 text-center"><label class="control-label">Cilíndrico</label></div>
                <div class="col-sm-2 text-center"><label class="control-label">Eixo</label></div>
                <div class="col-sm-2 text-center"><label class="control-label">Adição</label></div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> D</div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OD',
                        'campo' => 'esferico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OD',
                        'campo' => 'cilindrico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OD',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OD',
                        'campo' => 'adicao',
                        'alinhar' => 'direita',
                    ])
                </div>
                <div class="col-sm-1">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer; font-size: 18px;    margin-top: 7px;"
                        @click="refracao.OE.esferico = refracao.OD.esferico; refracao.OE.cilindrico = refracao.OD.cilindrico; refracao.OE.eixo = refracao.OD.eixo; refracao.OE.adicao = refracao.OD.adicao; salvarRefracao('refracao');"></i>
                </div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> E</div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OE',
                        'campo' => 'esferico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OE',
                        'campo' => 'cilindrico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OE',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracao',
                        'grupo' => 'OE',
                        'campo' => 'adicao',
                        'alinhar' => 'direita',
                    ])
                </div>
            </div>

        </form>

    </div>
</div>

{{-- Autorrefração estática --}}
<div id="bloco-refracao-estatica" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Autorrefração estática</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-refracao-estatica')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-refracao-estatica')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-refracao-estatica">
            @csrf

            <div class="row">
                <div class="col-sm-1"></div>
                <div class="col-sm-2 text-center"><label class="control-label">Esférico</label></div>
                <div class="col-sm-2 text-center"><label class="control-label">Cilíndrico</label></div>
                <div class="col-sm-2 text-center"><label class="control-label">Eixo</label></div>
                <div class="col-sm-2 text-center"><label class="control-label">Adição</label></div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> D</div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OD',
                        'campo' => 'esferico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OD',
                        'campo' => 'cilindrico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OD',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OD',
                        'campo' => 'adicao',
                        'alinhar' => 'direita',
                    ])
                </div>
                <div class="col-sm-1">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer; font-size: 18px;    margin-top: 7px;"
                        @click="refracaoEstatica.OE.esferico = refracaoEstatica.OD.esferico; refracaoEstatica.OE.cilindrico = refracaoEstatica.OD.cilindrico; refracaoEstatica.OE.eixo = refracaoEstatica.OD.eixo; refracaoEstatica.OE.adicao = refracaoEstatica.OD.adicao; salvarRefracao('refracaoEstatica');"></i>
                </div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> E</div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OE',
                        'campo' => 'esferico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OE',
                        'campo' => 'cilindrico',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OE',
                    ])
                </div>
                <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                    @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                        'bloco' => 'refracaoEstatica',
                        'grupo' => 'OE',
                        'campo' => 'adicao',
                        'alinhar' => 'direita',
                    ])
                </div>
            </div>

        </form>

    </div>
</div>


{{-- Refração dinâmica --}}
<div id="bloco-refracao-dinamica-sugestiva" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Refração dinâmica</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-refracao-dinamica-sugestiva')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-refracao-dinamica-sugestiva')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-refracao-dinamica-sugestiva">
            @csrf

            <div class="form-group">
                <button type="button" title="Ainda não vinculado à prescrição de óculos" class="btn btn-success btn-rounded">Copiar valores para a prescrição de óculos</button>
            </div>

            <div class="row">
                <div class="col-sm-1"></div>
                <div class="col-sm-10" style="padding: 0px;">
                    <div class="col-sm-2 text-center">Esférico</div>
                    <div class="col-sm-2 text-center"><label class="control-label">Cilíndrico</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">Eixo</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">DP</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">AV</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">Adição</label></div>
                </div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> D</div>
                <div class="col-sm-10" style="padding: 0px;">

                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OD',
                            'campo' => 'esferico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OD',
                            'campo' => 'cilindrico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OD',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.dp_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OD',
                        ])
                </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.av_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OD',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OD',
                            'campo' => 'adicao',
                            'alinhar' => 'direita',
                        ])
                    </div>
                </div>
                <div class="col-sm-1">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer; font-size: 18px; margin-top: 7px;"
                        @click="refracaoSugestiva.OE.esferico = refracaoSugestiva.OD.esferico; refracaoSugestiva.OE.cilindrico = refracaoSugestiva.OD.cilindrico; refracaoSugestiva.OE.eixo = refracaoSugestiva.OD.eixo; refracaoSugestiva.OE.dp = refracaoSugestiva.OD.dp; refracaoSugestiva.OE.av = refracaoSugestiva.OD.av; refracaoSugestiva.OE.adicao = refracaoSugestiva.OD.adicao; salvarRefracao('refracaoSugestiva');"></i>
                </div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> E</div>
                <div class="col-sm-10" style="padding: 0px;">
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OE',
                            'campo' => 'esferico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OE',
                            'campo' => 'cilindrico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OE',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.dp_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OE',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.av_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OE',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoSugestiva',
                            'grupo' => 'OE',
                            'campo' => 'adicao',
                            'alinhar' => 'direita',
                        ])
                    </div>
                </div>
            </div>

        </form>

    </div>
</div>


{{-- Refração estática --}}
<div id="bloco-refracao-estatica-sugestiva" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Refração estática</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-refracao-estatica-sugestiva')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-refracao-estatica-sugestiva')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-refracao-estatica-sugestiva">
            @csrf

            <div class="form-group">
                <button type="button" title="Ainda não vinculado à prescrição de óculos" class="btn btn-success btn-rounded">Copiar valores para a prescrição de óculos</button>
            </div>

            <div class="row">
                <div class="col-sm-1"></div>
                <div class="col-sm-10" style="padding: 0px;">
                    <div class="col-sm-2 text-center"><label class="control-label">Esférico</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">Cilíndrico</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">Eixo</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">DP</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">AV</label></div>
                    <div class="col-sm-2 text-center"><label class="control-label">Adição</label></div>
                </div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> D</div>
                <div class="col-sm-10" style="padding: 0px;">
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OD',
                            'campo' => 'esferico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OD',
                            'campo' => 'cilindrico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OD',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.dp_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OD',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.av_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OD',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OD',
                            'campo' => 'adicao',
                            'alinhar' => 'direita',
                        ])
                    </div>
                </div>
                    <div class="col-sm-1">
                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                            style="cursor: pointer; font-size: 18px; margin-top: 7px;"
                            @click="refracaoEstaticaSugestiva.OE.esferico = refracaoEstaticaSugestiva.OD.esferico; refracaoEstaticaSugestiva.OE.cilindrico = refracaoEstaticaSugestiva.OD.cilindrico; refracaoEstaticaSugestiva.OE.eixo = refracaoEstaticaSugestiva.OD.eixo; refracaoEstaticaSugestiva.OE.dp = refracaoEstaticaSugestiva.OD.dp; refracaoEstaticaSugestiva.OE.av = refracaoEstaticaSugestiva.OD.av; refracaoEstaticaSugestiva.OE.adicao = refracaoEstaticaSugestiva.OD.adicao; salvarRefracao('refracaoEstaticaSugestiva');"></i>
                    </div>
            </div>
            <div class="row" style="align-items: center;">
                <div class="col-sm-1"><span class="icon-eye" aria-hidden="true"></span> E</div>
                <div class="col-sm-10" style="padding: 0px;">
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OE',
                            'campo' => 'esferico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OE',
                            'campo' => 'cilindrico',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.eixo_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OE',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.dp_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OE',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.av_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OE',
                        ])
                    </div>
                    <div class="col-sm-2 form-group prontuario-acuidade-wrapper">
                        @include('rpclinica.prontuario_eletronico.partials.refracao_dropdown', [
                            'bloco' => 'refracaoEstaticaSugestiva',
                            'grupo' => 'OE',
                            'campo' => 'adicao',
                            'alinhar' => 'direita',
                        ])
                    </div>
                </div>
            </div>

        </form>

    </div>
</div>


{{-- Biomicroscopia --}}
<div id="bloco-biomicroscopia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Biomicroscopia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-biomicroscopia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-biomicroscopia')"  data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-biomicroscopia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-biomicroscopia">
            @csrf

            <div class="row">
                <div class="col-sm-12 form-group">
                    @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                        'model' => 'biomicroscopia.marcarSemAlteracoes',
                        'label' => 'Marcar campos em branco como “sem alterações”',
                        'onClick' => 'if (biomicroscopia.marcarSemAlteracoes) { preencherSemAlteracoes(); } else { limparCamposBiomicroscopia(); }',
                    ])
                    @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                        'model' => 'biomicroscopia.visualizacaoSimplificada',
                        'label' => 'Visualização padrão simplificada',
                        'onClick' => 'salvarBiomicroscopia()',
                    ])
                </div>
            </div>

            <div x-show="!biomicroscopia.visualizacaoSimplificada">
                @foreach ([
                    'cilios' => 'Cílios e pálpebras',
                    'conjuntiva' => 'Conjuntiva',
                    'cornea' => 'Córnea',
                    'camaraAnterior' => 'Câmara anterior',
                    'iris' => 'Íris',
                    'pupila' => 'Pupila',
                    'cristalino' => 'Cristalino/Lente Intraocular',
                    'vitreoAnterior' => 'Vítreo anterior',
                    'fundo' => 'Biomicroscopia de fundo',
                ] as $chave => $titulo)
                    <div class="row">
                        <div class="col-sm-12">
                            <label class="control-label">{{ $titulo }}</label>
                        </div>
                    </div>
                    <div class="row" style="margin-bottom: 12px;">
                        <div class="col-sm-5 form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                                <input type="text" class="form-control" placeholder="Resultado"
                                    x-model="biomicroscopia.campos.{{ $chave }}.od" @input="salvarBiomicroscopia()">
                            </div>
                        </div>
                        <div class="col-sm-5 form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                                <input type="text" class="form-control" placeholder="Resultado"
                                    x-model="biomicroscopia.campos.{{ $chave }}.oe" @input="salvarBiomicroscopia()">
                            </div>
                        </div>
                        <div class="col-sm-2 form-group">
                            <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                                style="cursor: pointer; margin-top: 7px; font-size: 18px;"
                                @click="biomicroscopia.campos.{{ $chave }}.oe = biomicroscopia.campos.{{ $chave }}.od; salvarBiomicroscopia();"></i>
                        </div>
                    </div>
                @endforeach
            </div>

            <div x-show="biomicroscopia.visualizacaoSimplificada">
                <div class="row" style="margin-bottom: 12px;">
                    <div class="col-sm-5 form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                            <input type="text" class="form-control" placeholder="Resultado"
                                x-model="biomicroscopia.campos.simplificado.od" @input="salvarBiomicroscopia()">
                        </div>
                    </div>
                    <div class="col-sm-5 form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                            <input type="text" class="form-control" placeholder="Resultado"
                                x-model="biomicroscopia.campos.simplificado.oe" @input="salvarBiomicroscopia()">
                        </div>
                    </div>
                    <div class="col-sm-2 form-group">
                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                            style="cursor: pointer; margin-top: 7px; font-size: 18px;"
                            @click="biomicroscopia.campos.simplificado.oe = biomicroscopia.campos.simplificado.od; salvarBiomicroscopia();"></i>
                    </div>
                </div>
            </div>

        </form>

    </div>
</div>


{{-- Pressão intraocular --}}
<div id="bloco-pressao-intraocular" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Pressão intraocular</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-pressao-intraocular')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-pressao-intraocular')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-pressao-intraocular')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-pressao-intraocular">
            @csrf

            <template x-for="(medicao, idx) in pressaoIntraocular.medicoes" :key="idx">
                <div class="row" style="align-items: flex-end; border: 1px solid #eee; border-radius: 4px; margin: 0 0 10px; padding: 10px 5px 0;">
                    <div class="col-sm-5 form-group">
                        <label class="control-label">Aparelho de medição</label>
                        <select class="form-control" x-model="medicao.aparelho">
                            <option value="">Selecione</option>
                            @foreach (($aparelhoMedicao ?? []) as $item)
                                <option value="{{ $item->cd_aparelho }}">{{ $item->nm_aparelho }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="control-label">Horário</label>
                        <input type="text" class="form-control" autocomplete="off" maxlength="5" placeholder="00:00"
                            x-model="medicao.horario"
                            @input="medicao.horario = formatarHora(medicao.horario)">
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="control-label">O.D. (mmHg)</label>
                        <input type="text" class="form-control" autocomplete="off" x-model="medicao.od">
                    </div>
                    <div class="col-sm-2 form-group">
                        <label class="control-label">O.E. (mmHg)</label>
                        <input type="text" class="form-control" autocomplete="off" x-model="medicao.oe">
                    </div>
                    <div class="col-sm-1 form-group" style="text-align: left; padding-left: 0px;">
                        <i class="fa fa-trash-o" data-toggle="tooltip" title="Remover medição"
                            style="cursor: pointer; font-size: 16px; margin-top: 32px; "
                            @click="removerMedicaoPressao(idx)"></i>
                    </div>
                </div>
            </template>

            <div class="form-group">
                <button type="button" class="btn btn-sm"
                    style="background: #eefdf4; color: #237b6c; border: none;   padding: 6px 14px;"
                    @click="adicionarMedicaoPressao()">
                    <i class="fa fa-plus"></i> Adicionar medição
                </button>
                <button type="button" class="btn btn-sm"
                    style="background: #1b9c87; color: #fff; border: none;   padding: 6px 14px;"
                    @click="salvarPressaoIntraocular()">
                    <i class="fa fa-check"></i> Salvar
                </button>
            </div>

        </form>

    </div>
</div>


{{-- Curva tensional --}}
<div id="bloco-curva-tensional" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Curva tensional</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-curva-tensional')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-curva-tensional')" data-toggle="tooltip"  title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-curva-tensional')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-curva-tensional">
            @csrf

            <div class="row">
                <div class="col-sm-6 form-group">
                    <label class="control-label">Aparelho de medição</label>
                    <select class="form-control" x-model="curvaTensional.aparelho" @change="salvarCurvaTensional()">
                        <option value="">Selecione</option>
                        <option value="icare">iCare</option>
                        <option value="tonometro">Tonômetro de sopro</option>
                        <option value="aplanacao">Aplanação</option>
                        <option value="tonopen">Tonopen</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-1"><label class="control-label">Hora</label></div>
                <div class="col-sm-5"><label class="control-label">O.D.</label></div>
                <div class="col-sm-5"><label class="control-label">O.E.</label></div>
                <div class="col-sm-1"></div>
            </div>
            <template x-for="(medicao, idx) in curvaTensional.medicoes" :key="idx">
                <div class="row" style="align-items: center; margin-bottom: 6px;">
                    <div class="col-sm-1 form-group" style="margin-bottom: 0; padding-right: 5px;">
                        <input type="text" class="form-control" autocomplete="off" maxlength="5" placeholder="00:00"
                            x-model="medicao.horario"
                            @input="medicao.horario = formatarHora(medicao.horario); salvarCurvaTensional(); renderCurvaTensionalChart();">
                    </div>
                    <div class="col-sm-5 form-group" style="margin-bottom: 0; padding-right: 5px;">
                        <input type="text" class="form-control" autocomplete="off" x-model="medicao.od"
                            @input="salvarCurvaTensional(); renderCurvaTensionalChart();">
                    </div>
                    <div class="col-sm-5 form-group" style="margin-bottom: 0; padding-right: 5px;">
                        <input type="text" class="form-control" autocomplete="off" x-model="medicao.oe"
                            @input="salvarCurvaTensional(); renderCurvaTensionalChart();">
                    </div>
                    <div class="col-sm-1" style="text-align: left; white-space: nowrap; ">
                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar O.D. para O.E."
                            style="cursor: pointer; font-size: 15px; margin-top: 9px;"
                            @click="medicao.oe = medicao.od; salvarCurvaTensional(); renderCurvaTensionalChart();"></i>
                        <i class="fa fa-trash-o" data-toggle="tooltip" title="Remover medição"
                            x-show="curvaTensional.medicoes.length > 1"
                            style="cursor: pointer; font-size: 15px; margin-top: 9px; margin-left: 6px;"
                            @click="removerMedicaoCurvaTensional(idx)"></i>
                    </div>
                </div>
            </template>

            <div class="form-group">
                <button type="button" class="btn btn-sm"
                    style="background: #eefdf4; color: #237b6c; border: none;   padding: 6px 14px;"
                    @click="adicionarMedicaoCurvaTensional()">
                    <i class="fa fa-plus"></i> Adicionar Medição
                </button>
            </div>

            <div class="row">
                <div class="col-sm-12" style="height: 220px; margin-bottom: 15px;">
                    <canvas id="curvaTensionalChart"></canvas>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 form-group">
                    <label class="control-label">Laudo</label>
                    <textarea class="form-control" rows="3" placeholder="Laudar exame"
                        x-model="curvaTensional.laudo" @input="salvarCurvaTensional()"></textarea>
                </div>
            </div>

        </form>

    </div>
</div>


{{-- Gonioscopia --}}
<div id="bloco-gonioscopia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Gonioscopia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-gonioscopia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-gonioscopia')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-gonioscopia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-gonioscopia" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="gonioscopia.od"
                            @input="salvarGonioscopia()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="gonioscopia.oe"
                            @input="salvarGonioscopia()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="gonioscopia.oe = gonioscopia.od; salvarGonioscopia();"></i>
                </div>
            </div>
        </form><br>

    </div>
</div>


{{-- Esquiascopia --}}
<div id="bloco-esquiascopia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Esquiascopia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-esquiascopia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-esquiascopia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-esquiascopia" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="esquiascopia.od"
                            @input="salvarEsquiascopia()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="esquiascopia.oe"
                            @input="salvarEsquiascopia()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="esquiascopia.oe = esquiascopia.od; salvarEsquiascopia();"></i>
                </div>
            </div>
        </form><br>

    </div>
</div>


{{-- Mapeamento de retina --}}
<div id="bloco-mapeamento-retina" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Mapeamento de Retina</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-mapeamento-retina')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-mapeamento-retina')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-mapeamento-retina')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-mapeamento-retina" style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <div class="row">
                <div class="col-sm-12 form-group">
                    @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                        'model' => 'mapeamentoRetina.marcarSemAlteracoes',
                        'label' => 'Marcar campos em branco como “sem alterações”',
                        'onClick' => 'if (mapeamentoRetina.marcarSemAlteracoes) { preencherSemAlteracoesMapeamentoRetina(); } else { limparCamposMapeamentoRetina(); }',
                    ])
                    @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                        'model' => 'mapeamentoRetina.visualizacaoSimplificada',
                        'label' => 'Visualização padrão simplificada',
                        'onClick' => 'salvarMapeamentoRetina()',
                    ])
                </div>
            </div>

            <div x-show="!mapeamentoRetina.visualizacaoSimplificada">
                @foreach ([
                    'vitreo' => 'Vítreo',
                    'discoOptico' => 'Disco óptico',
                    'escavacao' => 'Escavação',
                    'macula' => 'Mácula',
                    'vasos' => 'Vasos',
                    'retina' => 'Retina',
                    'hipoteseDiagnostico' => 'Hipótese/Diagnóstico',
                ] as $chave => $titulo)
                    <div class="row">
                        <div class="col-sm-12">
                            <label class="control-label">{{ $titulo }}</label>
                        </div>
                    </div>
                    <div class="row" style="margin-bottom: 12px;">
                        <div class="col-sm-5 form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                                <input type="text" class="form-control" placeholder="Resultado"
                                    x-model="mapeamentoRetina.campos.{{ $chave }}.od" @input="salvarMapeamentoRetina()">
                            </div>
                        </div>
                        <div class="col-sm-5 form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                                <input type="text" class="form-control" placeholder="Resultado"
                                    x-model="mapeamentoRetina.campos.{{ $chave }}.oe" @input="salvarMapeamentoRetina()">
                            </div>
                        </div>
                        <div class="col-sm-2 form-group">
                            <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                                style="cursor: pointer; margin-top: 7px; font-size: 18px;"
                                @click="mapeamentoRetina.campos.{{ $chave }}.oe = mapeamentoRetina.campos.{{ $chave }}.od; salvarMapeamentoRetina();"></i>
                        </div>
                    </div>
                @endforeach
            </div>

            <div x-show="mapeamentoRetina.visualizacaoSimplificada">
                <div class="row" style="margin-bottom: 12px;">
                    <div class="col-sm-5 form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                            <input type="text" class="form-control" placeholder="Resultado"
                                x-model="mapeamentoRetina.campos.simplificado.od" @input="salvarMapeamentoRetina()">
                        </div>
                    </div>
                    <div class="col-sm-5 form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                            <input type="text" class="form-control" placeholder="Resultado"
                                x-model="mapeamentoRetina.campos.simplificado.oe" @input="salvarMapeamentoRetina()">
                        </div>
                    </div>
                    <div class="col-sm-2 form-group">
                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                            style="cursor: pointer; margin-top: 7px; font-size: 18px;"
                            @click="mapeamentoRetina.campos.simplificado.oe = mapeamentoRetina.campos.simplificado.od; salvarMapeamentoRetina();"></i>
                    </div>
                </div>
            </div>

        </form><br>

    </div>
</div>


{{-- Motilidade ocular extrínseca --}}
<div id="bloco-motilidade-ocular-extrinseca" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Motilidade Ocular Extrínseca</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-motilidade-ocular-extrinseca')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-motilidade-ocular-extrinseca')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-motilidade-ocular-extrinseca')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-motilidade-ocular-extrinseca" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="motilidadeOcularExtrinseca.od"
                            @input="salvarMotilidadeOcularExtrinseca()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="motilidadeOcularExtrinseca.oe"
                            @input="salvarMotilidadeOcularExtrinseca()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="motilidadeOcularExtrinseca.oe = motilidadeOcularExtrinseca.od; salvarMotilidadeOcularExtrinseca();"></i>
                </div>
            </div>
        </form><br>

    </div>
</div>


{{-- Cover test --}}
<div id="bloco-cover-test" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Cover test</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-cover-test')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-cover-test')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-cover-test" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-12 form-group">
                    <textarea class="form-control" rows="4" x-model="coverTest" @input="salvarCoverTest()"></textarea>
                </div>
            </div>
        </form><br>

    </div>
</div>

{{-- Reflexos --}}
<div id="bloco-reflexos" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Reflexos</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-reflexos')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-reflexos')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-reflexos" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            @foreach ([
                'fotomotorDireto' => 'Fotomotor direto',
                'consensual' => 'Consensual',
                'dpar' => 'DPAR',
            ] as $chave => $titulo)
                <div class="row">
                    <div class="col-sm-12">
                        <label class="control-label">{{ $titulo }}</label>
                    </div>
                </div>
                <div class="row" style="margin-bottom: 12px;">
                    <div class="col-sm-5 form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                            <input type="text" class="form-control" placeholder="Resultado"
                                x-model="reflexos.campos.{{ $chave }}.od" @input="salvarReflexos()">
                        </div>
                    </div>
                    <div class="col-sm-5 form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                            <input type="text" class="form-control" placeholder="Resultado"
                                x-model="reflexos.campos.{{ $chave }}.oe" @input="salvarReflexos()">
                        </div>
                    </div>
                    <div class="col-sm-2 form-group">
                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                            style="cursor: pointer; margin-top: 7px; font-size: 18px;"
                            @click="reflexos.campos.{{ $chave }}.oe = reflexos.campos.{{ $chave }}.od; salvarReflexos();"></i>
                    </div>
                </div>
            @endforeach
        </form><br>

    </div>
</div>


{{-- informacoes-adicionais --}}
<div id="bloco-informacoes-adicionais" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Informacoes Adicionais</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-informacoes-adicionais')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-informacoes-adicionais')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-informacoes-adicionais" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-12 form-group">
                    <textarea class="form-control" rows="4" x-model="informacoesAdicionais"
                        @input="salvarInformacoesAdicionais()"></textarea>
                </div>
            </div>
        </form><br>

    </div>
</div>


{{-- campo-confrontacao --}}
<div id="bloco-campo-confrontacao" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Campo Confrontacao</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-campo-confrontacao')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-campo-confrontacao')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-campo-confrontacao" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-12 form-group">
                    <textarea class="form-control" rows="4" x-model="campoConfrontacao"
                        @input="salvarCampoConfrontacao()"></textarea>
                </div>
            </div>
        </form><br>

    </div>
</div>


{{-- Teste de sensibilidade / mímica facial --}}
<div id="bloco-teste-sensibilidade-mimica-facial" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Teste de sensibilidade / mímica facial</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-teste-sensibilidade-mimica-facial')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-teste-sensibilidade-mimica-facial')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-teste-sensibilidade-mimica-facial" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-12 form-group">
                    <textarea class="form-control" rows="4" x-model="testeSensibilidadeMimicaFacial"
                        @input="salvarTesteSensibilidadeMimicaFacial()"></textarea>
                </div>
            </div>
        </form><br>

    </div>
</div>

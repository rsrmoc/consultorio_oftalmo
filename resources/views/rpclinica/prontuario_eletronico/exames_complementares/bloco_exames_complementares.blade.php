<h3 class="prontuario-section-title" style=" padding-left: 25px;">Exames complementares</h3>

{{-- Motilidade Biometria --}}
<div id="bloco-biometria" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Biometria</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-biometria')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-biometria')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-biometria')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-biometria" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <br>
            <template x-for="(medida, idx) in biometria.medidas" :key="idx">
                <div class="row" style="margin-bottom: 20px;">
                    <div class="col-sm-12" style="margin-bottom: 5px;">
                        <label class="control-label" style="margin-bottom: 0;font-weight: bold;" x-text="medida.nome"></label>
                        <a href="javascript:void(0);" style="color: #f25656; font-weight: bold;" class="pull-right" @click="removerMedidaBiometria(idx)">Remover</a>
                    </div>
                    <div class="col-sm-5 form-group" style="margin-bottom: 0;">

                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                            <input type="text" class="form-control" placeholder="Resultado" x-model="medida.od"
                            @input="salvarBiometria()">
                        </div>

                    </div>
                    <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                        <div class="input-group">
                            <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                            <input type="text" class="form-control" placeholder="Resultado" x-model="medida.oe"
                            @input="salvarBiometria()">
                        </div>

                    </div>
                    <div class="col-sm-2 form-group" style=" padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                        <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                            style="cursor: pointer;" @click="medida.oe = medida.od; salvarBiometria();"></i>
                    </div>
                </div>
            </template>

            <div class="row">
                <div class="col-sm-9 form-group" style="position: relative;">
                    <div class="input-group">
                        <input type="text" class="form-control" autocomplete="off"
                            placeholder="Nova medida (ex: K1, K2, LIO)" x-model="novaMedidaBiometria"
                            @focus="novaMedidaBiometriaAberto = true" @input="novaMedidaBiometriaAberto = true"
                            @click.outside="novaMedidaBiometriaAberto = false"
                            @keydown.enter.prevent="adicionarMedidaBiometria()">
                        <span class="input-group-addon"><i class="fa fa-caret-down"
                                style="margin-right: 0px;"></i></span>
                    </div>
                    <ul class="prontuario-antecedente-dropdown" x-show="novaMedidaBiometriaAberto"
                        style="display: none;">
                        <template x-for="item in medidasBiometriaFiltradas()" :key="item">
                            <li @click="selecionarMedidaBiometria(item)" x-text="item"></li>
                        </template>
                    </ul>
                </div>
                <div class="col-sm-3 form-group">
                    <button type="button" class="btn btn-success btn-rounded" @click="adicionarMedidaBiometria()"><i class="fa fa-plus" style="margin-right: 4px;"></i> Adicionar medida</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Retinografia --}}
<div id="bloco-retinografia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Retinografia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-retinografia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-retinografia')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-retinografia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-retinografia" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="retinografia.od"
                            @input="salvarRetinografia()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="retinografia.oe"
                            @input="salvarRetinografia()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="retinografia.oe = retinografia.od; salvarRetinografia();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>

{{-- Paquimetria --}}
<div id="bloco-paquimetria" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Paquimetria</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-paquimetria')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);"  x-on:click="impressaoDocumentos('bloco-paquimetria')"  data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-paquimetria')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-paquimetria" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="paquimetria.od"
                            @input="salvarPaquimetria()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="paquimetria.oe"
                            @input="salvarPaquimetria()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="paquimetria.oe = paquimetria.od; salvarPaquimetria();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>

{{-- Campo visual --}}
<div id="bloco-campo-visual" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Campo visual</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-campo-visual')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-campo-visual')"  data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-campo-visual')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-campo-visual" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-12 form-group">
                    <label class="control-label">Aparelho utilizado</label>
                    <select class="form-control" x-model="campoVisual.aparelho" @change="salvarCampoVisual()">
                        <option value="">Selecionar</option>
                        <option value="humphrey">Humphrey</option>
                        <option value="octopus">Octopus</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 form-group">
                    <label class="control-label">Observação</label>
                    <textarea class="form-control" rows="3" x-model="campoVisual.observacao"
                        @input="salvarCampoVisual()"></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <label class="control-label" style="font-weight: bold;"><i class="fa fa-eye" aria-hidden="true"></i> Olho Direito</label>
                    <div class="row">
                        <div class="col-sm-3 form-group" style="padding-top: 7px;">
                            <label class="control-label">MD</label>
                        </div>
                        <div class="col-sm-9 form-group">
                            <input type="text" class="form-control" x-model="campoVisual.od.md"
                                @input="salvarCampoVisual()">
                        </div>
                        <div class="col-sm-3 form-group" style="padding-top: 7px;">
                            <label class="control-label">PSD</label>
                        </div>
                        <div class="col-sm-9 form-group">
                            <input type="text" class="form-control" x-model="campoVisual.od.psd"
                                @input="salvarCampoVisual()">
                        </div>
                        <div class="col-sm-3 form-group" style="padding-top: 7px;">
                            <label class="control-label">Laudo</label>
                        </div>
                        <div class="col-sm-9 form-group">
                            <textarea class="form-control" rows="3" x-model="campoVisual.od.laudo"
                                @input="salvarCampoVisual()"></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label class="control-label" style="font-weight: bold;"><i class="fa fa-eye" aria-hidden="true"></i> Olho Esquerdo</label>
                    <div class="row">
                        <div class="col-sm-2 form-group" style="padding-top: 7px;">
                            <label class="control-label">MD</label>
                        </div>
                        <div class="col-sm-10 form-group">
                            <input type="text" class="form-control" x-model="campoVisual.oe.md"
                                @input="salvarCampoVisual()">
                        </div>
                        <div class="col-sm-2 form-group" style="padding-top: 7px;">
                            <label class="control-label">PSD</label>
                        </div>
                        <div class="col-sm-10 form-group">
                            <input type="text" class="form-control" x-model="campoVisual.oe.psd"
                                @input="salvarCampoVisual()">
                        </div>
                        <div class="col-sm-2 form-group" style="padding-top: 7px;">
                            <label class="control-label">Laudo</label>
                        </div>
                        <div class="col-sm-10 form-group">
                            <textarea class="form-control" rows="3" x-model="campoVisual.oe.laudo"
                                @input="salvarCampoVisual()"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- OCT de mácula --}}
<div id="bloco-oct-macula" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">OCT de mácula</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-oct-macula')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-oct-macula')"  data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-oct-macula')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-oct-macula" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-6">
                    <label class="control-label"><i class="fa fa-eye" aria-hidden="true"></i> Olho Direito</label>
                    <div class="row">
                        <div class="col-sm-3 form-group" style="padding-top: 7px;">
                            <label class="control-label">Resultado</label>
                        </div>
                        <div class="col-sm-9 form-group">
                            <input type="text" class="form-control" x-model="octMacula.od.resultado"
                                @input="salvarOctMacula()">
                        </div>
                        <div class="col-sm-3 form-group" style="padding-top: 7px;">
                            <label class="control-label">Observação</label>
                        </div>
                        <div class="col-sm-9 form-group">
                            <textarea class="form-control" x-model="octMacula.od.observacao" rows="3"
                                @input="salvarOctMacula()"></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label class="control-label"><i class="fa fa-eye" aria-hidden="true"></i> Olho Esquerdo</label>
                    <div class="row">
                        <div class="col-sm-3 form-group" style="padding-top: 7px;">
                            <label class="control-label">Resultado</label>
                        </div>
                        <div class="col-sm-9 form-group">
                           <input type="text" class="form-control" x-model="octMacula.oe.resultado"
                                @input="salvarOctMacula()">
                        </div>
                        <div class="col-sm-3 form-group" style="padding-top: 7px;">
                            <label class="control-label">Observação</label>
                        </div>
                        <div class="col-sm-9 form-group">
                            <textarea class="form-control" x-model="octMacula.oe.observacao" rows="3"
                                @input="salvarOctMacula()"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </form><br>
    </div>
</div>

{{-- OCT nervo óptico --}}
<div id="bloco-oct-nervo-optico" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">OCT de nervo óptico</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-oct-nervo-optico')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-oct-nervo-optico')"  data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-oct-nervo-optico')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-oct-nervo-optico" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="octNervoOptico.od"
                            @input="salvarOctNervoOptico()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="octNervoOptico.oe"
                            @input="salvarOctNervoOptico()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="octNervoOptico.oe = octNervoOptico.od; salvarOctNervoOptico();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>

{{-- OCT segmento anterior --}}
<div id="bloco-oct-segmento-anterior" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">OCT de segmento anterior</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-oct-segmento-anterior')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')"  data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-oct-segmento-anterior')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-oct-segmento-anterior" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="octSegmentoAnterior.od" @input="salvarOctSegmentoAnterior()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="octSegmentoAnterior.oe" @input="salvarOctSegmentoAnterior()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="octSegmentoAnterior.oe = octSegmentoAnterior.od; salvarOctSegmentoAnterior();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>

{{-- OCT-A --}}
<div id="bloco-oct-a" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">OCT-A</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-oct-a')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')"  data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-oct-a')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-oct-a" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="octA.od"
                            @input="salvarOctA()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="octA.oe"
                            @input="salvarOctA()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;" @click="octA.oe = octA.od; salvarOctA();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>

{{-- Topografia --}}
<div id="bloco-topografia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Topografia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-topografia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-topografia')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-topografia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-topografia" style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <div class="row">
                <div class="col-sm-12 form-group">
                    @include('rpclinica.prontuario_eletronico.partials.switch_toggle', [
                        'model' => 'topografia.visualizacaoSimplificada',
                        'label' => 'Visualização padrão simplificada',
                        'onClick' => 'salvarTopografia()',
                    ])
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6 form-group">
                    <label class="control-label">Aparelho</label>
                    <select class="form-control" x-model="topografia.aparelho" @change="salvarTopografia()">
                        <option value="">Selecione o tipo do aparelho</option>
                        @foreach (($aparelhoOlho ?? []) as $item)
                            <option value="{{ $item->id_aparelho }}">{{ $item->nm_aparelho }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                @foreach (['od' => 'Olho Direito', 'oe' => 'Olho Esquerdo'] as $olho => $letra)
                    <div class="col-sm-6">
                        <label class="control-label" style="margin-left: 20px;"><i class="fa fa-eye" aria-hidden="true"></i> <strong>{{ $letra }}</strong></label>

                        <div class="row" style="margin-bottom: 5px;">
                            <div class="col-sm-3"></div>
                            <div class="col-sm-3"><label class="control-label">Curvatura</label></div>
                            <div class="col-sm-3"><label class="control-label">Raio</label></div>
                            <div class="col-sm-3"><label class="control-label">Eixo</label></div>
                        </div>
                        @foreach (['k1' => 'K1', 'k2' => 'K2', 'kmax' => 'Kmax'] as $chave => $titulo)
                            <div class="row" style="margin-bottom: 7px;">
                                <div class="col-sm-3 form-group" style="padding-top: 7px; margin-bottom: 0; padding-right: 5px; padding-left: 5px;">
                                    <label class="control-label">{{ $titulo }}</label>
                                </div>
                                <div class="col-sm-3 form-group" style="margin-bottom: 0; padding-right: 5px; padding-left: 5px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.{{ $chave }}.curvatura"
                                        @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-3 form-group" style="margin-bottom: 0; padding-right: 5px; padding-left: 5px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.{{ $chave }}.raio"
                                        @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-3 form-group" style="margin-bottom: 0;  padding-left: 5px; ">
                                    <input type="text" class="form-control" style="width: 100%;"
                                        x-model="topografia.{{ $olho }}.{{ $chave }}.eixo"
                                        @input="salvarTopografia()">
                                </div>
                            </div>
                        @endforeach

                        <div x-show="!topografia.visualizacaoSimplificada">
                            <div class="row" >
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Kmédio
                                        (curv.)</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;" >
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.kmedio" @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Cilindro</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.cilindro" @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Esp. central
                                        córnea</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.esp_central_cornea"
                                        @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Diâmetro
                                        pupila</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.diametro_pupila"
                                        @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Diâmetro
                                        córnea</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.diametro_cornea"
                                        @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Âng. kappa</label>
                                </div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.ang_kappa" @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Âng. nasal</label>
                                </div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.ang_nasal" @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Âng.
                                        temporal</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.ang_temporal" @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">KPI</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control" x-model="topografia.{{ $olho }}.kpi"
                                        @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Impressão</label>
                                </div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.impressao" @input="salvarTopografia()">
                                </div>
                            </div>
                        </div>

                        <div x-show="topografia.visualizacaoSimplificada">
                            <div class="row">
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;"><label class="control-label">Cilindro</label></div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.cilindro" @input="salvarTopografia()">
                                </div>
                                <div class="col-sm-5 form-group" style="margin-bottom: 7px;" ><label class="control-label">Impressão</label>
                                </div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="topografia.{{ $olho }}.impressao" @input="salvarTopografia()">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </form>
    </div>
</div>


{{-- Tomografia de córnea (Pentacam) --}}
<div id="bloco-tomografia-corneana_pentacam" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Tomografia de córnea (Pentacam)</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-tomografia-corneana_pentacam')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-tomografia-corneana_pentacam')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-tomografia-corneana_pentacam" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="tomografiaCorneanaPentacam.od" @input="salvarTomografiaCorneanaPentacam()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="tomografiaCorneanaPentacam.oe" @input="salvarTomografiaCorneanaPentacam()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="tomografiaCorneanaPentacam.oe = tomografiaCorneanaPentacam.od; salvarTomografiaCorneanaPentacam();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Tomografia de córnea (Galilei) --}}
<div id="bloco-tomografia-corneana_galilei" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Tomografia de córnea (Galilei)</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-tomografia-corneana_galilei')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-tomografia-corneana_galilei')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-tomografia-corneana_galilei')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-tomografia-corneana_galilei" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                @foreach (['od' => 'Olho Direito', 'oe' => 'Olho Esquerdo'] as $olho => $letra)
                    <div class="col-sm-6">
                        <label class="control-label"><i class="fa fa-eye" aria-hidden="true"></i> <strong>{{ $letra }}</strong> </label>
                        <div class="row">
                            @foreach ([
                                'astigmatismo' => 'Astigmatismo',
                                'curvo' => 'Curvo',
                                'plano' => 'Plano',
                                'fino' => 'Fino',
                                'kappa' => 'Kappa',
                                'kpi' => 'KPI',
                                'kmax' => 'Kmax',
                                'kmedio' => 'K médio',
                            ] as $chave => $titulo)
                                <div class="col-sm-4 form-group" style="padding-top: 7px; margin-bottom: 0;">
                                    <label class="control-label">{{ $titulo }}</label>
                                </div>
                                <div class="col-sm-8 form-group" style="margin-bottom: 7px;">
                                    <input type="text" class="form-control"
                                        x-model="tomografiaCorneanaGalilei.{{ $olho }}.{{ $chave }}"
                                        @input="salvarTomografiaCorneanaGalilei()">
                                </div>
                            @endforeach
                            <div class="col-sm-4 form-group" style="padding-top: 7px; margin-bottom: 0;">
                                <label class="control-label">Laudo</label>
                            </div>
                            <div class="col-sm-8 form-group" style="margin-bottom: 0;">
                                <textarea class="form-control" rows="3"
                                    x-model="tomografiaCorneanaGalilei.{{ $olho }}.laudo"
                                    @input="salvarTomografiaCorneanaGalilei()"></textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </form><br>
    </div>
</div>

{{-- Microscopia especular de córnea --}}
<div id="bloco-microscopia-especular-corneana" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Microscopia especular de córnea</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-microscopia-especular-corneana')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-microscopia-especular-corneana')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-microscopia-especular-corneana')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-microscopia-especular-corneana" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="microscopiaEspecularCorneana.od"
                            @input="salvarMicroscopiaEspecularCorneana()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="microscopiaEspecularCorneana.oe"
                            @input="salvarMicroscopiaEspecularCorneana()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="microscopiaEspecularCorneana.oe = microscopiaEspecularCorneana.od; salvarMicroscopiaEspecularCorneana();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Indocianinografia (ICG) --}}
<div id="bloco-indocianinografia-icg" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Indocianinografia (ICG)</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-indocianinografia-icg')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-indocianinografia-icg')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-indocianinografia-icg" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="indocianinografiaIcg.od" @input="salvarIndocianinografiaIcg()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="indocianinografiaIcg.oe" @input="salvarIndocianinografiaIcg()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="indocianinografiaIcg.oe = indocianinografiaIcg.od; salvarIndocianinografiaIcg();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Angiofluoresceinografia (AFG) --}}
<div id="bloco-angiofluoresceinografia-afg" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Angiofluoresceinografia (AFG)</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-angiofluoresceinografia-afg')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-angiofluoresceinografia-afg')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-angiofluoresceinografia-afg')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-angiofluoresceinografia-afg" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="angiofluoresceinografiaAfg.od" @input="salvarAngiofluoresceinografiaAfg()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="angiofluoresceinografiaAfg.oe" @input="salvarAngiofluoresceinografiaAfg()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="angiofluoresceinografiaAfg.oe = angiofluoresceinografiaAfg.od; salvarAngiofluoresceinografiaAfg();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- USG ocular --}}
<div id="bloco-usg-ocular" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">USG ocular</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-usg-ocular')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-usg-ocular')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-usg-ocular" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="usgOcular.od"
                            @input="salvarUsgOcular()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado" x-model="usgOcular.oe"
                            @input="salvarUsgOcular()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;" @click="usgOcular.oe = usgOcular.od; salvarUsgOcular();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Eletrorretinograma (ERG campo total) --}}
<div id="bloco-eletrorretinograma-erg-campo-total" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Eletrorretinograma (ERG campo total)</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-eletrorretinograma-erg-campo-total')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-eletrorretinograma-erg-campo-total')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-eletrorretinograma-erg-campo-total" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="eletrorretinogramaErgCampoTotal.od"
                            @input="salvarEletrorretinogramaErgCampoTotal()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="eletrorretinogramaErgCampoTotal.oe"
                            @input="salvarEletrorretinogramaErgCampoTotal()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="eletrorretinogramaErgCampoTotal.oe = eletrorretinogramaErgCampoTotal.od; salvarEletrorretinogramaErgCampoTotal();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- ERG multifocal --}}
<div id="bloco-eletrorretinograma-erg-multifocal" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Eletrorretinograma (ERG multifocal)</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-eletrorretinograma-erg-multifocal')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-eletrorretinograma-erg-multifocal')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-eletrorretinograma-erg-multifocal" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="eletrorretinogramaErgMultifocal.od"
                            @input="salvarEletrorretinogramaErgMultifocal()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="eletrorretinogramaErgMultifocal.oe"
                            @input="salvarEletrorretinogramaErgMultifocal()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="eletrorretinogramaErgMultifocal.oe = eletrorretinogramaErgMultifocal.od; salvarEletrorretinogramaErgMultifocal();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Potencial visual evocado (PVE) --}}
<div id="bloco-potencial-visual-evocado-pve" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Potencial visual evocado (PVE)</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-potencial-visual-evocado-pve')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-potencial-visual-evocado-pve')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-potencial-visual-evocado-pve" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="potencialVisualEvocadoPve.od" @input="salvarPotencialVisualEvocadoPve()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="potencialVisualEvocadoPve.oe" @input="salvarPotencialVisualEvocadoPve()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="potencialVisualEvocadoPve.oe = potencialVisualEvocadoPve.od; salvarPotencialVisualEvocadoPve();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- PVE de varredura --}}
<div id="bloco-pve-de-varredura" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">PVE de varredura</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-pve-de-varredura')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-pve-de-varredura')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-pve-de-varredura" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="pveVarredura.od" @input="salvarPveVarredura()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="pveVarredura.oe" @input="salvarPveVarredura()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="pveVarredura.oe = pveVarredura.od; salvarPveVarredura();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Potencial de acuidade macular --}}
<div id="bloco-potencial-acuidade-macular" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Potencial de acuidade macular</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-potencial-acuidade-macular')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-potencial-acuidade-macular')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-potencial-acuidade-macular')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-potencial-acuidade-macular" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="potencialAcuidadeMacular.od" @input="salvarPotencialAcuidadeMacular()">
                    </div>
                </div>
                <div class="col-sm-5 form-group" style="margin-bottom: 0;">
                    <div class="input-group">
                        <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                        <input type="text" class="form-control" placeholder="Resultado"
                            x-model="potencialAcuidadeMacular.oe" @input="salvarPotencialAcuidadeMacular()">
                    </div>
                </div>
                <div class="col-sm-2 form-group" style="padding-top: 8px; padding-left: 2px; margin-bottom: 0;">
                    <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                        style="cursor: pointer;"
                        @click="potencialAcuidadeMacular.oe = potencialAcuidadeMacular.od; salvarPotencialAcuidadeMacular();"></i>
                </div>
            </div>
        </form><br>
    </div>
</div>


{{-- Ceratometria --}}
<div id="bloco-ceratometria" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Ceratometria</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-ceratometria')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('bloco-ceratometria')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-ceratometria')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-ceratometria" style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <div class="row">
                <div class="col-sm-6 form-group" style="position: relative;">
                    <label class="control-label">Aparelho de medição</label>
                    <div class="input-group">
                        <input type="text" class="form-control" autocomplete="off"
                            placeholder="Aparelho de medição" x-model="ceratometriaAparelhoBusca"
                            @focus="ceratometriaAparelhoAberto = true" @input="ceratometriaAparelhoAberto = true"
                            @click.outside="ceratometriaAparelhoAberto = false">
                        <span class="input-group-addon"><i class="fa fa-caret-down"
                                style="margin-right: 0px;"></i></span>
                    </div>
                    <ul class="prontuario-antecedente-dropdown" x-show="ceratometriaAparelhoAberto"
                        style="display: none;">
                        <template x-if="!ceratometriaAparelhoExiste()">
                            <li class="prontuario-antecedente-add" @click="adicionarCeratometriaAparelho()">
                                <i class="fa fa-plus"></i> Adicionar "<span x-text="ceratometriaAparelhoBusca"></span>"
                            </li>
                        </template>
                        <template x-for="item in ceratometriaAparelhoFiltrados()" :key="item.id">
                            <li @click="selecionarCeratometriaAparelho(item)" x-text="item.nm_aparelho"></li>
                        </template>
                    </ul>
                </div>
            </div>

            <div class="row">
                @foreach (['od' => 'Olho Direito', 'oe' => 'Olho Esquerdo'] as $olho => $letra)
                    <div class="col-sm-6">
                        <label class="control-label" style="margin-bottom: 25px; margin-left: 20px; "><i class="fa fa-eye" aria-hidden="true"></i> <strong> {{ $letra }} </strong></label>
                        <div class="row">
                            @foreach ([
                                'k1_curvatura' => 'K1 — Curvatura',
                                'k1_eixo' => 'K1 — Eixo',
                                'k2_curvatura' => 'K2 — Curvatura',
                                'k2_eixo' => 'K2 — Eixo',
                                'cilindro_curvatura' => 'Cilindro — Curvatura',
                                'cilindro_eixo' => 'Cilindro — Eixo',
                                'kmax' => 'Kmax',
                                'impressao' => 'Impressão',
                            ] as $chave => $titulo)
                                <div class="col-sm-5 form-group" style="  margin-bottom: 7px; padding-right: 0px;">
                                    <label class="control-label">{{ $titulo }}</label>
                                </div>
                                <div class="col-sm-7 form-group" style="margin-bottom: 7px; padding-left: 0px;">
                                    <input type="text" class="form-control"
                                        x-model="ceratometria.{{ $olho }}.{{ $chave }}"
                                        @input="salvarCeratometria()">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </form><br>
    </div>
</div>

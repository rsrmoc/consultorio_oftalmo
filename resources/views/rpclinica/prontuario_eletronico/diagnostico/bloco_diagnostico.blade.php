<h3 class="prontuario-section-title" style=" padding-left: 25px;">Diagnóstico</h3>

{{-- Hipótese diagnóstica --}}
<div id="bloco-hipotese-diagnostica" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Hipótese diagnóstica</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-hipotese-diagnostica')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);"  x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-hipotese-diagnostica')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="adicionarDiagnostico" id="form-hipotese-diagnostica"
            style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <template x-if="prontuario.diagnosticos.length <= 0">
                <p class="text-muted">Nenhum item.</p>
            </template>
            <template x-if="prontuario.diagnosticos.length > 0">
                <div>
                    <template x-for="item in prontuario.diagnosticos" :key="item.id">
                        <div
                            style=" background: #fbfbfb; border-color: #e5e7eb;position: relative; border: 1px solid #eee; border-radius: 6px; padding: 10px 70px 10px 12px; margin-bottom: 10px;">
                            <a href="javascript:void(0);"
                                style="position: absolute; top: 10px; right: 12px; color: #009688;"
                                @click="removerDiagnostico(item.id)">Remover</a>
                            <div style="max-height: 160px; overflow-y: auto; border-left: 3px solid #dbf5f3; padding-left: 10px;"
                                x-html="item.conteudo"></div>
                        </div>
                    </template>
                </div>
            </template>

            <div class="form-group">
                <textarea class="summernote-prontuario" name="hipotese_diagnostica" data-placeholder="Digite o conteúdo..."></textarea>
            </div>
            <button type="submit" class="btn btn-success btn-rounded" style="  ">
                <i class="fa fa-plus"></i> Adicionar Diagnóstico
            </button>
        </form>
    </div>
</div>


{{-- CID-10 --}}
<div id="bloco-cid" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">CID-10</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip" x-on:click="modalHistorico('bloco-cid')"
                        title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-cid')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form id="form-cid" style="margin-left: 15px; margin-right: 15px;" x-on:submit.prevent>
            @csrf

            <div class="form-group" style="position: relative;">
                <label class="control-label">Informe o CID</label>
                <input type="text" class="form-control" autocomplete="off" x-model="cidBusca"
                    @focus="cidBuscaAberto = true" @input="buscarCid()" @click.outside="cidBuscaAberto = false"
                    placeholder="Buscar CID (código ou descrição)">

                <ul class="prontuario-antecedente-dropdown" x-show="cidBuscaAberto && cidResultados.length > 0"
                    style="display: none;">
                    <template x-for="item in cidResultados" :key="item.cd_cid">
                        <li @click="adicionarCid(item)" x-text="item.cd_cid + ' - ' + item.ds_cid"></li>
                    </template>
                </ul>
            </div>

            <template x-if="prontuario.cids.length > 0">
                <div>
                    <template x-for="item in prontuario.cids" :key="item.id">
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; border: 1px solid #eee; border-radius: 6px; padding: 10px 12px; margin-bottom: 10px; background: #fbfbfb; border-color: #e5e7eb;">
                            <span x-text="item.cd_cid + ' - ' + item.ds_cid"></span>
                            <div style="display: flex; align-items: center; gap: 14px; white-space: nowrap;">
                                <template x-if="item.predominante">
                                    <span class="label"
                                        style="background: #009688; padding: 5px 10px; border-radius: 12px;">Predominante</span>
                                </template>
                                <template x-if="!item.predominante">
                                    <button type="button" class="btn btn-default btn-xs" style="border-radius: 12px; font-size: 10px; padding: 3px; padding-left: 6px; padding-right: 6px; font-weight: bold;"
                                        @click="tornarPredominanteCid(item.id)">Tornar predominante
                                    </button>
                                </template>
                                <a href="javascript:void(0);" style="color: #0a433d;"
                                    @click="removerCid(item.id)">Remover</a>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="prontuario.cids.length <= 0">
                <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px;">
                    <div style="font-weight: bold;">Nenhum item adicionado</div>
                    <div class="text-muted">Preencha o formulário acima e clique em Adicionar.</div>
                </div>
            </template>
        </form>
    </div>
</div>

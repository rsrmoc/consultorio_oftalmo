<h3 class="prontuario-section-title" style=" padding-left: 25px;">Informações cirúrgicas</h3>

{{-- Dados da cirurgia --}}
<div id="bloco-dados-cirurgia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Dados da cirurgia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-dados-cirurgia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-dados-cirurgia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="storeDadosCirurgia" id="form-dados-cirurgia" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-md-7" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Cirurgia</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="dadosCirurgiaBusca" @focus="dadosCirurgiaAberto = true"
                                @input="dadosCirurgiaAberto = true; dadosCirurgiaId = null"
                                @click.outside="dadosCirurgiaAberto = false" placeholder="Pesquisar">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="dadosCirurgiaAberto" style="display: none;">
                            <template x-if="!dadosCirurgiaExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarNovaDadosCirurgia()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="dadosCirurgiaBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in dadosCirurgiaFiltradas()" :key="item.id">
                                <li @click="selecionarDadosCirurgia(item)" x-text="item.descricao"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Lateralidade</label>
                        <select class="form-control" x-model="dadosCirurgiaLateralidade" style="width: 100%;">
                            <option value="ambos">Ambos os olhos</option>
                            <option value="od">Olho direito</option>
                            <option value="oe">Olho esquerdo</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn  " style="width: 100%; background: #eefdf4; color: #237b6c; border: none;">
                        <i class="fa fa-plus"></i> <span x-text="dadosCirurgiaEditId ? 'Salvar' : 'Adicionar'"></span>
                    </button>
                </div>
            </div>

            <template x-if="prontuario.dadosCirurgia.length > 0">
                <div>
                    <label class="control-label">Adicionados
                        <span class="badge" style="background: #eefdf4; color: #237b6c; font-weight: 900;" x-text="prontuario.dadosCirurgia.length"></span>
                    </label>
                    <template x-for="(item, idx) in prontuario.dadosCirurgia" :key="item.id">
                        <div class="prontuario-dados-cirurgia-item" style=" background: #fbfbfb;border-color: #e5e7eb; display: flex; align-items: center; border: 1px solid #eee; border-radius: 6px; padding: 10px 12px; margin-bottom: 8px;">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: #f1f2f6; color: #6b7280; font-size: 12px; margin-right: 12px; flex-shrink: 0;" x-text="idx + 1"></span>
                            <div style="flex: 1;">
                                <div style="font-weight: bold;" x-text="item.cirurgia"></div>
                                <div class="text-muted" style="font-size: 12px;"
                                    x-text="(item.lateralidade=='od') ? 'Olho direito' : (item.lateralidade=='oe') ? 'Olho esquerdo' : 'Ambos os olhos'"></div>
                            </div>
                            <a href="javascript:void(0);" style="margin-right: 10px;" @click="editarDadosCirurgia(item)" title="Editar">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="javascript:void(0);" @click="deleteDadosCirurgia(item.id)" title="Excluir">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="prontuario.dadosCirurgia.length <= 0">
                <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px;">
                    <div style="font-weight: bold;">Nenhum item adicionado</div>
                    <div class="text-muted">Preencha o formulário acima e clique em Adicionar.</div>
                </div>
            </template>
        </form>
    </div>
</div>


{{-- Anestesia --}}
<div id="bloco-anestesia" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Anestesia</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-anestesia')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-anestesia')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="storeDadosAnestesia" id="form-anestesia" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-md-7" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Anestesia</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="dadosAnestesiaBusca" @focus="dadosAnestesiaAberto = true"
                                @input="dadosAnestesiaAberto = true; dadosAnestesiaId = null"
                                @click.outside="dadosAnestesiaAberto = false" placeholder="Pesquisar">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="dadosAnestesiaAberto" style="display: none;">
                            <template x-if="!dadosAnestesiaExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarNovaDadosAnestesia()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="dadosAnestesiaBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in dadosAnestesiaFiltradas()" :key="item.id">
                                <li @click="selecionarDadosAnestesia(item)" x-text="item.nm_anestesia"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Anestesista</label>
                        <input type="text" class="form-control" x-model="dadosAnestesiaAnestesista">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn btn-sm" style="width: 100%; background: #eefdf4; color: #237b6c; border: none;">
                        <i class="fa fa-plus"></i>  <span x-text="dadosAnestesiaEditId ? 'Salvar' : 'Adicionar'"></span>
                    </button>
                </div>
            </div>

            <template x-if="prontuario.dadosAnestesia.length > 0">
                <div>
                    <label class="control-label">Adicionados
                        <span class="badge" style="background: #eefdf4; color: #237b6c; font-weight: bold;" x-text="prontuario.dadosAnestesia.length"></span>
                    </label>
                    <template x-for="(item, idx) in prontuario.dadosAnestesia" :key="item.id">
                        <div style="background: #fbfbfb; border-color: #e5e7eb; display: flex; align-items: center; border: 1px solid #eee; border-radius: 6px; padding: 10px 12px; margin-bottom: 8px;">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: #f1f2f6; color: #6b7280; font-size: 12px; margin-right: 12px; flex-shrink: 0;" x-text="idx + 1"></span>
                            <div style="flex: 1;">
                                <div style="font-weight: bold;" x-text="item.anestesia"></div>
                                <template x-if="item.anestesista">
                                    <div class="text-muted" style="font-size: 12px;" x-text="'Anestesista: ' + item.anestesista"></div>
                                </template>
                            </div>
                            <a href="javascript:void(0);" style="margin-right: 10px;" @click="editarDadosAnestesia(item)" title="Editar">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="javascript:void(0);" @click="deleteDadosAnestesia(item.id)" title="Excluir">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="prontuario.dadosAnestesia.length <= 0">
                <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px;">
                    <div style="font-weight: bold;">Nenhum item adicionado</div>
                    <div class="text-muted">Preencha o formulário acima e clique em Adicionar.</div>
                </div>
            </template>
        </form>
    </div>
</div>


{{-- Produtos utilizados --}}
<div id="bloco-produtos-utilizados" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Produtos utilizados</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-produtos-utilizados')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-produtos-utilizados')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="storeProdutoUtilizado" id="form-produtos-utilizados" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-md-7" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Produto</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="produtoUtilizadoBusca" @focus="produtoUtilizadoAberto = true"
                                @input="produtoUtilizadoAberto = true; produtoUtilizadoId = null"
                                @click.outside="produtoUtilizadoAberto = false" placeholder="Pesquisar">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="produtoUtilizadoAberto" style="display: none;">
                            <template x-if="!produtoUtilizadoExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarNovoProdutoUtilizado()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="produtoUtilizadoBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in produtosUtilizadosFiltrados()" :key="item.id">
                                <li @click="selecionarProdutoUtilizado(item)" x-text="item.nm_produto"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Quantidade</label>
                        <input type="number" class="form-control" x-model="produtoUtilizadoQuantidade">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn btn-sm" :disabled="!produtoUtilizadoId" style="width: 100%; background: #eefdf4; color: #237b6c; border: none;">
                        <i class="fa fa-plus"></i> <span x-text="produtoUtilizadoEditId ? 'Salvar' : 'Adicionar'"></span>
                    </button>

                </div>
            </div>

            <template x-if="prontuario.produtosUtilizados.length > 0">
                <div>
                    <label class="control-label">Adicionados
                        <span class="badge" style="background: #eefdf4; color: #237b6c; font-weight: bold;" x-text="prontuario.produtosUtilizados.length"></span>
                    </label>
                    <template x-for="(item, idx) in prontuario.produtosUtilizados" :key="item.id">
                        <div style="background: #fbfbfb; border-color: #e5e7eb; display: flex; align-items: center; border: 1px solid #eee; border-radius: 6px; padding: 10px 12px; margin-bottom: 8px;">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: #f1f2f6; color: #6b7280; font-size: 12px; margin-right: 12px; flex-shrink: 0;" x-text="idx + 1"></span>
                            <div style="flex: 1;">
                                <div style="font-weight: bold;" x-text="item.produto"></div>
                                <template x-if="item.quantidade !== null && item.quantidade !== ''">
                                    <div class="text-muted" style="font-size: 12px;" x-text="'Quantidade: ' + item.quantidade"></div>
                                </template>
                            </div>
                            <a href="javascript:void(0);" style="margin-right: 10px;" @click="editarProdutoUtilizado(item)" title="Editar">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="javascript:void(0);" @click="deleteProdutoUtilizado(item.id)" title="Excluir">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="prontuario.produtosUtilizados.length <= 0">
                <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px;">
                    <div style="font-weight: bold;">Nenhum item adicionado</div>
                    <div class="text-muted">Preencha o formulário acima e clique em Adicionar.</div>
                </div>
            </template>
        </form><br>
    </div>
</div>


{{-- Patologia a ser tratada --}}
<div id="bloco-patologia-tratada" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Patologia a ser tratada</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-patologia-tratada')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-patologia-tratada')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="storePatologiaTratada" id="form-patologia-tratada" style="margin-left: 15px; margin-right: 15px;">
            @csrf
            <div class="row">
                <div class="col-md-7" style="padding-right: 0;">
                    <div class="form-group" style="position: relative;">
                        <label class="control-label">Patologia</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="patologiaBusca" @focus="patologiaAberto = true"
                                @input="patologiaAberto = true; patologiaId = null"
                                @click.outside="patologiaAberto = false" placeholder="Pesquisar">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="patologiaAberto" style="display: none;">
                            <template x-if="!patologiaExiste()">
                                <li class="prontuario-antecedente-add" @click="adicionarNovaPatologia()">
                                    <i class="fa fa-plus"></i> Adicionar "<span x-text="patologiaBusca"></span>"
                                </li>
                            </template>
                            <template x-for="item in patologiaFiltradas()" :key="item.id">
                                <li @click="selecionarPatologia(item)" x-text="item.descricao"></li>
                            </template>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3" style="padding-right: 0;">
                    <div class="form-group">
                        <label class="control-label">Lateralidade</label>
                        <select class="form-control" x-model="patologiaLateralidade" style="width: 100%;">
                            <option value="ambos">Ambos os olhos</option>
                            <option value="od">Olho direito</option>
                            <option value="oe">Olho esquerdo</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="submit" class="btn btn-sm" style="width: 100%; background: #eefdf4; color: #237b6c; border: none;">
                       <i class="fa fa-plus"></i> <span x-text="patologiaEditId ? 'Salvar' : 'Adicionar'"></span>
                    </button>

                </div>
            </div>

            <div class="row">
                <div class="col-md-12 form-group">
                    <label class="control-label">Comentário</label>
                    <textarea class="form-control" rows="4" x-model="patologiaComentario"></textarea>
                </div>
            </div>

            <template x-if="prontuario.patologiaTratada.length > 0">
                <div>
                    <label class="control-label">Adicionados
                        <span class="badge" style="background: #eefdf4; color: #237b6c; font-weight: bold;" x-text="prontuario.patologiaTratada.length"></span>
                    </label>
                    <template x-for="(item, idx) in prontuario.patologiaTratada" :key="item.id">
                        <div style="background: #fbfbfb; border-color: #e5e7eb; display: flex; align-items: flex-start; border: 1px solid #eee; border-radius: 6px; padding: 10px 12px; margin-bottom: 8px;">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: #f1f2f6; color: #6b7280; font-size: 12px; margin-right: 12px; flex-shrink: 0;" x-text="idx + 1"></span>
                            <div style="flex: 1;">
                                <div style="font-weight: bold;" x-text="item.patologia"></div>
                                <div class="text-muted" style="font-size: 12px;"
                                    x-text="(item.lateralidade=='od') ? 'Olho direito' : (item.lateralidade=='oe') ? 'Olho esquerdo' : 'Ambos os olhos'"></div>
                                <template x-if="item.comentario">
                                    <div style="white-space: pre-line;" x-text="item.comentario"></div>
                                </template>
                            </div>
                            <a href="javascript:void(0);" style="margin-right: 10px;" @click="editarPatologiaTratada(item)" title="Editar">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="javascript:void(0);" @click="deletePatologiaTratada(item.id)" title="Excluir">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="prontuario.patologiaTratada.length <= 0">
                <div style="border: 1px solid #eee; border-radius: 6px; padding: 12px;">
                    <div style="font-weight: bold;">Nenhum item adicionado</div>
                    <div class="text-muted">Preencha o formulário acima e clique em Adicionar.</div>
                </div>
            </template>
        </form>
    </div>
</div>


{{-- Anotação cirúrgica --}}
<div id="bloco-anotacao-cirurgica" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Anotação cirúrgica</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-anotacao-cirurgica')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-anotacao-cirurgica')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="adicionarAnotacaoCirurgica" id="form-anotacao-cirurgica" style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <template x-if="prontuario.anotacaoCirurgica.length <= 0">
                <p class="text-muted">Nenhuma anotação.</p>
            </template>
            <template x-if="prontuario.anotacaoCirurgica.length > 0">
                <div>
                    <template x-for="item in prontuario.anotacaoCirurgica" :key="item.id">
                        <div style="background: #fbfbfb; border-color: #e5e7eb; position: relative; border: 1px solid #eee; border-radius: 6px; padding: 10px 70px 10px 12px; margin-bottom: 10px;">
                            <a href="javascript:void(0);" style="position: absolute; top: 10px; right: 12px; color: #009688;"
                                @click="removerAnotacaoCirurgica(item.id)">Remover</a>
                            <div style="max-height: 160px; overflow-y: auto; border-left: 3px solid #dbf5f3; padding-left: 10px;"
                                x-html="item.conteudo"></div>
                        </div>
                    </template>
                </div>
            </template>

            <div class="row">
                <div class="col-md-7" style="position: relative;">
                    <div class="form-group" style="margin-bottom: 5px;">
                        <label class="control-label">Modelo de anotação</label>
                        <div class="input-group">
                            <input type="text" class="form-control" autocomplete="off"
                                x-model="anotacaoCirurgicaModeloBusca" @focus="anotacaoCirurgicaModeloAberto = true"
                                @input="anotacaoCirurgicaModeloAberto = true; anotacaoCirurgicaModeloId = null"
                                @click.outside="anotacaoCirurgicaModeloAberto = false" placeholder="Pesquisar modelo">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                        </div>

                        <ul class="prontuario-antecedente-dropdown" x-show="anotacaoCirurgicaModeloAberto" style="display: none;">
                            <template x-for="item in templatesAnotacaoCirurgicaFiltrados()" :key="item.id">
                                <li @click="selecionarTemplateAnotacaoCirurgica(item)" x-text="item.name"></li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 form-group" style="display: flex; gap: 8px;">
                    <button type="button" class="btn btn-default btn-xs" style=" color: #009688; padding-left: 10px; padding-right: 10px;" @click="abrirModalCriarTemplate()">
                        <i class="fa fa-plus"></i> Criar modelo
                    </button>
                    <template x-if="anotacaoCirurgicaModeloId">
                        <button type="button" class="btn btn-default btn-xs" style="color: #4f63d2; padding-left: 10px; padding-right: 10px;" @click="abrirModalEditarTemplate()">
                            <i class="fa fa-pencil"></i> Editar modelo
                        </button>
                    </template>
                    <template x-if="anotacaoCirurgicaModeloId">
                        <button type="button" class="btn btn-default btn-xs" style="color: #d9534f; padding-left: 10px; padding-right: 10px;" @click="excluirTemplateSelecionado()">
                            <i class="fa fa-trash"></i> Excluir modelo
                        </button>
                    </template>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 form-group">
                    <label class="control-label">Anotação</label>
                    <textarea class="summernote-prontuario"  name="anotacao_cirurgica" data-placeholder="Digite o conteúdo..."></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-rounded" style="  ">
              <i class="fa fa-plus"></i> Adicionar anotação
            </button>
        </form>
    </div>
</div>


{{-- Intercorrências --}}
<div id="bloco-intercorrencias" class="panel panel-white prontuario-scroll-target">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <h3 class="panel-title">Intercorrências</h3>
                <div class="panel-control">
                    <a href="javascript:void(0);" data-toggle="tooltip"
                        x-on:click="modalHistorico('bloco-intercorrencias')" title="Histórico">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" x-on:click="impressaoDocumentos('registro_atendimento_clinico')" data-toggle="tooltip" title="Imprimir">
                        <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    </a>
                    <a href="javascript:void(0);" data-toggle="tooltip" title="Excluir" x-on:click="excluirFormulario('bloco-intercorrencias')">
                        <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form x-on:submit.prevent="adicionarIntercorrencia" id="form-intercorrencias" style="margin-left: 15px; margin-right: 15px;">
            @csrf

            <template x-if="prontuario.intercorrencias.length <= 0">
                <p class="text-muted">Nenhuma intercorrência.</p>
            </template>
            <template x-if="prontuario.intercorrencias.length > 0">
                <div>


                    <template x-for="item in prontuario.intercorrencias" :key="item.id">
                        <div style=" background: #fbfbfb; border-color: #e5e7eb;position: relative; border: 1px solid #eee; border-radius: 6px; padding: 10px 70px 10px 12px; margin-bottom: 10px;">
                            <a href="javascript:void(0);" style="position: absolute; top: 10px; right: 12px; color: #009688;"
                                @click="removerIntercorrencia(item.id)">Remover</a>
                             <div style="max-height: 160px; overflow-y: auto; border-left: 3px solid #dbf5f3; padding-left: 10px;"
                                x-html="item.conteudo"></div>
                        </div>
                    </template>
                </div>
            </template>

            <div class="form-group">
                <textarea class="summernote-prontuario" name="intercorrencias" data-placeholder="Digite o conteúdo..."></textarea>
            </div>
            <button type="submit" class="btn btn-success btn-rounded" style="  ">
              <i class="fa fa-plus"></i> Adicionar Intercorrência
            </button>
        </form>
    </div>
</div>

@extends('rpclinica.layout.layout')

@section('content')
    <!-- conteudo da pagina -->
    <div class="page-title">

        <div class="row">
            <div class="col-md-10 ">
                <h3>Relação de Saída</h3>
                <div class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('estoque.entrada.listar') }}">Relação</a></li>
                    </ol>
                </div>
            </div>
            <div class="col-md-2" style="text-align: right; ">
                <div class="row">
                    <div class="col-md-6 col-md-offset-6" style="text-align: right;">

                        <div class="btn-group">

                            <a href="{{ route('estoque.saida.create') }}" class="btn btn-default" data-toggle="tooltip"
                                data-placement="top" title="" data-original-title="Cadastrar Saida de Estoque">
                                <span aria-hidden="true" class="icon-note"></span>
                            </a>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .readonly {
            background-color: #eee;
            opacity: 1;
        }


    </style>
    <div id="main-wrapper" x-data="app">
        <div class="col-md-12 " style="padding-right: 0px;padding-left: 0px;">
            <div class="panel panel-white"><br>

                <div class="panel-body">
                    <form id="form-parametros-saida-estoque" x-on:submit.prevent="getPage">
                        <div class="row">
                            <div class="col-md-3 " style="padding-right: 0px;padding-left: 0px;">
                                <div class="col-md-6 " style="padding-right: 5px;padding-left: 5px;">
                                    <div class="form-group">
                                        <label for="fname" class="mat-label">Data Inicial <span class="red normal">
                                                *</span></label>
                                        <input type="date" name="dti" required class="form-control"
                                            value="{{ $request['dti'] }}">
                                    </div>
                                </div>
                                <div class="col-md-6 " style="padding-right: 5px;padding-left: 5px;">
                                    <div class="form-group">
                                        <label for="fname" class="mat-label">Data Final <span class="red normal">
                                                *</span></label>
                                        <input type="date" name="dtf" required class="form-control"
                                            value="{{ $request['dtf'] }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Setor <span class="red normal"> *</span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%" id="select-formularios"
                                    name="setor">
                                    <option value="">Todos Setores</option>
                                    @foreach ($setores as $setor)
                                        <option value="{{ $setor->cd_setor }}"
                                            @if (request()->query('setor') == $setor->cd_setor) selected @endif>
                                            {{ $setor->nm_setor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Estoque <span class="red normal"> *</span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%" id="select-formularios"
                                    name="estoque">
                                    <option value="">Todos Estoques</option>
                                    @foreach ($estoques as $estoque)
                                        <option value="{{ $estoque->cd_estoque }}"
                                            @if (request()->query('estoque') == $estoque->cd_estoque) selected @endif>
                                            {{ $estoque->nm_estoque }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1 " style="padding-right: 5px;padding-left: 5px;">
                                <div class="form-group">
                                    <label for="fname" class="mat-label">Atendimento<span
                                            class="red normal"></span></label>
                                    <input type="text" name="oc" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-1 " style="padding-right: 5px;padding-left: 5px;">
                                <div class="form-group">
                                    <label for="fname" class="mat-label">Nr.Doc.<span class="red normal"></span></label>
                                    <input type="text" name="nr_doc" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-xs-1" style=" padding-left: 5px;">
                                <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 24px;"
                                    x-html="buttonPesquisar">

                                </button>
                            </div>
                        </div>
                    </form>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Codigo</th>
                                <th>Tipo</th>
                                <th>Data</th>
                                <th>Nr.Doc</th>
                                <th>Atendimento</th>
                                <th>Setor</th>
                                <th>Estoque</th>
                                <th class="text-right">Qtde.</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>

                        <tr x-show="loadingPesq">
                            <td colspan="8">
                                <div class="line">
                                    <div class="loading"></div>
                                    <span>Processando Informação...</span>
                                </div>
                            </td>
                        </tr>

                        <template x-if="paginatedData">
                            <template x-for=" (query, index)  in paginatedData">

                                <tr x-show="!loadingPesq" x-bind:id="`saida-${query.cd_solicitacao}`">
                                    <th>
                                        <span x-html="query.cd_solicitacao ?? '--'"></span>
                                    </th>
                                    <td>
                                        <span
                                            x-text="query.tp_solicitacao ? (query.tp_solicitacao.charAt(0).toUpperCase() + query.tp_solicitacao.slice(1).toLowerCase()) : '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.dt_saida? formatDate(query.dt_saida) : '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.nr_doc ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.cd_agendamento ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.setor?.nm_setor ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.estoque?.nm_estoque ?? '--'"></span>
                                    </td>
                                    <th class="text-right">
                                        <span
                                            x-html="formatMoney((query.entrada_produtos ?? []).reduce((total, mov) => total + (parseFloat(mov.qtde) || 0), 0))"></span>
                                    </th>

                                    <td class="text-center">


                                        <div class="btn-group">

                                            <template x-if="query.tp_solicitacao === 'saida'">
                                            <a href="javascript:void(0);"
                                                x-on:click.prevent="modalDevolucao({idx: index, dados: query})" data-toggle="tooltip"
                                                data-placement="top" title="Devolução de Produtos"
                                                class="btn btn-primary js-tooltip">
                                                <i class="fa fa-share-square-o"></i>
                                            </a>
                                            </template>
                                            <template x-if="query.tp_solicitacao === 'devolucao'">
                                                <a href="javascript:void(0);"
                                                    x-on:click.prevent="#" data-toggle="tooltip"
                                                    data-placement="top" title="Devolução de Produtos"
                                                    class="btn btn-default js-tooltip" style="cursor: not-allowed;" disabled>
                                                    <i class="fa fa-share-square-o"></i>
                                                </a>
                                            </template>

                                            <template x-if="query.tp_solicitacao === 'saida'">
                                                <a x-bind:href="`/rpclinica/estoque-saida-edit/${query.cd_solicitacao}`"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Editar Saída de Produtos" class="btn btn-success">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            </template>
                                            <template x-if="query.tp_solicitacao === 'devolucao'">
                                                <a x-bind:href="#"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Editar Devolução de Produtos" class="btn btn-default js-tooltip" style="cursor: not-allowed;" disabled>
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            </template>
                                            <button
                                                x-bind:onclick="`delete_cadastro('/rpclinica/estoque-saida-delete/${query.cd_solicitacao}', '#saida-${query.cd_solicitacao}')`"
                                                data-toggle="tooltip" data-placement="top"
                                                title="Excluir Saída de Produtos" class="btn btn-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                            </template>
                        </template>

                    </table>
                    <!-- Botões de Paginação -->
                    <div align="right">

                        <ul class="pagination" style="border-radius: 4px; margin-bottom: 0px;">
                            <li>
                                <button type="button" class="btn btn-default" @click="goToPage(1)"
                                    style="border-radius: 4px 0px 0px 4px;" :disabled="currentPage === 1">
                                    <i class="fa fa-angle-double-left"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-default" @click="previousPage()"
                                    :disabled="currentPage === 1">
                                    <i class="fa fa-angle-left"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-default" @click="nextPage()"
                                    :disabled="currentPage === totalPages">
                                    <i class="fa fa-angle-right"></i>

                                </button>
                            </li>
                            <li>
                                <button type="button" class="btn btn-default" @click="goToPage(totalPages)"
                                    style="border-radius: 0px 4px 4px 0px;" :disabled="currentPage === totalPages">
                                    <i class="fa fa-angle-double-right"></i>
                                </button>
                            </li>

                        </ul><br>
                        <span style="font-style: italic"
                            x-html="'<strong>Pagina </strong> ' + currentPage + ' <strong> de </strong> ' + totalPages">
                        </span> <br>
                        <span style="font-style: italic" x-html="'<strong>Total de Linhas</strong> ' + totalLinhas ">
                        </span>

                    </div>

                    <div class="modal fade bs-example-modal-lg" id="modal-devolucao" tabindex="-1" role="dialog"
                        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                            aria-hidden="true">×</span></button>
                                    <h4 class="modal-title" id="myLargeModalLabel"
                                        x-text="dadosModal ? ('#Saida ' + (dadosModal.cd_solicitacao ?? '')) : 'Saída de Produtos'"></h4>
                                </div>
                                <form id="form-devolucao" x-on:submit.prevent="submitDevolucao">
                                <div class="modal-body">
                                    <form id="form-devolucao" x-on:submit.prevent="submitDevolucao">
                                        <template x-if="dadosModal">
                                            <div>
                                                <div class="row">
                                                    <div class="col-md-3"  style="padding-right: 5px; ">
                                                        <label class="form-label" style="margin-bottom: 0px; font-weight: bold;">Codigo</label>
                                                        <span class="form-control readonly" style="font-weight: bold;" x-html="dadosModal.cd_solicitacao"></span>
                                                    </div>
                                                    <div class="col-md-3"  style="padding-right: 5px;padding-left: 5px;">
                                                        <label class="form-label" style="margin-bottom: 0px;">Data Saida</label>
                                                        <span class="form-control readonly" x-html="formatDate(dadosModal.dt_saida)"></span>
                                                    </div>
                                                    <div class="col-md-3"  style="padding-right: 5px;padding-left: 5px;">
                                                        <label class="form-label" style="margin-bottom: 0px;">Nr.Documento</label>
                                                        <span class="form-control readonly" x-html="dadosModal.nr_doc"></span>
                                                    </div>
                                                    <div class="col-md-3"  style=" padding-left: 5px;">
                                                        <label class="form-label" style="margin-bottom: 0px;">Atendimento</label>
                                                        <span class="form-control readonly" x-html="dadosModal.cd_agendamento"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"  style="padding-right: 5px; ">
                                                        <label class="form-label" style="margin-bottom: 0px;">Setor</label>
                                                        <span class="form-control readonly" x-html="dadosModal.setor?.nm_setor"></span>
                                                    </div>
                                                    <div class="col-md-4"  style="padding-right: 5px;padding-left: 5px;">
                                                        <label class="form-label" style="margin-bottom: 0px;">Estoque</label>
                                                        <span class="form-control readonly" x-html="dadosModal.estoque?.nm_estoque"></span>
                                                    </div>
                                                    <div class="col-md-2" style="padding-right: 5px;padding-left: 5px;">
                                                        <label class="form-label" style="margin-bottom: 0px;">Data Devolução <span class="red">*</span></label>
                                                        <input type="date" class="form-control" name="dt_devolucao" required>
                                                    </div>
                                                    <div class="col-md-2"  style="  padding-left: 5px;">
                                                        <label class="form-label" style="margin-bottom: 0px;">Nr.Documento <span class="red">*</span></label>
                                                        <input type="text" class="form-control" name="nr_documento" required>
                                                    </div>
                                                </div>

                                                <!-- Exemplo de tabela de produtos -->
                                                <table class="table  table-striped" style="margin-top: 20px;">
                                                    <thead>
                                                        <tr class="active">
                                                            <th>#</th>
                                                            <th>Produto</th>
                                                            <th>Descrição</th>
                                                            <th class="text-right">Quantidade</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template x-for="produto in dadosModal.saida_produtos" :key="produto.cd_produto">
                                                            <tr>
                                                                <td><input type="checkbox" name="produtos[]" :value="produto.cd_solic_saida" x-model="produto.cd_solic_saida"> </td>
                                                                <td><span x-html="produto.produto?.cd_produto ?? '--'"></span></td>
                                                                <td><span x-html="produto.produto?.nm_produto ?? '--'"></span></td>
                                                                <td class="text-right"><span x-html="produto.qtde ?? '--'"></span></td>
                                                                <!-- Adicione outras colunas conforme necessário -->
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </template>


                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">
                                        <i class="fa fa-times"></i> Fechar</button>
                                    <button type="submit" class="btn btn-success">
                                       <template x-if="loadingModal">
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando...
                                        </template>
                                        <template x-if="!loadingModal">
                                            <div>
                                            <i class="fa fa-check"></i> Salvar
                                            </div>
                                        </template>
                                    </button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const query = null;

        $(function() {
            // Inicializacao delegada para funcionar com linhas renderizadas dinamicamente pelo Alpine.
            $('body').tooltip({
                selector: '[data-toggle="tooltip"], .js-tooltip',
                container: 'body'
            });
        });
    </script>

    <script src="{{ asset('js/rpclinica/estoque_saida-listar.js') }}"></script>
@endsection

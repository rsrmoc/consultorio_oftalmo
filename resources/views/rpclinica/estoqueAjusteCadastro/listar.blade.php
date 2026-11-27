@extends('rpclinica.layout.layout')

@section('content')
    <!-- conteudo da pagina -->
    <div class="page-title">

        <div class="row">
            <div class="col-md-10 ">
                <h3>Relação de Ajuste de Estoques</h3>
                <div class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('estoque.ajuste.listar.cadastro') }}">Relação</a></li>
                    </ol>
                </div>
            </div>
            <div class="col-md-2" style="text-align: right; ">
                <div class="row">
                    <div class="col-md-6 col-md-offset-6" style="text-align: right;">

                        <div class="btn-group">

                            <a href="{{ route('estoque.ajuste.create.cadastro') }}" class="btn btn-default"
                                data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Cadastrar Ajuste de Estoques">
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


                    <div class="modal fade modal-delete"   role="dialog"
                        aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                            aria-hidden="true">×</span></button>
                                    <h4 class="modal-title" id="myLargeModalLabel" x-text="dadosModal ? ('Codigo ' + (dadosModal.cd_ajuste ?? '--')) : 'Codigo --'"></h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-2" style="padding-right: 2px; ">
                                            <label for="fname" class="mat-label">Data</label>
                                            <span class="form-control readonly" x-html="dadosModal?.dt_ajuste ? formatDate(dadosModal.dt_ajuste) : '--'"></span>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 2px; padding-left: 2px; ">
                                            <label for="fname" class="mat-label">Nr.Doc</label>
                                            <span class="form-control readonly" x-html="dadosModal?.nr_documento ?? '--'"></span>
                                        </div>
                                        <div class="col-md-3" style="padding-right: 2px; padding-left: 2px;">
                                            <label for="fname" class="mat-label">Estoque</label>
                                            <span class="form-control readonly" x-html="dadosModal?.estoque?.nm_estoque ?? '--'"></span>
                                        </div>
                                        <div class="col-md-4"style="padding-right: 2px; padding-left: 2px;">
                                            <label for="fname" class="mat-label">Motivo</label>
                                            <span class="form-control readonly" x-html="dadosModal?.motivo?.motivo ?? '--'"></span>
                                        </div>
                                        <div class="col-md-1"style="  padding-left: 2px;">
                                            <label for="fname" class="mat-label">Tipo</label>
                                            <span class="form-control readonly" x-html="dadosModal?.tp_ajuste ?? '--'"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12" style="padding-top: 10px;">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Produto</th>
                                                        <th>Unidade</th>
                                                        <th>Lote</th>
                                                        <th class="text-right">Qtde.</th>
                                                    </tr>
                                                </thead>
                                                <template x-if="dadosModal && dadosModal.itens">
                                                    <template x-for="item in dadosModal.itens">
                                                        <tr>
                                                            <td x-html="item.produto.nm_produto"></td>
                                                            <td x-html="item.unidade.nm_unidade"></td>
                                                            <td x-html="item.lote?.nm_lote ?? '--'"></td>
                                                            <td class="text-right" x-html="formatMoney(item.qtde)"></td>
                                                        </tr>
                                                    </template>
                                                </template>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" x-on:click="deleteTransferencia(dadosModal)"><i class="fa fa-trash"></i> Excluir</button>
                                </div>
                            </div>
                        </div>
                    </div>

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

                            <div class="col-md-4" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Estoque <span class="red normal">
                                    </span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%"
                                    name="estoque">
                                    <option value="">Todos Estoques</option>
                                    @foreach ($estoques as $estoque)
                                        <option value="{{ $estoque->cd_estoque }}"
                                            @if (request()->query('estoque_origem') == $estoque->cd_estoque) selected @endif>
                                            {{ $estoque->nm_estoque }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Motivo <span class="red normal">
                                    </span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%"
                                    name="motivos">
                                    <option value="">Todos Motivos</option>
                                    @foreach ($motivos as $motivo)
                                        <option value="{{ $motivo->motivo }}"
                                            @if (request()->query('motivo') == $motivo->motivo) selected @endif>
                                            {{ $motivo->motivo }}
                                        </option>
                                    @endforeach
                                </select>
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
                                <th>Data</th>
                                <th>Nr.Documento</th>
                                <th>Estoque</th>
                                <th>Motivo</th>
                                <th>Tipo</th>
                                <th>Usuario</th>
                                <th class="text-right">Qtde.</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>

                        <tr x-show="loadingPesq">
                            <td colspan="9">
                                <div class="line">
                                    <div class="loading"></div>
                                    <span>Processando Informação...</span>
                                </div>
                            </td>
                        </tr>

                        <template x-if="paginatedData">
                            <template x-for=" (query, index)  in paginatedData">

                                <tr x-show="!loadingPesq" x-bind:id="`saida-${query.cd_ajuste}`">
                                    <th> <span x-html="query.cd_ajuste ?? '--'"></span> </th>

                                    <td>
                                        <span
                                            x-html="query.dt_ajuste? formatDate(query.dt_ajuste) : '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.nr_documento ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.estoque?.nm_estoque ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.motivo?.motivo ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.tp_ajuste ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.usuario?.nm_usuario ?? '--'"></span>
                                    </td>

                                    <th class="text-right">
                                        <span
                                            x-html="formatMoney((query.itens ?? []).reduce((total, mov) => total + (parseFloat(mov.qtde) || 0), 0))"></span>
                                    </th>

                                    <td class="text-center">


                                        <div class="btn-group">

                                            <button type="button"
                                                x-on:click="modal(query)" class="btn btn-danger">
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

    <script src="{{ asset('js/rpclinica/estoque_ajuste.js') }}"></script>
@endsection

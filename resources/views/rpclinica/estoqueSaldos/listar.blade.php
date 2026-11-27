@extends('rpclinica.layout.layout')

@section('content')
    <!-- conteudo da pagina -->
    <div class="page-title">

        <div class="row">
            <div class="col-md-10 ">
                <h3>Relação de Saldos de Estoque</h3>
                <div class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('estoque.transferencia.listar') }}">Relação</a></li>
                    </ol>
                </div>
            </div>
            <div class="col-md-2" style="text-align: right; ">
                <div class="row">
                    <div class="col-md-6 col-md-offset-6" style="text-align: right;">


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


                <div class="modal fade modal-detalhes" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true"
                    style="display: none;">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">×</span></button>
                                <h4 class="modal-title" id="myLargeModalLabel"
                                    x-text="dadosModal ? ( (dadosModal.produto.nm_produto ?? '--')) : 'Codigo --'">
                                </h4>
                            </div>

                    <div class="absolute-loading" x-show="loadingModal" >
                        <div class="line" >
                            <div class="loading"></div>
                            <span style="font-weight: bold; font-size: 1.3em; font-style: italic"
                                x-html="'Carregando ...'"></span>
                        </div>
                    </div>

                            <div class="modal-body">
                                <form id="form-parametros-produto" x-on:submit.prevent="getSearchModal">
                                <div class="row">
                                    <div class="col-md-3" style="padding-right: 2px; padding-left: 2px;">
                                        <label for="fname" class="mat-label">Estoque</label>
                                        <span class="form-control readonly"
                                            x-html="dadosModal?.estoque?.nm_estoque ?? '--'"></span>
                                    </div>
                                    <div class="col-md-2" style="padding-right: 2px; padding-left: 2px;">
                                        <label for="fname" class="mat-label">Unidade</label>
                                        <span class="form-control readonly"
                                            x-html="dadosModal?.unidade?.nm_unidade ?? '--'"></span>
                                    </div>
                                    <div class="col-md-2" style="padding-right: 2px; padding-left: 2px;">
                                        <label for="fname" class="mat-label">Lote</label>
                                        <span class="form-control readonly"
                                            x-html="dadosModal?.lote?.nm_lote ?? '--'"></span>
                                    </div>
                                    <div class="col-md-2"style="padding-right: 2px; padding-left: 2px;">
                                        <label for="fname" class="mat-label">Data Inicial <spam class="red"> *</spam></label>
                                        <input type="date" class="form-control " required name="dti" >
                                    </div>
                                    <div class="col-md-2" style="padding-right: 2px; padding-left: 2px; ">
                                        <label for="fname" class="mat-label">Data Final <spam class="red"> *</spam></label>
                                        <input type="date" class="form-control " required name="dtf">
                                    </div>
                                    <div class="col-md-1" style="padding-right: 2px; padding-left: 2px;">
                                        <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 24px;"
                                            x-html="buttonPesquisar">

                                        </button>
                                    </div>
                                </div>
                                </form>
                                <div class="row">
                                    <div class="col-md-12" style="padding-top: 10px;">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Data</th>
                                                    <th>Tipo</th>
                                                    <th>Ent/Saida</th>
                                                    <th>Cod.Movimento</th>
                                                    <th>Usuario</th>
                                                    <th class="text-right">Qtde.</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <template x-if="dadosModalProd">
                                                <template x-for="item in dadosModalProd">
                                                    <tr>
                                                        <th x-html="item.cd_estoque_mov"></th>
                                                        <td x-html="formatDate(item.created_at)"></td>
                                                        <td x-html="item.tp_movimento ? (item.tp_movimento.charAt(0).toUpperCase() + item.tp_movimento.slice(1)) : '--'"></td>
                                                        <td x-html="item.movimento ? (item.movimento.charAt(0).toUpperCase() + item.movimento.slice(1)) : '--'"></td>
                                                        <td x-html="item.cd_movimento ?? '--'"></td>
                                                        <td x-html="item.usuario?.nm_usuario ?? '--'"></td>
                                                        <td class="text-right" x-html="formatMoney(item.qtde)"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="panel-body">
                    <form id="form-parametros-saida-estoque" x-on:submit.prevent="getPage">
                        <div class="row">

                            <div class="col-md-3" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Estoque <span class="red normal">
                                    </span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%"  name="estoque">
                                    <option value="">Todos Estoques</option>
                                    @foreach ($estoques as $estoque)
                                        <option value="{{ $estoque->cd_estoque }}"
                                            @if (request()->query('estoque_origem') == $estoque->cd_estoque) selected @endif>
                                            {{ $estoque->nm_estoque }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Produto <span class="red normal">
                                    </span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%"
                                    id="select-formularios" name="produto">
                                    <option value="">Todos Produtos</option>
                                    @foreach ($produto as $prod)
                                        <option value="{{ $prod->cd_produto }}" @if (request()->query('produto') == $prod->cd_produto) selected @endif>
                                            {{ $prod->nm_produto }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Unidade <span class="red normal">
                                    </span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%"
                                    id="select-formularios" name="produto">
                                    <option value="">Todos Produtos</option>
                                    @foreach ($unidade as $unidadeItem)
                                        <option value="{{ $unidadeItem->cd_unidade }}"
                                            @if (request()->query('unidade') == $unidadeItem->cd_unidade) selected @endif>
                                            {{ $unidadeItem->nm_unidade }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Classificação <span class="red normal">
                                    </span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%"
                                    id="select-formularios" name="produto">
                                    <option value="">Todos Produtos</option>
                                    @foreach ($classificacao as $classificacaoItem)
                                        <option value="{{ $classificacaoItem->cd_classificacao }}"
                                            @if (request()->query('classificacao') == $classificacaoItem->cd_classificacao) selected @endif>
                                            {{ $classificacaoItem->nm_classificacao }}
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
                                <th>Produto</th>
                                <th>Estoque</th>
                                <th>Unidade</th>
                                <th>Lote</th>
                                <th>Ultima Saída</th>
                                <th>Cod.Saida</th>
                                <th>Ultima Entrada</th>
                                <th>Cod.Entrada</th>
                                <th class="text-right">Qtde.</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>

                        <tr x-show="loadingPesq">
                            <td colspan="12">
                                <div class="line">
                                    <div class="loading"></div>
                                    <span>Processando Informação...</span>
                                </div>
                            </td>
                        </tr>

                        <template x-if="paginatedData">
                            <template x-for=" (query, index)  in paginatedData">

                                <tr x-show="!loadingPesq" x-bind:id="`saida-${query.cd_estoque_saldo}`">
                                    <th> <span x-html="query.cd_produto ?? '--'"></span> </th>
                                    <th> <span x-html="query.produto?.nm_produto ?? '--'"></span> </th>
                                    <td> <span x-html="query.estoque?.nm_estoque ?? '--'"></span> </td>
                                    <td> <span x-html="query.unidade?.nm_unidade ?? '--'"></span> </td>
                                    <td> <span x-html="query.lote?.nm_lote ?? '--'"></span> </td>
                                    <td>
                                        <span x-html="formatDate(query.dt_mov_saida) "></span>
                                    </td>
                                    <td>
                                        <span x-html="  query.ultima_saida "></span>
                                    </td>
                                    <td>
                                        <span x-html="formatDate(query.dt_mov_entrada) "></span>
                                    </td>
                                    <td>
                                        <span x-html="  query.ultima_entrada "></span>
                                    </td>
                                    <th class="text-right">
                                        <span
                                            x-html="formatMoney(query.qtde)"></span>
                                    </th>

                                    <td class="text-center">


                                        <div class="btn-group">

                                            <button type="button" x-on:click="modal(query)"  class="btn btn-success js-tooltip" data-toggle="tooltip"
                                            data-placement="top" title="Ultimas Movimetações">
                                                <i class="fa fa-th-list"></i>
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

    <script src="{{ asset('js/rpclinica/estoque_saldo.js') }}"></script>
@endsection

@extends('rpclinica.layout.layout')

@section('content')
    <div class="page-title">
        <div class="row">
            <div class="col-md-10 ">
                <h3>Relação de Entrada</h3>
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

                            <a href="{{ route('estoque.entrada.create') }}" class="btn btn-default" data-toggle="tooltip"
                                data-placement="top" title="" data-original-title="Cadastrar Entrada de Estoque">
                                <span aria-hidden="true" class="icon-note"></span>
                            </a>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <div id="main-wrapper" x-data="app">
        <div class="col-md-12 " style="padding-right: 0px;padding-left: 0px;">
            <div class="panel panel-white"><br>

                <div class="panel-body">

                    <form id="form-parametros-entrada-estoque" x-on:submit.prevent="getPage">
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

                                <label for="fname" class="mat-label">Fornecedor <span class="red normal"></span></label>
                                <select class=" form-control" style=" width: 100%" name="fornecedor">
                                    <option value="">Fornecedor</option>
                                    @foreach ($fornecedores as $fornecedor)
                                        <option value="{{ $fornecedor->cd_fornecedor }}"
                                            @if (request()->query('fornecedor') == $fornecedor->cd_fornecedor) selected @endif>
                                            {{ $fornecedor->nm_fornecedor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3" style="padding-right: 5px;padding-left: 5px;">
                                <label for="fname" class="mat-label">Estoque <span class="red normal"></span></label>
                                <select class=" form-control" tabindex="-1" style=" width: 100%" id="select-formularios"
                                    name="estoque">
                                    <option value="">Estoque</option>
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
                                    <label for="fname" class="mat-label">Ordem<span class="red normal"></span></label>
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
                                <th>Data</th>
                                <th>Nr.Doc</th>
                                <th>Ordem de Compras</th>
                                <th>Fornecedor</th>
                                <th>Estoque</th>
                                <th class="text-right">Qtde</th>
                                <th class="text-right">Valor</th>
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

                                <tr x-show="!loadingPesq" x-bind:id="`entrada-${query.cd_solicitacao}`">
                                    <th>
                                        <span x-html="query.cd_solicitacao ?? '--'"></span>
                                    </th>
                                    <td>
                                        <span
                                            x-html="query.dt_solicitacao? formatDate(query.dt_solicitacao) : '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.nr_doc ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.cd_ord_Com ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.fornecedor?.nm_fornecedor ?? '--'"></span>
                                    </td>
                                    <td>
                                        <span x-html="query.estoque?.nm_estoque ?? '--'"></span>
                                    </td>
                                    <th class="text-right">
                                        <span
                                            x-html="formatMoney((query.entrada_produtos ?? []).reduce((total, mov) => total + (parseFloat(mov.qtde) || 0), 0))"></span>
                                    </th>
                                    <th class="text-right">
                                        <span
                                            x-html="formatMoney((query.entrada_produtos ?? []).reduce((total, mov) => total + (parseFloat(mov.valor) || 0), 0))"></span>
                                    </th>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a x-bind:href="`/rpclinica/estoque-entrada-edit/${query.cd_solicitacao}`"
                                                class="btn btn-success">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <button
                                                x-bind:onclick="`delete_cadastro('/rpclinica/estoque-entrada-delete/${query.cd_solicitacao}', '#entrada-${query.cd_solicitacao}')`"
                                                class="btn btn-danger">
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

                    <div class="box-footer clearfix"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const query = null;
    </script>

    <script src="{{ asset('js/rpclinica/estoque_entrada-listar.js') }}"></script>
@endsection

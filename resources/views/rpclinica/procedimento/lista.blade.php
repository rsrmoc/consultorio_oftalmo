@extends('rpclinica.layout.layout')


@section('content')
<div class="page-title">


    <table style="width: 100%">
        <tr>
            <td style="width: 60%">
                <h3>Relação de Procedimentos</h3>
                <div class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li><a href="index-2.html">Relação</a></li>
                    </ol>
                </div>
            </td>
            <td style="width: 40%; text-align: right; font-size: 300">
                <div class="panel-body">
                    <div class="btn-group" data-toggle="tooltip" title="Importar XLSX">
                        <button type="button" style="padding: 20px; font-style: italic;" class="btn btn-default" data-toggle="modal" data-placement="top" data-target="#myModal"><span aria-hidden="true" class="icon-cloud-upload"></span></button>
                    </div>
                </div>
            </td>
        </tr>
    </table>


    <!-- Modal XLS-->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form role="form" enctype="multipart/form-data" action="{{ route('procedimento.import') }}" method="post" role="form">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true" class="icon-close"></span></span>
                        </button>
                        <h4 class="modal-title" id="myModalLabel">

                            Importar Planilha de Procedimentos</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <br>
                            <div class="col-md-10 col-md-offset-1">
                                <div class="form-group">
                                    <label for="fname" class="mat-label">Planilha XLS <span class="red normal">*</span></label>
                                    <input type="file" class="form-control " required name="xls" aria-required="true">
                                    @if ($errors->has('cod_proc'))
                                    <div class="error">{{ $errors->first('cod_proc') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>



                    </div>
                    <div class="modal-footer">


                        <a href="{{ asset('assets/xls/procedimento.xlsx ') }}" class="btn btn-default" style="text-align: left
                    ;"><i class="fa fa-file-excel-o"></i> Planilha Modelo</a>
                        <button type="submit" class="btn btn-success"> <i class="fa fa-upload"></i> Importar Informações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIm Modal XLS-->


</div>
<div id="app" x-data="app">

    <div id="main-wrapper">

        @if (session('error'))
        <div class="alert alert-danger">
            <h5>Houve alguns erros:</h5>
            <ul>
                {!! session('error') !!}
            </ul>
        </div>
        @endif
        <div class="col-md-12 ">
            <div class="panel panel-white"><br>
                <div class="panel-heading clearfix" style="padding-bottom: 4px;">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-7">
                            <h4 class="panel-title"> </h4>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-5">
                            <form method="GET" id="searchList">
                                <div class="input-group m-b-sm">
                                    <input type="text" name="b" class="form-control" placeholder="Pesquisar por ID, código ou nome...">
                                    <span class="input-group-btn">
                                        <a href="{{ route('procedimento.create') }}" class="btn btn-success btn-addon m-b-sm"><span class="item"><span aria-hidden="true" class="icon-note"></span>&nbsp;Novo</span></a>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <br>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Codigo</th>
                                    <th>Descrição</th>
                                    <th>Grupo</th>
                                    <th>Unidade</th>
                                    <th>Situação</th>
                                    <th class="text-center" style="width: 120px;">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $marcar = 0;
                                @endphp
                                @foreach ($dados as $val)
                                @php
                                if ($marcar == 0) {
                                $marcar = 0;
                                $class1 = 'sorting_1';
                                $class2 = 'odd';
                                ++$marcar;
                                } elseif ($marcar == 1) {
                                $marcar = 0;
                                $class1 = 'sorting_1';
                                $class2 = 'even';
                                }
                                @endphp
                                <tr id="procedimento-{{ $val->cd_proc }}" class="<?= $class2 ?>" role="row">
                                    <td class="<?= $class2 ?>">{{ $val->cd_proc }}</td>
                                    <td>{{ $val->cod_proc }}</td>
                                    <td>{{ $val->nm_proc }}</td>
                                    <td>{{ $val->grupo?->nm_grupo }}</td>
                                    <td>{{ $val->unidade }}</td>
                                    <td>
                                        @if ($val->sn_ativo == 'S')
                                        <span class="label label-success">ATIVO</span>
                                        @else
                                        <span class="label label-danger">INATIVO</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a class="btn btn-info" style=" margin-right: 5px;" href="#" data-toggle="tooltip" data-placement="top" title=" Valor" x-on:click="modalValor({{$val}})">
                                                <i class="fa fa-dollar" style="padding-left: 5px;padding-right: 5px;"></i>
                                            </a>
                                            <a class="btn btn-success" style=" margin-right: 5px;" href="{{ route('procedimento.edit', ['procedimento' => $val->cd_proc]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-edit"></i></a>
                                            <button onclick="delete_cadastro('procedimento-delete/{{ $val->cd_proc }}', '#procedimento-{{ $val->cd_proc }}')" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Excluir">
                                                <i style="padding-left: 3px;padding-right: 3px;" class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>

                <div class="modal fade" id="modalValor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                                <h4 class="modal-title" id="myModalLabel">Valor Por Procedimento</h4>
                            </div>
                            <div class="modal-body">

                                <form id="formValor" role="form" @submit.prevent="salvarValor()">
                                    @csrf
                                    <div class="row">

                                        <div class="col-md-8" style="padding-right: 5px;padding-left: 5px;">
                                            <div class="form-group">
                                                <label for="fname" class="mat-label">Procedimento <span class="red normal">*</span></label>
                                                <input type="text" class="form-control " :value="dadosModal.nm_proc" readonly name="cod_proc" maxlength="200" aria-required="true">

                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 5px;padding-left: 5px;">
                                            <div class="form-group">
                                                <label for="fname" class="mat-label">Valor <span class="red normal">*</span></label>
                                                <input type="text" class="form-control" name="valor" x-mask:dynamic="$money($input, ',')" aria-required="true" placeholder="0,00">
                                            </div>
                                        </div>
                                        <div class="col-md-2" style="padding-right: 5px;padding-left: 5px;">
                                            <div class="form-group">
                                                <label class="mat-label">&nbsp;</label>
                                                <button type="submit" style="width: 100%;" class="btn btn-success">
                                                    <i class="fa fa-check"></i> Salvar
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </form>

                                <table class="table table-hover" width="100%">
                                    <thead>
                                        <tr class="active">
                                            <th style="text-align: left">Vigência </th>
                                            <th style="text-align: left">Valor</th>
                                            <th style="text-align: left">Usuario</th> 
                                            <th style="text-align: center">Ação</th> 
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <template x-if="dadosModal && dadosModal.valor_proc && dadosModal.valor_proc.length > 0">
                                            <template x-for="(valor, index) in dadosModal.valor_proc" :key="index">
                                                <tr :style="valor.sn_ativo == 1 ? 'font-weight: bold;' : ''">
                                                    <td x-text="formatData(valor.dt_vigencia)"></td>
                                                    <td x-text="formatValor(valor.vl_proc)"></td>
                                                    <td x-text="valor.usuario.email"></td>
                                                    <td class="text-center">
                                                        <button x-show="valor.sn_ativo == 1" class="btn btn-sm btn-danger" @click="excluirValor(valor.cd_proc_valor)"
                                                        style="padding: 2px 10px;">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template x-if="!dadosModal || !dadosModal.valor_proc || dadosModal.valor_proc.length === 0">
                                            <tr>
                                                <td colspan="4" class="text-center">Nenhum valor cadastrado</td>
                                            </tr>
                                        </template>
                                    </tbody> 
                                </table>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div><!-- Main Wrapper -->
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/rpclinica/procedimento.js') }}"></script>


@endsection

@extends('rpclinica.layout.layout')

@section('styles')
<style>
    .modal.fade .modal-dialog {
        transform: none !important;
    }

    #modalUsuarios {
        overflow: visible !important;
    }

    #modalUsuarios .modal-dialog {
        overflow: visible !important;
        transform: translate(0, 0) !important;
    }

    #modalUsuarios .modal-content {
        overflow: visible !important;
    }

    #modalUsuarios .modal-body {
        overflow: visible !important;
    }

    /* Select2 dentro do modal */
    .select2-container {
        z-index: 99999 !important;
    }

    .select2-dropdown {
        z-index: 99999 !important;
    }

    /* Garantir que SweetAlert apareça acima do modal Bootstrap */
    .swal2-container {
        z-index: 100000 !important;
    }

    .swal2-popup {
        z-index: 100001 !important;
    }

    #modalUsuarios select.form-control {
        position: relative;
        z-index: 99999 !important;
    }

    #modalUsuarios .form-group {
        position: relative;
        z-index: 99999 !important;
    }
</style>
@endsection

@section('content')
<div class="page-title">
    <h3>Relação de Localidades</h3>
    <div class="page-breadcrumb">
        <ol class="breadcrumb">
            <li><a href="{{ route('localidade.listar') }}">Relação</a></li>
        </ol>
    </div>
</div>
<div id="app" x-data="app">
    <div id="main-wrapper">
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
                                        <a href="{{ route('localidade.create') }}" class="btn btn-success btn-addon m-b-sm"><span class="item"><span aria-hidden="true" class="icon-note"></span>&nbsp;Novo</span></a>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <br>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="display table dataTable table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Localidade</th>
                                    <th>Cidade</th>
                                    <th>UF</th>
                                    <th>cep</th>
                                    <th>Cor</th>
                                    <th>Situação</th>
                                    <th class="text-center" style="width: 100px;">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($localidades as $idx => $localidade)
                                <tr id="localidade-{{ $localidade->cd_escala_localidade }}">

                                    <td>{{ $localidade->cd_escala_localidade }}</td>
                                    <td>{{ $localidade->nm_localidade }}</td>
                                    <td>{{ $localidade->ds_cidade }}</td>
                                    <td>{{ $localidade->cd_uf }}</td>
                                    <td>{{ $localidade->cep }}</td>

                                    <td>
                                        <div style="width: 30px; height: 20px; background-color: {{ $localidade->cor }}; border: 1px solid #dddddd;">
                                        </div>
                                    </td>

                                    <td>
                                        <span class="{{ CSS_SN_ATIVO[$localidade->sn_ativo] }}">
                                            {{ SN_ATIVO[$localidade->sn_ativo] }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-group">

                                            <a class="btn btn-info" style=" margin-right: 2px;" href="#" data-toggle="tooltip" data-placement="top" title=" Usuarios" x-on:click="modalValor({{$localidade}})">
                                                <i class="fa fa-user" style="padding-left: 1px;padding-right: 1px;"></i>
                                            </a>

                                            <a style=" margin-right: 2px;" href="{{ route('localidade.edit', ['localidade' => $localidade->cd_escala_localidade]) }}" class="btn btn-success">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <button onclick="delete_cadastro('localidade-delete/{{ $localidade->cd_escala_localidade }}', '#localidade-{{ $localidade->cd_escala_localidade }}')" class="btn btn-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="modal fade" id="modalUsuarios" tabindex="-1" role="dialog"   aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                                        <h4 class="modal-title" id="myModalLabel">Usuario por Localidade</h4>
                                    </div>
                                    <div class="modal-body">

                                        <form id="formValor" role="form" @submit.prevent="salvarUsuario()">
                                            @csrf
                                            <div class="row">

                                                <div class="col-md-10" style="padding-right: 5px;padding-left: 5px;">
                                                    <div class="form-group" style="margin-bottom: 20px;">
                                                        <label for="fname" class="mat-label">Usuario <span class="red normal">*</span></label>
                                                        <select class="form-control"  name="usuario" id="idUsuario" style="width: 100%;">
                                                            <option value="">Selecione um usuario</option>
                                                            @foreach($request->usuarios as $usuario)
                                                                <option value="{{ $usuario->cd_usuario }}">{{ ucfirst(strtolower($usuario->nm_usuario)) }}</option>
                                                            @endforeach
                                                        </select>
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
                                                    <th style="text-align: left">Usuario </th>
                                                    <th style="text-align: center">Ação</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <template x-if="dadosModal.usuarios.length > 0">
                                                    <template x-for="(valor, index) in dadosModal.usuarios" :key="index">
                                                        <tr :style="valor.sn_ativo == 1 ? 'font-weight: bold;' : ''">
                                                            <td x-text="valor.user.email"></td>
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-sm btn-danger" @click.stop.prevent="excluirUsuario(valor, $event)" style="padding: 2px 10px;">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>
                                                <template x-if="!dadosModal || !dadosModal.usuarios || dadosModal.usuarios.length === 0">
                                                    <tr>
                                                        <td colspan="4" class="text-center"><i class="fa fa-info-circle"></i> Nenhum usuário cadastrado</td>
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

            </div>
        </div>

    </div><!-- Main Wrapper -->
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/rpclinica/localidade.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#modalUsuarios').on('shown.bs.modal', function () {
            // Remover transformações e garantir overflow visível
            $('#modalUsuarios').css('overflow', 'visible');
            $('#modalUsuarios .modal-dialog').css({
                'overflow': 'visible',
                'transform': 'none'
            });
            $('#modalUsuarios .modal-content').css('overflow', 'visible');
            $('#modalUsuarios .modal-body').css('overflow', 'visible');

            // Se o select tiver Select2, reinicializar com dropdownParent
            if ($.fn.select2 && $('#modalUsuarios select.form-control').hasClass('select2-hidden-accessible')) {
                $('#modalUsuarios select.form-control').select2('destroy');
            }

            // Inicializar Select2 com dropdownParent correto
            if ($.fn.select2) {
                $('#modalUsuarios select.form-control').select2({
                    dropdownParent: $('#modalUsuarios'),
                    width: '100%'
                });
            }
        });

        // Limpar Select2 ao fechar o modal
        $('#modalUsuarios').on('hidden.bs.modal', function () {
            if ($.fn.select2 && $('#modalUsuarios select.form-control').hasClass('select2-hidden-accessible')) {
                $('#modalUsuarios select.form-control').select2('destroy');
            }
        });

        // Prevenir que cliques em botões dentro do modal fechem o modal
        $('#modalUsuarios').on('click', 'button:not([data-dismiss="modal"])', function(e) {
            e.stopPropagation();
        });
    });
</script>
@endsection

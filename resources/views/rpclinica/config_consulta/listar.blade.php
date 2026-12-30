@extends('rpclinica.layout.layout')


@section('content')
    <div class="page-title">
        <h3>Configurações da consulta</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">
                <li><a href="{{ route('config-consulta.listar') }}">Relação</a></li>
            </ol>
        </div>
    </div>
    <div id="main-wrapper">
        <div class="col-md-12 ">
            <div class="panel panel-white"><br>
                <div class="panel-heading clearfix" style="padding-bottom: 4px; margin-bottom: 42px">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-7">
                            <h4 class="panel-title"> </h4>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-5">
                            <form method="GET" id="searchList">
                                <div class="input-group m-b-sm">
                                    <input type="text" name="b" class="form-control">
                                    <span class="input-group-btn">
                                        <a href="{{ route('config-consulta.create') }}"
                                            class="btn btn-success btn-addon m-b-sm"><span class="item"><span
                                                    aria-hidden="true" class="icon-note"></span>&nbsp;Novo</span></a>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="display table dataTable table-striped">
                            <thead>
                                <tr>
                                    <th>#ID</th>
                                    <th>Descrição</th>
                                    <th>Tipo</th>
                                    <th>Padrão</th>
                                    <th>Usuario</th>
                                    <th class="text-center" style="width: 80px;">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($query ?? [] as $item)
                                    <tr id="prod-{{ $item->cd_pronturario_perfil }}">
                                        <th>{{ $item->cd_pronturario_perfil }}</th>
                                        <td>{{ $item->nm_perfil }}</td>
                                        <td>{{ $item->tipo =='C' ? 'Consulta' : ($item->tipo =='E' ? 'Exame' : ($item->tipo =='P' ? 'Pré-Consulta' : '')) }}</td>
                                        <td>{{ $item->sn_padrao =='S' ? 'Sim' : 'Não' }}</td>
                                        <td>{{ $item->cd_usuario }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('config-consulta.edit', $item->cd_pronturario_perfil) }}" class="text-success" title="Editar"><i class="fa fa-edit"></i></a>
                                            <button type="button" onclick="carregar_delete('{{ $item->cd_pronturario_perfil }}')" class="text-danger" style="border: 0; background: none; padding: 0 0 0 6px;" title="Excluir"><i class="fa fa-trash"></i></button>
                                        </td>
   
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="box-footer clearfix">
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div><!-- Main Wrapper -->
@endsection

@section('scripts')
    <script>
        // Exclui a consulta personalizada (e seus itens) e remove a linha da tabela; delete_cadastro é global (resources/js/app.js)
        function carregar_delete(cod) {
            var url = "{{ route('config-consulta.delete', '__ID__') }}".replace('__ID__', cod);
            delete_cadastro(url, '#prod-' + cod);
        }
    </script>
@endsection

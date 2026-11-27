@extends('rpclinica.layout.layout')

@section('content')
    <div class="page-title">
        <h3>Edição de Unidade de Estoque</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">
                <li><a href="{{ route('unidade.prod.listar') }}">Relação de Unidade de Estoque</a></li>
            </ol>
        </div>
    </div>
    <div id="main-wrapper">
        <div class="col-md-12 ">
            <div class="panel panel-white">
                <div class="panel-body">
                    @error('error')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <form role="form" action="{{ route('unidade.prod.update', ['unidade' => $unidade->cd_produto_unid]) }}" method="post" role="form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Descrição: <span class="red normal">*</span></label>
                                    <input type="text" class="form-control required"
                                        value="{{ $unidade->nm_unidade }}"
                                        name="descricao"
                                        maxlength="100" aria-required="true" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Unidade: <span class="red normal">*</span></label>
                                    <input type="text" class="form-control required"
                                        value="{{ $unidade->cd_unidade }}"
                                        name="unidade"
                                        maxlength="100" aria-required="true" required>
                                </div>
                            </div>
                        </div>
                        <div class="line">
                                <div class="checkbox" style="  margin-top: 0px;  margin-right: 20px;">
                                    <label style="padding-left: 7px;">
                                        <div class="checker">
                                            <span>
                                                <div class="checker">
                                                    <span>
                                                        <input type="checkbox" name="sn_ativo" @if ($unidade->sn_ativo == 'S') checked @endif value="1">
                                                    </span>
                                                </div>
                                            </span>
                                        </div> Ativo
                                    </label>
                                </div>
                        </div>
                        <div class="box-footer">
                            <input type="submit" class="btn btn-success" value="Salvar" />
                            <input type="reset" class="btn btn-default" value="Limpar" onclick="Limpar()" />
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div><!-- Main Wrapper -->
@endsection

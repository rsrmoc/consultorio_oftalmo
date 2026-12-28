@extends('rpclinica.layout.layout')

@php
    // O mesmo formulário serve para cadastrar e para editar ($perfil vem só da edição)
    $editando = isset($perfil);
    $selecionados = old('itens', $selecionados ?? []);
    $selecionados = array_map('intval', is_array($selecionados) ? $selecionados : []);
    $tipo = old('tipo', $perfil->tipo ?? 'C');
    $padrao = old('padrao', $perfil->sn_padrao ?? '');
    $ativo = old('ativo', $perfil->sn_ativo ?? 'S');
@endphp

@section('content')
    <div class="page-title">
        <h3>{{ $editando ? 'Editar consulta personalizada' : 'Adicionar nova consulta personalizada' }}</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">
                <li><a href="{{ route('config-consulta.listar') }}">Relação</a></li>
                <li class="active">{{ $editando ? 'Editar' : 'Cadastrar' }}</li>
            </ol>
        </div>
    </div>
    <div id="main-wrapper">
        <div class="col-md-12 ">
            <div class="panel panel-white">
                <div class="panel-body">
                    @error('record')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form role="form"
                        action="{{ $editando ? route('config-consulta.update', $perfil->cd_pronturario_perfil) : route('config-consulta.store') }}"
                        method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="fname">Nome: <span class="red normal">*</span></label>
                                    <input type="text" class="form-control required" value="{{ old('nome', $perfil->nm_perfil ?? '') }}" name="nome"
                                        maxlength="100" aria-required="true" required>
                                </div>
                            </div>
                            <div class="col-md-3"> 
                                <div class="form-group">
                                    <label for="fname" class="mat-label">Tipo <span class="red normal">*</span></label>
                                    <select class="form-control" required="" name="tipo">
                                        <option value="C" {{ ($tipo == 'C') ? 'selected' : '' }}>Consultas</option>
                                        <option value="P" {{ ($tipo == 'P') ? 'selected' : '' }}>Pré-Consulta</option>
                                        <option value="E" {{ ($tipo == 'E') ? 'selected' : '' }}>Exames/Procedimentos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2"> 
                                <div class="form-group">
                                    <label for="fname" class="mat-label">Padrão <span class="red normal">*</span></label>
                                    <select class="form-control" required="" name="padrao">
                                        <option value="">...</option>
                                        <option value="S" {{ ($padrao == 'S') ? 'selected' : '' }}>SIM</option>
                                        <option value="N" {{ ($padrao == 'N') ? 'selected' : '' }}>NÃO</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2"> 
                                <div class="form-group">
                                    <label for="fname" class="mat-label">Ativo <span class="red normal">*</span></label>
                                    <select class="form-control" required="" name="ativo">
                                        <option value="S" {{ ($ativo == 'S') ? 'selected' : '' }}>SIM</option>
                                        <option value="N" {{ ($ativo == 'N') ? 'selected' : '' }}>NÃO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr style="margin-top: 10px; margin-bottom: 30px;">

                       
                        
                        <span class="text-danger" style="font-weight: bold; margin-bottom: 10px; ">{{ $errors->first('itens') ?? ('* ' . $errors->first('itens')) ?? '' }}</span>
                       
                        @foreach ($query as $item)
                            <h3 class="panel-title"><i style="color:#22baa0" class="fa fa-asterisk"></i> {{ $item->menu }}</h3>
                            <div class="row" style="margin-bottom: 20px;margin-top: 5px; margin-left: 10px; ">
                                @foreach ($item->itens as $subitem)
                                    <div class="col-md-3">
                                        <checkbox>
                                            <label>
                                                <input type="checkbox" name="itens[]" value="{{ $subitem->id }}"
                                                    {{ (in_array((int) $subitem->id, $selecionados, true)) ? 'checked' : '' }}>
                                                {{ $subitem->itens }}
                                            </label>
                                        </checkbox> 
                                        
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                        
                        <div class="box-footer">
                            <input type="submit" class="btn btn-success" value="Salvar" />
                            @if ($editando)
                                <a href="{{ route('config-consulta.listar') }}" class="btn btn-default">Cancelar</a>
                            @else
                                <input type="reset" class="btn btn-default" value="Limpar" />
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

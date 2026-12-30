@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Biomicroscopia')

@section('conteudo')
    @php
        $linhas = $biomicroscopia ? $biomicroscopia->linhasImpressao() : [];
    @endphp

    @if (!empty($linhas))
        <div style="margin-top: 4px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_estruturas_olhos', ['linhas' => $linhas])
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">Nenhuma informação de biomicroscopia registrada neste atendimento.</p>
    @endif
@endsection

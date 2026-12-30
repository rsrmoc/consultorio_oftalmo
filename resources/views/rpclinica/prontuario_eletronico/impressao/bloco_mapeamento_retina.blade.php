@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Mapeamento de retina/fundoscopia')

@section('conteudo')
    @php
        $linhas = $mapeamento ? $mapeamento->linhasImpressao() : [];
    @endphp

    @if (!empty($linhas))
        <div style="margin-top: 4px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_estruturas_olhos', ['linhas' => $linhas, 'larguraRotulo' => '39%', 'larguraOd' => '30.5%'])
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">Nenhum mapeamento de retina registrado neste atendimento.</p>
    @endif
@endsection

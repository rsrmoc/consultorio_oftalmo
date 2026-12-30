@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Solicitação de tratamento')

@section('conteudo')
    {{-- $tratamentos vem de ProntuarioEletronico::condutaImpressao()['tratamentos']; um tratamento por página --}}
    @forelse ($tratamentos as $tratamento)
        <div style="margin-top: 4px; page-break-inside: avoid; @if (!$loop->first) page-break-before: always; @endif">
            @include('rpclinica.prontuario_eletronico.impressao.partials.tratamento')
        </div>
    @empty
        <p class="vazio" style="margin-top: 20px;">Nenhum tratamento solicitado neste atendimento.</p>
    @endforelse
@endsection

@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Prescrição de óculos')

@section('conteudo')
    {{-- $oculos vem de ProntuarioEletronico::condutaImpressao()['oculos']; vértice e prismas só quando marcados na tela --}}
    @if ($oculos)
        <div style="margin-top: 4px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.oculos', ['oculos' => $oculos, 'cabecalho' => null])
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">Nenhuma prescrição de óculos registrada neste atendimento.</p>
    @endif
@endsection

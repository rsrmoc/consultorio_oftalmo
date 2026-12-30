{{-- Documento de um exame complementar (biometria...).
     Espera $titulo, $exame (montado em ProntuarioEletronico::examesComplementaresImpressao, ou null) e $mensagemVazio. --}}
@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', $titulo)

@section('conteudo')
    @if ($exame)
        <div style="margin-top: 4px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.exame_complementar', ['exame' => $exame])
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">{{ $mensagemVazio }}</p>
    @endif
@endsection

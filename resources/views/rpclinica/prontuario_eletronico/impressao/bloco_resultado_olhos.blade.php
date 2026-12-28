{{-- Documento de exame com um resultado por olho (gonioscopia, motilidade ocular extrínseca...).
     Espera $titulo, $exame (com od e oe, ou null), $mensagemVazio e, opcional, $larguraRotulo. --}}
@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', $titulo)

@section('conteudo')
    @if ($exame && (trim((string) $exame->od) !== '' || trim((string) $exame->oe) !== ''))
        <div style="margin-top: 4px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_resultado_olhos', [
                'reg' => $exame,
                'larguraRotulo' => $larguraRotulo ?? '72%',
            ])
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">{{ $mensagemVazio }}</p>
    @endif
@endsection

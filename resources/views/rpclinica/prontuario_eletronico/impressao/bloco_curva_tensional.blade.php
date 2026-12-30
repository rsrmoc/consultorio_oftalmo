@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Curva tensional')

@section('conteudo')
    @php
        // Só as medições com algum valor
        $horas = $curva ? $curva->horas->filter(function ($h) {
            return trim((string) $h->od) !== '' || trim((string) $h->oe) !== '';
        }) : collect();
        $temConteudo = $curva && ($horas->isNotEmpty() || trim((string) $curva->ds_laudo) !== '');
    @endphp

    @if ($temConteudo)
        <div style="margin-top: 4px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.conteudo_curva_tensional')
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">Nenhuma curva tensional registrada neste atendimento.</p>
    @endif
@endsection

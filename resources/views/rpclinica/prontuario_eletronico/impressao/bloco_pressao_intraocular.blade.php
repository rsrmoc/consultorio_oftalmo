@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Pressão intraocular')

@section('conteudo')
    @php
        // Só as medições com algum valor
        $medicoes = $pressoes->filter(function ($p) {
            return trim((string) $p->od) !== '' || trim((string) $p->oe) !== '';
        });
    @endphp

    @if ($medicoes->isNotEmpty())
        <div style="margin-top: 4px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_medicoes_aparelho', ['medicoes' => $medicoes])
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">Nenhuma medição de pressão intraocular registrada neste atendimento.</p>
    @endif
@endsection

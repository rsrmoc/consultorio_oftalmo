@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Laudo Médico')

@section('conteudo')
    {{-- $laudos vem de ProntuarioEletronico::condutaImpressao()['laudos']:
         [['titulo' (só quando "exibir nome" marcado), 'texto' (HTML do editor), 'observacao']]
         Um laudo por página. --}}
    @forelse ($laudos as $laudo)
        <div style="{{ $loop->first ? 'margin-top: 4px;' : 'page-break-before: always;' }}">
            @if ($laudo['titulo'])
                <div class="laudo-titulo">{{ $laudo['titulo'] }}</div>
            @endif
            @if ($laudo['texto'])
                <div class="texto texto-laudo">{!! $laudo['texto'] !!}</div>
            @endif
            @if ($laudo['observacao'])
                <div class="rotulo" style="margin: 14px 0 4px 0;">Observação</div>
                <div class="texto texto-laudo">{!! $laudo['observacao'] !!}</div>
            @endif
        </div>
    @empty
        <p class="vazio" style="margin-top: 20px;">Nenhum laudo registrado neste atendimento.</p>
    @endforelse
@endsection

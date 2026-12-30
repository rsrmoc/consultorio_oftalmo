@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Orientação ao paciente')

@section('conteudo')
    {{-- $orientacoes vem de ProntuarioEletronico::condutaImpressao()['orientacoes']: [['titulo', 'texto' (HTML do editor)]] --}}
    @forelse ($orientacoes as $orientacao)
        <div style="margin-top: {{ $loop->first ? 4 : 18 }}px;">
            @if ($orientacao['titulo'])
                <div class="rotulo" style="margin-bottom: 8px;">{{ $orientacao['titulo'] }}</div>
            @endif
            <div class="texto texto-orientacao">{!! $orientacao['texto'] !!}</div>
        </div>
    @empty
        <p class="vazio" style="margin-top: 20px;">Nenhuma orientação ao paciente registrada neste atendimento.</p>
    @endforelse
@endsection

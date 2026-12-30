@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', $titulo)

@section('conteudo')
    {{-- $lente: um item de ProntuarioEletronico::condutaImpressao()['lentes_contato'] (gelatinosa ou rígida), ou null --}}
    @if ($lente)
        <div style="margin-top: 4px;">
            @if ($lente['tabela'])
                @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_olhos_conduta', [
                    'tabela' => $lente['tabela'],
                    'textoLivre' => $lente['tipo'] === 'rigida',
                ])
            @endif
            @foreach ($lente['caixas'] as $rotulo => $valor)
                <div class="caixa" style="margin: {{ $lente['tabela'] ? 14 : 0 }}px 0 0 0;">
                    <div class="rotulo">{{ $rotulo }}</div><div class="caixa-valor">{{ $valor }}</div>
                </div>
            @endforeach
            @if ($lente['orientacoes'])
                <div class="rotulo" style="margin: {{ $lente['tabela'] || $lente['caixas'] ? 20 : 0 }}px 0 6px 0;">Orientações</div>
                <div class="texto">{!! $lente['orientacoes'] !!}</div>
            @endif
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">Nenhuma lente de contato registrada neste atendimento.</p>
    @endif
@endsection

@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', $titulo)

@section('conteudo')
    {{--
        Documento avulso de um bloco da conduta em lista numerada (solicitação de exames, APA...).
        $itens: itens de ProntuarioEletronico::condutaImpressao() (nome, etiqueta, texto...); $observacao: HTML opcional
        $contagem: [singular, plural] do cabeçalho ("exame solicitado", "exames solicitados") ou $cabecalho (texto fixo); $mensagemVazio
    --}}
    @php
        $itens = $itens ?? [];
        $observacao = $observacao ?? null;
    @endphp

    @if (!empty($itens) || $observacao)
        <div style="margin-top: 4px;">
            @if (!empty($itens))
                <div class="rotulo cabeca-lista">
                    @if (!empty($cabecalho))
                        {{ $cabecalho }}
                    @else
                        {{ count($itens) }} {{ count($itens) == 1 ? $contagem[0] : $contagem[1] }}
                    @endif
                </div>
                @foreach ($itens as $i => $item)
                    @include('rpclinica.prontuario_eletronico.impressao.partials.item_numerado', ['item' => $item, 'numero' => $i + 1])
                @endforeach
            @endif

            @if ($observacao)
                <div class="caixa-cinza" style="margin-top: {{ empty($itens) ? '0' : '14px' }}; page-break-inside: avoid;">
                    <div class="rotulo">Observação</div>
                    <div class="texto" style="margin-top: 3px;">{!! $observacao !!}</div>
                </div>
            @endif
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">{{ $mensagemVazio }}</p>
    @endif
@endsection

{{--
    Prescrição de óculos ($oculos de ProntuarioEletronico::condutaImpressao()['oculos']): tabelas (para longe,
    adição, lentes prismáticas), lente e orientações. Cada tabela e a lente ficam inteiras na página.
    $cabecalho: closure opcional com o HTML que vai junto da primeira parte (título da seção no registro de atendimento).
--}}
@php
    $primeiraParte = true;
    $abrirParte = function () use (&$primeiraParte, $cabecalho) {
        if (!$primeiraParte) return '';
        $primeiraParte = false;
        return $cabecalho ? $cabecalho() : '';
    };
@endphp

@foreach ($oculos['tabelas'] as $rotulo => $tabela)
    <div style="page-break-inside: avoid; @if (!$primeiraParte) margin-top: 12px; @endif">
        {!! $abrirParte() !!}
        <div class="rotulo" style="margin-bottom: 5px;">{{ $rotulo }}</div>
        @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_olhos_conduta', ['tabela' => $tabela])
    </div>
@endforeach

@if ($oculos['lente'])
    <div style="page-break-inside: avoid; @if (!$primeiraParte) margin-top: 12px; @endif">
        {!! $abrirParte() !!}
        <div class="rotulo" style="margin-bottom: 5px;">Lente</div>
        <table class="caixas">
            <tr>
                @foreach ($oculos['lente'] as $rotulo => $valor)
                    <td style="width: 33.33%;">
                        <div class="caixa"><div class="rotulo">{{ $rotulo }}</div><div class="caixa-valor">{{ $valor }}</div></div>
                    </td>
                @endforeach
                @for ($i = count($oculos['lente']); $i < 3; $i++) <td style="width: 33.33%;"></td> @endfor
            </tr>
        </table>
    </div>
@endif

@if ($oculos['orientacoes'])
    <div @if (!$primeiraParte) style="margin-top: 12px;" @endif>
        {!! $abrirParte() !!}
        <div class="rotulo" style="margin-bottom: 5px;">Orientações</div>
        <div class="texto">{!! $oculos['orientacoes'] !!}</div>
    </div>
@endif

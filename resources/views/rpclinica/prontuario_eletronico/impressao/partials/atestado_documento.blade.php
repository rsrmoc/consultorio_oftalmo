{{--
    Quadros + texto de um atestado/declaração ($documento de condutaImpressao()['atestados']['documentos']).
    Quadros dividem a largura por igual; se algum tem linha de detalhe (CPF do acompanhante), todos ficam com a mesma altura.
--}}
@php
    $quadros = $documento['caixas'];
    $comDetalhe = collect($quadros)->contains(function ($q) { return !empty($q['detalhe']); });
@endphp
@if ($quadros)
    <table class="caixas">
        <tr>
            @foreach ($quadros as $quadro)
                <td style="width: {{ round(100 / count($quadros), 2) }}%;">
                    <div class="caixa grande @if ($quadro['destaque']) destaque @endif" @if ($comDetalhe) style="height: 46px;" @endif>
                        <div class="rotulo">{{ $quadro['rotulo'] }}</div>
                        <div class="caixa-valor">{{ $quadro['valor'] }}</div>
                        @if ($quadro['detalhe'])
                            <div class="detalhe" style="margin-top: 3px;">{{ $quadro['detalhe'] }}</div>
                        @endif
                    </div>
                </td>
            @endforeach
        </tr>
    </table>
@endif
<div class="declaracao">{{ $documento['texto'] }}</div>

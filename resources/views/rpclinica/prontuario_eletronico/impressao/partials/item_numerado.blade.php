{{-- Item de lista numerada: ['nome', 'etiqueta' (direita), 'detalhe', 'posologia', 'texto' (HTML seguro)] --}}
<table class="item-num">
    <tr>
        <td class="n"><div class="circulo">{{ $numero }}</div></td>
        <td>
            <div class="item-nome">{{ $item['nome'] }}</div>
            @if (!empty($item['detalhe']))
                <div class="item-detalhe">{{ $item['detalhe'] }}</div>
            @endif
            @if (!empty($item['posologia']))
                <div class="item-posologia">{{ $item['posologia'] }}</div>
            @endif
            @if (!empty($item['texto']))
                <div class="texto item-texto">{!! $item['texto'] !!}</div>
            @endif
        </td>
        @if (!empty($item['etiqueta']))
            <td class="etiqueta"><span class="pilula">{{ $item['etiqueta'] }}</span></td>
        @endif
    </tr>
</table>

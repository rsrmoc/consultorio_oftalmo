{{--
    Tabela Direito/Esquerdo da conduta: $tabela = ['colunas' => [rótulos], 'linhas' => [[rótulo, [valores]]]]
    $textoLivre (opcional): valores em texto comum alinhado à esquerda, em vez de números grandes centralizados (lente rígida)
--}}
@php $textoLivre = $textoLivre ?? false; @endphp
<table class="grade">
    <tr>
        <th style="width: {{ $textoLivre ? '16%' : '20%' }};"></th>
        @foreach ($tabela['colunas'] as $coluna) <th @if (!$textoLivre) class="centro" @endif>{{ $coluna }}</th> @endforeach
    </tr>
    @foreach ($tabela['linhas'] as [$rotulo, $valores])
        <tr>
            <td class="item">{{ $rotulo }}</td>
            @foreach ($valores as $valor) <td @if (!$textoLivre) class="num" @endif>{{ $valor }}</td> @endforeach
        </tr>
    @endforeach
</table>

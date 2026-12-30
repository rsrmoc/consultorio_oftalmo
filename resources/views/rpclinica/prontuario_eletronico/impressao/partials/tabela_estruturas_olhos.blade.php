{{-- Tabela "estrutura / olho direito / olho esquerdo" (biomicroscopia, mapeamento de retina...).
     Espera $linhas = [[rótulo, olho direito, olho esquerdo], ...];
     $larguraRotulo e $larguraOd opcionais (larguras das duas primeiras colunas). --}}
<table class="grade">
    <tr>
        <th style="width: {{ $larguraRotulo ?? '42%' }};"></th>
        <th style="width: {{ $larguraOd ?? '29%' }};">Olho direito</th>
        <th>Olho esquerdo</th>
    </tr>
    @foreach ($linhas as [$rotulo, $od, $oe])
        <tr>
            <td class="item">{{ $rotulo }}</td>
            <td>{{ $od }}</td>
            <td>{{ $oe }}</td>
        </tr>
    @endforeach
</table>

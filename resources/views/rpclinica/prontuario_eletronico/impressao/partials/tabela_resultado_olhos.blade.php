{{-- Exame com um resultado por olho (gonioscopia, esquiascopia, motilidade...).
     Espera $reg (com od e oe); $larguraRotulo opcional (largura da coluna dos rótulos). --}}
<table class="grade">
    <tr><td class="item" style="width: {{ $larguraRotulo ?? '72%' }};">Olho direito</td><td>{{ $reg->od }}</td></tr>
    <tr><td class="item">Olho esquerdo</td><td>{{ $reg->oe }}</td></tr>
</table>

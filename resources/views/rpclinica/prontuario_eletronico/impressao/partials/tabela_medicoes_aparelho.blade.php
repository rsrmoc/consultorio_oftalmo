{{-- Medições com horário, aparelho e valores por olho (tonometria, pressão intraocular).
     Espera $medicoes (registros com horario, cd_aparelho, od, oe) e $aparelhos (cd_aparelho => nome). --}}
<table class="grade">
    <tr>
        <th style="width: 20%;"></th>
        <th style="width: 27%;">Aparelho</th>
        <th class="centro">Direito <span style="text-transform: none;">(mmHg)</span></th>
        <th class="centro">Esquerdo <span style="text-transform: none;">(mmHg)</span></th>
    </tr>
    @foreach ($medicoes as $item)
        <tr>
            <td class="item">{{ $item->horario ? substr($item->horario, 0, 5) : '—' }}</td>
            <td>{{ $aparelhos[$item->cd_aparelho] ?? ($item->cd_aparelho ? ucfirst(str_replace('_', ' ', $item->cd_aparelho)) : '—') }}</td>
            <td class="num">{{ $item->od }}</td>
            <td class="num">{{ $item->oe }}</td>
        </tr>
    @endforeach
</table>

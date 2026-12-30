{{-- Curva tensional: aparelho, medições, gráfico e laudo.
     Espera $curva (ProntuarioCurvaTensional), $horas (medições com valor), $graficoCurva (data URI ou null)
     e $aparelhos (cd_aparelho => nome). --}}
@if ($curva->cd_aparelho)
    <div class="caixa">
        <div class="rotulo">Aparelho de medição</div>
        <div class="caixa-valor">{{ $aparelhos[$curva->cd_aparelho] ?? ucfirst(str_replace('_', ' ', $curva->cd_aparelho)) }}</div>
    </div>
@endif
@if ($horas->isNotEmpty())
    <table class="grade">
        <tr>
            <th style="width: 20%;"></th>
            <th class="centro">Direito <span style="text-transform: none;">(mmHg)</span></th>
            <th class="centro">Esquerdo <span style="text-transform: none;">(mmHg)</span></th>
        </tr>
        @foreach ($horas as $item)
            <tr>
                <td class="item">{{ $item->horario ? substr($item->horario, 0, 5) : '—' }}</td>
                <td class="num">{{ $item->od }}</td>
                <td class="num">{{ $item->oe }}</td>
            </tr>
        @endforeach
    </table>
@endif
@if ($graficoCurva)
    <div class="rotulo" style="margin: 12px 0 4px 0;">Gráfico</div>
    <img src="{{ $graficoCurva }}" style="width: 100%;">
@endif
@if (trim((string) $curva->ds_laudo) !== '')
    <div class="rotulo" style="margin: 12px 0 4px 0;">Laudo</div>
    <div class="texto">{!! nl2br(e($curva->ds_laudo)) !!}</div>
@endif

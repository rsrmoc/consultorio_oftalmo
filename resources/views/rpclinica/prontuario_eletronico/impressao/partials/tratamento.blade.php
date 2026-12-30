{{-- Um tratamento solicitado (de ProntuarioEletronico::condutaImpressao()['tratamentos']): título, tabela de doses/sessões e outras informações --}}
<div class="rotulo" style="margin-bottom: 5px;">{{ $tratamento['titulo'] }}</div>
@if ($tratamento['linhas'])
    <table class="grade">
        <tr>
            <th style="width: 11%;"></th>
            @foreach ($tratamento['colunas'] as $coluna)
                {{-- Nome do procedimento (laserterapia) costuma ser longo: reserva mais largura --}}
                <th @if ($coluna === 'Procedimento') style="width: 32%;" @endif>{{ $coluna }}</th>
            @endforeach
        </tr>
        @foreach ($tratamento['linhas'] as $linha)
            <tr>
                <td class="item" style="white-space: nowrap;">{{ $linha[0] }}</td>
                @foreach (array_slice($linha, 1) as $j => $valor)
                    {{-- Colunas curtas numa linha só; a sobra de largura vai para o fármaco/procedimento ($j === 1) --}}
                    <td @if ($j !== 1) style="white-space: nowrap;" @endif>{{ $valor ?: '—' }}</td>
                @endforeach
            </tr>
        @endforeach
    </table>
@endif
@if ($tratamento['outras_informacoes'])
    <div class="rotulo" style="margin: {{ $tratamento['linhas'] ? 12 : 0 }}px 0 4px 0;">Outras informações</div>
    <div class="texto">{!! $tratamento['outras_informacoes'] !!}</div>
@endif

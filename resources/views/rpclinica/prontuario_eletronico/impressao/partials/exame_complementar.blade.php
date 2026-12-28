{{-- Conteúdo de um exame complementar (montado em ProntuarioEletronico::examesComplementaresImpressao).
     Espera $exame: tipo "olhos" (um resultado por olho) ou "tabela" (aparelho, tabela por olho e textos).
     $larguraRotulo opcional: largura da coluna "Olho direito/esquerdo" no tipo "olhos". --}}
@if ($exame['tipo'] === 'olhos')
    @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_resultado_olhos', [
        'reg' => $exame['reg'],
        'larguraRotulo' => $larguraRotulo ?? '72%',
    ])
@else
    @if ($exame['aparelho'])
        <div class="caixa">
            <div class="rotulo">{{ $exame['aparelho'][0] }}</div>
            <div class="caixa-valor">{{ $exame['aparelho'][1] }}</div>
        </div>
    @endif

    @if (!empty($exame['linhas']))
        <table class="grade">
            <tr>
                <th style="width: {{ $exame['larguraRotulo'] }};"></th>
                @foreach ($exame['colunas'] as $coluna)
                    {{-- Unidade entre parênteses fica em minúsculas: "MD (dB)" --}}
                    @php preg_match('/^(.*?)(\s\(.+\))?$/', $coluna, $partes); @endphp
                    <th class="{{ $exame['centro'] ? 'centro' : '' }}">{{ $partes[1] }}@if (!empty($partes[2]))<span style="text-transform: none;">{{ $partes[2] }}</span>@endif</th>
                @endforeach
            </tr>
            @foreach ($exame['linhas'] as [$rotulo, $valores])
                <tr>
                    <td class="item">{{ $rotulo }}</td>
                    @foreach ($valores as $valor)
                        <td class="{{ $exame['centro'] ? 'num' : '' }}">{{ $valor }}</td>
                    @endforeach
                </tr>
            @endforeach
        </table>
    @endif

    @foreach ($exame['textos'] as $i => [$rotulo, $texto])
        <div class="rotulo" style="margin: {{ $i === 0 && empty($exame['linhas']) && !$exame['aparelho'] ? '0' : '12px' }} 0 4px 0;">{{ $rotulo }}</div>
        <div class="texto">{!! nl2br(e($texto)) !!}</div>
    @endforeach
@endif

{{-- Seção CONDUTA do registro de atendimento. $conduta vem de ProntuarioEletronico::condutaImpressao() --}}
@php
    $tituloCondutaPendente = true;
    $tituloConduta = function () use (&$tituloCondutaPendente) {
        if (!$tituloCondutaPendente) return '';
        $tituloCondutaPendente = false;
        return '<div class="secao" style="margin: 8px 0 14px 0;">Conduta</div>';
    };
    $plural = function ($n, $singular, $plural) { return $n . ' ' . ($n == 1 ? $singular : $plural); };
    $lista = 'rpclinica.prontuario_eletronico.impressao.partials.lista_numerada';
    $tabelaOlhos = 'rpclinica.prontuario_eletronico.impressao.partials.tabela_olhos_conduta';
@endphp

{{-- Solicitação de exames --}}
@if ($conduta['exames'])
    @php
        $observacao = $conduta['exames']['observacao'];
        $caixaObservacao = $observacao
            ? '<div class="caixa-cinza" style="margin-top: 12px;"><div class="rotulo">Observação</div><div class="texto" style="margin-top: 3px;">' . $observacao . '</div></div>'
            : null;
    @endphp
    @include($lista, [
        'titulo' => 'Solicitação de exames',
        'cabecalho' => $plural(count($conduta['exames']['itens']), 'exame solicitado', 'exames solicitados'),
        'itens' => $conduta['exames']['itens'],
        'tituloSecao' => $tituloConduta,
        'depois' => $caixaObservacao,
    ])
@endif

{{-- Solicitação de cirurgia --}}
@if ($conduta['cirurgias'])
    @include($lista, [
        'titulo' => 'Solicitação de cirurgia',
        'cabecalho' => $plural(count($conduta['cirurgias']), 'procedimento solicitado', 'procedimentos solicitados'),
        'itens' => $conduta['cirurgias'],
        'tituloSecao' => $tituloConduta,
    ])
@endif

{{-- APA — Avaliação pré-anestésica --}}
@if ($conduta['apa'])
    @include($lista, [
        'titulo' => 'APA — Avaliação pré-anestésica',
        'cabecalho' => $plural(count($conduta['apa']), 'exame solicitado', 'exames solicitados'),
        'itens' => $conduta['apa'],
        'tituloSecao' => $tituloConduta,
    ])
@endif

{{-- Encaminhamento --}}
@if ($conduta['encaminhamentos'])
    @include($lista, [
        'titulo' => 'Encaminhamento',
        'cabecalho' => 'Encaminho para avaliação de',
        'itens' => $conduta['encaminhamentos'],
        'tituloSecao' => $tituloConduta,
    ])
@endif

{{-- Prescrição medicamentosa --}}
@if ($conduta['prescricoes'])
    @include($lista, [
        'titulo' => 'Prescrição medicamentosa',
        'cabecalho' => $plural(count($conduta['prescricoes']), 'medicamento prescrito', 'medicamentos prescritos'),
        'itens' => $conduta['prescricoes'],
        'tituloSecao' => $tituloConduta,
    ])
@endif

{{-- Prescrição de óculos: cada parte fica inteira; o h3 vai junto com a primeira --}}
@if ($conduta['oculos'])
    <div class="bloco">
        @include('rpclinica.prontuario_eletronico.impressao.partials.oculos', [
            'oculos' => $conduta['oculos'],
            'cabecalho' => function () use ($tituloConduta) { return $tituloConduta() . '<h3>Prescrição de óculos</h3>'; },
        ])
    </div>
@endif

{{-- Lentes de contato --}}
@foreach ($conduta['lentes_contato'] as $i => $lente)
    <div class="bloco">
        <div style="page-break-inside: avoid;">
            @if ($i === 0)
                {!! $tituloConduta() !!}
                <h3>Lentes de contato</h3>
            @endif
            <div class="rotulo" style="margin-bottom: 5px; @if ($i > 0) margin-top: 4px; @endif">{{ $lente['titulo'] }}</div>
            @if ($lente['tabela'])
                @include($tabelaOlhos, ['tabela' => $lente['tabela']])
            @endif
            @foreach ($lente['caixas'] as $rotulo => $valor)
                <div class="caixa" style="margin: 10px 0 0 0;"><div class="rotulo">{{ $rotulo }}</div><div class="caixa-valor">{{ $valor }}</div></div>
            @endforeach
        </div>
        @if ($lente['orientacoes'])
            <div class="rotulo" style="margin: 12px 0 5px 0;">Orientações</div>
            <div class="texto">{!! $lente['orientacoes'] !!}</div>
        @endif
    </div>
@endforeach

{{-- Mais informações (texto do editor: pode passar de uma página) --}}
@if ($conduta['mais_informacoes'])
    <div class="bloco">
        {!! $tituloConduta() !!}
        <h3>Mais informações</h3>
        <div class="texto">{!! $conduta['mais_informacoes'] !!}</div>
    </div>
@endif

{{-- Retorno --}}
@if ($conduta['retorno'])
    <div class="bloco inteiro">
        {!! $tituloConduta() !!}
        <h3>Retorno</h3>
        <table class="caixas">
            <tr>
                <td style="width: 33.33%;">
                    <div class="caixa grande"><div class="rotulo">Data de retorno</div><div class="caixa-valor">{{ $conduta['retorno'] }}</div></div>
                </td>
                <td></td>
            </tr>
        </table>
    </div>
@endif

{{-- Atestados / declarações --}}
@if ($conduta['atestados'])
    @foreach ($conduta['atestados']['documentos'] as $documento)
        <div class="bloco inteiro">
            {!! $tituloConduta() !!}
            <h3>{{ $documento['titulo'] }}</h3>
            @include('rpclinica.prontuario_eletronico.impressao.partials.atestado_documento')
        </div>
    @endforeach
    @if ($conduta['atestados']['mais_informacoes'])
        <div class="bloco inteiro" @if ($conduta['atestados']['documentos']) style="margin-top: 10px;" @endif>
            {!! $tituloConduta() !!}
            @if (!$conduta['atestados']['documentos'])
                <h3>Atestados / declarações</h3>
            @endif
            <div class="rotulo" style="margin-bottom: 4px;">Mais informações</div>
            <div class="texto">{!! $conduta['atestados']['mais_informacoes'] !!}</div>
        </div>
    @endif
@endif

{{-- Laudo médico (texto do editor: pode passar de uma página) --}}
@if ($conduta['laudos'])
    <div class="bloco">
        {!! $tituloConduta() !!}
        <h3>Laudo médico</h3>
        @foreach ($conduta['laudos'] as $laudo)
            <div @if (!$loop->first) style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e5e7eb;" @endif>
                @if ($laudo['titulo'])
                    <div class="rotulo" style="margin-bottom: 5px;">{{ $laudo['titulo'] }}</div>
                @endif
                @if ($laudo['texto'])
                    <div class="texto">{!! $laudo['texto'] !!}</div>
                @endif
                @if ($laudo['observacao'])
                    <div class="rotulo" style="margin: 10px 0 4px 0;">Observação</div>
                    <div class="texto">{!! $laudo['observacao'] !!}</div>
                @endif
            </div>
        @endforeach
    </div>
@endif

{{-- Orientação ao paciente --}}
@if ($conduta['orientacoes'])
    <div class="bloco">
        {!! $tituloConduta() !!}
        <h3>Orientação ao paciente</h3>
        @foreach ($conduta['orientacoes'] as $orientacao)
            <div class="rotulo" style="margin: {{ $loop->first ? 0 : 14 }}px 0 5px 0;">{{ $orientacao['titulo'] }}</div>
            <div class="texto">{!! $orientacao['texto'] !!}</div>
        @endforeach
    </div>
@endif

{{-- Solicitação de tratamento: cada tratamento (tabela + outras informações) fica inteiro --}}
@if ($conduta['tratamentos'])
    <div class="bloco">
        @foreach ($conduta['tratamentos'] as $tratamento)
            <div style="page-break-inside: avoid; @if (!$loop->first) margin-top: 14px; @endif">
                @if ($loop->first)
                    {!! $tituloConduta() !!}
                    <h3>Solicitação de tratamento</h3>
                @endif
                @include('rpclinica.prontuario_eletronico.impressao.partials.tratamento')
            </div>
        @endforeach
    </div>
@endif

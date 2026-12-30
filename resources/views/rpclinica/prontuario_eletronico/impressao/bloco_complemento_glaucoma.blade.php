@extends('rpclinica.prontuario_eletronico.impressao.layout_sus')

@section('titulo', 'Programa Glaucoma')

@section('conteudo')
    @php
        // $glaucoma vem de ProntuarioEletronico::complementoGlaucomaImpressao()
        $p = $glaucoma['paciente'];

        // Valor preenchido ou linha em branco para preencher à mão
        $campo = function ($valor, $largura = '45%') {
            return trim((string) $valor) !== ''
                ? '<div class="v">' . e($valor) . '</div>'
                : '<div class="lb" style="width: ' . $largura . ';"></div>';
        };
        $cx = function ($marcado) {
            return '<span class="cx">' . ($marcado ? 'X' : '&nbsp;') . '</span>';
        };
        // "O.D.: ______" ocupando a largura do quadro
        $linhaRotulo = function ($rotulo) {
            return '<table style="width: 100%; border-collapse: collapse; margin-top: 3px;"><tr>'
                . '<td style="border: 0; padding: 0; width: 1%; white-space: nowrap; font-size: 11px;">' . e($rotulo) . '&nbsp;</td>'
                . '<td style="border: 0; padding: 0;"><div class="lb"></div></td>'
                . '<td style="border: 0; padding: 0; width: 18%;"></td></tr></table>';
        };

        // Marca do SUS (cruz azul) em SVG
        $marcaSus = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">'
            . '<path d="M13 0 H27 V13 H40 V27 H27 V40 H13 V27 H0 V13 H13 Z" fill="#1f5fae"/>'
            . '<path d="M0 17 L14 17 L26 23 L40 23" fill="none" stroke="#ffffff" stroke-width="2.4"/>'
            . '</svg>');

        $linhasTratamento = [
            '1ª linha' => ['timolol' => 'Timolol 0,5%'],
            '2ª linha' => ['brinzolamida' => 'Brinzolamida 1%', 'brimonidina' => 'Brimonidina 0,2%', 'dorzolamida' => 'Dorzolamida 2%'],
            '3ª linha' => ['travoprosta' => 'Travoprosta 0,004%', 'latanoprosta' => 'Latanoprosta 0,005%', 'bimatoprosta' => 'Bimatoprosta 0,03%'],
        ];
        $medicamentosLme = array_pad(array_slice($glaucoma['linhas'], 0, 6), 6, null);
    @endphp

    {{-- ===================== 1. Tratamento indicado ===================== --}}
    @include('rpclinica.prontuario_eletronico.impressao.partials.sus_topo', ['tituloSus' => 'Tratamento Indicado — Programa Glaucoma', 'subtituloSus' => null])

    <table class="form" style="margin-top: 14px;">
        <tr>
            <td style="width: 62%;"><div class="r">Paciente</div><div class="v">{{ $p['nome'] }}</div></td>
            <td style="width: 22%;"><div class="r">CNS / CPF</div>@if ($p['documento'])<div class="v">{{ $p['documento'] }}</div>@endif</td>
            <td style="width: 16%;"><div class="r">Data</div><div class="v">{{ $emitidoEm }}</div></td>
        </tr>
    </table>

    @foreach ($linhasTratamento as $linha => $opcoes)
        <div class="sus-secao" style="margin-top: 20px;">{{ $linha }}</div>
        @foreach ($opcoes as $chave => $nome)
            <div style="margin-top: {{ $loop->first ? 12 : 16 }}px;">
                <div class="ind-nome">{!! $cx(isset($glaucoma['indicados'][$chave])) !!}{{ $nome }}</div>
                @if (isset($glaucoma['indicados'][$chave]))
                    <div class="ind-posologia">Posologia: {{ $glaucoma['indicados'][$chave] }}</div>
                @else
                    <div class="ind-posologia">Posologia: <span class="lb-inline" style="width: 370px;"></span></div>
                @endif
            </div>
        @endforeach
    @endforeach

    <div class="assinatura" style="margin-top: 42px;"></div>
    <div class="assinatura-texto">Assinatura e carimbo do prescritor responsável — {{ $glaucoma['medico']['nome'] }}</div>
    <div class="nota" style="margin-top: 22px;">Enviar junto a este formulário prescrição em receituário médico e relatório médico com CID.</div>

    {{-- ===================== 2 e 3. Fichas ===================== --}}
    <div style="page-break-before: always;">
        @include('rpclinica.prontuario_eletronico.impressao.partials.glaucoma_ficha', ['tituloFicha' => 'Acompanhamento e avaliação — Programa Glaucoma'])
    </div>
    <div style="page-break-before: always;">
        @include('rpclinica.prontuario_eletronico.impressao.partials.glaucoma_ficha', ['tituloFicha' => 'Consulta para diagnóstico — Programa Glaucoma'])
    </div>

    {{-- ===================== 4. Termo (duas vias) ===================== --}}
    @for ($via = 1; $via <= 2; $via++)
        <div style="page-break-before: always;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.glaucoma_termo')
        </div>
    @endfor

    {{-- ===================== 5. LME ===================== --}}
    <div style="page-break-before: always;">
        @include('rpclinica.prontuario_eletronico.impressao.partials.sus_topo', [
            'tituloSus' => 'Laudo de Solicitação, Avaliação e Autorização de Medicamento(s)',
            'subtituloSus' => 'Componente Especializado da Assistência Farmacêutica · Solicitação de medicamento(s)',
        ])

        <table class="form" style="margin-top: 14px;">
            <tr class="def">
                <td style="width: 6%;"></td><td style="width: 19%;"></td><td style="width: 27%;"></td>
                <td style="width: 16%;"></td><td style="width: 16%;"></td><td style="width: 16%;"></td>
            </tr>
            <tr>
                <td colspan="2"><div class="r">1 - Nº do CNES*</div>@if ($glaucoma['empresa']['cnes'])<div class="v">{{ $glaucoma['empresa']['cnes'] }}</div>@endif</td>
                <td colspan="4"><div class="r">2 - Nome do estabelecimento de saúde solicitante</div><div class="v">{{ $glaucoma['empresa']['nome'] }}</div></td>
            </tr>
            <tr>
                <td colspan="4"><div class="r">3 - Nome completo do paciente*</div><div class="v">{{ $p['nome'] }}</div></td>
                <td colspan="2"><div class="r">5 - Peso do paciente*</div></td>
            </tr>
            <tr>
                <td colspan="4" style="height: 30px;"><div class="r">4 - Nome da mãe do paciente*</div>@if ($p['mae'])<div class="v">{{ $p['mae'] }}</div>@endif</td>
                <td colspan="2"><div class="r">6 - Altura do paciente*</div></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="2"><div class="r">7 - Medicamento(s)*</div></td>
                <td colspan="3" style="padding: 6px 0 5px 0;">
                    <div class="r" style="padding-left: 7px;">8 - Quantidade solicitada*</div>
                    <table style="width: 100%; border-collapse: collapse; margin-top: 4px;">
                        <tr>
                            @foreach (['1º mês', '2º mês', '3º mês'] as $mes)
                                <td style="border: 0; padding: 0; width: 33.3%; text-align: center;" class="r">{{ $mes }}</td>
                            @endforeach
                        </tr>
                    </table>
                </td>
            </tr>
            @foreach ($medicamentosLme as $i => $m)
                <tr>
                    <td style="text-align: center; font-weight: bold; font-size: 11.5px; vertical-align: middle;">{{ $i + 1 }}</td>
                    <td colspan="2" style="{{ $m ? '' : 'height: 16px;' }}">
                        @if ($m)
                            <div style="font-size: 11px;">{{ $m['medicamento'] }}</div>
                            @if ($m['detalhe'])<div class="v-peq">{{ $m['detalhe'] }}</div>@endif
                        @endif
                    </td>
                    @foreach (['mes1', 'mes2', 'mes3'] as $mes)
                        <td style="text-align: center; font-size: 11px;">{{ $m[$mes] ?? '' }}</td>
                    @endforeach
                </tr>
            @endforeach
            <tr>
                <td colspan="2"><div class="r">9 - CID-10*</div>@if ($glaucoma['cid'])<div class="v">{{ $glaucoma['cid']['codigo'] }}</div>@endif</td>
                <td colspan="4"><div class="r">10 - Diagnóstico</div>@if ($glaucoma['cid'])<div class="v">{{ $glaucoma['cid']['descricao'] }}</div>@endif</td>
            </tr>
            <tr>
                <td colspan="6" style="height: 70px;"><div class="r">11 - Anamnese*</div>@if ($glaucoma['anamnese'])<div class="v">{!! $glaucoma['anamnese'] !!}</div>@endif</td>
            </tr>
            <tr>
                <td colspan="6">
                    <div class="r">12 - Paciente realizou tratamento prévio ou está em tratamento da doença?*</div>
                    <div class="op" style="margin-top: 4px;">
                        {!! $cx($glaucoma['tratamento_previo'] === false) !!}Não &nbsp;&nbsp;&nbsp;
                        {!! $cx($glaucoma['tratamento_previo'] === true) !!}Sim. Relatar: &nbsp;&nbsp;
                        @if ($glaucoma['relato']){{ $glaucoma['relato'] }}@else<span class="lb-inline" style="width: 300px;"></span>@endif
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="6">
                    <div class="r">13 - Atestado de capacidade*</div>
                    <div class="op" style="line-height: 1.5;">A solicitação do medicamento deverá ser realizada pelo paciente. Entretanto, fica dispensada a obrigatoriedade da presença física do paciente considerado incapaz de acordo com os artigos 3º e 4º do Código Civil. O paciente é considerado incapaz?</div>
                    <div class="op">
                        {!! $cx($glaucoma['incapaz'] === false) !!}Não &nbsp;&nbsp;&nbsp;
                        {!! $cx($glaucoma['incapaz'] === true) !!}Sim. Indicar o nome do responsável pelo paciente, o qual poderá realizar a solicitação do medicamento:
                    </div>
                    @if ($glaucoma['incapaz'] === true && $p['responsavel'])
                        <div class="v" style="margin-top: 10px; width: 60%; border-bottom: 1px solid #374151; padding-bottom: 2px;">{{ $p['responsavel'] }}</div>
                    @else
                        <div class="lb" style="width: 60%; margin-top: 8px;"></div>
                    @endif
                    <div class="r" style="margin-top: 5px;">Nome do responsável</div>
                </td>
            </tr>
        </table>
    </div>

    <div style="page-break-before: always;">
        <table class="form">
            <tr class="def"><td style="width: 33%;"></td><td style="width: 19%;"></td><td style="width: 48%;"></td></tr>
            <tr>
                <td colspan="2"><div class="r">14 - Nome do médico solicitante*</div><div class="v">{{ $glaucoma['medico']['nome'] }}</div></td>
                <td rowspan="2" style="vertical-align: middle;"><div class="r">17 - Assinatura e carimbo do médico*</div></td>
            </tr>
            <tr>
                <td style="height: 44px;"><div class="r">15 - Nº do Cartão Nacional de Saúde (CNS) do médico solicitante*</div></td>
                <td><div class="r">16 - Data da solicitação*</div><div class="v">{{ $emitidoEm }}</div></td>
            </tr>
            <tr>
                <td colspan="3">
                    <div class="r">18 - Campos abaixo preenchidos por*:</div>
                    <div class="op" style="margin-top: 4px;">
                        {!! $cx(false) !!}Paciente &nbsp;&nbsp; {!! $cx(false) !!}Mãe do paciente &nbsp;&nbsp;
                        {!! $cx(false) !!}Responsável (descrito no item 13) &nbsp;&nbsp; {!! $cx(false) !!}Médico solicitante
                    </div>
                    <div class="op">
                        {!! $cx(false) !!}Outro, informar nome: <span class="lb-inline" style="width: 240px;"></span>
                        e CPF: <span class="lb-inline" style="width: 140px;"></span>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="r">19 - Raça/Cor/Etnia informado pelo paciente ou responsável*</div>
                    <div class="op" style="margin-top: 4px;">
                        @foreach (['Branca', 'Preta', 'Parda', 'Amarela', 'Indígena'] as $raca)
                            {!! $cx(false) !!}{{ $raca }}&nbsp;&nbsp;
                        @endforeach
                    </div>
                    <div class="r" style="margin-top: 4px;">Indígena: informar etnia <span class="lb-inline" style="width: 150px;"></span></div>
                </td>
                <td><div class="r">20 - Telefone(s) para contato do paciente</div>@if ($p['telefone'])<div class="v">{{ $p['telefone'] }}</div>@endif</td>
            </tr>
            <tr>
                <td colspan="2" style="height: 44px;">
                    <div class="r">21 - Número do documento do paciente</div>
                    <div class="op" style="margin-top: 4px;">
                        {!! $cx($p['documento_tipo'] === 'CPF') !!}CPF &nbsp;&nbsp; {!! $cx($p['documento_tipo'] === 'CNS') !!}CNS
                        @if ($p['documento']) &nbsp;&nbsp; {{ $p['documento'] }}@endif
                    </div>
                </td>
                <td rowspan="2" style="vertical-align: middle;"><div class="r">23 - Assinatura do responsável pelo preenchimento*</div></td>
            </tr>
            <tr>
                <td colspan="2" style="height: 26px;"><div class="r">22 - Correio eletrônico do paciente</div>@if ($p['email'])<div class="v">{{ $p['email'] }}</div>@endif</td>
            </tr>
        </table>
        <div class="nota" style="margin-top: 10px; font-weight: bold;">* Campos de preenchimento obrigatório.</div>
    </div>
@endsection

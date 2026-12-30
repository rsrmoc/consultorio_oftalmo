<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>
    {{-- Layout comum dos documentos do prontuário: cabeçalho e rodapé repetem em todas as páginas --}}
    @php
        $nomeProfissional = mb_strtoupper($profissional->nm_profissional ?? '');
        $empresaNome = $empresa ? ($empresa->razao_social ?: $empresa->nm_empresa) : '';
        $empresaInfo = $empresa ? collect([$empresa->end, $empresa->contato])->filter()->implode(' · ') : '';
    @endphp
    <style>
        @page { margin: 205px 45px 105px 45px; }
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 11px; color: #111827; margin: 0; }

        /* ---------- Cabeçalho (repete em todas as páginas) ---------- */
        #cabecalho { position: fixed; top: -180px; left: 0; right: 0; height: 170px; }
        .topo { width: 100%; border-collapse: collapse; border-bottom: 1.5px solid #111827; }
        .topo td { vertical-align: middle; padding: 0 0 10px 0; }
        .topo .logo img { max-height: 52px; max-width: 150px; }
        .topo .titulo { text-align: right; }
        .topo .titulo .doc { font-size: 19px; font-weight: bold; color: #111827; }
        .topo .titulo .emitido { font-size: 8.5px; color: #4b5563; margin-top: 3px; }

        .identificacao { width: 100%; margin-top: 14px; background: #f3f4f6; border-radius: 6px; border-collapse: separate; }
        .identificacao td { vertical-align: top; padding: 10px 12px; width: 50%; }
        .rotulo { font-size: 7px; color: #6b7280; letter-spacing: .8px; text-transform: uppercase; }
        .nome { font-size: 12px; font-weight: bold; color: #111827; margin-top: 3px; text-transform: uppercase; }
        .detalhe { font-size: 8.5px; color: #6b7280; margin-top: 2px; }

        /* ---------- Rodapé (repete em todas as páginas) ---------- */
        #rodape { position: fixed; bottom: -85px; left: 0; right: 0; height: 80px; }
        .assina { width: 100%; border-collapse: collapse; }
        .assina td { vertical-align: bottom; }
        .assina .local { font-size: 8.5px; color: #4b5563; padding-bottom: 3px; }
        .assina .linha { width: 245px; border-top: 1.5px solid #111827; text-align: center; padding-top: 5px; font-size: 9px; font-weight: bold; }
        .empresa { margin-top: 10px; border-top: 1px solid #e5e7eb; padding-top: 6px; font-size: 7px; color: #6b7280; padding-right: 70px; }
        .empresa b { color: #374151; }

        /* ---------- Conteúdo ---------- */
        .secao { background: #f3f4f6; border-radius: 5px; padding: 8px 10px; font-size: 9px; font-weight: bold;
                 letter-spacing: 1.2px; text-transform: uppercase; margin: 6px 0 4px 0; }
        .bloco { margin-top: 14px; }
        /* Blocos de tabela não se dividem entre páginas (evita título sozinho no fim da página) */
        .bloco.inteiro { page-break-inside: avoid; }
        .bloco h3 { font-size: 11.5px; font-weight: bold; margin: 0 0 8px 0; padding-bottom: 4px; border-bottom: 1px solid #e5e7eb; }
        .texto { font-size: 10.5px; line-height: 1.45; color: #1f2937; }
        .texto p { margin: 0; }
        .vazio { color: #9ca3af; }

        table.grade { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #e5e7eb; border-radius: 6px; }
        table.grade th { background: #f9fafb; font-size: 7px; font-weight: normal; color: #6b7280; letter-spacing: .8px;
                         text-transform: uppercase; text-align: left; padding: 6px 10px; border-bottom: 1px solid #e5e7eb; }
        table.grade td { padding: 7px 10px; font-size: 10.5px; border-top: 1px solid #eef0f2; }
        table.grade tr:first-child td { border-top: 0; }
        table.grade td.item { font-weight: bold; background: #f9fafb; font-size: 10px; }
        table.grade th + th, table.grade td + td { border-left: 1px solid #e5e7eb; }
        table.grade th.centro { text-align: center; }
        table.grade td.num { text-align: center; font-size: 12.5px; font-weight: bold; color: #111827; }

        .caixa { border: 1px solid #e5e7eb; border-radius: 6px; padding: 7px 10px; margin-bottom: 12px; }
        .caixa-valor { font-size: 11px; font-weight: bold; color: #111827; margin-top: 2px; }

        table.lista { width: 100%; border-collapse: collapse; }
        table.lista td { padding: 6px 0; border-bottom: 1px solid #e5e7eb; font-size: 10.5px; }
        table.lista td.valor { text-align: right; font-weight: bold; }
        table.lista td.rotulo-lista { color: #4b5563; }

        /* Lista numerada (solicitações, encaminhamentos...): número, nome, etiqueta à direita e texto abaixo */
        .cabeca-lista { padding-bottom: 6px; border-bottom: 1px solid #e5e7eb; }
        table.item-num { width: 100%; border-collapse: collapse; border-bottom: 1px solid #e5e7eb; page-break-inside: avoid; }
        table.item-num td { vertical-align: top; padding: 9px 0; }
        table.item-num td.n { width: 22px; }
        .circulo { width: 14px; height: 14px; border-radius: 7px; background: #111827; color: #fff; font-size: 7.5px;
                   font-weight: bold; text-align: center; line-height: 14px; margin-top: 1px; }
        .item-nome { font-size: 12px; font-weight: bold; color: #111827; }
        .item-detalhe { font-size: 8.5px; color: #6b7280; margin-top: 2px; }
        .item-posologia { font-size: 10px; color: #1f2937; margin-top: 4px; }
        .item-texto { color: #4b5563; margin-top: 3px; }
        table.item-num td.etiqueta { text-align: right; width: 28%; padding-left: 8px; }
        .pilula { border: 1px solid #d1d5db; border-radius: 3px; padding: 2px 5px; font-size: 8.5px; color: #374151; }

        /* Caixas lado a lado (lente dos óculos, atestado) */
        table.caixas { width: 100%; border-collapse: collapse; }
        table.caixas td { vertical-align: top; padding: 0 8px 0 0; }
        table.caixas td:last-child { padding-right: 0; }
        table.caixas .caixa { margin-bottom: 0; }
        .caixa.grande .caixa-valor { font-size: 15px; margin-top: 3px; }
        .caixa.destaque { border-color: #111827; }
        .caixa-cinza { background: #f3f4f6; border-radius: 6px; padding: 8px 12px; }
        .declaracao { font-size: 11.5px; line-height: 1.6; color: #111827; margin-top: 12px; }

        /* Orientação ao paciente: texto do editor em letra maior e listas compactas */
        .texto-orientacao { font-size: 11.5px; line-height: 1.6; }
        .texto-orientacao ul, .texto-orientacao ol { margin: 0; padding-left: 20px; }

        /* Laudo médico: título opcional e texto do editor em letra maior */
        .laudo-titulo { font-size: 14px; font-weight: bold; color: #111827; margin: 4px 0 8px 0; }
        .texto-laudo { font-size: 12px; line-height: 1.65; color: #111827; }
        .texto-laudo p { margin: 0; }
        .texto-laudo ul, .texto-laudo ol { margin: 0; padding-left: 20px; }

        /* Prescrição medicamentosa (lista por via de uso) */
        .presc-nome { font-size: 13px; font-weight: bold; color: #111827; }
        .presc-produto { font-size: 8px; color: #6b7280; margin-top: 3px; text-transform: uppercase; }
        .presc-posologia { font-size: 12px; color: #111827; margin-top: 8px; }
        .presc-orientacao { font-size: 9.5px; color: #374151; margin-top: 6px; border-left: 2px solid #d1d5db; padding-left: 8px; }

        /* Receita de controle especial: quadros lado a lado */
        .via-receita { text-align: right; font-size: 8.5px; font-weight: bold; letter-spacing: .8px; text-transform: uppercase; margin-bottom: 10px; }
        table.quadros { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.quadros td.quadro { width: 49%; vertical-align: top; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; }
        table.quadros td.vao { width: 2%; }
        .quadro.destaque, .quadro-inteiro.destaque { border-color: #111827 !important; }
        .quadro-inteiro { border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; margin-bottom: 12px; }
        .quadro-titulo { font-size: 7px; font-weight: bold; letter-spacing: .8px; text-transform: uppercase; color: #111827; }
        .quadro-titulo.cinza { font-weight: normal; color: #6b7280; }
        .quadro-grande { font-size: 15px; font-weight: bold; color: #111827; margin-top: 5px; }
        .quadro-nota { font-size: 8.5px; color: #4b5563; margin-top: 5px; }
        .quadro-linha { font-size: 10.5px; color: #111827; margin-top: 4px; line-height: 1.4; }
        .quadro-linha .r { font-size: 7.5px; color: #6b7280; letter-spacing: .5px; text-transform: uppercase; }
        .campo-linha { border-bottom: 1px solid #9ca3af; height: 20px; }
    </style>
</head>
<body>
    {{-- A marca d'água (logo da empresa) é desenhada em cada página por ProntuarioEletronico::renderizarPdf() --}}

    <div id="cabecalho">
        <table class="topo">
            <tr>
                <td class="logo">
                    @if ($empresa && $empresa->logo)
                        <img src="data:{{ $empresa->type_logo ?: 'image/png' }};base64,{{ $empresa->logo }}">
                    @else
                        <b style="font-size: 13px;">{{ $empresa->nm_empresa ?? '' }}</b>
                    @endif
                </td>
                <td class="titulo">
                    <div class="doc">@yield('titulo')</div>
                    <div class="emitido">Emitido em {{ $emitidoEm }}</div>
                </td>
            </tr>
        </table>

        <table class="identificacao">
            <tr>
                <td>
                    <div class="rotulo">Paciente</div>
                    <div class="nome">{{ $paciente->nm_paciente ?? '' }}</div>
                    <div class="detalhe">
                        {{ collect([$idade !== null ? $idade . ' anos' : null, 'Prontuário ' . $agendamento->cd_paciente])->filter()->implode(' · ') }}
                    </div>
                </td>
                <td>
                    <div class="rotulo">Profissional</div>
                    <div class="nome">{{ $nomeProfissional }}</div>
                    @if ($profissional && ($profissional->conselho || $profissional->crm))
                        <div class="detalhe">{{ trim(($profissional->conselho ?? '') . ' ' . ($profissional->crm ?? '')) }}</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div id="rodape">
        <table class="assina">
            <tr>
                <td class="local">{{ $empresa->cidade ?? '' }}{{ ($empresa->cidade ?? '') ? ', ' : '' }}{{ $dataExtenso }}</td>
                <td style="width: 245px;"><div class="linha">{{ $nomeProfissional }}</div></td>
            </tr>
        </table>
        <div class="empresa"><b>{{ $empresaNome }}</b>@if ($empresaInfo) · {{ $empresaInfo }}@endif</div>
    </div>


    @yield('conteudo')

</body>
</html>

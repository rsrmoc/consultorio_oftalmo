<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Conta do Atendimento #{{ $agendamento->cd_agendamento }}</title>
    <style>
        @page {
            margin: 34px 26px 42px 26px;
        }

        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            color: #000;
            font-size: 11px;
            line-height: 1.22;
        }

        .report {
            width: 100%;
        }

        .header-table,
        .meta-table,
        .report-table,
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: top;
            padding: 0;
        }

        .header-left {
            width: 62%;
        }

        .header-center {
            width: 14%;
        }

        .header-right {
            width: 24%;
            text-align: right;
            white-space: nowrap;
        }

        .company {
            font-size: 20px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .system-line,
        .title-line,
        .header-right div {
            font-size: 12px;
        }

        .title-line {
            font-weight: 700;
        }

        .rule {
            border-bottom: 1px solid #000;
            margin: 6px 0 8px 0;
        }

        .filter-line {
            text-align: center;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .filter-line strong {
            font-weight: 700;
        }

        .meta-table {
            margin-bottom: 10px;
        }

        .meta-table td {
            padding: 1px 0;
            font-size: 11px;
        }

        .meta-label {
            font-weight: 700;
            width: 14%;
            white-space: nowrap;
        }

        .meta-value {
            width: 36%;
            padding-right: 10px;
        }

        .report-table thead th {
            font-size: 11px;
            font-weight: 700;
            text-align: left;
            padding: 3px 4px 4px 4px;
            border-bottom: 1px solid #000;
        }

        .report-table tbody td {
            font-size: 11px;
            padding: 3px 4px;
            vertical-align: top;
            border-bottom: 1px solid #d4d4d4;
        }

        .report-table tbody tr:last-child td {
            border-bottom: 1px solid #000;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .summary-table {
            margin-top: 10px;
        }

        .summary-table td {
            padding: 5px 6px;
            font-size: 11px;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        .summary-table .label {
            font-weight: 700;
            text-transform: uppercase;
        }

        .summary-table .value {
            text-align: right;
            font-weight: 700;
        }

        .empty-row td {
            text-align: center;
            padding: 10px 4px;
        }

        .signature-block {
            width: 42%;
            margin-left: auto;
            margin-top: 48px;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #000;
            padding-top: 5px;
            font-size: 11px;
        }

        .muted {
            color: #111;
        }
    </style>
</head>
<body>

    @php
        $parcelasResumo = collect($agendamento->boleto ?? []);

        $parseValor = function ($valor) {
            if ($valor === null || $valor === '') {
                return 0.0;
            }

            if (is_string($valor)) {
                $valor = preg_replace('/[^\d,.-]/', '', $valor);

                if (strpos($valor, ',') !== false) {
                    $valor = str_replace('.', '', $valor);
                    $valor = str_replace(',', '.', $valor);
                }
            }

            return (float) $valor;
        };

        $NrParcela = $parcelasResumo->count();

        $totalConta = $parcelasResumo->sum(function ($item) use ($parseValor) {
            return $parseValor($item->vl_boleto ?? 0);
        });

        $totalRecebido = $parcelasResumo->sum(function ($item) use ($parseValor) {
            return $parseValor($item->vl_pagrec ?? 0);
        });

        $totalDescontos = $parcelasResumo->sum(function ($item) use ($parseValor) {
            if (($item->situacao ?? '') !== 'QUITADO') {
                return 0;
            }

            $desconto = $parseValor($item->vl_boleto ?? 0) - $parseValor($item->vl_pagrec ?? 0);

            return $desconto > 0 ? $desconto : 0;
        });
    @endphp


    <div class="report">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <div class="title-line">{{ mb_convert_case($empresa->nm_empresa ?? ' -- ', MB_CASE_TITLE, 'UTF-8') }}</div>
                    <div class="system-line">RPclinic Sistemas</div>
                    <div class="title-line">Conta a Receber do Atendimento</div>
                </td>
                <td class="header-center"></td>
                <td class="header-right">
                    <div>Emitido por:  {{ mb_convert_case(auth()->user()?->nm_usuario ?? ' -- ', MB_CASE_TITLE, 'UTF-8') }}</div>
                    <div>Em: {{ date('d/m/Y H:i') }}</div>
                    <div class="title-line" >#Recibo</div>
                </td>
            </tr>
        </table>

        <div class="rule"></div>

        <div class="filter-line" >
            <strong>Atendimento: {{ $agendamento->cd_agendamento ?? '--' }}</strong>
        </div>

        <div class="rule"></div>

        <table class="meta-table">
            <tr>
                <td class="meta-label">Atendimento:</td>
                <td class="meta-value">{{ $agendamento->cd_agendamento ?? '--' }}</td>
                <td class="meta-label">Data:</td>
                <td class="meta-value">{{ date('d/m/Y', strtotime($agendamento->dt_agenda)) ?? '--' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Paciente:</td>
                <td class="meta-value">{{ mb_strtoupper($agendamento->paciente->nm_paciente ?? '--', 'UTF-8') }}</td>
                <td class="meta-label">Profissional:</td>
                <td class="meta-value">{{ mb_strtoupper($agendamento->profissional->nm_profissional ?? '--', 'UTF-8') }}</td>
            </tr>
            <tr>
                <td class="meta-label">Tipo:</td>
                <td class="meta-value">{{ mb_strtoupper($agendamento->tipo_atend->nm_tipo_atendimento ?? '--', 'UTF-8') }}</td>
                <td class="meta-label">Local:</td>
                <td class="meta-value">{{ mb_strtoupper($agendamento->local->nm_local ?? '--', 'UTF-8') }}</td>
            </tr>
            <tr>
                <td class="meta-label">Convênio:</td>
                <td class="meta-value">{{ mb_strtoupper($agendamento->convenio->nm_convenio ?? '--', 'UTF-8') }}</td>
                <td class="meta-label">Agenda:</td>
                <td class="meta-value">{{ mb_strtoupper($agendamento->agenda->nm_agenda ?? '--', 'UTF-8') }}</td>
            </tr>
        </table>

        <table class="report-table">
            <thead>
                <tr>
                    <th  class="text-left">Codigo</th>
                    <th  class="text-left">Documento</th>
                    <th  class="text-left">Vencimento</th>
                    <th  class="text-left">Valor</th>
                    <th  class="text-left">Forma de Recebimento</th>
                    <th  class="text-left">Data Recebimento</th>
                    <th  class="text-left">Valor Recebido</th>
                    <th style="text-align: right">Desconto</th>
                    <th  class="text-left">Situação</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agendamento->boleto ?? [] as $item)
                    <tr>
                        <td class="text-left" ><b>{{ $item->cd_documento_boleto ?? '--' }}</b></td>
                        <td class="text-left">{{ $item->doc_boleto ??   '--' }}</td>
                        <td class="text-left">{{ date('d/m/Y', strtotime($item->dt_vencimento)) ??   '--' }}</td>
                        <td class="text-left">{{ $item->vl_boleto ??   '--' }}</td>
                        <td class="text-left">{{ $item->forma->nm_forma_pag ??   '--' }}</td>
                        <td class="text-left">{{ ($item->dt_pagrec ? date('d/m/Y', strtotime($item->dt_pagrec)) : ' -- ')  }}</td>
                        <td class="text-right">{{ number_format((float) ($item->vl_pagrec ?? 0), 2, ',', '.') }}</td>
                        <td class="text-right">{{ number_format((float) ( ($item->situacao=='QUITADO' ? ($item->vl_boleto - ($item->vl_pagrec ?? 0)) : 0) ?? 0), 2, ',', '.') }}</td>
                        <td class="text-left" ><b>{{ $item->situacao=='QUITADO' ? 'Quitado' : 'Pendente' }}</b></td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">Nenhum item encontrado para esta conta.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table class="summary-table" style="background-color: #f5f1f1;">
            <tr  >
                <td style="width: 25%;"  >
                    <span class="label">Nr. Parcelas</span><br>
                    <span class="muted">{{ $NrParcela ?? '0'  }}</span>
                </td>
                <td style="width: 25%;" class="value" >
                    <span class="label">Total de Conta</span><br>
                    <span class="muted">R$ {{ number_format($totalConta ?? 0, 2, ',', '.') }}</span>
                </td>
                <td style="width: 25%;" class="value">
                    <span class="label">Descontos</span><br>
                    <span class="muted">R$ {{ number_format($totalDescontos ?? 0, 2, ',', '.') }}</span>
                </td>
                <td style="width: 25%;" class="value">
                    <span class="label">Total Recebido</span><br>
                    <span >R$ {{ number_format($totalRecebido ?? 0, 2, ',', '.') }}</span>
                </td>

            </tr>
        </table>


    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font('Arial', 'normal');
            $pdf->page_text(500, 18, 'Pagina: {PAGE_NUM}/{PAGE_COUNT}', $font, 9, array(0, 0, 0));
        }
    </script>
</body>
</html>

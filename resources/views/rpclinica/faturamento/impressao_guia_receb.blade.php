<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Conta do Atendimento #{{ $guia->agendamento->cd_agendamento }}</title>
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
        $itensResumo = collect($guia->agendamento->itens ?? []);

        $totalItens = $itensResumo->count();

        $quantidadeTotal = $itensResumo->sum(function ($item) {
            return (float) ($item->qtde ?? 0);
        });

        $totalBruto = $itensResumo->sum(function ($item) {
            $valor = $item->vl_total ?? $item->valor_total ?? 0;

            return (float) $valor;
        });

        $totalRecebido = $itensResumo->sum(function ($item) {
            return (float) ($item->vl_recebido ?? 0);
        });

        $totalGlosado = $itensResumo->sum(function ($item) {
            return (float) ($item->vl_glosado ?? 0);
        });

        $capitalizar = static function ($valor) {
            if ($valor === null || $valor === '') {
                return '--';
            }

            $texto = trim((string) $valor);

            if ($texto === '--') {
                return $texto;
            }

            $texto = mb_strtolower($texto, 'UTF-8');

            return mb_strtoupper(mb_substr($texto, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($texto, 1, null, 'UTF-8');
        };
    @endphp


    <div class="report">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <div class="title-line">{{ $capitalizar($empresa->nm_empresa ?? '--') }}</div>
                    <div class="system-line">RPclinic Sistemas</div>
                    <div class="title-line">Guia de Convênio</div>
                </td>
                <td class="header-center"></td>
                <td class="header-right">
                    <div>Emitido por:  {{ $capitalizar(auth()->user()?->nm_usuario ?? '--') }}</div>
                    <div>Em: {{ date('d/m/Y H:i') }}</div>
                    <div class="title-line">#GuiaRecebimento</div>
                </td>
            </tr>
        </table>

        <div class="rule"></div>



        <table class="meta-table">
            <tr>
                <td class="meta-label">Nr.Guia:</td>
                <td class="meta-value">{{ $guia->nr_guia ?? '--' }}</td>
                <td class="meta-label">Senha:</td>
                <td class="meta-value">{{ $guia->senha ?? '--' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Tipo:</td>
                <td class="meta-value">{{ $capitalizar($guia->tp_guia ?? '--') }}</td>
                <td class="meta-label">Situação:</td>
                <td class="meta-value">{{ $capitalizar(optional($guia->situacao_guia)->nm_situacao ?? $guia->situacao ?? '--') }}</td>
            </tr>
            <tr>
                <td class="meta-label">Atendimento:</td>
                <td class="meta-value">{{ $guia->cd_agendamento ?? '--' }}</td>
                <td class="meta-label">Data:</td>
                <td class="meta-value"> </td>
            </tr>
            <tr>
                <td class="meta-label">Paciente:</td>
                <td class="meta-value">{{ $capitalizar($guia->agendamento->paciente->nm_paciente ?? '--') }}</td>
                <td class="meta-label">Profissional:</td>
                <td class="meta-value">{{ $capitalizar($guia->agendamento->profissional->nm_profissional ?? '--') }}</td>
            </tr>
            <tr>
                <td class="meta-label">Convênio:</td>
                <td class="meta-value">{{ $capitalizar($guia->agendamento->convenio->nm_convenio ?? '--') }}</td>
                <td class="meta-label">Agenda:</td>
                <td class="meta-value">{{ $capitalizar($guia->agendamento->agenda->nm_agenda ?? '--') }}</td>
            </tr>
        </table>

        <table class="report-table">
            <thead>
                <tr>
                    <th  class="text-left">Item</th>
                    <th  class="text-left">Descrição</th>
                    <th  style="text-align: right">Qtde</th>
                    <th style="text-align: right">Total Faturado</th>
                    <th style="text-align: right">Total Recebido</th>
                    <th style="text-align: right">Total Glosado</th>
                </tr>
            </thead>
            <tbody>
                    @foreach ($guia->agendamento->itens ?? [] as $item)

                        <tr>
                            <td class="text-left" ><b>{{ $item->cd_agendamento_item ?? '--' }}</b></td>
                            <td class="text-left">{{ $capitalizar($item->exame->nm_exame ?? '--') }}</td>
                            <td class="text-right">{{ number_format((float) ($item->qtde ?? 0), 0, ',', '.') }}</td>
                            <td class="text-right">{{ $item->valor_total ?? number_format((float) ($item->vl_total ?? 0), 2, ',', '.') }}</td>
                            <td class="text-right">{{ $item->valor_total ?? number_format((float) ($item->vl_recebido ?? 0), 2, ',', '.') }}</td>
                            <td class="text-right">{{ $item->valor_total ?? number_format((float) ($item->vl_glosado ?? 0), 2, ',', '.') }}</td>
                        </tr>
                    @endforeach


            </tbody>
                    <tr>
                        <th class="text-right" colspan="2"> Total >> </th>
                        <th class="text-right">{{ number_format((float) $quantidadeTotal, 0, ',', '.') }}</th>
                        <th class="text-right">{{ number_format((float) $totalBruto, 2, ',', '.') }}</th>
                        <th class="text-right">{{ number_format((float) $totalRecebido, 2, ',', '.') }}</th>
                        <th class="text-right">{{ number_format((float) $totalGlosado, 2, ',', '.') }}</th>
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

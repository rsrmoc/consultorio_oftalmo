<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Repasse Médico #{{ $EscalaRepasse->cd_repasse }}</title>
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            font-size: 10px;
            padding: 15px;
            background-color: #fff;
        }

        .document-wrapper {
            /*border: 2px solid #000;*/
            padding: 15px;
        }

        .header-section {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .header-logo {
            display: table-cell;
            width: 80px;
            vertical-align: top;
        }

        .header-logo img {
            max-width: 90px;
        }

        .header-title {
            display: table-cell;
            text-align: center;
            vertical-align: middle;
            padding: 0 10px;
        }

        .header-title h1 {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 3px;
            text-transform: uppercase;
        }

        .header-title h2 {
            font-size: 11px;
            font-style: italic;
            font-weight: normal;
        }

        .header-code {
            display: table-cell;
            width: 100px;
            text-align: right;
            vertical-align: top;
            font-size: 11px;
            font-weight: bold;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
        }

        .info-grid td {
            padding: 3px 5px;
            font-size: 10px;
            border: none;
        }

        .info-label {
            font-weight: bold;
            white-space: nowrap;
        }

        .info-value {
            border-bottom: 1px solid #000;
            min-width: 100px;
        }

        .section-title {
            background-color: #e0e0e0;
            padding: 5px;
            font-weight: bold;
            font-size: 10px;
            text-align: center;
            margin: 10px 0 5px 0;
            border: 1px solid #000;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .data-table th {
            background-color: #e0e0e0;
            padding: 2px 3px;
            font-size: 9px;
            font-weight: bold; 
        }

        .data-table td {
            padding: 2px 3px;
            font-size: 10px;
            vertical-align: middle;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            font-weight: bold;
            background-color: #f5f5f5;
        }

        .signature-line {
            margin-top: 60px;
            text-align: center;
            padding-top: 3px;
            border-top: 1px solid #000;
            width: 60%;
            margin-left: auto;
            margin-right: auto;
        }

        .signature-text {
            font-size: 9px;
            font-style: italic;
        }
    </style>
</head>
<body>
    
    <div class="document-wrapper">
        <!-- Cabeçalho -->
        <div class="header-section">
            <div class="header-logo">
                 
                    <img src="{{ public_path('assets/images/logo_lopes.png') }}" alt="Logo">
               
            </div>
            <div class="header-title">
                <h1>Lopes e Martins - Oftalmologia</h1>
                <h2> Repasse Médico :  {{ $EscalaRepasse->cd_repasse }} </h2>
            </div>
            <div class="header-code">
                
            </div>
        </div>

        <!-- Informações do Profissional -->
        <table class="info-grid">
            <tr>
                <td class="info-label">Profissional:</td>
                <td class="info-value" colspan="5">{{ $EscalaRepasse->profissional->nm_profissional ?? '--' }}</td>
                <td class="info-label" style="padding-left: 20px;">Competência:</td>
                <td class="info-value"  >{{ \Carbon\Carbon::parse($EscalaRepasse->dt_repasse)->format('m/Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">CPF:</td>
                <td class="info-value" colspan="2">{{ $EscalaRepasse->profissional->nr_cpf ?? '--' }}</td>
                <td class="info-label" style="padding-left: 20px;">CRM :</td>
                <td class="info-value" colspan="4">{{ $EscalaRepasse->profissional->nr_crm ?? '--' }}</td>
            </tr>
            <tr>
                <td class="info-label">Data Cadastro:</td>
                <td class="info-value" colspan="2">{{ \Carbon\Carbon::parse($EscalaRepasse->created_at)->format('d/m/Y') }}</td>
                <td class="info-label" style="padding-left: 20px;">Situação:</td>
                <td class="info-value" colspan="4">{{ $EscalaRepasse->situacao ?? 'Aberta' }}</td>
            </tr>
        </table>

        <!-- Tabela de Procedimentos -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="text-align: left">Código</th>
                    <th style="text-align: left">Descrição</th>
                    <th style="text-align: left">Localidade</th>
                    <th class="text-right">Qtde.</th>
                    <th class="text-right">Valor Unit.</th>
                    <th class="text-right">Valor Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalBruto = 0;
                @endphp
                
                @forelse($EscalaRepasse->tab_rateio as $rateio)
                    @php 
                        $totalBruto += ($rateio->vl_total);
                    @endphp
                    <tr>
                        <td style="text-align: left">{{ $rateio->cod_proc ?? '--' }}</td>
                        <td style="text-align: left">{{ strtoupper($rateio->nm_proc ?? '--')  }}</td>
                        <td style="text-align: left">{{ strtoupper($rateio->nm_localidade) ?? '--' }}</td>
                        <td class="text-right">{{ $rateio->qtde ?? 0 }}</td>
                        <td class="text-right">R$ {{ number_format($rateio->vl_unitario ?? 0, 2, ',', '.') }}</td>
                        <td class="text-right">R$ {{ number_format(($rateio->vl_total) ?? 0, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Nenhum item de rateio encontrado</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Totais -->
        <table class="data-table">
            <tr class="total-row">
                <td style="text-align: right; padding: 2px 3px;font-size: 13px;" colspan="5">Procedimentos:</td>
                <td style="text-align: right; padding: 2px 3px;font-size: 13px;">{{ $EscalaRepasse->tab_rateio->sum('qtde') }}</td>
            </tr>
            <tr class="total-row">
                <td style="text-align: right; padding: 2px 3px; font-size: 13px;" colspan="5">Valor Bruto:</td>
                <td style="text-align: right; padding: 2px 3px; font-size: 13px;">R$ {{ number_format($totalBruto, 2, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td style="text-align: right; padding: 2px 3px; font-size: 13px;" colspan="5">Valor Líquido:</td>
                <td style="text-align: right; padding: 2px 3px; font-size: 13px;">R$ {{ number_format($EscalaRepasse->vl_liquido ?? 0, 2, ',', '.') }}</td>
            </tr>
        </table>
 
        <!-- Assinatura -->
        <div class="signature-line">
            <div class="signature-text">Assinatura do Profissional/Responsável</div>
        </div>
    </div>

</body>
</html>

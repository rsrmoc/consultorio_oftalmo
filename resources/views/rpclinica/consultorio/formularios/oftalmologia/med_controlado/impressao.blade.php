<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Medicamentos Controlados</title>
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-size: 11px;
            color: #000;
        }
        .folha {
            padding: 10px 16px;
            margin: 10px;
        }

        /* Header */
        .header-nome {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            letter-spacing: .3px;
        }
        .header-sub {
            font-size: 11px;
            text-align: center;
            line-height: 14px;
        }
        hr.divisor {
            border: none;
            border-top: 2px solid #000;
            margin: 6px 0 10px 0;
        }

        .titulo-pill {
            background: #d9d9d9;
            border: 1px solid #999;
            border-radius: 10px;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 6px;
            margin: 0 0 10px 0;
        }

        table.campos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        table.campos td {
            vertical-align: bottom;
            padding: 0 6px 2px 0;
            font-size: 11px;
            border-bottom: 1px solid #999;
        }
        table.campos td:first-child {
            padding-left: 0;
        }
        .lbl {
            font-weight: bold;
        }

        table.identificacao {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
        }
        table.identificacao td {
            vertical-align: bottom;
            padding: 0 6px 1px 6px;
            font-size: 11px;
            border-bottom: 1px solid #999;
        }
        table.identificacao td:first-child {
            padding-left: 0;
        }
        table.identificacao td:last-child {
            padding-right: 0;
        }
        table.identificacao .val {
            font-size: 11px;
        }

        table.medicamentos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        table.medicamentos th,
        table.medicamentos td {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 11px;
        }
        table.medicamentos th {
            background: #ccc;
            font-weight: bold;
            text-align: center;
        }
        table.medicamentos td.qtd {
            width: 18%;
            text-align: center;
        }
        table.medicamentos td.med {
            text-align: left;
        }
        table.medicamentos tr.blank-row td {
            height: 20px;
        }

        .assinatura {
            width: 60%;
            margin: 40px auto 0 auto;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="folha">

        <table width="100%">
            <tr>
                <td width="18%" style="text-align: center;">
                    <img src="{{ public_path('assets/img/logo_FHAHC.jpg') }}" style="height: 55px;">
                </td>
                <td width="82%">
                    <div class="header-nome">FUNDAÇÃO HOSPITALAR DE AMPARO AO HOMEM DO CAMPO</div>
                    <div class="header-sub">
                        @if($empresa->contato) PABX: (38) 3615-1348 @endif
                    </div>
                    <div class="header-sub">
                        Av. Tiradentes, 526 - Centro - CEP 39460-000 - CNPJ 18.892.141/0001-21 - Manga/MG
                    </div>
                </td>
            </tr>
        </table>
        <hr class="divisor">

        <div class="titulo-pill">Formulário de Solicitação de Medicamentos Controlados - Bloco Cirúrgico</div>

        <table class="identificacao">
            <tr>
                <td width="25%">
                    <span><b>Atendimento:</b></span>
                    <span class="val"> {!! $agendamento->cd_agendamento !!} </span>
                </td>
                <td width="50%">
                    <span><b>Caráter de Atendimento:</b></span>
                    <span class="val"> -- </span>
                </td>
                <td width="25%">
                    <span><b>Nº do Prontuário:</b></span>
                    <span class="val">{!! $paciente->cd_paciente ?? '' !!} </span>
                </td>
            </tr>
        </table>

        <table class="identificacao">
            <tr>
                <td width="100%">
                    <span><b>Nome do paciente:</b></span>
                    <span class="val"> {!! formatPrimeiraLetraMaiuscula($paciente->nm_paciente ?? '') !!}</span>
                </td>
            </tr>
        </table>

        <table class="identificacao">
            <tr>
                <td width="20%">
                    <span><b>Data Nasc.:</b></span>
                    <span class="val">{!! formatDate($paciente->dt_nasc ?? null) !!}</span>
                </td>
                <td width="25%">
                    <span><b>Idade:</b></span>
                    <span class="val">{!! $paciente->dt_nasc ? idadeAluno($paciente->dt_nasc) : '&nbsp;' !!}</span>
                </td>
                <td width="30%">
                    <span><b>Sexo:</b></span>
                    <span class="val">
                        {!! ($paciente->sexo ?? null) == 'H' ? '&nbsp;Masculino&nbsp;' : '' !!}
                        {!! ($paciente->sexo ?? null) == 'M' ? '&nbsp;Feminino&nbsp;' : '' !!}
                    </span>
                </td>
                <td width="25%">
                    <span><b>Estado Civil:</b></span>
                    <span class="val">{!! $paciente->estado_civil ?? '&nbsp;' !!}</span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td style="width:100%;"><span class="lbl">Cirurgia:</span> {!! $agendamento->procedimento->nm_proc ?? '' !!}</td>
            </tr>
        </table>

        <table class="medicamentos">
            <thead>
                <tr>
                    <th style="width:18%;">Quantidade</th>
                    <th>Medicamento</th>
                </tr>
            </thead>
            <tbody>
                <tr><td class="qtd"></td><td class="med">CETAMINA 50mg/mL (ampola de 1 mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">FLUMAZENIL 0,5mg/mL (ampola de 5mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">FENTANIL (ampola de 5mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">FENTANIL (ampola de 10mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">FENITOÍNA 50mg/mL (ampola de 5mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">DIAZEPAM 5mL (ampola de 2mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">MORFINA 10mg/mL (ampola de 1mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">MIDAZOLAM 1mg/mL (ampola de 5mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">MIDAZOLAM 5mg/ml (ampola de 3mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">MIDAZOLAM 5mg/mL (ampola de 10mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">HALDOL 5mg/mL (ampola de 1mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">HALDOL DECANOATO 50mg/mL (ampola de 1mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">FENOBARBITAL 100mg/mL (ampola de 2mL)</td></tr>
                <tr><td class="qtd"></td><td class="med">DOLANTINA 50mg/mL (ampola de 2mL)</td></tr>
                @for ($i = 0; $i < 5; $i++)
                    <tr class="blank-row"><td class="qtd"></td><td class="med">&nbsp;</td></tr>
                @endfor
            </tbody>
        </table>

        <div class="assinatura">Carimbo e assinatura do médico</div>

    </div>
</body>
</html>

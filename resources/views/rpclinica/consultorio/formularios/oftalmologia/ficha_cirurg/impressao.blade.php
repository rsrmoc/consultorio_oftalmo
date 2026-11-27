<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha Cirúrgica e Anestesiológica</title>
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
            padding: 8px 16px;
            margin: 8px;
        }

        /* Header */
        .header-nome {
            font-size: 14px;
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

        .titulo {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .titulo-pill {
            background: #d9d9d9;
            border: 1px solid #999;
            border-radius: 10px;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 6px;
            margin: 0 0 8px 0;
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

        .box {
            border: 1px solid #000;
            padding: 5px 10px;
            margin-bottom: 8px;
        }
        .box .linha {
            font-size: 11px;
            margin-bottom: 4px;
        }
        .box .linha:last-child {
            margin-bottom: 0;
        }
        .box b {
            font-weight: bold;
        }
        .box u {
            text-decoration: underline;
        }

        table.campo-duplo {
            width: 100%;
            border-collapse: collapse;
        }
        table.campo-duplo td {
            font-size: 11px;
            padding: 2px 0;
            vertical-align: top;
        }

        .secao {
            background: #e6e6e6;
            border: 1px solid #999;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .3px;
            padding: 3px 6px;
            text-align: center;
            margin-bottom: 6px;
        }

        .descricao {
            border: 1px solid #000;
            padding: 8px 10px;
            min-height: 260px;
            font-size: 11px;
            line-height: 20px;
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
                    <div class="header-sub">CNPJ 18.892.141/0001-21</div>
                    <div class="header-sub">Avenida Tiradentes, 526 - Centro - PABX: (38) 3615-1348</div>
                    <div class="header-sub">CEP: 39460-000 - Manga/MG</div>
                </td>
            </tr>
        </table>
        <hr class="divisor">

        <div class="titulo-pill">Ficha Cirúrgica e Anestesiológica</div>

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

        <div class="box">
            <table class="campo-duplo">
                <tr>
                    <td width="70%"><b>Cirurgia:</b> <u>{!! $ficha->cirurgia ?? '' !!}</u></td>
                    <td width="30%"><b>Início:</b> {!! formatDate($ficha->data_inicio_cirurgia ?? null) !!}</td>
                </tr>
                <tr>
                    <td><b>Cirurgião:</b> Dr(a). <u>{!! formatPrimeiraLetraMaiuscula($ficha->cirurgiao ?? $profissional->nm_profissional ?? '') !!}</u></td>
                    <td><b>Término:</b> {!! formatDate($ficha->data_fim_cirurgia ?? null) !!}</td>
                </tr>
                <tr>
                    <td><b>Anestesia:</b> <u>{!! $ficha->tp_anestesia ?? '' !!}</u></td>
                    <td><b>Início:</b> {!! formatDate($ficha->data_inicio_anestesia ?? null) !!}</td>
                </tr>
                <tr>
                    <td><b>Anestesista:</b> <u>{!! formatPrimeiraLetraMaiuscula($ficha->anestesista ?? '') !!}</u></td>
                    <td><b>Término:</b> {!! formatDate($ficha->data_fim_anestesia ?? null) !!}</td>
                </tr>
            </table>
        </div>

        <div class="secao">Descrição Cirúrgica / Anestésica</div>
        <div class="descricao">
            {!! nl2br($ficha->conteudo ?? '') !!}
        </div>

    </div>
</body>
</html>

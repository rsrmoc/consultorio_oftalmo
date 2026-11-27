<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Prescrição Médica</title>
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-size: 12px;
            color: #000;
        }
        .folha {
            border: 2px solid #000;
            padding: 10px 14px;
            margin: 10px;
        }

        /* Header */
        .header-nome {
            font-size: 17px;
            font-weight: bold;
            text-align: center;
            letter-spacing: .3px;
        }
        .header-sub {
            font-size: 11px;
            text-align: center;
            line-height: 15px;
        }
        hr.divisor {
            border: none;
            border-top: 2px solid #000;
            margin: 8px 0 10px 0;
        }

        /* Section bars */
        .secao {
            background: #e6e6e6;
            border: 1px solid #999;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 3px 6px;
            margin: 10px 0 6px 0;
        }

        /* Field grid */
        table.campos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }
        table.campos td {
            vertical-align: bottom;
            padding: 0 6px 1px 6px;
            font-size: 12px;
            border-bottom: 1px solid #666;
        }
        table.campos td:first-child {
            padding-left: 0;
        }
        table.campos td:last-child {
            padding-right: 0;
        }
        table.campos td.sem-linha {
            border-bottom: none;
        }
        table.campos .lbl {
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            color: #444;
            letter-spacing: .3px;
            margin-bottom: 1px;
        }
        table.campos .val {
            font-size: 12px;
            min-height: 13px;
        }
        .checkbox {
            font-size: 11px;
        }

        /* Prescrição grid */
        table.mar {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        table.mar th,
        table.mar td {
            border: 1px solid #000;
            padding: 3px 4px;
            font-size: 10px;
            text-align: center;
        }
        table.mar th {
            background: #eee;
            font-weight: bold;
        }
        table.mar td.item {
            text-align: left;
            padding-left: 6px;
        }
        table.mar tr.blank-row td {
            height: 18px;
        }

        /* Footer / signature */
        .rodape {
            margin-top: 20px;
        }
        .assinatura {
            width: 45%;
            margin: 0 auto;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 11px;
        }
        .emitido {
            margin-top: 10px;
            text-align: right;
            font-size: 9px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="folha">

        <table width="100%">
            <tr>
                <td width="15%" style="text-align: center;">
                    <img src="{{ public_path('assets/img/logo_FHAHC.jpg') }}" style="height: 60px;">
                </td>
                <td width="85%">
                    <div class="header-nome">&nbsp;&nbsp;Fundação Hospitalar de Amparo ao Homem do Campo</div>
                    <div class="header-sub">
                        @if($empresa->contato) &nbsp;&nbsp;&nbsp;PABX: (38) 3615-1348 @endif
                    </div>
                    <div class="header-sub">
                        &nbsp;&nbsp;&nbsp;Av. Tiradentes, 526 - Centro - CEP 39460-000 - CNPJ 18.892.141/0001-21 - Manga/MG
                    </div>
                </td>
            </tr>
        </table>
        <hr class="divisor">

        <div class="secao">Identificação do Paciente</div>

        <table class="campos">
            <tr>
                <td width="25%">
                    <span class="lbl">Atendimento:</span>
                    <span class="val"> {!! $agendamento->cd_agendamento !!} </span>
                </td>
                <td width="50%">
                    <span class="lbl">Caráter de Atendimento:</span>
                    <span class="val"> -- </span>
                </td>
                <td width="25%">
                    <span class="lbl">Nº do Prontuário:</span>
                    <span class="val">{!! $agendamento->cd_paciente !!} </span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="100%">
                    <span class="lbl">Nome do Paciente:</span>
                    <span class="val">{!! formatPrimeiraLetraMaiuscula($paciente->nm_paciente ?? '') !!} </span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="20%">
                    <span class="lbl">Data Nasc.:</span>
                    <span class="val">{!! formatDate($paciente->dt_nasc ?? null) !!}</span>
                </td>
                <td width="25%">
                    <span class="lbl">Idade:</span>
                    <span class="val">{!! $paciente->dt_nasc ? idadeAluno($paciente->dt_nasc) : '&nbsp;' !!}</span>
                </td>
                <td width="30%">
                    <span class="lbl">Sexo:</span>
                    <span class="val checkbox">
                        {!! $paciente->sexo == 'H' ? '&nbsp;Masculino&nbsp;' : '' !!}
                        {!! $paciente->sexo == 'M' ? '&nbsp;Feminino&nbsp;' : '' !!}
                    </span>
                </td>
                <td width="25%">
                    <span class="lbl">Estado Civil:</span>
                    <span class="val">{!! $paciente->estado_civil ?: '&nbsp;' !!}</span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="70%">
                    <span class="lbl">Médico Responsável:</span>
                    <span class="val">{!! formatPrimeiraLetraMaiuscula($profissional->nm_profissional ?? '') !!} </span>
                </td>
                <td width="30%">
                    <span class="lbl">Data Prescrição:</span>
                    <span class="val">{!! formatDate($prescricao->dt_prescricao) !!} </span>
                </td>
            </tr>
        </table>

        <div class="secao" style="text-align: center;">PRESCRIÇÃO MÉDICA</div>

        <table class="mar">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 26%;">Prescrição</th>
                    <th rowspan="2" style="width: 7%;">Via</th>
                    <th rowspan="2" style="width: 9%;">Dose</th>
                    <th rowspan="2" style="width: 10%;">Intervalo</th>
                    <th colspan="11">Horário</th>
                    <th rowspan="2" style="width: 12%;">Observação</th>
                </tr>
                <tr>
                    <th style="width: 3%;">10</th>
                    <th style="width: 3%;">12</th>
                    <th style="width: 3%;">14</th>
                    <th style="width: 3%;">16</th>
                    <th style="width: 3%;">18</th>
                    <th style="width: 3%;">20</th>
                    <th style="width: 3%;">22</th>
                    <th style="width: 3%;">24</th>
                    <th style="width: 3%;">02</th>
                    <th style="width: 3%;">04</th>
                    <th style="width: 3%;">06</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescricao->itens as $item)
                    <tr>
                        <td class="item">{{ $item->ds_item }}</td>
                        <td>{{ $item->vl_via }}</td>
                        <td>{{ $item->vl_dose }}</td>
                        <td>{{ $item->vl_intervalo }}</td>
                        <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                        <td></td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        <table >

                <tr>
                    <th   style="width: 20%; text-align: left;">Dados da Dieta:</th>
                    <th   style="width: 80%; text-align: left; font-weight: normal">&nbsp; {{$prescricao->dieta ?? ' -- '}}</th>
                </tr>
                <tr>
                    <th  style="width: 20%; text-align: left;">Observação:</th>
                    <th   style="width: 80%; text-align: left; font-weight: normal">&nbsp; {{$prescricao->obs ?? ' -- '}}</th>
                </tr>

        </table>

        <div class="rodape">
            <div class="assinatura">
                {!! formatPrimeiraLetraMaiuscula($profissional->nm_profissional ?? '') !!}
                @if($profissional->conselho || $profissional->crm)
                    <br>{!! $profissional->conselho !!} {!! $profissional->crm !!}
                @endif
            </div>
        </div>

        <div class="emitido">
            Emitido em {!! \Carbon\Carbon::now()->format('d/m/Y H:i') !!}
        </div>

    </div>
</body>
</html>

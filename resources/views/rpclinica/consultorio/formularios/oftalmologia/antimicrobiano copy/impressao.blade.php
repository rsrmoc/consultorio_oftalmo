<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Antimicrobianos</title>
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-size: 10px;
            color: #000;
        }
        .folha {
            border: 2px solid #000;
            padding: 8px 12px;
            margin: 8px;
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

        table.identificacao {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }
        table.identificacao td {
            vertical-align: bottom;
            padding: 0 6px 1px 6px;
            font-size: 12px;
            border-bottom: 1px solid #666;
        }
        table.identificacao td:first-child {
            padding-left: 0;
        }
        table.identificacao td:last-child {
            padding-right: 0;
        }
        table.identificacao .lbl {
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            color: #444;
            letter-spacing: .3px;
            margin-bottom: 1px;
        }
        table.identificacao .val {
            font-size: 12px;
            min-height: 13px;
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
            margin: 8px 0;
        }

        /* Section bars */
        .secao {
            background: #e6e6e6;
            border: 1px solid #999;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .3px;
            padding: 3px 6px;
            margin: 8px 0 4px 0;
            text-align: center;
        }
        .secao.left {
            text-align: left;
        }

        .box {
            border: 1px solid #000;
            padding: 4px 8px;
            margin-bottom: 4px;
        }

        table.campos {
            width: 100%;
            border-collapse: collapse;
        }
        table.campos td {
            vertical-align: bottom;
            padding: 2px 4px 3px 0;
            font-size: 10px;
        }
        .lbl {
            font-weight: bold;
        }

        table.grade {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2px;
        }
        table.grade th,
        table.grade td {
            border: 1px solid #000;
            padding: 2px 4px;
            font-size: 9px;
            text-align: center;
        }
        table.grade th {
            background: #eee;
            font-weight: bold;
        }
        table.grade tr.blank-row td {
            height: 13px;
        }
        table.grade td.chk {
            white-space: nowrap;
            font-size: 9.5px;
        }

        table.duas-col {
            width: 100%;
            border-collapse: collapse;
        }
        table.duas-col > tbody > tr > td {
            vertical-align: top;
            width: 50%;
            padding: 0;
        }
        table.duas-col > tbody > tr > td:first-child {
            padding-right: 4px;
        }
        table.duas-col > tbody > tr > td:last-child {
            padding-left: 4px;
        }
        table.duas-col.desequilibrado > tbody > tr > td:first-child {
            width: 42%;
        }
        table.duas-col.desequilibrado > tbody > tr > td:last-child {
            width: 58%;
        }
    </style>
</head>
<body>
    <div class="folha">

        <table width="100%">
            <tr>
                <td width="20%" style="text-align: center;">
                    <img src="{{ public_path('assets/img/logo_FHAHC.jpg') }}" style="height: 65px;">
                </td>
                <td width="80%">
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

        <div class="secao left">Identificação do Paciente</div>

        <table class="identificacao">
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
                    <span class="val">{!! $paciente->cd_paciente ?? '' !!} </span>
                </td>
            </tr>
        </table>

        <table class="identificacao">
            <tr>
                <td width="100%">
                    <span class="lbl">Nome do Paciente:</span>
                    <span class="val">{!! formatPrimeiraLetraMaiuscula($paciente->nm_paciente ?? '') !!} </span>
                </td>
            </tr>
        </table>

        <table class="identificacao">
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
                    <span class="val">
                        {!! ($paciente->sexo ?? null) == 'H' ? '&nbsp;Masculino&nbsp;' : '' !!}
                        {!! ($paciente->sexo ?? null) == 'M' ? '&nbsp;Feminino&nbsp;' : '' !!}
                    </span>
                </td>
                <td width="25%">
                    <span class="lbl">Estado Civil:</span>
                    <span class="val">{!! $paciente->estado_civil ?? '&nbsp;' !!}</span>
                </td>
            </tr>
        </table>

        <table class="identificacao">
            <tr>
                <td width="70%">
                    <span class="lbl">Médico Responsável:</span>
                    <span class="val">{!! formatPrimeiraLetraMaiuscula($profissional->nm_profissional ?? '') !!} </span>
                </td>
                <td width="30%">
                    <span class="lbl">Data Solicitação:</span>
                    <span class="val">{!! \Carbon\Carbon::now()->format('d/m/Y') !!} </span>
                </td>
            </tr>
        </table>
            <table class="campos">
                <tr>
                    <td style="width:34%; border-bottom:1px solid #999;"><span class="lbl">RH:</span>  </td>
                    <td style="width:33%; border-bottom:1px solid #999;"><span class="lbl">Enfermaria:</span></td>
                    <td style="width:33%; border-bottom:1px solid #999;"><span class="lbl">Leito:</span></td>
                </tr>
            </table>
        <div class="secao">Solicitação de Antimicrobianos de Uso Restrito</div>



        <div class="box">
            <div style="font-weight:bold;">Diagnóstico de base</div>
            <table class="campos">
                <tr><td style="border-bottom:1px solid #999;">1.</td></tr>
                <tr><td style="border-bottom:1px solid #999;">2.</td></tr>
                <tr><td style="border-bottom:1px solid #999;">3.</td></tr>
            </table>
            <table class="campos" style="margin-top:2px;">
                <tr>
                    <td style="width:50%; border-bottom:1px solid #999;"><span class="lbl">Peso:</span></td>
                    <td style="width:50%; border-bottom:1px solid #999;"><span class="lbl">Creatinina:</span></td>
                </tr>
            </table>
        </div>

        <div class="box">
            <table class="campos">
                <tr>
                    <td style="width:50%;"><span class="lbl">Infecção:</span> &nbsp; ( &nbsp; ) Comunitária</td>
                    <td style="width:50%;">( &nbsp; ) Hospitalar</td>
                </tr>
            </table>
            <div style="font-weight:bold; margin-top:2px;">Diagnóstico Infeccioso Provável:</div>
            <table class="campos">
                <tr>
                    <td style="width:34%;">( &nbsp; ) Bacteremia Primária S/Foco</td>
                    <td style="width:33%;">( &nbsp; ) ITU</td>
                    <td style="width:33%;">( &nbsp; ) Inf. Sítio Cirúrgico</td>
                </tr>
                <tr>
                    <td>( &nbsp; ) Inf. Assoc. Cateter</td>
                    <td>( &nbsp; ) Pneumonia</td>
                    <td>( &nbsp; ) Outros: ________________</td>
                </tr>
                <tr>
                    <td>( &nbsp; ) Neutropenia Febril</td>
                    <td>( &nbsp; ) Pele</td>
                    <td><span class="lbl">Foco:</span> ________________</td>
                </tr>
            </table>
        </div>

        <div class="secao">Exame Microbiológico</div>
        <div class="box">
            <table class="grade">
                <thead>
                    <tr>
                        <th style="width:14%;">Data</th>
                        <th style="width:28%;">Material</th>
                        <th style="width:29%;">Microrganismo</th>
                        <th style="width:29%;">Sensibilidade</th>
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 3; $i++)
                        <tr class="blank-row"><td>&nbsp;/&nbsp;&nbsp;/</td><td></td><td></td><td></td></tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <table class="duas-col desequilibrado">
            <tr>
                <td>
                    <div class="secao">Antimicrobiano Solicitado</div>
                    <div class="box">
                        <table class="grade">
                            <thead>
                                <tr>
                                    <th style="width:34%;">Antimicrobiano</th>
                                    <th style="width:18%;">Dose/Dia</th>
                                    <th style="width:18%;">Intervalo</th>
                                    <th style="width:12%;">Via</th>
                                    <th style="width:18%;">Dias</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i < 4; $i++)
                                    <tr class="blank-row"><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                                @endfor
                            </tbody>
                        </table>
                        <table class="campos" style="margin-top:6px;">
                            <tr>
                                <td style="width:60%; border-bottom:1px solid #999;">(Médico / Assinatura / Carimbo)</td>
                                <td style="width:40%; border-bottom:1px solid #999;">Data</td>
                            </tr>
                        </table>
                        <table class="campos" style="margin-top:10px;">
                            <tr>
                                <td style="border-bottom:1px solid #999;"><span class="lbl"  >Solicitante: <br><br><br> </span> </td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td>
                    <div class="secao"  >Uso Exclusivo do Grupo de Racionalização de Antimicrobianos</div>
                    <div class="box">
                        <table class="grade">
                            <thead>
                                <tr>
                                    <th style="width:21%;">Autorização</th>
                                    <th style="width:21%;">Alteração</th>
                                    <th style="width:15%;">Dose/Dia</th>
                                    <th style="width:15%;">Intervalo</th>
                                    <th style="width:12%;">Via</th>
                                    <th style="width:16%;">Dias</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i < 5; $i++)
                                    <tr class="blank-row">
                                        <td class="chk">( ) Sim ( ) Não</td>
                                        <td class="chk">( ) Sim ( ) Não</td>
                                        <td></td><td></td><td></td><td></td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                        <div style="margin-top:8px; border-bottom:1px solid #999;"><span class="lbl">Sugestão: <br><br><br><br> </span></div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="secao">Uso Exclusivo do Grupo de Racionalização de Antimicrobianos e Farmácia</div>
        <div class="box">
            <table class="duas-col">
                <tr>
                    <td>
                        <table class="campos">
                            <tr>
                                <td style="border-bottom:1px solid #999;"><span class="lbl">Paciente:</span> {!! formatPrimeiraLetraMaiuscula($paciente->nm_paciente ?? '') !!}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom:1px solid #999;">
                                    <span class="lbl">RH:</span> {!! $paciente->cd_paciente ?? '' !!} &nbsp;&nbsp;&nbsp; <span class="lbl">Leito:</span>
                                </td>
                            </tr>
                            <tr>
                                <td style="border-bottom:1px solid #999;"><span class="lbl">Enfermaria:</span></td>
                            </tr>
                        </table>
                    </td>
                    <td style="text-align:center;">
                        <div>Médico do grupo antimicrobianos</div>
                        <div style="margin-top:16px; border-top:1px solid #000; padding-top:2px;">Assinatura / Carimbo</div>
                        <div style="margin-top:6px; text-align:left;"><span class="lbl">Data:</span> ____ / ____ / ______</div>
                    </td>
                </tr>
            </table>

            <table class="grade" style="margin-top:6px;">
                <thead>
                    <tr>
                        <th style="width:26%;">Antimicrobiano</th>
                        <th style="width:15%;">Dose/Dia</th>
                        <th style="width:15%;">Intervalo</th>
                        <th style="width:11%;">Via</th>
                        <th style="width:13%;">Duração</th>
                        <th style="width:20%;">Autorização Grupo de Antb.</th>
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 5; $i++)
                        <tr class="blank-row"><td>&nbsp;</td><td></td><td></td><td></td><td></td><td style="font-size: 9.5px;">( &nbsp;)&nbsp; Sim ( &nbsp;)&nbsp; Não</td></tr>
                    @endfor
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>

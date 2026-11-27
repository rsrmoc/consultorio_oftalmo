<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha de Medicamentos / Materiais</title>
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
            padding: 8px 14px;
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
            font-size: 12px;
            text-align: center;
            line-height: 14px;
        }
        hr.divisor {
            border: none;
            border-top: 2px solid #000;
            margin: 6px 0 8px 0;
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
        table.identificacao .lbl {
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            color: #444;
            letter-spacing: .3px;
        }
        table.identificacao .val {
            font-size: 11px;
        }

        .box-info {
            border: 1px solid #000;
            border-radius: 4px;
            padding: 6px 10px;
            margin-bottom: 8px;
        }
        .box-info .linha {
            font-size: 11px;
            margin-bottom: 3px;
            border-bottom: 1px solid #999;
            padding-bottom: 2px;
        }
        .box-info .linha:last-child {
            margin-bottom: 0;
        }
        .box-info b {
            font-weight: bold;
        }
        .box-info u {
            text-decoration: underline;
        }
        .checkbox-opcao {
            display: inline-block;
            border: 1px solid #000;
            width: 14px;
            height: 11px;
            margin: 0 3px 0 10px;
            vertical-align: middle;
        }

        table.itens {
            width: 100%;
            border-collapse: collapse;
        }
        table.itens th,
        table.itens td {
            border: 1px solid #000;
            padding: 1px 4px;
            font-size: 12px;
        }
        table.itens th {
            background: #ccc;
            font-weight: bold;
            text-align: center;
        }
        table.itens td.desc {
            text-align: left;
        }
        table.itens td.num {
            text-align: center;
            width: 20%;
        }

        table.duas-col {
            width: 100%;
            border-collapse: collapse;
        }
        table.duas-col > tbody > tr > td {
            vertical-align: top;
            width: 50%;
        }
        table.duas-col > tbody > tr > td:first-child {
            padding-right: 4px;
        }
        table.duas-col > tbody > tr > td:last-child {
            padding-left: 4px;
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
                    <div class="header-sub">
                        Avenida Tiradentes, 526 - Centro - PABX: (38) 3615-1348
                    </div>
                    <div class="header-sub">CEP: 39460-000 - Manga/MG</div>
                </td>
            </tr>
        </table>
        <hr class="divisor">

        <div class="titulo-pill">Ficha de Medicamentos / Materiais</div>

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

        <div class="box-info">
            <div class="linha">
                <span class=" " ><b>Diagnóstico:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                <span class="checkbox-opcao"></span> DIREITO
                <span class="checkbox-opcao"></span> ESQUERDO
            </div>
            <div class="linha"><b>Cirurgia realizada:</b> <u> </u></div>
            <div class="linha"><b>Cirurgião:</b> </div>
            <div class="linha"><b>Anestesista:</b>  </div>
            <div class="linha"><b>Anestesia:</b> <u> </u></div>
            <div class="linha" style="border-bottom:none;"><b>Auxiliar de Enfermagem:</b></div>
        </div>

        <table class="duas-col">
            <tr>
                <td>
                    <table class="itens">
                        <thead>
                            <tr>
                                <th class="desc">Especificação</th>
                                <th>Unid.</th>
                                <th>Quant.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="desc">Forane / Isolhane</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Halotane / Fluotane</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Hyalozina</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Atropina</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Pavulon</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Thionembutal</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Quelicin</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Inoval</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Diempax</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Naronpin</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Xylocaina Geléia</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Tracrium</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Fentanil</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Soro Fisiológico 500 ml</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Soro Glicose 500 ml</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Soro Ringer Lactado</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Manitol 250 ml</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Anestalcon (colírio)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Mydriacyl (colírio)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Fenilefrina (colírio)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Antibiótico ciprofloxacino (colírio)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Iodo (colírio)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Dexa + ciprofloxacino (colírio)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Garamicina</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Decadron</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Xilocaína (ml) com vaso</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Dipirona</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Azul Tripan</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Adrenalina</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Voltarem (ampola)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Ciclopégico (colírio)</td><td class="num"></td><td class="num"></td></tr>
                        </tbody>
                    </table>
                </td>
                <td>
                    <table class="itens">
                        <thead>
                            <tr>
                                <th class="desc">Especificação</th>
                                <th>Unid.</th>
                                <th>Quant.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="desc">Superion 10.0</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Cotonetes</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Mechas</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Algodão</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Luvas 7 5 - 8 5</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Lâmina Bisturi nº15</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Butterfly nº 23</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Equipo Venosteril</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Equipo Sangosteril</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Tampão ocular</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Esparadrapo</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Metilcelulose</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Opérculos</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Gilette</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Gás SF6 (ml)</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Oxigênio</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Gaze</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Agulha Desc. nº 25/7</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Agulha Desc. nº 13/4,5</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Seringa Desc. 20 ml</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Seringa Desc. 5 ml</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Seringa Desc. 1 ml</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Campo de alto combas</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Cola biológica</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Campo mesa</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Óculos</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">Iodo</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">&nbsp; </td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">&nbsp;</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">&nbsp;</td><td class="num"></td><td class="num"></td></tr>
                            <tr><td class="desc">&nbsp;</td><td class="num"></td><td class="num"></td></tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>

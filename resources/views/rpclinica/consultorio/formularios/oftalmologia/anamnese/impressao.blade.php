<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Anamnese</title>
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

        /* Anamnese body */
        .titulo-anamnese {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin-top: 14px;
        }
        .subtitulo-anamnese {
            text-align: center;
            font-style: italic;
            font-size: 11px;
            margin-bottom: 10px;
            color: #333;
        }
        .campo-anamnese {
            margin-bottom: 9px;
        }
        .campo-anamnese .lbl {
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .3px;
            display: block;
            margin-bottom: 2px;
        }
        .campo-anamnese .txt {
            font-size: 12px;
            line-height: 16px;
            text-align: justify;
            border-bottom: 1px solid #ccc;
            padding-bottom: 6px;
        }

        /* Footer / signature */
        .rodape {
            margin-top: 30px;
        }
        .assinatura {
            width: 60%;
            margin: 0 auto;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 11px;
        }
        .emitido {
            margin-top: 14px;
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

        <div class="secao">Identificação do Paciente</div>

        <table class="campos">
            <tr>
                <td width="25%" >
                    <span class="lbl">Atendimento:</span>
                    <span class="val"> {!! $agendamento->cd_agendamento !!} </span>
                </td>
                <td width="50%" >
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
                <td width="50%">
                    <span class="lbl">Cartão SUS:</span>
                    <span class="val">{!! $paciente->cartao_sus ?: '&nbsp;' !!} </span>
                </td>
                <td width="50%">
                    <span class="lbl">SIS Pré-Natal:</span>
                    <span class="val">&nbsp;</span>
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
                <td width="50%">
                    <span class="lbl">Mãe:</span>
                    <span class="val">{!! $paciente->nm_mae ?: '&nbsp;' !!} </span>
                </td>
                <td width="50%">
                    <span class="lbl">Pai:</span>
                    <span class="val">{!! $paciente->nm_pai ?: '&nbsp;' !!} </span>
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
                <td width="100%">
                    <span class="lbl">Documento de Identificação:</span>
                    <span class="val">{!! $paciente->rg ?: '&nbsp;' !!}</span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="40%">
                    <span class="lbl">Profissão:</span>
                    <span class="val">{!! $paciente->profissao ?: '&nbsp;' !!}</span>
                </td>
                <td width="30%">
                    <span class="lbl">Cor:</span>
                    <span class="val">&nbsp;</span>
                </td>
                <td width="30%">
                    <span class="lbl">Naturalidade:</span>
                    <span class="val">&nbsp;</span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="80%">
                    <span class="lbl">Endereço:</span>
                    <span class="val">{!! trim(($paciente->logradouro ?? '') . ' ' . ($paciente->complemento ?? '')) ?: '&nbsp;' !!} </span>
                </td>
                <td width="20%">
                    <span class="lbl">Nº:</span>
                    <span class="val">{!! $paciente->numero ?: '&nbsp;' !!} </span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="40%">
                    <span class="lbl">Bairro:</span>
                    <span class="val">{!! $paciente->nm_bairro ?: '&nbsp;' !!} </span>
                </td>
                <td width="40%">
                    <span class="lbl">Município:</span>
                    <span class="val">{!! $paciente->cidade ?: '&nbsp;' !!} </span>
                </td>
                <td width="20%">
                    <span class="lbl">UF:</span>
                    <span class="val">{!! $paciente->uf ?: '&nbsp;' !!} </span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="50%">
                    <span class="lbl">Data Admissão:</span>
                    <span class="val">{!! formatDate($anamnese->dt_anamnese) !!} </span>
                </td>
                <td width="50%">
                    <span class="lbl">Horário de Admissão:</span>
                    <span class="val">{!! $anamnese->dt_anamnese ? \Carbon\Carbon::parse($anamnese->dt_anamnese)->format('H:i') : '&nbsp;' !!} </span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="70%">
                    <span class="lbl">Acompanhante:</span>
                    <span class="val">&nbsp;</span>
                </td>
                <td width="30%">
                    <span class="lbl">Telefone:</span>
                    <span class="val">{!! ($paciente->fone ?? $paciente->celular) ?: '&nbsp;' !!} </span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="100%" class="sem-linha">

                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="100%">
                    <span class="lbl">Médico Responsável:</span>
                    <span class="val">{!! formatPrimeiraLetraMaiuscula($profissional->nm_profissional ?? '') !!} </span>
                </td>
            </tr>
        </table>

        <div class="secao" style="text-align: center;">Anamnese</div>
        <div class="subtitulo-anamnese">História da Moléstia, Antecedentes Familiares e Pessoais</div>

        @if($anamnese->motivo ?? '')
        <div class="campo-anamnese">
            <span class="lbl">Motivo da Consulta</span>
            <div class="txt">{!! nl2br($anamnese->motivo ?: '--') !!} </div>
        </div>
        @endif

        @if($anamnese->historia ?? '')
        <div class="campo-anamnese">
            <span class="lbl">História Oftalmológica Prévia</span>
            <div class="txt">{!! nl2br($anamnese->historia ?: '--') !!} </div>
        </div>
        @endif

        @if($anamnese->medicamentos ?? '')
        <div class="campo-anamnese">
            <span class="lbl">Medicamentos em Uso</span>
            <div class="txt">{!! nl2br($anamnese->medicamentos ?: '--') !!} </div>
        </div>
        @endif

        @if($anamnese->alergias ?? '')
        <div class="campo-anamnese">
            <span class="lbl">Alergias</span>
            <div class="txt">{!! nl2br($anamnese->alergias ?: '--') !!} </div>
        </div>
        @endif

        @if($anamnese->conduta ?? '')
        <div class="campo-anamnese">
            <span class="lbl">Conduta</span>
            <div class="txt">{!! nl2br($anamnese->conduta ?: '--') !!} </div>
        </div>
        @endif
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

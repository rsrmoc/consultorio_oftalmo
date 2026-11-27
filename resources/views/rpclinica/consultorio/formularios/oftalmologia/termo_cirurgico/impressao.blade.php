<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Termo de Consentimento</title>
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
            padding: 10px 16px;
            margin: 10px;
        }

        /* Header */
        .header-nome {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            letter-spacing: .3px;
        }
        .header-sub {
            font-size: 9px;
            text-align: center;
            line-height: 13px;
        }
        hr.divisor {
            border: none;
            border-top: 2px solid #000;
            margin: 8px 0 10px 0;
        }

        .titulo {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            margin: 6px 0 10px 0;
        }

        .intro {
            font-size: 12px;
            text-align: justify;
            line-height: 13px;
            margin-bottom: 10px;
        }

        table.campos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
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
        table.campos .lbl {
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            color: #444;
            letter-spacing: .3px;
        }
        table.campos .val {
            font-size: 10px;
        }

        .clausulas {
            margin-top: 4px;
        }
        .clausula {
            font-size: 12px;
            text-align: justify;
            line-height: 15px;
            margin-bottom: 7px;
        }
        .clausula b {
            font-weight: bold;
        }

        .assinatura {
            width: 70%;
            margin: 40px auto 4px auto;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 9.5px;
        }

        .local-data {
            margin-top: 20px;
            font-size: 10px;
        }
        .local-data .linha {
            display: inline-block;
            border-bottom: 1px solid #000;
            min-width: 60px;
        }

        .secao-medico {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            margin: 24px 0 8px 0;
        }
    </style>
</head>
<body>
    <div class="folha">

        <table width="100%">
            <tr>
                <td width="18%" style="text-align: center;">
                    <img src="{{ public_path('assets/img/logo_FHAHC.jpg') }}" style="height: 60px;">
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

        <div class="titulo">Termo de consentimento para procedimento cirúrgico</div>

        <div class="intro">
            O presente Termo de Consentimento informado tem o objetivo de informar ao paciente e ou responsável quanto aos
            principais aspectos relacionados ao procedimento cirúrgico ao qual será submetido(a), complementando as informações
            prestadas pelo seu médico e pela equipe de profissionais da FUNDAÇÃO HOSPITALAR DE AMPARO AO HOMEM DO CAMPO.
        </div>

        <table class="campos">
            <tr>
                <td width="100%">
                    <span class="lbl">Nome do paciente:</span>
                    <span class="val">{!! formatPrimeiraLetraMaiuscula($paciente->nm_paciente ?? '') !!}</span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="70%">
                    <span class="lbl">Médico responsável:</span>
                    <span class="val">{!! formatPrimeiraLetraMaiuscula($profissional->nm_profissional ?? '') !!}</span>
                </td>
                <td width="30%">
                    <span class="lbl">CRM:</span>
                    <span class="val">{!! $profissional->crm ?? '' !!}</span>
                </td>
            </tr>
        </table>

        <table class="campos">
            <tr>
                <td width="100%">
                    <span class="lbl">Procedimento Cirúrgico:</span>
                    <span class="val">{!! $agendamento->procedimento->nm_proc ?? '' !!}</span>
                </td>
            </tr>
        </table>

        <div class="clausulas">
            <div class="clausula"><b>1 -</b> Fui informado (a) que as avaliações e exames realizadas revelaram alterações e diagnósticos do meu estado de
                saúde com indicação de realização do procedimento cirúrgico descrito acima.</div>
            <div class="clausula"><b>2 -</b> Recebi todas as informações necessárias quanto aos riscos, benefícios e alternativas do procedimento proposto.
                Tive a oportunidade de fazer perguntas, e todas foram respondidas satisfatoriamente.</div>
            <div class="clausula"><b>3 -</b> Compreendo que durante o procedimento poderão apresentar-se outras situações ainda não diagnosticadas
                assim poderão ocorrer situações imprevisíveis. Estou ciente que em procedimentos médicos invasivos, como o
                proposto, podendo ocorrer complicações gerais, inclusive risco de morte.</div>
            <div class="clausula"><b>4 -</b> Estou ciente de que para realizar o procedimento proposto, será necessário o emprego de anestesia, cujos
                métodos e técnicas e os fármacos serão indicados pelo médico anestesista, estando também ciente dos riscos e
                benefícios e alternativas.</div>
            <div class="clausula"><b>5 -</b> Autorizo qualquer outro procedimento, exame e/ou cirurgia, incluindo transfusão de sangue ou hemoderivados
                em situações imprevistas que possam ocorrer e necessitem de cuidados diferente daqueles inicialmente propostos.</div>
            <div class="clausula"><b>6 -</b> Autorizo que qualquer orgão ou tecido removido cirurgicamente possa ser encaminhado para exames patológicos
                ou microbiológicos pertinente.</div>
            <div class="clausula"><b>7 -</b> Confirmo que recebi explicações, li, compreendo e concordo com tudo que foi esclarecido. Assim tendo
                conhecimento, autorizo a realização do procedimento proposto.</div>
        </div>

        <div class="assinatura">Assinatura do paciente e/ou responsável</div>

        <div class="local-data">
            Manga/MG, <span class="linha">&nbsp;</span> de <span class="linha" style="min-width:160px;">&nbsp;</span> de <span class="linha">&nbsp;</span>
        </div>

        <div class="secao-medico">Termo de responsabilidade médico</div>

        <div class="intro">
            Declaro que esclareci ao paciente e/ou responsável, sobre procedimento cirúrgico proposto, resultados esperados,
            riscos, alternativas previsíveis e intercorrências inesperadas bem como as consequências que poderão decorrer da
            recusa em aceitar o procedimento proposto. Respondi todas as perguntas feitas pelo paciente e/ou responsável e
            acredito ter sido compreendido. Assumo a responsabilidade pela realização do procedimento cirúrgico a que será
            submetido.
        </div>

        <div class="assinatura">Assinatura do Médico</div>

    </div>
</body>
</html>

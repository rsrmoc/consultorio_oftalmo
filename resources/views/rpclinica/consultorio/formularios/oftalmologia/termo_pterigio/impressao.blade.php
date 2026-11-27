<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Termo de Consentimento - Pterígio</title>
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-size: 13px;
            color: #000;
        }
        .folha {
            padding: 10px 16px;
            margin: 10px;
        }

        .logo {
            text-align: center;
            margin-bottom: 8px;
        }
        .logo img {
            height: 70px;
        }

        .titulo {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .intro {
            font-size: 13px;
            text-align: justify;
            line-height: 15px;
            margin-bottom: 8px;
        }
        .linha {
            display: inline-block;
            border-bottom: 1px solid #000;
            min-width: 110px;
        }

        ul.clausulas {
            list-style: disc;
            padding-left: 16px;
            margin-bottom: 10px;
        }
        ul.clausulas li {
            font-size: 13px;
            text-align: justify;
            line-height: 15px;
            margin-bottom: 6px;
        }
        ul.clausulas li b {
            font-weight: bold;
        }

        .declaracao p {
            font-size: 13px;
            text-align: justify;
            line-height: 15px;
            margin-bottom: 3px;
        }

        table.rodape {
            width: 100%;
            border-collapse: collapse;
            margin-top: 60px;
        }
        table.rodape td {
            font-size: 10px;
            text-align: center;
            vertical-align: bottom;
            padding-top: 4px;
            border-top: 1px solid #000;
        }

        .medico-crm {
            width: 60%;
            margin: 40px auto 0 auto;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 10px;
        }

        .local-data {
            margin-top: 30px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="folha">

        <div class="logo">
            <img src="{{ public_path('assets/img/logo_FHAHC.jpg') }}">
        </div>

        <div class="titulo">Termo de consentimento informado para o<br>procedimento cirúrgico de pterígio</div>

        <div class="intro">
            Eu, portador (a) CPF nº &nbsp;_______________________________,
            paciente do Hospital _________________________________________________,
            autorizo a realizar o procedimento cirúrgico de EXÉRESE DE PTERÍGIO, bem como os procedimentos complementares
            necessários à segurança do ato operatório e ao tratamento da minha enfermidade.
        </div>

        <ul class="clausulas">
            <br>
            <li><b>1. FINALIDADE DO PROCEDIMENTO</b> O pterígio é uma lesão fibrovascular benigna que cresce
                sobre a córnea, podendo causar sintomas como vermelhidão, irritação, sensação de corpo estranho
                e alteração visual. A cirurgia consiste na remoção do tecido e, em alguns casos, no implante de
                conjuntiva autóloga ou uso de membrana para reduzir a chance de recidiva.</li><br>
            <li><b>2. RISCOS E COMPLICAÇÕES POSSÍVEIS</b> Fui informado(a) de que, apesar dos cuidados médicos,
                podem ocorrer complicações, tais como: Dor, vermelhidão, lacrimejamento e desconforto ocular.
                Infecção ocular. Hemorragia conjuntival. Cicatrizes ou alterações estéticas. Astigmatismo
                induzido ou alteração da visão. Recorrência do pterígio (retorno da lesão). Perfuração ocular
                (raro). Reações adversas à anestesia local ou geral, incluindo complicações cardiovasculares,
                respiratórias e, em situações extremas, risco de morte.</li><br>
            <li><b>3. ALTERNATIVAS AO TRATAMENTO CIRÚRGICO</b> Acompanhamento clínico, uso de colírios
                lubrificantes, anti-inflamatórios e protetores solares oculares, ciente sobre prognóstico. Não
                realização do procedimento, com o risco de progressão da lesão e piora visual.</li><br>
            <li><b>4. PÓS-OPERATÓRIO</b> Estou ciente de que o resultado cirúrgico também depende da correta
                observação das orientações médicas, comparecimento às consultas de revisão e uso adequado
                das medicações prescritas. O descumprimento pode comprometer o resultado e aumentar o
                risco de complicações.</li><br>
            <li><b>5. DIREITOS DO PACIENTE</b> Conforme a Resolução CFM nº 1.995/2012 (consentimento livre e
                esclarecido), Lei nº 8.080/1990, Código de Ética Médica (Res. CFM nº 2.217/2018) e RDC ANVISA nº
                36/2013, tenho direito a: Receber informações claras sobre a doença, tratamento e riscos. Fazer
                perguntas e receber respostas adequadas. Recusar ou interromper o tratamento a qualquer
                momento, sem prejuízo da continuidade do atendimento. Ter sigilo das minhas informações
                médicas garantido.</li><br>
        </ul>

        <div class="declaracao">
            <p><b>6. DECLARAÇÃO FINAL</b> Declaro que:</p>
            <p>As informações me foram explicadas de forma clara e compreensível.</p>
            <p>Estou ciente dos riscos, benefícios e alternativas da cirurgia de pterígio.</p>
            <p>Aceito, de forma livre e esclarecida, a realização do procedimento proposto.</p>
            <p>Assino este termo em duas vias, ficando uma em meu poder e outra arquivada no prontuário
                hospitalar. Este termo permanecerá válido até que eu o revogue ou haja alteração significativa
                na minha condição clínica.</p>
        </div>
  <br>
        <table class="rodape">
            <tr>
                <td   width="50%">ASSINATURA PACIENTE</td>
                <td width="50%">ASSINATURA RESPONSÁVEL</td>
            </tr>
        </table>
          <br>  <br>
        <div class="medico-crm">MÉDICO / CRM</div>
        <br>  <br>
        <div class="local-data">
            Manga, <span class="linha" style="min-width:40px;">&nbsp;</span> / <span class="linha" style="min-width:40px;">&nbsp;</span> / <span class="linha" style="min-width:60px;">&nbsp;</span>
        </div>

    </div>
</body>
</html>

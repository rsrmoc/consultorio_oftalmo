<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Normas para Acompanhantes</title>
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

        /* Header */
        .header-nome {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            letter-spacing: .3px;
        }
        .header-sub {
            font-size: 13px;
            text-align: center;
            line-height: 14px;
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
            margin: 10px 0;
        }

        .intro {
            font-size: 13px;
            text-align: justify;
            line-height: 14px;
            margin-bottom: 10px;
        }

        .box {
            border: 1px solid #000;
            padding: 6px 10px;
        }

        ol.normas {
            list-style: none;
            counter-reset: item;
            padding: 0;
        }
        ol.normas li {
            font-size: 13px;
            text-align: justify;
            line-height: 13px;
            margin-bottom: 4px;
        }
        ol.normas li b {
            font-weight: bold;
        }

        .aviso {
            text-align: center;
            font-weight: bold;
            font-size: 13px;
            margin: 10px 0 4px 0;
        }

        .declaracao {
            text-align: center;
            font-size: 13px;
            line-height: 14px;
            margin: 8px 0 30px 0;
        }

        .assinatura {
            width: 70%;
            margin: 0 auto;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="folha">
        <br><br>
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

        <div class="titulo-pill">Normas para Acompanhantes</div>

        <div class="intro">
            Listamos algumas informações importantes que o acompanhante precisa saber para ajudar na recuperação do paciente
            que você está acompanhando. Normas que deverão ser obedecidas e cumpridas para que sua permanência seja ideal e
            aprovada. Segue as informações no quadro abaixo.
        </div>

        <div class="box">
            <ol class="normas">
                <li><b>01)</b> Proibido acompanhantes menores de 18 anos.</li>
                <li><b>02)</b> Só será permitido acompanhante para menores de 18 anos, idosos acima de 60 anos, paciente em condições especiais e gestantes.</li>
                <li><b>03)</b> Na enfermaria feminina será permitido de preferência acompanhante do sexo feminino.</li>
                <li><b>04)</b> A autorização do acompanhante será avaliada e autorizada pelo chefe do setor.</li>
                <li><b>05)</b> A identificação (crachá) deverá permanecer durante todo o período que ficar no hospital e ser devolvida na portaria após a saída.</li>
                <li><b>06)</b> O acompanhante deverá permanecer dentro da enfermaria ou setor onde o paciente tiver internado.</li>
                <li><b>07)</b> Não será permitida circulação de acompanhante ou paciente nos corredores.</li>
                <li><b>08)</b> O hospital não se responsabiliza por pertences pessoais, dinheiro, carteiras, documentos, etc.</li>
                <li><b>09)</b> A troca de acompanhante só será permitida nos horários das 07h00min às 19h00min.</li>
                <li><b>10)</b> Não será permitida ou liberada alimentação ao paciente fora da dieta médica.</li>
                <li><b>11)</b> Não será permitido acumular lixo nas enfermarias e nem jogar lixos pela janela.</li>
                <li><b>12)</b> Não poderá ser lavadas roupas nas enfermarias e nem pendurá-las nas janelas.</li>
                <li><b>13)</b> Serão permitidos aos pacientes produtos de higiene pessoal, sabonetes, creme dental, toalha, etc.</li>
                <li><b>14)</b> Está proibida visita durante o período de pandemia COVID-19.</li>
                <li><b>15)</b> O acompanhante pode auxiliar na alimentação do paciente, no banho, troca de fraldas e mudanças de decúbito, juntamente com equipe de enfermagem.</li>
                <li><b>16)</b> Será permitida apenas uma bolsa por paciente.</li>
                <li><b>17)</b> Está proibido uso de aparelhos com volume do som alto dentro do hospital, ex: tablet, celulares, entre outros.</li>
                <li><b>18)</b> É proibido a entrada de cobertores, lençóis, travesseiros e ventiladores.</li>
                <li><b>19)</b> O acompanhante que não aceitar a alimentação do hospital será autorizado alimentação do lado de fora do hospital (no pátio) com limite de 30 minutos pra fazer a refeição.</li>
                <li><b>20)</b> É permitido apenas entrada de frutas e sucos naturais para os pacientes/acompanhante.</li>
                <li><b>21)</b> Aos acompanhantes fumantes será permitido sair pra fumar duas vezes durante 12 horas por um tempo de 10 minutos de duração.</li>
                <li><b>22)</b> É permitido entrada de livros, revistas ou outros objetos de distração do paciente ou acompanhante.</li>
                <li><b>23)</b> É importante higienizar as mãos todas as vezes que ter contato com paciente ou utensílios do hospital.</li>
                <li><b>24)</b> É proibido manipular equipamentos de monitorização ou em equipo de soros dos pacientes, como aumentar volume do soro etc.</li>
            </ol>

            <div class="aviso">*O não cumprimento das normas supracitadas acarretará na perda ou liberação do acompanhante*</div>
        </div>

        <div class="declaracao">
            Diante do exposto, declaro que li e entendi todas as normas aqui<br>
            declaradas e afirmo seguir corretamente todas as informações expostas.
        </div>
        <br><br><br>
        <div class="assinatura">Assinatura do acompanhante responsável pelo paciente</div>

    </div>
</body>
</html>

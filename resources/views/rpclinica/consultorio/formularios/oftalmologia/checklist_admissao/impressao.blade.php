<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Check List de Admissão</title>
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
            font-size: 15px;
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
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 6px;
            margin: 10px 0;
        }

        table.campos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        table.campos td {
            vertical-align: bottom;
            padding: 0 6px 3px 0;
            font-size: 13px;
            border-bottom: 1px solid #666;
        }
        table.campos .lbl {
            font-weight: bold;
        }

        table.identificacao {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }
        table.identificacao td {
            vertical-align: bottom;
            padding: 0 6px 1px 6px;
            font-size: 13px;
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
        }
        table.identificacao .val {
            font-size: 13px;
            min-height: 13px;
        }

        table.check {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        table.check th,
        table.check td {
            border: 1px solid #000;
            padding: 3px 5px;
            font-size: 13px;
            vertical-align: middle;
        }
        table.check th.secao {
            background: #e6e6e6;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }
        table.check td.pergunta {
            text-align: left;
        }
        table.check td.resposta {
            text-align: left;
            white-space: nowrap;
        }
        table.check td.intervencao {
            text-align: left;
        }

        .rodape {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .rodape td {
            font-size: 13px;
            padding: 4px 0;
        }
        .rodape .linha {
            display: inline-block;
            border-bottom: 1px solid #000;
            min-width: 60px;
        }

        .legenda {
            margin-top: 4px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="folha">
        <br><br>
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

        <div class="titulo-pill">Check List para a Segurança do Paciente Admitido</div>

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
        <br>
        <table class="check">
            <tr>
                <th class="secao" colspan="2" style="width:62%;">Identificação do Paciente</th>
                <th class="secao" style="width:38%;">Intervenção</th>
            </tr>
            <tr>
                <td class="pergunta" style="width:44%;">1. Paciente identificado?</td>
                <td class="resposta" style="width:18%;">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Providenciar a identificação</td>
            </tr>
            <tr>
                <td class="pergunta">2. A identificação está legível</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Identificação substituída</td>
            </tr>
            <tr>
                <td class="pergunta">3. A identificação contém duas ou mais informações?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">( ) Inserida mais informação</td>
            </tr>
            <tr>
                <td class="pergunta">4. Classificação de risco identificado?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">( ) Registrada a classificação</td>
            </tr>

            <tr>
                <th class="secao" colspan="2">Administração de Medicamentos</th>
                <th class="secao">Intervenção</th>
            </tr>
            <tr>
                <td class="pergunta">5. Paciente é alérgico?</td>
                <td class="resposta">( ) Sim ____________<br>( ) Não<br>( ) Não informado</td>
                <td class="intervencao">( ) Colocar placa de risco<br><b>ALERTA</b></td>
            </tr>
            <tr>
                <td class="pergunta">6. Se alérgico, estar identificado?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">( ) Identificado</td>
            </tr>
            <tr>
                <td class="pergunta">7. Acessos e equipos identificados?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">( ) Identificados</td>
            </tr>

            <tr>
                <th class="secao" colspan="2">Risco de Quedas</th>
                <th class="secao">Intervenção</th>
            </tr>
            <tr>
                <td class="pergunta">8. Estratificado o grau de risco para queda?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Avaliado e estratificado o risco</td>
            </tr>
            <tr>
                <td class="pergunta">9. Paciente/acompanhante orientado sobre o risco para queda?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Orientação realizada</td>
            </tr>
            <tr>
                <td class="pergunta">10. As grades estão elevadas?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">( ) As grades foram elevadas</td>
            </tr>

            <tr>
                <th class="secao" colspan="2">Risco de Infecção</th>
                <th class="secao">Intervenção</th>
            </tr>
            <tr>
                <td class="pergunta">11. Solução alcoólica próxima ao paciente?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Solução alcoólica disponibilizada</td>
            </tr>

            <tr>
                <th class="secao" colspan="2">Risco de Lesão por Pressão</th>
                <th class="secao">Intervenção</th>
            </tr>
            <tr>
                <td class="pergunta">12. Apresenta risco para lesão por pressão?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Avaliado</td>
            </tr>
            <tr>
                <td class="pergunta">13. Estratificado o grau de risco?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Utilizado escala de Braden</td>
            </tr>
            <tr>
                <td class="pergunta">14. Apresenta lesão por pressão?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">( ) Registrado em prontuário</td>
            </tr>

            <tr>
                <th class="secao" colspan="2">Risco Cirúrgico</th>
                <th class="secao">Intervenção</th>
            </tr>
            <tr>
                <td class="pergunta">15. Paciente em pré-operatório?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não</td>
                <td class="intervencao">&nbsp;</td>
            </tr>
            <tr>
                <td class="pergunta">16. Paciente em jejum?</td>
                <td class="resposta">( ) sim início ________<br>( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">&nbsp;</td>
            </tr>
            <tr>
                <td class="pergunta">17. Sítio Cirúrgico demarcado?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">( ) Solicitado a demarcação do sítio cirúrgico</td>
            </tr>
            <tr>
                <td class="pergunta">18. Tipagem sanguínea realizada?</td>
                <td class="resposta">( ) Sim &nbsp; ( ) Não &nbsp; ( ) Nsa</td>
                <td class="intervencao">( ) Realizado</td>
            </tr>
        </table>
        <div class="legenda">NSA - NÃO SE APLICA</div>
        <br><br><br>
        <table class="rodape">
            <tr>
                <td style="width:40%; text-align: center"><span class="linha" style="min-width:150px;">&nbsp;</span><br>Data, Hora </td> 
                <td   style="width:60%; text-align: center"><span class="linha" style="min-width:340px;">&nbsp;</span><br> Profissional: </td>
            </tr>
            <tr> 
                
            </tr>
        </table>


    </div>
</body>
</html>

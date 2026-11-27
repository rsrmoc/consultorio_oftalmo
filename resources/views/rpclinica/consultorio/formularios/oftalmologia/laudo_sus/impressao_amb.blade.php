
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laudo para Solicitação/Autorização de Procedimento Ambulatorial</title>
<style>
  @page { size: A4; margin: 0; }
  * { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; }
  body { background: #9a9a9a; font-family: Arial, Helvetica, sans-serif; color: #000; }

  .page {
    width: 210mm; height: 297mm; margin: 8mm auto; background: #fff;
    padding: 6mm 7mm 6mm 7mm; position: relative;
  }
  .frame { border: 1px solid #000; height: 100%; padding: 1.8mm 2.2mm 0 2.2mm; position: relative; }

  /* ---------- cabeçalho ---------- */
  .header { display: flex; align-items: stretch; height: 14mm; position: relative; }
  .logo {
    border: 1px solid #000; width: 60mm; display: flex; align-items: center;
    padding: 0 1.5mm; gap: 1mm;
  }
  .logo .org { font-size: 6.8pt; font-weight: bold; line-height: 1.05; text-align: center; margin-right: 3mm; }
  .title {
    flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center;
    font-style: italic; font-weight: bold; font-size: 11.5pt; line-height: 1.12; text-align: center;
    letter-spacing: -.2px;
  }
  .fls { position: absolute; top: 0; right: 0; font-size: 7pt; }

  /* ---------- barras pretas ---------- */
  .bar {
    background: #000; color: #fff; font-weight: bold; font-size: 9.5pt; text-align: center;
    height: 4.3mm; line-height: 4.3mm; margin: 0.8mm -1.4mm 0 -1.4mm;
  }

  /* ---------- campos ---------- */
  .row { display: flex; gap: 1.6mm; margin-top: 2.3mm; }
  .row.tight { gap: 0; }
  .f { position: relative; border: 1px solid #000; height: 7mm; line-height: 25px; font-size: 12px; }
  .f > label {
    position: absolute; top: -1.7mm; left: 5mm; font-size: 5.3pt; line-height: 1; background: #fff;
    padding: 0 .4mm; white-space: nowrap; text-transform: uppercase;
  }
  .f > label.c { left: 50%; transform: translateX(-50%); }
  .f > label.r { left: auto; right: 1.5mm; }
  .grow { flex: 1; min-width: 0; }
  .val { display: inline-block; padding-top: 1.5mm; padding-left: 1mm; font-size: 9pt; }

  /* sexo / checkbox par */
  .clinica-par { display: inline-flex; }
  .clinica-check { width: 4mm; height: 4mm; border: 1px solid #000; display: inline-block; text-align: center; line-height: 4mm; font-size: 6pt; font-weight: bold; }

  /* caixa grande de texto livre */
  .grande { border: 1px solid #000; padding: 1.5mm; font-size: 9pt; line-height: 13pt; text-align: justify; }

  .col { display: flex; flex-direction: column; }

  .footer-note { position: absolute; left: .8mm; bottom: .3mm; font-size: 3.2pt; font-weight: bold; }

  @media print {
    body { background: #fff; }
    .page { margin: 0; }
  }
  @media screen and (max-width: 820px) {
    .page { transform-origin: top left; }
  }
  @media print {
    .bar, .clinica-check {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
  }
</style>
</head>
<body>
<div class="page">
 <div class="frame">

  <!-- CABEÇALHO -->
  <div class="header">
    <div class="logo">
        <img src="{{ asset('assets/img/sus.jpg') }}" height="49">
      <span class="org">Sistema<br>Único<br>de Saude</span>
      <span class="org">Ministério<br>da<br>Saúde</span>
    </div>
    <div class="title" style="border: 1px solid #000; margin-left: 1mm;">
      <div>LAUDO PARA SOLICITAÇÃO/AUTORIZAÇÃO DE</div>
      <div>PROCEDIMENTO AMBULATORIAL</div>
    </div>
    <div class="fls" style="padding-top: 1px;">fls.1/2&nbsp;</div>
  </div>

  <!-- ESTABELECIMENTO SOLICITANTE -->
  <div class="bar" style="margin-top:1.4mm">IDENTIFICAÇÃO DO ESTABELECIMENTO DE SAÚDE (SOLICITANTE)</div>
  <div class="row">
    <div class="f grow"><label>1 - Nome do Estabelecimento de Saúde Solicitante</label><span class="val">&nbsp; {{ $agendamento->convenio->nm_convenio ?? '' }}</span></div>
    <div class="f" style="width:34mm"><label class="c">2 - CNES</label><span class="val">&nbsp; {{ $agendamento->convenio->cnes ?? '' }}</span></div>
  </div>

  <!-- PACIENTE -->
  <div class="bar" style="margin-top:1.8mm">IDENTIFICAÇÃO DO PACIENTE</div>
  <div class="row">
    <div class="f grow"><label>3 - Nome do Paciente</label><span class="val">{{ $paciente->nm_paciente ?? '' }}</span></div>
    <div class="f" style="width:30mm"><label class="c">4 - Nº do Prontuário</label><span class="val">{{ $paciente->cd_paciente ?? '' }}</span></div>
  </div>
  <div class="row">
    <div class="f" style="width:90mm"><label class="c">5 - Cartão Nacional de Saúde (CNS)</label><span class="val">{{ $paciente->cartao_sus ?? '' }}</span></div>
    <div class="f" style="width:40mm"><label class="c">6 - Data de Nascimento</label><span class="val">{{ !empty($paciente->dt_nasc) ? \Carbon\Carbon::parse($paciente->dt_nasc)->format('d/m/Y') : '' }}</span></div>
    <div class="f grow">
      <label class="c">7 - Sexo</label>
      <div style="display:flex; align-items:center; justify-content:space-around; height:100%; font-size:7pt;">
        <span>Masc. <span class="clinica-check">{!! ($paciente->sexo ?? null) == 'H' ? 'X' : "&nbsp;" !!}</span> </span>
        <span>Fem. <span class="clinica-check">{!! ($paciente->sexo ?? null) == 'M' ? 'X' : "&nbsp;" !!}</span></span>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="f grow"><label>8 - Nome da Mãe ou Responsável</label><span class="val">{{ $paciente->nm_mae ?? ($paciente->nm_responsavel ?? '') }}</span></div>
    <div class="f" style="width:50mm">
      <label class="c">9 - Telefone de Contato</label>
      <span class="val">{{ $paciente->celular ?? ($paciente->fone ?? '') }}</span>
    </div>
  </div>
  <div class="row">
    <div class="f grow"><label>10 - Endereço (Rua, Nº, Bairro)</label><span class="val">{{ trim(($paciente->logradouro ?? '').' '.($paciente->numero ?? '').' '.($paciente->nm_bairro ?? '')) }}</span></div>
  </div>
  <div class="row">
    <div class="f grow"><label>11 - Município de Residência</label><span class="val">{{ $paciente->cidade ?? '' }}</span></div>
    <div class="f" style="width:34mm"><label class="c">12 - Cód. IBGE Município</label></div>
    <div class="f" style="width:16mm"><label class="c">13 - UF</label><span class="val">{{ $paciente->uf ?? '' }}</span></div>
    <div class="f" style="width:28mm"><label class="c">14 - CEP</label><span class="val">{{ $paciente->cep ?? '' }}</span></div>
  </div>

  <!-- PROCEDIMENTO PRINCIPAL -->
  <div class="bar" style="margin-top:2.2mm">PROCEDIMENTO SOLICITADO</div>
  <div class="row">
    <div class="f" style="width:40mm"><label class="c">15 - Código do Procedimento Principal</label><span class="val">{{ $cod_proc ?? '' }}</span></div>
    <div class="f grow"><label class="c">16 - Nome do Procedimento Principal</label><span class="val">{{ $nm_proc ?? '' }}</span></div>
    <div class="f" style="width:18mm"><label class="c">17 - QTDE</label><span class="val">{{ $qtde ?? '' }}</span></div>
  </div>

  <!-- PROCEDIMENTOS SECUNDÁRIOS -->
  <div class="bar" style="margin-top:1.6mm">PROCEDIMENTO(S) SECUNDÁRIO(S)</div>
  @php
    $secundarios = [
        ['cod' => 18, 'nome' => 19, 'qtd' => 20],
        ['cod' => 21, 'nome' => 22, 'qtd' => 23],
        ['cod' => 24, 'nome' => 25, 'qtd' => 26],
        ['cod' => 27, 'nome' => 28, 'qtd' => 29],
        ['cod' => 30, 'nome' => 31, 'qtd' => 32],
    ];
  @endphp
  @foreach ($secundarios as $sec)
  <div class="row" style="margin-top:{{ $loop->first ? '2.3mm' : '2mm' }}">
    <div class="f" style="width:40mm"><label class="c">{{ $sec['cod'] }} - Código do Procedimento Secundário</label></div>
    <div class="f grow"><label class="c">{{ $sec['nome'] }} - Nome do Procedimento Secundário</label></div>
    <div class="f" style="width:18mm"><label class="c">{{ $sec['qtd'] }} - QTDE</label></div>
  </div>
  @endforeach

  <!-- JUSTIFICATIVA -->
  <div class="bar" style="margin-top:2.2mm">JUSTIFICATIVA DO(S) PROCEDIMENTO(S) SOLICITADO(S)</div>
  <div class="row tight">
    <div class="f grow"><label>33 - Descrição do Diagnóstico</label><span class="val">{{ $ds_diag ?? '' }}</span></div>
    <div class="f" style="width:26mm;border-left:0"><label class="c">34 - CID Principal</label><span class="val">{{ $cid_principal ?? ($cid ?? '') }}</span></div>
    <div class="f" style="width:26mm;border-left:0"><label class="c">35 - CID Secundário</label><span class="val">{{ $cid_secundario ?? '' }}</span></div>
    <div class="f" style="width:32mm;border-left:0"><label class="c">36 - CID Causas Associadas</label><span class="val">{{ $cid_causas ?? '' }}</span></div>
  </div>
  <div class="grande" style="margin-top:3mm; height:26mm;">
    <b>37 - Observações</b><br><br>
    {{ $resumo ?? '' }}
    <div style="margin-top:3mm;">
      Ambos os olhos ( &nbsp; ) &nbsp;&nbsp; Olho Direito ( &nbsp; ) &nbsp;&nbsp; Olho Esquerdo ( &nbsp; )
    </div>
  </div>

  <!-- SOLICITAÇÃO -->
  <div class="bar" style="margin-top:2.2mm">SOLICITAÇÃO</div>
  <div class="row">
    <div class="col grow">
      <div class="row" style="margin-top:0">
        <div class="f grow"><label>38 - Nome do Profissional Solicitante</label><span class="val">&nbsp;  </span></div>
        <div class="f" style="width:28mm"><label class="c">39 - Data da Solicitação</label><span class="val">&nbsp; </span></div>
      </div>
      <div class="row tight" style="margin-top:2.4mm">
        <div class="f" style="width:38mm"><label class="c">40 - Documento</label>
          <span class="val" style="font-size:7pt;">&nbsp;&nbsp;( &nbsp; ) CNS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ( &nbsp; ) CPF</span></div>
        <div class="f grow" style="border-left:0"><label class="c">41 - Nº Documento (CNS/CPF) do Profissional Solicitante</label></div>
      </div>
    </div>
    <div class="f" style="width:50mm;height:13.7mm;margin-top:0"><label class="c">42 - Assinatura e Carimbo (Nº Registro do Conselho)</label></div>
  </div>

  <!-- AUTORIZAÇÃO -->
  <div class="bar" style="margin-top:1.4mm">AUTORIZAÇÃO</div>
  <div class="row">
    <div class="col grow">
      <div class="row" style="margin-top:0">
        <div class="f grow"><label>43 - Nome do Profissional Autorizador</label></div>
        <div class="f" style="width:28mm"><label class="c">44 - Cód Órgão Emissor</label></div>
      </div>
      <div class="row tight" style="margin-top:2.4mm">
        <div class="f" style="width:38mm"><label class="c">45 - Documento</label>
          <span class="val" style="font-size:7pt;">&nbsp;&nbsp;( &nbsp; ) CNS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ( &nbsp; ) CPF</span></div>
        <div class="f grow" style="border-left:0"><label class="c">46 - Nº Documento (CNS/CPF) do Profissional Autorizador</label></div>
      </div>
      <div class="row" style="margin-top:2.4mm">
        <div class="f" style="width:28mm"><label class="c">47 - Data da Autorização</label></div>
        <div class="f grow"><label class="c">48 - Assinatura e Carimbo (Nº de Registro do Conselho)</label></div>
      </div>
    </div>
    <div class="f" style="width:50mm;height:20.5mm;margin-top:0">
      <label class="c">49 - Nº da Autorização (APAC)</label>
      <div style="position:absolute; bottom:1.5mm; left:0; right:0; text-align:center; font-size:5.3pt; text-transform:uppercase;padding-bottom: 10px;">50 - Período de Validade da APAC</div>
      <div style="position:absolute; bottom:-2.3mm; left:0; right:0; text-align:center; font-size:7pt;padding-bottom: 3px;">____ / ____ / _____ <spam style="font-size: 8mm;">.</spam> ____ / ____ / _____ </div>
    </div>
  </div>

  <!-- ESTABELECIMENTO EXECUTANTE -->
  <div class="bar" style="margin-top:3.6mm">IDENTIFICAÇÃO DO ESTABELECIMENTO DE SAÚDE (EXECUTANTE)</div>
  <div class="row">
    <div class="f grow"><label>51 - Nome Fantasia do Estabelecimento de Saúde Executante</label><span class="val">&nbsp;</span></div>
    <div class="f" style="width:34mm"><label class="c">52 - CNES</label><span class="val">&nbsp;</span></div>
  </div>


 </div>
</div>
</body>
</html>

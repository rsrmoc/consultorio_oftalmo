
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laudo Médico para Emissão de AIH</title>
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
  .header { display: flex; align-items: stretch; height: 14mm; }
  .logo {
    border: 1px solid #000; width: 60mm; display: flex; align-items: center;
    padding: 0 1.5mm; gap: 1mm;
  }
  .logo .org { font-size: 6.8pt; font-weight: bold; line-height: 1.05; text-align: center; margin-right: 3mm; }
  .title {
    flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center;
    font-weight: bold; font-size: 14pt; line-height: 1.12; text-align: center;
    letter-spacing: -.2px;
  }

  /* ---------- barras pretas ---------- */
  .bar {
    background: #000; color: #fff; font-weight: bold; font-size: 9.5pt; text-align: center;
    height: 4.3mm; line-height: 4.3mm; margin: 0.8mm -1.4mm 0 -1.4mm;
  }

  /* ---------- grupo com aba lateral (PACIENTE / SEGURADO) ---------- */
  .grupo { display: flex; margin-top: 1.4mm; }
  .grupo .aba {
    width: 5mm; flex: none; border: 1px solid #000; border-right: 0;
    display: flex; align-items: center; justify-content: center;
    writing-mode: vertical-rl; transform: rotate(180deg);
    font-weight: bold; font-size: 7pt; letter-spacing: .5px;
  }
  .grupo .corpo { flex: 1; min-width: 0; }
  .grupo .corpo .row:first-child { margin-top: 0; }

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
  .val { display: inline-block; padding-top: 2mm; padding-left: 1mm; font-size: 9pt; }

  /* sexo */
  .sexo-box { width: 4mm; height: 4mm; border: 1px solid #000; display: inline-block; text-align: center; line-height: 4mm; font-size: 7pt; font-weight: bold; }

  /* clínica (checkbox numerado) */
  .clinica-par { display: inline-flex; }
  .clinica-check { width: 5mm; height: 4mm; border: 1px solid #000; border-right: 0; display: inline-block; text-align: center; line-height: 4mm; font-size: 6pt; font-weight: bold; }
  .clinica-box { width: 5mm; height: 4mm; border: 1px solid #000; display: inline-block; text-align: center; line-height: 4mm; font-size: 8pt; font-weight: bold; }
  .clinica-row { display: flex; justify-content: space-between; font-size: 6.5pt; }
  .clinica-row div { display: flex; flex-direction: column; align-items: center; gap: .3mm; text-align: center; line-height: 1; white-space: nowrap; }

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
    .bar, .clinica-box, .sexo-box {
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
      <div>LAUDO MÉDICO PARA EMISSÃO DE AIH</div>
    </div>
  </div>

  <!-- UNIDADE -->
  <div class="bar" style="margin-top:1.4mm">UNIDADE</div>
  <div class="row">
    <div class="f grow"><label>Nome</label><span class="val">{{ $agendamento->convenio->nm_convenio ?? '' }}</span></div>
    <div class="f" style="width:40mm"><label class="c">Código / CNPJ</label><span class="val">{{ $agendamento->convenio->cnpj ?? '' }}</span></div>
  </div>

  <!-- ÓRGÃO EMISSOR / PACIENTE -->
  <div class="bar" style="margin-top:1.8mm">ÓRGÃO EMISSOR</div>
  <div class="grupo">
    <div class="aba">PACIENTE</div>
    <div class="corpo">
      <div class="row">
        <div class="f grow"><label>Nome do Paciente</label><span class="val">{{ $paciente->nm_paciente ?? '' }}</span></div>
      </div>
      <div class="row">
        <div class="f grow"><label>Logradouro</label><span class="val">{{ $paciente->logradouro ?? '' }}</span></div>
        <div class="f" style="width:20mm"><label class="c">Número</label><span class="val">{{ $paciente->numero ?? '' }}</span></div>
        <div class="f" style="width:24mm"><label class="c">Compl.</label><span class="val">{{ $paciente->complemento ?? '' }}</span></div>
        <div class="f" style="width:34mm"><label class="c">Município</label><span class="val">{{ $paciente->cidade ?? '' }}</span></div>
      </div>
      <div class="row">
        <div class="f" style="width:14mm"><label class="c">UF</label><span class="val">{{ $paciente->uf ?? '' }}</span></div>
        <div class="f" style="width:26mm"><label class="c">CEP</label><span class="val">{{ $paciente->cep ?? '' }}</span></div>
        <div class="f grow"><label class="c">Bairro</label><span class="val">{{ $paciente->nm_bairro ?? '' }}</span></div>
        <div class="f" style="width:28mm"><label class="c">Data Nascimento</label><span class="val">{{ \Carbon\Carbon::parse($paciente->dt_nasc)->format('d/m/Y') ?? '' }}</span></div>
        <div class="f" style="width:28mm;  ">
          <label class="c">Sexo</label>
          <div style="display:flex; align-items:flex-end; justify-content:space-around; height:100%; padding-bottom:1mm;">
            <div style="display:flex; flex-direction:column; align-items:center; gap:.3mm; font-size:5.5pt; line-height: 4px;">
              Masc.
              <span class="clinica-par"><span class="clinica-check">{{ ($paciente->sexo ?? null) == 'H' ? 'X' : '' }}</span><span class="clinica-box">1</span></span>
            </div>
            <div style="display:flex; flex-direction:column; align-items:center; gap:.3mm; font-size:5.5pt; line-height: 4px;">
              Femin.
              <span class="clinica-par"><span class="clinica-check">{{ ($paciente->sexo ?? null) == 'M' ? 'X' : '' }}</span><span class="clinica-box">3</span></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SEGURADO -->
  <div class="grupo" style="margin-top:1.8mm">
    <div class="aba">SEGURADO</div>
    <div class="corpo">
      <div class="row">
        <div class="f grow"><label>Nome do Segurado</label><span class="val">{{ $paciente->nm_paciente ?? '' }}</span></div>
      </div>
      <div class="row">
        <div class="f grow"><label>PIS-PASEP Nº Individual</label></div>
        <div class="f" style="width:26mm"><label class="c">Enferm.</label></div>
        <div class="f" style="width:22mm"><label class="c">Leito</label></div>
        <div class="f" style="width:22mm"><label class="c">Número</label></div>
        <div class="f" style="width:40mm"><label class="c">CNPJ da Empresa</label></div>
      </div>
    </div>
  </div>

  <div class="row" style="margin-top:1.8mm">
    <div class="f" style="width:34mm"><label class="c">CPF Médico Solicitante</label></div>
    <div class="f grow"><label class="c">Proced. Solicitado</label><span class="val">{{ $agendamento->procedimento->nm_proc ?? '' }}</span></div>
    <div class="f" style="width:26mm"><label class="c">Cart. Id.</label></div>
    <div class="f" style="width:28mm"><label class="c">Data da Emissão</label><span class="val"> </span></div>
    <div class="f" style="width:34mm"><label class="c">CPF do Médico Responsável</label></div>
    <div class="f" style="width:40mm"><label class="c">Ass. do Médico Responsável</label></div>
  </div>

  <!-- LAUDO TÉCNICO -->
  <div class="bar" style="margin-top:2.2mm">LAUDO TÉCNICO E JUSTIFICATIVA DA INTERNAÇÃO</div>

  <div class="grande" style="margin-top:2.4mm; height:38mm;">
    <b>Principais Sinais e Sintomas Clínicos</b><br>
    {{ $resumo ?? '' }}
  </div>

  <div class="grande" style="margin-top:2mm; height:30mm;">
    <b>Condições que Justificam a Internação</b><br>
    {{ $justificativa ?? '' }}
  </div>

  <div class="row" style="margin-top:2mm">
    <div class="grande grow" style="height:20mm;"><b>Principais Resultados de Provas Diagnósticas</b></div>
    <div class="grande" style="width:34mm; height:20mm;"><b>CDI</b><br> </div>
  </div>

  <div class="row" style="margin-top:2mm; align-items:stretch;">
    <div class="grande grow" style="height:21.5mm;"><b>Diagnóstico Inicial</b><br>{{ $ds_diag ?? '' }}</div>
    <div class="grande" style="width:52mm; height:21.5mm;">
      <b>Clínica</b>
      <div class="clinica-row" style=" ">
        <div>Cirúrgica<br><span class="clinica-par"><span class="clinica-check"></span><span class="clinica-box">1</span></span></div>
        <div>Obstétrica<br><span class="clinica-par"><span class="clinica-check"></span><span class="clinica-box">2</span></span></div>
        <div>Médica<br><span class="clinica-par"><span class="clinica-check"></span><span class="clinica-box">3</span></span></div>
      </div>
      <div class="clinica-row" style="margin-top:0.8mm;">
        <div>Telopneaumol.<br><span class="clinica-par"><span class="clinica-check"></span><span class="clinica-box">4</span></span></div>
        <div>Psiquiatr<br><span class="clinica-par"><span class="clinica-check"></span><span class="clinica-box">5</span></span></div>
        <div>Pediátrica<br><span class="clinica-par"><span class="clinica-check"></span><span class="clinica-box">7</span></span></div>
        <div>Outras<br><span class="clinica-par"><span class="clinica-check"></span><span class="clinica-box">9</span></span></div>
      </div>
    </div>
  </div>

  <div class="grande" style="margin-top:2mm; height:14mm;">
    <b>Procedimento Solicitado</b><br>
    {{ $nm_proc ?? '' }}
  </div>

  <!-- RODAPÉ -->
  <div class="row" style="margin-top:4mm; align-items:flex-end;">
    <div class="f grow"><label>Assinatura do Médico Solicitante (Examinador)</label></div>
    <div class="f" style="width:30mm"><label class="c">CRM</label><span class="val"> </span></div>
    <div class="f" style="width:40mm"><label class="c">Data</label><span class="val"> </span></div>
  </div>


 </div>
</div>
</body>
</html>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laudo Médico para Solicitação de Procedimentos - BPA-I</title>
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
  .logo svg { width: 10mm; height: 10mm; flex: none; }
  .logo .sus { font-weight: bold; font-size: 11pt; margin-right: 3mm; letter-spacing: -.2px; }
  .logo .org { font-size: 6.8pt; font-weight: bold; line-height: 1.05; text-align: center; margin-right: 3mm; }
  .title {
    flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center;
    font-style: italic; font-weight: bold; font-size: 12.5pt; line-height: 1.12; text-align: center;
    letter-spacing: -.2px;
  }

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

  textarea.t {
    width: 100%; height: 100%; border: 0; outline: 0; background: transparent; resize: none;
    font: 9pt Arial, Helvetica, sans-serif; padding: 2mm 1.5mm 1mm 1.5mm;
  }

  /* pente de caracteres */
  .comb { display: flex; height: 100%; width: 100%; max-width: 100%; overflow: hidden; }
  .comb .cell { flex: 1; position: relative; }
  .comb .cell + .cell::before {

  }
  .comb .cell input {
    width: 100%; height: 100%; border: 0; outline: 0; background: transparent; text-align: center;
    font: 9pt Arial, Helvetica, sans-serif; padding: 1.4mm 0 0 0;
  }

  /* data dd / mm / aa */
  .date { display: flex; align-items: flex-end; height: 100%; padding: 0 3mm 0.6mm; font-size: 11pt; }
  .date input {
    width: 100%; border: 0; outline: 0; background: transparent; text-align: center;
    font: 9pt Arial, Helvetica, sans-serif; min-width: 0;
  }
  .date span { flex: none; padding: 0 .3mm; }

  /* sexo */
  .sexo { display: flex; align-items: flex-end; height: 100%; padding: 0 1mm .6mm; font-size: 5.8pt; gap: .8mm; }
  .sexo .box { width: 4.6mm; height: 4.3mm; border: 1px solid #000; display: inline-block; position: relative; padding-left: 5px; line-height: 15px; }
  .sexo .box input { position: absolute; inset: 0; opacity: 0; margin: 0; cursor: pointer; width: 100%; height: 100%; }
  .sexo .box input:checked + i::after {
    content: "X"; position: absolute; inset: 0; text-align: center; font: bold 8pt/4.3mm Arial;
  }
  .sexo .spacer { flex: 1; }

  /* telefone */
  .tel { display: flex; height: 100%; min-width: 0; overflow: hidden; }
  .tel .ddd { width: 9mm; flex: none; border-right: 1px solid #000; position: relative; }
  .tel .ddd small, .tel .num small {
    position: absolute; top: .9mm; left: 0; right: 0; text-align: center; font-size: 4.4pt;
  }
  .tel .num { flex: 1; min-width: 0; position: relative; overflow: hidden; }
  .tel .ddd input { width: 100%; height: 100%; border: 0; outline: 0; background: transparent; text-align: center; font: 9pt Arial; padding-top: 2.4mm; }

  /* documento CNS/CPF */
  .doc { display: flex; align-items: flex-end; height: 100%; padding: 0 2.5mm .9mm; font-size: 5.8pt; gap: 5mm; }
  .doc label { display: inline-flex; align-items: center; gap: .6mm; cursor: pointer; }
  .doc input { display: none; }
  .doc .p::before { content: "(\00a0\00a0\00a0)"; }
  .doc input:checked + .p::before { content: "(\00a0X\00a0)"; }

  .col { display: flex; flex-direction: column; }

  .footer-note { position: absolute; left: .8mm; bottom: .3mm; font-size: 3.2pt; font-weight: bold; }

  @media print {
    body { background: #fff; }
    .page { margin: 0; }
    input:focus, textarea:focus { background: transparent; }
  }
  @media screen and (max-width: 820px) {
    .page { transform-origin: top left; }
  }
    @media print {
    /* Alvo nos títulos ou elementos com o fundo preto */
    .bar {
        -webkit-print-color-adjust: exact; /* Para Chrome, Safari e Edge */
        print-color-adjust: exact;         /* Padrão para Firefox e outros */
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
      <div>LAUDO MÉDICO PARA SOLICITAÇÃO DE PROCEDIMENTOS</div>
      <div>PROCESSADOS ATRAVÉS DO BPA-I</div>
    </div>
  </div>

  <!-- ESTABELECIMENTO SOLICITANTE -->
  <div class="bar">IDENTIFICAÇÃO DO ESTABELECIMENTO DE SAÚDE (SOLICITANTE)</div>
  <div class="row">
    <div class="f grow"><label>1 - Nome do estabelecimento de saúde solicitante</label>&nbsp; {{ $agendamento->convenio->nm_convenio ?? '' }}</div>
    <div class="f" style="width:34mm;height:6.6mm;margin-top:.8mm"><label class="c">2 - CNES</label>&nbsp; {{ $agendamento->convenio->cnes ?? '' }}</div>
  </div>

  <!-- PACIENTE -->
  <div class="bar">IDENTIFICAÇÃO DO PACIENTE</div>
  <div class="row">
    <div class="f grow"><label>3 - Nome do paciente</label>&nbsp; {{ $paciente->nm_paciente }} </div>
    <div class="f" style="width:30mm;height:6.4mm"><label class="r">4 - Nº do prontuário</label>&nbsp; {{ $paciente->cd_paciente }}</div>
  </div>
  <div class="row">
    <div class="f" style="width:95mm"><label class="c">5 - Cartão Nacional de Saúde (CNS)</label>&nbsp; {{ $paciente->cartao_sus ?? ' -- ' }}<div class="comb" data-n="15"></div></div>
    <div class="f" style="width:30mm">
        <label class="r">6 - Data de nascimento</label>&nbsp; {{ $paciente->data_nasc ?? ' ' }}
    </div>
    <div class="f" style="width:34mm"><label class="r">7 - Sexo</label>
      <div class="sexo">Masc.<span class="box"> @if($paciente->sexo == 'H') X @endif<i></i></span>
        <span class="spacer"></span>Fem.<span class="box"> @if($paciente->sexo == 'F') X @endif<i></i></span></div></div>
    <div class="f grow"><label class="r">8 -Raça/Cor</label> </div>
  </div>

  <div class="row">
    <div class="f grow"><label >9 - Nome da mãe</label>&nbsp; {{ $paciente->nm_mae ?? ' ' }}</div>
    <div class="f" style="width:54mm"><label class="r">10 - Telefone de contato</label>
       &nbsp; {{ $paciente->celular ?? '  ' }}</div>
  </div>
  <div class="row">
    <div class="f grow"><label>11 - Nome do responsável</label> </div>
    <div class="f" style="width:54mm"><label class="r">12 - Telefone de contato</label>
        &nbsp; {{ $paciente->celular ?? '  ' }}
    </div>
  </div>
  <div class="row">
    <div class="f grow"><label>13 - Endereço (rua, nº, bairro)</label>&nbsp; {{ $paciente->logradouro . ' ' . $paciente->numero . ' ' . $paciente->bairro   }} </div>
  </div>
  <div class="row">
    <div class="f grow"><label>14 - Município de residência</label>&nbsp; {{ $paciente->cidade }} </div>
    <div class="f" style="width:28mm;height:6.4mm;margin-top:1mm"><label class="c">15 - Cód. IBGE Município</label><div class="comb" data-n="7"></div></div>
    <div class="f" style="width:11mm;height:6.4mm;margin-top:1mm"><label>16 - UF</label>&nbsp; {{ $paciente->uf ?? ' ' }}</div>
    <div class="f" style="width:33mm;height:6.4mm;margin-top:1mm"><label class="c">17 - CEP</label>&nbsp; {{ $paciente->cep ?? ' ' }}</div>
  </div>

  <!-- PROCEDIMENTO -->
  <div class="bar" style="margin-top:1.4mm">PROCEDIMENTO SOLICITADO</div>
  <div class="row" style="margin-top:2.8mm">
    <div class="f" style="width:64mm;height:8.4mm"><label class="c">Código do procedimento</label>&nbsp; {{ $request->input('cod_proc') ?? ' ' }}</div>
    <div class="f grow" style="height:8.4mm"><label class="c">Nome do procedimento</label>&nbsp; {{ $request->input('nm_proc') ?? ' ' }}</div>
    <div class="f" style="width:19mm;height:8.4mm"><label class="c">Qtde</label>&nbsp; {{ $request->input('qtde') ?? ' ' }}</div>
  </div>
  <div class="row" style="margin-top:2.4mm">
    <div class="f" style="width:64mm;height:8.4mm"><label class="c">Código do procedimento</label><div class="comb" data-n="10"></div></div>
    <div class="f grow" style="height:8.4mm"><label class="c">Nome do procedimento</label> </div>
    <div class="f" style="width:18mm;height:7.4mm"><label class="c">Qtde</label></div>
  </div>
  <div class="row" style="margin-top:2.4mm">
    <div class="f" style="width:64mm;height:8.4mm"><label class="c">Código do procedimento</label><div class="comb" data-n="10"></div></div>
    <div class="f grow" style="height:8.4mm"><label class="c">Nome do procedimento</label></div>
    <div class="f" style="width:18mm;height:7.4mm"><label class="c">Qtde</label></div>
  </div>

  <!-- JUSTIFICATIVA -->
  <div class="bar" style="margin-top:2.6mm">JUSTIFICATIVA DO(S) PROCEDIMENTO(S) SOLICITADO(S)</div>
  <div class="row tight" style="margin-top:3mm">
    <div class="f grow" style="height:7.6mm"><label>Descrição do diagnóstico</label>&nbsp; {{ $request->input('ds_diag') ?? ' ' }}</div>
    <div class="f" style="width:21mm;height:7.6mm;border-left:0"><label class="c">CID 10 Principal</label>&nbsp; {{ $request->input('cid') ?? ' ' }}</div>
    <div class="f" style="width:23mm;height:7.6mm;border-left:0"><label class="c">CID 10 Secundário</label></div>
    <div class="f" style="width:32mm;height:7.6mm;border-left:0"><label class="c">CID 10 Causas Associadas</label></div>
  </div>
  <div class="row" style="margin-top:2.2mm">
    <div class="f grow" style="height:20.5mm; line-height: 16px;"><label style="left:1mm">Resumo da ananmese e exame físico</label><span style=""> {{ substr($request->input('resumo') ?? ' ', 0, 500) }}</span></div>
  </div>
  <div class="row" style="margin-top:4mm">
    <div class="f grow" style="height:21.5mm; line-height: 16px; "><label style="left:1mm">Justificativa do procedimento</label><span>{{ substr($request->input('justificativa') ?? ' ', 0, 550) }}</span></div>
  </div>

  <!-- SOLICITAÇÃO -->
  <div class="bar" style="margin-top:3.6mm">SOLICITAÇÃO</div>
  <div class="row" style="margin-top:2.6mm">
    <div class="col grow">
      <div class="row" style="margin-top:0">
        <div class="f grow"><label>Nome do profissional solicitante</label></div>
        <div class="f" style="width:28mm"><label class="c">Data de solicitação</label>
          <div class="date">&nbsp;&nbsp;&nbsp;&nbsp; <span>/</span> <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/</span> </div></div>
      </div>
      <div class="row tight" style="margin-top:2.6mm">
        <div class="f" style="width:38mm"><label class="c">Documento</label>
          <div class="doc"><label> <span class="p"></span> CNS</label>
            <label> <span class="p"></span> CPF</label></div></div>
        <div class="f grow" style="border-left:0"><label style="left:30mm">Número do (CNS/CPF)</label><div class="comb" data-n="15"></div></div>
      </div>
    </div>
    <div class="f" style="width:62mm;height:16.4mm;margin-top:.2mm"><label class="c">Assinatura e carimbo</label></div>
  </div>

  <!-- AUTORIZAÇÃO -->
  <div class="bar" style="margin-top:1mm">AUTORIZAÇÃO</div>
  <div class="row" style="margin-top:2.4mm">
    <div class="col grow">
      <div class="row tight" style="margin-top:2mm">
        <div class="f grow"><label>Nome do profissional autorizador</label></div>
        <div class="f" style="width:32mm;border-left:0"><label class="c">Cod orgão emissor</label></div>
      </div>
      <div class="row tight" style="margin-top:4.6mm">
        <div class="f" style="width:38mm"><label class="c">Documento</label>
          <div class="doc"><label> <span class="p"></span> CNS</label>
            <label> <span class="p"></span> CPF</label></div></div>
        <div class="f grow" style="border-left:0"><label style="left:30mm">Número do (CNS/CPF)</label><div class="comb" data-n="15"></div></div>
      </div>
    </div>
    <div class="f" style="width:62mm;height:20.7mm"><label class="c">Assinatura e carimbo</label></div>
  </div>
  <div class="row" style="margin-top:4.6mm;align-items:flex-end">
    <div class="f" style="width:89mm;height:7.8mm;margin-left:1.2mm"><label style="left:2mm">Número de autorização</label><div class="comb" data-n="13"></div></div>
    <div class="grow"></div>
    <div class="f" style="width:53mm;height:7.4mm;margin-right:5mm"><label style="left:1mm">Data autorização</label>
      <div class="date" style="padding:0 6mm .6mm">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>/</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span>/</span> </div></div>
  </div>

  <!-- ESTABELECIMENTO EXECUTANTE -->
  <div class="bar" style="margin-top:1mm">IDENTIFICAÇÃO DO ESTABELECIMENTO DE SAÚDE (EXECUTANTE)</div>
  <div class="row" style="margin-top:2.4mm;align-items:flex-end">
    <div class="f grow" style="height:5.6mm;margin-left:1.2mm;margin-right:8mm"><label style="left:10mm">Nome do estabelecimento de saúde executante</label> </div>
    <div class="f" style="width:34mm;height:5.2mm;margin-right:6mm"><label class="c">CNES</label><div class="comb" data-n="7"></div></div>
  </div>

  <div class="footer-note">VisioDocument</div>
 </div>
</div>

<script>
  // Gera as células dos campos "pente" (um caractere por célula)


</script>
</body>
</html>

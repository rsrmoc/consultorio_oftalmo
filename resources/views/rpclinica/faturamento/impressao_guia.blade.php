<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<title>Guia de Convenio</title>
	<style>
		@page {
			margin: 6mm;
		}

		body {
			margin: 0;
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
			color: #1f1f1f;
		}

		.container {
			width: 100%;
			border: 1px solid #3d3d3d;
			padding: 8px;
			box-sizing: border-box;
		}

		.header,
		.section {
			border: 1px solid #3d3d3d;
			margin-bottom: 10px;
			padding: 8px;
		}

		.header-table,
		.grid-table,
		.table {
			width: 100%;
			border-collapse: collapse;
			table-layout: fixed;
		}

		.header-table td {
			vertical-align: middle;
		}

		.logo {
			font-size: 16px;
			font-weight: 700;
		}

		.logo img {
			max-height: 45px;
			max-width: 100%;
			width: auto;
			height: auto;
			display: block;
		}

		.title {
			text-align: center;
			font-size: 18px;
			font-weight: 700;
			text-transform: uppercase;
		}

		.guia-number {
			text-align: right;
			font-size: 13px;
			font-weight: 700;
		}

		.section-title {
			background: #d2d2d2;
			font-size: 13px;
			font-weight: 700;
			text-transform: uppercase;
			padding: 4px 8px;
			margin-bottom: 8px;
		}

		.grid-table td {
			vertical-align: top;
			padding-right: 8px;
		}

		.grid-table td:last-child {
			padding-right: 0;
		}

		.label {
			display: block;
			font-size: 12px;
			font-weight: 700;
			margin-bottom: 3px;
		}

		.value {
			padding:2px 1px;
			line-height: 0.4;
		}

		.table th,
		.table td {

			padding: 2px 3px;
			text-align: left;
			font-size: 12px;
		}

		.table th {
			background: #d2d2d2;
			font-weight: 700;
		}

		.text-center {
			text-align: center;
		}

		.assinaturas {
			margin-top: 40px;
		}

		.assinaturas td {
			width: 50%;
			padding: 0 6px;
		}

		.assinatura-linha {
			border-top: 1px solid #3d3d3d;
			margin-bottom: 4px;
		}

		.assinatura-label {
			text-align: center;
			font-size: 11px;
			font-weight: 700;
		}
	</style>
</head>
<body>
@php
	$agendamento = $guia->agendamento;
	$paciente = optional($agendamento)->paciente;
	$profissional = optional($agendamento)->profissional;
	$convenio = optional($agendamento)->convenio;
	$situacaoGuia = $guia->situacao_guia;

	$dataAtendimento = optional($agendamento)->dt_agenda
		? date('d/m/Y', strtotime($agendamento->dt_agenda))
		: '--';

	$dataSolicitacao = $guia->dt_solicitacao
		? date('d/m/Y', strtotime($guia->dt_solicitacao))
		: '--';

	$dataValidade = !empty(optional($agendamento)->dt_validade)
		? date('d/m/Y', strtotime($agendamento->dt_validade))
		: '--';

	$logoSrc = null;
	$miniLogo = optional($empresa)->mini_logo;
	$typeMiniLogo = optional($empresa)->type_mini_logo ?: 'image/png';

	if (!empty($miniLogo)) {
		if (is_resource($miniLogo)) {
			$miniLogo = stream_get_contents($miniLogo);
		}

		if (is_string($miniLogo) && strpos($miniLogo, 'data:image') === 0) {
			$logoSrc = $miniLogo;
		} else {
			$logoSrc = 'data:' . $typeMiniLogo . ';base64,' . $miniLogo;
		}
	}

	$capitalizar = static function ($valor) {
		if ($valor === null || $valor === '') {
			return '--';
		}

		$texto = trim((string) $valor);

		if ($texto === '--') {
			return $texto;
		}

		$texto = mb_strtolower($texto, 'UTF-8');

		return mb_strtoupper(mb_substr($texto, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($texto, 1, null, 'UTF-8');
	};
@endphp

<div class="container">
	<div class="header">
		<table class="header-table">
			<tr>
				<td style="width: 25%;"><div class="logo">
				@if ($logoSrc)
					<img src="{{ $logoSrc }}" alt="Logo">
				@else
					Logotipo
				@endif
                </div></td>
				<td style="width: 50%;"><div class="title">Guia de Convênio</div></td>
				<td style="width: 25%;">
                    <div class="guia-number">Nº Guia:<br>
                    <spam style="font-size: 17px;">{{ $guia->nr_guia ??  '--' }}</spam>
                    </div>
                </td>
			</tr>
		</table>
	</div>

	<div class="section">
		<div class="section-title">1. Dados do Prestador / Beneficiario</div>

        <table class="grid-table">
			<tr>
				<td style="width: 50%;">
					<span class="label">Nome do Beneficiario:</span>
					<div class="value">{{ $capitalizar($paciente->nm_paciente ?? '--') }}</div>
				</td>
				<td style="width: 30%;">
					<span class="label">Carteira:</span>
					<div class="value">{{ $agendamento->cartao ?? '--' }}</div>
				</td>
				<td style="width: 20%;">
					<span class="label">Validade:</span>
					<div class="value">{{ $dataValidade }}</div>
				</td>
			</tr>
		</table>
        <table class="grid-table">
			<tr>
				<td style="width: 50%;">
					<span class="label">Nome do Convênio:</span>
					<div class="value">{{ $capitalizar($agendamento->convenio->nm_convenio ?? '--') }}</div>
				</td>
				<td style="width: 30%;">
					<span class="label">CNPJ:</span>
					<div class="value">{{ $agendamento->convenio->cnpj ??  '--'  }}</div>
				</td>
				<td style="width: 20%;">
					<span class="label">Registro ANS:</span>
					<div class="value">{{ $agendamento->convenio->registro_ans ??  '--'  }}</div>
				</td>
			</tr>
		</table>
        <table class="grid-table">
			<tr>
				<td style="width: 30%;">
					<span class="label">Atendimento:</span>
					<div class="value">{{ $agendamento->cd_agendamento ?? '--' }}</div>
				</td>
				<td style="width: 30%;">
					<span class="label">Data do Atendimento:</span>
					<div class="value">{{ $dataAtendimento }}</div>
				</td>
				<td style="width: 40%;">
					<span class="label">Especialidade:</span>
					<div class="value">{{ $capitalizar($agendamento->especialidade->nm_especialidade ?? '--') }}</div>
				</td>
			</tr>
		</table>
		<table class="grid-table">
			<tr>
				<td>
					<span class="label">Nome do Profissional:</span>
					<div class="value">{{ $capitalizar($profissional->nm_profissional ?? '--') }}</div>
				</td>
				<td>
					<span class="label">Registro:</span>
					<div class="value">{{ $agendamento->profissional->nr_registro ?? '--' }}</div>
				</td>
			</tr>
		</table>


	</div>

	<div class="section">
		<div class="section-title">2. Dados da Guia</div>
		<table class="grid-table">
			<tr>
				<td>
					<span class="label">Nr.Guia:</span>
					<div class="value">{{ $guia->nr_guia ?? '--' }}</div>
				</td>
				<td>
					<span class="label">Senha:</span>
					<div class="value">{{ $guia->senha ?? '--' }}</div>
				</td>
				<td>
					<span class="label">Tipo:</span>
					<div class="value">{{ $capitalizar($guia->tp_guia ?? '--') }}</div>
				</td>
				<td>
					<span class="label">Situação:</span>
					<div class="value">{{ $capitalizar(optional($guia->situacao_guia)->nm_situacao ?? '--') }}</div>
				</td>
			</tr>

		</table>
	</div>

	<div class="section">
		<div class="section-title">3. Itens da Guia</div>
		<table class="table">
			<thead>
				<tr>
					<th style="width: 20%;">Procedimento</th>
					<th style="width: 65%;">Descricao do Procedimento</th>
					<th style="width: 15%;" class="text-center">Qtde</th>
				</tr>
			</thead>
			<tbody>
				@forelse ($guia->itens as $item)
					<tr>
						<td>{{ $item->cd_procedimento ?? optional(optional($item->exame)->procedimento)->codigo ?? '--' }}</td>
						<td>{{ $capitalizar(optional($item->exame)->nm_exame ?? '--') }}</td>
						<td class="text-center">{{ $item->qtde ?? 0 }}</td>
					</tr>
				@empty
					<tr>
						<td colspan="5" class="text-center">Nenhum item vinculado a esta guia.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>

	<div class="section" style="margin-bottom: 0;">
		<div class="section-title">4.  Assinaturas</div>


		<table class="assinaturas" style="width: 100%; border-collapse: collapse;">
			<tr>
				<td>
					<div class="assinatura-linha"></div>
					<div class="assinatura-label">Assinatura do Beneficiario / Responsavel</div>
				</td>
				<td>
					<div class="assinatura-linha"></div>
					<div class="assinatura-label">Assinatura e Carimbo do Profissional</div>
				</td>
			</tr>
		</table>
	</div>
</div>

</body>
</html>

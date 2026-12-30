{{-- Ficha do Programa Glaucoma (Acompanhamento e avaliação / Consulta para diagnóstico): mesmo formulário, muda o título.
     Usa $glaucoma, $campo, $cx e $linhaRotulo do bloco_complemento_glaucoma. --}}
@php
    $p = $glaucoma['paciente'];
    $cid = $glaucoma['cid'] ? trim($glaucoma['cid']['codigo'] . ' - ' . $glaucoma['cid']['descricao']) : null;
@endphp
@include('rpclinica.prontuario_eletronico.impressao.partials.sus_topo', ['tituloSus' => $tituloFicha, 'subtituloSus' => null])

<div class="sus-secao">Dados pessoais</div>
<table class="form">
    <tr class="def"><td style="width: 50%;"></td><td style="width: 50%;"></td></tr>
    <tr><td colspan="2"><div class="r">Nome do paciente</div>{!! $campo($p['nome'], '60%') !!}</td></tr>
    <tr><td colspan="2"><div class="r">Nome da mãe</div>{!! $campo($p['mae'], '60%') !!}</td></tr>
    <tr>
        <td><div class="r">RG</div>{!! $campo($p['rg']) !!}</td>
        <td><div class="r">CPF</div>{!! $campo($p['cpf']) !!}</td>
    </tr>
    <tr>
        <td><div class="r">Cartão SUS</div>{!! $campo($p['cns']) !!}</td>
        <td><div class="r">Telefone</div>{!! $campo($p['telefone']) !!}</td>
    </tr>
    <tr><td colspan="2"><div class="r">Endereço</div>{!! $campo($p['endereco'], '60%') !!}</td></tr>
    <tr>
        <td><div class="r">Município</div>{!! $campo($p['municipio']) !!}</td>
        <td><div class="r">Instituição de origem</div>{!! $campo($glaucoma['empresa']['nome']) !!}</td>
    </tr>
    <tr>
        <td><div class="r">Data de nascimento</div>{!! $campo($p['nascimento']) !!}</td>
        <td><div class="r">Idade</div>{!! $campo($p['idade']) !!}</td>
    </tr>
    <tr>
        <td><div class="r">Gênero</div>{!! $campo($p['genero']) !!}</td>
        <td><div class="r">Raça</div>{!! $campo(null) !!}</td>
    </tr>
    <tr>
        <td><div class="r">CID</div>{!! $campo($cid) !!}</td>
        <td><div class="r">Tempo de doença</div>{!! $campo(null) !!}</td>
    </tr>
</table>

<table class="form" style="margin-top: 10px;">
    <tr>
        <td style="width: 50%;">
            <div class="r">Histórico familiar</div>
            @foreach (['Hipertensão arterial', 'Diabetes', 'Caso de glaucoma na família'] as $op)
                <div class="op">{!! $cx(false) !!}{{ $op }}</div>
            @endforeach
        </td>
        <td style="width: 50%;">
            <div class="r">Outros fatores</div>
            @foreach (['Miopia', 'Catarata', 'Olho único', 'Uso prolongado de corticoide', 'Lesões oculares prévias'] as $op)
                <div class="op">{!! $cx(false) !!}{{ $op }}</div>
            @endforeach
        </td>
    </tr>
</table>

<div class="sus-secao" style="margin-top: 14px;">Resultado dos exames</div>
<table class="form">
    <tr>
        <td>
            <div class="r">Tonometria</div>
            @foreach (['O.D.', 'O.E.'] as $olho)
                <div class="op">{{ $olho }} com medicamento: <span class="lb-inline" style="width: 110px;"></span>
                    &nbsp;&nbsp;&nbsp;&nbsp;sem medicamento: <span class="lb-inline" style="width: 110px;"></span></div>
            @endforeach
        </td>
    </tr>
    @foreach (['Fundoscopia (citar também o valor da escavação — obrigatório)', 'Biomicroscopia de papila',
               'Campo visual: descrição dos defeitos encontrados, compatíveis com alterações do glaucoma'] as $exame)
        <tr>
            <td>
                <div class="r">{{ $exame }}</div>
                {!! $linhaRotulo('O.D.:') !!}
                {!! $linhaRotulo('O.E.:') !!}
            </td>
        </tr>
    @endforeach
    <tr><td style="height: 62px;"><div class="r">Outras considerações e observações relativas ao caso</div></td></tr>
</table>

<div class="assinatura" style="margin-top: 34px;"></div>
<div class="assinatura-texto">Assinatura e carimbo do prescritor responsável — {{ $glaucoma['medico']['nome'] }}</div>

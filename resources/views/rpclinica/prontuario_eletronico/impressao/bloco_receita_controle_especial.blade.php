@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Receita de Controle Especial')

@section('conteudo')
    {{--
        Receita de controle especial de um medicamento ($item de ProntuarioEletronico::prescricoesImpressao()),
        em duas vias: 1ª retida pela farmácia, 2ª do paciente. Receita em papel, sem numeração do SNCR.
    --}}
    @php
        $cpf = preg_replace('/\D/', '', (string) ($paciente->cpf ?? ''));
        $cpf = strlen($cpf) === 11 ? substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9) : ($cpf ?: null);
        $enderecoPaciente = $paciente ? collect([
            trim(collect([$paciente->logradouro, $paciente->numero])->filter()->implode(', ')),
            $paciente->complemento,
            $paciente->nm_bairro,
            collect([$paciente->cidade, $paciente->uf])->filter()->implode('/'),
            $paciente->cep ? 'CEP ' . $paciente->cep : null,
        ])->filter()->implode(' · ') : '';
        $conselho = $profissional ? trim(($profissional->conselho ?: 'CRM') . ' ' . ($profissional->crm ?? '')) : '';
        $vias = ['1ª via · Retenção pela farmácia', '2ª via · Paciente'];
    @endphp

    @foreach ($vias as $via)
        <div style="margin-top: 4px; @if (!$loop->first) page-break-before: always; @endif">
            <div class="via-receita">{{ $via }}</div>

            <table class="quadros">
                <tr>
                    <td class="quadro destaque">
                        <div class="quadro-titulo cinza">Receita de controle especial · N.º</div>
                        <div class="quadro-grande">—</div>
                        <div class="quadro-nota">Receita em papel: não é numerada pelo SNCR</div>
                    </td>
                    <td class="vao"></td>
                    <td class="quadro">
                        <div class="quadro-titulo cinza">Emissão</div>
                        <div class="quadro-grande">Papel</div>
                        <div class="quadro-nota">Assinatura do prescritor à mão</div>
                    </td>
                </tr>
            </table>

            <table class="quadros">
                <tr>
                    <td class="quadro">
                        <div class="quadro-titulo">Emitente</div>
                        <div class="quadro-grande" style="font-size: 12.5px;">{{ mb_strtoupper($profissional->nm_profissional ?? '') }}</div>
                        @if ($profissional && $profissional->crm)
                            <div class="quadro-linha">{{ $conselho }}</div>
                        @endif
                        <div class="quadro-linha"><span class="r">Endereço</span> {{ $empresa->end ?? '' ?: '—' }}</div>
                        <div class="quadro-linha"><span class="r">Telefone</span> {{ $empresa->contato ?? '' ?: '—' }}</div>
                    </td>
                    <td class="vao"></td>
                    <td class="quadro">
                        <div class="quadro-titulo">Paciente</div>
                        <div class="quadro-grande" style="font-size: 12.5px;">{{ mb_strtoupper($paciente->nm_paciente ?? '') }}</div>
                        <div class="quadro-linha">CPF: {{ $cpf ?: 'não possui' }}</div>
                        <div class="quadro-linha"><span class="r">Endereço</span> {{ $enderecoPaciente ?: '—' }}</div>
                    </td>
                </tr>
            </table>

            <div class="quadro-inteiro destaque">
                <div class="quadro-titulo">Prescrição</div>
                <div class="quadro-grande">{{ $item['nome'] }}</div>
                @if ($item['produto'])
                    <div class="quadro-linha" style="margin-top: 5px;">{{ mb_strtoupper($item['produto']) }}</div>
                @endif
                @if ($item['concentracao'])
                    <div class="quadro-linha"><span class="r">Concentração</span> {{ $item['concentracao'] }}</div>
                @endif
                @if ($item['forma'])
                    <div class="quadro-linha"><span class="r">Forma farmacêutica</span> {{ $item['forma'] }}</div>
                @endif
                @if ($item['quantidade_extenso'])
                    <div class="quadro-linha"><span class="r">Quantidade</span> {{ $item['quantidade_extenso'] }}</div>
                @endif
                @if ($item['posologia'])
                    <div class="quadro-linha" style="font-size: 12px;"><span class="r">Posologia</span> {{ $item['posologia'] }}</div>
                @endif
                @if ($item['via'])
                    <div class="quadro-linha"><span class="r">Via</span> {{ $item['via'] }}</div>
                @endif
                @if ($item['orientacao'])
                    <div class="quadro-linha" style="margin-top: 6px;">{!! $item['orientacao'] !!}</div>
                @endif
            </div>

            <div class="quadro-inteiro">
                <div class="quadro-titulo">Identificação do comprador</div>
                <table style="width: 100%; border-collapse: collapse; margin-top: 8px;">
                    <tr>
                        <td style="width: 62%; padding-right: 12px;"><div class="quadro-linha"><span class="r">Nome completo</span></div><div class="campo-linha"></div></td>
                        <td><div class="quadro-linha"><span class="r">CPF ou passaporte</span></div><div class="campo-linha"></div></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top: 8px;"><div class="quadro-linha"><span class="r">Endereço, cidade e UF</span></div><div class="campo-linha"></div></td>
                    </tr>
                </table>
                <div class="quadro-nota" style="font-size: 7px; color: #6b7280; margin-top: 8px;">
                    Impressão opcional (Portaria nº 6/1999, art. 85, alínea c): a farmácia pode apor estes dados por carimbo na dispensação.
                </div>
            </div>
        </div>
    @endforeach
@endsection

@if ($bloco == 'bloco-solicitacao-cirurgia')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="4"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>Cirurgia </th>
                    <th>Lateralidade </th>
                    <th>Página </th>
                    <th>Comentário </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->cirurgia ?? '' }}</td>
                        <td>{{ ($item->lateralidade=='od') ? 'Olho direito' : (($item->lateralidade=='oe') ? 'Olho esquerdo' : 'Ambos os olhos') }}</td>
                        <td>{{ $item->pagina ?? '' }}</td>
                        <td>{!! $item->comentario !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-solicitacao-exames')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php
            $primeiro = $grupo->first();
            $observacao = ($observacoes ?? collect())->get($primeiro->cd_agendamento);
        @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="4"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>Exame </th>
                    <th>Lateralidade </th>
                    <th>Página </th>
                    <th>Comentário </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->exame ?? '' }}</td>
                        <td>{{ ($item->lateralidade=='od') ? 'Olho Direito' : (($item->lateralidade=='oe') ? 'Olho Esquerdo' : (($item->lateralidade=='ambos') ? 'Ambos os Olhos' : '—')) }}</td>
                        <td>{{ $item->pagina ?? '' }}</td>
                        <td>{{ $item->comentario ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($observacao && $observacao->ds_exame)
            <div style="margin: -10px 0 20px 0;"><b>Observação:</b> {{ $observacao->ds_exame }}</div>
        @endif
    @endforeach

@endif

@if ($bloco == 'bloco-solicitacao-tratamento')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <div style="margin-bottom: 20px;">
            <div class="bg-light" style="padding: 6px 10px;">
                <b><i class="fa fa-calendar"></i> Data: </b>
                {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento: </b>{{ $primeiro->cd_agendamento ?? '' }}
            </div>

            @foreach ($grupo as $tratamento)
                <table class="table table-striped" style="margin-top: 10px;">
                    <thead>
                        <tr class="bg-light">
                            <td colspan="6">
                                <b>{{ $tratamento->tipo_tratamento == 'injecao' ? 'Injeção' : 'Laserterapia' }}</b>
                                @if ($tratamento->tratamento_para)
                                    &middot; Tratamento para {{ $tratamento->tratamento_para }}
                                @endif
                                &nbsp; &nbsp;
                                <span class="label {{ $tratamento->em_andamento ? 'label-info' : 'label-default' }}">
                                    {{ $tratamento->em_andamento ? 'Em andamento' : 'Finalizado' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>{{ $tratamento->tipo_tratamento == 'injecao' ? 'Dose' : 'Sessão' }}</th>
                            <th>{{ $tratamento->tipo_tratamento == 'injecao' ? 'Via' : 'Tipo' }}</th>
                            <th>{{ $tratamento->tipo_tratamento == 'injecao' ? 'Fármaco' : 'Procedimento' }}</th>
                            <th>Lateralidade</th>
                            <th>Situação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tratamento->doses as $index => $dose)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $tratamento->tipo_tratamento == 'injecao' ? $dose->via : $dose->tipo_laser }}</td>
                                <td>{{ $tratamento->tipo_tratamento == 'injecao' ? $dose->farmaco : $dose->procedimento }}</td>
                                <td>{{ ($dose->lateralidade=='od') ? 'Olho direito' : (($dose->lateralidade=='oe') ? 'Olho esquerdo' : 'Ambos os olhos') }}</td>
                                <td>{{ $dose->situacao == 'realizada' ? 'Realizada' : 'Pendente' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($tratamento->outras_informacoes)
                    <div style="margin: -5px 0 10px 0;"><b>Outras informações:</b> {{ $tratamento->outras_informacoes }}</div>
                @endif
            @endforeach
        </div>
    @endforeach

@endif

@if ($bloco == 'bloco-prescricao-medicamentosa')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="3"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th width="80%">Medicamento </th>
                    <th>Olho </th>
                    <th width="10%">Via </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->titulo ?? '' }} @if($item->produto) <small class="text-muted">({{ $item->produto }})</small> @endif</td>
                        <td>{{ strtoupper($item->olho ?? '') ?: '—' }}</td>
                        <td>{{ $item->via ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-encaminhamento')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="4"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>Especialidade / especialista </th>
                    <th>Data </th>
                    <th>Comentário </th>
                    <th>Página </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->especialista ?? '' }}</td>
                        <td>{{ $item->data ? \Carbon\Carbon::parse($item->data)->format('d/m/Y') : '' }}</td>
                        <td>{!! $item->comentario !!}</td>
                        <td>{{ $item->pagina ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

{{-- ===== Blocos novos da conduta ===== --}}
@php
    $blocosNovosConduta = ['bloco-receita-oculos', 'bloco-lentes-contato', 'bloco-orientacao-paciente', 'bloco-mais-informacoes',
        'bloco-retorno', 'bloco-atestados-declaracoes', 'bloco-laudos', 'bloco-complemento-glaucoma'];
    $histData = function ($v) { return $v ? \Carbon\Carbon::parse($v)->format('d/m/Y') : '—'; };
    $histValor = function ($v) { return ($v === null || $v === '') ? '—' : $v; };
    $histSimNao = function ($v) { return $v === null ? '—' : ($v ? 'Sim' : 'Não'); };
@endphp

@if (in_array($bloco, $blocosNovosConduta))
    @php $grupos = ($retorno ?? collect())->groupBy('cd_agendamento'); @endphp

    @if ($grupos->isEmpty())
        <p class="text-muted" style="padding: 10px 0;">Nenhum registro anterior para este paciente.</p>
    @endif

    @foreach ($grupos as $grupo)
        @php
            $primeiro = $grupo->first();
            $grupo = $grupo->sortBy('id');
            $atual = (string) $primeiro->cd_agendamento === (string) ($agendamento ?? '');
        @endphp
        <div style="margin-bottom: 20px; border: 1px solid #eee; border-radius: 4px;">
            <div class="bg-light" style="padding: 6px 10px;">
                <b><i class="fa fa-calendar"></i> Data: </b>
                {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento: </b>{{ $primeiro->cd_agendamento ?? '' }}
                @if ($atual) &nbsp; <span class="label label-info">Atendimento atual</span> @endif
            </div>
            <div style="padding: 10px;">

            @if ($bloco == 'bloco-receita-oculos')
                @php
                    $r = $primeiro;
                    $colunas = ['esferico' => 'Esf.', 'cilindrico' => 'Cil.', 'eixo' => 'Eixo', 'dp' => 'DP', 'adicao' => 'Adição'];
                    if ($r->sn_dist_vertice) $colunas['vertice'] = 'Vértice';
                    if ($r->sn_prismaticas) { $colunas['prisma'] = 'Prisma'; $colunas['base'] = 'Base'; }
                @endphp
                <table class="table table-striped table-condensed" style="margin-bottom: 8px;">
                    <thead>
                        <tr><th></th>@foreach ($colunas as $rotulo) <th>{{ $rotulo }}</th> @endforeach</tr>
                    </thead>
                    <tbody>
                        @foreach (['od' => 'OD', 'oe' => 'OE'] as $olho => $rotuloOlho)
                            <tr>
                                <td><b>{{ $rotuloOlho }}</b></td>
                                @foreach ($colunas as $campo => $rotulo)
                                    <td>{{ $histValor($r->{$campo . '_' . $olho}) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($r->materia_prima || $r->tratamento || $r->tipo_lente)
                    <div><b>Lente:</b> {{ collect([$r->materia_prima, $r->tratamento, $r->tipo_lente])->filter()->implode(' · ') }}</div>
                @endif
                @if (trim(strip_tags((string) $r->instrucoes)) !== '')
                    <div style="margin-top: 6px;"><b>Instruções:</b> {!! $r->instrucoes !!}</div>
                @endif
            @endif

            @if ($bloco == 'bloco-lentes-contato')
                @php $r = $primeiro; @endphp
                @if (!$r->sn_gelatinosa && !$r->sn_rigida)
                    <span class="text-muted">Nenhum tipo de lente marcado.</span>
                @endif
                @if ($r->sn_gelatinosa)
                    <div><b>Lente gelatinosa</b> @if ($r->gel_marca) <small class="text-muted">({{ $r->gel_marca }})</small> @endif</div>
                    <table class="table table-striped table-condensed" style="margin-bottom: 8px;">
                        <thead><tr><th></th><th>Esf.</th><th>Cil.</th><th>Eixo</th><th>Adição</th><th>AV</th></tr></thead>
                        <tbody>
                            @foreach (['od' => 'OD', 'oe' => 'OE'] as $olho => $rotuloOlho)
                                <tr>
                                    <td><b>{{ $rotuloOlho }}</b></td>
                                    @foreach (['esferico', 'cilindrico', 'eixo', 'adicao', 'av'] as $campo)
                                        <td>{{ $histValor($r->{'gel_' . $campo . '_' . $olho}) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (trim(strip_tags((string) $r->gel_orientacao)) !== '')
                        <div style="margin-bottom: 10px;"><b>Orientação:</b> {!! $r->gel_orientacao !!}</div>
                    @endif
                @endif
                @if ($r->sn_rigida)
                    <div><b>Lente rígida</b></div>
                    <table class="table table-striped table-condensed" style="margin-bottom: 8px;">
                        <thead><tr><th></th><th>Modelo</th><th>Curva base</th><th>Diâmetro</th><th>Grau</th><th>Fabricante</th><th>AV</th></tr></thead>
                        <tbody>
                            @foreach (['od' => 'OD', 'oe' => 'OE'] as $olho => $rotuloOlho)
                                <tr>
                                    <td><b>{{ $rotuloOlho }}</b></td>
                                    @foreach (['modelo', 'curva_base', 'diametro', 'grau', 'fabricante', 'av'] as $campo)
                                        <td>{{ $histValor($r->{'rig_' . $campo . '_' . $olho}) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (trim(strip_tags((string) $r->rig_orientacao)) !== '')
                        <div><b>Orientação:</b> {!! $r->rig_orientacao !!}</div>
                    @endif
                @endif
            @endif

            @if ($bloco == 'bloco-orientacao-paciente')
                @foreach ($grupo as $item)
                    <div style="margin-bottom: 10px;">
                        <b>{{ $item->titulo }}</b> <small class="text-muted">· Página {{ $item->pagina ?? 1 }}</small>
                        <div>{!! $item->conteudo !!}</div>
                    </div>
                @endforeach
            @endif

            @if ($bloco == 'bloco-mais-informacoes')
                @if (trim(strip_tags((string) $primeiro->conteudo)) !== '')
                    {!! $primeiro->conteudo !!}
                @else
                    <span class="text-muted">Sem conteúdo.</span>
                @endif
            @endif

            @if ($bloco == 'bloco-retorno')
                <b>Data do retorno:</b> {{ $histData($primeiro->dt_retorno) }}
            @endif

            @if ($bloco == 'bloco-atestados-declaracoes')
                @php $r = $primeiro; @endphp
                @if (!$r->sn_afastamento && !$r->sn_comparecimento && !$r->sn_acompanhante && trim((string) $r->mais_informacoes) === '')
                    <span class="text-muted">Nenhum atestado ou declaração marcado.</span>
                @endif
                @if ($r->sn_afastamento)
                    <div style="margin-bottom: 8px;">
                        <b>Atestado de afastamento</b><br>
                        Data: {{ $histData($r->afast_data) }} &nbsp;·&nbsp; CPF: {{ $histValor($r->afast_cpf) }}
                        &nbsp;·&nbsp; Período: {{ $histValor($r->afast_periodo) }}<br>
                        CID: {{ $r->afast_cd_cid ? $r->afast_cd_cid . ' - ' . $r->afast_ds_cid : '—' }}
                        &nbsp;·&nbsp; Afastar de: {{ $r->afast_locais ? implode(', ', $r->afast_locais) : '—' }}
                    </div>
                @endif
                @if ($r->sn_comparecimento)
                    <div style="margin-bottom: 8px;">
                        <b>Declaração de comparecimento</b><br>
                        Data: {{ $histData($r->comp_data) }} &nbsp;·&nbsp; Chegada: {{ $histValor($r->comp_chegada) }}
                        &nbsp;·&nbsp; Saída: {{ $histValor($r->comp_saida) }}
                    </div>
                @endif
                @if ($r->sn_acompanhante)
                    <div style="margin-bottom: 8px;">
                        <b>Declaração de acompanhante</b><br>
                        Nome: {{ $histValor($r->acomp_nome) }} &nbsp;·&nbsp; CPF: {{ $histValor($r->acomp_cpf) }}
                        &nbsp;·&nbsp; Data: {{ $histData($r->acomp_data) }}
                    </div>
                @endif
                @if (trim((string) $r->mais_informacoes) !== '')
                    <div><b>Mais informações:</b> {{ $r->mais_informacoes }}</div>
                @endif
            @endif

            @if ($bloco == 'bloco-laudos')
                @foreach ($grupo as $item)
                    <div style="margin-bottom: 10px;">
                        <b>{{ $item->titulo }}</b>
                        <div>{!! $item->conteudo !!}</div>
                        @if ($item->observacao) <div class="text-muted">{{ $item->observacao }}</div> @endif
                    </div>
                @endforeach
            @endif

            @if ($bloco == 'bloco-complemento-glaucoma')
                @php
                    $r = $primeiro;
                    $linhas = collect($r->medicamentos ?? [])->filter(function ($m) {
                        return collect($m)->filter(function ($v) { return $v !== null && $v !== ''; })->isNotEmpty();
                    });
                @endphp
                @if ($linhas->isNotEmpty())
                    <table class="table table-striped table-condensed" style="margin-bottom: 8px;">
                        <thead><tr><th>Medicamento</th><th>1º Mês</th><th>2º Mês</th><th>3º Mês</th><th>Posologia</th><th>Olho(s)</th></tr></thead>
                        <tbody>
                            @foreach ($linhas as $m)
                                <tr>
                                    @foreach (['medicamento', 'mes1', 'mes2', 'mes3', 'posologia', 'olho'] as $campo)
                                        <td>{{ $histValor($m[$campo] ?? null) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                <div><b>Anamnese:</b> {{ $histValor($r->anamnese) }}</div>
                <div><b>Tratamento prévio ou em tratamento:</b> {{ $histSimNao($r->sn_tratamento_previo) }}</div>
                @if ($r->sn_tratamento_previo && $r->relato_tratamento)
                    <div><b>Relato:</b> {{ $r->relato_tratamento }}</div>
                @endif
                <div><b>Paciente incapaz:</b> {{ $histSimNao($r->sn_incapaz) }}</div>
            @endif

            </div>
        </div>
    @endforeach
@endif

@if ($bloco == 'bloco-apa')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <div style="margin-bottom: 20px;">
            <div class="bg-light" style="padding: 6px 10px;">
                <b><i class="fa fa-calendar"></i> Data: </b>
                {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento: </b>{{ $primeiro->cd_agendamento ?? '' }}
            </div>
            <div style="padding: 10px 0;">
                {{ $grupo->pluck('exame')->implode(', ') }}
            </div>
        </div>
    @endforeach

@endif

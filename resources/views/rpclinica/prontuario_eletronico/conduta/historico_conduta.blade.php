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
                    <th>Medicamento </th>
                    <th>Olho </th>
                    <th>Via </th>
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
                    <td colspan="3"><b><i class="fa fa-calendar"></i> Data: </b>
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

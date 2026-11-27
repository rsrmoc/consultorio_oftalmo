@if ($bloco == 'bloco-dados-cirurgia')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="2"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>Cirurgia </th>
                    <th>Lateralidade </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->cirurgia ?? '' }}</td>
                        <td>{{ $item->lateralidade ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-anestesia')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="2"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>Anestesia </th>
                    <th>Anestesista </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->anestesia ?? '' }}</td>
                        <td>{{ $item->anestesista ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-produtos-utilizados')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php $primeiro = $grupo->first(); @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="2"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->agendamento ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>Produto </th>
                    <th>Quantidade </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->produto ?? '' }}</td>
                        <td>{{ $item->quantidade ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-patologia-tratada')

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
                    <th>Patologia </th>
                    <th>Lateralidade </th>
                    <th>Comentário </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->patologia ?? '' }}</td>
                        <td>{{ $item->lateralidade ?? '' }}</td>
                        <td>{{ $item->comentario ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-anotacao-cirurgica')

    @foreach ($retorno ?? [] as $item)
        <div style="background-color: #eee; padding: 15px; margin-bottom: 15px; border: 1px solid #dce1e4;">
            <b>Data:</b> {{ $item->agendamento ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y H:i') : '' }}
            &nbsp;&nbsp; &bull; &nbsp;&nbsp;<b>Atendimento:</b> {{ $item->cd_agendamento ?? '' }}
            <br><b>Usuario:</b> {{ $item->usuario->nm_usuario ?? ' -- ' }}<br>
            <br><b>Conteúdo:</b><br>{!! $item->conteudo !!}
        </div>
    @endforeach

@endif

@if ($bloco == 'bloco-intercorrencias')

    @foreach ($retorno ?? [] as $item)
        <div style="background-color: #eee; padding: 15px; margin-bottom: 15px; border: 1px solid #dce1e4;">
            <b>Data:</b> {{ $item->agendamento ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y H:i') : '' }}
            &nbsp;&nbsp; &bull; &nbsp;&nbsp;<b>Atendimento:</b> {{ $item->cd_agendamento ?? '' }}
            <br><b>Usuario:</b> {{ $item->usuario->nm_usuario ?? ' -- ' }}<br>
            <br><b>Conteúdo:</b><br>{!! $item->conteudo !!}
        </div>
    @endforeach

@endif

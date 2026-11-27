@if ($bloco == 'bloco-hipotese-diagnostica')

    @foreach ($retorno ?? [] as $item)
        <div style="background-color: #eee; padding: 15px; margin-bottom: 15px; border: 1px solid #dce1e4;">
            <b>Data:</b> {{ $item->agendamento ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y H:i') : '' }}
            &nbsp;&nbsp; &bull; &nbsp;&nbsp;<b>Atendimento:</b> {{ $item->cd_agendamento ?? '' }}
            <br><b>Usuario:</b> {{ $item->usuario->nm_usuario ?? ' -- ' }}<br>
            <br><b>Conteúdo:</b><br>{!! $item->conteudo !!}
        </div>
    @endforeach

@endif

@if ($bloco == 'bloco-cid')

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
                    <th>CID </th>
                    <th>Descrição </th>
                    <th>Predominante </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $item)
                    <tr>
                        <td>{{ $item->cd_cid ?? '' }}</td>
                        <td>{{ $item->ds_cid ?? '' }}</td>
                        <td>{{ $item->predominante ? 'Sim' : 'Não' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

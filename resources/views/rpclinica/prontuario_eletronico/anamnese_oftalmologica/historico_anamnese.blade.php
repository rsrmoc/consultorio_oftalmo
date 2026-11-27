
@if ( ($bloco=="bloco-historia-doenca-atual") || ($bloco=="bloco-anamnese") )
    @foreach (($retorno ?? []) as $item)

       <div class=" " style="background-color: #eee; padding: 15px; margin-bottom: 15px; border: 1px solid #dce1e4;">
            <b>Data:</b> {{ $item->data_horario ? \Carbon\Carbon::parse($item->data_horario)->format('d/m/Y H:i') : '' }} &nbsp;&nbsp; &bull; &nbsp;&nbsp;<b>Profissional:</b> {{ $item->profissional->nm_profissional ?? ' -- ' }}<br>
            <br><b>Conteúdo:</b> {!! $item->campo ?? '' !!}<br>
        </div>

    @endforeach
@endif

@if ( ($bloco=="bloco-antecedentes-oftalmologicos") )
    @if(count($retorno ?? []) > 0)
        <table class="table table-striped">
            <thead>
                <tr class="bg-light">
                    <th>Data</th><th>Atendimento </th>
                    <th>Antecedente </th>
                    <th>Situação </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
    @endif
    @foreach (($retorno ?? []) as $item)
        <tr>
            <td>{{ \Carbon\Carbon::parse($item->agendamento->data_horario ?? $item->created_at)->format('d/m/Y')  }}</td>
            <td>{{ $item->cd_agendamento ?? '' }}</td>
            <td>{{ $item->antecedente ?? '' }}</td>
            <td>{{ $item->situacao ?? ' -- ' }}</td>
            <td>{{ $item->usuario->nm_usuario ?? ' -- ' }}</td>
        </tr>
    @endforeach
    @if(count($retorno ?? []) > 0)
            </tbody>
        </table>
    @endif
@endif

@if ( ($bloco=="bloco-cirurgias-oftalmologicas-anteriores") )
    @if(count($retorno ?? []) > 0)
        <table class="table table-striped">
            <thead>
                <tr class="bg-light">
                    <th>Data</th><th>Atendimento </th>
                    <th>Cirurgia </th>
                    <th>Lateralidade </th>
                    <th>Data Cirurgia </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
    @endif
    @foreach (($retorno ?? []) as $item)
        <tr>
            <td>{{   \Carbon\Carbon::parse($item->agendamento->data_horario ?? $item->created_at)->format('d/m/Y')  }}</td>
            <td> {{ $item->cd_agendamento ?? '' }} </td>
            <td>{{ $item->cirurgia ?? '' }}</td>
            <td>{{ $item->lateralidade == 'od' ? 'Olho Direito' : ($item->lateralidade == 'oe' ? 'Olho Esquerdo' : ($item->lateralidade == 'ambos' ? 'Ambos Olhos' : ' -- '))  }}</td>
            <td>{{ $item->data ? \Carbon\Carbon::parse($item->data)->format('d/m/Y') : '' }}</td>
            <td>{{ $item->usuario->nm_usuario ?? ' -- ' }}</td>
        </tr>
    @endforeach
    @if(count($retorno ?? []) > 0)
            </tbody>
        </table>
    @endif

@endif

@if ( ($bloco=="bloco-habitos-de-vida") )
    @if(count($retorno ?? []) > 0)
        <table class="table table-striped">
            <thead>
                <tr class="bg-light">
                    <th>Data</th><th>Atendimento </th>
                    <th>Hábito </th>
                    <th>Frequência </th>
                    <th>Observação </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
    @endif
    @foreach (($retorno ?? []) as $item)
        <tr>
            <td>{{ \Carbon\Carbon::parse($item->agendamento->data_horario ?? $item->created_at)->format('d/m/Y')   }}</td>
            <td> {{ $item->cd_agendamento ?? '' }} </td>
            <td>{{ $item->habito ?? '' }}</td>
            <td>{{ $item->frequencia ?? '' }}</td>
            <td>{{ $item->observacao ?? '' }}</td>
            <td>{{ $item->usuario->nm_usuario ?? ' -- ' }}</td>
        </tr>
    @endforeach
    @if(count($retorno ?? []) > 0)
            </tbody>
        </table>
    @endif

@endif

@if ( ($bloco=="bloco-outros-medicamentos-em-uso") )
    @if(count($retorno ?? []) > 0)
        <table class="table table-striped">
            <thead>
                <tr class="bg-light">
                    <th>Data</th><th>Atendimento </th>
                    <th>Descrição </th>
                    <th>Tipo</th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
    @endif
    @foreach (($retorno ?? []) as $item)
        <tr>
            <td>{{  \Carbon\Carbon::parse($item->agendamento->data_horario ?? $item->created_at)->format('d/m/Y')  }}</td>
            <td> {{ $item->cd_agendamento ?? '' }} </td>
            <td>{{ $item->descricao ?? '' }}</td>
            <td>@if(($item->tipo ?? '') =='U') Em Uso @elseif(($item->tipo ?? '') =='A') Cessado @else {{ $item->tipo ?? '--' }} @endif</td>
            <td>{{ $item->usuario->nm_usuario ?? ' -- ' }}</td>
        </tr>
    @endforeach
    @if(count($retorno ?? []) > 0)
            </tbody>
        </table>
    @endif

@endif

@if ( ($bloco=="bloco-alergias") )
    @if(count($retorno ?? []) > 0)
        <table class="table table-striped">
            <thead>
                <tr class="bg-light">
                    <th>Data</th><th>Atendimento </th>
                    <th>Alergia </th>
                    <th>Comentario </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
    @endif
    @foreach (($retorno ?? []) as $item)
        <tr>
            <td>{{  \Carbon\Carbon::parse($item->agendamento->data_horario ?? $item->created_at)->format('d/m/Y')  }}</td>
            <td> {{ $item->cd_agendamento ?? '' }} </td>
            <td>{{ $item->alergia ?? '' }}</td>
            <td>{{ $item->comentario ?? '' }}</td>
            <td>{{ $item->usuario->nm_usuario ?? ' -- ' }}</td>
        </tr>
    @endforeach
    @if(count($retorno ?? []) > 0)
            </tbody>
        </table>
    @endif
@endif


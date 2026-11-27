@if ($bloco == 'bloco-biometria')

    @foreach (($retorno ?? collect())->groupBy('cd_agendamento') as $grupo)
        @php
            $primeiro = $grupo->first();
            $medidas = $grupo->unique('descricao')->values();
        @endphp
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="{{ $medidas->count() + 1 }}"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $primeiro->created_at ? \Carbon\Carbon::parse($primeiro->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $primeiro->cd_agendamento ?? '' }} </td>

                </tr>
                <tr>
                    <th>&nbsp;</th>
                    @foreach ($medidas as $medida)
                        <th>{{ $medida->descricao }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    @foreach ($medidas as $medida)
                        <td>{{ $grupo->firstWhere('descricao', $medida->descricao)->od ?? '' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    @foreach ($medidas as $medida)
                        <td>{{ $grupo->firstWhere('descricao', $medida->descricao)->oe ?? '' }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-campo-visual')

    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="4"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-desktop"></i> Aparelho:
                        </b>{{ $item->id_aparelho ?? '' }} </td>
                </tr>
                <tr>
                    <th>&nbsp;</th>
                    <th>MD </th>
                    <th>PSD </th>
                    <th>Laudo </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->md_d ?? '' }}</td>
                    <td>{{ $item->psd_d ?? '' }}</td>
                    <td>{{ $item->laudo_d ?? '' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->md_e ?? '' }}</td>
                    <td>{{ $item->psd_e ?? '' }}</td>
                    <td>{{ $item->laudo_e ?? '' }}</td>
                </tr>
                @if ($item->obs)
                    <tr>
                        <th>Observação</th>
                        <td colspan="3">{{ $item->obs }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-oct-macula')

    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="3"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>&nbsp;</th>
                    <th>Resultado </th>
                    <th>Observação </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->resultado_od ?? '' }}</td>
                    <td>{{ $item->obs_od ?? '' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->resultado_oe ?? '' }}</td>
                    <td>{{ $item->obs_oe ?? '' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-topografia')

    @foreach ($retorno ?? [] as $item)
        <div style="background-color: #eee; padding: 10px 15px; border: 1px solid #dce1e4; margin-bottom: 0;">
            <b><i class="fa fa-calendar"></i> Data: </b>
            {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
            &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento: </b>{{ $item->cd_agendamento ?? '' }}
            &nbsp; &nbsp; <b><i class="fa fa-desktop"></i> Aparelho: </b>{{ $item->aparelhoOlho->nm_aparelho ?? '--' }}
            &nbsp; &nbsp; <b><i class="fa fa-user"></i> Usuario: </b>{{ $item->usuario->nm_usuario ?? '--' }}
        </div>
        <table class="table table-striped" style="margin-bottom: 0;">
            <thead>
                <tr>
                    <th>&nbsp;</th>
                    <th>K1 Curv. </th>
                    <th>K1 Raio </th>
                    <th>K1 Eixo </th>
                    <th>K2 Curv. </th>
                    <th>K2 Raio </th>
                    <th>K2 Eixo </th>
                    <th>Kmax Curv. </th>
                    <th>Kmax Raio </th>
                    <th>Kmax Eixo </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->k1_curvatura_d ?? '' }}</td>
                    <td>{{ $item->k1_raio_d ?? '' }}</td>
                    <td>{{ $item->k1_eixo_d ?? '' }}</td>
                    <td>{{ $item->k2_curvatura_d ?? '' }}</td>
                    <td>{{ $item->k2_raio_d ?? '' }}</td>
                    <td>{{ $item->k2_eixo_d ?? '' }}</td>
                    <td>{{ $item->kmax_curvatura_d ?? '' }}</td>
                    <td>{{ $item->kmax_raio_d ?? '' }}</td>
                    <td>{{ $item->kmax_eixo_d ?? '' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->k1_curvatura_e ?? '' }}</td>
                    <td>{{ $item->k1_raio_e ?? '' }}</td>
                    <td>{{ $item->k1_eixo_e ?? '' }}</td>
                    <td>{{ $item->k2_curvatura_e ?? '' }}</td>
                    <td>{{ $item->k2_raio_e ?? '' }}</td>
                    <td>{{ $item->k2_eixo_e ?? '' }}</td>
                    <td>{{ $item->kmax_curvatura_e ?? '' }}</td>
                    <td>{{ $item->kmax_raio_e ?? '' }}</td>
                    <td>{{ $item->kmax_eixo_e ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr>
                    <th>&nbsp;</th>
                    <th>Kmédio </th>
                    <th>Cilindro </th>
                    <th>Esp. córnea </th>
                    <th>Pupila </th>
                    <th>Córnea </th>
                    <th>Kappa </th>
                    <th>Nasal </th>
                    <th>Temporal </th>
                    <th>KPI </th>
                    <th>Impressão </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->kmedio_d ?? '' }}</td>
                    <td>{{ $item->cilindro_d ?? '' }}</td>
                    <td>{{ $item->esp_cornea_d ?? '' }}</td>
                    <td>{{ $item->pupila_d ?? '' }}</td>
                    <td>{{ $item->cornea_d ?? '' }}</td>
                    <td>{{ $item->kappa_d ?? '' }}</td>
                    <td>{{ $item->nasal_d ?? '' }}</td>
                    <td>{{ $item->temporal_d ?? '' }}</td>
                    <td>{{ $item->kpi_d ?? '' }}</td>
                    <td>{{ $item->impressao_d ?? '' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->kmedio_e ?? '' }}</td>
                    <td>{{ $item->cilindro_e ?? '' }}</td>
                    <td>{{ $item->esp_cornea_e ?? '' }}</td>
                    <td>{{ $item->pupila_e ?? '' }}</td>
                    <td>{{ $item->cornea_e ?? '' }}</td>
                    <td>{{ $item->kappa_e ?? '' }}</td>
                    <td>{{ $item->nasal_e ?? '' }}</td>
                    <td>{{ $item->temporal_e ?? '' }}</td>
                    <td>{{ $item->kpi_e ?? '' }}</td>
                    <td>{{ $item->impressao_e ?? '' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-tomografia-corneana_galilei')

    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="10"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-user"></i> Usuario:
                        </b>{{ $item->usuario->nm_usuario ?? '--' }} </td>
                </tr>
                <tr>
                    <th>&nbsp;</th>
                    <th>Astigmatismo </th>
                    <th>Curvo </th>
                    <th>Plano </th>
                    <th>Fino </th>
                    <th>Kappa </th>
                    <th>KPI </th>
                    <th>Kmax </th>
                    <th>Kmédio </th>
                    <th>Laudo </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->astigmatismo_d ?? '' }}</td>
                    <td>{{ $item->curvo_d ?? '' }}</td>
                    <td>{{ $item->plano_d ?? '' }}</td>
                    <td>{{ $item->fino_d ?? '' }}</td>
                    <td>{{ $item->kappa_d ?? '' }}</td>
                    <td>{{ $item->kpi_d ?? '' }}</td>
                    <td>{{ $item->kmax_d ?? '' }}</td>
                    <td>{{ $item->kmedio_d ?? '' }}</td>
                    <td>{{ $item->laudo_d ?? '' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->astigmatismo_e ?? '' }}</td>
                    <td>{{ $item->curvo_e ?? '' }}</td>
                    <td>{{ $item->plano_e ?? '' }}</td>
                    <td>{{ $item->fino_e ?? '' }}</td>
                    <td>{{ $item->kappa_e ?? '' }}</td>
                    <td>{{ $item->kpi_e ?? '' }}</td>
                    <td>{{ $item->kmax_e ?? '' }}</td>
                    <td>{{ $item->kmedio_e ?? '' }}</td>
                    <td>{{ $item->laudo_e ?? '' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-ceratometria')

    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="9"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-desktop"></i> Aparelho:
                        </b>{{ $item->aparelho_ceratometria->nm_aparelho ?? '--' }} </td>
                </tr>
                <tr>
                    <th>&nbsp;</th>
                    <th>K1 Curv. </th>
                    <th>K1 Eixo </th>
                    <th>K2 Curv. </th>
                    <th>K2 Eixo </th>
                    <th>Cilindro Curv. </th>
                    <th>Cilindro Eixo </th>
                    <th>Kmax </th>
                    <th>Impressão </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->k1_curvatura_d ?? '' }}</td>
                    <td>{{ $item->k1_eixo_d ?? '' }}</td>
                    <td>{{ $item->k2_curvatura_d ?? '' }}</td>
                    <td>{{ $item->k2_eixo_d ?? '' }}</td>
                    <td>{{ $item->cilindro_curvatura_d ?? '' }}</td>
                    <td>{{ $item->cilindro_eixo_d ?? '' }}</td>
                    <td>{{ $item->kmax_d ?? '' }}</td>
                    <td>{{ $item->impressao_d ?? '' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->k1_curvatura_e ?? '' }}</td>
                    <td>{{ $item->k1_eixo_e ?? '' }}</td>
                    <td>{{ $item->k2_curvatura_e ?? '' }}</td>
                    <td>{{ $item->k2_eixo_e ?? '' }}</td>
                    <td>{{ $item->cilindro_curvatura_e ?? '' }}</td>
                    <td>{{ $item->cilindro_eixo_e ?? '' }}</td>
                    <td>{{ $item->kmax_e ?? '' }}</td>
                    <td>{{ $item->impressao_e ?? '' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

<style>
    .text-bold {
        font-weight: bold;
    }
</style>

@if ($bloco == 'olhos')
    @if (count($retorno ?? []) > 0)
        <table class="table table-striped">
            <thead>
                <tr class="bg-light">
                    <th>Data</th>
                    <th>Atendimento </th>
                    <th>Olho Direito </th>
                    <th>Olho Esquerdo </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
    @endif
    @foreach ($retorno ?? [] as $item)
        <tr>
            <th>{{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}</th>
            <td @if ($item->cd_agendamento == $agendamento) class="text-success text-bold" @endif>
                {{ $item->cd_agendamento ?? '' }}</td>
            <td>{{ $item->od ?? '' }}</td>
            <td>{{ $item->oe ?? '' }}</td>
            <td>{{ $item->usuario->nm_usuario ?? '--' }}</td>
        </tr>
    @endforeach
    @if (count($retorno ?? []) > 0)
        </tbody>
        </table>
    @endif

@endif

@if ($bloco == 'bloco-tonometria')
    @if (count($retorno ?? []) > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Atendimento </th>
                    <th>Aparelho</th>
                    <th>Horario </th>
                    <th>Olho Direito </th>
                    <th>Olho Esquerdo </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
    @endif
    @foreach ($retorno ?? [] as $item)
        <tr>
            <th>{{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}</th>
            <td @if ($item->cd_agendamento == $agendamento) class="text-success text-bold" @endif>
                {{ $item->cd_agendamento ?? '' }}</td>
            <td>Tonômetro de sopro</td>
            <td>{{ substr($item->horario, 0, 5) ?? '' }}</td>
            <td>{{ $item->od ?? '' }}</td>
            <td>{{ $item->oe ?? '' }}</td>
            <td>{{ $item->usuario->nm_usuario ?? '--' }}</td>
        </tr>
    @endforeach
    @if (count($retorno ?? []) > 0)
        </tbody>
        </table>
    @endif

@endif

@if ($bloco == 'autorrefracao')
    @if (count($retorno ?? []) > 0)
    @endif
    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="6"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }} </td>
                </tr>
                <tr>
                    <th>###</th>
                    <th>Esférico </th>
                    <th>Cilíndrico </th>
                    <th>Eixo </th>
                    <th>Adição </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->esferico_od ?? '' }}</td>
                    <td>{{ $item->cilindrico_od ?? '' }}</td>
                    <td>{{ $item->eixo_od ?? '' }}</td>
                    <td>{{ $item->adicao_od ?? '' }}</td>
                    <td>{{ $item->usuario->nm_usuario ?? '--' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->esferico_oe ?? '' }}</td>
                    <td>{{ $item->cilindrico_oe ?? '' }}</td>
                    <td>{{ $item->eixo_oe ?? '' }}</td>
                    <td>{{ $item->adicao_oe ?? '' }}</td>
                    <td>{{ $item->usuario->nm_usuario ?? '--' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'refracao')
    @if (count($retorno ?? []) > 0)
    @endif
    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="6"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }} </td>
                        &nbsp; &nbsp; &nbsp;
                </tr>
                <tr>
                    <th>###</th>
                    <th>Esférico </th>
                    <th>Cilíndrico </th>
                    <th>Eixo </th>
                    <th>DP </th>
                    <th>AV </th>
                    <th>Adição </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->esferico_od ?? '' }}</td>
                    <td>{{ $item->cilindrico_od ?? '' }}</td>
                    <td>{{ $item->eixo_od ?? '' }}</td>
                    <td>{{ $item->dp_od ?? '' }}</td>
                    <td>{{ $item->av_od ?? '' }}</td>
                    <td>{{ $item->adicao_od ?? '' }}</td>
                    <td>{{ $item->usuario->nm_usuario ?? '--' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->esferico_oe ?? '' }}</td>
                    <td>{{ $item->cilindrico_oe ?? '' }}</td>
                    <td>{{ $item->eixo_oe ?? '' }}</td>
                    <td>{{ $item->dp_oe ?? '' }}</td>
                    <td>{{ $item->av_oe ?? '' }}</td>
                    <td>{{ $item->adicao_oe ?? '' }}</td>
                    <td>{{ $item->usuario->nm_usuario ?? '--' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-biomicroscopia')

    @foreach ($retorno ?? [] as $item)
        @if ($item->sn_simplificado <> 'S')
            <table class="table table-striped" style="margin-bottom: 20px;">
                <thead>
                    <tr class="bg-light">
                        <td colspan="10"><b><i class="fa fa-calendar"></i> Data: </b>
                            {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                            &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                            </b>{{ $item->cd_agendamento ?? '' }}
                            &nbsp; &nbsp; <b><i class="fa fa-user"></i> Usuario:
                            </b>{{ $item->usuario->nm_usuario ?? '--' }}
                            &nbsp; &nbsp; <b><i class="fa fa-clock-o"></i> Cadastro:
                            </b>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '--' }}
                        </td>
                    </tr>
                    <tr>
                        <th>&nbsp;<br>Olho</th>
                        <th>Cílios<br>pálpebras </th>
                        <th>&nbsp;<br>Conjuntiva </th>
                        <th>&nbsp;<br>Córnea </th>
                        <th>Câmara<br>anterior </th>
                        <th>&nbsp;<br>Íris </th>
                        <th>&nbsp;<br>Pupila </th>
                        <th>Cristalino/Lente<br>Intraocular </th>
                        <th>Vítreo<br>anterior</th>
                        <th>Biomicroscopia<br>de fundo</th>
                    </tr>

                </thead>
                <tbody>
                    <tr>
                        <th> OD</th>
                        <td>{{ $item->cilios_od ?? '' }}</td>
                        <td>{{ $item->conjuntiva_od ?? '' }}</td>
                        <td>{{ $item->cornea_od ?? '' }}</td>
                        <td>{{ $item->camera_od ?? '' }}</td>
                        <td>{{ $item->iris_od ?? '' }}</td>
                        <td>{{ $item->pupila_od ?? '' }}</td>
                        <td>{{ $item->cristalino_od ?? '' }}</td>
                        <td>{{ $item->vitreo_od ?? '' }}</td>
                        <td>{{ $item->biomicroscopia_od ?? '' }}</td>
                    </tr>
                    <tr>
                        <th> OE</th>
                        <td>{{ $item->cilios_oe ?? '' }}</td>
                        <td>{{ $item->conjuntiva_oe ?? '' }}</td>
                        <td>{{ $item->cornea_oe ?? '' }}</td>
                        <td>{{ $item->camera_oe ?? '' }}</td>
                        <td>{{ $item->iris_oe ?? '' }}</td>
                        <td>{{ $item->pupila_oe ?? '' }}</td>
                        <td>{{ $item->cristalino_oe ?? '' }}</td>
                        <td>{{ $item->vitreo_oe ?? '' }}</td>
                        <td>{{ $item->biomicroscopia_oe ?? '' }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
        @if ($item->sn_simplificado == 'S')
            <table class="table table-striped" style="margin-bottom: 20px;">
                <thead>
                    <tr>
                        <td colspan="2">
                            <span class="label label-success">Simplificado</span>&nbsp; &nbsp;
                            <b><i class="fa fa-calendar"></i> Data Atendimento: </b>
                            {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                            &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                            </b>{{ $item->cd_agendamento ?? '' }}
                            &nbsp; &nbsp; <b><i class="fa fa-user"></i> Usuario:
                            </b>{{ $item->usuario->nm_usuario ?? '--' }}
                            &nbsp; &nbsp; <b><i class="fa fa-clock-o"></i> Cadastro:
                            </b>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '--' }}
                        </td>
                    </tr>
                    <tr>
                        <th> Olho Direito</th>
                        <th> Olho Esquerdo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $item->padrao_od ?? '' }}</td>
                        <td>{{ $item->padrao_oe ?? '' }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
    @endforeach

@endif

@if ($bloco == 'bloco-pressao-intraocular')
    @if (count($retorno ?? []) > 0)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <th>Data Atendimento </th>
                    <th>Atendimento </th>
                    <th>Aparelho </th>
                    <th>Horario </th>
                    <th>Olho Direito </th>
                    <th>Olho Esquerdo </th>
                    <th>Usuario </th>
                    <th>Cadastro </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($retorno ?? [] as $item)
                    <tr>
                        <th>{{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario )->format('d/m/Y') : '' }}</th>
                        <td>{{ $item->cd_agendamento ?? '' }}</td>
                        <td>{{ $item->aparelho->nm_aparelho ?? '--' }}</td>
                        <td>{{ substr($item->horario ?? '', 0, 5) ?? '' }}</td>
                        <td>{{ $item->od ?? '' }}</td>
                        <td>{{ $item->oe ?? '' }}</td>
                        <td>{{ $item->usuario->nm_usuario ?? '--' }}</td>
                        <td>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

@endif

@if ($bloco == 'bloco-curva-tensional')
    @if (count($retorno ?? []) > 0)
    @endif
    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="6"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }} </td>
                        &nbsp; &nbsp; &nbsp;<b><i class="fa fa-desktop"></i> Aparelho:
                        </b>{{ $item->aparelho->nm_aparelho ?? '--' }} </td>
                        &nbsp; &nbsp; &nbsp;
                </tr>
                <tr>
                    <th>horario</th>
                    <th>Olho Direito </th>
                    <th>Olho Esquerdo </th>
                    <th>Usuario </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($item->horas  ?? [] as $hora)
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $hora->horario ?? '' }}</td>
                    <td>{{ $hora->od ?? '' }}</td>
                    <td>{{ $hora->oe ?? '' }}</td>
                    <td>{{ $hora->usuario->nm_usuario ?? '--' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

@endif

@if ($bloco == 'bloco-mapeamento-retina')

    @foreach ($retorno ?? [] as $item)
        @if ($item->sn_simplificado <> 'S')
            <table class="table table-striped" style="margin-bottom: 20px;">
                <thead>
                    <tr class="bg-light">
                        <td colspan="10"><b><i class="fa fa-calendar"></i> Data: </b>
                            {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                            &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                            </b>{{ $item->cd_agendamento ?? '' }}
                            &nbsp; &nbsp; &nbsp; <b><i class="fa fa-user"></i> Usuario:
                            </b>{{ $item->usuario->nm_usuario ?? '--' }}
                            &nbsp; &nbsp; &nbsp; <b><i class="fa fa-clock-o"></i> Cadastro:
                            </b>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '--' }}
                        </td>
                    </tr>
                    <tr>
                        <th> Olho</th>
                        <th> Vítreo </th>
                        <th> Disco óptico </th>
                        <th> Escavação </th>
                        <th>Mácula </th>
                        <th>Vasos </th>
                        <th>Retina </th>
                        <th>Hipótese/Diagnóstico </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th> OD</th>
                        <td>{{ $item->vitreo_od ?? '' }}</td>
                        <td>{{ $item->disco_optico_od ?? '' }}</td>
                        <td>{{ $item->escavacao_od ?? '' }}</td>
                        <td>{{ $item->macula_od ?? '' }}</td>
                        <td>{{ $item->vasos_od ?? '' }}</td>
                        <td>{{ $item->retina_od ?? '' }}</td>
                        <td>{{ $item->hip_diag_od ?? '' }}</td>
                    </tr>
                    <tr>
                        <th> OE</th>
                        <td>{{ $item->vitreo_oe ?? '' }}</td>
                        <td>{{ $item->disco_optico_oe ?? '' }}</td>
                        <td>{{ $item->escavacao_oe ?? '' }}</td>
                        <td>{{ $item->macula_oe ?? '' }}</td>
                        <td>{{ $item->vasos_oe ?? '' }}</td>
                        <td>{{ $item->retina_oe ?? '' }}</td>
                        <td>{{ $item->hip_diag_oe ?? '' }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
        @if ($item->sn_simplificado == 'S')
            <table class="table table-striped" style="margin-bottom: 20px;">
                <thead>
                    <tr>
                        <td colspan="2">
                            <span class="label label-success">Simplificado</span>&nbsp; &nbsp;
                            <b><i class="fa fa-calendar"></i> Data Atendimento: </b>
                            {{   \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y')  }}
                            &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                            </b>{{ $item->cd_agendamento ?? '' }}
                            &nbsp; &nbsp; <b><i class="fa fa-user"></i> Usuario:
                            </b>{{ $item->usuario->nm_usuario ?? '--' }}
                            &nbsp; &nbsp; <b><i class="fa fa-clock-o"></i> Cadastro:
                            </b>{{   \Carbon\Carbon::parse($item->created_at)->format('d/m/Y')  }}
                        </td>
                    </tr>
                    <tr>
                        <th> Olho Direito</th>
                        <th> Olho Esquerdo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $item->od ?? '' }}</td>
                        <td>{{ $item->oe ?? '' }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
    @endforeach

@endif

@if ($bloco == 'descricao')

    @foreach ($retorno ?? [] as $item)

       <div class=" " style="background-color: #eee; padding: 15px; margin-bottom: 15px; border: 1px solid #dce1e4;">
            <b>Data:</b> {{ \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y H:i')   }}
            &nbsp;&nbsp; &bull; &nbsp;&nbsp;<b>Atendimento:</b> {{ $item->cd_agendamento ?? '' }}
           <br><b>Usuario:</b> {{ $item->usuario->nm_usuario ?? ' -- ' }}<br>
            <br><b>Conteúdo:</b> {!! nl2br(e($item->ds_exame)) !!}<br>
        </div>

    @endforeach

@endif

@if ($bloco == 'bloco-reflexos')

    @foreach ($retorno ?? [] as $item)
        <table class="table table-striped" style="margin-bottom: 20px;">
            <thead>
                <tr class="bg-light">
                    <td colspan="6"><b><i class="fa fa-calendar"></i> Data: </b>
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->agendamento->data_horario)->format('d/m/Y') : '' }}
                        &nbsp; &nbsp; &nbsp; <b><i class="fa fa-check"></i> Atendimento:
                        </b>{{ $item->cd_agendamento ?? '' }} </td>

                </tr>
                <tr>
                    <th>horario</th>
                    <th>Fotomotor direto </th>
                    <th>Consensual </th>
                    <th>DPAR </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Direito</th>
                    <td>{{ $item->fotomotor_direto_od ?? '' }}</td>
                    <td>{{ $item->consensual_od ?? '' }}</td>
                    <td>{{ $item->dpar_od ?? '' }}</td>
                </tr>
                <tr>
                    <th> <i class="fa fa-eye"></i> Olho Esquerdo</th>
                    <td>{{ $item->fotomotor_direto_oe ?? '' }}</td>
                    <td>{{ $item->consensual_oe ?? '' }}</td>
                    <td>{{ $item->dpar_oe ?? '' }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

@endif

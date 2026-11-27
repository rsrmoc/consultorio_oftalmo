@extends('rpclinica.layout.layout')

@section('content')
    <div id="main-wrapper">

        <style>
            ul>.active {
                border-top: 3px solid #8CDDCD;
            }

            ul>.active>a>i {
                color: #8CDDCD;
                margin-right: 10px;
                font-size: 15px;
            }

            .fa {
                margin-right: 7px;
            }

            .form-horizontal .control-label {
                padding-top: 0px;
                margin-bottom: 0;
            }

            .swal2-styled.swal2-confirm {
                border-radius: 0;
                font-size: 1.1em;
            }

            .swal2-styled.swal2-cancel {
                border-radius: 0;
                font-size: 1.1em;
            }

            .customClassName {
                z-index: 2147483647 !important; //max possible value for zindex
            }

            .cronometro-box {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                margin-top: 5px;
                padding: 3px 9px;
                min-height: 24px;
                border: 1px solid #d9efe9;
                border-radius: 999px;
                background-color: #f7fcfb;
                color: #2f6f67;
                font-size: 11px;
                font-weight: 600;
                line-height: 1;
                white-space: nowrap;
                vertical-align: middle;
            }

            .cronometro-box .cronometro-icone {
                color: #22baa0;
                margin-right: 0;
                font-size: 14px;
                align-self: center;
                line-height: 1;
            }

            .cronometro-box .cronometro-label {
                color: #6b8f89;
                font-size: 12px;
                letter-spacing: 0.5px;
                line-height: 1;
            }

            .cronometro-box .cronometro-tempo {
                color: #1f9381;
                font-family: 'Courier New', monospace;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: 0.7px;
                line-height: 1;
                display: inline-block;
            }

            @media (max-width: 767px) {
                .cronometro-box {
                    margin-top: 4px;
                    padding: 2px 8px;
                }

                .cronometro-box .cronometro-tempo {
                    font-size: 12px;
                }
            }


        </style>

        <div class="row">
            <div class="col-md-12">

                <div class="panel panel-white">


                    <div class="panel panel-white" style="margin-bottom: 10px;">
                        <div class="panel-body" style="padding: 5px;">

                            <div class="row" style="margin-top: 5px; padding-bottom: 5px; margin-left: 3px;">
                                <div class="col-sm-5 col-md-5 col-xs-12">
                                    <table>
                                        <tr>
                                            <td>
                                                <img class="img-circle avatar" id="fotodopaciente " data-toggle="modal"
                                                    data-target=".modal-info-pac"
                                                    src="{{ $agendamento->paciente->foto_url ? $agendamento->paciente->foto_url : asset('assets/images/avatarPaciente.png') }}"
                                                    width="60" height="60" style="margin-right: 8px;" alt="">
                                            </td>
                                            <td style="line-height: 1;">
                                                <div>
                                                    <b>
                                                        @if ($agendamento->paciente->vip == 'S')
                                                            <i class="fa fa-star" style="color: #f8ac59;   "></i>
                                                        @else
                                                            <i class="fa fa-star-o" style="    "></i>
                                                        @endif
                                                        {{ mb_convert_case($agendamento->paciente->nm_paciente, MB_CASE_TITLE, 'UTF-8') }}
                                                    </b>
                                                    <br>
                                                    <span aria-hidden="true" class="icon-calendar"
                                                        style="margin-right: 5px;"></span>
                                                    @php
                                                        $nasc = $agendamento->paciente->dt_nasc
                                                            ? date('d/m/Y', strtotime($agendamento->paciente->dt_nasc))
                                                            : ' Não Informado ';
                                                        $idade = $agendamento->paciente->dt_nasc
                                                            ? idadeAluno($agendamento->paciente->dt_nasc)
                                                            : ' -- ';
                                                    @endphp
                                                    {{ $nasc . ' [ ' . $idade . ' ] ' }}
                                                    <br>
                                                    <b>Mãe:
                                                    </b>{{ mb_convert_case($agendamento->paciente->nm_mae ? $agendamento->paciente->nm_mae : ' -- ', MB_CASE_TITLE, 'UTF-8') }}
                                                    <br>
                                                    <b>Pai:
                                                    </b>{{ mb_convert_case($agendamento->paciente->nm_pai ? $agendamento->paciente->nm_pai : ' -- ', MB_CASE_TITLE, 'UTF-8') }}
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="col-sm-4 col-md-4 col-xs-12" style="line-height: 1;">
                                    <b> Atendimento:</b>
                                    {{ mb_convert_case($agendamento->cd_agendamento, MB_CASE_TITLE, 'UTF-8') }} - ({{ mb_convert_case(formatDate($agendamento->dt_agenda), MB_CASE_TITLE, 'UTF-8') }})
                                    <br>
                                    <b> Profissional:</b>
                                    {{ mb_convert_case($agendamento->profissional->nm_profissional, MB_CASE_TITLE, 'UTF-8') }}
                                    <br>
                                    <b>Agenda:</b>
                                    {{ mb_convert_case($agendamento->agenda?->nm_agenda, MB_CASE_TITLE, 'UTF-8') }}
                                    <br>
                                    <b>Convênio:</b>
                                    {{ mb_convert_case($agendamento->convenio?->nm_convenio, MB_CASE_TITLE, 'UTF-8') }}
                                    <br>
                                </div>

                                <div class="col-sm-3 col-md-3 col-xs-12" style="line-height: 1;">
                                    <b>Situação:</b>
                                    {{ mb_convert_case($agendamento->tab_situacao?->nm_situacao, MB_CASE_TITLE, 'UTF-8') }}
                                    <br>
                                    <b>Inicio :</b>
                                    {{ mb_convert_case($agendamento->dt_inicio ? formatDateTime($agendamento->dt_inicio) : ' -- ', MB_CASE_TITLE, 'UTF-8') }}
                                    <br>
                                    <div class="cronometro-box">
                                        <i class="fa fa-clock-o cronometro-icone" aria-hidden="true"></i>
                                        <span class="cronometro-tempo" id="cronometroConsultaTempo">00:00:00</span>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="panel-body" style="padding-top: 0px;">

                            <div role="tabpanel">
                                <ul class="nav nav-tabs nav-justified no-print" role="tablist">

                                    <li role="presentation" class="active">
                                        <a href="#tabPaciente" role="tab" data-toggle="tab"> <i class="fa fa-user"></i>
                                            Dados do Paciente</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tabOftalmologia" role="tab" data-toggle="tab"><i
                                                class="fa fa-folder-open"></i>
                                            Prontuario Eletrônico</a>
                                    </li>
                                </ul>
                                <div class="tab-content">

                                    <div role="tabpanel" class="tab-pane fade in active" id="tabPaciente">
                                        @include('rpclinica.consultorio.paciente')
                                    </div>

                                    <div role="tabpanel" class="tab-pane fade " id="tabOftalmologia">
                                        <div class="row" x-data="appOftalmologia">

                                            @include('rpclinica.consultorio.oftalmo_v2.prontuario-eletronico-oftalmo')
 
                                        </div>
                                    </div>

                                </div>

                            </div>
  
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')

    <script>

        const dataAtendimento = @js($agendamento->dt_inicio);
        const idAgendamento = @js($agendamento->cd_agendamento);
        const dadosAgendamento = @js($agendamento->cd_agendamento);
        const viewHistoriaPregressa = @js(Auth::user()->sn_historia_pregressa);
        const viewAnamnese = @js(Auth::user()->sn_anamnese);
        const viewExameFisico = @js(Auth::user()->sn_exame_fisico);
        const viewHipoteseDiag = @js(Auth::user()->sn_hipotese_diag);
        const viewConduta= @js(Auth::user()->sn_conduta);
        const iaResumo = @js(Auth::user()->empresa->ia_resumo);
        const idFormulario = 'inicial';
        const modelosLaudos = @js($tabelas['modelos_laudos']);

        function parseDataAtendimento(dataString) {
            if (!dataString) {
                return null;
            }

            if (dataString.includes('/')) {
                const partes = dataString.split(' ');
                const data = (partes[0] || '').split('/');
                const hora = (partes[1] || '00:00:00').split(':');

                if (data.length === 3) {
                    return new Date(
                        Number(data[2]),
                        Number(data[1]) - 1,
                        Number(data[0]),
                        Number(hora[0] || 0),
                        Number(hora[1] || 0),
                        Number(hora[2] || 0)
                    );
                }
            }

            const normalizada = dataString.replace(' ', 'T');
            const data = new Date(normalizada);
            return Number.isNaN(data.getTime()) ? null : data;
        }

        function formatarCronometro(segundosTotais) {
            const horas = Math.floor(segundosTotais / 3600);
            const minutos = Math.floor((segundosTotais % 3600) / 60);
            const segundos = segundosTotais % 60;

            return [horas, minutos, segundos]
                .map((item) => String(item).padStart(2, '0'))
                .join(':');
        }

        function iniciarCronometroConsulta(dataInicioString) {
            const campoTempo = document.getElementById('cronometroConsultaTempo');

            if (!campoTempo) {
                return;
            }

            const dataInicio = parseDataAtendimento(dataInicioString);
            if (!dataInicio) {
                campoTempo.textContent = '00:00:00';
                return;
            }

            const atualizar = () => {
                const agora = new Date();
                const diferencaMs = agora.getTime() - dataInicio.getTime();
                const segundosTotais = Math.max(0, Math.floor(diferencaMs / 1000));
                campoTempo.textContent = formatarCronometro(segundosTotais);
            };

            atualizar();
            setInterval(atualizar, 1000);
        }



    </script>

  

    <script src="{{ asset('/js/rpclinica/consultorio-paciente.js') }}"></script>

  

    <script src="{{ asset('/js/rpclinica/prontuario-eletronico.js') }}?v={{ file_exists(public_path('js/rpclinica/prontuario-eletronico.js')) ? filemtime(public_path('js/rpclinica/prontuario-eletronico.js')) : time() }}"></script>

 

    <script src="{{ asset('/assets/plugins/jstree/jstree.min.js') }}"></script>
    <script src="{{ asset('/assets/js/pages/jstree.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
            $('select').select2();

            $('#modelo_id').on('select2:select select2:clear change', function(e) {
                try {
                    Alpine.$data(document.querySelector('[x-data="appOftalmologia"]')).selecionarModelo(this.value);
                } catch (err) {
                    console.error('selecionarModelo não pôde ser chamada:', err);
                }
            });

            iniciarCronometroConsulta(dataAtendimento);

        })
    </script>
@endsection

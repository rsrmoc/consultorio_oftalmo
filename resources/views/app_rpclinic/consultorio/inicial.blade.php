@extends('app_rpclinic.layout.layout')

@section('button_left')
    <div class="d-flex flex-column align-items-center justify-content-center pt-0 m-0">
        <div class="brand-logo mb-0">
            <a href="javascript:;" class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('assets/images/logo_menu.svg') }}" 
                     alt="Logo" 
                     style="height: 40px; width: auto;">
            </a>
        </div>
        <h6 class="mb-0 text-slate-500 text-[10px] font-bold uppercase tracking-widest mt-0 leading-none">Consultório</h6>
    </div>
@endsection




@section('content')
    <!--start to page content-->
    <div class="page-content px-2 pt-0" x-data="appConsulta" style="padding-top: 0px !important; margin-top: -30px !important;">




        <div id="dataAgendamento"></div>



        
        <div>
            <template x-if="agendamentos.length==0">
                <div class="mb-3">
                    <div class="d-flex justify-content-center align-items-center mt-3" >
                        <img src="{{ asset('app/assets/images/historico-medico.png') }}" style="max-width: 65%; opacity: 0.5; filter: grayscale(1);" class="img-fluid" alt="">
                    </div>
                </div>
            </template>
        </div>
 

        <!-- Loading -->
        <div x-show="loading" class="mb-3 text-center p-4">
            <div class="spinner-border text-teal-600" role="status"></div>
            <div class="text-teal-600 font-bold mt-2">Carregando agendamentos...</div>
        </div>


        <!-- Espaço entre calendário e cards -->
        <div style="height: 20px;"></div>

        <!-- Container responsivo: grid no desktop, coluna no mobile -->
        <div class="px-2 cards-container">
            <template x-for="(agendamento, index) in agendamentos" :key="index">
                <div class="card-wrapper">
                    <div class="card-patient" style="padding: 20px; border-radius: 20px; background: #fff; border: 1px solid #eef2f6; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        
                        <!-- Header: Initial + Name + Status -->
                        <div class="cp-header" style="display: flex; gap: 12px; align-items: center; margin-bottom: 15px;">
                            <!-- Avatar com Badge WhatsApp do Paciente -->
                            <div style="position: relative; min-width: 50px; width: 50px; height: 50px;">
                                <div style="width: 100%; height: 100%; background-color: #f2fcf9; color: #1e293b; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 600; border: 2px solid #e2e8f0;">
                                    <span x-text="agendamento.paciente?.nm_paciente ? agendamento.paciente?.nm_paciente.charAt(0) : '?'"></span>
                                </div>
                                <!-- WhatsApp Badge no Paciente -->
                                <template x-if="agendamento.paciente?.celular">
                                    <a x-bind:href="'https://wa.me/55' + (agendamento.paciente.celular.replace(/\D/g, ''))" 
                                       target="_blank"
                                       style="position: absolute; bottom: -2px; right: -2px; width: 22px; height: 22px; background-color: #25D366; border: 2px solid #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0 2px 4px rgba(0,0,0,0.15);">
                                        <i class="fa fa-whatsapp" style="font-size: 12px; color: #ffffff;"></i>
                                    </a>
                                </template>
                            </div>
                            <div style="flex: 1; overflow: hidden;">
                                     <span class="font-bold text-sm text-slate-800 leading-tight uppercase" x-text="agendamento.paciente.nm_paciente"></span>
                                     <br><span class="text-xs text-slate-500 font-normal" x-text="agendamento.paciente?.idade_paciente "></span>
                            </div>
                        </div>


                        <!-- Date & Time Separator -->
                        <div style="border-top: 1px solid #eef2f6; padding-top: 12px; margin-bottom: 15px;">
                            <span style="color: #0d9488; font-size: 14px; font-weight: 600;" 
                                  x-text="(agendamento.data_agenda ? formatDateLong(agendamento.data_agenda) : 'Data indefinida') + ' • ' + agendamento.hr_agenda"></span>
                        </div>

                        <!-- Doctor Section - Apenas info do médico -->
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px;">
                            <div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 0;">
                                <!-- Doctor Avatar -->
                                <div style="width: 48px; height: 48px; flex-shrink: 0;">
                                    <div style="width: 100%; height: 100%; border-radius: 50%; background-color: #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                        <i class="fa fa-user-md" style="font-size: 20px; color: #94a3b8;"></i>
                                    </div>
                                </div>
                                
                                <!-- Doctor Text -->
                                <div style="flex: 1; min-width: 0;">
                                    <h5 style="margin: 0; font-size: 14px; font-weight: 700; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" x-text="agendamento.profissional?.nm_profissional"></h5>
                                    <span style="display: block; font-size: 10px; font-weight: 700; color: #0d9488; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.5px;" 
                                          x-text=" agendamento.especialidade?.nm_especialidade ? agendamento.especialidade?.nm_especialidade : ' -- '"></span>
                                </div>
                            </div>

                            <!-- Botão Atendimento na lateral (com ícone de atender/play) -->
                            <a x-bind:href="routeConsultaBase.replace('/0', '/' + agendamento.cd_agendamento)" 
                               title="Atendimento"
                               style="width: 48px; height: 48px; background-color: #0d9488; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 18px; text-decoration: none; flex-shrink: 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                             <div class="space-y-3">
                                 

                                 <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                            <span class="text-teal-600 font-bold text-[10px] uppercase tracking-widest mb-0.5">Tipo de Atendimento</span>
                                            <span class="text-slate-700 font-semibold text-sm truncate" x-text="capitalizeFirstLetter(agendamento.tipo_atend.nm_tipo_atendimento)"></span>
                                    </div>
                                     <div class="flex flex-col">
                                         <span class="text-teal-600 font-bold text-[10px] uppercase tracking-widest mb-0.5">Especialidade</span>
                                         <span class="text-slate-700 font-semibold text-sm truncate" x-text="capitalizeFirstLetter(agendamento.especialidade.nm_especialidade)"></span>
                                     </div>
                                 </div>
                                 
                                 <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <span class="text-teal-600 font-bold text-[10px] uppercase tracking-widest mb-0.5">Convênio</span>
                                        <span class="text-slate-700 font-semibold text-sm truncate" x-text="capitalizeFirstLetter(agendamento.convenio.nm_convenio)"></span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-teal-600 font-bold text-[10px] uppercase tracking-widest mb-0.5">Telefone</span>
                                        <span class="text-slate-700 font-semibold text-sm" x-text="(agendamento.celular) ? agendamento.celular : ' -- '"></span>
                                    </div>
                                 </div>
 
                             </div>
                        <!-- Footer - Apenas botão de Tipo (ocupa toda largura) -->
                        <div style="display: flex; gap: 8px;">
                            <!-- Tipo Atendimento Button -->
                            <div style="flex: 1; background-color: #d1fae5; color: #115e59; border-radius: 9999px; display:flex; align-items:center; justify-content:center; padding: 10px 12px; height: 40px;">
                                 <span class="text-[12px] font-bold text-slate-700 text-center   tracking-wide whitespace-nowrap overflow-hidden text-ellipsis" x-bind:style="'color: ' + agendamento.tab_situacao.color" x-html="agendamento.tab_situacao.icone + '&nbsp;&nbsp;' + capitalizeFirstLetter(agendamento.situacao)"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
    <!--end to page content-->
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
             // Make function available to Alpine scope if needed, or just keep global
        });
        
        function formatDateLong(dateStr) {
            if (!dateStr) return '';
            // Handle YYYY-MM-DD
            let parts = dateStr.split('-');
            if(parts.length === 3) {
                 const months = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
                 const year = parts[0];
                 const monthIndex = parseInt(parts[1]) - 1;
                 const day = parts[2];
                 return `${day} de ${months[monthIndex]} de ${year}`;
            }
            
            // If coming as DD/MM/YYYY
            parts = dateStr.split('/');
            if(parts.length === 3) {
                 const months = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
                 const day = parts[0];
                 const monthIndex = parseInt(parts[1]) - 1;
                 const year = parts[2];
                 return `${day} de ${months[monthIndex]} de ${year}`;
            }
            
            return dateStr;
        }

        function capitalizeFirstLetter(string) {
            if (!string) return '';
            return string.charAt(0).toUpperCase() + string.slice(1).toLowerCase();
        }
    </script>
@endpush

@push('styles')
    <style>
        /* Ajuste do DatePicker para Fundo Branco e Texto Escuro */
        .datePickerAgendamento {
            width: 100% !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important; /* slate-200 */
            border-radius: 20px !important;
            padding: 5px 15px 15px 15px !important;
            color: #1e293b !important; /* slate-800 */
            font-family: inherit !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        
        .air-datepicker-nav {
            border-bottom: 1px solid #f1f5f9 !important;
            background: transparent !important;
            margin-bottom: 15px !important;
        }

        .air-datepicker-nav--title, .air-datepicker-nav--action {
            color: #334155 !important; /* slate-700 */
            font-weight: 800 !important;
        }
        
        .air-datepicker-nav--action:hover {
            background: #f8fafc !important;
        }

        .air-datepicker-body--day-name {
            color: #0d9488 !important; /* teal-600 */
            font-weight: 800 !important;
            text-transform: uppercase !important;
            font-size: 0.8rem !important;
        }

        .air-datepicker-body--cells.-days- {
            grid-template-columns: repeat(7, 1fr) !important;
            row-gap: 8px !important; /* Increase vertical spacing */
        }

        .air-datepicker-cell {
            color: #64748b !important; /* slate-500 */
            font-size: 0.9rem !important; /* Slightly smaller for mobile */
            height: 40px !important;
            width: 40px !important;
            margin: 2px auto !important;
            border-radius: 50% !important;
            font-weight: 600 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: none !important; /* Remove delay for instant feel */
        }

        .air-datepicker-cell.-current- {
            color: #0d9488 !important;
            font-weight: 900 !important;
            background: #f0fdfa !important; 
            border: 1px solid #0d9488 !important;
        }

        .air-datepicker-cell.-selected-, 
        .air-datepicker-cell.-selected-.-current-,
        .air-datepicker-cell.-selected-.-focus-,
        .air-datepicker-cell.-selected-.-active- {
            background: #0d9488 !important; /* Force teal-600 */
            color: #ffffff !important;
            font-weight: bold !important;
            border: none !important;
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.4) !important;
        }

        /* Prevent any other color from overriding selected state */
        .air-datepicker-cell.-selected-:hover,
        .air-datepicker-cell.-selected-:active,
        .air-datepicker-cell.-selected-.-focus- {
            background: #0d9488 !important;
            color: #ffffff !important;
        }

        /* Focus state for non-selected cells - REMOVED BACKGROUND */
        .air-datepicker-cell.-focus-:not(.-selected-) {
            background: transparent !important;
            color: #0d9488 !important;
        }

        /* Clear backgrounds for non-selected cells */
        .air-datepicker-cell:not(.-selected-):hover,
        .air-datepicker-cell:not(.-selected-):active,
        .air-datepicker-cell:not(.-selected-).-focus- {
            background: transparent !important;
            color: #0d9488 !important;
        }

        /* Ensure selected cell remains teal instantly */
        .air-datepicker-cell.-selected-,
        .air-datepicker-cell.-selected-:hover,
        .air-datepicker-cell.-selected-:active,
        .air-datepicker-cell.-selected-.-focus- {
            background: #0d9488 !important;
            color: #ffffff !important;
        }
        
        .air-datepicker-cell.-other-month- {
            color: #cbd5e1 !important; /* slate-300 */
        }

        /* Ajuste para colar no topo */
        #dataAgendamento {
            margin-top: -10px !important;
        }

        /* Ponto indicador de evento - Ajustado para ser maior e verde */
        .has-event-dot {
            position: relative;
        }
        .has-event-dot::after {
            content: '' !important;
            position: absolute !important;
            bottom: 6px !important; /* Moved slightly up */
            left: 50% !important;
            transform: translateX(-50%) !important;
            width: 6px !important;
            height: 6px !important;
            background-color: #10b981 !important; /* Verde Emerald */
            border-radius: 50% !important;
            display: block !important;
        }
        
        .air-datepicker-cell.-selected-.has-event-dot::after {
            background-color: #ffffff !important;
        }

        /* Cards em coluna única ocupando toda a largura - igual à aba Agenda */
        .cards-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
        }

        .card-wrapper {
            width: 100%;
        }

        /* Remover margin-bottom inline do card, usar gap do container */
        .card-wrapper .card-patient {
            margin-bottom: 0;
        }
    </style>
@endpush

@push('scripts')
    <script>
        const cdProfissional = {{ $cd_profissional ?? auth()->guard('rpclinica')->user()->cd_profissional ?? 'null' }};
        const routeAgendamentos = @js(route('app.api.agendamentos'));
        const routeAgendamentosDatas = @js(route('app.api.agendamentos-datas'));
        const routeConsultaBase = @js(route('app.consultorio.consulta', ['idAgendamento' => 0]));
    </script>
    <script src="{{ asset('js/app_rpclinica/consulta-list.js') }}"></script>
@endpush

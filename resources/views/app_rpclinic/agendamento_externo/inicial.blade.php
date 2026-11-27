@extends('app_rpclinic.layout.layout_externo')

@section('button_left')
    <div class="d-flex flex-column align-items-center justify-content-center pt-0 m-0">
        <div class="brand-logo mb-0">
            <a href="javascript:;" class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('assets/images/logo_menu.svg') }}" alt="Logo" style="height: 40px; width: auto;">
            </a>
        </div>
        <h6 class="mb-0 text-slate-500 text-[10px] font-bold uppercase tracking-widest mt-0 leading-none">Agendamento -
            Externo</h6>
    </div>
@endsection

@section('content')
    <!--start to page content-->
    <div class="page-content px-2 pt-0" x-data="appAgendamento"
        style="padding-top: 0px !important; margin-top: -30px !important;">

        <div class="px-2 pt-0 pb-20 min-h-screen"
            style="overflow-x: hidden; margin-top: -30px !important;">

            <form  id="formCad"  x-on:submit.prevent="storeCadastro" class="row g-3  ">

                <div class="col-12">
                    <div class="form-floating">
                        <select class="form-select rounded-3 border-0 shadow-sm" placeholder="Agenda"
                            name="agenda" id="idAgenda" required>
                            <option value="">...</option>
                            @foreach ($agendas as $agenda)
                                <option value="{{ $agenda->cd_agenda }}">{{ $agenda->nm_agenda }}</option>
                            @endforeach
                        </select>
                        <label>Profissional <span class="text-danger">*</span></label>
                    </div>
                </div>

                <div id="dataAgendamento"></div>

                <div class="col-7">
                    <div class="form-floating">
                        <input type="date"
                               class="form-control rounded-3 border-0 shadow-sm"
                               x-model="dt_agendamento" readonly
                            placeholder="Data" name="data" required />
                        <label for="nasc">Data <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-floating">
                        <select class="form-select rounded-3 border-0 shadow-sm" placeholder="Hora" name="hora" required >
                            <option value=""></option>
                            <template x-for="horario in getHorarios" :key="horario.cd_agenda_escala_horario ?? horario.cd_horario">
                                <option :value="horario.cd_agenda_escala_horario" x-text="horario.cd_horario"></option>
                            </template>
                        </select>
                        <label>Hora <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <select class="form-select rounded-3 border-0 shadow-sm" id="idConvenio"  name="convenio" required> >
                            <option value="">...</option>
                            @foreach ($convenios as $convenio)
                                <option value="{{ $convenio->cd_convenio }}" data-tipo="{{ $convenio->tp_convenio }}">{{ $convenio->nm_convenio }}</option>
                            @endforeach
                        </select>
                        <label>Convênio <span class="text-danger">*</span></label>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-floating">
                        <input type="text" class="form-control rounded-3 border-0 shadow-sm" name="nome"
                            placeholder="Nome do Paciente" required   />
                        <label for="nome">Nome do Paciente <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating">
                        <input type="date" class="form-control rounded-3 border-0 shadow-sm" name="dt_nasc"
                            placeholder="Data Nascimento" required  />
                        <label for="nasc">Data Nascimento <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-floating">
                        <input type="text" class="form-control rounded-3 border-0 shadow-sm" name="cpf"
                            placeholder="CPF" x-mask="999.999.999-99" inputmode="numeric"    />
                        <label for="cpf">CPF</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input type="tel" class="form-control rounded-3 border-0 shadow-sm" name="celular"
                            placeholder="Celular" x-mask="(99) 99999-9999" inputmode="numeric" required  />
                        <label for="cpf">Celular para Retorno <span class="text-danger">*</span></label>
                    </div>
                </div>


                <div class="col-12" x-show="tipoConvenio === 'CO'" x-cloak>
                    <label class="text-xs font-semibold text-slate-500   tracking-widest mb-1 ps-1"
                        for="foto_carteira">Foto da Carteira do Convênio</label>
                    <label for="foto_carteira"
                        class="d-flex align-items-center gap-3 rounded-3 shadow-sm px-3 py-3 w-100"
                        style="background:#f8fafc; border: 1.5px dashed #0d9488; cursor:pointer; min-height:56px;">
                        <span class="d-flex align-items-center justify-content-center rounded-circle"
                            style="width:36px;height:36px;background:#e6f7f5;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#0d9488" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                            </svg>
                        </span>
                        <span id="foto_carteira_label" class="text-slate-500 text-sm flex-grow-1">
                            Toque para escolher uma imagem
                        </span>
                        <input type="file" id="foto_carteira" accept="image/*" x-bind:required="tipoConvenio === 'CO'" x-bind:disabled="tipoConvenio !== 'CO'" class="d-none" name="foto_carteira"
                            onchange="document.getElementById('foto_carteira_label').textContent = this.files[0] ? this.files[0].name : 'Toque para escolher uma imagem'" />
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-3 text-white shadow-sm mt-4"
                    style="height: 55px; font-weight: 600; font-size: 16px; background-color: #0d9488; border-color: #0d9488;"
                    x-bind:disabled="loading">
                    <template x-if="loading">
                        <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                    </template>
                    <span>Salvar</span>
                </button>
            </form><!--end form-->
        </div>

        <!-- Loading -->
        <div x-show="loading" class="mb-3 text-center p-4">
            <div class="spinner-border text-teal-600" role="status"></div>
            <div class="text-teal-600 font-bold mt-2">Carregando agendamentos...</div>
        </div>



    </div>
    <!--end to page content-->
@endsection

@push('styles')
    <style>
        /* Ajuste do DatePicker para Fundo Branco e Texto Escuro */
        .datePickerAgendamento {
            width: 100% !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            /* slate-200 */
            border-radius: 20px !important;
            padding: 15px !important;
            color: #1e293b !important;
            /* slate-800 */
            font-family: inherit !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .air-datepicker-nav {
            border-bottom: 1px solid #f1f5f9 !important;
            background: transparent !important;
            margin-bottom: 15px !important;
        }

        .air-datepicker-nav--title,
        .air-datepicker-nav--action {
            color: #334155 !important;
            /* slate-700 */
            font-weight: 800 !important;
        }

        .air-datepicker-nav--action:hover {
            background: #f8fafc !important;
        }

        .air-datepicker-body--day-name {
            color: #0d9488 !important;
            /* teal-600 */
            font-weight: 800 !important;
            text-transform: uppercase !important;
            font-size: 0.8rem !important;
        }

        .air-datepicker-body--cells.-days- {
            grid-template-columns: repeat(7, 1fr) !important;
            row-gap: 8px !important;
            /* Increase vertical spacing */
        }

        .air-datepicker-cell {
            color: #64748b !important;
            /* slate-500 */
            font-size: 0.9rem !important;
            /* Slightly smaller for mobile */
            height: 40px !important;
            width: 40px !important;
            margin: 2px auto !important;
            border-radius: 50% !important;
            font-weight: 600 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: none !important;
            /* Remove delay for instant feel */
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
            background: #0d9488 !important;
            /* Force teal-600 */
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
            color: #cbd5e1 !important;
            /* slate-300 */
        }

        /* Ponto indicador de evento - Ajustado para ser maior e verde */
        .has-event-dot {
            position: relative;
        }

        .has-event-dot::after {
            content: '' !important;
            position: absolute !important;
            bottom: 6px !important;
            /* Moved slightly up */
            left: 50% !important;
            transform: translateX(-50%) !important;
            width: 6px !important;
            height: 6px !important;
            background-color: #10b981 !important;
            /* Verde Emerald */
            border-radius: 50% !important;
            display: block !important;
        }

        .air-datepicker-cell.-selected-.has-event-dot::after {
            background-color: #ffffff !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        const cdProfissional = 49;
        const routeAgendamentos = @js(route('app.agendamento.externo.horarios'));
        const routeAgendamentosDatas = @js(route('app.agendamento.externo.datas'));
    </script>
    <script src="{{ asset('/js/app_rpclinica/agendamento_externo.js') }}"></script>
@endpush

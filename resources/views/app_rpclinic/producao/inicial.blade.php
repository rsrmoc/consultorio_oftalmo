@extends('app_rpclinic.layout.layout')

@section('button_left')
<div class="d-flex flex-column align-items-center justify-content-center pt-0 m-0">
    <div class="brand-logo mb-0">
        <a href="javascript:;" class="d-flex justify-content-center align-items-center">
            <img src="{{ asset('assets/images/logo_menu.svg') }}" alt="Logo" style="height: 40px; width: auto;">
        </a>
    </div>
    <h6 class="mb-0 text-slate-500 text-[10px] font-bold uppercase tracking-widest mt-0 leading-none">Produção</h6>
</div>
@endsection

@section('content')
<!--start to page content-->
<div class="page-content" x-data="appProducao" style="padding-top: 0px !important; margin-top: -30px !important;">
    <div class="card-body">
        <form x-on:submit.prevent="saveProfile" class="row g-3 needs-validation" id="formProfile">
            @csrf

            <div id="dataAgendamento"></div>

            <div class="py-2"></div>

            <!-- Loading -->
            <div x-show="loading" class="mb-3 text-center p-4">
                <div class="spinner-border text-teal-600" role="status"></div>
                <div class="text-teal-600 font-bold mt-2">Carregando Produção...</div>
            </div>


            <div>
                <template x-if="producoes.length==0">
                    <div class="mb-3">
                        <div class="d-flex justify-content-center align-items-center mt-3">
                            <img src="{{ asset('app/assets/images/producao.png') }}" style="max-width: 65%; opacity: 0.5; filter: grayscale(1);" class="img-fluid" alt="">
                        </div>
                    </div>
                </template>
            </div>

            <template x-for="producao, index in producoes" x-bind:key="index">

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 mb-3 p-2 transition-all duration-300 hover:shadow-md hover:border-teal-200">
                    <div class="flex flex-row gap-3">
                        <div class="flex-grow">

                            <!-- Header do Repasse -->
                            <div class="flex items-center gap-3 mb-1 border-b border-slate-50 pb-2">
                                <div class="w-9 h-9 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center font-bold text-sm border border-teal-100">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <span class="font-bold text-sm text-slate-800 leading-tight uppercase" x-text="'Repasse #' + producao.cd_repasse"></span>
                            </div>


                            <div class="space-y-2">
                                <!-- Competência -->
                                <div class="flex flex-col">
                                    <span class="text-teal-600 font-bold text-[10px] uppercase tracking-widest mb-0.5">Competência</span>
                                    <span class="text-slate-700 font-bold text-sm" x-text="producao.data"></span>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Profissional</span>
                                        <span class="text-slate-700 font-semibold text-xs truncate" x-text="producao.profissional?.nm_profissional ? capitalizeFirstLetter(producao.profissional.nm_profissional) : '--'"></span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Valor</span>
                                        <span class="text-slate-700 font-semibold text-xs" x-text="'R$ ' + (producao.vl_repasse ? parseFloat(producao.vl_repasse).toFixed(2).replace('.', ',') : '0,00')"></span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Qtd. Escalas</span>
                                        <span class="text-slate-700 font-semibold text-xs" x-text="producao.qtde_escalas || '0'"></span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Qtd. Pacientes</span>
                                        <span class="text-slate-700 font-semibold text-xs" x-text="producao.qtde_pacientes || '0'"></span>
                                    </div>
                                </div>
                            </div>


                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex flex-col">
                                    <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Cadastrado em</span>
                                    <span class="text-slate-700 font-semibold text-xs truncate" x-text="producao.data_cadastro || '--'"></span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-teal-600 font-bold text-[10px] uppercase tracking-widest mb-0.5 flex items-center gap-1">
                                        <i class="bi bi-circle-fill text-teal-600 text-[6px]"></i>
                                        Situação
                                    </span>
                                    <span class="font-bold text-xs truncate flex items-center gap-1" :style="capitalizeFirstLetter(producao.situacao) === 'Aberta' ? 'color: #F19958;' : capitalizeFirstLetter(producao.situacao) === 'Fechada' ? 'color: #12AFCB;' : capitalizeFirstLetter(producao.situacao) === 'Paga' ? 'color: #2ecc71;' : 'color: #0d9488;'">
                                        <template x-if="capitalizeFirstLetter(producao.situacao) === 'Aberta'">
                                            <i class="bi bi-folder2-open text-[12px]" style="color: #F19958;"></i>
                                        </template>
                                        <template x-if="capitalizeFirstLetter(producao.situacao) === 'Fechada'">
                                            <i class="bi bi-lock text-[12px]" style="color: #12AFCB;"></i>
                                        </template>
                                        <template x-if="capitalizeFirstLetter(producao.situacao) === 'Paga'">
                                            <i class="bi bi-cash-coin text-[12px]" style="color: #2ecc71;"></i>
                                        </template>
                                        <span x-text="capitalizeFirstLetter(producao.situacao)"></span>
                                    </span>
                                </div>
                            </div>

                            <template x-if="producao.data_previsao || producao.data_pagamento">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col" x-show="producao.data_previsao">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Previsão Pagamento</span>
                                        <span class="text-slate-700 font-semibold text-xs truncate" x-text="producao.data_previsao || '--'"></span>
                                    </div>
                                    <div class="flex flex-col" x-show="producao.data_pagamento">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Pagamento</span>
                                        <span class="text-slate-700 font-semibold text-xs truncate" x-text="producao.data_pagamento || '--'"></span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="producao.app_confirmacao_user || producao.app_confirmacao_dt">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col" x-show="producao.app_confirmacao_user">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Usuario Confirmação (App)</span>
                                        <span class="text-slate-700 font-semibold text-xs truncate" x-text="producao.usuario_app?.email || '--'"></span>
                                    </div>
                                    <div class="flex flex-col" x-show="producao.app_confirmacao_dt">
                                        <span class="text-teal-600 font-bold text-[10px] tracking-widest mb-0.5">Data</span>
                                        <span class="text-slate-700 font-semibold text-xs truncate" x-text="producao.data_confirmacao || '--'"></span>
                                    </div>
                                </div>
                            </template>

                            <div class="mt-0 flex flex-wrap gap-2 pt-3 border-t border-slate-50 justify-center">
                                <!-- Ações -->
                                <a :href="'{{ route('app.prod.med.doc', '') }}/' + producao.cd_repasse" target="_blank" class="px-3 py-2 rounded-xl flex items-center justify-center bg-teal-50 border border-teal-200 hover:bg-teal-100 transition-colors">
                                    <i class="bi bi-file-earmark-pdf text-teal-600 text-[14px]"></i>
                                    <span class="text-[11px] font-bold text-teal-600 m-1">Ver Detalhes</span>
                                </a>
                                <template x-if="capitalizeFirstLetter(producao.situacao) === 'Aberta'">
                                    <button @click="showConfirmModal = true; repasseToConfirm = producao.cd_repasse" class="px-3 py-2 rounded-xl flex items-center justify-center bg-green-50 border border-green-200 hover:bg-green-100 transition-colors cursor-pointer">
                                        <i class="bi bi-check-circle text-green-600 text-[14px]"></i>
                                        <span class="text-[11px] font-bold text-green-600 m-1">Confirmar Repasse</span>
                                    </button>
                                </template>
                            </div>

                        </div>
                    </div>
                </div>

            </template>


        </form>

        <!-- Modal de Confirmação -->
        <div x-show="showConfirmModal" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                        <i class="bi bi-question-circle text-yellow-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Confirmar Repasse</h3>
                </div>
                <p class="text-slate-600 mb-6">Deseja realmente confirmar este repasse?</p>
                <div class="flex gap-3 justify-end">
                    <button @click="showConfirmModal = false"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition-colors font-semibold flex items-center gap-2">
                        <i class="bi bi-x-circle text-[16px]"></i>
                        Cancelar
                    </button>
                    <button @click="executarConfirmacao()"
                        class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition-colors font-semibold !opacity-100 flex items-center gap-2">
                        <i class="bi bi-check-circle text-[16px]"></i>
                        Confirmar
                    </button>
                </div>
            </div>
        </div>

    </div>



</div>
<!--end to page content-->
@endsection

@push('styles')
<style>
    /* Estilo do Modal de Confirmação */
    button[class*="bg-green-600"] {
        background-color: #0d9488 !important;
        color: #ffffff !important;
        opacity: 1 !important;
    }

    button[class*="bg-green-600"]:hover {
        background-color: #0f766e !important;
    }

    .datePickerAgendamento {
        width: 100% !important;
        background: #ffffff !important;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1) !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 20px !important;
        padding: 15px !important;
        color: #0f172a !important;
        font-family: inherit !important;
    }

    .air-datepicker-nav {
        border-bottom: 1px solid rgba(15, 23, 42, 0.1) !important;
        background: transparent !important;
        margin-bottom: 15px !important;
    }

    .air-datepicker-nav--title,
    .air-datepicker-nav--action {
        color: #0f172a !important;
        /* Dark text */
        font-weight: 800 !important;
        font-size: 1.1rem !important;
    }

    .air-datepicker-nav--action:hover {
        background: rgba(15, 23, 42, 0.05) !important;
    }

    .air-datepicker-body--day-name {
        color: #0f766e !important;
        /* teal-700 - Much Darker for contrast */
        font-weight: 800 !important;
        text-transform: uppercase !important;
        font-size: 0.9rem !important;
    }

    .air-datepicker-cell {
        color: #64748b !important;
        /* slate-500 */
        font-size: 0.9rem !important;
        height: 40px !important;
        width: 40px !important;
        margin: 2px auto !important;
        border-radius: 50% !important;
        font-weight: 600 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: none !important;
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
        color: #ffffff !important;
        font-weight: bold !important;
        border: none !important;
        box-shadow: 0 4px 10px rgba(13, 148, 136, 0.4) !important;
    }

    /* Prevent hover from overriding selected state */
    .air-datepicker-cell.-selected-:hover,
    .air-datepicker-cell.-selected-:active,
    .air-datepicker-cell.-selected-.-focus- {
        background: #0d9488 !important;
        color: #ffffff !important;
    }

    /* Clear backgrounds for non-selected cells */
    .air-datepicker-cell:not(.-selected-):hover,
    .air-datepicker-cell:not(.-selected-):active,
    .air-datepicker-cell:not(.-selected-).-focus- {
        background: transparent !important;
        color: #0d9488 !important;
    }

    .air-datepicker-cell.-other-month- {
        color: #cbd5e1 !important;
    }

    /* Marcador de evento (Ponto) */
    .has-event-dot {
        position: relative !important;
    }

    .has-event-dot::after {
        content: '' !important;
        position: absolute !important;
        bottom: 6px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        width: 5px !important;
        height: 5px !important;
        background-color: #2dd4bf !important;
        /* teal dot */
        border-radius: 50% !important;
        box-shadow: 0 0 8px #2dd4bf !important;
    }

    .air-datepicker-cell.-selected-.has-event-dot::after {
        background-color: #0f172a !important;
        /* Dark dot if cell is teal */
        box-shadow: none !important;
    }

</style>
@endpush

@push('scripts')
<script>
    const cdProfissional = {{ auth()->guard('rpclinica')->user()->cd_profissional ?? 'null' }};
    const routeProducoes = '/app_rpclinic/api/producoes';
    const routeRepasseConfirmar = '/app_rpclinic/api/repasse/confirmar';
</script>
<script src="{{ asset('/js/app_rpclinica/producao_medica.js') }}"></script>
@endpush

import AirDatepicker from 'air-datepicker';
import LocalePTBR from 'air-datepicker/locale/pt-BR';
import 'air-datepicker/air-datepicker.css';
import moment from 'moment';

Alpine.data('appAgendamento', () => ({
    loading: false,
    agendamentos: [],
    datesWithEvents: [],
    isRefreshingViewDate: false,
    currentViewMonth: null,
    currentViewYear: null,
    idAgenda: null,
    datesRequestId: 0,
    horariosRequestId: 0,
    dt_agendamento: null,
    getHorarios: [],
    idConvenio: null,
    tipoConvenio: null,

    init() {

        $(document)
            .off('change.agendaExterno select2:select.agendaExterno', '#formCad #idAgenda')
            .on('change.agendaExterno select2:select.agendaExterno', '#formCad #idAgenda', (evt) => {
                const idAgenda = evt?.params?.data?.id ?? $(evt.currentTarget).val();
                this.idAgenda = idAgenda;
                this.getDatesWithEvents(this.currentViewMonth, this.currentViewYear);
            });

        $(document)
            .off('change.agendaExterno select2:select.agendaExterno', '#formCad #idConvenio')
            .on('change.agendaExterno select2:select.agendaExterno', '#formCad #idConvenio', (evt) => {
                const $select = $(evt.currentTarget);
                const selectedOption = $select.find('option:selected');

                this.idConvenio = evt?.params?.data?.id ?? $select.val() ?? null;
                this.tipoConvenio = selectedOption.data('tipo') ?? null;
                console.log('Convenio changed:', this.idConvenio, 'Tipo:', this.tipoConvenio);
            });

        const $convenioInicial = $('#formCad #idConvenio');
        if ($convenioInicial.length) {
            const selectedOption = $convenioInicial.find('option:selected');
            this.idConvenio = $convenioInicial.val() ?? null;
            this.tipoConvenio = selectedOption.data('tipo') ?? null;
        }



        this.currentViewMonth = new Date().getMonth() + 1;
        this.currentViewYear = new Date().getFullYear();
        this.getDatesWithEvents(this.currentViewMonth, this.currentViewYear);

        this.datepicker = new AirDatepicker('#dataAgendamento', {
            classes: 'datePickerAgendamento',
            locale: LocalePTBR,
            selectedDates: [new Date()],
            dateFormat: 'yyyy-MM-dd',

            onSelect: ({ formattedDate }) => {
                console.log('Selected date:', formattedDate);
                if (!formattedDate) return;
                this.dt_agendamento = formattedDate;
                this.getAgendamentos(formattedDate);
            },

            onRenderCell: ({ date, cellType }) => {
                if (cellType === 'day') {
                    const formattedCellDate = moment(date).format('YYYY-MM-DD');
                    const hasEvent = Array.isArray(this.datesWithEvents)
                        ? this.datesWithEvents.includes(formattedCellDate)
                        : false;

                    if (hasEvent) {
                        return {
                            classes: 'has-event-dot'
                        };
                    }

                }
            },

            onChangeViewDate: ({ month, year }) => {
                if (this.isRefreshingViewDate) return;
                this.currentViewMonth = month + 1;
                this.currentViewYear = year;
                this.getDatesWithEvents(this.currentViewMonth, this.currentViewYear);
            }

        });

        let dt = new Date();
        let formattedDate = `${dt.getFullYear()}-${(dt.getMonth() + 1).toString().padStart(2, 0)}-${dt.getDate().toString().padStart(2, 0)}`;
        this.getAgendamentos(formattedDate);
        this.dt_agendamento = formattedDate;

    },

    getDatesWithEvents(month, year) {
        console.log('View changed to month:', month, 'year:', year);
        const requestId = ++this.datesRequestId;

        axios.post(routeAgendamentosDatas, {
            cd_agenda: this.idAgenda,
            month: month,
            year: year
        })
            .then((res) => {
               // Ignore stale responses from previous months to avoid calendar jumps.
               if (requestId !== this.datesRequestId) return;

               this.datesWithEvents = Array.isArray(res?.data?.dates)
                    ? res.data.dates
                        .filter((date) => !!date)
                        .map((date) => moment(date).format('YYYY-MM-DD'))
                    : [];

               if (this.datepicker && this.currentViewMonth === month && this.currentViewYear === year) {
                    this.syncVisibleEventDots();
               }
            });
    },

    syncVisibleEventDots() {
        if (!this.datepicker?.$datepicker) return;

        const eventDates = new Set(this.datesWithEvents);
        const dayCells = this.datepicker.$datepicker.querySelectorAll('.air-datepicker-cell.-day-');

        dayCells.forEach((cell) => {
            const isoDate = cell.getAttribute('data-iso-date');
            const hasEvent = !!isoDate && eventDates.has(isoDate);

            cell.classList.toggle('has-event-dot', hasEvent);
        });
    },

    getAgendamentos(date) {
        this.loading = true;
        const requestId = ++this.horariosRequestId;
        this.getHorarios = [];

        axios.post(routeAgendamentos, {
            cd_agenda: this.idAgenda,
            dti: date,
            dtf: date
        })
            .then((res) => {
                if (requestId !== this.horariosRequestId) return;

                const horarios = Array.isArray(res?.data?.agendamentos?.horarios)
                    ? res.data.agendamentos.horarios.filter((horario) => !!horario)
                    : [];

                this.getHorarios = horarios.map((horario) => ({ ...horario }));
            })
            .catch((err) => parseErrorsAPI(err))
            .finally(() => this.loading = false);
    },

    resetCadastroForm() {
        const form = document.getElementById('formCad');
        const today = moment().format('YYYY-MM-DD');
        const fotoCarteiraLabel = document.getElementById('foto_carteira_label');

        form?.reset();

        this.idAgenda = null;
        this.idConvenio = null;
        this.tipoConvenio = null;
        this.getHorarios = [];
        this.dt_agendamento = today;

        if (this.datepicker) {
            this.datepicker.selectDate(today);
            this.datepicker.setViewDate(new Date(today));
        }

        $('#formCad #idAgenda').val(null).trigger('change');
        $('#formCad #idConvenio').val(null).trigger('change');

        if (fotoCarteiraLabel) {
            fotoCarteiraLabel.textContent = 'Toque para escolher uma imagem';
        }

        this.getAgendamentos(today);
    },

    storeCadastro() {
        const form = document.getElementById('formCad');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        formData.append('dt_agendamento', this.dt_agendamento);

        this.loading = true;

        axios.post('/app_rpclinic/agendamento-externo-store', formData)
            .then((res) => {

                toastr.success('Agendamento criado com sucesso!');
                this.resetCadastroForm();
            })
            .catch((err) => parseErrorsAPI(err))
            .finally(() => this.loading = false);
    },

    formatDate(date) {
        return moment(date).lang('pt-BR').format('LLL');
    }
}));





import AirDatepicker from 'air-datepicker';
import LocalePTBR from 'air-datepicker/locale/pt-BR';
import 'air-datepicker/air-datepicker.css';
import moment from 'moment';

Alpine.data('appAgendamento', () => ({
    loading: false,
    agendamentos: [],
    datesWithEvents: [],
    datesCache: {}, // Cache de datas por mês/ano
    eventDatesSet: new Set(),
    showConfirmModal: false,
    escalaToConfirm: null,

    capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.substring(1);
    },

    normalizeEventDate(value) {
        if (!value) return null;

        const parsed = moment(value, [
            'YYYY-MM-DD',
            'YYYY-MM-DD HH:mm:ss',
            moment.ISO_8601
        ], true);

        if (parsed.isValid()) {
            return parsed.format('YYYY-MM-DD');
        }

        return typeof value === 'string' ? value.substring(0, 10) : null;
    },

    refreshEventDatesSet() {
        const allDates = Object.values(this.datesCache).flat();
        this.eventDatesSet = new Set(allDates);
    },

    applyEventDotsToVisibleCells() {
        if (!this.datepicker || !this.datepicker.$datepicker) return;

        const visibleCells = this.datepicker.$datepicker.querySelectorAll('.air-datepicker-cell.-day-');

        visibleCells.forEach((cell) => {
            const year = cell.getAttribute('data-year');
            const month = cell.getAttribute('data-month');
            const day = cell.getAttribute('data-date');

            if (!year || month === null || !day) return;

            const formattedCellDate = `${year}-${(parseInt(month, 10) + 1).toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
            const hasEvent = this.eventDatesSet.has(formattedCellDate);

            cell.classList.toggle('has-event-dot', hasEvent);
        });
    },

    classLabelSituacao: {
        livre: 'label-success',
        agendado: 'label-primary',
        confirmado: 'label-info',
        atendido: 'label-warning',
        bloqueado: 'label-danger',
        cancelado: 'label-danger',
        aguardando: 'label-aguardando',
        atendimento: 'label-aguardando'
    },

    init() {
        // Carregar eventos do mês atual ANTES de criar o datepicker
        const currentMonth = new Date().getMonth();
        const currentYear = new Date().getFullYear();

        this.getDatesWithEvents(currentMonth, currentYear).then(() => {
            // Criar datepicker APÓS carregar os eventos
            this.datepicker = new AirDatepicker('#dataAgendamento', {
                classes: 'datePickerAgendamento',
                locale: LocalePTBR,
                selectedDates: [new Date()],
                dateFormat: 'yyyy-MM-dd',
                onSelect: ({ formattedDate }) => {
                    if (!formattedDate) return;
                    this.getAgendamentos(formattedDate);
                },
                onRenderCell: ({ date, cellType }) => {
                    if (cellType === 'day') {
                        const formattedCellDate = moment(date).format('YYYY-MM-DD');
                        const hasEvent = this.eventDatesSet.has(formattedCellDate);

                        if (hasEvent) {
                            return {
                                classes: 'has-event-dot'
                            };
                        }
                    }
                },
                onChangeViewDate: ({ month, year }) => {
                    this.getDatesWithEvents(month, year);
                }
            });

            this.applyEventDotsToVisibleCells();

            let dt = new Date();
            let formattedDate = `${dt.getFullYear()}-${(dt.getMonth() + 1).toString().padStart(2, 0)}-${dt.getDate().toString().padStart(2, 0)}`;
            this.getAgendamentos(formattedDate);
        });
    },

    getDatesWithEvents(month, year) {
        const cacheKey = `${year}-${month}`;

        return axios.post(routeAgendamentosDatas, {
            cd_profissional: cdProfissional,
            month: month,
            year: year,
            _cache_bust: Date.now() // Evitar cache
        })
            .then((res) => {
                const normalizedDates = (res.data.dates || [])
                    .map((dateValue) => this.normalizeEventDate(dateValue))
                    .filter((dateValue) => !!dateValue);

                // Salvar no cache
                this.datesCache[cacheKey] = normalizedDates;
                this.datesWithEvents = normalizedDates;
                this.refreshEventDatesSet();

                if (this.datepicker) {
                    this.applyEventDotsToVisibleCells();
                }
            })
            .catch((err) => {
                console.error('Erro ao buscar eventos:', err);
                if (err.response) {
                    console.error('Resposta do servidor:', err.response.data);
                }
            });
    },

    getAgendamentos(date) {
        this.loading = true;

        axios.post(routeAgendamentos, {
            cd_profissional: cdProfissional,
            data: date
        })
            .then((res) => {
                this.agendamentos = res.data.agendamentos
            })
            .catch((err) => parseErrorsAPI(err))
            .finally(() => this.loading = false);
    },

    formatDate(date) {
        return moment(date).lang('pt-BR').format('LLL');
    },

    confirmarEscala(cdEscala) {

        // Exemplo de chamada para confirmar a escala
        axios.post('/app_rpclinic/api/escalas/confirmar', {
            cd_escala_medica: cdEscala
        })
        .then((res) => {
            // Fechar o modal
            this.showConfirmModal = false;

            // Mostrar mensagem de sucesso com mais destaque
            toastr.success('Escala confirmada com sucesso!', 'Sucesso', {
                timeOut: 7000,
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-center",
                showMethod: "slideDown",
                hideMethod: "slideUp"
            });

            // Recarregar os agendamentos após confirmar
            let selectedDate = this.datepicker.selectedDates[0];
            if (selectedDate) {
                let formattedDate = `${selectedDate.getFullYear()}-${(selectedDate.getMonth() + 1).toString().padStart(2, '0')}-${selectedDate.getDate().toString().padStart(2, '0')}`;
                this.getAgendamentos(formattedDate);
            }
        })
        .catch((err) => {
            console.error('Erro ao confirmar escala:', err);
            toastr.error('Erro ao confirmar escala. Tente novamente.', 'Erro', {
                timeOut: 7000,
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-center",
                showMethod: "slideDown",
                hideMethod: "slideUp"
            });
        });
    },

    confirmarQuantidade(cdEscala, qtde, obs) {
        // Validar se a quantidade foi informada
        if (!qtde) {
            toastr.warning('Por favor, informe uma quantidade válida.', 'Atenção', {
                timeOut: 5000,
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-center",
                showMethod: "slideDown",
                hideMethod: "slideUp"
            });
            return;
        }

        // Chamar a API para confirmar a quantidade
        axios.post(routeEscalaConfirmarQtde, {
            cd_escala_medica: cdEscala,
            qtde_confirmada: qtde,
            obs: obs
        })
        .then((res) => {
            // Mostrar mensagem de sucesso
            toastr.success('Quantidade confirmada com sucesso!', 'Sucesso', {
                timeOut: 7000,
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-center",
                showMethod: "slideDown",
                hideMethod: "slideUp"
            });

            // Recarregar os agendamentos após confirmar
            let selectedDate = this.datepicker.selectedDates[0];
            if (selectedDate) {
                let formattedDate = `${selectedDate.getFullYear()}-${(selectedDate.getMonth() + 1).toString().padStart(2, '0')}-${selectedDate.getDate().toString().padStart(2, '0')}`;
                this.getAgendamentos(formattedDate);
            }
        })
        .catch((err) => {
            console.error('Erro ao confirmar quantidade:', err);
            toastr.error('Erro ao confirmar quantidade. Tente novamente.', 'Erro', {
                timeOut: 7000,
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-center",
                showMethod: "slideDown",
                hideMethod: "slideUp"
            });
        });
    }

}));

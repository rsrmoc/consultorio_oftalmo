import AirDatepicker from 'air-datepicker';
import LocalePTBR from 'air-datepicker/locale/pt-BR';
import 'air-datepicker/air-datepicker.css';
import moment from 'moment';

Alpine.data('appAgendamento', () => ({
    loading: false,
    agendamentos: [],
    datesWithEvents: [],
    datesCache: {}, // Cache de datas por mês/ano
    showConfirmModal: false,
    escalaToConfirm: null,
    Mes: null,
    Ano: null,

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

    applyEventDotsToVisibleCells() {
        if (!this.datepicker || !this.datepicker.$datepicker) return;

        const visibleCells = this.datepicker.$datepicker.querySelectorAll('.air-datepicker-cell.-day-');

        visibleCells.forEach((cell) => {
            const year = cell.getAttribute('data-year');
            const month = cell.getAttribute('data-month');
            const day = cell.getAttribute('data-date');

            if (!year || month === null || !day) return;

            const formattedCellDate = `${year}-${(parseInt(month, 10) + 1).toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
            const hasEvent = this.datesWithEvents.includes(formattedCellDate);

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
        // Carregar eventos do mês atual antes de criar o datepicker
        const dt = new Date();
        const currentMonth = dt.getMonth();
        const currentYear = dt.getFullYear();
        this.Mes = currentMonth
        this.Ano = currentYear;

        this.getDatesWithEvents(currentMonth, currentYear).finally(() => {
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
                        const month = date.getMonth();
                        const year = date.getFullYear();
                        const cacheKey = `${year}-${month}`;

                        // Usar cache se disponível, senão usar datesWithEvents atual
                        const datesToCheck = this.datesCache[cacheKey] || this.datesWithEvents;
                        const hasEvent = datesToCheck.includes(formattedCellDate);



                        if (hasEvent) {
                            return {
                                classes: 'has-event-dot'
                            };
                        }
                    }
                },
                onChangeViewDate: ({ month, year }) => {
                    // Buscar datas do mês visualizado

                    this.getDatesWithEvents(month, year);
                }
            });

            this.applyEventDotsToVisibleCells();

            let formattedDate = `${dt.getFullYear()}-${(dt.getMonth() + 1).toString().padStart(2, 0)}-${dt.getDate().toString().padStart(2, 0)}`;
            this.getAgendamentos(formattedDate);
        });
    },

    getDatesWithEvents(month, year) {
        const cacheKey = `${year}-${month}`;

        this.Mes = month + 1;
        this.Ano = year;

        // Se já está no cache, usar os dados do cache
        if (this.datesCache[cacheKey]) {
            this.datesWithEvents = this.datesCache[cacheKey];

            if (this.datepicker) {
                this.applyEventDotsToVisibleCells();
            }

            return Promise.resolve();
        }

        return axios.post(routeAgendamentosDatas, {
            month: month, // API recebe mês 0-11 e converte internamente
            year: year
        })
            .then((res) => {

                const normalizedDates = (res.data.dates || [])
                    .map((dateValue) => this.normalizeEventDate(dateValue))
                    .filter((dateValue) => !!dateValue);

                // Salvar no cache
                this.datesCache[cacheKey] = normalizedDates;
                this.datesWithEvents = normalizedDates;

                // Forçar re-renderização mantendo o mês atual
                if (this.datepicker) {
                    this.applyEventDotsToVisibleCells();
                }
            });
    },

    getAgendamentos(date) {
        this.loading = true;

        axios.post(routeAgendamentos, {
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
    },
    abrirXls(){
        window.location.replace("/app_rpclinic/escala-localidade-xls?mes=" + this.Mes + "&ano=" + this.Ano);
    }

}));

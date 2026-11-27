import AirDatepicker from 'air-datepicker';
import LocalePTBR from 'air-datepicker/locale/pt-BR';
import 'air-datepicker/air-datepicker.css';
import moment from 'moment';

Alpine.data('appProducao', () => ({
    loading: false,
    producoes: [],
    datesWithEvents: [],
    currentDate: new Date(),
    showConfirmModal: false,
    repasseToConfirm: null,

    capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.substring(1);
    },
 

    init() { 

        this.datepicker = new AirDatepicker('#dataAgendamento', {
            classes: 'datePickerAgendamento',
            locale: LocalePTBR,
            selectedDates: [new Date()],
            view: 'months',      // Start in months view
            minView: 'months',   // Only allow selecting months
            dateFormat: 'MMMM yyyy', // Format: "Janeiro 2025"
            onSelect: ({ date }) => {
                if (!date) return;
                // Parse date to start of month 'YYYY-MM-01' for backend compatibility
                const formattedDate = moment(date).startOf('month').format('YYYY-MM-DD');
                this.getProducoes(formattedDate);
            },
            // We can add dots for months with events if API supports it, 
            // but for now let's just make the month picker work.
            onChangeViewDate: ({ year }) => {
                // Potentially fetch yearly stats here
            }
        });

         
        // Initialize with current month
        let dt = new Date();
        let formattedDate = moment(dt).startOf('month').format('YYYY-MM-DD');
        this.getProducoes(formattedDate);
    },

    getProducoes(date) { 
        
        this.loading = true; 
        axios.post(routeProducoes, {
            cd_profissional: cdProfissional,
            data: date
        })

            .then((res) => {
                this.producoes = res.data.producoes || [];
            })

            .catch((err) => {
                console.error('Erro ao carregar produções:', err);
                console.error('Erro detalhado:', err.response);
                toastr.error('Erro ao carregar produções.', 'Erro', {
                    timeOut: 5000,
                    closeButton: true,
                    progressBar: true,
                    positionClass: "toast-top-center"
                });
            })

            .finally(() => {
                this.loading = false;
            });

    },
    
    confirmarRepasse(cd_repasse) {
        this.repasseToConfirm = cd_repasse;
        this.showConfirmModal = true;
    },

    executarConfirmacao() {
        this.showConfirmModal = false;
        this.loading = true;
        axios.post(routeRepasseConfirmar, {
            cd_repasse: this.repasseToConfirm
        })
        .then((res) => {
            if (res.data.success) {
                toastr.success('Repasse confirmado com sucesso!', 'Sucesso', {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true,
                    positionClass: "toast-top-center",
                    showMethod: "slideDown",
                    hideMethod: "slideUp"
                });
                // Recarregar a lista
                const formattedDate = moment(this.currentDate).startOf('month').format('YYYY-MM-DD');
                this.getProducoes(formattedDate);
            }
        })
        .catch((err) => {
            console.error('Erro ao confirmar repasse:', err);
            toastr.error('Erro ao confirmar repasse. Tente novamente.', 'Erro', {
                timeOut: 7000,
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-center",
                showMethod: "slideDown",
                hideMethod: "slideUp"
            });
        })
        .finally(() => {
            this.loading = false;
        });
    },
    
    formatDate(date) {
        return moment(date).lang('pt-BR').format('LLL');
    }

}));
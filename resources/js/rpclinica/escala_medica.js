import axios from 'axios';
import moment from 'moment';
var agendamentoDadosMes = null;

Alpine.data('app', () => ({ 
    //dadosSituacao:[],
    loading: false,
    inicioIcone: true,
    loadingModal: false,
    messageDanger: null, 
    loadingAcao: null,
    //bloqueado: false,
    //ds_bloqueado: '',
    lista: [],
    modalData: { errors: [] },
    carregando: '<i class="fa fa-spinner fa-spin" style="color:#B0B0B0 "></i>',
    //loadCarregandoAgenda: '',
    //headerLivres: ' -- ',
    headerAgendados: ' -- ',
    headerConfirmados: ' -- ',
    headerFinalizados: ' -- ',
    headerPagos: ' -- ', 
     
    iconeLivre: '<span class="glyphicon glyphicon-list-alt" aria-hidden="true"  style="padding-left:2px; padding-right: 10px;  "></span> ',
    modalEscala: {
        cd_escala: null,
        dt_agenda: '',
        hr_agenda: null,
        hr_final: null,
        prof: null,
        qtde: null,
        qtde_inst: null,
        qtde_prof: null,
        qtde_final: null,
        obs: null,
        informativo: null,
        dados: null, 
    },
    modalKey: null,
    //horaFinal: null,
    modalEnvios:{
        lista: [],
        titulo: null,
    }, 
    camposModal: {
        profissional: null,  
        tipo: null,
        local: null,
        especialidade: null,
    },
    dados_profissional:{
        profissional: false,
        nome: null,
        whats: null,
        email: null,
        escala: null,
        disponibilidade: null
    },
    cad_prof: {
        prof: null,
        dt_nasc: null,
        email: null,
        whast: null,
    },
    disp: {
        prof: null,
        dti: null,
        dtf: null,
        acao: null,
    },
    dispQuery: null,
    loadingDispProf: false,

    config: {
        whast: false,
        dados: null,
        conteudo: null,
        loadingconfig: false,
    },

    data_agenda: null,
    snBloquea: false,
    snExcluir: false,
    snDesbloquea: false,
    checkEscala: [],
     
    buttonSalvarAgendamneto: ' <i  class="fa fa-check"></i> Salvar ',
    tempSalvando: " <i class='fa fa-spinner fa-spin' aria-hidden='true'></i> Salvando... ",
    tempSalvar: ' <i  class="fa fa-check"></i> Salvar ',
    buttonPesqAvanc:false,
    tablePesqConfir: null,
    buttonEnvioAvanc: false,
    loadingPesqEscalas: false,
    QueryPesqEscalas: null,
    modalPesqEscalas: null,
    loadingFinalyLogs: false,
    loadingPesqLogs: false,
    QueryPesqlogs: null,
    idxConfirEscala: null,
    classWhast: null,
    loadWast: false,
    setDateCalendario: null,
    consultaSitucao: '',
    editaEscala: true,

    init() {

     
        // Configurar data inicial
        $('#data-input').val(moment().format('YYYY-MM-DD'));
        $('#calendar').datepicker('setDate', 'YYYY-MM-DD');

        // Registrar evento changeDate após configuração inicial
        $('#calendar').on('changeDate', (e) => {
            this.setDateCalendario = e.date;
            $('#data-input').val(
                $('#calendar').datepicker('getFormattedDate') 
            );
            this.getAgendamentos() 
        });
 
        // Carregar escalas do mês ao mudar o mês no calendário
        $('#calendar').on('changeMonth', (e) => {
            const date = e.date;
            if (date) {
                this.loadEscalasMes(date.getFullYear(), date.getMonth() + 1);
            }
        });

  
        
        $('#idProfissional').on('select2:select', (evt) => {  

            axios.get(`/rpclinica/json-escala-medica-prof/${evt.params.data.id}`) 
            .then((res) => {  
                this.cad_prof.prof = res.data.profissional.cd_profissional;
                $('#idSexo').val(res.data.profissional.sexo).trigger('change');
                $('#snEscala').val(res.data.profissional.sn_escala_medica).trigger('change');
                this.cad_prof.dt_nasc = res.data.profissional.nasc
                this.cad_prof.email = res.data.profissional.email
                this.cad_prof.whast = res.data.profissional.whatsapp
                
            })
            .catch((err) => {
                this.messageDanger = err.response.data.message;
            })
            .finally(() => {
                this.loading = false;  
            });
        });

        // Carregar escalas do mês atual
        const hoje = new Date();
        this.loadEscalasMes(hoje.getFullYear(), hoje.getMonth() + 1);

        $('#dispProfissional').on('select2:select', (evt) => {
            this.disp.prof = evt.params.data.id;
            this.dispProfissional('C'); 
        });

     
         
        $('#form-Agenda #escala-profissional').on('select2:select', (evt) => { 
            
            if(evt.params.data.id){
                this.modalEscala.prof = evt.params.data.id;
                this.dadosProfissional(evt.params.data.id);  
            }else{
                this.dados_profissional.profissional = false;
                this.dados_profissional.nome = null;
                this.dados_profissional.whats = null;
                this.dados_profissional.email = null;
                this.dados_profissional.escala = '';
                this.dados_profissional.disponibilidade = ''; 
            }
                    
        });
  
        $('#form-horario select').change(() => {
            this.getAgendamentos();
            this.setDateCalendario 
            if (this.setDateCalendario) {
                this.loadEscalasMes(this.setDateCalendario.getFullYear(), this.setDateCalendario.getMonth() + 1);
            }
        });

        this.getAgendamentos()
        this.camposModal.profissional = profissionais;
        this.camposModal.local = localidades;
        this.camposModal.tipo = tipo_escala;
        this.camposModal.especialidade = especialidades;
    },

    clearModal() {

        this.modalEscala.cd_escala = null
        this.modalEscala.dt_agenda = ''; 
        this.modalEscala.prof = null 
        this.modalEscala.hr_agenda = null
        this.modalEscala.hr_final = null
        this.modalEscala.qtde = null
        this.modalEscala.qtde_inst = null
        this.modalEscala.qtde_prof = null
        this.modalEscala.qtde_final = null
        this.modalEscala.obs = null 
        this.modalEscala.informativo = null 
        this.modalEscala.dados = null 
        this.dados_profissional.profissional = false;
        this.dados_profissional.nome = '';
        this.dados_profissional.whats = '';
        this.dados_profissional.email = '';  
        this.dados_profissional.escala = null; 
        this.dados_profissional.disponibilidade = null;    
       
    },
 
    getAgendamentos() {
        //this.headerLivres = this.carregando;
        this.headerAgendados = this.carregando;
        this.headerConfirmados = this.carregando;
        this.headerCancelados = this.carregando;
        this.headerAguardando = this.carregando;
        this.headerAtendidos = this.carregando;
  
        this.data_agenda = null;
        this.inicioIcone = false;
        this.loading = true;
        this.messageDanger = null;
        this.lista = [];
        let form = new FormData(document.querySelector('#form-horario')); 
        axios.post(`/rpclinica/json-escala-medica`, form) 
            .then((res) => {
 
           
                this.lista = res.data.request.query; 
                //this.headerLivres = res.data.request.header.total;
                this.headerAgendados = res.data.request.header.agendado;
                this.headerConfirmados = res.data.request.header.confirmado;
                this.headerFinalizados = res.data.request.header.finalizado;
                this.headerPagos = res.data.request.header.pago; 
                this.data_agenda = res.data.request.data;   
          
            })
            .catch((err) => {
                this.messageDanger = err.response.data.message;
            })
            .finally(() => {
                this.loading = false; 

            });
    },

    loadEscalasMes(ano, mes) {
      
            let form = new FormData(document.querySelector('#form-horario'));
            axios.post(`/rpclinica/json-escala-medica-mes/${ano}/${mes}`, form)
            .then((res) => { 
                
                // Limpar objeto de escalas
                agendamentoDadosMes = {};
                
                // Popular com os dias que têm escalas usando chave ano-mes-dia
                if (res.data.escalas) {
                    Object.keys(res.data.escalas).forEach((dia) => {
                        const chave = `${ano}-${mes.toString().padStart(2, '0')}-${dia.toString().padStart(2, '0')}`;
                        agendamentoDadosMes[chave] = 'escala-dia';
                    });
                }
                
                // Atualizar o calendário para aplicar as classes
                $('#calendar').datepicker('update');
            })
            .catch((err) => {
                console.error('Erro ao carregar escalas do mês:', err);
            });
    },
     
    getModalManual() { 
        this.snExcluir = false;
        this.modalEscala.dados = null;
        this.clearModal();
        this.modalData.errors = []; 
        this.consultaSitucao='';
        this.editaEscala = true;
        $('#cadastro-agendamento select#escala-profissional').val(null).trigger('change');
        $('#cadastro-agendamento select#escala-local').val(null).trigger('change');
        $('#cadastro-agendamento select#escala-tipo').val(null).trigger('change');
        $('#cadastro-agendamento select#escala-situacao').val(null).trigger('change');
        $('#cadastro-agendamento select#escala-especialidade').val(null).trigger('change');
        
        $('#cadastro-agendamento').modal('toggle'); 
 
    },
    
    getPlanilhas(){
        $('#modal-planilhas').modal('toggle'); 
    },
    
    getModal(dados, idx) {
         
        if( (dados.situacao=="Agendado") || (dados.situacao=="Confirmado") ){
            this.snExcluir = true;   
            this.consultaSitucao='';
            this.editaEscala = true;
        }else{
            this.snExcluir = false;
            this.consultaSitucao=dados.situacao;
            this.editaEscala = false;
        }

  
!   
        console.log(dados);
        this.clearModal();
        $('#cadastro-agendamento').modal('toggle');
        this.loadingModal = true;
        this.modalEscala.dados = dados;
        this.modalKey = idx; 
        this.modalData.errors = [];
        
        this.modalEscala.cd_escala = dados.cd_escala_medica;
        this.modalEscala.dt_agenda = dados.dt_escala;
        this.modalEscala.hr_agenda = dados.hri;
        this.modalEscala.hr_final = dados.hrf;
        this.modalEscala.qtde = dados.qtde_escala;
        this.modalEscala.qtde_inst = dados.qtde_localidade;
        this.modalEscala.qtde_prof = dados.qtde_profissional;
        this.modalEscala.qtde_final = dados.qtde_final;
        this.modalEscala.informativo = dados.informativo; 
        this.modalEscala.obs = dados.obs;
        this.modalEscala.prof = dados.cd_profissional;
        this.dadosProfissional(dados.cd_profissional); 
        $('#cadastro-agendamento select#escala-profissional').val(dados.cd_profissional).trigger('change');
        $('#cadastro-agendamento select#escala-local').val(dados.cd_escala_localidade).trigger('change');
        $('#cadastro-agendamento select#escala-tipo').val(dados.cd_escala_tipo).trigger('change');
        $('#cadastro-agendamento select#escala-situacao').val(dados.situacao).trigger('change'); 
        $('#cadastro-agendamento select#escala-especialidade').val(dados.cd_especialidade).trigger('change');
        this.loadingModal = false;      
             
    },

    dadosProfissional(codigo=null) { 

        this.dados_profissional.escala = '';
        this.dados_profissional.disponibilidade = ''; 

        if(!codigo)
            codigo=this.modalEscala.prof;
        if(!codigo){
            return false 
        }
             
        axios.get(`/rpclinica/json-escala-medica-prof/${codigo}?data=${this.modalEscala.dt_agenda}`) 
            .then((res) => {

                console.log(res.data); 
                if(res.data.profissional.cd_profissional){
                    this.dados_profissional.profissional = true;
                    this.dados_profissional.nome = res.data.profissional.nm_profissional;
                    this.dados_profissional.whats = res.data.profissional.whatsapp;
                    this.dados_profissional.email = res.data.profissional.email; 
                    this.dados_profissional.escala = res.data.request.escalas;
                    this.dados_profissional.disponibilidade = res.data.request.disponibilidade; 
                }else{
                    this.dados_profissional.profissional = false;
                    this.dados_profissional.nome = null;
                    this.dados_profissional.whats = null;
                    this.dados_profissional.email = null;
                    this.dados_profissional.escala = null;
                    this.dados_profissional.disponibilidade = null; 
                }

                 
            })
            .catch((err) => {
                this.messageDanger = err.response.data.message;
            })
            .finally(() => {
                this.loading = false;  
            });
    },
    
    storeEscala() {
        this.checkEscala=[];
        this.modalData.errors = [];
        this.loadingAcao = "Agendando...";
        $('#cadastro-agendamento .absolute-loading').show(); 
        this.buttonSalvarAgendamneto = this.tempSalvando; 
          
        let form = new FormData(document.querySelector('#form-Agenda'));
        //form.append('cd_agendamento', this.modalAgenda.cd_agendamento);
        if(this.modalEscala.cd_escala){
            var url = `/rpclinica/json-escala-medica-update/${this.modalEscala.cd_escala}`;
        }else{
            var url = `/rpclinica/json-escala-medica-store`;
        }
        axios.post(url, form)
            .then((res) => {
                $('#cadastro-agendamento select#escala-profissional').val(null).trigger('change');
                $('#cadastro-agendamento select#escala-local').val(null).trigger('change');
                $('#cadastro-agendamento select#escala-tipo').val(null).trigger('change');
                $('#cadastro-agendamento select#escala-situacao').val(null).trigger('change');
                this.clearModal(); 
                $('#data-input').val(res.data.dt_agenda);
                $('#calendar').datepicker('setDate', res.data.dt_agenda); 
                $('#cadastro-agendamento').modal('hide');
                this.getAgendamentos();
                toastr['success']('Escala Salva com sucesso!');  

            })
            .catch((err) => {
                Object.values(err.response.data.errors).forEach((errors) => {
                    this.modalData.errors = this.modalData.errors.concat(errors);
                    if(err.response.data.dados[0]){
                        this.checkEscala=err.response.data.dados[0]; 
                    }
                })
            })
            .finally(() => {

                this.buttonSalvarAgendamneto = this.tempSalvar;
                $('#cadastro-agendamento .absolute-loading').hide();
                 
            });

    },

   
    deleteEscala() {
      
        Swal.fire({
            title: ' Escala :  '+ this.modalEscala.cd_escala +'',
            text: "Tem certeza que deseja exluir?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
        .then((result) => {
 
            if (result.isConfirmed) { 
               
                this.loadingAcao = "Deletando...";
                $('#cadastro-agendamento .absolute-loading').show(); 

                axios.delete(`/rpclinica/escalas/${this.modalEscala.cd_escala}`)
                .then((res) => {  

                    $('#cadastro-agendamento select#escala-profissional').val(null).trigger('change');
                    $('#cadastro-agendamento select#escala-local').val(null).trigger('change');
                    $('#cadastro-agendamento select#escala-tipo').val(null).trigger('change');
                    $('#cadastro-agendamento select#escala-situacao').val(null).trigger('change');
                    this.clearModal(); 
                    $('#cadastro-agendamento').modal('hide');
                    this.getAgendamentos();
                    
                    toastr['success']('Excluido com sucesso!');   
                    this.config.dados = res.data.request.query;
                })
                .catch((err) => toastr['error'](err.response.data.message))
                .finally(() => {  
                    $('#cadastro-agendamento .absolute-loading').hide();
                });
            }

        }); 
 
    },
 
    getModalConfirmacao() {  
        $('#cadastro-confirmacao').modal('toggle'); 
        this.modalData.errors = null;
    },
 
    pesquisaConfirmacao() {
 
        $('#cadastro-confirmacao .absolute-loading').show(); 
        this.buttonPesqAvanc = true;
        this.loadingAcao = "Pesquisando..."; 
        this.formConfirmacao = new FormData(document.querySelector('#form-pesquisa-escala')); 
        axios.post('/rpclinica/json-escala-envio-mensagem', this.formConfirmacao)
        .then((res) => {    
            console.log(res.data);
            this.tablePesqConfir = res.data.request.query;
        })
        .catch((err) => toastr['error'](err.response.data.message))
        .finally(() => {
            $('#cadastro-confirmacao .absolute-loading').hide();
            this.buttonPesqAvanc = false; 
        }); 
    },

    EnvioMensagem() {
        Swal.fire({
            title: 'Envio de Mensagem',
            text: "Tem certeza que deseja enviar os agendamentos selecionados?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
        .then((result) => {
            if (result.isConfirmed) { 
                this.loadingAcao = "Enviando...";
                this.buttonEnvioAvanc=true;
                $('#cadastro-confirmacao .absolute-loading').show();
                let form = new FormData(document.querySelector('#form-envio-confirmacao')); 
                axios.post(`/rpclinica/escala-envio-mensagem`, form )
                .then((res) => {  
                    toastr['success']('Mensagem enviada com sucesso!');   
                    document.getElementById("form-envio-confirmacao").reset();
                    $('#form-envio-confirmacao select#confirmTipo').val(null).trigger('change');
                    
                    /*
                    toastr['success'](res.data.message); 
                    this.pesquisaConfirmacao();
                    document.getElementById("form-envio-confirmacao").reset();
                    */
                })
                .catch((err) => toastr['error'](err.response.data.message))
                .finally(() => {
                    $('#cadastro-confirmacao .absolute-loading').hide(); 
                    this.buttonEnvioAvanc=false;
                }); 
            }
        });
    },
 
    getLogs() {
  
        this.loadingPesqLogs= true; 
        let form = new FormData(document.querySelector('#form-pesquisa-logs')); 
        axios.post(`/rpclinica/get-escalas-envio-logs`, form) 
            .then((res) => {

                console.log(res.data);
                this.QueryPesqlogs = res.data.request.query;  
                
            })
            .catch((err) => {
                this.messageDanger = err.response.data.message;
            })
            .finally(() => {
                this.loadingPesqLogs = false;

            });
    },

    getEscalas() {
   
        this.loadingPesqEscalas= true; 
        let form = new FormData(document.querySelector('#form-pesquisa-escalas')); 
        axios.post(`/rpclinica/get-escalas`, form) 
            .then((res) => {

                console.log(res.data);
                this.QueryPesqEscalas = res.data.request.query;  
                
            })
            .catch((err) => {
                this.messageDanger = err.response.data.message;
            })
            .finally(() => {
                this.loadingPesqEscalas = false;

            });
    },

    getConfEscala(dados,idx) {  
        this.modalPesqEscalas=dados;
        this.idxConfirEscala = idx;    
        console.log(dados);
        console.log('idx => ' + idx);
        $('#form-finaliza-escalas select#confimSituacao').val(null).trigger('change');
        $('#form-finaliza-escalas select#idFormaPagamento').val(null).trigger('change');

        let Form = document.querySelector('#form-finaliza-escalas');
        Form.reset();
        $('#confir-escala').modal('toggle'); 
    },

    finalyEscala(escala){
     
        this.loadingFinalyLogs= true; 
        let form = new FormData(document.querySelector('#form-finaliza-escalas')); 
        axios.post(`/rpclinica/escalas-finalizar/${escala}`, form) 
            .then((res) => {
                console.log(res.data);
                this.QueryPesqEscalas[this.idxConfirEscala]=res.data.request.query;
                this.modalPesqEscalas=res.data.request.query;
                toastr['success']('Salvo com sucesso!');  
                
                $('#form-finaliza-escalas select#confimSituacao').val(null).trigger('change');
                $('#form-finaliza-escalas select#idFormaPagamento').val(null).trigger('change');
                let Form = document.querySelector('#form-finaliza-escalas');
                Form.reset();
                
            })
            .catch((err) => {
                this.messageDanger = err.response.data.message;
                toastr['error'](err.response.data.message);  
            })
            .finally(() => {
                this.loadingFinalyLogs = false;

            });
 
    },

    saveProcEscala() {
        const form = document.getElementById('form-procedimento-escalas');
        const formData = new FormData(form);
        
        // Adicionar cd_escala_medica ao formData
        formData.append('cd_escala_medica', this.modalPesqEscalas.cd_escala_medica);
        
        // Validar se o formulário está preenchido
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        this.loadingFinalyLogs = true;
        
        axios.post('/rpclinica/escalas-procedimentos', formData)
            .then((res) => {
                toastr['success']('Procedimento salvo com sucesso!');
                
                // Limpar formulário
                form.reset();
                $('#form-procedimento-escalas select').val(null).trigger('change');
                this.modalPesqEscalas.qtde_final = res.data.qtde;
                this.modalPesqEscalas.vl_escala = res.data.valor;
                this.QueryPesqEscalas[this.idxConfirEscala].qtde_final = res.data.qtde;
                this.QueryPesqEscalas[this.idxConfirEscala].vl_escala = res.data.valor;
                // Atualizar lista de procedimentos
                if (res.data && res.data.data) {
                    this.modalPesqEscalas.tab_procedimentos = res.data.data;
                }
        
            })
            .catch((err) => {
                console.error('Erro ao salvar procedimento:', err);
                if (err.response && err.response.data && err.response.data.message) {
                    this.messageDanger = err.response.data.message;
                    toastr['error'](err.response.data.message[0] || 'Erro ao salvar procedimento');
                } else {
                    toastr['error']('Erro ao salvar procedimento. Tente novamente.');
                }
            })
            .finally(() => {
                this.loadingFinalyLogs = false;
            });
    },

    deleteProcEscala(dados){
        Swal.fire({
            title: 'Excluir Procedimento',
            text: `Tem certeza que deseja excluir o procedimento ${dados.nm_proc}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
        .then((result) => {
            if (result.isConfirmed) {
                this.loadingFinalyLogs = true;
                
                axios.delete(`/rpclinica/escalas-procedimentos/${dados.cd_escala_proc}`)
                    .then((res) => {
                        toastr['success']('Procedimento excluído com sucesso!');
                        this.modalPesqEscalas.qtde_final = res.data.qtde;
                        this.modalPesqEscalas.vl_escala = res.data.valor;
                        this.QueryPesqEscalas[this.idxConfirEscala].qtde_final = res.data.qtde;
                        this.QueryPesqEscalas[this.idxConfirEscala].vl_escala = res.data.valor;
                        // Atualizar lista de procedimentos
                        console.log(res.data);
                        if (res.data && res.data.data) {
                            this.modalPesqEscalas.tab_procedimentos = res.data.data;
                        }
                    })
                    .catch((err) => {
                        console.error('Erro ao excluir procedimento:', err);
                        if (err.response && err.response.data && err.response.data.message) {
                            toastr['error'](err.response.data.message[0] || 'Erro ao excluir procedimento');
                        } else {
                            toastr['error']('Erro ao excluir procedimento. Tente novamente.');
                        }
                    })
                    .finally(() => {
                        this.loadingFinalyLogs = false;
                    });
            }
        });

    },

    cadProfissionais() {   
        $('#cad-profissionais').modal('toggle'); 
    },
    
    validarZap(){

        const element = document.querySelector('#Zap');
        element.classList.remove('whastValido');
        element.classList.remove('whastInvalido');
        element.classList.remove('whastNeutro'); 
        this.classWhast= 'fa fa-whatsapp  ';
        this.SituacaoWhast = null;
        this.foneWhast = null;
        
        if(!this.cad_prof.whast) {
            return toastr['error']("Informação Incompleta, Numero não Informado!");
        } 
        this.loadWast = true;
        axios.get(`/rpclinica/escalas-check-whast/${this.cad_prof.whast}`)
        .then((res) => {
            console.log(res.data);
            if(res.data.retorno==false) {
                
                toastr['error'](res.data.msg); 
                if(res.data.dados==false) {
                    
                    this.classWhast = "fa fa-whatsapp whastInvalido";
                    
                }
            }
            if(res.data.retorno==true) {
                toastr['success'](res.data.msg); 
                this.classWhast = "fa fa-whatsapp whastValido"; 
            } 
          
     
        })
        .catch((err) => {
            toastr['error'](err.response.data.message);
            this.classWhast= 'fa fa-whatsapp  ';
        })  
        .finally(() => {
            this.loadWast = false;

        });
    },

    storeProfissionais() {   
        this.loadingFinalyLogs= true; 
        let form = new FormData(document.querySelector('#form-profissionais')); 
        axios.post(`/rpclinica/escalas-store-prof/${this.cad_prof.prof}`, form) 
            .then((res) => {

                console.log(res.data);   
                toastr['success']('Salvo com sucesso!');  
                
            })
            .catch((err) => {
                toastr['error'](err.response.data.message);  
            })
            .finally(() => {
                this.loadingFinalyLogs = false;

            });
    },

    dispProfissional(acao) {   

        if(!this.disp.prof)  
            return false;

        if(!this.disp.dti)  
            return false;

        if(!this.disp.dtf)  
            return false;
 
        this.disp.acao=acao; 
        this.loadingDispProf= true;
        axios.post(`/rpclinica/escalas-disp-prof`, this.disp) 
        .then((res) => {

            console.log(res.data);
            if(acao=='I'){
                toastr['success']('Salvo com sucesso!');  
            }    
            
            this.dispQuery=res.data.request.query;
            
        })
        .catch((err) => {
            toastr['error'](err.response.data.message);  
            this.dispQuery= null;
        })
        .finally(() => { 
            this.loadingDispProf= false; 
        });

    },
    
    deletedispProfissional(dados) {
      
        Swal.fire({
            title: dados.data+' [ '+dados.dia_semana+' ]',
            text: "Tem certeza que deseja exluir esse horario?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
        .then((result) => {
 
            if (result.isConfirmed) { 
                this.loadingDispProf= true;
                $('#cad-profissionais .absolute-loading').show(); 
                axios.delete(`/rpclinica/escalas-disp-prof-delete/${dados.cd_disponibilidade}`)
                .then((res) => {  
                    toastr['success']('Excluido com sucesso!');   
                })
                .catch((err) => toastr['error'](err.response.data.message))
                .finally(() => {  
                    $('#cad-profissionais .absolute-loading').hide(); 
                    this.dispProfissional('C');
                });
            }

        }); 
 
    },

    getConfigEscala(tipo) {   
        
        this.config.whast = null;
        this.config.dados = null;
        this.config.conteudo = null;
        if(tipo=='1'){
            $('#escala-config').modal('toggle'); 
            $('#scala-config .absolute-loading').show();
        }
        this.config.loadingconfig=true;
        axios.get(`/rpclinica/escalas-config/${tipo}`) 
        .then((res) => {
  
            console.log(res.data);
            this.config.whast = res.data.request.whast;
            this.config.dados = res.data.request.query;
            this.config.conteudo = res.data.request;
             
        })
        .catch((err) => {
            toastr['error'](err.response.data.message);   
        })
        .finally(() => { 
            this.config.loadingconfig=false;
            $('#scala-config .absolute-loading').hide();
        });
 
    },

    getDesconectarWhats() {   
        
        this.config.whast = null;
        this.config.dados = null;
        this.config.conteudo = null;
     
        this.config.loadingconfig=true;
        axios.get(`/rpclinica/escalas-config/2`) 
        .then((res) => {
  
            this.getConfigEscala(3);
             
        })
        .catch((err) => {
            toastr['error'](err.response.data.message);   
        });
 
    },

    storeConfigEscala() {   
        this.config.loadingconfig=true;
        
        $('#scala-config .absolute-loading').show();
        let form = new FormData(document.querySelector('#form-config-escalas')); 
        axios.post(`/rpclinica/escalas-config`, form) 
            .then((res) => {
 
                this.config.dados = res.data.request.query;
                toastr['success']('Salvo com sucesso!'); 
                $('#escala-config select#configProcesso').val(null).trigger('change');
                $('#escala-config select#configTipo').val(null).trigger('change');
                let Form = document.querySelector('#form-config-escalas');
                Form.reset();
                
                
            })
            .catch((err) => {
                toastr['error'](err.response.data.message);  
            })
            .finally(() => {
                this.config.loadingconfig=false;
                $('#scala-config .absolute-loading').hide();
            });
    },
 
    deleteConfigEscala(dados) {
      
        Swal.fire({
            title: dados.processo+' [ '+dados.tp_envio+' ]',
            text: "Tem certeza que deseja exluir?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        })
        .then((result) => {
 
            if (result.isConfirmed) { 
                this.loadingDispProf= true;
                $('#scala-config .absolute-loading').show();
                axios.delete(`/rpclinica/escalas-config/${dados.cd_escala_config}`)
                .then((res) => {  
                    toastr['success']('Excluido com sucesso!');   
                    this.config.dados = res.data.request.query;
                })
                .catch((err) => toastr['error'](err.response.data.message))
                .finally(() => {  
                    $('#scala-config .absolute-loading').hide(); 
                });
            }

        }); 
 
    },
    

}));

$(document).ready(function () {
    $.fn.datepicker.dates['en'] = {
        days: ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sabadao'],
        daysShort: ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sab"],
        daysMin: ["Do", "Se", "Te", "Qa", "Qi", "Se", "Sa"],
        months: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
        monthsShort: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
    };

       /*
        $('#calendar').datepicker({
            format: 'dd/mm/yyyy', // Customize the date format
            multidate: true,      // Enable multi-date selection (true for no limit)
            multidateSeparator: ", ", // Separator for the dates in the input field
            setDates: [new Date(2026, 1, 5), new Date(2026, 1, 5)]
        }); 

        $('#calendar').on('click', function() {
            var selectedDates = $('#calendar').datepicker('getDates');
            console.log(selectedDates); // This will be an array of Date objects
        });
        */

    $('#calendar').datepicker({
        language: 'pt',
        format: 'yyyy-mm-dd', 
        beforeShowDay: (e) => {
            // Criar chave completa com ano-mês-dia
            const ano = e.getFullYear();
            const mes = (e.getMonth() + 1).toString().padStart(2, '0');
            const dia = e.getDate().toString().padStart(2, '0');
            const chave = `${ano}-${mes}-${dia}`;
            
            if (agendamentoDadosMes?.[chave]) {
                return { enabled: true, classes: agendamentoDadosMes[chave] };
            } 
        }
 
    });





});


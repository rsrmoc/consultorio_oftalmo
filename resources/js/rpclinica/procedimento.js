Alpine.data('app', () => ({
 
    dadosModal: null,
 

    init() {
    
    },

    modalValor(dados) {
        this.dadosModal = dados;
        console.log(dados);
        $('#modalValor').modal('toggle');
    },

    salvarValor() {
        const formData = new FormData(document.querySelector('#formValor'));
        
        // Adicionar o cd_proc do modal
        formData.append('cd_proc', this.dadosModal.cd_proc);
        
        axios.post('/rpclinica/procedimento-valor', formData)
            .then(response => {
                if (response.data.success) {
                    toastr['success'](response.data.message); 
                    document.querySelector('#formValor').reset();
                    this.dadosModal.valor_proc = response.data.retorno;
                    
                    // Recarregar a página para atualizar a lista
                    /*
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                    */
                }
            })
            .catch(error => {
                const message = error.response?.data?.message || 'Erro ao salvar valor';
                toastr['error'](message);
            });
    },
 
    excluirValor() {
    
    },
 
 
    excluirEntradaProcedimento(indice) {
        Swal.fire({
            title: 'Confirmação',
            text: "Tem certeza que deseja excluir esse procedimento?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#22BAA0',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Não',
            confirmButtonText: 'Sim'
        }).then((result) => {
            if (result.isConfirmed) {
                if (this.entradasProcedimentos[indice].cd_procedimento_convenio) {
                    this.deletingEntradaProcedimento = true

                    axios.post(`/rpclinica/procedimento-convenio-delete/${ this.entradasProcedimentos[indice].cd_procedimento_convenio }`)
                        .then(() => {
                            this.entradasProcedimentos.splice(indice, 1);

                            toastr['success']('Procedimento excluído com sucesso!');
                        })
                        .catch((err) => toastr['error']('Houve um error ao excluir o procedimento.'))
                        .finally(() => this.deletingEntradaProcedimento = false)

                    return;
                }

                this.entradasProcedimentos.splice(indice, 1);
            }
        }); 
    },
    
    formatValor(valor) {
        return Intl.NumberFormat('pt-br', {style: 'currency', currency: 'BRL'}).format(valor);
    },

    formatData(data) {
        if (!data) return '';
        const date = new Date(data);
        const dia = String(date.getDate()).padStart(2, '0');
        const mes = String(date.getMonth() + 1).padStart(2, '0');
        const ano = date.getFullYear();
        return `${dia}/${mes}/${ano}`;
    }

}))

Alpine.data('app', () => ({

    dadosModal: null,


    init() {

    },

    modalValor(dados) {
        this.dadosModal = dados;
        console.log(dados);
        $('#modalUsuarios').modal('toggle');
    },

    salvarUsuario() {
        const formData = new FormData(document.querySelector('#formValor'));

        // Adicionar o cd_localidade do modal
        formData.append('cd_localidade', this.dadosModal.cd_escala_localidade);

        axios.post('/rpclinica/localidade-usuario', formData)
            .then(response => {
                if (response.data.success) {
                    toastr['success'](response.data.message || 'Usuário associado à localidade com sucesso!');
                    $('#formValor select#idUsuario').val(null).trigger('change');

                    // Resetar o formulário
                    document.querySelector('#formValor').reset();

                    // Resetar o select
                    this.dadosModal.usuario_selecionado = '';

                    // Atualizar lista de usuários se retornar na resposta
                    if (response.data.usuarios) {
                        this.dadosModal.usuarios = response.data.usuarios;
                    }
                }
            })
            .catch(error => {
                const message = error.response?.data?.message || 'Erro ao salvar Usuario';
                toastr['error'](message);
            });
    },


    excluirUsuario(usuario, event) {
                axios.post('/rpclinica/localidade-usuario-remover', {
                    cd_usuario: usuario.cd_usuario,
                    cd_localidade: this.dadosModal.cd_escala_localidade
                })
                .then(response => {
                    console.log('Resposta:', response.data);

                    if (response.data.success) {
                        toastr['success'](response.data.message || 'Usuário removido da localidade com sucesso!');

                        // Atualizar lista de usuários
                        if (response.data.usuarios) {
                            this.dadosModal.usuarios = response.data.usuarios;
                        }
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição:', error);
                    const message = error.response?.data?.message || 'Erro ao remover usuário';
                    toastr['error'](message);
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

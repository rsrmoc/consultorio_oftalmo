Alpine.data('appSenha', () => ({
    loading: false,
    senhaAtual: null,
    senhaNova: null,
    senhaConfirmacao: null,

    saveProfile() {
        this.loading = true;

        const form = new FormData(document.querySelector('#formProfile'));

        axios.post(routePerfilUpdate, form)
            .then((res) => { 
                toastr.success(res.data.message, 'Sucesso', {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true,
                    positionClass: "toast-top-center",
                    showMethod: "slideDown",
                    hideMethod: "slideUp"
                });  
                this.senhaAtual = null;
                this.senhaNova = null;
                this.senhaConfirmacao = null;
            })
            .catch((err) => {
                toastr.error(err.response.data.message, 'Erro', {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true,
                    positionClass: "toast-top-center",
                    showMethod: "slideDown",
                    hideMethod: "slideUp"
                });
            })
            .finally(() => this.loading = false);
    }
}));
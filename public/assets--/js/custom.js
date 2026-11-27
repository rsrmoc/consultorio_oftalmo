// Seleciona todos os elementos com a classe 'jstree-anchor'
const elements = document.querySelectorAll('.jstree-anchor');

// Itera sobre cada elemento encontrado
elements.forEach(element => {
    // Obtém o valor do atributo 'href' de cada elemento
    const href = element.getAttribute('href');
    
    // Verifica se o valor do 'href' não é nulo ou vazio
    if (href) {
        // Define um evento de clique para abrir o link em uma nova janela
        element.addEventListener('click', function(event) {
            event.preventDefault(); // Previne o comportamento padrão de seguir o link
            window.open(href, '_blank'); // Abre o link em uma nova janela
        });
    }
});

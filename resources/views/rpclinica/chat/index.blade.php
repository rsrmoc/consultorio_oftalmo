<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>Chat com Laravel e Ratchet</title>
</head>
<body>
    <div id="chat">
        <div id="mensagens"></div>
        <input type="text" id="mensagem" placeholder="Digite sua mensagem...">
        <button onclick="enviarMensagem()">Enviar</button>
    </div>

    <script>
        // Conecta ao servidor Ratchet rodando no localhost porta 8090
        const conn = new WebSocket('ws://localhost:8090');

        conn.onopen = function(e) {
            console.log("Conexão estabelecida com sucesso!");
        };

        conn.onmessage = function(e) {
            console.log(e);
            const data = JSON.parse(e.data);
            const chatBox = document.getElementById('mensagens');
            chatBox.innerHTML += `<p><strong>${data.usuario}:</strong> ${data.texto}</p>`;
        };

        function enviarMensagem() {
            const msgInput = document.getElementById('mensagem');
            const mensagem = {
                usuario: "Usuário", // Você pode dinamizar com o Auth::user()->name
                texto: msgInput.value
            };

            conn.send(JSON.stringify(mensagem));
            msgInput.value = ''; // Limpa o campo
        }
    </script>
</body>
</html>

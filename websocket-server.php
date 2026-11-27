<?php

require __DIR__ . '/vendor/autoload.php';

use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;
use Ratchet\Server\IoServer;
use Ratchet\WebSocket\WsServer;
use Ratchet\Http\HttpServer;

class ChatSocketServer implements MessageComponentInterface
{
    /** @var \SplObjectStorage */
    protected $clients;

    public function __construct()
    {
        $this->clients = new \SplObjectStorage();
        echo "WebSocket server iniciado na porta 8800\n";
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        echo "Cliente conectado: {$conn->resourceId}\n";
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        $payload = json_decode($msg, true);

        if (!is_array($payload) || !isset($payload['sender'], $payload['text'])) {
            echo "Mensagem invalida recebida de {$from->resourceId}\n";
            return;
        }

        $encoded = json_encode([
            'sender' => (string) $payload['sender'],
            'text' => (string) $payload['text'],
        ]);

        foreach ($this->clients as $client) {
            if ($from !== $client) {
                $client->send($encoded);
            }
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        echo "Cliente desconectado: {$conn->resourceId}\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        echo "Erro: {$e->getMessage()}\n";
        $conn->close();
    }
}

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new ChatSocketServer()
        )
    ),
    8800
);

$server->run();

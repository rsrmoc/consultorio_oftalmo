<?php

namespace App\Http\Controllers\rpclinica;

use App\Model\rpclinica\Usuario;
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use SplObjectStorage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

// Mantido por compatibilidade historica; a classe usada pelo comando artisan fica em WebSocketController.php.
class Chat implements MessageComponentInterface {
    protected $clients;

    public function __construct() {
        $this->clients = new SplObjectStorage;
    }

    public function index() {
    $onlineThreshold = Carbon::now()->subMinutes(3)
        ->toDateTimeString();


    dd(session()->all());

        $eu = Auth::guard('rpclinica')->user();
        $onlineThreshold = Carbon::now()->subMinutes(3);

        $usuarios = Usuario::where('cd_usuario', '!=', $eu->cd_usuario)
            ->where('sn_ativo', 'S')
            ->orderBy('nm_usuario')
            ->get(['cd_usuario', 'nm_usuario', 'admin', 'last_seen_at']);
dd($usuarios->toArray());
    $online = $usuarios->last_seen_at && Carbon::parse($usuarios->last_seen_at)->gte($onlineThreshold);

        return view('rpclinica.chat.index');
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
    }

    public function onMessage(ConnectionInterface $from, $msg) {

        foreach ($this->clients as $client) {
            $client->send($msg); // Envia mensagem para todos
        }
    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        $conn->close();
    }
}

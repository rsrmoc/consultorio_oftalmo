<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ChatMensagem extends Model
{
    protected $table = 'chat_mensagens';

    protected $fillable = [
        'cd_remetente',
        'cd_destinatario',
        'mensagem',
        'lida',
    ];

    protected $casts = [
        'lida' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function remetente()
    {
        return $this->belongsTo(Usuario::class, 'cd_remetente', 'cd_usuario');
    }

    public function destinatario()
    {
        return $this->belongsTo(Usuario::class, 'cd_destinatario', 'cd_usuario');
    }
}

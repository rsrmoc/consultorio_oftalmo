<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioProtocoloPrescricao extends Model
{
    protected $table = "prontuario_protocolos_prescricao";
    protected $primaryKey = "id";

    protected $fillable = [
        "nome",
        "privacidade",
        "cd_usuario",
    ];

    public function itens()
    {
        return $this->hasMany(ProntuarioProtocoloPrescricaoItem::class, 'id_protocolo', 'id')->orderBy('ordem');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
}

<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioAnotacaoCirurgica extends Model
{
    protected $table = "prontuario_anotacao_cirurgica";
    protected $primaryKey = "id";

    protected $fillable = [
        "conteudo",
        "cd_agendamento",
        "cd_paciente",
        "cd_usuario",
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

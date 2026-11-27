<?php

namespace App\Model\rpclinica;

use App\User;
use Illuminate\Database\Eloquent\Model;

class ProntuarioHabitos extends Model
{
    protected $table = "prontuario_habitos";
    protected $primaryKey = "cd_habito";

    protected $fillable = [
        "cd_habito",
        "habito",
        "cd_agendamento",
        "cd_paciente",
        "cd_usuario",
        'created_at',
        'updated_at',
        'deleted_at'
    ];

     public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }

}

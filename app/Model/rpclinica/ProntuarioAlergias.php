<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioAlergias extends Model
{
    protected $table = "prontuario_alergias";
    protected $primaryKey = "id";

    protected $fillable = [
        "id",
        "cd_agendamento",
        "cd_paciente",
        "alergia",
        "comentario",
        "cd_usuario",
        'created_at',
        'updated_at',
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

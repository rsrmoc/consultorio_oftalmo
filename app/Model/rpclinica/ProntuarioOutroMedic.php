<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioOutroMedic extends Model
{
    protected $table = "prontuario_outro_medic";
    protected $primaryKey = "id";

    protected $fillable = [
        "id",
        "descricao",
        "cd_agendamento",
        "cd_paciente",
        "cd_usuario",
        "tipo",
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

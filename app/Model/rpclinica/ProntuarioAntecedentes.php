<?php

namespace App\Model\rpclinica;

use App\User;
use Illuminate\Database\Eloquent\Model;

class ProntuarioAntecedentes extends Model
{
    protected $table = "prontuario_antecedentes";
    protected $primaryKey = "cd_antec_oft";

    protected $fillable = [
        "cd_antec_oft",
        "id_antecedente",
        "antecedente",
        "cd_agendamento",
        "cd_paciente",
        "situacao",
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

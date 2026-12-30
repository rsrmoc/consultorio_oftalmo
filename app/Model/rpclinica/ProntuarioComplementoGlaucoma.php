<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioComplementoGlaucoma extends Model
{
    protected $table = "prontuario_complemento_glaucoma";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "medicamentos",
        "anamnese",
        "sn_tratamento_previo",
        "relato_tratamento",
        "sn_incapaz",
        "cd_usuario",
    ];

    protected $casts = [
        "medicamentos" => "array",
        "sn_tratamento_previo" => "boolean",
        "sn_incapaz" => "boolean",
    ];

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

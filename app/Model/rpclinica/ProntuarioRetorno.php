<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioRetorno extends Model
{
    protected $table = "prontuario_retorno";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "dt_retorno",
        "cd_usuario",
    ];

    protected $casts = [
        "dt_retorno" => "date:Y-m-d",
    ];

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

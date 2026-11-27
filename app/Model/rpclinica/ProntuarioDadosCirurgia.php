<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioDadosCirurgia extends Model
{
    protected $table = "prontuario_dados_cirurgia";
    protected $primaryKey = "id";

    protected $fillable = [
        "id_cirurgia",
        "cirurgia",
        "cd_agendamento",
        "cd_paciente",
        "lateralidade",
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

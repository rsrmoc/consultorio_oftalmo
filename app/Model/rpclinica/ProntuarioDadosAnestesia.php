<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioDadosAnestesia extends Model
{
    protected $table = "prontuario_dados_anestesia";
    protected $primaryKey = "id";

    protected $fillable = [
        "id_anestesia",
        "anestesia",
        "anestesista",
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

<?php

namespace App\Model\rpclinica;

use App\User;
use Illuminate\Database\Eloquent\Model;

class ProntuarioCirurgiasAnteriores extends Model
{
    protected $table = "prontuario_cirurgias_anteriores";
    protected $primaryKey = "cd_cirg_ant_oft";

    protected $fillable = [
        "cd_cirg_ant_oft",
        "id_cirurgia",
        "cirurgia",
        "cd_agendamento",
        "cd_paciente",
        "lateralidade",
        "data",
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

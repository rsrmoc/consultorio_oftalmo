<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

/**
 * Orientações ao paciente adicionadas em um atendimento.
 */
class ProntuarioOrientacaoPaciente extends Model
{
    protected $table = "prontuario_orientacoes_paciente";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "id_modelo",
        "titulo",
        "conteudo",
        "pagina",
        "cd_usuario",
    ];

    protected $casts = [
        "pagina" => "integer",
    ];

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

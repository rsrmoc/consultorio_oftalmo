<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

/**
 * Laudos adicionados em um atendimento.
 */
class ProntuarioLaudo extends Model
{
    protected $table = "prontuario_laudos";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "id_modelo",
        "titulo",
        "conteudo",
        "observacao",
        "sn_exibir_nome",
        "cd_usuario",
    ];

    protected $casts = [
        "sn_exibir_nome" => "boolean",
    ];

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

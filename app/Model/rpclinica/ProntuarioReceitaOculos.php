<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioReceitaOculos extends Model
{
    protected $table = "prontuario_receita_oculos";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "esferico_od", "cilindrico_od", "eixo_od", "dp_od", "adicao_od", "vertice_od", "prisma_od", "base_od",
        "esferico_oe", "cilindrico_oe", "eixo_oe", "dp_oe", "adicao_oe", "vertice_oe", "prisma_oe", "base_oe",
        "sn_dist_vertice",
        "sn_prismaticas",
        "materia_prima",
        "tratamento",
        "tipo_lente",
        "instrucoes",
        "cd_usuario",
    ];

    protected $casts = [
        "sn_dist_vertice" => "boolean",
        "sn_prismaticas" => "boolean",
    ];

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

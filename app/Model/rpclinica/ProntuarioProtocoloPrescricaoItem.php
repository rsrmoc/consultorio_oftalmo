<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioProtocoloPrescricaoItem extends Model
{
    protected $table = "prontuario_protocolos_prescricao_itens";
    protected $primaryKey = "id";

    protected $fillable = [
        "id_protocolo",
        "id_medicamento",
        "titulo",
        "produto",
        "laboratorio",
        "apresentacao",
        "forma",
        "oftalmologico",
        "antimicrobiano",
        "controle_especial",
        "olho",
        "informar_olho",
        "via",
        "dose",
        "frequencia",
        "duracao",
        "quantidade",
        "orientacao_paciente",
        "ordem",
    ];

    protected $casts = [
        "oftalmologico" => "boolean",
        "antimicrobiano" => "boolean",
        "controle_especial" => "boolean",
        "informar_olho" => "boolean",
    ];

    public function protocolo()
    {
        return $this->belongsTo(ProntuarioProtocoloPrescricao::class, 'id_protocolo', 'id');
    }
}

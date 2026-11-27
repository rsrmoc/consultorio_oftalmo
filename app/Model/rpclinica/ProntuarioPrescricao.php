<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioPrescricao extends Model
{
    protected $table = "prontuario_prescricoes";
    protected $primaryKey = "id";

    protected $fillable = [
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
        "cd_agendamento",
        "cd_paciente",
        "cd_usuario",
    ];

    protected $casts = [
        "oftalmologico" => "boolean",
        "antimicrobiano" => "boolean",
        "controle_especial" => "boolean",
        "informar_olho" => "boolean",
    ];

    public function medicamento()
    {
        return $this->belongsTo(MedicamentoBase::class, 'id_medicamento', 'id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

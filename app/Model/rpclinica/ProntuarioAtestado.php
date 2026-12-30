<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioAtestado extends Model
{
    protected $table = "prontuario_atestados";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "sn_afastamento", "afast_data", "afast_cpf", "afast_periodo", "afast_cd_cid", "afast_ds_cid", "afast_locais",
        "sn_comparecimento", "comp_data", "comp_chegada", "comp_saida",
        "sn_acompanhante", "acomp_data", "acomp_nome", "acomp_cpf",
        "mais_informacoes",
        "cd_usuario",
    ];

    protected $casts = [
        "sn_afastamento" => "boolean",
        "sn_comparecimento" => "boolean",
        "sn_acompanhante" => "boolean",
        "afast_data" => "date:Y-m-d",
        "comp_data" => "date:Y-m-d",
        "acomp_data" => "date:Y-m-d",
        "afast_locais" => "array",
    ];

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

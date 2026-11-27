<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioLentesContato extends Model
{
    protected $table = "prontuario_lentes_contato";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "sn_gelatinosa",
        "sn_rigida",
        "gel_esferico_od", "gel_cilindrico_od", "gel_eixo_od", "gel_adicao_od", "gel_av_od",
        "gel_esferico_oe", "gel_cilindrico_oe", "gel_eixo_oe", "gel_adicao_oe", "gel_av_oe",
        "rig_modelo_od", "rig_curva_base_od", "rig_diametro_od", "rig_grau_od", "rig_fabricante_od", "rig_av_od",
        "rig_modelo_oe", "rig_curva_base_oe", "rig_diametro_oe", "rig_grau_oe", "rig_fabricante_oe", "rig_av_oe",
        "gel_marca",
        "gel_orientacao",
        "rig_orientacao",
        "cd_usuario",
    ];

    protected $casts = [
        "sn_gelatinosa" => "boolean",
        "sn_rigida" => "boolean",
    ];

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

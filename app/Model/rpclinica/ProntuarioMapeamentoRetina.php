<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioMapeamentoRetina extends Model
{
    protected $table = 'prontuario_mapeamento_retina';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'sn_simplificado',
        'vitreo_od',
        'vitreo_oe',
        'disco_optico_od',
        'disco_optico_oe',
        'escavacao_od',
        'escavacao_oe',
        'macula_od',
        'macula_oe',
        'vasos_od',
        'vasos_oe',
        'retina_od',
        'retina_oe',
        'hip_diag_od',
        'hip_diag_oe',
        'od',
        'oe',
        'cd_usuario',
        'created_at',
        'updated_at'

    ];

    function usuario()
    {
        return $this->belongsTo('App\Model\rpclinica\Usuario', 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }



}

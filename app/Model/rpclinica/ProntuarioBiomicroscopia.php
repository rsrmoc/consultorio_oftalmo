<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioBiomicroscopia extends Model
{
    protected $table = 'prontuario_biomicroscopia';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'sn_simplificado',
        'cilios_od',
        'cilios_oe',
        'conjuntiva_od',
        'conjuntiva_oe',
        'cornea_od',
        'cornea_oe',
        'camara_od',
        'camara_oe',
        'iris_od',
        'iris_oe',
        'pupila_od',
        'pupila_oe',
        'cristalino_od',
        'cristalino_oe',
        'vitreo_od',
        'vitreo_oe',
        'biomicroscopia_od',
        'biomicroscopia_oe',
        'padrao_od',
        'padrao_oe',
        'cd_usuario',
        'created_at',
        'updated_at',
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

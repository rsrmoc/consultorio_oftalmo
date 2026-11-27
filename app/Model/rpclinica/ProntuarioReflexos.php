<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioReflexos extends Model
{
    protected $table = 'prontuario_reflexos';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'fotomotor_direto_od',
        'fotomotor_direto_oe',
        'consensual_od',
        'consensual_oe',
        'dpar_od',
        'dpar_oe',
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

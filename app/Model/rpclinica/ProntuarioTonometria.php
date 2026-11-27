<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioTonometria extends Model
{
    protected $table = 'prontuario_tonometria';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'cd_aparelho',
        'horario',
        'od',
        'oe',
        'cd_usuario',
        'created_at',
        'updated_at'
    ];

    function usuario()
    {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }

}

<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioOctMacula extends Model
{
    protected $table = 'prontuario_oct_macula';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'resultado_od',
        'obs_od',
        'resultado_oe',
        'obs_oe',
        'cd_usuario',
        'created_at',
        'updated_at'


    ];

    function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo(Agendamento::class, 'cd_agendamento', 'cd_agendamento');
    }

}

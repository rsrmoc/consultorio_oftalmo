<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioRefracoes extends Model
{
    protected $table = 'prontuario_refracoes';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'cd_exame',
        'esferico_od',
        'esferico_oe',
        'cilindrico_od',
        'cilindrico_oe',
        'eixo_od',
        'eixo_oe',
        'adicao_od',
        'adicao_oe',
        'dp_od',
        'dp_oe',
        'av_od',
        'av_oe',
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

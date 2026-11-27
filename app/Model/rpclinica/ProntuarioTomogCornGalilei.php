<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioTomogCornGalilei extends Model
{
    protected $table = 'prontuario_tomog_corn_galilei';
    protected $primaryKey = 'id';


    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'astigmatismo_d',
        'astigmatismo_e',
        'curvo_d',
        'curvo_e',
        'plano_d',
        'plano_e',
        'fino_d',
        'fino_e',
        'kappa_d',
        'kappa_e',
        'kpi_d',
        'kpi_e',
        'kmax_d',
        'kmax_e',
        'kmedio_d',
        'kmedio_e',
        'laudo_d',
        'laudo_e',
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
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }

}

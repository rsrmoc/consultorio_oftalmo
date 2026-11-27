<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioPressaoIntraocular extends Model
{
    protected $table = 'prontuario_pressao_intraocular';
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
        return $this->belongsTo('App\Model\rpclinica\Usuario', 'cd_usuario', 'cd_usuario');
    }

    function aparelho()
    {
        return $this->belongsTo('App\Model\rpclinica\AparelhoMedicao', 'cd_aparelho', 'cd_aparelho');
    }

    function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }


}

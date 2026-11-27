<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioCurvaTensional extends Model
{
    protected $table = 'prontuario_curva_tensional';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'cd_aparelho',
        'ds_laudo',
        'cd_usuario',
        'created_at',
        'updated_at'

    ];

    function horas()
    {
        return $this->hasMany(ProntuarioCurvaTensionalHora::class, 'id_curva', 'id');
    }

    function aparelho()
    {
        return $this->belongsTo(AparelhoMedicao::class, 'cd_aparelho', 'cd_aparelho');
    }

    function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo(Agendamento::class, 'cd_agendamento', 'cd_agendamento');
    }

}

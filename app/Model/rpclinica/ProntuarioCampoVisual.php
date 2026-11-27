<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioCampoVisual extends Model
{
    protected $table = 'prontuario_campo_visual';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'id_aparelho',
        'md_d',
        'md_e',
        'psd_d',
        'psd_e',
        'laudo_d',
        'laudo_e',
        'obs',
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

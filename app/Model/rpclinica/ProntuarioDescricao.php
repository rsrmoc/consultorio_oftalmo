<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioDescricao extends Model
{
    protected $table = 'prontuario_descricao';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'cd_exame_olho',
        'ds_exame',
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

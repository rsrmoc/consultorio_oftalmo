<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioOlhos extends Model
{
    protected $table = 'prontuario_olhos';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'cd_exame_olho',
        'od',
        'oe',
        'descricao',
        'cd_usuario',
        'created_at',
        'updated_at'
    ];

    public function usuario()
    {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }

}

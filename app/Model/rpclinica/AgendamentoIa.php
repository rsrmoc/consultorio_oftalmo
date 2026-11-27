<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AgendamentoIa extends Model
{
    protected $table = 'agendamento_ia';
    protected $primaryKey = 'cd_agendamento_ia';

    protected $fillable = [
        'cd_agendamento_ia',
        'cd_agendamento',
        'ia',
        'tipo',
        'conteudo',
        'cd_usuario',
        'created_at',
        'updated_at',
    ];

    public function agendamento() {
        return $this->hasMany(Agendamento::class, "cd_agendamento", "cd_agendamento");
    }
    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

}

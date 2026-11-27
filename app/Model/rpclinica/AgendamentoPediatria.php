<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgendamentoPediatria extends Model
{
    use SoftDeletes;

    protected $table = 'agendamento_pediatria';

    protected $fillable = [
        'cd_agendamento',
        'tipo',
        'idade',
        'valor',
        'cd_usuario',
    ];

    public function tab_agendamento()
    {
        return $this->hasOne(Agendamento::class, 'cd_agendamento', 'cd_agendamento');
    }

    public function tab_usuario()
    {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
}

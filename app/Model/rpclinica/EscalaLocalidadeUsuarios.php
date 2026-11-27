<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscalaLocalidadeUsuarios extends Model
{

    protected $table = 'escala_localidade_usuarios';
    protected $primaryKey = 'cd_escala_localidade_user';

    protected $fillable = [
        'cd_escala_localidade_user',
        'cd_escala_localidade',
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function user() {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

}

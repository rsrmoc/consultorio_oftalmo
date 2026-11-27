<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscalaConfig extends Model
{
    use SoftDeletes;

    protected $table = 'escala_config';
    protected $primaryKey = 'cd_escala_config';

    protected $fillable = [
        'cd_escala_config',
        'processo',
        'tp_envio', 
        'nr_dias', 
        'cd_usuario', 
        'created_at',
        'updated_at',
        'deleted_at'
    ];
 
    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
 
}

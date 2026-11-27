<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AssasModelo extends Model
{

    protected $table = 'assas_modelo';
    protected $primaryKey = 'cd_modelo';

    protected $fillable = [
        'cd_modelo',
        'nm_modelo',
        'conteudo',
        'cd_usuario', 
        'created_at',
        'updated_at', 
    ];


}

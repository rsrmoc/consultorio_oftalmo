<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProntuarioCirurgias extends Model
{

    use SoftDeletes;
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $table = 'prontuario_cirurgias';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'id_legado',
        'descricao',
        'created_at',
        'nm_categoria',
        'updated_at',
        'deleted_at'

    ];


}

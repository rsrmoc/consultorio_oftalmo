<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AparelhoCeratometria extends Model
{
    protected $table = 'aparelho_ceratometria';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'nm_aparelho',
        'sn_ativo',
        'created_at',
        'updated_at'

    ];


}

<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AparelhoMedicao extends Model
{
    protected $table = 'aparelho_medicao';
    protected $primaryKey = 'cd_aparelho';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'cd_aparelho',
        'nm_aparelho',
        'created_at',
        'updated_at'

    ];



}

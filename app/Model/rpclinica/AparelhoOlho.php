<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AparelhoOlho extends Model
{
    protected $table = 'Aparelho_olho';
    protected $primaryKey = 'id_aparelho';
    public $incrementing = false;
    protected $keyType = 'string';


    protected $fillable = [
        'id_aparelho',
        'nm_aparelho',
        'sn_ativo',
        'created_at',
        'updated_at'

    ];


}

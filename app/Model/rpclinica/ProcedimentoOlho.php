<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcedimentoOlho extends Model
{
    use SoftDeletes;

    protected $table = "procedimento_olhos";
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "id",
        "laboratory",
        "medicine",
        "medication_type",
        "presentation",
    ];

}

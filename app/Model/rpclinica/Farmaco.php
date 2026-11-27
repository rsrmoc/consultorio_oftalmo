<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Farmaco extends Model
{
    use SoftDeletes;

    protected $table = "farmacos";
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

<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anestesias extends Model
{
    use SoftDeletes;

    protected $table = "anestesias";
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "id",
        "nm_anestesia",
        "created_at",
        "updated_at",
        "deleted_at",
    ];

}

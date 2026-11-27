<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExameOftalmo extends Model
{
    use SoftDeletes;

    protected $table = "exames_oftalmo";
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = "string";

    protected $fillable = [
        "id",
        "nm_exame",
    ];
}

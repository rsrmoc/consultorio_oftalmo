<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class Alergias extends Model
{
    protected $table = "alergias";
    protected $primaryKey = "id";

    protected $fillable = [
        "id", 
        "descricao", 
        'created_at',
        'updated_at',
    ];

 
}

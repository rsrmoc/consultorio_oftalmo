<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AntecedentesOftalmologicos extends Model
{
    protected $table = 'antecedentes_oftalmologicos';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'descricao', 
        'created_at',
        'updated_at'
    ];
}

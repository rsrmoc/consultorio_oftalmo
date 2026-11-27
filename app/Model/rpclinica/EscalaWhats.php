<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscalaWhats extends Model
{
    use SoftDeletes;

    protected $table = 'escala_whats';
    protected $primaryKey = 'cd_escala_whats';

    protected $fillable = [
        'cd_escala_whats',
        'key',
        'link',
        'ativo',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}

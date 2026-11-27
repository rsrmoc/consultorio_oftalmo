<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bula extends Model
{
    protected $table = 'bulas';

    protected $guarded = [];

    protected $casts = [
        'secoes'     => 'array',
        'revisada'   => 'boolean',
        'baixada_em' => 'datetime',
    ];
}

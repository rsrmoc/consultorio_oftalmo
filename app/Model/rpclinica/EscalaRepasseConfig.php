<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Database\Eloquent\Builder;
use App\Model\Support\ModelPossuiLogs;

class EscalaRepasseConfig extends Model
{ 

    protected $table = 'escala_repasse_config';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'perc_nf',
        'cd_usuario', 
        'created_at',
        'updated_at',
        'deleted_at'
    ];

  
 
}

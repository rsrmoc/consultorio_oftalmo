<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItPrescricao extends Model
{
    use SoftDeletes;

    protected $table = 'it_prescricao';
    protected $primaryKey = 'cd_it_prescricao';

    protected $fillable = [
        'cd_it_prescricao',
        'nm_item',
        'cd_local',
        'sn_ativo',
        'ordem',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}

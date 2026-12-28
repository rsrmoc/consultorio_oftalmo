<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelos (biblioteca) de laudo médico.
 */
class LaudoMedico extends Model
{
    protected $table = "laudos_medico";
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "id",
        "nm_laudo",
        "template",
    ];
}

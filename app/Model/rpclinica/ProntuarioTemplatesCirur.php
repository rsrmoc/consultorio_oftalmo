<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProntuarioTemplatesCirur extends Model
{
    use SoftDeletes;

    protected $table = "prontuario_templates_cirur";
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "id",
        "professional_id",
        "name",
        "template",
        "active",
        "created_at",
        "updated_at",
        "deleted_at"
    ];

}

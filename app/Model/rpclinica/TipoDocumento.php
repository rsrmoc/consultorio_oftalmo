<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoDocumento extends Model {

    protected $table ='tipo_documento';
    protected $primaryKey = 'cd_tipo_doc';

    protected $fillable = [
        'cd_tipo_doc',
        'nm_tipo_doc',
        'sn_ativo',
        'cd_usuario',
        'created_at',
        'updated_at'
    ];
}

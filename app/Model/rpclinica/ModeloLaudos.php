<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use App\Model\Support\ModelPossuiLogs;

class ModeloLaudos extends Model {

    use ModelPossuiLogs;

    protected $table = 'modelo_laudos';
    protected $primaryKey = 'cd_modelo_laudo';

    protected $fillable = [
        'cd_modelo_laudo',
        'nm_modelo',
        'cod_proc',
        'nm_proc',
        'ds_diag',
        'cid',
        'resumo',
        'justificativa',
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

 
}

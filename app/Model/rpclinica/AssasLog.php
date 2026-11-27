<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AssasLog extends Model
{

    protected $table = 'assas_logs';
    protected $primaryKey = 'cd_log';

    protected $fillable = [
        'cd_log',
        'tipo',
        'id',
        'sn_file',
        'conteudo',
        'celular',
        'cliente',
        'nm_cliente',
        'status',
        'id_whast',
        'dt_envio', 
        'valor',
        'dt_vencimento',
        'obs',
        'created_at',
        'updated_at',
        'deleted_at',
    ];


}

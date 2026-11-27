<?php

namespace App\Model\rpclinica;
use Illuminate\Database\Eloquent\Model;

class CentralLaudosLogs extends Model
{

    protected $table = 'central_laudo_logs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento_item',
        'cd_agendamento_hist',
        'conteudo',
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at'
    ];



}

<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AppLog extends Model {
    protected $table = 'app_log';
    protected $primaryKey = 'cd_log';

    protected $fillable = [
        'cd_log',
        'rota',
        'app_name',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}

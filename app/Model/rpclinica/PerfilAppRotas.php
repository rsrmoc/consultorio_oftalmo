<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class PerfilAppRotas extends Model
{
    protected $table = "perfil_app_rotas";
    protected $primaryKey = "cd_perfil_rota_app";

    protected $fillable = [
        "cd_perfil_rota_app",
        "cd_perfil_app",
        "rota",
        'created_at',
        'updated_at'
    ];


}

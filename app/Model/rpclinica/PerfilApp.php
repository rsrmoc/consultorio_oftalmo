<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class PerfilApp extends Model
{
    protected $table = "perfil_app";
    protected $primaryKey = "cd_perfil_app";

    protected $fillable = [
        "cd_perfil_app",
        "nm_perfil",
        "sn_visualizar",
        "sn_ativo",
        'created_at',
        'updated_at'
    ];

    public function isRota(string $rota): bool {
        return $this->rotas->where('nm_rota', $rota)->first() ? true : false;
    }

    public function rotas() {
        return $this->hasMany(PerfilAppRotas::class, 'cd_perfil_app', 'cd_perfil_app');
    }
}

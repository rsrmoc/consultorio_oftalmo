<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProcedimentoValor extends Model
{
    protected $table = "procedimento_valor";
    protected $primaryKey = "cd_proc_valor";

    protected $fillable = [
        "cd_proc_valor",
        "cd_proc",
        "vl_proc",
        "sn_ativo",
        "cd_usuario",
        "dt_vigencia", 
        "created_at",
        "updated_at",
        "deleted_at" 
    ];

    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
}

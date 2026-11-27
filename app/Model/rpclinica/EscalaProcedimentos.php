<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class EscalaProcedimentos extends Model
{ 

    protected $table = 'escala_procedimentos';
    protected $primaryKey = 'cd_escala_proc';

    protected $fillable = [
        'cd_escala_proc',
        'cd_escala',
        'cd_proc',
        'cod_proc',
        'nm_proc',
        'vl_proc',
        'cd_proc_valor',
        'qtde', 
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at', 
    ];
 
    public function escala_medica() {
        return $this->hasOne(EscalaMedica::class, 'cd_escala_medica', 'cd_escala');
    }
    
    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
}

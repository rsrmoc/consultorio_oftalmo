<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoAjuste extends Model
{
    protected $table = 'Solicitacao_ajuste';
    protected $primaryKey = 'cd_ajuste';

    const UPDATED_AT = null;

    protected $fillable = [
        'cd_ajuste',
        'dt_ajuste',
        'cd_estoque',
        'nr_documento',
        'cd_motivo_ajuste',
        'tp_ajuste',
        'cd_usuario',
        'created_at',
        'updated_at'
    ];

    public function estoque() {
        return $this->hasOne(Estoque::class, 'cd_estoque', 'cd_estoque');
    }

    public function motivo() {
        return $this->hasOne(Motivo::class, 'cd_motivo', 'cd_motivo_ajuste');
    }

    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    public function itens() {
        return $this->hasMany(SolicitacaoAjusteProd::class, 'cd_ajuste', 'cd_ajuste');
    }
}

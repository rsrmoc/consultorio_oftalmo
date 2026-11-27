<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoTransferencia extends Model
{
    protected $table = 'solicitacao_transferencia';
    protected $primaryKey = 'cd_solicitacao_transferencia';

    const UPDATED_AT = null;

    protected $fillable = [
        'cd_solicitacao_transferencia',
        'dt_transferencia',
        'cd_estoque_origem',
        'cd_estoque_destino',
        'cd_usuario',
        'created_at',
        'updated_at'
    ];

    public function estoqueOrigem() {
        return $this->hasOne(Estoque::class, 'cd_estoque', 'cd_estoque_origem');
    }

    public function estoqueDestino() {
        return $this->hasOne(Estoque::class, 'cd_estoque', 'cd_estoque_destino');
    }

    public function itens() {
        return $this->hasMany(SolicitacaoTransferenciaProd::class, 'cd_solicitacao_transferencia', 'cd_solicitacao_transferencia');
    }

}

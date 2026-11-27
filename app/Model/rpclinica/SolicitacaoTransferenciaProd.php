<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoTransferenciaProd extends Model
{
    protected $table = 'solicitacao_transferencia_prod';
    protected $primaryKey = 'cd_solicitacao_transferencia_prod';

    const UPDATED_AT = null;

    protected $fillable = [
        'cd_solicitacao_transferencia_prod',
        'cd_solicitacao_transferencia',
        'cd_produto',
        'cd_unidade',
        'cd_lote_produto',
        'qtde',
        'cd_usuario',
        'created_at',
        'updated_at'
    ];

    public function produto() {
        return $this->hasOne(Produto::class, 'cd_produto', 'cd_produto');
    }

    public function unidade() {
        return $this->hasOne(ProdutoUnidade::class, 'cd_produto_unid', 'cd_unidade');
    }

}

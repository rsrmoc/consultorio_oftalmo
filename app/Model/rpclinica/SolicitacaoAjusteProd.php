<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoAjusteProd extends Model
{
    protected $table = 'Solicitacao_ajuste_prod';
    protected $primaryKey = 'cd_ajuste_pro';

    const UPDATED_AT = null;

    protected $fillable = [
        'cd_ajuste_pro',
        'cd_ajuste',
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

    public function lote() {
        return $this->hasOne(ProdutoLote::class, 'cd_lote', 'cd_lote_produto');
    }

    public function unidade() {
        return $this->hasOne(ProdutoUnidade::class, 'cd_produto_unid', 'cd_unidade');
    }

}

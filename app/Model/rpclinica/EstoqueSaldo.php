<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstoqueSaldo extends Model
{
    protected $table = 'estoque_saldo';
    protected $primaryKey = 'cd_estoque_saldo';

    public $timestamps = false;

    protected $fillable = [
        'cd_estoque_saldo',
        'cd_estoque',
        'cd_produto',
        'cd_unidade',
        'cd_lote_produto',
        'qtde',
        'cd_usuario',
        'ultima_entrada',
        'usuario_entrada',
        'dt_mov_entrada',
        'ultima_saida',
        'usuario_saida',
        'dt_mov_saida',
        'created_at',
        'updated_at',

    ];

    public function estoque() {
        return $this->hasOne(Estoque::class, 'cd_estoque', 'cd_estoque');
    }
    public function produto() {
        return $this->hasOne(Produto::class, 'cd_produto', 'cd_produto');
    }

    public function unidade() {
        return $this->hasOne(ProdutoUnidade::class, 'cd_produto_unid', 'cd_unidade');
    }

    public function lote() {
        return $this->hasOne(ProdutoLote::class, 'cd_lote', 'cd_lote_produto');
    }

}

<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstoqueMov extends Model
{
    protected $table = 'estoque_mov';
    protected $primaryKey = 'cd_estoque_mov';

    public $timestamps = false;

    protected $fillable = [
        'cd_estoque_mov',
        'cd_movimento',
        'tp_movimento',
        'movimento',
        'cd_usuario',
        'cd_estoque_saldo',
        'cd_estoque',
        'cd_produto',
        'cd_unidade',
        'cd_lote_produto',
        'qtde',
        'created_at',
        'updated_at',

    ];

    public function estoque() {
        return $this->hasOne(Estoque::class, 'cd_estoque', 'cd_estoque');
    }

    public function fornecedor() {
        return $this->hasOne(Fornecedor::class, 'cd_fornecedor', 'cd_fornecedor');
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

    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
}

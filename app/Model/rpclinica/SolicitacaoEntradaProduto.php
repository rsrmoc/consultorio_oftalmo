<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoEntradaProduto extends Model
{
    protected $table = 'solicitacao_ent_prod';
    protected $primaryKey = 'cd_entrada_produto';

    public $timestamps = false;

    protected $fillable = [
        'cd_solicitacao',
        'cd_produto',
        'cd_unidade',
        'cd_lote_produto',
        'qtde',
        'valor',
        'dt_lancamento',
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

        public function entrada() {
            return $this->hasOne(SolicitacaoEntrada::class, 'cd_solicitacao', 'cd_solicitacao');
        }
        public function loteProduto() {
            return $this->hasOne(ProdutoLote::class, 'cd_lote', 'cd_lote_produto');
        }

        public function unidadeProduto() {
            return $this->hasOne(ProdutoUnidade::class, 'cd_produto_unid', 'cd_unidade');
        }}

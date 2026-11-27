<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProdutoUnidade extends Model
{

    protected $table = 'produto_unidade';
    protected $primaryKey = 'cd_produto_unid';

    protected $fillable = [
        'cd_produto_unid',
        'cd_unidade',
        'nm_unidade',
        'sn_ativo',
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}

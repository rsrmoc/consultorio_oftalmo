<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProdutoOlho extends Model
{
    protected $table = "produto_olho";
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "id",
        "item_id",
        "nm_produto",
        "created_at",
        "updated_at",
    ];

}

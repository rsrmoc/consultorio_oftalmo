<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioMenu extends Model
{
    protected $table = 'prontuario_menu';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'menu',
        'order_menu',
        'sn_exame',
        'created_at',
        'updated_at'
    ];

    public function itens() {
        return $this->hasMany(ProntuarioMenuItens::class, 'cd_menu', 'id')
        ->where('sn_ativo','S')
        ->orderBy('order_item');
    }
}

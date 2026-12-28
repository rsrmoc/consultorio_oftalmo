<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioMenuItens extends Model
{
    protected $table = 'prontuario_menu_itens';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_menu', 
        'itens',
        'order_item',
        'title',
        'div_id',
        'created_at',
        'updated_at'
    ];


    public function itens_perfil() {
        return $this->hasOne(ProntuarioPerfilItens::class, 'id_menu_item', 'id');
    }


}

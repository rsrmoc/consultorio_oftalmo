<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioPerfilItens extends Model
{
    protected $table = 'Prontuario_perfil_itens';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'id_perfil',
        'id_menu_item',
        'cd_usuario',
        'sn_clinica',
        'created_at',
        'updated_at'

    ];

}

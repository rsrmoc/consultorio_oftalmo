<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioTriagem extends Model
{
    protected $table = 'prontuario_triagem';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'arquivo',
        'obs',
        'cd_menu_item',
        'cd_usuario',
        'created_at',
        'updated_at'

    ];

    public function item() {
        return $this->belongsTo(ProntuarioMenuItens::class, 'cd_menu', 'cd_menu_item')
        ->where('sn_ativo','S')
        ->orderBy('order_item');
    }
}

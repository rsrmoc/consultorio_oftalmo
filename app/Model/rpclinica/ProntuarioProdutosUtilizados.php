<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioProdutosUtilizados extends Model
{
    protected $table = "prontuario_produtos_utilizados";
    protected $primaryKey = "id";

    protected $casts = [
        'quantidade' => 'float',
    ];

    protected $fillable = [
        "id_produto",
        "produto",
        "quantidade",
        "cd_agendamento",
        "cd_paciente",
        "cd_usuario",
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }
}

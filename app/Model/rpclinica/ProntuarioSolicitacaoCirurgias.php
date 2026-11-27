<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioSolicitacaoCirurgias extends Model
{
    protected $table = "prontuario_solicitacao_cirurgias";
    protected $primaryKey = "id";

    protected $fillable = [
        "id_cirurgia",
        "cirurgia",
        "lateralidade",
        "comentario",
        "pagina",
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

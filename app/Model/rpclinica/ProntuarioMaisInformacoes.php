<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioMaisInformacoes extends Model
{
    protected $table = "prontuario_mais_informacoes";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "conteudo",
        "cd_usuario",
    ];
}

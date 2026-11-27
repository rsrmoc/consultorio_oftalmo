<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioTemplateTratamento extends Model
{

    protected $table = "prontuario_templates_tratamento";
    protected $primaryKey = "id";

    protected $fillable = [
        "nome",
        "conteudo",
        "cd_usuario",
    ];

}

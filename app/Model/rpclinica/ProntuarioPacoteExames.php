<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioPacoteExames extends Model
{
    protected $table = "prontuario_pacotes_exames";
    protected $primaryKey = "id";

    protected $fillable = [
        "nome",
        "observacao",
        "cd_usuario",
    ];

    public function itens()
    {
        return $this->hasMany(ProntuarioPacoteExamesItem::class, 'id_pacote', 'id');
    }
}

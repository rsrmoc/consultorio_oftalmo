<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioPacoteExamesItem extends Model
{
    protected $table = "prontuario_pacotes_exames_itens";
    protected $primaryKey = "id";

    protected $fillable = [
        "id_pacote",
        "id_exame",
        "exame",
        "lateralidade",
        "comentario",
    ];

    public function pacote()
    {
        return $this->belongsTo(ProntuarioPacoteExames::class, 'id_pacote', 'id');
    }
}

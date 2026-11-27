<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioTratamentoDose extends Model
{

    protected $table = "prontuario_tratamentos_doses";
    protected $primaryKey = "id";

    protected $fillable = [
        "id_tratamento",
        "ordem",
        "via",
        "tipo_laser",
        "id_farmaco",
        "farmaco",
        "id_procedimento",
        "procedimento",
        "lateralidade",
        "situacao",
    ];

    public function tratamento()
    {
        return $this->belongsTo(ProntuarioTratamento::class, 'id_tratamento');
    }

}

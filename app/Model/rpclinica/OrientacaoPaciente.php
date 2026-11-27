<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelos (biblioteca) de orientação ao paciente.
 * Registros sem clinic_id e sem professional_id são modelos padrão do sistema (somente leitura).
 */
class OrientacaoPaciente extends Model
{
    protected $table = "orientacoes_paciente";
    protected $primaryKey = "id";
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        "id",
        "name",
        "template",
        "clinic_id",
        "professional_id",
    ];

    protected $appends = ['sistema'];

    public function getSistemaAttribute()
    {
        return empty($this->clinic_id) && empty($this->professional_id);
    }
}

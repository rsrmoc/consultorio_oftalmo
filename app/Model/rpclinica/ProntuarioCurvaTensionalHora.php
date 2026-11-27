<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioCurvaTensionalHora extends Model
{
    protected $table = 'prontuario_curva_tensional_hora';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'id_curva',
        'horario',
        'od',
        'oe',
        'cd_usuario',
        'created_at',
        'updated_at'

    ];

    function curva()
    {
        return $this->belongsTo(ProntuarioCurvaTensional::class, 'id_curva', 'id');
    }

    function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

}

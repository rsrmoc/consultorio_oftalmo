<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioCeratometria extends Model
{
    protected $table = 'prontuario_ceratometria';
    protected $primaryKey = 'id';
    const UPDATED_AT = 'upated_at';

    protected $fillable = [
    'id',
    'cd_agendamento',
    'cd_paciente',
    'id_aparelho_ceratometria',
    'k1_curvatura_d',
    'k1_curvatura_e',
    'k1_eixo_d',
    'k1_eixo_e',
    'k2_curvatura_d',
    'k2_curvatura_e',
    'k2_eixo_d',
    'k2_eixo_e',
    'cilindro_curvatura_d',
    'cilindro_curvatura_e',
    'cilindro_eixo_d',
    'cilindro_eixo_e',
    'kmax_d',
    'kmax_e',
    'impressao_d',
    'impressao_e',
    'cd_usuario',
    'created_at',
    'upated_at'

    ];

    function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo(Agendamento::class, 'cd_agendamento', 'cd_agendamento');
    }

    function aparelho_ceratometria()
    {
        return $this->belongsTo(AparelhoCeratometria::class, 'id_aparelho_ceratometria', 'id');
    }

}

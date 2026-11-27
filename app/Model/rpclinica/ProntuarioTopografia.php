<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioTopografia extends Model
{
    protected $table = 'Prontuario_topografia';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'sn_simplificada',
        'cd_aparelho_olho',
        'k1_curvatura_d',
        'k1_raio_d',
        'k1_eixo_d',
        'k1_curvatura_e',
        'k1_raio_e',
        'k1_eixo_e',
        'k2_curvatura_d',
        'k2_raio_d',
        'k2_eixo_d',
        'k2_curvatura_e',
        'k2_raio_e',
        'k2_eixo_e',
        'kmax_curvatura_d',
        'kmax_raio_d',
        'kmax_eixo_d',
        'kmax_curvatura_e',
        'kmax_raio_e',
        'kmax_eixo_e',
        'cilindro_d',
        'cilindro_e',
        'kmedio_d',
        'kmedio_e',
        'esp_cornea_d',
        'esp_cornea_e',
        'pupila_d',
        'pupila_e',
        'cornea_d',
        'cornea_e',
        'kappa_d',
        'kappa_e',
        'nasal_d',
        'nasal_e',
        'temporal_d',
        'temporal_e',
        'kpi_d',
        'kpi_e',
        'impressao_d',
        'impressao_e',
        'cd_usuario',
        'created_at',
        'updated_at'


    ];

    function usuario()
    {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }

    function aparelhoOlho()
    {
        return $this->hasOne(AparelhoOlho::class, 'id_aparelho', 'cd_aparelho_olho');
    }

}

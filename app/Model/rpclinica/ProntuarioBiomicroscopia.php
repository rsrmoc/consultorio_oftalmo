<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioBiomicroscopia extends Model
{
    protected $table = 'prontuario_biomicroscopia';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'sn_simplificado',
        'cilios_od',
        'cilios_oe',
        'conjuntiva_od',
        'conjuntiva_oe',
        'cornea_od',
        'cornea_oe',
        'camara_od',
        'camara_oe',
        'iris_od',
        'iris_oe',
        'pupila_od',
        'pupila_oe',
        'cristalino_od',
        'cristalino_oe',
        'vitreo_od',
        'vitreo_oe',
        'biomicroscopia_od',
        'biomicroscopia_oe',
        'padrao_od',
        'padrao_oe',
        'cd_usuario',
        'created_at',
        'updated_at',
    ];

    function usuario()
    {
        return $this->belongsTo('App\Model\rpclinica\Usuario', 'cd_usuario', 'cd_usuario');
    }
    function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }

    /**
     * Linhas para impressão: [rótulo, olho direito, olho esquerdo].
     * Segue o modo da tela (simplificado = um resultado por olho; completo = por estrutura)
     * e só traz as linhas com algum valor.
     */
    function linhasImpressao(): array
    {
        $estruturas = $this->sn_simplificado === 'S'
            ? ['padrao' => 'Resultado']
            : [
                'cilios' => 'Cílios e pálpebras',
                'conjuntiva' => 'Conjuntiva',
                'cornea' => 'Córnea',
                'camara' => 'Câmara anterior',
                'iris' => 'Íris',
                'pupila' => 'Pupila',
                'cristalino' => 'Cristalino',
                'vitreo' => 'Vítreo anterior',
                'biomicroscopia' => 'Biomicroscopia de fundo',
            ];
        $preenchido = function ($v) { return $v !== null && trim((string) $v) !== ''; };
        $linhas = [];
        foreach ($estruturas as $campo => $rotulo) {
            $od = $this->{$campo . '_od'};
            $oe = $this->{$campo . '_oe'};
            if ($preenchido($od) || $preenchido($oe)) $linhas[] = [$rotulo, $od, $oe];
        }
        return $linhas;
    }
}

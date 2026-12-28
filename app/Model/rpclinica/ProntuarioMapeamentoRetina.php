<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioMapeamentoRetina extends Model
{
    protected $table = 'prontuario_mapeamento_retina';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'cd_agendamento',
        'cd_paciente',
        'sn_simplificado',
        'vitreo_od',
        'vitreo_oe',
        'disco_optico_od',
        'disco_optico_oe',
        'escavacao_od',
        'escavacao_oe',
        'macula_od',
        'macula_oe',
        'vasos_od',
        'vasos_oe',
        'retina_od',
        'retina_oe',
        'hip_diag_od',
        'hip_diag_oe',
        'od',
        'oe',
        'cd_usuario',
        'created_at',
        'updated_at'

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
        $campos = $this->sn_simplificado === 'S'
            ? ['Resultado' => ['od', 'oe']]
            : [
                'Vítreo' => ['vitreo_od', 'vitreo_oe'],
                'Disco óptico' => ['disco_optico_od', 'disco_optico_oe'],
                'Escavação' => ['escavacao_od', 'escavacao_oe'],
                'Mácula' => ['macula_od', 'macula_oe'],
                'Vasos' => ['vasos_od', 'vasos_oe'],
                'Retina' => ['retina_od', 'retina_oe'],
                'Hipótese diagnóstica' => ['hip_diag_od', 'hip_diag_oe'],
            ];
        $preenchido = function ($v) { return $v !== null && trim((string) $v) !== ''; };
        $linhas = [];
        foreach ($campos as $rotulo => [$colOd, $colOe]) {
            if ($preenchido($this->{$colOd}) || $preenchido($this->{$colOe})) {
                $linhas[] = [$rotulo, $this->{$colOd}, $this->{$colOe}];
            }
        }
        return $linhas;
    }


}

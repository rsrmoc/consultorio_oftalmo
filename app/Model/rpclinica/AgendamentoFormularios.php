<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use App\Model\Support\ModelPossuiLogs;

class AgendamentoFormularios extends Model {

    use ModelPossuiLogs;

    protected $table = 'agendamento_formularios';
    protected $primaryKey = 'cd_formulario';

    protected $fillable = [
        'cd_formulario',
        'cd_agendamento',
        'cd_profissional',
        'tp_formulario',
        'dt_formulario',
        'conteudo',
        'cirurgia',
        'dt_inicio_cirurgia',
        'dt_fim_cirurgia',
        'anestesista',
        'cirurgiao',
        'tp_anestesia',
        'dt_inicio_anestesia',
        'dt_fim_anestesia',
        'cd_usuario',
        'created_at',
        'updated_at',
    ];

    public function agendamento() {
        return $this->hasOne(Agendamento::class, 'cd_agendamento', 'cd_agendamento');
    }

    public function profissional() {
        return $this->hasOne(Profissional::class, 'cd_profissional', 'cd_profissional');
    }

    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
}

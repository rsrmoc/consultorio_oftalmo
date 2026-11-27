<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use App\Model\Support\ModelPossuiLogs;

class AgendamentoItPrescricao extends Model {

    use ModelPossuiLogs;

    protected $table = 'agendamento_itprescricao';
    protected $primaryKey = 'cd_itprescricao';

    protected $fillable = [
        'cd_itprescricao',
        'cd_agendamento',
        'cd_prescricao',
        'cd_item',
        'ds_item',
        'vl_via',
        'vl_dose',
        'vl_intervalo',
        'cd_usuario',
        'created_at',
        'updated_at',
    ];

    public function prescricao() {
        return $this->hasOne(AgendamentoPrescricao::class, 'cd_prescricao', 'cd_prescricao');
    }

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

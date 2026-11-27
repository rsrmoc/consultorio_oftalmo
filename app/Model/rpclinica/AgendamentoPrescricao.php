<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use App\Model\Support\ModelPossuiLogs;

class AgendamentoPrescricao extends Model {

    use ModelPossuiLogs;

    protected $table = 'agendamento_prescricao';
    protected $primaryKey = 'cd_prescricao';

    protected $fillable = [
        'cd_prescricao',
        'cd_agendamento',
        'cd_profissional',
        'dt_prescricao',
        'dieta',
        'obs',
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

    public function itens() {
        return $this->hasMany(AgendamentoItPrescricao::class, "cd_prescricao", "cd_prescricao");
    }
}

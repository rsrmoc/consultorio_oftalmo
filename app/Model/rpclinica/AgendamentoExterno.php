<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class AgendamentoExterno extends Model
{

    protected $table = 'agendamento_externo';
    protected $primaryKey = 'cd_agendamento_externo';

    protected $fillable = [
        'cd_agendamento_externo',
        'cd_agenda',
        'dt_agenda',
        'cd_agenda_hora',
        'cd_convenio',
        'nm_paciente',
        'dt_nasc',
        'cpf',
        'fone_contato',
        'foto_carteira',
        'foto_extensao',
        'situacao',
        'user_situacao',
        'dt_situacao',
        'cd_agendamento',
        'cd_usuario_agenda',
        'dt_confirmacao',
        'created_at',
        'updated_at',
    ];


    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario_agenda');
    }

    public function agendamentos() {
        return $this->hasOne(Agendamento::class, 'cd_agendamento', 'cd_agendamento');
    }

    public function convenios() {

        return $this->hasOne(Convenio::class, 'cd_convenio', 'cd_convenio');
    }

    public function agendaHora() {
        return $this->hasOne(AgendaEscalaHorario::class, 'cd_agenda_escala_horario', 'cd_agenda_hora');
    }

    public function agenda() {
        return $this->hasOne(Agenda::class, "cd_agenda", "cd_agenda");
    }


}

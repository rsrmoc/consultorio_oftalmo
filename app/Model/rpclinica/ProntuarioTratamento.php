<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioTratamento extends Model
{

    protected $table = "prontuario_tratamentos";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_agendamento",
        "cd_paciente",
        "tipo_tratamento",
        "tratamento_para",
        "intervalo_tipo",
        "em_andamento",
        "outras_informacoes",
        "id_template_tratamento",
        "cd_usuario",
    ];

    public function doses()
    {
        return $this->hasMany(ProntuarioTratamentoDose::class, 'id_tratamento')->orderBy('ordem');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario', 'cd_usuario');
    }

    public function agendamento()
    {
        return $this->belongsTo('App\Model\rpclinica\Agendamento', 'cd_agendamento', 'cd_agendamento');
    }

}

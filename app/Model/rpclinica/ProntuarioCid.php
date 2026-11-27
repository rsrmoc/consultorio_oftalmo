<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;

class ProntuarioCid extends Model
{
    protected $table = "prontuario_cid";
    protected $primaryKey = "id";

    protected $fillable = [
        "cd_cid",
        "ds_cid",
        "predominante",
        "cd_agendamento",
        "cd_paciente",
        "cd_usuario",
    ];

    protected $casts = [
        'predominante' => 'boolean',
    ];

    public function cid()
    {
        return $this->belongsTo(CID::class, 'cd_cid', 'cd_cid');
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

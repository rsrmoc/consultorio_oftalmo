<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AgendamentoGuia extends Model
{
    protected $table = 'agendamento_guias';
    protected $primaryKey = 'cd_agendamento_guia';

    protected $fillable = [
        'cd_agendamento_guia',
        'cd_agendamento',
        'dt_solicitacao',
        'nr_guia',
        'senha',
        'tp_guia',
        'situacao',
        'cd_usuario',
        'created_at',
        'updated_at',
    ];

    public function agendamento() {
        return $this->hasOne(Agendamento::class, "cd_agendamento", "cd_agendamento");
    }
    public function itens() {
        return $this->hasMany(AgendamentoItens::class, "cd_agendamento_guia", "cd_agendamento_guia");
    }
    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
    public function situacao_guia() {
        return $this->hasOne(GuiaSituacao::class, 'cd_situacao_guia', 'situacao');
    }
    public function movimento_guia() {
        return $this->hasMany(AgendamentoItens::class, "cd_agendamento_guia", "cd_agendamento_guia")
        ->join('agendamento_itens_rec','agendamento_itens_rec.cd_agendamento_item','agendamento_itens.cd_agendamento_item')
        ->selectRaw("cd_agendamento_guia,cd_agendamento_rec,agendamento_itens.cd_agendamento_item,
        agendamento_itens.cd_exame,qtde,vl_item,vl_total, tp_movimento,dt_movimento,vl_movimento,
        agendamento_itens_rec.cd_usuario,date_format(dt_movimento,'%d/%m/%Y') data_movimento")
          ->orderBy("dt_movimento","desc")
        ->with('exame');
    }

    public function scopePainelFaturamento(Builder $query, $request): Builder
    {
        $query = $query->with(['itens.exame','situacao_guia','usuario','situacao_guia','movimento_guia',
        'agendamento'   => function($q) use($request){
            $q->selectRaw("agendamento.*, date_format(dt_agenda,'%d/%m/%Y %H:%i') data_atendimento ");
            $q->with(['profissional','paciente','convenio']);

         }]);

        if($request['guia']){
            $query = $query->where(DB::raw("nr_guia"),$request['guia']);
        }
        if($request['situacao']){
            $query = $query->where(DB::raw("situacao"),$request['situacao']);
        }

        $query = $query->whereHas('agendamento', function (Builder $q) use ($request) {
            $q->join('convenio','convenio.cd_convenio','agendamento.cd_convenio');
            if(isset($request['vencida']))
                if($request->vencida=='S'){
                    $q->whereRaw(" (datediff(curdate(),dt_agenda)) >= ifnull(prazo_retorno,0) ");
            }
            if(isset($request['sancoop']))
                if($request['sancoop']=='S'){
                    $q->whereRaw("sn_sancoop='S'");
                }
            if($request['dti']){
                $q->whereRaw(" date(dt_agenda) >='".trim($request->dti)."'");
            }
            if($request['dtf']){
                $q->whereRaw(" date(dt_agenda) <='".trim($request->dtf)."'");
            }
            if($request['convenio']){
                $q->where("agendamento.cd_convenio",$request->convenio);
            }
            if($request['profissional']){
                $q->where("cd_profissional",$request->profissional);
            }
            if($request['agenda']){
                $q->where("cd_agenda",$request->agenda);
            }
            if($request['atendimento']){
                $q->where("cd_agendamento",$request->atendimento);
            }
            if(isset($request['beneficiario']))
            if($request['beneficiario']){
                $nomeBeneficiario = mb_strtoupper(trim($request['beneficiario']));

                $q->whereHas('paciente', function (Builder $pacienteQuery) use ($nomeBeneficiario) {
                    $pacienteQuery->where(function (Builder $filtroPaciente) use ($nomeBeneficiario) {
                        $filtroPaciente->whereRaw("upper(nm_paciente) like ?", ["%{$nomeBeneficiario}%"]);
                    });
                });
            }

        });

        return $query;

    }
}

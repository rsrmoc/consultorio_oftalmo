<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AgendamentoItensRec extends Model
{
    protected $table = 'agendamento_itens_rec';
    protected $primaryKey = 'cd_agendamento_rec';

    protected $fillable = [
        'cd_agendamento_rec',
        'cd_agendamento',
        'cd_agendamento_item',
        'tp_movimento',
        'dt_movimento',
        'vl_movimento',
        'cd_usuario',
        'created_at',
        'updated_at',
    ];

    public function agendamento() {
        return $this->hasOne(Agendamento::class, "cd_agendamento", "cd_agendamento");
    }
    public function item() {
        return $this->hasOne(AgendamentoItens::class, "cd_agendamento_item", "cd_agendamento_item");
    }
    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }


    public function scopePainelFaturamento(Builder $query, $request): Builder
    {
        $query = $query->with(['item.exame', 'usuario',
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
        });


        return $query;

    }
}

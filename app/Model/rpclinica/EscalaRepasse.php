<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class EscalaRepasse extends Model
{
    use SoftDeletes;

    protected $table = 'escala_repasse';
    protected $primaryKey = 'cd_repasse';

    protected $fillable = [
        'cd_repasse',
        'dt_repasse',
        'cd_profissional',
        'vl_repasse',
        'vl_liquido',
        'dt_previsao',
        'dt_pagamento',
        'obs',
        'situacao',
        'app_confirmacao_user',
        'app_confirmacao_dt',
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function tab_escala_medica() {
        return $this->hasMany(EscalaMedica::class, 'cd_repasse', 'cd_repasse');
    }
     public function profissional() {
        return $this->hasOne(Profissional::class, 'cd_profissional', 'cd_profissional');
    }
    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }
    public function usuario_app() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'app_confirmacao_user');
    }

    public function tab_rateio() {
        return $this->hasMany(EscalaMedica::class, 'cd_repasse', 'cd_repasse')
        ->join('escala_procedimentos', 'escala_procedimentos.cd_escala', 'escala_medica.cd_escala_medica')
        ->join("escala_localidade", 'escala_localidade.cd_escala_localidade', 'escala_medica.cd_escala_localidade')
        ->selectRaw("cd_repasse, cod_proc, nm_proc, nm_localidade,vl_proc vl_unitario, sum(vl_proc) vl_proc, sum(qtde) qtde, sum(case when pagamento='re' then vl_proc*qtde else 0 end) vl_total")
        ->groupByRaw('cd_repasse, cod_proc, nm_proc, nm_localidade,vl_proc')
        ->orderByRaw('nm_localidade, nm_proc');
    }

    public function scopeGetEscalasRepasse(Builder $query, $request): Builder
    {

        $query = $query->with(['profissional','usuario','tab_escala_medica','tab_rateio','tab_escala_medica.localidade','tab_escala_medica.tipo_escala','tab_escala_medica.especialidade']);

        if($request->data){
            $query =$query->where(DB::raw("date(dt_repasse)"),'=',trim($request->data));
        }

        if($request->comp){
            $query =$query->whereRaw("date(dt_repasse) like '".trim($request->comp)."%'");
        }

        if($request->dti){
            $query =$query->where(DB::raw("date(dt_repasse)"),'>=',trim($request->dti));
        }

        if($request->dtf){
            $query =$query->where(DB::raw("date(dt_repasse)"),'<=',trim($request->dtf));
        }

        if($request->profissional){
            $query =$query->where(DB::raw("cd_profissional"),'=',trim($request->profissional));
        }

        if($request->situacao){
            $query =$query->where(DB::raw("situacao"),$request->situacao);
        }

        if($request->codigo){
            $query =$query->where(DB::raw("cd_repasse"),$request->codigo);
        }

        return $query;
    }

}

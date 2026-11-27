<?php

namespace App\Model\rpclinica;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB; 
use Illuminate\Database\Eloquent\Builder;
class EscalaSend extends Model
{
    use SoftDeletes;

    protected $table = 'escala_send';
    protected $primaryKey = 'cd_escala_send';

    protected $fillable = [
        'cd_escala_send',
        'cd_escala_medica',
        'id',
        'cd_profissional',
        'tp_envio',
        'msg',
        'retorno',
        'contato',
        'status',
        'cd_usuario',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function profissional() {
        return $this->hasOne(Profissional::class, 'cd_profissional', 'cd_profissional');
    }

    public function escala() {
        return $this->hasOne(EscalaMedica::class, 'cd_escala_medica', 'cd_escala_medica');
    }

  
    public function usuario() {
        return $this->hasOne(Usuario::class, 'cd_usuario', 'cd_usuario');
    }


    public function scopeGetLogsEnvio(Builder $query, $request): Builder
    {

        $query = $query->with(['profissional','escala.localidade','usuario']);
  
        if($request->dti){ 
            $query =$query->where(DB::raw("date(created_at)"),'>=',trim($request->dti)); 
        }

        if($request->dtf){ 
            $query =$query->where(DB::raw("date(created_at)"),'<=',trim($request->dtf)); 
        }

        if($request->profissional){ 
            $query =$query->where(DB::raw("cd_profissional"),'=',trim($request->profissional)); 
        }   

        if($request->escala){ 
            $query =$query->where(DB::raw("cd_escala_medica"),trim($request->escala)); 
        } 
    
        if($request->tipo){ 
            $query =$query->where(DB::raw("tp_envio"),$request->tipo); 
        }  
 
        return $query;
    }
 
}

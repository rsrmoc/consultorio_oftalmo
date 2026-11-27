<?php

namespace App\Http\Middleware;

use App\Model\rpclinica\AppLog;
use App\Model\rpclinica\AppTelas;
use App\Model\rpclinica\PerfilApp;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthAppBusiness
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {


        // Ignora validação se já está em app.login ou app.permission
        if ($request->routeIs('app.login') || $request->routeIs('app.permission') || $request->routeIs('app.not-found') || $request->routeIs('app.usuario.alterar') || $request->routeIs('app.usuario.alterar-acao')) {
            return $next($request);
        }

        if (!Cookie::has('business') || !Auth::guard('rpclinica')->check() ) {
            return redirect()->route('app.login');
        }
        if(!request()->route()->getName()){
            return $next($request);
        }
        if ( str_starts_with(request()->route()->getName(), 'app.api.') ) {
            return $next($request);
        }
 
        if(PerfilApp::whereIn('perfil_app.cd_perfil_app',[$request->user('rpclinica')->cd_perfil_app, '999'])
        ->join('perfil_app_rotas', 'perfil_app_rotas.cd_perfil_app', 'perfil_app.cd_perfil_app')
        ->where('rota', request()->route()->getName())->where('sn_ativo', 'S')
        ->exists()){

                    AppLog::create([
                        'rota' => request()->route()->getName(),
                        'app_name' => $request->user('rpclinica')->app_name
                    ]);
            return $next($request);
        } else {
            return redirect()->route('app.permission', ['path' => $request->path()]);
        }

        if($request->user('rpclinica')->app_name=='adonhiran'){

            // Ignora todas as rotas de API (app.api.*)
            if(!str_starts_with(request()->route()->getName(), 'app.api.')) {
                if(request()->route()->getName()){
                    AppLog::create([
                        'rota' => request()->route()->getName(),
                        'app_name' => $request->user('rpclinica')->app_name
                    ]);
                    if(AppTelas::where('app_adonhiran','1')->where('cd_app_tela',request()->route()->getName())->count() == 0){
                        return redirect()->route('app.permission', ['path' => request()->path()]);
                    }
                }
            }

        }

        if($request->user('rpclinica')->app_name=='localidade'){

            // Ignora todas as rotas de API (app.api.*)
            if(!str_starts_with(request()->route()->getName(), 'app.api.')) {
                if(request()->route()->getName()){
                    $telas=['app.inicial','app.escala.localidade','app.api.escalas.localidade','app.api.escalas.localidade-datas','app.api.escalas.localidade-confirmar-qtde','app.logout','app.escala.localidade.xls','app.escala.localidade.tela.xls','app.escala.localidade.gerar.xls'];
                    AppLog::create([
                        'rota' => request()->route()->getName(),
                        'app_name' => $request->user('rpclinica')->app_name
                    ]);
                    if(!in_array(request()->route()->getName(), $telas)){
                        return redirect()->route('app.permission', ['path' => request()->path()]);
                    }
                }
            }

        }

        if($request->user('rpclinica')->app_name=='consultorio'){

            // Ignora todas as rotas de API (app.api.*)
            if(!str_starts_with(request()->route()->getName(), 'app.api.')) {

                if(AppTelas::where('app_consultorio','1')->where('cd_app_tela',request()->route()->getName())->count() == 0){

                    if(request()->route()->getName()){
                        AppLog::create([
                            'rota' => request()->route()->getName(),
                            'app_name' => $request->user('rpclinica')->app_name
                        ]);
                        return redirect()->route('app.permission', ['path' => request()->path()]);
                    }

                }
            }

        }

        return $next($request);
    }
}

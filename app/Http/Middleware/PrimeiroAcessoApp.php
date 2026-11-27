<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class PrimeiroAcessoApp
{
   
    public function handle($request, Closure $next)
    { 
         
        if ( empty(Auth::user()->primeiro_acesso) && !in_array(Route::currentRouteName(), ['app.usuario.alterar','app.usuario.alterar-acao']) ) {
             
         //   return redirect()->route('app.usuario.alterar');
            
        }
         
        return $next($request);
    }
}

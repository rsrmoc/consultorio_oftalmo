<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class TrackUserActivity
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
        if (Auth::check()) {
            $user = Auth::user();
            // Atualiza o last_activity apenas se a última atualização foi há mais de 1 minuto
            if (!$user->last_activity || $user->last_activity->diffInMinutes(Carbon::now()) > 1) {
                $user->last_activity = Carbon::now();
                $user->save();
            }
        }

        return $next($request);
    }
}

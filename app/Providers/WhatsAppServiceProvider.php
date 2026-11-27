<?php

namespace App\Providers;

use Api\Wame\WhatsApp;
use Illuminate\Support\ServiceProvider;

class WhatsAppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(WhatsApp::class, function () {
            return new WhatsApp([
                'server' => config('whatsapp.server'),
                'key'    => config('whatsapp.key'),
            ]);
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (!$this->app->runningInConsole() && $this->app->bound('request')) {
            $req = $this->app->make('request');
            if (
                (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
                $req->server('HTTP_X_FORWARDED_PROTO') === 'https' ||
                $req->isSecure() ||
                str_contains($req->header('host', ''), 'altaqwauniversity.com') ||
                str_contains($req->header('host', ''), 'joinaltaqwa.com') ||
                str_contains($req->header('host', ''), 'onrender.com') ||
                str_contains($req->header('host', ''), 'vercel.app') ||
                str_contains($req->header('host', ''), 'trycloudflare.com')
            ) {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }
        }
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        ini_set('display_errors', '0');

        if ($this->app->isLocal()) {
            $this->app->register(\Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider::class);
        }
    }
}

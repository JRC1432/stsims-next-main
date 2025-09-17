<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Logout;

use Illuminate\Auth\Events\Login;
use App\Listeners\LogAuthenticationActivity;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Event::listen(Login::class, LogAuthenticationActivity::class);
        Event::listen(Logout::class, LogAuthenticationActivity::class);


        Vite::prefetch(concurrency: 3);
        Inertia::share([

            'flash' => fn() => [
                'status' => Session::get('flash.status'),
                'message' => Session::get('flash.message'),
            ],
        ]);
    }
}

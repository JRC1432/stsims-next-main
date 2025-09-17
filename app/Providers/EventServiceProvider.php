<?php

namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use App\Listeners\LogAuthenticationActivity;
use Illuminate\Auth\Events\Logout;

use Illuminate\Support\ServiceProvider;


class EventServiceProvider extends ServiceProvider
{

    protected $listen = [
        \App\Events\ScholarUpdated::class => [
            \App\Listeners\LogScholarActivity::class,
        ],
    ];
}

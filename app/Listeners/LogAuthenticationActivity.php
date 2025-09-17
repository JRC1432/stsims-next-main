<?php

namespace App\Listeners;

use App\Models\AuthenticationLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Jenssegers\Agent\Agent;
use Stevebauman\Location\Facades\Location;



class LogAuthenticationActivity
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $agent = new Agent();
        $device = $agent->isMobile() ? 'Mobile' : ($agent->isTablet() ? 'Tablet' : 'Desktop');
        $eventName = $event instanceof Login ? 'login' : ($event instanceof Logout ? 'logout' : 'failed_login');
        $sessionId = session()->getId();
        $location = Location::get('180.232.31.68');

        $check = AuthenticationLog::where('user_id', Auth::id())
            ->where('user_agent', request()->userAgent())
            ->exists();

        if ($eventName !== 'login') {
            return;
        }

        if ($check) {
            AuthenticationLog::where('user_id', Auth::id())->where('user_agent', request()->userAgent())->update([
                'session_id' => $sessionId
            ]);
            return;
        }

        AuthenticationLog::create([
            'user_id' => Auth::user()->id ?? null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'session_id' => $sessionId,
            'device' => $device,
            'location' =>  json_encode($location),
            'action' => $eventName,
        ]);
    }
}

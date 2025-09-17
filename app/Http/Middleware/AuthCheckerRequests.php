<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Vinkla\Hashids\Facades\Hashids;


class AuthCheckerRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();



        $hashId = Hashids::encode($user->id);
        if ($user && $user->status === 'new') {
            return redirect()->route('activation.show', $hashId)->with('status', 'Please complete your profile before proceeding.');
        }

        if ($request->session()->has('locked')) {
            if ($request->session()->get('locked') === true) {
                return redirect()->intended(route('locked.show', absolute: false));
            }
        }
        return $next($request);
    }
}

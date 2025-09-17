<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Response;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LockedAccountController extends Controller
{
    public function show(Request $request): Response
    {
        $request->session()->forget('auth');
        $request->session()->put('locked', true);
        return Inertia::render('Auth/LockAccount');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->pass,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }
        $request->session()->put('locked', false);


        return redirect()->intended(route('dashboard', absolute: false));
    }
}

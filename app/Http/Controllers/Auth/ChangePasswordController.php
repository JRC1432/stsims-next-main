<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class ChangePasswordController extends Controller
{
    public function update(ChangePasswordRequest $request)
    {
        $user = User::find(Auth::id());
        $validated = $request->validated();
        $user->password = Hash::make($validated['new']);
        $user->save();

        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Password successfully updated.'
        ]);
    }
}

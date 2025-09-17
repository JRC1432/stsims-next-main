<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Models\AuthenticationLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use App\Models\UserProfile;
use App\Models\UserAgencies;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = User::find(Auth::id());
        $profile = UserProfile::where('user_id', $user->id)->select('fname', 'lname', 'id')->firstOrFail();
        $agencies = UserAgencies::where('status', 'active')->get()->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
            ];
        });

        $authLogs = AuthenticationLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();





        return Inertia::render('Profile/Index', [
            'profile' => $profile,
            'logs' => $authLogs,
        ]);
    }


    public function update(ChangePasswordRequest $request)
    {

        $user = User::find(Auth::id());
        $validated = $request->validated();
        $user->password = Hash::make($validated['new']);
        $user->save();
        return Redirect::route('profile.index')->with('flash', [
            'status' => 'success',
            'message' => 'Password successfully updated.',
        ]);
    }


    public function upload(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = User::find(Auth::id());
        $profile = UserProfile::where('user_id', $user->id)->firstOrFail();

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store("avatars/{$user->id}", 'public');
            $profile->avatar =  $path;
            $profile->save();
        }

        return Redirect::route('profile.index')->with('flash', [
            'status' => 'success',
            'message' => 'Avatar successfully updated.',
        ]);
    }
}

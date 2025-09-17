<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ActivationRequest;
use App\Models\Schools;
use App\Models\User;
use App\Models\UserAgencies;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActivivationAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $id = Hashids::decode($id);
        $user = User::where('id', $id)->firstOrFail();
        $auth = Auth::user();

        if ($user->status !== 'new' || $user->id !== $auth->id) {
            return redirect()->route('dashboard');
        }

        $profile = UserProfile::where('user_id', $id)->select('fname', 'lname', 'id')->firstOrFail();



        $agencies = UserAgencies::where('status', 'active')->get()->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
            ];
        });



        $school = DB::table('schools as s')
            ->leftJoin('school_campuses as sc', 's.id', '=', 'sc.school_id')
            ->where('s.is_active', true)->get()->map(function ($school) {
                return [
                    'id' => $school->id,
                    'name' => $school->name . ' - ' . $school->campus,
                ];
            });








        return Inertia::render('Auth/ActivationAccount', [
            'profile' => $profile,
            'agencies' => $agencies,
            'school' => $school,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(ActivationRequest $request, string $id)
    {
        $validated = $request->validated();

        $profile = UserProfile::where('user_id', $id)->firstOrFail();
        $user = User::findOrFail($id);


        $user->status = 'active';
        $user->school_id = $validated['school']['id'] ?? null;
        $user->email_verified_at = now();
        $profile->fname = $validated['fname'];
        $profile->lname = $validated['lname'];
        $profile->designation = $validated['designation'];
        $profile->contact_number = $validated['cnum'];
        $profile->sex = $validated['sex']['value'] ?? null;
        $profile->agencies_id = $validated['workplace']['id'] ?? null;

        if ($request->hasFile('avatar')) {
            if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                Storage::disk('public')->delete($profile->avatar);
            }


            $path = $request->file('avatar')->store("avatars/{$id}", 'public');
            $profile->avatar = $path;
        }
        $profile->save();
        $user->save();
        return redirect()->route('dashboard')->with('flash', [
            'status' => 'success',
            'message' => 'Role Created'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

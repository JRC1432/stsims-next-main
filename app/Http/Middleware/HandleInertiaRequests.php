<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {


        $user = $request->user() ? $request->user()->load(['profile', 'role', 'campus', 'campus.school', 'profile.agency']) : null;


        return [
            ...parent::share($request),
            'auth' => [
                'user' => [
                    'id'        =>    $user?->id,
                    'email'     =>    $user?->email,
                    'role'      =>    $user?->role?->name ?? 'Guest',
                    'fullname'  =>    $user?->profile->fullname,
                    'school'    =>    $user?->campus?->school?->name ?? null,
                    'campus'    =>    $user?->campus?->campus ?? null,
                    'status'    =>    $user?->status,
                    'firstname' =>    $user?->profile?->fname,
                    'lastname'  =>    $user?->profile?->lname,
                    'phone'     =>    $user?->profile?->contact_number,
                    'agencies'  =>    $user?->profile?->agency?->name ?? null,
                    'position'  =>    $user?->profile?->designation,
                    'avatar'    =>    $user?->profile?->avatar != null ? Storage::url($user?->profile?->avatar) : null,
                    'location'  =>    $user?->profile?->agency?->region_code ?? 'N/A',
                ],
            ],

        ];
    }
}

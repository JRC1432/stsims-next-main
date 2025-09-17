<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Mail\NewUserCreatedMail;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $usersQuery = User::leftJoin('user_profile', 'users.id', '=', 'user_profile.user_id')
            ->leftJoin('user_agencies', 'user_profile.agencies_id', '=', 'user_agencies.id')
            ->leftJoin('user_roles', 'users.role_id', '=', 'user_roles.id')
            ->select(
                'users.*',
                DB::raw("
            CASE 
                WHEN user_profile.fname IS NULL THEN NULL 
                ELSE CONCAT(user_profile.fname, ' ', user_profile.lname) 
            END AS fullname
        "),
                'users.created_at as added_by',
                'user_profile.fname',
                'user_profile.lname',
                'user_profile.mname',
                'user_profile.avatar',
                'user_profile.sex',
                'user_profile.designation',
                'user_profile.contact_number',
                'user_agencies.name as agency_name',
                'user_agencies.acronym as agency_acronym',
                'user_roles.color as role_color',
                'user_roles.name as role_name'
            )
            ->where('users.id', '!=', $user->id)->latest('users.created_at');

        if ($request->has('search') && $request->search != '') {
            $search = strtolower($request->search);

            $usersQuery->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(users.email) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(user_profile.fname) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(user_profile.lname) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(user_roles.name) LIKE ?', ["%{$search}%"]);
            });
        }

        $users = $usersQuery->paginate(10)->through(function ($user) {
            $user->format_date = $user->added_by ? Carbon::parse($user->added_by)->format('M d, Y | h:i a') : null;
            $user->avatar = $user->avatar ? Storage::url($user->avatar) : null;
            return $user;
        });

        $roles = UserRole::where('status', 'active')->get()->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
            ];
        });

        return Inertia::render('administrator/userManagementPage', [
            'user' => $users,
            'roles' => $roles,
            'filters' => $request->only(['search']),

        ]);
    }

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
    public function store(UserRequest $request)
    {
        $validated = $request->validated();

        $password = Str::random(10);

        $user = User::create([
            'email' => $validated['email'],
            'password' => $password,
            'role_id' => $validated['role']['id'],
        ]);

        $user->profile()->create([
            'fname' => $validated['fname'],
            'lname' => $validated['lname'],
        ]);

        Mail::to($user['email'])->send(new NewUserCreatedMail($user, $password));

        return redirect()->back()->with('result', [
            'status' => 'success',
            'message' => 'User Created'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id)
    {



        $validated = $request->validated();
        $user = User::findOrFail($id);
        $profile = UserProfile::where('user_id', $id)->firstOrFail();



        $user->email = $validated['email'];
        $user->role_id = $validated['role']['id'];
        $profile->fname = $validated['fname'];
        $profile->lname = $validated['lname'];


        $profile->save();
        $user->save();

        return redirect()->back()->with('result', [
            'status' => 'success',
            'message' => 'User Updated'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->status = $user->status == 'deactive' ? 'active' : 'deactive';
        $user->save();
        return redirect()->back()->with('result', [
            'status' => 'success',
            'message' => 'User Deleted'
        ]);
    }
}

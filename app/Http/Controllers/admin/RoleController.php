<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\UserRole;
use App\Http\Requests\Admin\UserRoleRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Inertia\Inertia;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = UserRole::where('status', 'active')->with('user');

        if ($request->has('search') && $request->search != '') {
            $search = strtolower($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . $search . '%'])
                    ->orWhereRaw('LOWER(description) LIKE ?', ['%' . $search . '%']);
            });
        }

        $roles = $query->latest()->paginate(10)->through(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
                'color' => $role->color,
                'description' => $role->description,
                'formatted_date' => Carbon::parse($role->created_at)->format('M d, Y | h:i a'),
                'user' => $role->user ?? [],
            ];
        });

        return Inertia::render('administrator/roleManagementPage', [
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
    public function store(UserRoleRequest $request)
    {
        $validated = $request->validated();

        UserRole::create($validated);



        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Role Created'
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
    public function update(UserRoleRequest $request, string $id)
    {
        $validated = $request->validated();

        $role = UserRole::findOrFail($id);
        $role->update($validated);
        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Role Updated'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = UserRole::findOrFail($id);


        if ($user->lock) {
            return redirect()->back()->with('flash', [
                'status' => 'error',
                'message' => 'Role is locked, cannot be deleted'
            ]);
        }

        $user->status = 'deactive';
        $user->save();
        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Role Deleted'
        ]);
    }
}

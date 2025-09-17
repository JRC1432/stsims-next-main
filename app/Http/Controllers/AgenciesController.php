<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgencyRequest;
use App\Models\UserAgencies;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AgenciesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = UserAgencies::where('status', 'active')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = strtolower($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(acronym) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(region_code) LIKE ?', ["%{$search}%"]);
            });
        }

        $agencies = $query->paginate(10);
        return Inertia::render('Agencies', [
            'agencies' => $agencies,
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
    public function store(AgencyRequest $request)
    {
        $validated = $request->validated();

        UserAgencies::create([
            'name' => $validated['name'],
            'acronym' => $validated['acronym'],
            'region_code' => $validated['region_code'],
            ]);
        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Agency Created'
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

  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AgencyRequest $request, string $id)
    {
        $validated = $request->validated();
        $agency = UserAgencies::findOrFail($id);
        $agency->update($validated);
        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Agency Updated'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $agency = UserAgencies::findOrFail($id);
        $agency->status = $agency->status == 'deactive' ? 'active' : 'deactive';
        $agency->save();
        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Agency Deleted'
        ]);
    }
}

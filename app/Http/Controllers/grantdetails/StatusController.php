<?php

namespace App\Http\Controllers\grantdetails;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Status;

class StatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = Status::select('id','name','type', 'color', 'others', 'is_active');


    if ($request->has('search') && $request->search != '') {
    $searchTerm = strtolower($request->search);

    $query->where(function ($q) use ($searchTerm) {
        $q->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTerm . '%'])
          ->orWhereRaw('LOWER(type) LIKE ?', ['%' . $searchTerm . '%']);
    });
}

    $status = $query->orderBy('id', 'desc')->paginate(10);

    return Inertia::render('grantdetails/status', [
        'status' => $status,
        'filters' => $request->only('search'),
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
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, $id)
    {
        //

             $fields = $request->validate([
            'name' => ['required', 'max:150'],
            'type' => ['nullable', 'max:50'],
            'color' => ['nullable', 'max:50'],
            'others' => ['nullable', 'max:50'],
            'is_active' => ['boolean', 'max:50'],
        ]);

        $region = Status::findOrFail($id);
        $region->update($fields);

       return redirect()->back()->with('result', [
            'status' => 'success',
            'message' => 'Status Updated'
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

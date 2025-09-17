<?php

namespace App\Http\Controllers\places;

use App\Http\Controllers\Controller;
use App\Models\Regions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RegionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = Regions::select('id','code','name', 'region', 'island');


         if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(code) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(region) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(island) LIKE ?', ['%' . $searchTerm . '%']);
        }


    $regions = $query->orderBy('id', 'desc')->paginate(10);

    return Inertia::render('places/regions', [
        'regions' => $regions,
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
        //   sleep(1);
        //   $fields = $request->validate([
        //     'code' => ['required', 'max:50'],
        //     'name' => ['required', 'max:150'],
        //     'region' => ['required', 'max:50'],
        //     'island' => ['required', 'max:50'],
        // ]);

        // $region = Regions::create($fields);
        //  return redirect()->route('regions.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Regions $regions)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Regions $regions)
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
            'code' => ['required', 'max:50'],
            'name' => ['required', 'max:150'],
            'region' => ['required', 'max:50'],
            'island' => ['required', 'max:50'],
        ]);

        $region = Regions::findOrFail($id);
        $region->update($fields);


         return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Region Updated Successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Regions $regions)
    {
        //
    }
}

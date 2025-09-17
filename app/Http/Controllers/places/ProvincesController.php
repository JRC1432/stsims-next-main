<?php

namespace App\Http\Controllers\places;

use App\Http\Controllers\Controller;
use App\Models\Provinces;
use App\Models\Regions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProvincesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //

        $query = Provinces::select('id','code','region_code', 'name', 'old_name');

         if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(code) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(region_code) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(old_name) LIKE ?', ['%' . $searchTerm . '%']);
        }

    $provinces = $query->orderBy('id', 'desc')->paginate(10);

     $provinceOptions =  Regions::select('code')
    ->orderBy('code')
    ->distinct()->get()->map(function ($province) {
            return [
                'id' => $province->code,
                'name' => $province->code,
            ];
        });

    return Inertia::render('places/provinces', [
        'provinces' => $provinces,
        'filters' => $request->only('search'),
        'provinceOptions' => $provinceOptions,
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
    public function show(Provinces $provinces)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Provinces $provinces)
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
            'old_name' => ['nullable', 'max:255'],
            'region_code.name' => ['required', 'max:255'],
        ]);

        $province = Provinces::findOrFail($id);
    
        $province->code = $fields['code'];
        $province->name = $fields['name'];
        $province->old_name = $fields['old_name'] ?? null;
        $province->region_code = $fields['region_code']['name'];
        $province->save();

        
        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Province Updated Successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Provinces $provinces)
    {
        //
    }
}

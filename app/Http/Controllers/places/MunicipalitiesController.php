<?php

namespace App\Http\Controllers\places;

use App\Http\Controllers\Controller;
use App\Models\Municipalities;
use App\Models\Provinces;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MunicipalitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //

         $query = Municipalities::select('id','code','zipcode','province_code', 'name', 'old_name', 'district', 'is_municipality', 'is_chartered');


 if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(code) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(zipcode) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(province_code) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(old_name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(district) LIKE ?', ['%' . $searchTerm . '%']);
        }
         

    $municipalities = $query->orderBy('id', 'desc')->paginate(10);

     $municipalitiesOptions =  Provinces::select('code')
    ->orderBy('code')
    ->distinct()->get()->map(function ($province) {
            return [
                'id' => $province->code,
                'name' => $province->code,
            ];
        });

    return Inertia::render('places/municipalities', [
        'municipalities' => $municipalities,
        'filters' => $request->only('search'),
        'municipalitiesOptions' => $municipalitiesOptions,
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
    public function show(Municipalities $municipalities)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Municipalities $municipalities)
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
            'is_municipality' => ['required', 'boolean'],
            'is_chartered' => ['required', 'boolean'],
            'district' => ['nullable', 'max:255'],
            'zipcode' => ['nullable', 'max:255'],
            'province_code.name' => ['required', 'max:255'],
        ]);

        $municipalities = Municipalities::findOrFail($id);
    
        $municipalities->code = $fields['code'];
        $municipalities->name = $fields['name'];
        $municipalities->old_name = $fields['old_name'] ?? null;
        $municipalities->is_municipality = $fields['is_municipality'];
        $municipalities->is_chartered = $fields['is_chartered'];
        $municipalities->district = $fields['district'] ?? null;
        $municipalities->zipcode = $fields['zipcode'] ?? null;
        $municipalities->province_code = $fields['province_code']['name'];
        $municipalities->save();

        

         return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Municipalities Updated Successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Municipalities $municipalities)
    {
        //
    }
}

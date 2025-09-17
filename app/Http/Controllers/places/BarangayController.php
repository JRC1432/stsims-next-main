<?php

namespace App\Http\Controllers\places;

use App\Http\Controllers\Controller;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BarangayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Barangay::select('id','code', 'name', 'old_name', 'district');


         if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(code) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(old_name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(district) LIKE ?', ['%' . $searchTerm . '%']);
        }


    $barangay = $query->orderBy('id', 'desc')->paginate(10);

    return Inertia::render('places/barangay', [
        'barangay' => $barangay,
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
       
    
        $fields = $request->validate([
            'code' => ['required', 'max:50'],
            'name' => ['required', 'max:150'],
            'old_name' => ['nullable', 'max:255'],
            'district' => ['nullable', 'max:255'],
        ]);

        $barangay = Barangay::findOrFail($id);
        $barangay->update($fields);

       

         return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Barangay Updated Successfully'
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

<?php

namespace App\Http\Controllers\grantdetails;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use app\Models\Scholar;


class FinancialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
       $query = DB::table('scholars as s')
            ->leftJoin('scholar_profiles as sp', 's.id', '=', 'sp.id')
            ->select('s.id', 's.spas_id', 's.awarded_year', 'sp.firstname', 'sp.lastname',)
            ->orderBy('s.id', 'asc')
            ->groupBy('s.id', 's.spas_id', 's.awarded_year', 'sp.firstname', 'sp.lastname');


   if ($request->has('search') && $request->search != '') {
    $searchTerm = strtolower($request->search);

    $query->where(function ($q) use ($searchTerm) {
        $q->whereRaw('LOWER(s.spas_id) LIKE ?', ['%' . $searchTerm . '%'])
            ->orWhereRaw('LOWER(sp.firstname) LIKE ?', ['%' . $searchTerm . '%'])
            ->orWhereRaw('LOWER(sp.lastname) LIKE ?', ['%' . $searchTerm . '%']);
    });
}

    $financial = $query->orderBy('id', 'asc')->paginate(10);


    return Inertia::render('grantdetails/financial', [
        'financial' => $financial,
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

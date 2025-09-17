<?php

namespace App\Http\Controllers\grantdetails;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Programs;
use App\Models\Dropdowns;

class ProgramsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
          $query = DB::table('list_programs as lp')
            ->leftJoin('list_dropdowns as ld', 'lp.type_id', '=', 'ld.id')
            ->leftJoin('list_dropdowns as ldd', 'lp.program_id', '=', 'ldd.id')
            ->select('lp.id', 'lp.name', 'lp.others', 'lp.is_sub', 'lp.is_active', 'lp.program_id as scholarship_id', 'ldd.name as scholarship_name', 'lp.type_id', 'ld.name as type_name')
            ->orderBy('lp.id', 'asc')
            ->groupBy('lp.id', 'lp.name', 'lp.others', 'lp.is_sub', 'lp.is_active', 'ldd.name', 'ld.name');


   if ($request->has('search') && $request->search != '') {
    $searchTerm = strtolower($request->search);

    $query->where(function ($q) use ($searchTerm) {
        $q->whereRaw('LOWER(lp.name) LIKE ?', ['%' . $searchTerm . '%'])
            ->orWhereRaw('LOWER(lp.others) LIKE ?', ['%' . $searchTerm . '%'])
            ->orWhereRaw('LOWER(ld.name) LIKE ?', ['%' . $searchTerm . '%'])
            ->orWhereRaw('LOWER(ldd.name) LIKE ?', ['%' . $searchTerm . '%']);
    });
}

    $programs = $query->orderBy('lp.id', 'asc')->paginate(10);


      $dropdownOptions =  Dropdowns::select('id','name')
    ->orderBy('name')
    ->distinct()->get()->map(function ($dropdown) {
            return [
                'id' => $dropdown->id,
                'name' => $dropdown->name,
            ];
        });

    return Inertia::render('grantdetails/programs', [
        'programs' => $programs,
        'filters' => $request->only('search'),
        'dropdownOptions' => $dropdownOptions,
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
            'others' => ['nullable', 'max:150'],
            'scholarship' => ['integer'],
            'type' => ['integer'],
            'is_sub' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $programs = Programs::findOrFail($id);

        $programs->name = $fields['name'];
        $programs->others = $fields['others'] ?? null;
        $programs->program_id = $fields['scholarship'];
        $programs->type_id = $fields['type'];
         $programs->is_sub = $fields['is_sub'];
        $programs->is_active = $fields['is_active'];
        $programs->save();
     

       return redirect()->back()->with('result', [
            'status' => 'success',
            'message' => 'Programs Updated'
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

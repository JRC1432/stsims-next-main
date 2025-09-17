<?php

namespace App\Http\Controllers\records;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Schools;
use App\Models\Dropdowns;



class SchoolsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = DB::table('schools as s')
            ->leftJoin('list_dropdowns as d', 's.class_id', '=', 'd.id')
            ->leftJoin('school_campuses as sc', 's.id', '=', 'sc.school_id')
            ->select('s.id', 's.name', 's.shortcut', 's.class_id', 'd.name as d_name',  's.combiner', 's.created_at', 
            DB::raw('COUNT(sc.school_id) as campus_count'), 's.is_active')
            ->orderBy('s.id', 'asc')
            ->groupBy('s.id', 's.name', 's.shortcut', 'd.name',  's.combiner','s.created_at', 's.is_active');




        if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(s.name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(s.shortcut) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(d.name) LIKE ?', ['%' . $searchTerm . '%']);
        }


    $schools = $query->orderBy('s.id', 'desc')->paginate(10);


    $classOptions =  Dropdowns::select('id', 'name')
    ->orderBy('name')
    ->distinct()->get()->map(function ($class) {
            return [
                'id' => $class->id,
                'name' => $class->name,
            ];
        });

    return Inertia::render('records/schools', [
        'schools' => $schools,
        'filters' => $request->only('search'),
        'classOptions' => $classOptions,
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
            'name' => ['required', 'max:255'],
            'shortcut' => ['required', 'max:255'],
            'class_id' => ['required', 'integer'],
           'is_active' => ['required', 'boolean'],
        ]);

        $schools = Schools::findOrFail($id);

        $schools->name = $fields['name'];
        $schools->shortcut = $fields['shortcut'] ?? null;
        $schools->class_id = $fields['class_id'];
        $schools->is_active = $fields['is_active'];
        $schools->save();



           return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'School Updated Successfully'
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

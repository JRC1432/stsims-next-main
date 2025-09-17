<?php

namespace App\Http\Controllers\records;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Courses;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //

        $query = Courses::select('id','name','shortcut', 'abbreviation', 'others', 'is_active');



         if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(abbreviation) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(shortcut) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(others) LIKE ?', ['%' . $searchTerm . '%']);
        }
           

    $courses = $query->orderBy('id', 'desc')->paginate(10);

    return Inertia::render('records/courses', [
        'courses' => $courses,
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
            'name' => ['nullable', 'max:255'],
            'shortcut' => ['required', 'max:255'],
            'abbreviation' => ['nullable', 'max:255'],
            'others' => ['nullable', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $courses = Courses::findOrFail($id);


        $courses->name = $fields['name'];
        $courses->shortcut = $fields['shortcut'] ?? null;
        $courses->abbreviation = $fields['abbreviation'];
        $courses->others = $fields['others'];
        $courses->is_active = $fields['is_active'];
        $courses->save();


        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Course Updated Successfully'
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

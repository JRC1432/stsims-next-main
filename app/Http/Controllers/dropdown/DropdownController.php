<?php

namespace App\Http\Controllers\dropdown;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Models\Dropdowns;

class DropdownController extends Controller
{

    public function index(Request $request, $type = 'school')
{
    switch ($type) {
        case 'school':
            $query = Dropdowns::select('id', 'name', 'classification', 'type', 'color', 'others', 'is_active')  
                ->where('type', 'School');
            break;
        case 'course':
            $query = Dropdowns::select('id', 'name', 'classification', 'type', 'color', 'others', 'is_active')  
                ->where('type', 'Course');
            break;
        case 'category':
            $query = Dropdowns::select('id', 'name', 'classification', 'type', 'color', 'others', 'is_active')  
                ->where('type', 'Category');
            break;
        default:
            abort(404, 'Invalid dropdown type');
    }

    if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . $searchTerm . '%']);
        }

    $dropdowns = $query->orderBy('id', 'asc')->paginate(10);

    
   $classOptions = Dropdowns::select('classification')
    ->distinct()
    ->orderBy('classification')
    ->pluck('classification');


    $typeOptions = Dropdowns::select('type')
    ->distinct()
    ->orderBy('type')
    ->pluck('type');


  return Inertia::render('dropdown/dropdowns', [
    'dropdowns' => $dropdowns,
    'type' => $type,
    'classOptions' => $classOptions,
    'typeOptions' => $typeOptions,
]);
}

  public function update(Request $request, $id)
    {
        //
        $fields = $request->validate([
            'name' => ['required', 'max:255'],
            'classification' => ['required', 'max:255'],
            'type' => ['required', 'max:255'],
            'color' => ['nullable', 'max:255'],
            'others' => ['nullable', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $dropdowns = Dropdowns::findOrFail($id);
        $dropdowns->update($fields);

       return redirect()->back()->with('result', [
            'status' => 'success',
            'message' => 'Dropdown Records Updated'
        ]);
    }


   
}

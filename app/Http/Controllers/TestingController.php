<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\TermRecords;
use App\Models\ScholarGrades;

class TestingController extends Controller
{
    //


    public function index()
    {

          $termRecords = TermRecords::select('spas_id', 'term_id', 'sy', 'term', 'term_type', 'total_units', 'gwa')
        ->where('spas_id', 'U-2023-4A-41146')
        ->get();

    // Fetch all grades for those terms
    $grades = ScholarGrades::select('term_id', 'subject_code', 'academic_type', 'unit', 'completion', 'grade', 'remarks')
        ->whereIn('term_id', $termRecords->pluck('term_id'))
        ->get()
        ->groupBy('term_id'); // Group by term_id

    return Inertia::render('test/testing', [
        'termRecords' => $termRecords,
        'grades' => $grades,
    ]);
    }
}

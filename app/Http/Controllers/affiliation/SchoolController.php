<?php

namespace App\Http\Controllers\affiliation;

use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolCampusCoursesRequest;
use App\Models\SchoolCampusCourses;
use App\Models\SchoolCampusGradings;
use App\Services\SchoolUniversityService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Lazy;
use Illuminate\Support\Facades\DB;

class SchoolController extends Controller
{
    public function index(Request $request, SchoolUniversityService $service)
    {

        $info = DB::table('schools as s')
            ->leftJoin('school_campuses as sc', 's.id', '=', 'sc.school_id')
            ->leftJoin('school_campus_names as scn', 'sc.id', '=', 'scn.campus_id')
            ->leftJoin('school_addresses as sa', 'sc.id', '=', 'sa.campus_id')
            ->leftJoin('location_barangay as lb', 'sa.barangay_code', '=', 'lb.code')
            ->leftJoin('location_municipalities as lm', 'lb.municipality_code', '=', 'lm.code')
            ->leftJoin('location_provinces as lp', 'lm.province_code', '=', 'lp.code')
            ->leftJoin('location_regions as lr', 'lp.region_code', '=', 'lr.code')
            ->leftJoin('list_dropdowns as ldr', 's.class_id', '=', 'ldr.id')
            ->leftJoin('list_dropdowns as ldr1', 'sc.term_id', '=', 'ldr1.id')
            ->select('scn.name', 's.shortcut', 'sc.campus', 's.id', 'sa.address', 'lb.name as barangay', 'lm.name as municipality', 'lp.name as province', 'lr.name as region', 'ldr.name as class', 'ldr1.name as term')
            ->where('s.name', $request->user()->campus->school->name)
            ->first();



        $course = DB::table('school_campus_courses as a')
            ->leftJoin('list_courses as b', 'b.id', '=', 'a.course_id')
            ->select('a.years', 'a.type', 'a.id', 'a.is_active', 'b.id as course_id', 'b.shortcut as course_name')
            ->where('a.campus_id', $request->user()->campus->school->id)
            ->where('a.is_delete', false)
            ->when($request->search, function ($query, $search) {
                $query->whereRaw('LOWER(b.shortcut) LIKE ?', ['%' . strtolower($search) . '%']);
            })
            ->orderBy('a.id', 'desc')
            ->get()
            ->map(function ($coursee) {
                return [
                    'id'        => $coursee->id,
                    'years'     => $coursee->years,
                    'type'      => $coursee->type,
                    'name'      => $coursee->course_name,
                    'course'    => [
                        'id'    => $coursee->course_id,
                        'name'  => $coursee->course_name,
                    ],
                    'is_active' => $coursee->is_active
                ];
            });

        $semester = DB::table('school_campus_semesters as a')
            ->leftJoin('list_dropdowns as b', 'b.id', '=', 'a.semester_id')
            ->select('a.academic_year', 'a.id', 'a.is_active',  DB::raw("TO_CHAR(a.start_at, 'Mon YYYY') as start_at"), DB::raw("TO_CHAR(a.end_at, 'Mon YYYY') as end_at"), 'a.year', 'b.name', 'b.classification')
            ->where('a.campus_id', $request->user()->campus->school->id)
            ->get();

        $grades = DB::table('school_campus_gradings')
            ->select('grade', 'lower_limit', 'upper_limit', 'is_incomplete', 'is_failed', 'is_active', 'id')
            ->where('campus_id', $request->user()->campus->school->id)->where('is_deleted', false)->orderBy('lower_limit', 'desc')
            ->get();




        $count = $service->statusInfo($request->user()->campus->id);
        $status = $service->statuses($request->user()->campus->id);



        return Inertia::render('affiliation/index', [
            'result'         => $info,
            'count'          => $count,
            'status'         => $status,
            'course'         => $course,
            'semester'       => $semester,
            'grades'         => $grades,
            'option_courses' => $service->courses(),
        ]);
    }
    public function update(SchoolCampusCoursesRequest $request, String $id)
    {




        if ($request->input('tab') === 0 && $request->input('typeRequest') === 'status') {
            DB::table('school_campus_courses')
                ->where('id', $id)
                ->update([
                    'is_active' => $request->input('data.is_active'),
                ]);
        }


        if ($request->input('tab') === 0 && $request->input('typeRequest') === 'update') {
            $course = SchoolCampusCourses::findOrFail($id);
            $validate = $request->validated();
            $course->update([
                'type'      => $validate['type'],
                'years'     => $validate['years'],
                'course_id' => $validate['course']['id'],
            ]);
        }

        if ($request->input('tab') === 2 && $request->input('typeRequest') === 'update') {
            $course = SchoolCampusGradings::findOrFail($id);
            $validate = $request->validated();
            $course->update([
                'grade'         => $validate['grade'],
                'lower_limit'   => $validate['lLimit'],
                'upper_limit'   => $validate['uLimit'],
                'is_incomplete' => $validate['incomplete'],
                'is_failed'     => $validate['failed'],
            ]);
        }

        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => $request->input('typeRequest') === 'update' ? 'Row Updated' : 'Status Updated'
        ]);
    }


    public function store(SchoolCampusCoursesRequest $request)
    {
        $validate = $request->validated();

        if ($request->input('tab') === 0) {
            SchoolCampusCourses::create([
                'type'      => $validate['type'],
                'years'     => $validate['years'],
                'course_id' => $validate['course']['id'],
                'campus_id' => $request->user()->campus->school->id,
            ]);
        }

        if ($request->input('tab') === 2) {
            SchoolCampusGradings::create([
                'grade'         => $validate['grade'],
                'lower_limit'   => $validate['lLimit'],
                'upper_limit'   => $validate['uLimit'],
                'is_incomplete' => $validate['incomplete'],
                'is_failed'     => $validate['failed'],
                'campus_id'     => $request->user()->campus->school->id,
            ]);
        }


        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Course Saved'
        ]);
    }


    public function destroy(Request $request, String $id)
    {

        if ($request->input('tab') === 0) {
            DB::table('school_campus_courses')
                ->where('id', $id)
                ->update([
                    'is_delete' => true,
                ]);
        }


        if ($request->input('tab') === 2) {
            DB::table('school_campus_gradings')
                ->where('id', $id)
                ->update([
                    'is_deleted' => true,
                ]);
        }


        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Course Deleted'
        ]);
    }
}

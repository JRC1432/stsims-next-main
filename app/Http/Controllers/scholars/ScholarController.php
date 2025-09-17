<?php

namespace App\Http\Controllers\scholars;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Models\Scholars;
use App\Models\actvity_logs;
use App\Http\Requests\Scholar\ScholarRequest;
use App\Models\ScholarsProfile;
use App\Events\ScholarUpdated;
use App\Models\ScholarInformations;
use App\Models\ScholarsAddress;
use App\Services\ActivityLogService;
use App\Models\ScholarGrades;
use App\Models\TermRecords;


class ScholarController extends Controller
{

    public function index(Request $request)
    {
        $schools = $this->school($request);
        $type = $this->type([]);
        $status = $this->status([]);
        $year = $this->year([]);





        $query = DB::table('scholars as s')
            ->leftJoin('scholar_references as sr', 's.id', '=', 'sr.scholar_id')
            ->leftJoin('scholar_profiles as sp', 's.id', '=', 'sp.scholar_id')
            ->leftJoin('scholar_histories as sh', 's.id', '=', 'sh.scholar_id')
            ->leftJoin('scholar_information as si', 's.id', '=', 'si.scholar_id')
            ->leftJoin('scholar_education as se', 's.id', '=', 'se.scholar_id')
            ->leftJoin('scholar_addresses as sa', 's.id', '=', 'sa.scholar_id')
            ->leftJoin('list_programs as lp', 's.program_id', '=', 'lp.id')
            ->leftJoin('list_dropdowns as ld', 'lp.type_id', '=', 'ld.id')
            ->leftJoin('list_dropdowns as ldown', 'lp.program_id', '=', 'ldown.id')
            ->leftJoin('list_statuses as ls', 's.status_id', '=', 'ls.id')
            ->leftJoin('location_barangay as lob', 'lob.code', '=', 'sa.barangay_code')
            ->leftJoin('location_municipalities as lom', 'lom.code', '=', 'sa.municipality_code')
            ->leftJoin('location_provinces as lop', 'lop.code', '=', 'sa.province_code')
            ->leftJoin('location_regions as lor', 'lor.code', '=', 'sa.region_code')
            ->select(
                's.id',
                's.spas_id',
                DB::raw("CONCAT(sp.lastname, ', ', sp.firstname,' ', sp.middlename,' ',sp.suffix) as fullname"),
                'sp.lastname',
                'sp.firstname',
                'sp.middlename',
                'sp.suffix',
                DB::raw("TO_CHAR(sp.birthday, 'Mon DD, YYYY') as birthdate"),
                DB::raw("TO_CHAR(sp.birthday, 'MM/DD/YYYY') as raw_birthday"),
                'sp.sex',
                'sr.school',
                'sr.course',
                'ls.color as status_color',
                'ls.others as status_others',
                'ld.name as type',
                'lp.name as program_name',
                'ldown.name as dropdown_name',
                'ls.name as status_name',
                's.awarded_year',
                'sa.address',
                'si.email',
                'si.contact_no',
                'lob.name as barangay_name',
                'lom.name as municipality_name',
                'lop.name as provinces_name',
                'lor.name as region_name',
                'lob.code as barangay_code',
                'lom.code as municipality_code',
                'lop.code as provinces_code',
                'lor.code as region_code',
            )
            ->orderBy('sp.lastname', 'asc')
            ->groupBy(
                's.id',
                's.spas_id',
                'sp.firstname',
                'sp.lastname',
                'sp.middlename',
                'sp.suffix',
                'sp.birthday',
                'sp.sex',
                'sr.school',
                'sr.course',
                'lp.name',
                'ldown.name',
                'si.email',
                'si.contact_no',
                'ld.name',
                'ls.name',
                's.awarded_year',
                'sa.address',
                'ls.color',
                'ls.others',
                'lob.name',
                'lom.name',
                'lop.name',
                'lor.name',
                'lob.code',
                'lom.code',
                'lop.code',
                'lor.code',
            );

        if ($request->user()->role?->name === 'University Coordinator') {
            $query->where(DB::raw('LOWER(sr.school)'),  'like', '%' . strtolower($request->user()->campus?->school?->name) . '%')
                ->where(DB::raw('LOWER(sr.school)'),  'like', '%' . strtolower($request->user()->campus?->campus) . '%');
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $search = strtolower($request->search);

                $q->where(DB::raw('LOWER(sp.firstname)'), 'like', '%' . $search . '%')
                    ->orWhere(DB::raw('LOWER(sp.lastname)'), 'like', '%' . $search . '%')
                    ->orWhere(DB::raw('LOWER(s.spas_id)'), 'like', '%' . $search . '%');
            });
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $search = strtolower($request->search);

                $q->where(DB::raw('LOWER(sp.firstname)'), 'like', '%' . $search . '%')
                    ->orWhere(DB::raw('LOWER(sp.lastname)'), 'like', '%' . $search . '%')
                    ->orWhere(DB::raw('LOWER(s.spas_id)'), 'like', '%' . $search . '%');
            });
        }


        if ($request->has('fullname') && $request->fullname != '') {
            $filters = $request->fullname;

            foreach ($filters as $column => $filter) {
                if ($column === 'constraints') {
                    $matchMode = $filter[1]['matchMode'];
                    $value = strtolower($filter[0]['value']);

                    switch ($matchMode) {
                        case 'startsWith':
                            $query->where(function ($q) use ($value) {
                                $q->where(DB::raw("LOWER(sp.lastname)"), 'like', $value . '%')
                                    ->orWhere(DB::raw('LOWER(sp.firstname)'), 'like', $value . '%');
                            });
                            break;

                        case 'contains':
                            $query->where(function ($q) use ($value) {
                                $q->where(DB::raw("LOWER(sp.lastname)"), 'like', '%' . $value . '%')
                                    ->orWhere(DB::raw('LOWER(sp.firstname)'), 'like', '%' . $value . '%');
                            });
                            break;

                        case 'notContains':
                            $query->where(function ($q) use ($value) {
                                $q->where(DB::raw("LOWER(sp.lastname)"), 'not like', '%' . $value . '%')
                                    ->orWhere(DB::raw('LOWER(sp.firstname)'), 'not like', '%' . $value . '%');
                            });
                            break;

                        case 'endsWith':
                            $query->where(function ($q) use ($value) {
                                $q->where(DB::raw("LOWER(sp.lastname)"), 'like', '%' . $value)
                                    ->orWhere(DB::raw('LOWER(sp.firstname)'), 'like', '%' . $value);
                            });
                            break;

                        case 'equals':
                            $query->where(function ($q) use ($value) {
                                $q->where(DB::raw("LOWER(sp.lastname)"), '=', $value)
                                    ->orWhere(DB::raw('LOWER(sp.firstname)'), '=', $value);
                            });
                            break;

                        case 'notEquals':
                            $query->where(function ($q) use ($value) {
                                $q->where(DB::raw("LOWER(sp.lastname)"), '!=', $value)
                                    ->orWhere(DB::raw('LOWER(sp.firstname)'),  '!=', $value);
                            });
                            break;
                    }
                }
            }
        }

        if ($request->has('school') && $request->school != '') {
            $filters = $request->input('school');
            $query->whereIn('sr.school', $filters);
        }
        if ($request->has('type') && $request->type != '') {
            $filters = $request->input('type');
            $query->whereIn('ld.name', $filters);
        }
        if ($request->has('status') && $request->status != '') {
            $filters = $request->input('status');
            $query->whereIn('ls.name', $filters);
        }
        if ($request->has('year') && $request->year != '') {
            $filters = $request->input('year');
            $query->whereIn('s.awarded_year', $filters);
        }


        $scholars = $query->orderBy('id', 'desc')->paginate(10)->through(function ($scholar) {
            return array_merge(
                (array) $scholar, // cast object to array
                [
                    'barangay' => [
                        'code' => $scholar->barangay_code,
                        'name' => $scholar->barangay_name
                    ]
                ],
                [
                    'municipality' => [
                        'code' => $scholar->municipality_code,
                        'name' => $scholar->municipality_name
                    ]
                ],
                [
                    'province' => [
                        'code' => $scholar->provinces_code,
                        'name' => $scholar->provinces_name
                    ]
                ],
                [
                    'region' => [
                        'code' => $scholar->region_code,
                        'name' => $scholar->region_name
                    ]
                ],
            );
        });







        return Inertia::render('scholars/scholarlists', [
            'scholars' => $scholars,
            'school' => $schools,
            'type' => $type,
            'status' => $status,
            'year' => $year,

        ]);
    }



    public function school($request)
    {
        $query = DB::table('scholar_references')->distinct();

        if ($request->user()->role?->name === 'University Coordinator') {
            $schoolName = strtolower($request->user()->campus?->school?->name);
            $query->whereRaw('LOWER(school) LIKE ?', ["%{$schoolName}%"]);
        }

        return $query->pluck('school');
    }


    public function type()
    {
        return DB::table('list_dropdowns')
            ->where('type', 'Type')
            ->pluck('name');
    }


    public function status()
    {
        return DB::table('list_statuses')
            ->pluck('name');
    }

    public function year()
    {
        return DB::table('scholars')
            ->distinct()
            ->orderBy('awarded_year', 'desc')
            ->pluck('awarded_year');
    }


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
        $fields = $request->validate([
            'spas_id' => ['required', 'max:255'],
            'term_id' => ['required', 'max:255'],
            'sy' => ['required', 'max:255'],
            'term' => ['required', 'integer'],
            'term_type' => ['required', 'integer'],
            'total_units' => ['required', 'integer'],
            'gwa' => ['required', 'numeric', 'between:1.00,5.00'],
        ]);

        if (TermRecords::where('term_id', $fields['term_id'])->exists()) {
            return redirect()->back()->with('flash', [
                'status' => 'error',
                'message' => 'This term already exists. Please update the existing term record instead of creating a new one.'
            ]);
        }

        DB::transaction(function () use ($request,  $fields) {

            $termRec =  TermRecords::create($fields);

            $fields2 = $request->validate([
                'subjects' => ['required', 'array'],
                'subjects.*.subjectCode' => ['required', 'max:255'],
                'subjects.*.academic' => ['required', 'boolean'],
                'subjects.*.units' => ['nullable', 'integer'],
                'subjects.*.grade' => ['nullable', 'numeric', 'between:1.00,5.00'],
                'subjects.*.completion' => ['nullable', 'max:255'],
                'subjects.*.remarks' => ['nullable', 'max:255'],
            ]);


            foreach ($fields2['subjects'] as $subject) {
                ScholarGrades::create([
                    'term_id' => $termRec->term_id,
                    'subject_code' => $subject['subjectCode'],
                    'academic_type' => $subject['academic'],
                    'unit' => $subject['units'],
                    'grade' => $subject['grade'],
                    'completion' => $subject['completion'],
                    'remarks' => $subject['remarks'],
                ]);
            }
        });



            if ($request->input('fullscreen')) {
                return to_route('scholars.show', ['scholar' => $fields['spas_id'], 'layout' => 'fullscreen'])->with('flash', [
                    'status' => 'success',
                    'message' => 'Scholar Updated'
                ]);
            }


        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'Grades Submitted Successfully'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id, ActivityLogService $activityLogService)
    {
        $scholar = DB::table('scholars as s')
            ->leftJoin('scholar_references as sr', 's.id', '=', 'sr.scholar_id')
            ->leftJoin('scholar_profiles as sp', 's.id', '=', 'sp.scholar_id')
            ->leftJoin('scholar_histories as sh', 's.id', '=', 'sh.scholar_id')
            ->leftJoin('scholar_information as si', 's.id', '=', 'si.scholar_id')
            ->leftJoin('scholar_education as se', 's.id', '=', 'se.scholar_id')
            ->leftJoin('scholar_addresses as sa', 's.id', '=', 'sa.scholar_id')
            ->leftJoin('list_programs as lp', 's.program_id', '=', 'lp.id')
            ->leftJoin('list_dropdowns as ld', 'lp.type_id', '=', 'ld.id')
            ->leftJoin('list_dropdowns as ldown', 'lp.program_id', '=', 'ldown.id')
            ->leftJoin('list_statuses as ls', 's.status_id', '=', 'ls.id')
            ->leftJoin('location_barangay as lob', 'lob.code', '=', 'sa.barangay_code')
            ->leftJoin('location_municipalities as lom', 'lom.code', '=', 'sa.municipality_code')
            ->leftJoin('location_provinces as lop', 'lop.code', '=', 'sa.province_code')
            ->leftJoin('location_regions as lor', 'lor.code', '=', 'sa.region_code')
            ->select(
                's.id',
                's.spas_id',
                DB::raw("CONCAT(sp.lastname, ', ', sp.firstname,' ', sp.middlename,' ',sp.suffix) as fullname"),
                'sp.lastname',
                'sp.firstname',
                'sp.middlename',
                'sp.suffix',
                DB::raw("TO_CHAR(sp.birthday, 'Mon DD, YYYY') as birthdate"),
                DB::raw("TO_CHAR(sp.birthday, 'MM/DD/YYYY') as raw_birthday"),
                'sp.sex',
                'sr.school',
                'sr.course',
                'ls.color as status_color',
                'ls.others as status_others',
                'ld.name as type',
                'lp.name as program_name',
                'ldown.name as dropdown_name',
                'ls.name as status_name',
                's.awarded_year',
                'sa.address',
                'si.email',
                'si.contact_no',
                'lob.name as barangay_name',
                'lom.name as municipality_name',
                'lop.name as provinces_name',
                'lor.name as region_name',
                'lob.code as barangay_code',
                'lom.code as municipality_code',
                'lop.code as provinces_code',
                'lor.code as region_code',
            )
            ->where('s.spas_id', $id)
            ->first();
        $result = $activityLogService->transformRaw($scholar);

        $activity = actvity_logs::with('profile')
            ->where('scholar_id', $scholar->id)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        $activity = $activityLogService->transform($activity);

        $search = $activityLogService->search([
            'type' => $request->input('search.type'),
            'event' => strtolower($request->input('search.event'))
        ]);




        $termRecords = TermRecords::select('spas_id', 'term_id', 'sy', 'term', 'term_type', 'total_units', 'gwa')
            ->where('spas_id', $id)
            ->get();

        // Fetch all grades for those terms
        $grades = ScholarGrades::select('id','term_id', 'subject_code', 'academic_type', 'unit', 'completion', 'grade', 'remarks')
            ->whereIn('term_id', $termRecords->pluck('term_id'))
            ->get()
            ->groupBy('term_id'); // Group by term_id




        if ($request->inertia() && $request->input('layout') !== 'fullscreen') {
            return Inertia::render('scholars/scholarlists', [
                'scholars' => [],
                'selectedScholar' => $result,
                'activity_logs' => $activity,
                'search' => $search,
                'termRecords' => $termRecords,
                'grades' => $grades,
                'currentUrl' => url()->current(),
                'previousUrl' => url()->previous(),
            ]);
        }
        return Inertia::render('scholars/partials/detailsPartials', [
            'scholars' => [],
            'selectedScholar' => $result,
            'activity_logs' => $activity,
            'search' => $search,
            'currentUrl' => url()->current(),
            'previousUrl' => url()->previous(),
            'termRecords' => $termRecords,
            'grades' => $grades,
        ]);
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
    public function update(ScholarRequest $request, string $spas_id)
    {
        $user = Scholars::where('spas_id', $spas_id)->first();
        $info = ScholarInformations::where('scholar_id', $user->id)->first();
        $address = ScholarsAddress::where('scholar_id', $user->id)->first();
        $profile = ScholarsProfile::where('scholar_id', $user->id)->first();
        $validate = $request->validated();
        $profile->fill([
            'firstname'  => $validate['fname'],
            'middlename' => $validate['mname'],
            'lastname'   => $validate['lname'],
            'suffix'     => $validate['suffix'],
            'sex'        => $validate['sex']['name'] === 'Male' ? 'M' : 'F',
            'birthday'   => $validate['birthdate']
        ]);

        $address->fill([
            'address' => $validate['address'],
            'barangay_code' => $validate['barangay']['code'],
            'municipality_code' => $validate['municipality']['code'],
            'province_code' => $validate['province']['code'],
            'region_code' => $validate['region']['code']
        ]);

        $info->fill([
            'email' => $validate['email'],
            'contact_no' => $validate['contact']
        ]);

        $changes = collect();
        $previous = collect();

        foreach ([$profile, $address, $info] as $model) {
            if ($model->isDirty()) {
                $changes = $changes->merge($model->getDirty());
                $model->save();
                $previous = $previous->merge($model->getPrevious());
            }
        }

        $changes = $changes->toArray();
        $previous =  $previous->except(['updated_at'])->toArray();

        if (count($changes) > 0) {
            event(new ScholarUpdated($profile, $changes, $previous));

            if ($request->input('fullscreen')) {
                return to_route('scholars.show', ['scholar' => $spas_id, 'layout' => 'fullscreen'])->with('flash', [
                    'status' => 'success',
                    'message' => 'Scholar Updated'
                ]);
            }

            return back()->with('flash', [
                'status' => 'success',
                'message' => 'Scholar Updated'
            ]);
        } else {
            return back()->with('flash', [
                'status' => 'info',
                'message' => 'Nothing was updated'
            ]);
        }
    }



    public function updateGrades(Request $request, string $id)  // Changed from $spas_id to $id
{
    // Update Term Record and Grades
    $termRecord = TermRecords::where('term_id', $id)->first();  // Use $id instead of $request->term_id
    if (!$termRecord) {
        return back()->with('flash', [
            'status' => 'error',
            'message' => 'Term Record not found'
        ]);
    }

    $termRecord->update([
        'sy' => $request->sy,
        'term' => $request->term,
        'term_type' => $request->term_type,
        'total_units' => $request->total_units,
        'gwa' => $request->gwa
    ]);

    // Get subjects array from request (not grades)
    $subjects = $request->input('subjects', []);
    
    foreach ($subjects as $subjectData) {
        // Check if this is an existing grade (has ID) or new grade
        if (isset($subjectData['id']) && $subjectData['id']) {
            // Update existing grade
            $grade = ScholarGrades::find($subjectData['id']);
            if ($grade) {
                $grade->update([
                    'subject_code' => $subjectData['subjectCode'],
                    'academic_type' => $subjectData['academic'],
                    'unit' => $subjectData['units'],
                    'grade' => $subjectData['grade'],
                    'completion' => $subjectData['completion'] ?? '',
                    'remarks' => $subjectData['remarks'] ?? ''
                ]);
            }
        } else {
            // Create new grade
            ScholarGrades::create([
                'term_id' => $id,
                'subject_code' => $subjectData['subjectCode'],
                'academic_type' => $subjectData['academic'],
                'unit' => $subjectData['units'],
                'grade' => $subjectData['grade'],
                'completion' => $subjectData['completion'] ?? '',
                'remarks' => $subjectData['remarks'] ?? ''
            ]);
        }
    }

    //  if ($request->input('fullscreen')) {
    //             return to_route('scholars.show', ['scholar' => $fields['spas_id'], 'layout' => 'fullscreen'])->with('flash', [
    //                 'status' => 'success',
    //                 'message' => 'Scholar Updated'
    //             ]);
    //         }

    return back()->with('flash', [
        'status' => 'success',
        'message' => 'Term Record and Grades Updated Successfully'
    ]);
}




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $subject = ScholarGrades::find($id);
        if (!$subject) {
            return back()->with('flash', [
                'status' => 'error',
                'message' => 'Subject not found'
            ]);
        }

        $subject->delete();

        return back()->with('flash', [
            'status' => 'warn',
            'message' => 'Subject removed successfully'
        ]);
    }
}

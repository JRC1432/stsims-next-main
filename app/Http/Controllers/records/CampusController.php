<?php

namespace App\Http\Controllers\records;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\ScholarEducation;
use App\Models\SchoolCampus;
use App\Services\SchoolCampusService;
use App\Models\SchoolsAddress;

class CampusController extends Controller
{

    // School Campus Service for Counter

    protected $schoolCampusService;

    public function __construct(SchoolCampusService $schoolCampusService)
    {
        $this->schoolCampusService = $schoolCampusService;
    }



    public function index(Request $request, $id)
    {   

        $regioncode = $request->input('region_code');
        $provincecode = $request->input('province_code');
        $municipalitycode = $request->input('municipality_code');


        // Showing Header Part via Services
        $school = $this->schoolCampusService->getSchoolById($id);
        // Campuses Table via Services
        $schoolcampus = $this->schoolCampusService->getCampuses($id, $request);
        // Term Options Via Services
         $termOptions =  $this->schoolCampusService->getDropdownOptions('Term Type');
         // Grading Options Via Services
         $gradingOptions =  $this->schoolCampusService->getDropdownOptions('Grading System');
         // Agency Options Via Services
         $agencyOptions = $this->schoolCampusService->getAgencyOptions();
        // Region, Province, Municipality, Barangay Options Via Services
        $regionOptions = $this->schoolCampusService->getRegionOptions();
        $provinceOptions = $this->schoolCampusService->getProvinceOptions($regioncode);
        $municipalityOptions = $this->schoolCampusService->getMunicipalityOptions($provincecode);
        $barangayOptions = $this->schoolCampusService->getBarangayOptions($municipalitycode);
        // Scholar Count      
        $scholarcount = ScholarEducation::where('campus_id', $id)->count();
        // Graduated Scholar Count via Services
        $graduatecount = $this->schoolCampusService->getCountByStatus($id, 3); 
        // Ongoing Scholar Count via Services
        $ongoingcount = $this->schoolCampusService->getCountByStatus($id, 7); 

       return Inertia::render('records/schoolcampus', [
        'schoolcampus' => $schoolcampus,
        'schools' => $school,
        'filters' => $request->only('search'),
        'school_id' => $id,
        'gradingOptions' => $gradingOptions,
        'termOptions' => $termOptions,
        'agencyOptions' => $agencyOptions,
        'regionOptions' => $regionOptions, 
        'municipalityOptions' => $municipalityOptions,  
        'provinceOptions' => $provinceOptions,  
        'barangayOptions' => $barangayOptions,   
        'scholarcount' => $scholarcount,
        'graduatecount' => $graduatecount,
        'ongoingcount' => $ongoingcount,
        ]);
    }


    public function store(Request $request){


        DB::transaction(function () use ($request) {

            $fields = $request->validate([
            'campus' => ['required', 'max:255'],
            'grading_id' => ['required', 'integer'],
            'term_id' => ['required', 'integer'],
            'school_id' => ['required', 'integer'],
            'agency_id' => ['required', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $schoolCampus = SchoolCampus::create($fields);

        $fields2 = $request->validate([
            'address' => ['nullable', 'max:255'],
            'barangay_code' => ['required', 'digits_between:1,12'],
            'municipality_code' => ['required', 'digits_between:1,12'],
            'province_code' => ['required', 'digits_between:1,12'],
            'region_code' => ['required', 'digits_between:1,12'],
        ]);

         $fields2['campus_id'] = $schoolCampus->id;

         SchoolsAddress::create($fields2);
        });

        return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'School Campus Created Successfully'
        ]);
       
    }



     public function update(Request $request, $id)
    {


        $fields = $request->validate([
            'campus' => ['required', 'max:255'],
            'grading_id' => ['required', 'integer'],
            'term_id' => ['required', 'integer'],
            'agency_id' => ['required', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $campus = SchoolCampus::findOrFail($id);

        $campus->fill($fields);
        $campus->save();


         return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'School Campus Updated Successfully'
        ]);

    }


}

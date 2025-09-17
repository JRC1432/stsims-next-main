<?php

namespace App\Http\Controllers\scholars;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Scholars;

use App\Models\actvity_logs;
use App\Http\Requests\Scholar\ScholarRequest;
use App\Models\ScholarsProfile;
use App\Events\ScholarUpdated;
use App\Models\ScholarInformations;
use App\Models\ScholarsAddress;

class ScholarInfoController extends Controller
{

    public function show(Request $request, string $id)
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




        $result = array_merge(
            (array) $scholar,

            [

                'barangay' => [
                    'code' => $scholar->barangay_code ?? null,
                    'name' => $scholar->barangay_name ?? null
                ]
            ],
            [
                'municipality' => [
                    'code' => $scholar->municipality_code ?? null,
                    'name' => $scholar->municipality_name ?? null
                ]
            ],
            [
                'province' => [
                    'code' => $scholar->provinces_code ?? null,
                    'name' => $scholar->provinces_name ?? null
                ]
            ],
            [
                'region' => [
                    'code' => $scholar->region_code ?? null,
                    'name' => $scholar->region_name ?? null
                ]
            ],
            [
                'sex' => [
                    'name'  => $scholar->sex === 'M' ? 'Male' : 'Female',
                    'value' => $scholar->sex,
                ]
            ]
        );


        $activity = actvity_logs::with('profile')
            ->where('scholar_id', $scholar->id)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        $search = collect();
        if ($request->input('search.type') == 'barangay') {
            $query = DB::table('location_barangay as lb')
                ->leftJoin('location_municipalities as lm', 'lm.code', '=', 'lb.municipality_code')
                ->select('lb.name', 'lb.code', 'lm.name as municipal');
            $query->where(function ($q) use ($request) {
                $event = strtolower($request->input('search.event'));
                $q->where(DB::raw('LOWER(lb.name)'), 'like', '%' . $event . '%');
            });
            $search = $query->get();
        }

        if ($request->input('search.type') == 'municipal') {
            $query = DB::table('location_municipalities')
                ->select('name', 'code');
            $query->where(function ($q) use ($request) {
                $event = strtolower($request->input('search.event'));
                $q->where(DB::raw('LOWER(name)'), 'like', '%' . $event . '%');
            });
            $search = $query->get();
        }

        if ($request->input('search.type') == 'province') {
            $query = DB::table('location_provinces')
                ->select('name', 'code');
            $query->where(function ($q) use ($request) {
                $event = strtolower($request->input('search.event'));
                $q->where(DB::raw('LOWER(name)'), 'like', '%' . $event . '%');
            });
            $search = $query->get();
        }
        if ($request->input('search.type') == 'region') {
            $query = DB::table('location_regions')
                ->select('name', 'code');
            $query->where(function ($q) use ($request) {
                $event = strtolower($request->input('search.event'));
                $q->where(DB::raw('LOWER(name)'), 'like', '%' . $event . '%');
            });
            $search = $query->get();
        }

        dd($request);

        return Inertia::render('scholars/partials/detailsPartials', [
            'scholars' => [],
            'selectedScholar' => $result,
            'activity_logs' => $activity,
            'search' => $search
        ]);
    }



    public function update(ScholarRequest $request, string $spas_id)
    {
        dd($request);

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

            return redirect()->back()->with('flash', [
                'status' => 'success',
                'message' => 'Scholar Updated'
            ]);
        } else {
            return redirect()->back()->with('flash', [
                'status' => 'info',
                'message' => 'Nothing was updated'
            ]);
        }
    }
}

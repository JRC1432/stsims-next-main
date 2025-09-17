<?php

namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\SchoolCampus;
use App\Models\Dropdowns;
use App\Models\UserAgencies;
use App\Models\Regions;
use App\Models\Provinces;
use App\Models\Municipalities;
use App\Models\Barangay;

class SchoolCampusService
{


    // Showing Header Part of School Campus Infomations

    public function getSchoolById($id)
    {
        return DB::table('schools as s')
            ->leftJoin('list_dropdowns as d', 's.class_id', '=', 'd.id')
            ->leftJoin('school_campuses as sc', 's.id', '=', 'sc.school_id')
            ->select(
                's.id',
                's.name',
                's.shortcut',
                's.class_id',
                'd.name as d_name',
                's.combiner',
                's.created_at',
                DB::raw('COUNT(sc.school_id) as campus_count'),
                's.is_active'
            )
            ->where('s.id', $id)
            ->groupBy(
                's.id',
                's.name',
                's.shortcut',
                's.class_id',
                'd.name',
                's.combiner',
                's.created_at',
                's.is_active'
            )
            ->orderBy('s.id', 'asc')
            ->first();
    }



    // Queries for Campuses Table


    public function getCampuses(int $id, Request $request)
    {
        $query = SchoolCampus::query()
            ->select([
                's.id',
                'sc.id as school_campus_id',
                'sc.school_id',
                'sc.grading_id',
                'sc.term_id',
                'a.id as agency_id',
                'b.code as b_code',
                'm.code as m_code',
                'p.code as p_code',
                'r.code as r_code',
                's.name',
                'sc.campus',
                'sa.address',
                'b.name as barangay',
                'm.name as municipality',
                'p.name as province',
                'r.region', 
                'g.name as grading',
                't.name as term',
                'a.acronym as agency',
                'sc.is_active',
            ])
            ->from('school_campuses as sc')
            ->leftJoin('schools as s', 'sc.school_id', '=', 's.id')
            ->leftJoin('list_dropdowns as g', 'sc.grading_id', '=', 'g.id')
            ->leftJoin('list_dropdowns as t', 'sc.term_id', '=', 't.id')
            ->leftJoin('school_addresses as sa', 'sc.id', '=', 'sa.campus_id')
            ->leftJoin('location_barangay as b', 'sa.barangay_code', '=', 'b.code')
            ->leftJoin('location_municipalities as m', 'sa.municipality_code', '=', 'm.code')
            ->leftJoin('location_provinces as p', 'sa.province_code', '=', 'p.code')
            ->leftJoin('location_regions as r', 'sa.region_code', '=', 'r.code')
            ->leftJoin('user_agencies as a', 'sc.agency_id', '=', 'a.id')
            ->where('sc.school_id', $id);


        

         if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $query->whereRaw('LOWER(s.name) LIKE ?', ['%' . $searchTerm . '%']);
            $query->orWhereRaw('LOWER(sc.campus) LIKE ?', ['%' . $searchTerm . '%']);
            
        }
            
        return $query->orderBy('s.name', 'asc')->paginate(10);
    }




    public function getDropdownOptions(string $classification)
    {
        return Dropdowns::select('id', 'name', 'classification')
            ->where('classification', $classification)
            ->orderBy('name')
            ->distinct()
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                ];
            });
    }


    public function getAgencyOptions()
    {
        return UserAgencies::select('id', 'acronym')
            ->orderBy('acronym')
            ->distinct()
            ->get()
            ->map(function ($agency) {
                return [
                    'id' => $agency->id,
                    'name' => $agency->acronym,
                ];
            });
    
    }


    public function getRegionOptions()
    {
        return Regions::select('code', 'name')
            ->orderBy('name')
            ->distinct()
            ->get()
            ->map(function ($region) {
                return [
                    'code' => $region->code,
                    'name' => $region->name,
                ];
            });
    }


    public function getProvinceOptions($regionCode)
    {
        return Provinces::select('code', 'name', 'region_code')
            ->where('region_code', $regionCode)
            ->orderBy('name')
            ->distinct()
            ->get()
            ->map(function ($province) {
                return [
                    'code' => $province->code,
                    'name' => $province->name,
                    'region_code' => $province->region_code,
                ];
            });
    }


    public function getMunicipalityOptions($provinceCode)
    {
        return Municipalities::select('code', 'name', 'province_code')
            ->where('province_code', $provinceCode)
            ->orderBy('name')
            ->distinct()
            ->get()
            ->map(function ($municipality) {
                return [
                    'code' => $municipality->code,
                    'name' => $municipality->name,
                    'province_code' => $municipality->province_code,
                ];
            });
    }


    public function getBarangayOptions($municipalityCode)
    {
        return Barangay::select('code', 'name', 'municipality_code')
            ->where('municipality_code', $municipalityCode)
            ->orderBy('name')
            ->distinct()
            ->get()
            ->map(function ($barangay) {
                return [
                    'code' => $barangay->code,
                    'name' => $barangay->name,
                    'municipality_code' => $barangay->municipality_code,
                ];
            });
    }


    // Counter

    public function getCountByStatus(int $campusId, int $statusId): int
    {
        return DB::table('scholars as s')
            ->leftJoin('scholar_education as se', 's.id', '=', 'se.scholar_id')
            ->where('se.campus_id', $campusId)
            ->where('s.status_id', $statusId)
            ->count();
    }



  
}

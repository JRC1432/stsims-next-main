<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ActivityLogService
{
    /**
     * Transform activity logs (replace barangay_code with barangay name).
     *
     * @param \Illuminate\Support\Collection|array $activity
     * @return \Illuminate\Support\Collection|array
     */
    public function transform($activity)
    {
        foreach ($activity as $key => $log) {
            foreach (['changes', 'previous'] as $field) {
                $data = $log->$field;

                if (isset($data['barangay_code'])) {
                    $barangay = DB::table('location_barangay')
                        ->where('code', $data['barangay_code'])
                        ->first();

                    $data['barangay'] = $barangay->name ?? null;
                    unset($data['barangay_code']);

                    $activity[$key]->$field = $data;
                }


                if (isset($data['municipality_code'])) {
                    $municipality = DB::table('location_municipalities')
                        ->where('code', $data['municipality_code'])
                        ->first();

                    $data['municipality'] = $municipality->name ?? null;
                    unset($data['municipality_code']);

                    $activity[$key]->$field = $data;
                }

                if (isset($data['province_code'])) {
                    $province = DB::table('location_provinces')
                        ->where('code', $data['province_code'])
                        ->first();

                    $data['province'] = $province->name ?? null;
                    unset($data['province_code']);

                    $activity[$key]->$field = $data;
                }
                if (isset($data['region_code'])) {
                    $region = DB::table('location_regions')
                        ->where('code', $data['region_code'])
                        ->first();

                    $data['region'] = $region->name ?? null;
                    unset($data['region_code']);

                    $activity[$key]->$field = $data;
                }
            }
        }

        return $activity;
    }

    public function search(array $params)
    {
        $type = $params['type'] ?? null;
        $event = strtolower($params['event'] ?? '');

        if (!$type || !$event) {
            return collect();
        }

        switch ($type) {
            case 'barangay':
                return DB::table('location_barangay as lb')
                    ->leftJoin('location_municipalities as lm', 'lm.code', '=', 'lb.municipality_code')
                    ->select('lb.name', 'lb.code', 'lm.name as municipal')
                    ->whereRaw('LOWER(lb.name) like ?', ["%{$event}%"])
                    ->get();

            case 'municipal':
                return DB::table('location_municipalities')
                    ->select('name', 'code')
                    ->whereRaw('LOWER(name) like ?', ["%{$event}%"])
                    ->get();

            case 'province':
                return DB::table('location_provinces')
                    ->select('name', 'code')
                    ->whereRaw('LOWER(name) like ?', ["%{$event}%"])
                    ->get();

            case 'region':
                return DB::table('location_regions')
                    ->select('name', 'code')
                    ->whereRaw('LOWER(name) like ?', ["%{$event}%"])
                    ->get();

            default:
                return collect();
        }
    }

    public function transformRaw($scholar)
    {
        return array_merge(
            (array) $scholar,
            [
                'barangay' => [
                    'code' => $scholar->barangay_code ?? null,
                    'name' => $scholar->barangay_name ?? null,
                ],
                'municipality' => [
                    'code' => $scholar->municipality_code ?? null,
                    'name' => $scholar->municipality_name ?? null,
                ],
                'province' => [
                    'code' => $scholar->provinces_code ?? null,
                    'name' => $scholar->provinces_name ?? null,
                ],
                'region' => [
                    'code' => $scholar->region_code ?? null,
                    'name' => $scholar->region_name ?? null,
                ],
                'sex' => [
                    'name'  => $scholar->sex === 'M' ? 'Male' : 'Female',
                    'value' => $scholar->sex,
                ],
            ]
        );
    }
}

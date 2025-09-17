<?php

namespace App\Services;

use App\Models\Courses;
use App\Models\Scholars;
use App\Models\Status;

class SchoolUniversityService
{


    public function statusInfo($id)
    {
        $total = Scholars::whereHas('education', function ($query) use ($id) {
            $query->where('campus_id', $id);
        })->count();

        $graduating = Scholars::whereHas('education', function ($query) use ($id) {
            $query->where('campus_id', $id);
        })->whereHas('status', function ($query) use ($id) {
            $query->where('name', 'Graduated');
        })
            ->count();

        $ongoing = Scholars::whereHas('education', function ($query) use ($id) {
            $query->where('campus_id', $id);
        })->whereHas('status', function ($query) use ($id) {
            $query->where('name', 'Ongoing');
        })->count();



        $count = [
            'total'         => $total,
            'graduating'    => $graduating,
            'ongoing'       => $ongoing
        ];



        return $count;
    }

    public function statuses($id)
    {


        $status = Status::select('name')->withCount(['scholars' => function ($query) use ($id) {
            $query->whereHas('education', function ($q) use ($id) {
                $q->where('campus_id', $id);
            });
        }])->where('type', 'Progress')->whereNot('id', 2)
            ->get();


        return $status;
    }


    public function courses()
    {
        //      $roles = UserRole::where('status', 'active')->get()->map(function ($role) {
        //     return [
        //         'id' => $role->id,
        //         'name' => $role->name,
        //     ];
        // });


        $query = Courses::where('is_active', true)->get()->map(function ($course) {
            return [
                'id' => $course->id,
                'name' => $course->shortcut
            ];
        });


        return $query;
    }
}

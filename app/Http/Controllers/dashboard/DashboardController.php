<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('dashboard/dashboardPage', [
            'courseChart' => $this->courseChartData(),
            'genderChart' => $this->genderChartData(),
            'scholarshipTimeline' => $this->scholarshipTimelineData(),
            'schoolChart' => $this->schoolChartData(),
        ]);
    }


    // Optional: add specific methods if you want separate data routes for charts
    public function courseChartData()
    {
        // return data for courseChart.vue
    }

    public function genderChartData()
    {
        // return data for genderChart.vue
    }

    public function scholarshipTimelineData()
    {
        // return data for ScholarshipTimeline.vue
    }

    public function schoolChartData()
    {
        // return data for schoolChart.vue
    }
}

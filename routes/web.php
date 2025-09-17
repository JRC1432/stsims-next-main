<?php

use \App\Http\Controllers\Settings\ProfileController;

use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\affiliation\SchoolController;
use App\Http\Controllers\AgenciesController;
use App\Http\Controllers\dashboard\DashboardController;
use App\Http\Controllers\places\BarangayController;
use App\Http\Controllers\places\MunicipalitiesController;
use App\Http\Controllers\places\RegionsController;
use App\Http\Controllers\places\ProvincesController;
use App\Http\Controllers\records\SchoolsController;
use App\Http\Controllers\records\CampusController;
use App\Http\Controllers\records\CoursesController;
use App\Http\Controllers\records\CampusesController;
use App\Http\Controllers\scholars\ScholarController;
use App\Http\Controllers\grantdetails\FinancialController;
use App\Http\Controllers\grantdetails\ProgramsController;
use App\Http\Controllers\grantdetails\StatusController;
use App\Http\Controllers\dropdown\DropdownController;
use App\Http\Controllers\scholars\ScholarInfoController;
use App\Http\Controllers\records\SchoolsAddressController;
use App\Http\Controllers\scholars\GradesController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Auth/Login', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'authChecker', 'web'])->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    //agencies Routes




    // Records Route
    Route::resource('records/schools', SchoolsController::class);
    Route::resource('records/schools/schoolcampusaddress', SchoolsAddressController::class);
    Route::get('records/schools/schoolcampus/{id}', [CampusController::class, 'index'])->name('records.schoolcampus.index');
    Route::put('records/schools/schoolcampus/{id}', [CampusController::class, 'update'])->name('records.schoolcampus.update');
    Route::post('records/schools/schoolcampus', [CampusController::class, 'store'])->name('records.schoolcampus.store');
    Route::resource('records/courses', CoursesController::class);
    Route::resource('records/campuses', CampusesController::class);

    // Grant Details Routes
    Route::resource('grantdetails/financial', FinancialController::class);
    Route::resource('grantdetails/programs', ProgramsController::class);
    Route::resource('grantdetails/status', StatusController::class);

    // Dropdown  Routes
    Route::get('/dropdown/{type?}', [DropdownController::class, 'index'])->name('dropdowns.index');
    Route::put('/dropdown/{id}', [DropdownController::class, 'update'])->name('dropdowns.update');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload', [ProfileController::class, 'upload'])->name('profile.upload');


    // Test Code Here
    Route::get('/testing', [\App\Http\Controllers\TestingController::class, 'index'])->name('testing.index');


    Route::resource('scholars', ScholarController::class);
    Route::put('/scholars/{id}/grades', [ScholarController::class, 'updateGrades'])->name('scholars.updateGrades');
    //Route::get('/scholars/{spas_id}', [ScholarInfoController::class, 'show'])->name('scholar_info.show');
    // Route::get('/scholars/details/{spas_id}/result', [ScholarInfoController::class, 'search'])->name('scholar_info.search');
    // Route::put('/scholars/details/{spas_id}', [ScholarInfoController::class, 'update'])->name('scholar_info.update');


    Route::get('affiliation/schools', [SchoolController::class, 'index'])->name('affiliation.schools.index');
    Route::put('affiliation/schools/{id}', [SchoolController::class, 'update'])->name('affiliation.schools.update');
    Route::post('affiliation/schools', [SchoolController::class, 'store'])->name('affiliation.schools.store');
    Route::delete('affiliation/schools/{id}', [SchoolController::class, 'destroy'])->name('affiliation.schools.delete');
});



Route::middleware(['auth', 'authChecker', 'web', 'role:Administrator'])->group(function () {
    Route::resource('administrator/role', RoleController::class);
    Route::resource('administrator/user', UserController::class);
    Route::resource('places/barangay', BarangayController::class);
    Route::resource('places/municipalities', MunicipalitiesController::class);
    Route::resource('places/regions', RegionsController::class);
    Route::resource('places/provinces', ProvincesController::class);
    Route::resource('agencies', AgenciesController::class);
});


require __DIR__ . '/auth.php';

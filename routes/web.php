
<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicantDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\CheckAdmissionPeriod;
use App\Models\Program;
use Illuminate\Support\Facades\Route;

// Route::middleware('guest')->group(function () {
//     Route::get('/register', [RegisterController::class, 'create'])->name('register');
//     Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
//     Route::get('/login', [LoginController::class, 'create'])->name('login');
//     Route::post('/login', [LoginController::class, 'store'])->name('login.store')
//         ->middleware('throttle:5,1');
// });

// Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Route::middleware('auth')->prefix('applicant')->name('applicant.')->group(function () {
//     Route::get('/dashboard', ApplicantDashboardController::class)->name('dashboard');
// });

// Route::get('/', [HomeController::class, 'index'])->name('home');

// Route::get('/apply', [HomeController::class, 'apply'])->name('apply')->middleware(CheckAdmissionPeriod::class);

// Route::get('/sampleform', [HomeController::class, 'sampleform'])->name('sampleform');

// Route::post('/sample/request', [HomeController::class, 'request'])->name('sample');

// /*
// Route::get('/admin/programs/{id}/college/{collegeid}', function ($id, $collegeid) {
//     return 'Program ID: ' . $id . ' | College ID: ' . $collegeid;
// });

// Route::get('/admin/programs/{id}', function ($id) {
//     return 'Program ID: ' . $id;
// });

// Route::get('/admin/user/{page?}', function ($page = 1) {
//     return 'Page: ' . $page;
// });
// */

// Route::get('/admin/dashboard', DashboardController::class)->name('admin.dashboard');

// /*
// Route::get('/admin/programs', [ProgramController::class, 'index'])->name('admin.programs.index');
// Route::get('/admin/programs/create', [ProgramController::class, 'create'])->name('admin.programs.create');
// Route::post('/admin/programs', [ProgramController::class, 'store'])->name('admin.programs.store');
// Route::get('/admin/programs/{program}', [ProgramController::class, 'show'])->name('admin.programs.show');
// Route::get('/admin/programs/{program}/edit', [ProgramController::class, 'edit'])->name('admin.programs.edit');
// Route::put('/admin/programs/{program}', [ProgramController::class, 'update'])->name('admin.programs.update');
// Route::delete('/admin/programs/{program}', [ProgramController::class, 'destroy'])->name('admin.programs.destroy');

// */

//public page
Route::get('/', [HomeController::class, 'index'])->name('home');

// apply now
Route::get('/apply', [HomeController::class, 'apply'])->name('apply');

// guest
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store')
        ->middleware('throttle:5,1');
});

// any logged user
Route ::middleware('auth')->group(Function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// applicant
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant. ')->group(function () {
    Route::get('/dashboard', ApplicantDashboardController::class)->name('dashboard');
    //Route::resource('applications', ApplicantController::class); // 
    //Route::resource('documents', DocumentController::class); // App\Http\Controllers\DocumentController
});

//admin area
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::resource('programs', ProgramController::class);
});

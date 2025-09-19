<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\NonAdminController;
use App\Http\Controllers\CourseEnrollController;
use App\Http\Controllers\RolePermissionController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('layouts/dashlite');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/student/dashboard', [NonAdminController::class, 'studentDashboard'])->name('student.dashboard');
    Route::post('/student/enroll/{course}', [NonAdminController::class, 'enroll'])->name('student.enroll');
});

require __DIR__.'/auth.php';



Route::get('/dashlite', function () {
    return view('layouts/dashlite');
});

//Students
Route::resource('students', StudentController::class);

//Courses
Route::resource('courses', CourseController::class);

// course-enroll
Route::resource('course-enroll', CourseEnrollController::class);

//Users
Route::resource('users', UserController::class);

// Roles
Route::resource('roles', RoleController::class);

// assing permission to roles
Route::get('roles/{role}/permissions', [RolePermissionController::class, 'edit'])->name('roles.permissions.edit');
Route::post('roles/{role}/permissions', [RolePermissionController::class, 'update'])->name('roles.permissions.update');

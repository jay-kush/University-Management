<?php

use Illuminate\Support\Facades\Route;

//Backend
use App\Http\Controllers\Backend\BackendIndexController;
use App\Http\Controllers\Backend\BackendLoginController;
use App\Http\Controllers\Backend\BackendProfileController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\CacheController;

//AdminAdmin
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\ConfigurationController;


// Route::get('/check', function () {
//     return view('welcome');
// });

// Clear Cache
Route::get('/clearcache', [CacheController::class, 'caches']);

//LoginPage===========--------------===========>>>>
Route::get('/', [BackendLoginController::class, 'login'])->name('login');
Route::post('/admin', [BackendLoginController::class, 'loginPost'])->name('login.post');
Route::get('admin/logout', [BackendLoginController::class, 'logout'])->name('adminLogout');

// CreateUser
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::patch('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::get('/users/delete/{id}', [UserController::class, 'delete'])->name('users.delete');



// Authentication
Route::group(['middleware' => 'auth'], function () {

    Route::get('/admin/index', [BackendIndexController::class, 'index'])->name('dashboard');


    Route::get('/admin/profile', [BackendProfileController::class, 'index'])->name('profile');
    Route::patch('/admin/profile/{id}', [BackendProfileController::class, 'profileUpdate'])->name('profile.update');



    //Bannner===================================>>-===============>>
    //=================***=========================================
    Route::get('/admin/student', [StudentController::class, 'index'])->name('student');
    Route::get('/admin/student/create', [StudentController::class, 'create'])->name('student.create');
    Route::post('/admin/student/store', [StudentController::class, 'store'])->name('student.store');
    Route::get('/admin/student/{id}/edit', [StudentController::class, 'edit'])->name('student.edit');
    Route::patch('/admin/student/{id}', [StudentController::class, 'update'])->name('student.update');
    Route::get('/admin/student/destroy/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
    Route::post('/admin/student/toggle/{id}', [StudentController::class, 'toggle'])->name('student.toggle');
    Route::get('/admin/student/delete/{id}', [StudentController::class, 'delete']);
    Route::get('/download/{id}/{fileType}', [StudentController::class, 'download']);
    Route::get('/get-universities/{country_id}', [StudentController::class, 'getUniversities'])->name('student.getUniversities');
    Route::get('/get-courses/{university_id}', [StudentController::class, 'getCourses']);
    Route::get('/downloadzip/{id}/{fileTypes}', [StudentController::class, 'downloadMultiple'])->name('download-multiple');
    Route::get('/student/filter', [StudentController::class, 'filter'])->name('student.filter');

    //GENERAL CONFIGURATION==================================================================
    //====================================================================================
    Route::get('/admin/general-configuration', [ConfigurationController::class, 'index'])->name('general-configuration');
    Route::patch('/admin/general-configuration/{id}', [ConfigurationController::class, 'generalConfigUpdate'])->name('general-configuration.update');


});


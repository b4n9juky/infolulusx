<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Public\ResultController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])
->prefix('admin')
->group(function(){

Route::get(
'/dashboard',
[DashboardController::class,'index']
)->name('admin.dashboard');


// import excel

Route::get(
'/import',
[ImportController::class,'index']
)->name('admin.import');

Route::post(
'/import',
[ImportController::class,'store']
)->name('admin.import.store');

//siswa
Route::resource(
'students',
StudentController::class
);


//edit data siswa

Route::get(
'/students/edit',
[StudentController::class,'edit']
)->name('admin.students.edit');

//update data siswa

Route::post(
'/students/update',
[StudentController::class,'update']
)->name('update');

Route::post(
'/publish-kelulusan',
[AnnouncementController::class,'publish']
)->name('publish');


Route::post(
'/tutup-kelulusan',
[AnnouncementController::class,'close']
)->name('close');

});

//cek kelulusan
Route::get('/cek-kelulusan', [ResultController::class,'index'])->name('cek');
Route::post('/cek-kelulusan', [ResultController::class,'check'])->name('cek.proses');

//cetak skl

Route::get(
'/cetak-skl/{student}',
[ResultController::class,'print']
)->name('cetak.skl');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
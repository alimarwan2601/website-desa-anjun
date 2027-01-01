<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PotentialController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\PotentialController as AdminPotentialController;
use App\Http\Controllers\Admin\ProfileController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/potensi', [PotentialController::class, 'index'])->name('potentials.index');
Route::get('/potensi/{potential:slug}', [PotentialController::class, 'show'])->name('potentials.show');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/pengaduan', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/pengaduan', [ComplaintController::class, 'store'])->middleware('throttle:5,1')->name('complaints.store');
Route::get('/pengaduan/lacak', [ComplaintController::class, 'track'])->name('complaints.track');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('/berita', AdminNewsController::class)->names('news')->parameters(['berita' => 'news'])->except(['show']);
        Route::get('/pengaduan', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/pengaduan/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::get('/pengaduan/{complaint}/lampiran', [AdminComplaintController::class, 'download'])->name('complaints.download');
        Route::patch('/pengaduan/{complaint}', [AdminComplaintController::class, 'update'])->name('complaints.update');
        Route::delete('/pengaduan/{complaint}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');
        Route::resource('/potensi', AdminPotentialController::class)->names('potentials')->parameters(['potensi' => 'potential'])->except(['show']);
        Route::get('/profil-desa', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil-desa', [ProfileController::class, 'update'])->name('profile.update');
    });
});
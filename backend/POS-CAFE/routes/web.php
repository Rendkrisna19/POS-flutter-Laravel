<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController; 
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;



Route::get('/', function () {
    // Redirect langsung ke route yang bernama 'login'
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

     Route::resource('menus', MenuController::class);
      Route::resource('categories', CategoryController::class); 
      // Rute untuk laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index'); 
     Route::resource('users', UserController::class);
     Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf'); 
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel'); 
});

require __DIR__.'/auth.php';

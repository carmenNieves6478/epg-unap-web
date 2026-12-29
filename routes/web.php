<?php
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ContinuingEducationController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/nosotros', [AboutController::class, 'index'])->name('about');
Route::get('/maestrias', [ProgramController::class, 'masters'])->name('masters.index');
Route::get('/doctorados', [ProgramController::class, 'doctorates'])->name('doctorates.index');
Route::get('/programa-educacion-continua', [ContinuingEducationController::class, 'index'])->name('continuing-education.index');

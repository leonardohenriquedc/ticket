<?php

use App\Http\Controllers\CallController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Models\Calls;
use App\Models\Status;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/open-call', [CallController::class, 'newCall'])->middleware('auth')->name('open-call');
Route::post('/open-call', [CallController::class, 'create'])->middleware('auth');
Route::delete('/delete-call/{id}', [CallController::class, 'delete'])->middleware('auth')->name('delete-call');
Route::get('/view-call/{id}', [CallController::class, 'viewCall'])->middleware('auth')->name('view-call');
Route::post('/update-call/{id}', [CallController::class, 'update'])->middleware('auth')->name('update-call');

Route::get('/view-calls', [CallController::class, 'index'])->middleware('auth')->name('view-calls');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

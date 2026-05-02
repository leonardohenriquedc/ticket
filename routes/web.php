<?php

use App\Http\Controllers\CallController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SectorController;
use App\Models\Calls;
use App\Models\Status;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function(){
    Route::get('/open-call', [CallController::class, 'newCall'])->name('open-call');
    Route::post('/open-call', [CallController::class, 'create']);
    Route::get('/view-calls', [CallController::class, 'index'])->name('view-calls');
    Route::get('/reopen-call/{id}', [CallController::class, 'reopen'])->name('reopen-call');
});
    
    Route::middleware(['auth', 'role:admin|god'])->group(function(){
        
        Route::get('/view-call/{id}', [CallController::class, 'viewCall'])->name('view-call');
        Route::delete('/delete-call/{id}', [CallController::class, 'delete'])->name('delete-call');
        Route::post('/update-call/{id}', [CallController::class, 'update'])->name('update-call');



        Route::get('/create-view/', [SectorController::class, 'newSector'])->name('create-sector');
        Route::post('/create-view', [SectorController::class, 'create'])->name('create-sector');
        
        Route::get('/view-sectors', [SectorController::class, 'index'])->name('view-sectors');
        Route::get('/update-sector/{id}', [SectorController::class, 'viewSector'])->name('update-sector');
        Route::post('/update-sector/{id}', [SectorController::class, 'update'])->name('update-sector');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

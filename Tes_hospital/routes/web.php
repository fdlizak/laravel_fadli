<?php

use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return redirect()->route('rumah-sakit.index');
})->middleware('auth');


Route::middleware('auth')->group(function () {
    Route::resource('rumah-sakit', RumahSakitController::class);
    Route::delete('rumah-sakit/{id}', [RumahSakitController::class, 'destroy'])->name('rumah-sakit.destroy');
    Route::resource('pasien', PasienController::class);
    Route::delete('pasien/{id}', [PasienController::class,'destroy'])->name('pasien.destroy');
});

require __DIR__.'/auth.php';
Auth::routes();



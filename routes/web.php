<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::middleware(['auth'])->group(function (): void {
    Route::controller(PdfController::class)->group(function (): void {
        Route::get('/cetak-rincian-biaya', 'cetakRincianPerjadin')->name('rincian-biaya');
        Route::get('/cetak-sptjb', 'cetakSptjb')->name('cetak-sptjb');
    });
});

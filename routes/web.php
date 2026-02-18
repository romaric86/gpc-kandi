<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BienPdfController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['web', 'auth'])->group(function () {

    // Formulaire de sélection (filtres)
    Route::get('/admin/biens/pdf', [BienPdfController::class, 'form'])
        ->name('biens.pdf.form');

    // Génération du PDF (avec filtres)
    Route::post('/admin/biens/pdf', [BienPdfController::class, 'generate'])
        ->name('biens.pdf.generate');

});

<?php

use App\Http\Controllers\CvController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('cvs.index');
});

Route::get('cvs/{cv}/pdf', [CvController::class, 'pdf'])->name('cvs.pdf');
Route::resource('cvs', CvController::class);

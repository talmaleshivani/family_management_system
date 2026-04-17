<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FamilyController;

Route::get('/', function () {
    return view('family_form');
});

Route::get('/families', [FamilyController::class, 'index'])->name('family.list');
Route::get('/details/{id}', [FamilyController::class, 'show']);
Route::post('/store', [FamilyController::class, 'store'])->name('family.store');


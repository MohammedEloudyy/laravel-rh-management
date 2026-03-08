<?php

use App\Http\Controllers\EmployerController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('employer.index');
});



Route::get('/employer', [EmployerController::class,'index'])->name('employer.index');
Route::get('/employer/create', [EmployerController::class,'create'])->name('employer.create');
Route::post('/employer', [EmployerController::class,'store'])->name('employer.store');

// toggle the statut between actif/inactif
Route::patch('/employer/{employer}/statut', [EmployerController::class,'toggleStatut'])
    ->name('employer.toggleStatut');

Route::delete('/employer/{employer}', [EmployerController::class,'destroy'])->name('employer.destroy');


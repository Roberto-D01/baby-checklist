<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChecklistController;

Route::get('/', [ChecklistController::class, 'index'])->name('home');
Route::post('/checklist/toggle/{id}', [ChecklistController::class, 'toggle'])->name('checklist.toggle');

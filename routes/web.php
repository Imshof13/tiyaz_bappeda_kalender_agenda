<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController; 

Route::view('/agenda', 'index');

Route::get('/agenda/data', [AgendaController::class, 'index'])
    ->name('agenda.index');
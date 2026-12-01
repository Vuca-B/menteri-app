<?php

use App\Http\Controllers\MenteriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::resource('menteri', MenteriController::class)->except('show');

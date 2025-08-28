<?php

use App\Http\Controllers\LogEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LogEntryController::class, 'index'])->name('home');

Route::resource('log_entries', LogEntryController::class);
<?php

use App\Http\Controllers\InjilyLetterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InjilyLetterController::class, 'index'])->name('injily.letter');
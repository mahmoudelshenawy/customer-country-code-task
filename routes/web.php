<?php

use App\Http\Controllers\Client\CountryCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CountryCodeController::class, 'index'])->name('home');

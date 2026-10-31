<?php

use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::resource('rental', RentalController::class);

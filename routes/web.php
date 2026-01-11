<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GadgetController;


Route::resource('gadgets',GadgetController::class);
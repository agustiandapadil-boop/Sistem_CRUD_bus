<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusController;

Route::resource('bus', BusController::class);

Route::get('/', function () {
    return view('welcome');
});

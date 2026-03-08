<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeController;


Route::get('/', [EmployeeController::class, 'index']);

Route::resource('create-employees', EmployeeController::class);


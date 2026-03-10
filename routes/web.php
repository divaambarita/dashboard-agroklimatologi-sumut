<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IklimController;

Route::get('/', [IklimController::class, 'index']);

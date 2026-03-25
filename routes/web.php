<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Studentcontroller;
Route :: prefix('admin')->group(function () {
    Route::resource('students',Studentcontroller ::class);
    });


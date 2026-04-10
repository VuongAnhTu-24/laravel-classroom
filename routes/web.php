<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassroomController;

// Trang test (check 404)
Route::get('/test', function () {
    return 'OK';
});

// Trang chủ (redirect về classrooms)
Route::get('/', function () {
    return redirect()->route('classrooms.index');
});

// CRUD classrooms
Route::resource('classrooms', ClassroomController::class);
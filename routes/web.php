
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// Student ro'yxatdan o'tish
Route::get('/students', [StudentController::class, 'index']);

// Studentni saqlash
Route::post('/students', [StudentController::class, 'store']);

// Studentlar ro'yxati
Route::get('/student-list', [StudentController::class, 'list']);

// Studentni tahrirlash sahifasi
Route::get('/students/{id}/edit', [StudentController::class, 'edit']);

// Student ma'lumotlarini yangilash
Route::put('/students/{id}', [StudentController::class, 'update']);

// Studentni o'chirish
Route::delete('/students/{id}', [StudentController::class, 'destroy']);

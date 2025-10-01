<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentRegisterController;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\TaskController;


// Registration
Route::get('student/register', [StudentRegisterController::class, 'showRegisterForm'])->name('student.register');
Route::post('student/register', [StudentRegisterController::class, 'register']);

// Login
Route::get('student/login', [StudentLoginController::class, 'showLoginForm'])->name('student.login');
Route::post('student/login', [StudentLoginController::class, 'login']);
Route::post('student/logout', [StudentLoginController::class, 'logout'])->name('student.logout');

// Route::get('student/dashboard', function(){
//     return view('students.dashboard');
// })->middleware('auth:student');
 

Route::get('student/dashboard', [StudentLoginController::class, 'dashboard'])
    ->name('student.dashboard')
    ->middleware('auth:student');


Route::middleware('auth:student')->group(function () {
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});
Route::get('/login', function () {
    return redirect()->route('student.login');
})->name('login');

Route::get('/students', [StudentLoginController::class, 'allStudents']);

Route::get('/', function () {
    return view('welcome');
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

Route::get('/', [WebController::class, 'index'])->name('index');

Route::get('/login', [WebController::class, 'showLogin'])->name('login');
Route::get('/register', [WebController::class, 'showRegister'])->name('register');
Route::post('/login', [WebController::class, 'login']);
Route::post('/register', [WebController::class, 'register']);
Route::get('/logout', [WebController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [WebController::class, 'profile'])->name('profile');
    Route::get('/diary', [WebController::class, 'diary'])->name('diary');
    Route::post('/add-grade', [WebController::class, 'addGrade'])->name('add-grade');
    Route::get('/students/{classId}', [WebController::class, 'getStudents']);
    Route::post('/change-password', [WebController::class, 'changePassword'])->name('change-password');

    Route::get('/admin-panel', [WebController::class, 'adminPanel'])->name('admin-panel');

    Route::post('/admin/add-class', [WebController::class, 'addClass'])->name('admin.add-class');
    Route::delete('/admin/delete-class/{id}', [WebController::class, 'deleteClass'])->name('admin.delete-class');

    Route::post('/admin/add-subject', [WebController::class, 'addSubject'])->name('admin.add-subject');
    Route::delete('/admin/delete-subject/{id}', [WebController::class, 'deleteSubject'])->name('admin.delete-subject');

    Route::post('/admin/add-student', [WebController::class, 'addStudent'])->name('admin.add-student');
    Route::delete('/admin/delete-student/{id}', [WebController::class, 'deleteStudent'])->name('admin.delete-student');

    Route::put('/admin/update-grade/{id}', [WebController::class, 'updateGrade'])->name('admin.update-grade');
});

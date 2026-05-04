<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;

Route::get('/', [PageController::class, 'splash'])->name('splash');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/signup', [PageController::class, 'signup'])->name('signup');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/signup', [AuthController::class, 'signup']);

Route::resource('students', StudentController::class);
Route::resource('attendances', AttendanceController::class);
Route::resource('grades', GradeController::class);
Route::resource('fees', FeeController::class);
Route::resource('courses', CourseController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('books', BookController::class);
Route::resource('timetables', TimetableController::class);
Route::resource('exams', ExamController::class);
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
	Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
	Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
	Route::post('/profile/avatar/remove', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
});

// Logout (POST)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
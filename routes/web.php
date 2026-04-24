<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\SppController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Staff\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;

Route::get('/', function () {
    return redirect('/login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); // Student Login
Route::post('/login', [AuthController::class, 'loginStudent']);

Route::get('/login/admin', [AuthController::class, 'showAdminLoginForm'])->name('login.admin'); // Admin/Staff Login
Route::post('/login/admin', [AuthController::class, 'loginAdmin']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::resource('students', StudentController::class)->parameters(['students' => 'student']);
    Route::resource('staff', StaffController::class)->parameters(['staff' => 'staff']);
    Route::resource('classes', ClassController::class)->parameters(['classes' => 'class']);
    Route::resource('spps', SppController::class)->parameters(['spps' => 'spp']);
    
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
});

// Staff Routes
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');
    
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('dashboard');
    Route::post('/payments', [StudentPaymentController::class, 'store'])->name('payments.store');
});

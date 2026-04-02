<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentPageController;
use App\Http\Controllers\EmployeePageController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserAccountPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->hasRole('Admin')
        ? redirect('/admin')
        : redirect()->route('dashboard');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::redirect('/admin/login', '/login');
    Route::redirect('/register', '/login');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:view dashboard')
        ->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])
        ->middleware('permission:view dashboard')
        ->name('dashboard.stats');

    Route::get('/employees', [EmployeePageController::class, 'index'])
        ->middleware('permission:view employees page')
        ->name('employees.index');
    Route::get('/employees/data', [EmployeePageController::class, 'data'])
        ->middleware('permission:view employees page')
        ->name('employees.data');
    Route::post('/employees', [EmployeePageController::class, 'store'])
        ->middleware('permission:manage employees')
        ->name('employees.store');
    Route::put('/employees/{employee}', [EmployeePageController::class, 'update'])
        ->middleware('permission:manage employees')
        ->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeePageController::class, 'destroy'])
        ->middleware('permission:manage employees')
        ->name('employees.destroy');

    Route::get('/departments', [DepartmentPageController::class, 'index'])
        ->middleware('permission:view departments page')
        ->name('departments.index');
    Route::get('/departments/data', [DepartmentPageController::class, 'data'])
        ->middleware('permission:view departments page')
        ->name('departments.data');
    Route::post('/departments', [DepartmentPageController::class, 'store'])
        ->middleware('permission:manage departments')
        ->name('departments.store');
    Route::put('/departments/{department}', [DepartmentPageController::class, 'update'])
        ->middleware('permission:manage departments')
        ->name('departments.update');
    Route::delete('/departments/{department}', [DepartmentPageController::class, 'destroy'])
        ->middleware('permission:manage departments')
        ->name('departments.destroy');

    Route::get('/user-accounts', [UserAccountPageController::class, 'index'])
        ->middleware('permission:view user accounts page')
        ->name('user-accounts.index');
    Route::get('/user-accounts/data', [UserAccountPageController::class, 'data'])
        ->middleware('permission:view user accounts page')
        ->name('user-accounts.data');
    Route::post('/user-accounts', [UserAccountPageController::class, 'store'])
        ->middleware('permission:manage users')
        ->name('user-accounts.store');
    Route::put('/user-accounts/{user}', [UserAccountPageController::class, 'update'])
        ->middleware('permission:manage users')
        ->name('user-accounts.update');
    Route::delete('/user-accounts/{user}', [UserAccountPageController::class, 'destroy'])
        ->middleware('permission:manage users')
        ->name('user-accounts.destroy');

    Route::get('/messages', [MessageController::class, 'index'])
        ->middleware('permission:view about page')
        ->name('messages');
    Route::get('/messages/data', [MessageController::class, 'data'])
        ->middleware('permission:view about page')
        ->name('messages.data');
    Route::post('/messages', [MessageController::class, 'store'])
        ->middleware('permission:view about page')
        ->name('messages.store');

    Route::get('/profile', [PageController::class, 'profile'])
        ->middleware('permission:view contact page')
        ->name('profile');

    Route::redirect('/about', '/messages');
    Route::redirect('/contact', '/profile');
});

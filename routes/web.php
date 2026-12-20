<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesPipelineController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'redirectHomeToLogin']);

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/sales/login', [AuthController::class, 'showSales'])->name('sales.login');
    Route::post('/sales/login', [AuthController::class, 'loginSales'])->name('sales.login.post');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'redirectHomeToLogin'])->name('dashboard');

    Route::middleware('role:Admin,Sales')->group(function (): void {
        Route::resource('leads', LeadController::class)->except('show');
        Route::resource('contacts', ContactController::class)->except('show');
        Route::get('/pipeline', [SalesPipelineController::class, 'index'])->name('pipeline.index');
        Route::patch('/pipeline/{lead}', [SalesPipelineController::class, 'update'])->name('pipeline.update');
        Route::get('/followups', [FollowUpController::class, 'index'])->name('followups.index');
        Route::get('/followups/create', [FollowUpController::class, 'create'])->name('followups.create');
        Route::post('/followups', [FollowUpController::class, 'store'])->name('followups.store');
    });

    Route::middleware('role:Admin')->group(function (): void {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::resource('users', UserController::class);

        Route::prefix('admin')->name('admin.')->group(function (): void {
            Route::get('/sales', [UserController::class, 'salesIndex'])->name('sales.index');
            Route::get('/sales/{user}', [UserController::class, 'show'])
                ->whereNumber('user')
                ->name('sales.show');
        });
    });

    Route::get('/sales/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:Sales')
        ->name('sales.dashboard');
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IncidentController;

// HOME
Route::get('/', function () {
    return redirect()->route('login');
});

// AUTHENTICATION ROUTES
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');

});

// LOGOUT
Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// MDRRMO ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // ADMIN: INCIDENT UPDATE HISTORY
        Route::get('/updates', [IncidentController::class, 'adminUpdates'])
            ->name('updates.index');

        // ADMIN: MONITORING OVERVIEW
        Route::get('/monitoring', [IncidentController::class, 'adminMonitoring'])
            ->name('monitoring.index');

        // View All Incident Reports
        Route::get('/incidents', [IncidentController::class, 'adminIndex'])
            ->name('incidents.index');

        // View Incident Details
        Route::get('/incidents/{incident}', [IncidentController::class, 'adminShow'])
            ->name('incidents.show');

        // Update Incident Status
        Route::put('/incidents/{incident}/status', [IncidentController::class, 'updateStatus'])
            ->name('incidents.status');

    });


// ==========================================
// BARANGAY EMPLOYEE ROUTES
// ==========================================

Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        // Employee Dashboard
        Route::get('/dashboard', function () {
            return view('employee.dashboard');
        })->name('dashboard');

        // View Barangay Incident Reports
        Route::get('/incidents', [IncidentController::class, 'employeeIndex'])
            ->name('incidents.index');

        // EMPLOYEE: INCIDENT STATUS TRACKING
        Route::get('/incident-status', [IncidentController::class, 'employeeStatus'])
            ->name('incidents.status');

        // Show Incident Submission Form
        Route::get('/incidents/create', [IncidentController::class, 'create'])
            ->name('incidents.create');

        // Submit New Incident
        Route::post('/incidents', [IncidentController::class, 'store'])
            ->name('incidents.store');

        
        Route::get('/incidents/{incident}/edit', [IncidentController::class, 'edit'])
            ->name('incidents.edit');

        Route::put('/incidents/{incident}', [IncidentController::class, 'update'])
            ->name('incidents.update');

        Route::delete('/incidents/{incident}', [IncidentController::class, 'destroy'])
            ->name('incidents.destroy');

        // View Own Barangay Incident Details
        Route::get('/incidents/{incident}', [IncidentController::class, 'employeeShow'])
            ->name('incidents.show');

    });
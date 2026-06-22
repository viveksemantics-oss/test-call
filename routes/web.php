<?php

use App\Http\Controllers\CallController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard
Route::get('/', function () {
    return redirect('/dashboard');
});

// Public routes (no auth required)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Protected routes (auth required)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Call routes
    Route::prefix('calls')->group(function () {
        Route::get('/', [CallController::class, 'index'])->name('calls.index');
        Route::post('/store', [CallController::class, 'store'])->name('calls.store');
        Route::post('/start-call', [CallController::class, 'startCall'])->name('calls.start');
        Route::put('/end-call/{id}', [CallController::class, 'endCall'])->name('calls.end');
        Route::get('/contacts-list', [CallController::class, 'getContactsList'])->name('calls.contacts-list');
        Route::get('/export', [CallController::class, 'export'])->name('calls.export');
        Route::get('/{id}', [CallController::class, 'show'])->name('calls.show');
        Route::put('/{id}/status', [CallController::class, 'updateStatus'])->name('calls.update-status');
        Route::get('/contacts/{contactId}/history', [CallController::class, 'getContactHistory'])->name('calls.contact-history');
    });

    // Contact Import Routes - MUST BE BEFORE resource route
    Route::prefix('contacts')->group(function () {
        Route::get('/import', [ContactController::class, 'showImportForm'])->name('contacts.import');
        Route::post('/import', [ContactController::class, 'import'])->name('contacts.import.store');
        Route::get('/template', [ContactController::class, 'downloadTemplate'])->name('contacts.template');
    });

    // Contact routes (Resource) - MUST BE AFTER import routes
    Route::resource('contacts', ContactController::class);
});

// Auth routes
require __DIR__.'/auth.php';
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupplementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Redirect root l login ─────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

// ── Authentication ────────────────────────────────────────
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── OWNER ─────────────────────────────────────────────────
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');

        // Staff management
        Route::controller(StaffController::class)->group(function () {
            Route::get('/staff',                 'index')->name('staff.index');
            Route::get('/staff/create',          'create')->name('staff.create');
            Route::post('/staff',                'store')->name('staff.store');
            Route::patch('/staff/{user}/toggle', 'toggleStatus')->name('staff.toggle');
            Route::delete('/staff/{user}',       'destroy')->name('staff.destroy');
        });

        // Supplements — owner kayshuf kull sales dyal staff
        Route::get('/supplements', [SupplementController::class, 'ownerIndex'])->name('supplements.index');
});

// ── STAFF ─────────────────────────────────────────────────
Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        // Members CRUD
        Route::resource('members', MemberController::class);

        // Supplements — staff kaykteb w kayshuf sales dyalo
        Route::get('/supplements',                     [SupplementController::class, 'index'])->name('supplements.index');
        Route::post('/supplements',                    [SupplementController::class, 'store'])->name('supplements.store');
        Route::delete('/supplements/{supplementSale}', [SupplementController::class, 'destroy'])->name('supplements.destroy');
        Route::get('/members/{member}/invoice', [MemberController::class, 'invoice'])->name('members.invoice');
});
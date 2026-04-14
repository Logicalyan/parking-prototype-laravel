<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Operator;
use App\Http\Controllers\Member;
use Illuminate\Support\Facades\Route;

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Users & operator assignment
        Route::resource('users', Admin\UserController::class);
        Route::post('users/{user}/assign-gate', [Admin\UserController::class, 'assignGate'])->name('users.assign-gate');

        // Locations → Zones → Slots (nested)
        Route::resource('locations', Admin\LocationController::class);
        Route::post('locations/{location}/zones', [Admin\LocationController::class, 'storeZone'])->name('locations.zones.store');
        Route::put('zones/{zone}', [Admin\LocationController::class, 'updateZone'])->name('zones.update');
        Route::delete('zones/{zone}', [Admin\LocationController::class, 'destroyZone'])->name('zones.destroy');
        Route::post('zones/{zone}/slots', [Admin\LocationController::class, 'storeSlots'])->name('zones.slots.store');
        Route::put('slots/{slot}', [Admin\LocationController::class, 'updateSlot'])->name('slots.update');

        // Gates & operator assignment
        Route::resource('gates', Admin\GateController::class);
        Route::post('gates/{gate}/assign-operator', [Admin\GateController::class, 'assignOperator'])->name('gates.assign-operator');
        Route::delete('operator-gates/{operatorGate}', [Admin\GateController::class, 'removeOperator'])->name('operator-gates.destroy');

        // Tariffs
        Route::resource('tariffs', Admin\TariffController::class);

        // Statistics
        Route::get('statistics', [Admin\StatisticsController::class, 'index'])->name('statistics.index');
        Route::get('statistics/export', [Admin\StatisticsController::class, 'export'])->name('statistics.export');

        // Sessions (view-only for admin)
        Route::get('sessions', [Admin\SessionController::class, 'index'])->name('sessions.index');
        Route::get('sessions/{session}', [Admin\SessionController::class, 'show'])->name('sessions.show');
    });

// ─── Operator ─────────────────────────────────────────────────────────────────
Route::prefix('operator')
    ->name('operator.')
    ->middleware(['auth', 'role:operator'])
    ->group(function () {

        Route::get('/dashboard', fn() => redirect()->route('operator.entry.index'))->name('dashboard');

        // Entry Gate
        Route::get('entry', [Operator\EntryController::class, 'index'])->name('entry.index');
        Route::post('entry/check-in', [Operator\EntryController::class, 'checkIn'])->name('entry.check-in');
        Route::get('entry/ticket/{session}', [Operator\EntryController::class, 'ticket'])->name('entry.ticket');

        // Exit Gate
        Route::get('exit', [Operator\ExitController::class, 'index'])->name('exit.index');
        Route::post('exit/lookup', [Operator\ExitController::class, 'lookup'])->name('exit.lookup');
        Route::post('exit/{session}/payment', [Operator\ExitController::class, 'processPayment'])->name('exit.payment');
        Route::get('exit/{session}/receipt', [Operator\ExitController::class, 'receipt'])->name('exit.receipt');
        Route::post('exit/{session}/prepay', [Operator\ExitController::class, 'prepay'])->name('exit.prepay');
    });

// ─── Member ───────────────────────────────────────────────────────────────────
Route::prefix('member')
    ->name('member.')
    ->middleware(['auth', 'role:member'])
    ->group(function () {

        Route::get('/dashboard', [Member\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/history', [Member\DashboardController::class, 'history'])->name('history');
    });

// ─── Root redirect ────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (!auth()->check()) return redirect()->route('login');
    return match (auth()->user()->role) {
        'admin'    => redirect()->route('admin.dashboard'),
        'operator' => redirect()->route('operator.dashboard'),
        'member'   => redirect()->route('member.dashboard'),
        default    => redirect()->route('login'),
    };
});

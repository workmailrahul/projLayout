<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    Auth::user()->hasPermissionTo('view_dashboard');
    $data = [];
    $usersQuery = \App\Models\User::query();
    $data['usersCount'] = $usersQuery->count();
    $data['activeUsers'] =$usersQuery->whereNotNull('email_verified_at')->count();
    $data['rolesCount'] = \App\Models\Role::count();
    return Inertia::render('Dashboard', $data);
})->middleware(['auth', 'verified'])->name('dashboard');

// Role management routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('roles', App\Http\Controllers\RoleController::class);
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::post('users/bulk-delete', [App\Http\Controllers\UserController::class, 'bulkDelete'])->name('users.bulk-delete');
});
require __DIR__ . '/settings.php';

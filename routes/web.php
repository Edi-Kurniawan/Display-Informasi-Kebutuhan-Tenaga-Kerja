<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermintaanController;
use App\Http\Controllers\DisplayController;

/*
|--------------------------------------------------------------------------
| DEFAULT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/display');
});

/*
|--------------------------------------------------------------------------
| DISPLAY (TV)
|--------------------------------------------------------------------------
*/
Route::get('/display', [DisplayController::class, 'index'])
    ->name('display.index');

/*
|--------------------------------------------------------------------------
| ADMIN (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Permintaan Tenaga Kerja (CRUD)
        Route::get('/permintaan', [PermintaanController::class, 'index'])
            ->name('permintaan.index');

        Route::get('/permintaan/create', [PermintaanController::class, 'create'])
            ->name('permintaan.create');

        Route::post('/permintaan', [PermintaanController::class, 'store'])
            ->name('permintaan.store');

        Route::get('/permintaan/{permintaan}/edit', [PermintaanController::class, 'edit'])
            ->name('permintaan.edit');

        Route::put('/permintaan/{permintaan}', [PermintaanController::class, 'update'])
            ->name('permintaan.update');

        Route::delete('/permintaan/{permintaan}', [PermintaanController::class, 'destroy'])
            ->name('permintaan.destroy');
    });

/*
|--------------------------------------------------------------------------
| REDIRECT DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__ . '/auth.php';

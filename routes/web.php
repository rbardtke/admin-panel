<?php

use Illuminate\Support\Facades\Route;
use OGame\Modules\AdminPanel\Http\Controllers\DashboardController;
use OGame\Modules\AdminPanel\Http\Controllers\DeveloperShortcutsController;
use OGame\Modules\AdminPanel\Http\Controllers\RulesController;
use OGame\Modules\AdminPanel\Http\Controllers\ServerSettingsController;

Route::middleware(['auth', 'globalgame', 'locale', 'admin'])
    ->prefix('admin-panel')
    ->name('admin-panel.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/server-settings', [ServerSettingsController::class, 'index'])->name('server-settings');
        Route::post('/server-settings', [ServerSettingsController::class, 'update'])->name('server-settings.update');

        Route::get('/rules', [RulesController::class, 'index'])->name('rules');
        Route::post('/rules', [RulesController::class, 'update'])->name('rules.update');

        Route::get('/developer-shortcuts', [DeveloperShortcutsController::class, 'index'])->name('developer-shortcuts');
        Route::post('/developer-shortcuts', [DeveloperShortcutsController::class, 'update'])->name('developer-shortcuts.update');
        Route::post('/developer-shortcuts/resources', [DeveloperShortcutsController::class, 'updateResources'])->name('developer-shortcuts.update-resources');
        Route::post('/developer-shortcuts/create-at-coords', [DeveloperShortcutsController::class, 'createAtCoords'])->name('developer-shortcuts.create-at-coords');
        Route::post('/developer-shortcuts/create-debris', [DeveloperShortcutsController::class, 'createDebris'])->name('developer-shortcuts.create-debris');
        Route::post('/developer-shortcuts/update-dark-matter', [DeveloperShortcutsController::class, 'updateDarkMatter'])->name('developer-shortcuts.update-dark-matter');
        Route::post('/developer-shortcuts/impersonate', [DeveloperShortcutsController::class, 'impersonate'])->name('developer-shortcuts.impersonate');
    });

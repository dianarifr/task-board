<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PrototypeController;
use App\Http\Controllers\ThemeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::redirect('/login', '/')->name('login');

Route::middleware('guest')->group(function (): void {
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
        ->middleware('throttle:google-redirect')
        ->name('auth.google.redirect');

    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->middleware('throttle:google-callback')
        ->name('auth.google.callback');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    })->name('logout');

    Route::get('/boards', [BoardController::class, 'index'])->name('boards.index');
    Route::post('/boards', [BoardController::class, 'store'])
        ->middleware('throttle:boards-store')
        ->name('boards.store');
    Route::get('/boards/{board}', [BoardController::class, 'show'])->name('boards.show');

    Route::put('/theme', [ThemeController::class, 'update'])->name('theme.update');
});

if (app()->environment('local')) {
    Route::prefix('prototype')->name('prototype.')->group(function (): void {
        Route::get('login', [PrototypeController::class, 'login'])->name('login');

        Route::middleware('auth')->group(function (): void {
            Route::get('board', [PrototypeController::class, 'board'])->name('board');
            Route::get('task', [PrototypeController::class, 'task'])->name('task');
            Route::get('task/create', [PrototypeController::class, 'taskCreate'])->name('task.create');
            Route::get('task/edit', [PrototypeController::class, 'taskEdit'])->name('task.edit');
            Route::get('archive', [PrototypeController::class, 'archive'])->name('archive');
            Route::get('states', [PrototypeController::class, 'states'])->name('states');
        });
    });
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Wasit;
use App\Http\Controllers\Public;

// Public standings
Route::get('/standings/{tournament}', [Public\StandingsController::class, 'index'])
    ->name('public.standings');

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(
            auth()->user()->isAdmin() ? 'admin.dashboard' : 'wasit.dashboard'
        );
    }
    return redirect()->route('login');
});

// Auth routes (Breeze)
require __DIR__.'/auth.php';

// Admin routes
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        // Tournaments
        Route::resource('tournaments', Admin\TournamentController::class);

        // Generate schedule
        Route::post('/tournaments/{tournament}/generate-schedule', [Admin\TournamentController::class, 'generateSchedule'])
            ->name('tournaments.generate-schedule');

        // Participants
        Route::post('/tournaments/{tournament}/participants/import', [Admin\ParticipantController::class, 'import'])
            ->name('tournaments.participants.import');

        Route::get('/tournaments/{tournament}/participants/import', [Admin\ParticipantController::class, 'importForm'])
            ->name('tournaments.participants.import-form');

        Route::resource('tournaments.participants', Admin\ParticipantController::class)
            ->only(['index', 'store', 'destroy']);

        // Standings
        Route::get('/tournaments/{tournament}/standings', [Admin\StandingsController::class, 'index'])
            ->name('tournaments.standings');

        // Matches per tournament
        Route::get('/tournaments/{tournament}/matches', [Admin\MatchController::class, 'index'])
            ->name('tournaments.matches.index');

        Route::get('/tournaments/{tournament}/matches/{match}/edit', [Admin\MatchController::class, 'edit'])
            ->name('tournaments.matches.edit');

        Route::put('/tournaments/{tournament}/matches/{match}', [Admin\MatchController::class, 'update'])
            ->name('tournaments.matches.update');

        Route::post('/tournaments/{tournament}/matches/{match}/assign-referee', [Admin\MatchController::class, 'assignReferee'])
            ->name('tournaments.matches.assign-referee');
    });

// Redirect /dashboard to admin or wasit dashboard based on role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('wasit.dashboard');
})->middleware(['auth'])->name('dashboard');

// Wasit routes
Route::prefix('wasit')
    ->middleware(['auth', 'wasit'])
    ->name('wasit.')
    ->group(function () {

        Route::get('/dashboard', [Wasit\MatchController::class, 'index'])
            ->name('dashboard');

        Route::get('/matches/{match}/scoreboard', [Wasit\MatchController::class, 'scoreboard'])
            ->name('matches.scoreboard');
    });

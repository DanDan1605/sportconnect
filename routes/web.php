<?php

use App\Http\Controllers\AdminTournamentController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CoachPortalController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\SportsSessionController;
use App\Models\Coach;
use App\Models\Court;
use App\Models\CourtBooking;
use App\Models\Player;
use App\Models\SessionBooking;
use App\Models\SportsSession;
use App\Models\Tournament;
use App\Models\TournamentEntry;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/dashboard', function () {
    if (Auth::guard('web')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::guard('coach')->check()) {
        return redirect()->route('coach.dashboard');
    }

    return redirect()->route('client.explore');
})->middleware(['auth:web,coach,player'])->name('dashboard');

// Client Portal (Players + Secondary "Player View" for Coaches)
Route::middleware(['auth:coach,player'])->group(function () {
    Route::get('/explore', [ClientController::class, 'index'])->name('client.explore');

    // Matchmaking & Coaching Session Booking
    Route::get('/sessions/{sportsSession}/book', [ClientController::class, 'showBooking'])->name('client.sessions.book');
    Route::post('/sessions/{sportsSession}/confirm', [ClientController::class, 'confirmBooking'])->name('client.sessions.confirm');

    // Standalone Court Rental
    Route::get('/courts/{court}/book', [ClientController::class, 'showCourtBooking'])->name('client.courts.book');
    Route::post('/courts/{court}/confirm', [ClientController::class, 'confirmCourtBooking'])->name('client.courts.confirm');

    // Approved Tournaments (Solo / Team Registration)
    Route::get('/tournaments', [ClientController::class, 'tournaments'])->name('client.tournaments.index');
    Route::get('/tournaments/{tournament}/register', [ClientController::class, 'showTournamentRegister'])->name('client.tournaments.register');
    Route::post('/tournaments/{tournament}/confirm', [ClientController::class, 'confirmTournamentRegister'])->name('client.tournaments.confirm');
    Route::delete('/tournament-entries/{entry}/cancel', [ClientController::class, 'cancelTournamentEntry'])->name('client.tournaments.cancel');

    // My Bookings (Sessions + Court Rentals + Tournaments)
    Route::get('/my-bookings', [ClientController::class, 'myBookings'])->name('client.bookings');
    Route::delete('/bookings/{booking}/cancel', [ClientController::class, 'cancelBooking'])->name('client.bookings.cancel');
    Route::delete('/court-bookings/{courtBooking}/cancel', [ClientController::class, 'cancelCourtBooking'])->name('client.court-bookings.cancel');

    // Player Self-Service Profile Editor
    Route::get('/my-profile', [ClientController::class, 'editProfile'])->name('client.profile.edit');
    Route::put('/my-profile', [ClientController::class, 'updateProfile'])->name('client.profile.update');
});

// Dedicated Coach Portal (Amber/Slate Sidebar Workspace)
Route::middleware(['auth:coach'])->prefix('coach')->name('coach.')->group(function () {
    Route::get('/dashboard', [CoachPortalController::class, 'dashboard'])->name('dashboard');

    // Sessions Workflow (Index -> Create -> Dedicated Manage & Attendance)
    Route::get('/sessions', [CoachPortalController::class, 'sessions'])->name('sessions.index');
    Route::get('/sessions/create', [CoachPortalController::class, 'createSession'])->name('sessions.create');
    Route::post('/sessions', [CoachPortalController::class, 'storeSession'])->name('sessions.store');
    Route::get('/sessions/{sportsSession}', [CoachPortalController::class, 'showSession'])->name('sessions.show');
    Route::delete('/sessions/{sportsSession}', [CoachPortalController::class, 'destroySession'])->name('sessions.destroy');
    Route::patch('/bookings/{booking}/toggle-attendance', [CoachPortalController::class, 'toggleAttendance'])->name('bookings.attendance');

    // Tournaments Workflow (Propose -> Pending Admin Approval -> Resubmit / Manage Entries)
    Route::get('/tournaments', [CoachPortalController::class, 'tournaments'])->name('tournaments.index');
    Route::get('/tournaments/create', [CoachPortalController::class, 'createTournament'])->name('tournaments.create');
    Route::post('/tournaments', [CoachPortalController::class, 'storeTournament'])->name('tournaments.store');
    Route::get('/tournaments/{tournament}', [CoachPortalController::class, 'showTournament'])->name('tournaments.show');
    Route::get('/tournaments/{tournament}/edit', [CoachPortalController::class, 'editTournament'])->name('tournaments.edit');
    Route::put('/tournaments/{tournament}', [CoachPortalController::class, 'updateTournament'])->name('tournaments.update');
    Route::delete('/tournaments/{tournament}', [CoachPortalController::class, 'destroyTournament'])->name('tournaments.destroy');

    // Profile & Verification Credentials
    Route::get('/profile', [CoachPortalController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [CoachPortalController::class, 'updateProfile'])->name('profile.update');
});

// Admin Portal (Users table only)
Route::middleware(['auth:web'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        SportsSession::autoCompleteExpired();
        Tournament::autoCompleteExpired();

        $revenue = SessionBooking::where('status', 'confirmed')->sum('amount_paid')
                 + CourtBooking::where('status', 'confirmed')->sum('total_price')
                 + TournamentEntry::where('status', 'confirmed')->sum('amount_paid');

        return view('admin.dashboard', [
            'totalCourts' => Court::count(),
            'availableCourts' => Court::where('status', 'available')->count(),
            'openSessions' => SportsSession::where('status', 'open')->count(),
            'totalPlayers' => Player::count(),
            'totalCoaches' => Coach::count(),
            'pendingTournamentsCount' => Tournament::where('status', 'pending')->count(),
            'confirmedBookingsCount' => SessionBooking::where('status', 'confirmed')->count()
                + CourtBooking::where('status', 'confirmed')->count()
                + TournamentEntry::where('status', 'confirmed')->count(),
            'totalRevenue' => $revenue,
            'recentSessions' => SportsSession::with(['court', 'coach', 'confirmedBookings.player', 'confirmedBookings.coach'])->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    Route::resource('courts', CourtController::class);
    Route::resource('sessions', SportsSessionController::class);

    // Tournament Verification & Approvals
    Route::get('/tournaments', [AdminTournamentController::class, 'index'])->name('tournaments.index');
    Route::patch('/tournaments/{tournament}/approve', [AdminTournamentController::class, 'approve'])->name('tournaments.approve');
    Route::patch('/tournaments/{tournament}/reject', [AdminTournamentController::class, 'reject'])->name('tournaments.reject');

    Route::get('/bookings', [SportsSessionController::class, 'bookings'])->name('bookings.index');
    Route::patch('/bookings/{booking}/toggle-attendance', [SportsSessionController::class, 'toggleAttendance'])->name('bookings.attendance');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{type}/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{type}/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/coach/{coach}/toggle-verify', [AdminUserController::class, 'toggleVerify'])->name('users.toggleVerify');
    Route::delete('/users/{type}/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/api-explorer', fn () => view('admin.api-docs'))->name('api.index');
});

require __DIR__.'/auth.php';
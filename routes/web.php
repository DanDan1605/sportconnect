<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\SportsSessionController;
use App\Models\Coach;
use App\Models\Court;
use App\Models\CourtBooking;
use App\Models\Player;
use App\Models\SessionBooking;
use App\Models\SportsSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (Auth::guard('web')->check()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('client.explore');
})->middleware(['auth:web,coach,player'])->name('dashboard');

// Client Portal (Players & Coaches)
Route::middleware(['auth:coach,player'])->group(function () {
    Route::get('/explore', [ClientController::class, 'index'])->name('client.explore');

    // Matchmaking & Coaching Session Booking
    Route::get('/sessions/{sportsSession}/book', [ClientController::class, 'showBooking'])->name('client.sessions.book');
    Route::post('/sessions/{sportsSession}/confirm', [ClientController::class, 'confirmBooking'])->name('client.sessions.confirm');

    // Standalone Court Rental
    Route::get('/courts/{court}/book', [ClientController::class, 'showCourtBooking'])->name('client.courts.book');
    Route::post('/courts/{court}/confirm', [ClientController::class, 'confirmCourtBooking'])->name('client.courts.confirm');

    // My Bookings (Sessions + Court Rentals)
    Route::get('/my-bookings', [ClientController::class, 'myBookings'])->name('client.bookings');
    Route::delete('/bookings/{booking}/cancel', [ClientController::class, 'cancelBooking'])->name('client.bookings.cancel');
    Route::delete('/court-bookings/{courtBooking}/cancel', [ClientController::class, 'cancelCourtBooking'])->name('client.court-bookings.cancel');

    // Self-Service Profile Editor
    Route::get('/my-profile', [ClientController::class, 'editProfile'])->name('client.profile.edit');
    Route::put('/my-profile', [ClientController::class, 'updateProfile'])->name('client.profile.update');
});

// Coach-Only Session Hosting & Attendance Check-In
Route::middleware(['auth:coach'])->prefix('coach')->name('client.coach.')->group(function () {
    Route::get('/sessions', [ClientController::class, 'coachSessions'])->name('sessions');
    Route::post('/sessions', [ClientController::class, 'storeCoachSession'])->name('sessions.store');
    Route::delete('/sessions/{sportsSession}', [ClientController::class, 'destroyCoachSession'])->name('sessions.destroy');
    Route::patch('/bookings/{booking}/toggle-attendance', [ClientController::class, 'toggleAttendance'])->name('bookings.attendance');
});

// Admin Portal (Users table only)
Route::middleware(['auth:web'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        SportsSession::autoCompleteExpired();

        $revenue = SessionBooking::where('status', 'confirmed')->sum('amount_paid')
                 + CourtBooking::where('status', 'confirmed')->sum('total_price');

        return view('admin.dashboard', [
            'totalCourts' => Court::count(),
            'availableCourts' => Court::where('status', 'available')->count(),
            'openSessions' => SportsSession::where('status', 'open')->count(),
            'totalPlayers' => Player::count(),
            'totalCoaches' => Coach::count(),
            'confirmedBookingsCount' => SessionBooking::where('status', 'confirmed')->count() + CourtBooking::where('status', 'confirmed')->count(),
            'totalRevenue' => $revenue,
            'recentSessions' => SportsSession::with(['court', 'coach', 'confirmedBookings.player', 'confirmedBookings.coach'])->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    // Courts & Match Sessions CRUD
    Route::resource('courts', CourtController::class);
    Route::resource('sessions', SportsSessionController::class);

    // Bookings, Court Rentals & Attendance Audit
    Route::get('/bookings', [SportsSessionController::class, 'bookings'])->name('bookings.index');
    Route::patch('/bookings/{booking}/toggle-attendance', [SportsSessionController::class, 'toggleAttendance'])->name('bookings.attendance');

    // Players & Coaches Directory CRUD
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{type}/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{type}/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/coach/{coach}/toggle-verify', [AdminUserController::class, 'toggleVerify'])->name('users.toggleVerify');
    Route::delete('/users/{type}/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Flutter REST API Explorer
    Route::get('/api-explorer', fn () => view('admin.api-docs'))->name('api.index');
});

require __DIR__.'/auth.php';
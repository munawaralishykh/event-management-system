<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RSVPController;
use App\Http\Controllers\CategoryController;

// ----------------- Public Routes -----------------
Route::get('/', fn() => view('welcome'));
Route::get('/dashboard', fn() => view('dashboard'))
     ->middleware(['auth', 'verified'])
     ->name('dashboard');

// ----------------- Authenticated Routes -----------------
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Event & Category CRUD
    Route::resource('events', EventController::class);
    Route::resource('categories', CategoryController::class);

    // RSVP
    Route::post('/rsvp/{event}', [RSVPController::class, 'store'])->name('rsvp.store');

    // Calendar
    Route::get('/calendar', function () {
        $events = \App\Models\Event::all()->map(fn($event) => [
            'title' => $event->title,
            'start' => $event->event_date,
            'url'   => route('events.show', $event->id),
        ]);
        return view('events.calendar', ['events' => $events]);
    })->name('calendar');
});

// Auth routes
require __DIR__ . '/auth.php';

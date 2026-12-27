<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Organizer\EventController as OrganizerEventController;
use App\Http\Controllers\Organizer\GuestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/calendar', [EventController::class, 'calendar'])->name('events.calendar');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');
Route::post('/locale/{locale}', function (Request $request, string $locale) {
    $request->session()->put('locale', $locale);

    return back();
})->whereIn('locale', SetLocale::LOCALES)->name('locale');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->middleware('throttle:20,1')->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/{ticket}/paid', [TicketController::class, 'paid'])->name('tickets.paid');
    Route::get('/tickets/{ticket}/demo', [TicketController::class, 'demo'])->name('tickets.demo');
    Route::post('/tickets/{ticket}/demo', [TicketController::class, 'payDemo'])->name('tickets.demo.pay');

    Route::middleware('role:organizer|admin')->prefix('organizer')->name('organizer.')->group(function () {
        Route::resource('events', OrganizerEventController::class)->except('show');
        Route::get('events/{event}/guests', [GuestController::class, 'index'])->name('guests');
        Route::post('events/{event}/check-in', [GuestController::class, 'checkIn'])->name('check-in');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'update', 'destroy']);
    });
});

require __DIR__.'/auth.php';

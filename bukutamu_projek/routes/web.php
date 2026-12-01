<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('admin.dashboard') : redirect()->route('login'));

// ---- Auth
Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---- Tamu (publik)
Route::get('/e/{event:slug}', [PublicController::class, 'form'])->name('guest.form');
Route::get('/e/{event:slug}/thanks/{guest:code}', [PublicController::class, 'thanks'])->name('guest.thanks');
Route::post('/e/{event:slug}/scan', [PublicController::class, 'scan'])->name('guest.scan')->middleware('throttle:60,1');
Route::get('/i/{guest:code}', [PublicController::class, 'invitation'])->name('guest.invitation');
Route::post('/i/{guest:code}/rsvp', [PublicController::class, 'rsvp'])->name('guest.rsvp');
Route::get('/wall/{event:slug}', [PublicController::class, 'wall'])->name('wall');
Route::get('/wall/{event:slug}/feed', [PublicController::class, 'wallFeed'])->name('wall.feed');
Route::get('/kiosk/{event:slug}', [PublicController::class, 'kiosk'])->name('kiosk');
Route::post('/kiosk/{event:slug}/exit', [PublicController::class, 'kioskExit'])->name('kiosk.exit')->middleware('throttle:10,1');
Route::get('/badge/{guest:code}', [PublicController::class, 'badge'])->name('badge');
Route::post('/api/sync', [PublicController::class, 'sync'])->name('api.sync')->middleware('throttle:120,1');

// ---- Admin / Resepsionis
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::get('/guests/create', [GuestController::class, 'create'])->name('guests.create');
    Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::post('/guests/{guest}/checkin', [GuestController::class, 'checkin'])->name('guests.checkin');
    Route::post('/guests/{guest}/checkout', [GuestController::class, 'checkout'])->name('guests.checkout');
    Route::get('/scan', [GuestController::class, 'scanPage'])->name('scan');
    Route::post('/scan', [GuestController::class, 'scan'])->name('scan.post');

    Route::middleware('role:super_admin')->group(function () {
        Route::get('/guests/export/{format}', [GuestController::class, 'export'])->name('guests.export')->where('format', 'xlsx|csv|pdf');
        Route::get('/guests/{guest}/edit', [GuestController::class, 'edit'])->name('guests.edit');
        Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
        Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
        Route::post('/guests/{guest}/message', [GuestController::class, 'toggleMessage'])->name('guests.message');

        Route::resource('events', EventController::class)->except('show');

        Route::get('/invitations', [InvitationController::class, 'index'])->name('invitations.index');
        Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
        Route::post('/invitations/import', [InvitationController::class, 'import'])->name('invitations.import');
        Route::post('/invitations/send', [InvitationController::class, 'send'])->name('invitations.send');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});

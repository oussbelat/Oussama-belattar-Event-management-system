<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewAuthController;
use App\Http\Controllers\MessageController;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Http\Controllers\EventController;
use App\Http\Middleware\RoleMiddleware;

// Home
Route::get('/', [HelloController::class, 'index'])->name('hello');



// Authentication
Route::get('/signup', [NewAuthController::class, 'showSignUp'])->name('signup');
Route::post('/signup', [NewAuthController::class, 'signUp'])->name('signup.post');
Route::get('/signin', [NewAuthController::class, 'showSignIn'])->name('signin');
Route::post('/signin', [NewAuthController::class, 'signIn'])->name('signin.post');
Route::post('/logout', [NewAuthController::class, 'logout'])->name('logout');
Route::get('/logout', [NewAuthController::class, 'logout'])->name('logout.get');

// Messages
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

// Stripe Payment 

// Events 
Route::get('/events/create', [EventController::class, 'create'])
    ->middleware('role:organisateur')
    ->name('events.create');
Route::post('/events', [EventController::class, 'store'])
    ->middleware('role:organisateur')
    ->name('events.store');
Route::get('/events/{event}/edit', [EventController::class, 'edit'])
    ->middleware(['role:organisateur', 'event.owner'])
    ->name('events.edit');
Route::put('/events/{event}', [EventController::class, 'update'])
    ->middleware(['role:organisateur', 'event.owner'])
    ->name('events.update');

// List approved events
Route::get('/events', [EventController::class, 'showApproved'])->name('events.index');

// Show event details
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');

// Event Participation Routes (Login darori)
Route::post('/events/{event}/participate-free', [App\Http\Controllers\ParticipationController::class, 'participateFree'])
    ->middleware('auth.custom')
    ->name('participation.free');
Route::post('/events/{event}/participate-paid', [App\Http\Controllers\ParticipationController::class, 'participatePaid'])
    ->middleware('auth.custom')
    ->name('participation.paid');
Route::post('/events/{event}/cancel', [App\Http\Controllers\ParticipationController::class, 'cancel'])
    ->middleware('auth.custom')
    ->name('participation.cancel');

// Payment Routes
Route::get('/pay', [App\Http\Controllers\PaymentController::class, 'showPaymentPage'])->name('payment.page');
Route::post('/pay', [App\Http\Controllers\PaymentController::class, 'createPaymentIntent'])->name('payment.intent');
Route::post('/payment/success', [App\Http\Controllers\PaymentController::class, 'handlePaymentSuccess'])->name('payment.success');
Route::post('/payment/simulate', [App\Http\Controllers\PaymentController::class, 'simulatePayment'])->name('payment.simulate');

// Admin Routes 
Route::get('/admin/events', [EventController::class, 'adminIndex'])
    ->middleware('role:admin')
    ->name('admin.events');
Route::post('/admin/events/{event}/status', [EventController::class, 'updateStatus'])
    ->middleware('role:admin')
    ->name('admin.events.status');
Route::delete('/admin/events/{event}', [EventController::class, 'destroy'])
    ->middleware('role:admin')
    ->name('admin.events.destroy');

// Dashboards with Role Middleware
Route::get('/admin', [NewAuthController::class, 'adminDashboard'])
    ->middleware('role:admin')
    ->name('admin.dashboard');

Route::get('/user', [NewAuthController::class, 'userDashboard'])
    ->middleware('role:utilisateur')
    ->name('user.dashboard');

Route::get('/organisateur', [NewAuthController::class, 'organisateurDashboard'])
    ->middleware('role:organisateur')
    ->name('organisateur.dashboard');

Route::get('/coming-soon', function () {
    return view('coming-soon');
})->name('coming.soon');

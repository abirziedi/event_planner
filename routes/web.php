<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\UserMessageController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\AdminMiddleware;

// ============================================
// PUBLIC ROUTES
// ============================================

// Home page
Route::get('/', [ReviewController::class, 'home'])->name('home');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');


// ============================================
// AUTHENTICATION ROUTES
// ============================================

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ============================================
// EVENT ROUTES (PUBLIC)
// ============================================

// Public event listing and details
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// ============================================
// USER AUTHENTICATED ROUTES
// ============================================

Route::middleware('auth')->group(function () {
    Route::get('/my-messages', [UserMessageController::class, 'inbox'])->name('messages.mine');
    Route::patch('/my-messages/{message}', [UserMessageController::class, 'update'])->name('messages.update');
    Route::delete('/my-messages/{message}', [UserMessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/feedback', [UserMessageController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [UserMessageController::class, 'storeFeedback'])->name('feedback.store');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/events/{event}/questions', [UserMessageController::class, 'storeEventQuestion'])
        ->name('events.questions.store');
    // User - My registrations
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])->name('registrations.mine');
    
    // User - Register/Unregister for events
    Route::post('/events/{event}/register', [RegistrationController::class, 'register'])->name('registrations.store');
    Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
    Route::post('/events/{event}/unregister', [RegistrationController::class, 'unregister'])->name('registrations.unregister');
});

// ============================================
// ADMIN ROUTES - CORRIGÉ ET COMPLET
// ============================================

Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Events management - List all events
    Route::get('/events', [EventController::class, 'adminIndex'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    
    // Additional event actions
    Route::post('/events/{event}/archive', [EventController::class, 'archive'])->name('events.archive');
    Route::post('/events/{event}/activate', [EventController::class, 'activate'])->name('events.activate');
    
    // Categories management
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    
    // Registrations management
    Route::get('/registrations', [AdminController::class, 'allRegistrations'])->name('registrations.index');
    Route::delete('/registrations/{registration}', [AdminController::class, 'deleteRegistration'])->name('registrations.destroy');
    Route::post('/registrations/{registration}/cancel', [AdminController::class, 'cancelRegistration'])->name('registrations.cancel');
    
    // Users management
    Route::get('/users', [AdminController::class, 'allUsers'])->name('users.index');
    Route::post('/users/{user}/block', [AdminController::class, 'blockUser'])->name('users.block');
    Route::put('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');

    // Messages sent by users
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages.index');
    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('messages.destroy');
    Route::post('/messages/{message}/reply', [AdminController::class, 'replyToMessage'])
        ->name('messages.reply');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews.index');
    Route::patch('/reviews/{review}/visibility', [AdminController::class, 'toggleReviewVisibility'])
        ->name('reviews.visibility');
    Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.destroy');
    
    // Analytics/Statistics
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
});
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});
// Profil - afficher, éditer, mettre à jour (utilisateur connecté)
// en haut du fichier web.php (avec les autres use)


// ... plus bas ...
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


// Inscrire un utilisateur à un événement (POST)
Route::post('/events/{event}/register', [RegistrationController::class, 'register'])
    ->name('events.register')
    ->middleware('auth');

// Se désinscrire d'un événement (DELETE) - optionnel
Route::delete('/events/{event}/unregister', [RegistrationController::class, 'unregister'])
    ->name('events.unregister')
    ->middleware('auth');

// Liste des événements / page événement (si pas déjà défini)
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
// name=routes/web.php
// Ajoutez ceci parmi vos routes web existantes (use la classe PaymentController)
use App\Http\Controllers\PaymentController;

Route::post('payments/paypal/{event}', [PaymentController::class, 'paypal'])
    ->name('payments.paypal')
    ->middleware('auth');
Route::post('/events/{event}/record-payment', [RegistrationController::class, 'recordPayment'])
    ->name('events.record_payment')
    ->middleware('auth');
Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])
    ->name('registrations.my')
    ->middleware('auth');
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])
    ->name('registrations.my')
    ->middleware('auth');

// Route pour supprimer (cancel) une inscription par son id (utilisateur authentifié)
Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])
    ->name('registrations.destroy')
    ->middleware('auth');


Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');
    Route::get('/test-show', function () {
    $event = \App\Models\Event::first();
    return view('events.show', compact('event'));
});
Route::post('/events/{event}/paypal', [PaymentController::class, 'paypal'])->name('payments.paypal');
Route::post('/paypal/webhook', [PaymentController::class, 'paypalWebhook'])->name('paypal.webhook');
Route::get('/events/{event}/payment-status', [EventController::class, 'paymentStatus'])->middleware('auth');
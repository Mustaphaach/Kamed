<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LanguageController;

// Include admin routes
require __DIR__.'/admin.php';

// Language switching route
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// Home pages
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/home', [FrontendController::class, 'home'])->name('home.alt');

// Main pages with database integration
Route::get('/actualites', [FrontendController::class, 'actualites'])->name('actualites');
Route::get('/actualites/{slug}', [FrontendController::class, 'showActualite'])->name('actualite.show');

Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontendController::class, 'storeContact'])->name('contact.store');

Route::get('/kamed-distribution', [FrontendController::class, 'kamedDistribution'])->name('kamed.distribution');
Route::get('/kamed-transport', [FrontendController::class, 'kamedTransport'])->name('kamed.transport');

Route::get('/produits', [FrontendController::class, 'filterProducts'])->name('products.filter');
Route::get('/produits/{slug}', [FrontendController::class, 'showProduct'])->name('product.show');

Route::get('/les-activites', [FrontendController::class, 'lesActivites'])->name('les.activites');
Route::get('/nos-filiales', [FrontendController::class, 'nosFiliales'])->name('nos.filiales');
Route::get('/services', [FrontendController::class, 'services'])->name('services');

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.post');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.post');
    
    // Password Reset Routes
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

// Routes protégées (authenticated users)
Route::middleware('auth')->group(function () {
    // Dashboard - accessible but not the default landing page after login
    Route::get('/dashboard', function () {
        // Redirect admins to admin dashboard
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        // Regular users see their dashboard
        return view('dashboard');
    })->name('dashboard');
    
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    
    // Email Verification Routes
    Route::get('/verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    
    // User Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Shopping Cart Routes
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [App\Http\Controllers\CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [App\Http\Controllers\CartController::class, 'add'])->name('add');
        Route::patch('/update/{cartItem}', [App\Http\Controllers\CartController::class, 'update'])->name('update');
        Route::delete('/remove/{cartItem}', [App\Http\Controllers\CartController::class, 'remove'])->name('remove');
        Route::delete('/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('clear');
        Route::get('/count', [App\Http\Controllers\CartController::class, 'count'])->name('count');
    });
    
    // Order Routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [App\Http\Controllers\OrderController::class, 'index'])->name('index');
        Route::get('/checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout');
        Route::post('/store', [App\Http\Controllers\OrderController::class, 'store'])->name('store');
        Route::get('/{order}/confirmation', [App\Http\Controllers\OrderController::class, 'confirmation'])->name('confirmation');
        Route::get('/{order}', [App\Http\Controllers\OrderController::class, 'show'])->name('show');
        Route::get('/{order}/pdf', [App\Http\Controllers\OrderController::class, 'generatePDF'])->name('pdf');
        Route::post('/{order}/cancel', [App\Http\Controllers\OrderController::class, 'cancel'])->name('cancel');
    });
});

<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PackageController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\TryoutController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\AnswerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\UserPackageController;
use App\Http\Controllers\Admin\TryoutHistoryController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [DashboardController::class, 'index'])->name('home');

// Midtrans Webhook (public, no auth required)
Route::post('/webhook/midtrans', [CartController::class, 'handleCallback'])->name('webhook.midtrans');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// User routes (authenticated)
Route::middleware('auth')->group(function () {
    // Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

    // Packages
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::get('/packages/{package}', [PackageController::class, 'show'])->name('packages.show');

    // My Packages
    Route::get('/my-packages', [PackageController::class, 'myPackages'])->name('my-packages');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{package}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');

    // Payment callbacks
    Route::get('/payment/finish', [CartController::class, 'finishPayment'])->name('payment.finish');

    Route::get('/payment/error', function () {
        return view('user.payment.error')->with('error', 'Pembayaran gagal. Silakan coba kembali.');
    })->name('payment.error');

    Route::get('/payment/unfinish', function () {
        return view('user.payment.unfinish')->with('info', 'Pembayaran belum selesai.');
    })->name('payment.unfinish');

    // Tryout / Exam
    Route::get('/tryout/{package}', [TryoutController::class, 'start'])->name('tryout.start');
    Route::get('/tryout/{tryout}/exam', [TryoutController::class, 'exam'])->name('tryout.exam');
    Route::post('/tryout/{tryout}/save-answer', [TryoutController::class, 'saveAnswer'])->name('tryout.save-answer');
    Route::post('/tryout/{tryout}/finish', [TryoutController::class, 'finish'])->name('tryout.finish');
    Route::get('/tryout/{tryout}/results', [TryoutController::class, 'results'])->name('tryout.results');
    Route::get('/tryout/{tryout}/discussion/{question}', [TryoutController::class, 'discussion'])->name('tryout.discussion');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Master data routes with full controller class references
    Route::resource('categories', CategoryController::class);
    Route::resource('packages', AdminPackageController::class);
    Route::resource('questions', QuestionController::class);
    Route::resource('answers', AnswerController::class);
    Route::resource('users', UserController::class);
    Route::resource('payments', PaymentController::class)->only(['index', 'show']);
    Route::post('payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
    Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
    Route::get('user-packages', [UserPackageController::class, 'index'])->name('user-packages.index');
    Route::patch('user-packages/{userPackage}', [UserPackageController::class, 'update'])->name('user-packages.update');
    Route::get('tryout-history', [TryoutHistoryController::class, 'index'])->name('tryout-history.index');
});

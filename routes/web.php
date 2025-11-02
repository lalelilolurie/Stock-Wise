<?php

use App\Http\Controllers\WebAuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\AdminDashboardController;

// 🔒 Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// ===========================
// 🔑 AUTHENTICATION ROUTES
// ===========================

Route::get('/register', function () {
    return view('auth.register');
});
Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/register', [WebAuthController::class, 'register'])->name('register');
Route::post('/login', [WebAuthController::class, 'login'])->name('login');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');


// ===========================
// 📧 EMAIL VERIFICATION
// ===========================
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/login')->with('success', 'Email verified successfully!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ===========================
// 🔁 PASSWORD RESET SYSTEM
// ===========================

// Forgot Password
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    return $status == Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');

// ===========================
// TOP
// ===========================
// Home page
Route::get('/', function () {
    return view('top.home');
})->name('home');

// About Us page
Route::get('/about', function () {
    return view('top.about');
})->name('about');

// Contact Us page
Route::get('/contact', function () {
    return view('top.contact');
})->name('contact');

// ===========================
// ADMIN DASHBOARDS
// ===========================
//Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
//Route::get('/staff/dashboard', fn() => view('staff.dashboard'))->name('staff.dashboard');

// ===========================
// ADMIN DASHBOARD
// ===========================
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/stock-data', [AdminDashboardController::class, 'getStockData'])->name('admin.dashboard.stock');
    Route::get('/dashboard/total-stock', [AdminDashboardController::class, 'getTotalStock']);
});

// ===========================
// PRODUCTS
// ===========================
Route::prefix('admin/products')->group(function () {
    Route::get('/', [ProductsController::class, 'index'])->name('products.index');       // Show products page
    Route::get('/fetch', [ProductsController::class, 'fetch'])->name('products.fetch');   // Fetch all products (JSON)
    Route::post('/', [ProductsController::class, 'store'])->name('products.store');       // Store new product
    Route::get('/{id}', [ProductsController::class, 'show'])->name('products.show');      // Show single product
    Route::put('/{id}', [ProductsController::class, 'update'])->name('products.update');  // Update product
    Route::delete('/{id}', [ProductsController::class, 'destroy'])->name('products.destroy'); // Delete product
});

// ===========================
// SUPPLIERS
// ===========================
Route::prefix('admin/suppliers')->group(function () {
    Route::get('/', [SuppliersController::class, 'index'])->name('suppliers.index');
    Route::get('/fetch', [SuppliersController::class, 'fetch'])->name('suppliers.fetch');
    Route::post('/', [SuppliersController::class, 'store'])->name('suppliers.store');
    Route::put('/{id}', [SuppliersController::class, 'update'])->name('suppliers.update');
    Route::delete('/{id}', [SuppliersController::class, 'destroy'])->name('suppliers.destroy');
});

// ===========================
// STAFF DASHBOARD
// ===========================
Route::prefix('staff')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');
    Route::get('/product-stock', [StaffController::class, 'getProductStock'])->name('staff.productStock');
    Route::post('/adjustment', [StaffController::class, 'submitAdjustment'])->name('staff.submitAdjustment');
    Route::get('/history', [StaffController::class, 'getHistory'])->name('staff.getHistory');
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;


// =====================================================
// HOMEPAGE
// =====================================================

Route::get('/', function () {
    return view('customer.home');
})->name('home');


// =====================================================
// PRODUCT ROUTES
// =====================================================

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->name('products.show');


// =====================================================
// SHOPPING CART ROUTES
// =====================================================

Route::post('/cart/add/{slug}', [CartController::class, 'add'])
    ->name('cart.add');

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/update/{key}', [CartController::class, 'update'])
    ->name('cart.update');

Route::post('/cart/remove/{key}', [CartController::class, 'remove'])
    ->name('cart.remove');


// =====================================================
// AUTHENTICATION ROUTES
// =====================================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

// Halaman Akun Saya
Route::get('/account', function () {
    return view('customer.account');
})
    ->middleware('auth')
    ->name('account');


// =====================================================
// CHECKOUT ROUTES
// =====================================================

Route::middleware('auth')->group(function () {

    // Menampilkan halaman checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout');

    // Memperbarui data pelanggan
    Route::post('/checkout/customer-details', [
        CheckoutController::class,
        'updateCustomerDetails'
    ])->name('checkout.customer.update');

    // Menyimpan metode pembayaran sementara
    Route::post('/checkout/payment-method', [
        CheckoutController::class,
        'savePaymentMethod'
    ])->name('checkout.payment.update');

    // Membuat pesanan
    Route::post('/checkout/place-order', [
        CheckoutController::class,
        'placeOrder'
    ])->name('checkout.place');

    // Halaman konfirmasi pesanan
    Route::get('/checkout/success/{id}', [
        CheckoutController::class,
        'success'
    ])->name('checkout.success');

    // Membatalkan pesanan pelanggan
    Route::post('/checkout/{id}/cancel', [
        CheckoutController::class,
        'cancelOrder'
    ])->name('checkout.cancel');

    // Memulai pembayaran Midtrans
    Route::post('/checkout/{id}/pay', [
        CheckoutController::class,
        'payWithMidtrans'
    ])->name('checkout.pay');

});


// =====================================================
// MIDTRANS NOTIFICATION ROUTE
// =====================================================

// Menerima notifikasi pembayaran dari server Midtrans.
// Route ini tidak menggunakan middleware auth.

Route::post('/midtrans/notification', [
    CheckoutController::class,
    'handleNotification'
])->name('midtrans.notification');


// =====================================================
// LOGOUT ROUTE
// =====================================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\StripeTestController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;

// ================= FRONTEND PAGES =================
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/cart', [PageController::class, 'cart'])->name('cart');
Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');
Route::post('/place-order', [PageController::class, 'placeOrder'])->name('place.order');

// ================= CART =================
Route::post('/add-to-cart', [PageController::class, 'addToCart'])->name('add.to.cart');
Route::post('/update-cart', [PageController::class, 'updateCart'])->name('update.cart');
Route::post('/remove-from-cart', [PageController::class, 'removeFromCart'])->name('remove.from.cart');

// ================= CONTACT =================
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'sendEmail'])->name('contact.store');

// ================= EXTRA PAGES =================
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/news/single', [PageController::class, 'singleNews'])->name('single-news');
Route::get('/product/single', [PageController::class, 'singleProduct'])->name('single-product');

// ================= AUTHENTICATION =================
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= STRIPE PAYMENT =================
Route::post('/create-checkout-session', [StripeController::class, 'create'])->name('stripe.create');
Route::post('/stripe/webhook', [StripeController::class, 'webhook'])->name('stripe.webhook');
Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');

// ================= STRIPE TEST =================
Route::get('/stripe-test', [StripeTestController::class, 'index'])->name('stripe.test');
Route::post('/stripe-test/charge', [StripeTestController::class, 'charge'])->name('stripe.charge');

// ================= BUY NOW =================
Route::post('/buy-now', [OrderController::class, 'buyNow'])->name('buy.now');

// ================= PAYMENT =================
Route::post('/checkout/payment', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/fail', [PaymentController::class, 'paymentFail'])->name('payment.fail');

// ================= ADMIN (Protected Routes) =================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // 🧭 Dashboard
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

    // 🛍️ Product CRUD
    Route::resource('products', ProductController::class);

    // (Optional) Agar ye controllers banaye hain to unke routes yahan add karo:
    // Route::resource('orders', OrderController::class);
    // Route::resource('users', UserController::class);




    Route::post('/buy-now', [PageController::class, 'buyNow'])->name('buy.now');
Route::post('/place-order', [PageController::class, 'placeOrder'])->name('place.order');

});




<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Member\CartController;
use App\Http\Controllers\Member\CheckoutController;
use App\Http\Controllers\Member\OrderController as MemberOrderController;
use App\Http\Controllers\Member\PaymentController as MemberPaymentController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/products', [StorefrontController::class, 'products'])->name('products.index');
Route::get('/products/{slug}', [StorefrontController::class, 'product'])->name('products.show');

// Fortify mengarahkan setelah login ke /home (config/fortify.php).
// File config tersebut read-only, jadi redirect per-role ditangani di sini.
Route::get('/home', function () {
    $user = auth()->user();

    if ($user && $user->role === 'admin' && $user->is_active) {
        return redirect()->route('admin.dashboard');
    }

    // Area member belum dibangun; sementara kembali ke beranda.
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('fortify.home');

// Area member: wajib login DAN email Gmail terverifikasi.
Route::prefix('member')->name('member.')->middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product:slug}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::patch('/cart/{cartItem}/custom', [CartController::class, 'updateCustom'])->name('cart.update-custom');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [MemberOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [MemberOrderController::class, 'show'])->name('orders.show');

    // Upload dan pratinjau bukti transfer: hanya pemilik order (auth + verified).
    Route::post('/orders/{order}/payment-proof', [MemberPaymentController::class, 'store'])->name('orders.payment-proof.store');
    Route::get('/orders/{order}/payment-proof', [MemberPaymentController::class, 'show'])->name('orders.payment-proof');

    // Member menyelesaikan pesanan yang sedang dalam pengiriman.
    Route::post('/orders/{order}/complete', [MemberOrderController::class, 'complete'])->name('orders.complete');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('stock', [StockController::class, 'index'])->name('stock.index');
    Route::post('stock/adjust', [StockController::class, 'adjust'])->name('stock.adjust');

    Route::get('landing-page', [LandingPageController::class, 'index'])->name('landing-page.index');
    Route::get('landing-page/{key}/edit', [LandingPageController::class, 'edit'])->name('landing-page.edit');
    Route::put('landing-page/{key}', [LandingPageController::class, 'update'])->name('landing-page.update');

    Route::resource('social-media', SocialMediaController::class)
        ->except(['show'])
        ->parameters(['social-media' => 'socialMedium']);

    Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('testimonials/{testimonial}/approve', [TestimonialController::class, 'approve'])->name('testimonials.approve');
    Route::post('testimonials/{testimonial}/reject', [TestimonialController::class, 'reject'])->name('testimonials.reject');
    Route::post('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');
    Route::delete('testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
    Route::post('orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');

    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('payments/{payment}/proof', [PaymentController::class, 'proof'])->name('payments.proof');
    Route::post('payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
    Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

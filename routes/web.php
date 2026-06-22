<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// CUSTOMER
use App\Http\Controllers\Customer\InstrumentController as CustomerInstrumentController;
use App\Http\Controllers\Customer\RentalController as CustomerRentalController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Customer\ContactMessageController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\LoyaltyController;
use App\Http\Controllers\Customer\RefundRequestController as CustomerRefundRequestController;
use App\Http\Controllers\Customer\ReturnController as CustomerReturnController;
use App\Http\Controllers\StorePageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\RequestController;
use App\Http\Controllers\Customer\VendorApplicationController;

// VENDOR
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\InstrumentController as VendorInstrumentController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Vendor\ProfileController as vendorProfileController;
use App\Http\Controllers\Vendor\EarningsController;


// ADMIN
use App\Http\Controllers\Admin\VendorApplicationController as AdminVendorApplicationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\InstrumentController as AdminInstrumentController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\LoyaltyPointRangeController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\ReturnController;


use App\Http\Controllers\Admin\UserController;

/**
 * PUBLIC STORE
 */
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::get('/my-requests', [RequestController::class, 'index'])->name('customer.requests.index');
Route::view('/about', 'pages.about')->name('about');
Route::view('/help-center', 'pages.help')->name('help');
Route::view('/faq', 'pages.faq')->name('faq');
Route::resource('coupons', CouponController::class);
Route::resource('loyalty-ranges', LoyaltyPointRangeController::class)
    ->parameters(['loyalty-ranges' => 'loyalty_range'])
    ->names('loyalty_ranges');

Route::get('/brands', [StorePageController::class, 'brands'])->name('brands.index');
Route::get('/news', [StorePageController::class, 'news'])->name('news.index');
Route::get('/explore', [StorePageController::class, 'explore'])->name('explore.index');


Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
Route::get('/coupons/create', [CouponController::class, 'create'])->name('coupons.create');
Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
Route::get('/coupons/{coupon}', [CouponController::class, 'show'])->name('coupons.show');
Route::get('/coupons/{coupon}/edit', [CouponController::class, 'edit'])->name('coupons.edit');
Route::put('/coupons/{coupon}', [CouponController::class, 'update'])->name('coupons.update');
Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->name('coupons.destroy');

Route::get('/contact', [ContactMessageController::class, 'create'])->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

Route::get('/instruments', [CustomerInstrumentController::class, 'index'])->name('instruments.index');
Route::get('/instruments/{instrument}', [CustomerInstrumentController::class, 'show'])->name('instruments.show');

Route::post('/cart/add/{instrument}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/remove/{instrument}', [CartController::class, 'remove'])
        ->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');
Route::get('/shops/{vendorProfile}', [ShopController::class, 'show'])->name('shops.show');


Route::get('/register/vendor', [VendorRegisterController::class, 'create'])->name('vendor.register');
Route::post('/register/vendor', [VendorRegisterController::class, 'store'])->name('vendor.register.store');


/**
 * CUSTOMER (AUTH)
 */
Route::middleware('auth')->group(function () {
    Route::get('/become-a-vendor', [VendorApplicationController::class, 'create'])->name('vendor.apply.create');
    Route::post('/become-a-vendor', [VendorApplicationController::class, 'store'])->name('vendor.apply.store');
});
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    // Wishlist
     Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');

    // add
    Route::post('/wishlist/{instrument}', [WishlistController::class, 'store'])->name('wishlist.store');

    // remove
    Route::delete('/wishlist/{instrument}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // Rentals
    Route::get('/rentals', [CustomerRentalController::class, 'index'])->name('rentals.index');

    // Orders
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/checkout', [CustomerOrderController::class, 'checkout'])->name('orders.checkout');

    // Contact
    Route::get('/contact', [ContactMessageController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

    // carts
    Route::post('/cart/add/{instrument}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/remove/{instrument}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/rentals', [CustomerRentalController::class, 'index'])->name('rentals.index');

    // rent a specific instrument
    Route::get('/rentals/create/{instrument}', [CustomerRentalController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [CustomerRentalController::class, 'store'])->name('rentals.store');

    Route::get('/rentals/{rental}', [CustomerRentalController::class, 'show'])->name('rentals.show');

    Route::get('/loyalty', [LoyaltyController::class, 'index'])
        ->name('loyalty.index');

    Route::get('/returns', [CustomerReturnController::class, 'index'])->name('customer.returns.index');
Route::get('/returns/create', [CustomerReturnController::class, 'create'])->name('customer.returns.create');
Route::post('/returns', [CustomerReturnController::class, 'store'])->name('customer.returns.store');
Route::get('/returns/{returnRecord}', [CustomerReturnController::class, 'show'])->name('customer.returns.show');

// direct rental return request
Route::post('/rentals/{rental}/returns', [CustomerReturnController::class, 'store'])->name('rentals.returns.store');
});


Route::middleware('auth')->prefix('customer')->name('customer.')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

/**
 * VENDOR (AUTH)
 */
Route::prefix('vendor')->name('vendor.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/instruments', VendorInstrumentController::class);
    Route::get('/instruments', [VendorInstrumentController::class, 'index'])->name('instruments.index');
    Route::get('/instruments/create', [VendorInstrumentController::class, 'create'])->name('instruments.create');
    Route::post('/instruments', [VendorInstrumentController::class, 'store'])->name('instruments.store');
    Route::get('/instruments/{instrument}', [VendorInstrumentController::class, 'show'])->name('instruments.show');
    Route::get('/instruments/{instrument}/edit', [VendorInstrumentController::class, 'edit'])->name('instruments.edit');
    Route::put('/instruments/{instrument}', [VendorInstrumentController::class, 'update'])->name('instruments.update');
    Route::delete('/instruments/images/{image}', [InstrumentController::class, 'destroyImage'])
    ->name('instruments.images.destroy');
    Route::delete('/instruments/{instrument}', [VendorInstrumentController::class, 'destroy'])->name('instruments.destroy');


    Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [VendorOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [VendorOrderController::class, 'updateStatus'])->name('orders.status');



    Route::get('/profile', [vendorProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [vendorProfileController::class, 'update'])->name('pf.update');

Route::get('/earnings', [EarningsController::class, 'index'])->name('earnings.index');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('customer')->name('customer.')->middleware('auth')->group(function () {
    Route::get('/refunds', [CustomerRefundRequestController::class, 'index'])->name('refunds.index');
    Route::get('/orders/{order}/refund', [CustomerRefundRequestController::class, 'create'])->name('refunds.create');
    Route::post('/orders/{order}/refund', [CustomerRefundRequestController::class, 'store'])->name('refunds.store');
    Route::get('/refunds/{refundRequest}', [CustomerRefundRequestController::class, 'show'])->name('refunds.show');
});

/**
 * ADMIN (AUTH)
 */
Route::prefix('admin')->middleware(['auth','role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('/categories', CategoryController::class);//->names('categories')
    Route::get('/categories/{parent}/children', function (\App\Models\Category $parent) {
    return $parent->children()->select('id','name')->orderBy('name')->get();
})->name('admin.categories.children');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/refund-requests', [RefundRequestController::class, 'index'])->name('refunds.index');
    Route::get('/refund-requests/{refundRequest}', [RefundRequestController::class, 'show'])->name('refunds.show');
    Route::patch('/refund-requests/{refundRequest}/status', [RefundRequestController::class, 'updateStatus'])->name('refunds.status');


    Route::get('/contact-messages', [ContactMessageController::class, 'index'])->name('contact.index');

Route::patch('/contact-messages/{contactMessage}/status', [AdminContactMessageController::class, 'updateStatus'])->name('contact.status');



});






    Route::resource('/instruments', AdminInstrumentController::class)->names('instruments');
    Route::resource('/coupons', CouponController::class)->names('coupons');
    Route::resource('/loyalty-ranges', LoyaltyPointRangeController::class)->names('loyalty_ranges');
    Route::delete('/instruments/images/{image}', [AdminInstrumentController::class, 'destroyImage'])
    ->name('instruments.images.destroy');

    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::post('/vendors/{vendorProfile}/approve', [VendorController::class, 'approve'])->name('vendors.approve');
    Route::post('/vendors/{vendorProfile}/reject', [VendorController::class, 'reject'])->name('vendors.reject');

    Route::get('/rentals', [AdminRentalController::class, 'index'])->name('rentals.index');
    Route::post('/rentals/{rental}/status', [AdminRentalController::class, 'updateStatus'])->name('rentals.status');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact.index');
    Route::post('/contact-messages/{contactMessage}/close', [AdminContactMessageController::class, 'close'])->name('contact.close');
});
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/vendor-applications', [AdminVendorApplicationController::class, 'index'])->name('vendor-applications.index');
    Route::get('/vendor-applications/{vendorProfile}', [AdminVendorApplicationController::class, 'show'])->name('vendor-applications.show');
    Route::patch('/vendor-applications/{vendorProfile}/approve', [AdminVendorApplicationController::class, 'approve'])->name('vendor-applications.approve');
    Route::patch('/vendor-applications/{vendorProfile}/reject', [AdminVendorApplicationController::class, 'reject'])->name('vendor-applications.reject');
});
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
Route::patch('/payments/{payment}/status', [PaymentController::class, 'updateStatus'])->name('payments.status');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])
    ->name('contact.show');
Route::patch('/contact-messages/{contactMessage}/status', [AdminContactMessageController::class, 'updateStatus'])->name('contact.status');


Route::get('/rentals', [AdminRentalController::class, 'index'])->name('rentals.index');
Route::get('/rentals/{rental}', [AdminRentalController::class, 'show'])->name('rentals.show');
Route::patch('/rentals/{rental}/status', [AdminRentalController::class, 'updateStatus'])->name('rentals.status');
    });

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
        Route::get('/refunds/{refund}', [RefundController::class, 'show'])->name('refunds.show');
        Route::patch('/refunds/{refund}/status', [RefundController::class, 'updateStatus'])->name('refunds.status');

        Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/{return}', [ReturnController::class, 'show'])->name('returns.show');
        Route::patch('/returns/{return}/status', [ReturnController::class, 'updateStatus'])->name('returns.status');
    });

Route::prefix('customer')->name('customer.')->middleware(['auth'])->group(function () {
    Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [CustomerProfileController::class, 'updatePassword'])->name('profile.password');


    Route::get('/refunds', [CustomerRefundRequestController::class, 'index'])->name('refunds.index');
    Route::get('/refunds/create', [CustomerRefundRequestController::class, 'create'])->name('refunds.create');
    Route::post('/refunds', [CustomerRefundRequestController::class, 'store'])->name('refunds.store');
    Route::get('/refunds/{refundRequest}', [CustomerRefundRequestController::class, 'show'])->name('refunds.show');

    Route::get('/returns', [CustomerReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/create', [CustomerReturnController::class, 'create'])->name('returns.create');
    Route::post('/returns', [CustomerReturnController::class, 'store'])->name('returns.store');
    Route::get('/returns/{returnRecord}', [CustomerReturnController::class, 'show'])->name('returns.show');

});



Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
});

/**
 * AUTH DEFAULTS (Breeze)
 */
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');
Route::get('/loyalty', function () {
    return view('customer.loyalty');
})->name('customer.loyalty.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';

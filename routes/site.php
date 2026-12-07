
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\OtpController;
use App\Http\Controllers\Site\AddressController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\CartController;
use App\Http\Controllers\Site\CheckoutController;
use App\Http\Controllers\Site\OrderController;
use App\Http\Controllers\Site\ProductReviewController;


/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('site.home');

/*
|--------------------------------------------------------------------------
| Customer Authentication & Profile
|--------------------------------------------------------------------------
*/

Route::prefix('auth')
    ->name('auth.')
    ->group(function () {

        // OTP Authentication
        Route::post('send-otp', [OtpController::class, 'send'])
            ->name('otp.send');

        Route::post('verify-otp', [OtpController::class, 'verify'])
            ->name('otp.verify');

        Route::post('logout', [OtpController::class, 'logout'])
            ->name('logout');

        // Authenticated Customer Routes
        Route::middleware('auth:customer')->group(function () {

            Route::post('profile', [OtpController::class, 'updateProfile'])
                ->name('profile');

            /*
            |--------------------------------------------------------------------------
            | Customer Addresses
            |--------------------------------------------------------------------------
            */

            Route::prefix('addresses')
                ->name('addresses.')
                ->group(function () {

                    Route::get('/', [AddressController::class, 'index'])
                        ->name('index');

                    Route::post('/', [AddressController::class, 'store'])
                        ->name('store');

                    Route::put('/{address}', [AddressController::class, 'update'])
                        ->name('update');

                    Route::delete('/{address}', [AddressController::class, 'destroy'])
                        ->name('destroy');

                    Route::patch('/{address}/default', [AddressController::class, 'setDefault'])
                        ->name('default');

                });



                
          

                Route::prefix('orders')
    ->name('orders.')
    ->group(function () {

        Route::get('/', [OrderController::class, 'index'])
            ->name('index');

        Route::get('/{order}', [OrderController::class, 'show'])
            ->name('show');

    });



    

        });

    });

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
*/

Route::get('/products', [ProductController::class, 'index'])
    ->name('site.products.index');

Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->name('site.products.show');
/*
|--------------------------------------------------------------------------
| Product Reviews
|--------------------------------------------------------------------------
*/

Route::post('/products/{slug}/reviews', [ProductReviewController::class, 'store'])
    ->middleware('auth:customer')
    ->name('site.products.reviews.store');
/*
|--------------------------------------------------------------------------
| Shopping Cart
|--------------------------------------------------------------------------
*/

Route::prefix('cart')
    ->name('site.cart.')
    ->group(function () {

        Route::get('/', [CartController::class, 'index'])
            ->name('index');

        Route::post('/add', [CartController::class, 'add'])
            ->name('add');

        Route::post('/update', [CartController::class, 'update'])
            ->name('update');

        Route::post('/remove', [CartController::class, 'remove'])
            ->name('remove');

    });

/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/

Route::prefix('checkout')
    ->name('site.checkout.')
    ->middleware('auth:customer')
    ->group(function () {

        Route::get('/', [CheckoutController::class, 'index'])
            ->name('index');

        Route::post('/', [CheckoutController::class, 'store'])
            ->name('store');

        Route::get('/success/{order}', [CheckoutController::class, 'success'])
            ->name('success');

        Route::get('/failed/{order}', [CheckoutController::class, 'failed'])
            ->name('failed');

    });
    Route::post('/checkout/coupon/apply', [CheckoutController::class, 'applyCoupon'])
    ->name('site.checkout.coupon.apply');

Route::delete('/checkout/coupon/remove', [CheckoutController::class, 'removeCoupon'])
    ->name('site.checkout.coupon.remove');
/*
|--------------------------------------------------------------------------
| Payment Callback
|--------------------------------------------------------------------------
|
| درگاه پرداخت بدون نیاز به ورود مجدد مشتری به این مسیر برمی‌گردد.
|
*/

Route::get('/payment/callback', [CheckoutController::class, 'callback'])
    ->name('site.checkout.callback');

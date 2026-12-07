
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingController;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Authentication
        |--------------------------------------------------------------------------
        */

        Route::middleware('guest')->group(function () {

            Route::get('/login', [LoginController::class, 'showLoginForm'])
                ->name('login');

            Route::post('/login', [LoginController::class, 'login'])
                ->name('login.submit');

        });

        /*
        |--------------------------------------------------------------------------
        | Protected Admin Routes
        |--------------------------------------------------------------------------
        */

        Route::middleware('admin')->group(function () {

            // Dashboard
            Route::get('/', [DashboardController::class, 'index'])
                ->name('dashboard');

            // Logout
            Route::post('/logout', [LoginController::class, 'logout'])
                ->name('logout');

            /*
            |--------------------------------------------------------------------------
            | Categories
            |--------------------------------------------------------------------------
            */

            Route::resource('categories', CategoryController::class)
                ->except(['show']);

            /*
            |--------------------------------------------------------------------------
            | Products
            |--------------------------------------------------------------------------
            */

            Route::delete('products/images/{image}', [ProductController::class, 'destroyImage'])
                ->name('products.images.destroy');

            Route::resource('products', ProductController::class)
                ->except(['show']);

            /*
            |--------------------------------------------------------------------------
            | Suppliers
            |--------------------------------------------------------------------------
            */

            Route::resource('suppliers', SupplierController::class)
                ->except(['show']);

            /*
            |--------------------------------------------------------------------------
            | Orders
            |--------------------------------------------------------------------------
            */

            Route::get('orders', [OrderController::class, 'index'])
                ->name('orders.index');

            Route::get('orders/create', [OrderController::class, 'create'])
                ->name('orders.create');

            Route::post('orders', [OrderController::class, 'store'])
                ->name('orders.store');

            Route::get('orders/{order}', [OrderController::class, 'show'])
                ->name('orders.show');

            Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('orders.status.update');


        
            /*
            |--------------------------------------------------------------------------
            | Customers
            |--------------------------------------------------------------------------
            */

            Route::get('customers', [CustomerController::class, 'index'])
                ->name('customers.index');

            Route::get('customers/{customer}', [CustomerController::class, 'show'])
                ->name('customers.show');

            Route::patch('customers/{customer}/status', [CustomerController::class, 'updateStatus'])
                ->name('customers.status.update');

            Route::post('customers/{customer}/addresses', [CustomerController::class, 'storeAddress'])
                ->name('customers.addresses.store');

            Route::put('customers/{customer}/addresses/{address}', [CustomerController::class, 'updateAddress'])
                ->name('customers.addresses.update');

            Route::delete('customers/{customer}/addresses/{address}', [CustomerController::class, 'destroyAddress'])
                ->name('customers.addresses.destroy');

            /*
            |--------------------------------------------------------------------------
            | Discounts
            |--------------------------------------------------------------------------
            */

            Route::get('discounts', [DiscountController::class, 'index'])
                ->name('discounts.index');

            Route::get('discounts/create', [DiscountController::class, 'create'])
                ->name('discounts.create');

            Route::post('discounts', [DiscountController::class, 'store'])
                ->name('discounts.store');

            Route::get('discounts/{discount}/edit', [DiscountController::class, 'edit'])
                ->name('discounts.edit');

            Route::put('discounts/{discount}', [DiscountController::class, 'update'])
                ->name('discounts.update');

            Route::delete('discounts/{discount}', [DiscountController::class, 'destroy'])
                ->name('discounts.destroy');

            Route::patch('discounts/{discount}/toggle-status', [DiscountController::class, 'toggleStatus'])
                ->name('discounts.toggle-status');

            /*
            |--------------------------------------------------------------------------
            | Post Categories
            |--------------------------------------------------------------------------
            */

            Route::get('post-categories', [PostCategoryController::class, 'index'])
                ->name('post-categories.index');

            Route::get('post-categories/create', [PostCategoryController::class, 'create'])
                ->name('post-categories.create');

            Route::post('post-categories', [PostCategoryController::class, 'store'])
                ->name('post-categories.store');

            Route::get('post-categories/{postCategory}/edit', [PostCategoryController::class, 'edit'])
                ->name('post-categories.edit');

            Route::put('post-categories/{postCategory}', [PostCategoryController::class, 'update'])
                ->name('post-categories.update');

            Route::delete('post-categories/{postCategory}', [PostCategoryController::class, 'destroy'])
                ->name('post-categories.destroy');

            Route::patch('post-categories/{postCategory}/toggle-status', [PostCategoryController::class, 'toggleStatus'])
                ->name('post-categories.toggle-status');

            /*
            |--------------------------------------------------------------------------
            | Media
            |--------------------------------------------------------------------------
            */

            Route::get('media', [MediaController::class, 'index'])
                ->name('media.index');

            Route::post('media', [MediaController::class, 'store'])
                ->name('media.store');

            Route::put('media/{media}', [MediaController::class, 'update'])
                ->name('media.update');

            Route::delete('media/{media}', [MediaController::class, 'destroy'])
                ->name('media.destroy');

            Route::get('media/picker', [MediaController::class, 'picker'])
                ->name('media.picker');

            Route::post('media/editor-upload', [MediaController::class, 'uploadFromEditor'])
                ->name('media.editor-upload');

            /*
            |--------------------------------------------------------------------------
            | Posts
            |--------------------------------------------------------------------------
            */

            Route::get('posts', [PostController::class, 'index'])
                ->name('posts.index');

            Route::get('posts/create', [PostController::class, 'create'])
                ->name('posts.create');

            Route::post('posts', [PostController::class, 'store'])
                ->name('posts.store');

            Route::get('posts/{post}/edit', [PostController::class, 'edit'])
                ->name('posts.edit');

            Route::put('posts/{post}', [PostController::class, 'update'])
                ->name('posts.update');

            Route::delete('posts/{post}', [PostController::class, 'destroy'])
                ->name('posts.destroy');

            /*
            |--------------------------------------------------------------------------
            | Settings
            |--------------------------------------------------------------------------
            */

            Route::get('settings', [SettingController::class, 'index'])
                ->name('settings.index');

            Route::put('settings', [SettingController::class, 'update'])
                ->name('settings.update');

        });

    });

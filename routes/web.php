<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Staff\StaffOrderController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Customer\CustomerProductController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\FeedbackController;
// use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user && $user->role === 'admin') {
        // redirect admin to admin products index (adjust name if different)
        return redirect()->route('admin.products.index');
    }
    elseif ($user && $user->role === 'staff') {
        // redirect staff to staff orders index (adjust name if different)
        return redirect()->route('staff.dashboard');
    }
    elseif ($user && $user->role === 'customer') {
        // redirect customer to customer products index (adjust name if different)
        return redirect()->route('customer.products.index');
    }

    // return a generic dashboard view for other users (create resources/views/dashboard.blade.php)
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Authentication routes (Laravel Breeze/UI)
require __DIR__.'/auth.php';

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'showDashboard'])->name('dashboard');
    
    // Product Management
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductManagementController::class, 'showAllProducts'])->name('index');
        Route::get('/create', [ProductManagementController::class, 'showCreateProductForm'])->name('create');
        Route::post('/', [ProductManagementController::class, 'addNewProduct'])->name('store');
        Route::get('/{product}', [ProductManagementController::class, 'showProductDetails'])->name('show');
        Route::get('/{product}/edit', [ProductManagementController::class, 'showEditProductForm'])->name('edit');
        Route::put('/{product}', [ProductManagementController::class, 'updateExistingProduct'])->name('update');
        Route::delete('/{product}', [ProductManagementController::class, 'removeProduct'])->name('destroy');
    });
    
    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserManagementController::class, 'showAllUsers'])->name('index');
        Route::get('/create', [UserManagementController::class, 'showCreateUserForm'])->name('create');
        Route::post('/', [UserManagementController::class, 'createNewUser'])->name('store');
        Route::get('/{user}/edit', [UserManagementController::class, 'showEditUserForm'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'updateUserDetails'])->name('update');
        Route::delete('/{user}', [UserManagementController::class, 'removeUser'])->name('destroy');
    });

    Route::prefix('feedback')->name('feedback.')->group(function () { // added
        Route::get('/', [AdminDashboardController::class, 'showAllFeedback'])->name('index');
        Route::delete('/{feedback}', [AdminDashboardController::class, 'deleteFeedback'])->name('destroy');
    });

});

// Staff Routes
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'showDashboard'])->name('dashboard');
    
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [StaffOrderController::class, 'showAllOrders'])->name('index');
        Route::get('/{order}', [StaffOrderController::class, 'showOrderDetails'])->name('show');
        Route::put('/{order}/status', [StaffOrderController::class, 'updateOrderStatus'])->name('update-status');
    });
    
    Route::get('/inventory', [StaffDashboardController::class, 'showInventory'])->name('inventory');
});

// Customer Routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/products', [CustomerProductController::class, 'browseProducts'])->name('products.index');
    Route::get('/products/{product}', [CustomerProductController::class, 'showProductDetail'])->name('products.show');
    
    // Cart
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'displayCart'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'addProductToCart'])->name('add');
        Route::put('/update/{product}', [CartController::class, 'updateCartItemQuantity'])->name('update');
        Route::delete('/remove/{product}', [CartController::class, 'removeItemFromCart'])->name('remove');
        Route::delete('/clear', [CartController::class, 'clearEntireCart'])->name('clear');
    });
    
    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::post('/checkout', [CustomerOrderController::class, 'processCheckout'])->name('checkout');
        Route::get('/history', [CustomerOrderController::class, 'showOrderHistory'])->name('history');
        Route::get('/{order}', [CustomerOrderController::class, 'showOrderDetails'])->name('show');
    });
});

// Feedback (accessible to all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/feedback', [FeedbackController::class, 'showFeedbackForm'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'submitFeedback'])->name('feedback.store');
});
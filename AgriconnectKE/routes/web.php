<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Home Route
Route::get('/', function () {
    return view('home');
});

// Public Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/category/{category}', [ProductController::class, 'byCategory'])->name('products.by-category');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Notification Routes (for all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/api/notifications/recent', [NotificationController::class, 'getRecentNotifications'])->name('notifications.recent');
});
// Farmer Routes
Route::middleware(['auth'])->prefix('farmer')->group(function () {
    Route::get('/dashboard', [FarmerController::class, 'dashboard'])->name('farmer.dashboard');
    Route::get('/products', [FarmerController::class, 'products'])->name('farmer.products');
    Route::get('/products/create', [FarmerController::class, 'createProduct'])->name('farmer.products.create');
    Route::post('/products', [FarmerController::class, 'storeProduct'])->name('farmer.products.store');
    Route::get('/bids', [FarmerController::class, 'bids'])->name('farmer.bids');
    Route::post('/bids/{bid}/status', [FarmerController::class, 'updateBidStatus'])->name('farmer.bids.status');
    Route::get('/sales', [FarmerController::class, 'sales'])->name('farmer.sales');
});
// Buyer Routes
Route::middleware(['auth'])->prefix('buyer')->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('buyer.dashboard');
    Route::get('/market', [BuyerController::class, 'market'])->name('buyer.market');
    Route::get('/bids', [BuyerController::class, 'bids'])->name('buyer.bids');
    Route::post('/products/{product}/bid', [BuyerController::class, 'placeBid'])->name('buyer.place-bid');
    Route::post('/products/{product}/purchase', [BuyerController::class, 'purchaseProduct'])->name('buyer.purchase');
    Route::get('/checkout/{order}', [BuyerController::class, 'checkout'])->name('buyer.checkout');
    Route::post('/payment/{order}', [BuyerController::class, 'processPayment'])->name('buyer.payment');
    Route::get('/orders', [BuyerController::class, 'orders'])->name('buyer.orders');
    Route::get('/orders/{order}/track', [BuyerController::class, 'trackOrder'])->name('buyer.track-order');
});

// Driver Routes
Route::middleware(['auth'])->prefix('driver')->group(function () {
    Route::get('/dashboard', [DriverController::class, 'dashboard'])->name('driver.dashboard');
    Route::get('/deliveries', [DriverController::class, 'deliveries'])->name('driver.deliveries');
    Route::get('/earnings', [DriverController::class, 'earnings'])->name('driver.earnings');
    Route::post('/deliveries/{order}/status', [DriverController::class, 'updateDeliveryStatus'])->name('driver.update-status');
    Route::post('/location/update', [DriverController::class, 'updateLocation'])->name('driver.update-location');
    Route::get('/location/current', [DriverController::class, 'getCurrentLocation'])->name('driver.current-location');
    Route::post('/deliveries/{order}/accept', [DriverController::class, 'acceptDelivery'])->name('driver.accept-delivery');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
    
    Route::get('/track-drivers', [AdminController::class, 'trackDrivers'])->name('admin.track-drivers');
    Route::post('/drivers/{driver}/location', [AdminController::class, 'updateDriverLocation'])->name('admin.update-driver-location');
    
    Route::get('/stats', [AdminController::class, 'systemStats'])->name('admin.stats');
});
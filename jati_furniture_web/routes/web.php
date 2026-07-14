<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController as PublicProductController;
use App\Http\Controllers\CategoryController as PublicCategoryController;
use App\Http\Controllers\OrderController as PublicOrderController;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentCallbackController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/products', [PublicProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [PublicProductController::class, 'show'])->name('products.show');
Route::post('/products/{product}/guest-reviews', [\App\Http\Controllers\ReviewController::class, 'storeGuest'])->name('products.guest-reviews.store');
Route::get('/categories/{category}', [PublicCategoryController::class, 'show'])->name('categories.show');
Route::post('/payment/callback', [PaymentCallbackController::class, 'handle'])->name('payment.callback');
Route::post('/theme/switch', [\App\Http\Controllers\CustomerThemeController::class, 'switchTheme'])->name('theme.switch');

// Guest routes
Route::middleware(['guest', 'prevent.back.login'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Customer routes
Route::middleware(['auth', 'role:customer'])->group(function () {
    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');

    // Checkout Routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    
    // Order Routes
    Route::get('/orders', [PublicOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [PublicOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders', [PublicOrderController::class, 'store'])->name('orders.store');
    Route::get('/payment/callback/mock', [PaymentCallbackController::class, 'mockCallback'])->name('payment.callback.mock');
    Route::get('/payment/check-status', [PaymentCallbackController::class, 'checkStatus'])->name('payment.check-status');
    Route::get('/payment/confirm-snap', [PaymentCallbackController::class, 'confirmFromSnap'])->name('payment.confirm-snap');
    
    // Customer Theme Switcher (Moved to public routes)
    // Review Routes
    Route::post('/products/{product}/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('products.reviews.store');
});

// Admin routes
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderManagementController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('/orders/{order}/payment-status', [OrderManagementController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    Route::delete('/orders/{order}', [OrderManagementController::class, 'destroy'])->name('orders.destroy');
    //Disini saya ternyata menemukan cara lebih simple yaitu menggunakan "Resource"
    Route::resource('categories', 'Admin\CategoryController'::class);
    Route::resource('products', 'Admin\ProductManagementController'::class);
    Route::resource('customers', 'Admin\CustomerController')->only(['index', 'show']);
    Route::resource('themes', 'Admin\ThemeController'::class);
    Route::post('/themes/{theme}/activate', [\App\Http\Controllers\Admin\ThemeController::class, 'activate'])->name('themes.activate');
    
    // Guest Review Moderation routes
    Route::get('/guest-reviews', [\App\Http\Controllers\Admin\GuestReviewController::class, 'index'])->name('guest-reviews.index');
    Route::post('/guest-reviews/{review}/approve', [\App\Http\Controllers\Admin\GuestReviewController::class, 'approve'])->name('guest-reviews.approve');
    Route::post('/guest-reviews/{review}/reject', [\App\Http\Controllers\Admin\GuestReviewController::class, 'reject'])->name('guest-reviews.reject');
    
    // Finance and AI Analysis routes
    Route::get('/finance', [\App\Http\Controllers\Admin\FinanceController::class, 'index'])->name('finance.index');
    Route::get('/ai-analysis', [\App\Http\Controllers\Admin\AiAnalysisController::class, 'index'])->name('ai-analysis.index');
    Route::post('/ai-analysis/query', [\App\Http\Controllers\Admin\AiAnalysisController::class, 'query'])->name('ai-analysis.query');
});

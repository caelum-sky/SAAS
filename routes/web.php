<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\HomeServiceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Landing page (public)
Route::get('/welcome', fn() => view('landing.index'))->name('landing');

// Public home service request form
Route::get('/book-home-service/{slug}',  [HomeServiceController::class, 'publicForm'])->name('home-service.public');
Route::post('/book-home-service/{slug}', [HomeServiceController::class, 'publicStore'])->name('home-service.public.store');

require __DIR__.'/auth.php';

// Root: redirect based on auth
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('landing');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (all roles — controller decides which view to show)
    Route::get('/profile',           [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',           [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password',  [ProfileController::class, 'updatePassword'])->name('profile.password');
   // routes/web.php  (inside your auth + customer middleware group)
    Route::put('profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::put('/profile/vehicle',   [ProfileController::class, 'updateVehicle'])->name('profile.vehicle');
    Route::delete('/profile',        [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Shop Owner + Admin ──────────────────────────────────────
    Route::middleware('role:shop_owner,admin')->group(function () {

        Route::get('/shop/create', [ShopController::class, 'create'])->name('shops.create');
        Route::post('/shop',       [ShopController::class, 'store'])->name('shops.store');
        Route::get('/shop/edit',   [ShopController::class, 'edit'])->name('shops.edit');
        Route::put('/shop',        [ShopController::class, 'update'])->name('shops.update');

        Route::resource('services',  ServiceController::class)->except(['show']);
        Route::resource('equipment', EquipmentController::class)->except(['show']);
        Route::resource('customers', CustomerController::class);

        // Bookings (explicit order — named static segments before {binding})
        Route::get('bookings',                    [BookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/create',             [BookingController::class, 'create'])->name('bookings.create');
        Route::post('bookings',                   [BookingController::class, 'store'])->name('bookings.store');
        Route::get('bookings/from-hsr/{hsr}',     [BookingController::class, 'fromHomeService'])->name('bookings.from-hsr');
        Route::get('bookings/{booking}',          [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');

        // Invoices (same pattern)
        Route::get('invoices',                        [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoices/create',                 [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('invoices',                       [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('invoices/from-booking/{booking}', [InvoiceController::class, 'fromBooking'])->name('invoices.from-booking');
        Route::get('invoices/{invoice}',              [InvoiceController::class, 'show'])->name('invoices.show');
        Route::patch('invoices/{invoice}/mark-paid',  [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
        Route::get('invoices/{invoice}/pdf',          [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
        Route::get('invoices/{invoice}/receipt',      [InvoiceController::class, 'receipt'])->name('invoices.receipt');

        Route::get('home-services',               [HomeServiceController::class, 'index'])->name('home-services.index');
        Route::patch('home-services/{hsr}/status',[HomeServiceController::class, 'updateStatus'])->name('home-services.status');
    });

    // ── Admin only ──────────────────────────────────────────────
// ── Admin only ──────────────────────────────────────────────
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                        [AdminController::class, 'dashboard'])->name('dashboard');

    // ── ADD THIS LINE ──
    Route::get('/profile',                 [AdminController::class, 'profile'])->name('profile');

    Route::get('/users',                   [AdminController::class, 'users'])->name('users');
    Route::post('/users',                  [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}',            [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/users/{user}/role',     [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::patch('/users/{user}/verify',   [AdminController::class, 'verifyUser'])->name('users.verify');
    Route::patch('/users/{user}/password', [AdminController::class, 'resetUserPassword'])->name('users.password');
    Route::delete('/users/{user}',         [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/shops',                   [AdminController::class, 'shops'])->name('shops');
    Route::patch('/shops/{shop}/toggle',   [AdminController::class, 'toggleShop'])->name('shops.toggle');
    Route::delete('/shops/{shop}',         [AdminController::class, 'destroyShop'])->name('shops.destroy');
});
});
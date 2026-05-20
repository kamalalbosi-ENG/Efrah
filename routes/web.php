<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminHallController;
use App\Http\Controllers\AdminKoshaController;
use App\Http\Controllers\AdminArtistController;
use App\Http\Controllers\AdminSecurityController;
use App\Http\Controllers\AdminMealController;
use App\Http\Controllers\AdminPhotographyController;

Route::get("/", [FrontendController::class, "index"])->name("home");
Route::get("/login", [AuthController::class, "showLogin"])->name("login");
Route::post("/login", [AuthController::class, "login"]);
Route::post("/logout", [AuthController::class, "logout"])->name("logout");
Route::get("/register", [AuthController::class, "showRegister"])->name("register");
Route::post("/register", [AuthController::class, "register"]);

Route::get("/services/{type}", [FrontendController::class, "service"])->name("service.list");
Route::get("/services/{type}/{id}", [FrontendController::class, "show"])->name("service.show");

Route::middleware("auth")->group(function() {
    Route::post("/services/{type}/{id}/book", [FrontendController::class, "book"])->name("service.book");
    Route::get("/my-bookings", [FrontendController::class, "userBookings"])->name("user.bookings");
});

Route::middleware(['auth', 'provider'])->prefix('provider')->name('provider.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\ProviderDashboardController::class, 'dashboard'])->name('dashboard');
    
    // Services management (generic for all types)
    Route::get('/services', [\App\Http\Controllers\ProviderDashboardController::class, 'services'])->name('services.index');
    Route::get('/services/create/{type}', [\App\Http\Controllers\ProviderDashboardController::class, 'createService'])->name('services.create');
    Route::post('/services/store/{type}', [\App\Http\Controllers\ProviderDashboardController::class, 'storeService'])->name('services.store');
    Route::get('/services/{type}/{id}/edit', [\App\Http\Controllers\ProviderDashboardController::class, 'editService'])->name('services.edit');
    Route::match(['post', 'put'], '/services/{type}/{id}/update', [\App\Http\Controllers\ProviderDashboardController::class, 'updateService'])->name('services.update');
    Route::post('/services/{type}/{id}/delete', [\App\Http\Controllers\ProviderDashboardController::class, 'deleteService'])->name('services.delete');

    // Bookings management
    Route::get('/bookings', [\App\Http\Controllers\ProviderDashboardController::class, 'bookings'])->name('bookings.index');
    Route::get('/bookings/{id}', [\App\Http\Controllers\ProviderDashboardController::class, 'showBooking'])->name('bookings.show');
    Route::post('/bookings/{id}/status', [\App\Http\Controllers\ProviderDashboardController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::post('/bookings/{id}/payment', [\App\Http\Controllers\ProviderDashboardController::class, 'updatePaymentStatus'])->name('bookings.payment');

    // Wallets management
    Route::resource('wallets', \App\Http\Controllers\ProviderDashboardController::class)->only(['index', 'store', 'destroy']);
    // Note: Since I'm using the same controller for wallets resource for simplicity, I'll add methods there.
});

Route::middleware([\App\Http\Middleware\AdminMiddleware::class])->prefix("admin")->name("admin.")->group(function () {
    Route::get("/dashboard", [AdminDashboardController::class, "index"])->name("dashboard");
    Route::get("/wallets", [AdminDashboardController::class, "indexWallets"])->name("wallets.index");
    Route::post("/wallets", [AdminDashboardController::class, "storeWallet"])->name("wallets.store");
    Route::delete("/wallets/{id}", [AdminDashboardController::class, "destroyWallet"])->name("wallets.destroy");
    Route::resource('halls', AdminHallController::class);
    Route::resource('koshas', AdminKoshaController::class);
    Route::resource('artists', AdminArtistController::class);
    Route::resource('securitys', AdminSecurityController::class);
    Route::resource('meals', AdminMealController::class);
    Route::resource('photographys', AdminPhotographyController::class);
    Route::resource("bookings", AdminBookingController::class)->only(["index", "show", "update", "destroy"]);
    Route::post("/bookings/{id}/payment", [AdminBookingController::class, "updatePaymentStatus"])->name("bookings.payment");
});

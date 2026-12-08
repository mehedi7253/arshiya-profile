<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\{
    DashboardController, BannerController, ClientController,
    ProductController, ReviewController, SettingController, RfqController
};

// Frontend Routes
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::post('/rfq/submit', [FrontendController::class, 'submitRfq'])->name('rfq.submit');
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');
// Admin CMS Routes (Protected by Auth)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('banners', BannerController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('clients', ClientController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('reviews', ReviewController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/rfq', [RfqController::class, 'index'])->name('rfq.index');
    Route::patch('/rfq/{rfq}/status', [RfqController::class, 'updateStatus'])->name('rfq.status');
    Route::delete('/rfq/{rfq}', [RfqController::class, 'destroy'])->name('rfq.destroy');
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-mail', [SettingController::class, 'sendTestMail'])->name('settings.test_mail');
});

require __DIR__.'/auth.php';

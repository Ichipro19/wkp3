<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminHolidayController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Middleware\EnsureHolidayAdministrator;
use App\Http\Controllers\SampleCampaignController;

Route::get('/', [PageController::class, 'index'])->name('home');

Route::post('/lp/submit', [SampleCampaignController::class, 'submit'])->name('lp.submit');
Route::get('/lp/confirm', [SampleCampaignController::class, 'confirm'])->name('lp.confirm');
Route::get('/lp/preview/{token}/{key}', [SampleCampaignController::class, 'preview'])->name('lp.preview');
Route::post('/lp/back', [SampleCampaignController::class, 'back'])->name('lp.back');
Route::post('/lp/complete', [SampleCampaignController::class, 'complete'])->name('lp.complete');
Route::get('/lp/thanks', [SampleCampaignController::class, 'thanks'])->name('lp.thanks');

// カート機能
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::post('/addall', [CartController::class, 'addAll'])->name('addall');
    Route::post('/update/{id}', [CartController::class, 'update'])->name('update');
    Route::get('/remove/{id}', [CartController::class, 'remove'])->name('remove');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'prepare'])->name('confirm.prepare');
    Route::get('/confirm', [CartController::class, 'confirm'])->name('confirm');
    Route::post('/order', [CartController::class, 'store'])->name('store');
    Route::get('/complete', [CartController::class, 'complete'])->name('complete');
});

// 消耗品一覧（/order, /order.html, /wsys/order）
Route::get('/order', [PageController::class, 'show'])->defaults('page', 'order')->name('order');
Route::get('/wsys/order', function () {
    return redirect()->route('order');
});
Route::get('/wsys/carts', function () {
    return redirect()->route('cart.index');
});
Route::get('/wsys/cart', function () {
    return redirect()->route('cart.index');
});

// 休日案内
Route::get('/holiday', [HolidayController::class, 'show'])->name('holiday.show');

// 管理画面
Route::get('/login', [AdminLoginController::class, 'show'])->name('login');
Route::post('/login', [AdminLoginController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::get('/login/two-factor', [AdminLoginController::class, 'showTwoFactor'])->name('login.two_factor');
Route::post('/login/two-factor', [AdminLoginController::class, 'verifyTwoFactor'])->middleware('throttle:10,1')->name('login.two_factor.verify');
Route::post('/login/two-factor/resend', [AdminLoginController::class, 'resendTwoFactor'])->middleware('throttle:3,1')->name('login.two_factor.resend');
Route::get('/login/two-factor/cancel', [AdminLoginController::class, 'cancelTwoFactor'])->name('login.two_factor.cancel');
Route::post('/logout', [AdminLoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureHolidayAdministrator::class])->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::get('/holiday', [AdminHolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holiday', [AdminHolidayController::class, 'store'])->name('holidays.store');
    Route::put('/holiday/{holiday}', [AdminHolidayController::class, 'update'])->name('holidays.update');
    Route::delete('/holiday/{holiday}', [AdminHolidayController::class, 'destroy'])->name('holidays.destroy');
});

// wkp2 から移行した静的ページ
Route::get('/{page}.html', [PageController::class, 'show'])->name('page.show');

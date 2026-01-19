<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Checkout;
use App\Livewire\Payment;
use App\Livewire\Cart;
use App\Livewire\Collection;
use App\Livewire\Favorite;
use App\Livewire\OrderDetail;
use App\Livewire\OrderHistory;
use App\Livewire\SearchPage;
use App\Livewire\SpesialEvent;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/
Route::get('/collection', Collection::class)->name('collection');
Route::get('/event/{event}', SpesialEvent::class)->name('spesial-event');
Route::get('/search', SearchPage::class)->name('search');

Route::middleware(['auth'])->group(function () {
    Route::get('/cart', Cart::class)->name('cart');
    Route::get('/favorite', Favorite::class)->name('favorite');
    Route::get('/checkout', Checkout::class)->name('checkout');
    Route::get('/payment/{order}', Payment::class)->name('payment');
    Route::get('/my-orders', OrderHistory::class)->name('orders.index');
    Route::get('/my-orders/{order}', OrderDetail::class)->name('orders.show');
});

require __DIR__.'/settings.php';

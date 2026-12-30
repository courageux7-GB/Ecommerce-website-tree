<?php

use App\Http\Controllers\Front\AccountController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CatalogController;
use App\Http\Controllers\Front\ChatController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\FeedController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\PageController;
use App\Http\Controllers\Front\QuoteController;
use Illuminate\Support\Facades\Route;

// Public Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');

// Google Merchant Center XML Feed & SEO Sitemap
Route::get('/feeds/google-merchant.xml', [FeedController::class, 'googleMerchant'])->name('feeds.google-merchant');
Route::get('/sitemap.xml', [FeedController::class, 'sitemap'])->name('sitemap');

// Catalog & Search (matching lobolenha.pt URL structure)
Route::get('/collections', [CatalogController::class, 'collections'])->name('collections.index');
Route::get('/collections/{slug}', [CatalogController::class, 'category'])->name('collections.show');
Route::get('/products/{slug}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/search', [CatalogController::class, 'search'])->name('search');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/items/{cartItem}', [CartController::class, 'updateItem'])->name('cart.items.update');
Route::delete('/cart/items/{cartItem}', [CartController::class, 'removeItem'])->name('cart.items.remove');
Route::post('/cart/note', [CartController::class, 'updateNote'])->name('cart.note');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');

// Checkout & Confirmation (guest & authenticated)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/confirmacao/{reference}/{token}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

// B2B Quotes
Route::get('/orcamento', [QuoteController::class, 'create'])->name('quote.create');
Route::post('/orcamento', [QuoteController::class, 'store'])->name('quote.store');

// Contact & Newsletter
Route::get('/contacto', [ContactController::class, 'show'])->name('contact.show');
Route::get('/pages/contact', [ContactController::class, 'show']);
Route::post('/contacto', [ContactController::class, 'store'])->name('contact.store');
Route::post('/newsletter', [ContactController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');
Route::get('/newsletter/cancelar/{token}', [ContactController::class, 'unsubscribeNewsletter'])->name('newsletter.unsubscribe');

// Live Chat (Client Widget API)
Route::get('/chat/state', [ChatController::class, 'state'])->name('chat.state');
Route::post('/chat/start', [ChatController::class, 'start'])->name('chat.start');
Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

// CMS Pages
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');

// Customer Auth
Route::middleware('guest')->group(function () {
    Route::get('/conta/entrar', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/conta/entrar', [AuthController::class, 'login'])->name('login.store');
    Route::get('/conta/registar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/conta/registar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/conta/sair', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer Account
Route::middleware('auth')->prefix('conta')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::put('/perfil', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::post('/moradas', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::delete('/moradas/{address}', [AccountController::class, 'destroyAddress'])->name('addresses.destroy');
    Route::get('/encomendas/{order}', [AccountController::class, 'showOrder'])->name('orders.show');
});

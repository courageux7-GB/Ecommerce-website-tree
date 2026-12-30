<?php

use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Back-Office Routes (/admin)
|--------------------------------------------------------------------------
| Protected by web + auth + Spatie permissions per functional module.
*/

Route::middleware('permission:dashboard.view')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('permission:products.view')->group(function () {
    Route::get('/produtos', [ProductController::class, 'index'])->name('products.index');
});

Route::middleware('permission:products.manage')->group(function () {
    Route::get('/produtos/criar', [ProductController::class, 'create'])->name('products.create');
    Route::post('/produtos', [ProductController::class, 'store'])->name('products.store');
    Route::get('/produtos/{product}/editar', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produtos/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/produtos/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::put('/variantes/{variant}', [ProductController::class, 'updateVariant'])->name('variants.update');
});

Route::middleware('permission:orders.view')->group(function () {
    Route::get('/encomendas', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/encomendas/{order}', [OrderController::class, 'show'])->name('orders.show');
});

Route::middleware('permission:orders.manage')->group(function () {
    Route::patch('/encomendas/{order}/estado', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/encomendas/{order}/expedicao', [OrderController::class, 'storeShipment'])->name('orders.shipments.store');
});

Route::middleware('permission:orders.resend_bank_details')->group(function () {
    Route::post('/encomendas/{order}/reenviar-dados-bancarios', [OrderController::class, 'resendBankDetails'])->name('orders.resend-bank-details');
});

Route::middleware('permission:payments.confirm')->group(function () {
    Route::post('/pagamentos/{payment}/confirmar', [OrderController::class, 'confirmPayment'])->name('payments.confirm');
});

Route::middleware('permission:quotes.view')->group(function () {
    Route::get('/orcamentos', [QuoteController::class, 'index'])->name('quotes.index');
    Route::get('/orcamentos/{quote}', [QuoteController::class, 'show'])->name('quotes.show');
});

Route::middleware('permission:quotes.manage')->group(function () {
    Route::put('/orcamentos/{quote}', [QuoteController::class, 'update'])->name('quotes.update');
});

Route::middleware('permission:shipping.view')->group(function () {
    Route::get('/envios', [ShippingController::class, 'index'])->name('shipping.index');
});

Route::middleware('permission:shipping.manage')->group(function () {
    Route::put('/envios/tarifas/{rate}', [ShippingController::class, 'updateRate'])->name('shipping.rates.update');
    Route::put('/envios/zonas/{zone}', [ShippingController::class, 'updateZone'])->name('shipping.zones.update');
});

Route::middleware('permission:contact.view')->group(function () {
    Route::get('/mensagens', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{conversation}/mensagens', [ChatController::class, 'messages'])->name('chat.messages');
});

Route::middleware('permission:contact.manage')->group(function () {
    Route::patch('/mensagens/{message}/estado', [ContactMessageController::class, 'updateStatus'])->name('messages.status');
    Route::post('/chat/{conversation}/responder', [ChatController::class, 'reply'])->name('chat.reply');
    Route::patch('/chat/{conversation}/estado', [ChatController::class, 'updateStatus'])->name('chat.status');
});

Route::middleware('permission:settings.manage')->group(function () {
    Route::get('/definicoes', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/definicoes', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/paginas/{page}', [SettingController::class, 'updatePage'])->name('pages.update');
});

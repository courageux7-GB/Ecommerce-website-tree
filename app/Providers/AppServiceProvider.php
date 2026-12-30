<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Setting;
use App\Services\Cart\CartService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.front', 'front.*'], function ($view) {
            if (! Schema::hasTable('settings')) {
                return;
            }

            $settings = Setting::query()->pluck('value', 'key')->all();
            $headerMenu = Menu::query()
                ->with(['items' => fn ($q) => $q->where('is_active', true)->with(['children' => fn ($c) => $c->where('is_active', true)])])
                ->where('location', 'header')
                ->first();

            $cartService = app(CartService::class);
            $cart = $cartService->getCurrentCart(false);
            $cartCount = $cart ? $cart->items->sum('quantity') : 0;

            $view->with([
                'storeSettings' => $settings,
                'headerMenu' => $headerMenu,
                'cartCount' => $cartCount,
            ]);
        });
    }
}

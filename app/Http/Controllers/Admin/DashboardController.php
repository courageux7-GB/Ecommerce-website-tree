<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Quote;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'orders_total' => Order::count(),
            'orders_pending_payment' => Order::where('status', OrderStatus::PendingPayment)->count(),
            'revenue_paid' => (float) Order::where('payment_status', PaymentStatus::Paid)->sum('total'),
            'revenue_pending' => (float) Order::where('payment_status', PaymentStatus::Pending)->sum('total'),
            'quotes_open' => Quote::whereIn('status', [QuoteStatus::New, QuoteStatus::InProgress])->count(),
            'products_active' => Product::where('is_active', true)->count(),
            'variants_feed_ready' => ProductVariant::where('is_active', true)->whereHas('product', fn ($q) => $q->where('is_active', true))->count(),
            'low_stock_count' => ProductVariant::whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                ->where('is_active', true)
                ->whereHas('product', fn ($q) => $q->where('is_active', true))
                ->count(),
        ];

        $recentOrders = Order::query()->with('items')->latest()->take(8)->get();
        $recentQuotes = Quote::query()->latest()->take(5)->get();
        $lowStockVariants = ProductVariant::query()
            ->with('product')
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->orderBy('stock_quantity')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentQuotes', 'lowStockVariants'));
    }
}

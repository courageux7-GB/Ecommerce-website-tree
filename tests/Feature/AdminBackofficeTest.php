<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\ShippingRate;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Checkout\CheckoutService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminBackofficeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::where('email', 'cliente@lobolenha.pt')->firstOrFail();

        $this->actingAs($customer)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_catalog_manager_role_permissions_are_enforced(): void
    {
        $catalogManager = User::create([
            'name' => 'Gestor Catálogo',
            'email' => 'catalogo@lobolenha.pt',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $catalogManager->assignRole('catalog_manager');

        $this->actingAs($catalogManager)
            ->get('/admin/produtos')
            ->assertOk();

        $this->actingAs($catalogManager)
            ->get('/admin/encomendas')
            ->assertForbidden();

        $this->actingAs($catalogManager)
            ->get('/admin/definicoes')
            ->assertForbidden();
    }

    public function test_customer_support_role_can_handle_orders_quotes_messages_but_not_settings_or_products(): void
    {
        $support = User::where('email', 'suporte@marioefelix.pt')->firstOrFail();

        $this->actingAs($support)->get('/admin')->assertOk();
        $this->actingAs($support)->get('/admin/encomendas')->assertOk();
        $this->actingAs($support)->get('/admin/orcamentos')->assertOk();
        $this->actingAs($support)->get('/admin/mensagens')->assertOk();

        $this->actingAs($support)->get('/admin/produtos')->assertForbidden();
        $this->actingAs($support)->get('/admin/definicoes')->assertForbidden();
    }

    public function test_super_admin_can_access_all_modules_and_confirm_bank_transfer(): void
    {
        $admin = User::where('email', 'admin@lobolenha.pt')->firstOrFail();

        foreach (['/admin', '/admin/produtos', '/admin/encomendas', '/admin/orcamentos', '/admin/envios', '/admin/definicoes'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        // Create an order via CheckoutService
        $variant = ProductVariant::firstOrFail();
        $cartService = app(CartService::class);
        $cartService->addItem($variant, 1);
        $cart = $cartService->getCurrentCart(false);

        $order = app(CheckoutService::class)->placeOrder($cart, [
            'email' => 'maria@example.pt',
            'shipping_first_name' => 'Maria',
            'shipping_last_name' => 'Sousa',
            'shipping_address_line_1' => 'Av. Central 45',
            'shipping_postal_code' => '3400-431',
            'shipping_city' => 'Oliveira do Hospital',
            'shipping_district' => 'Coimbra',
            'shipping_country_code' => 'PT',
            'payment_method' => 'bank_transfer',
        ]);

        $payment = $order->payments->firstOrFail();

        // Admin confirms bank transfer
        $this->actingAs($admin)
            ->post(route('admin.payments.confirm', $payment), [
                'transaction_id' => 'TRF-2026-9988',
            ])
            ->assertRedirect();

        $order->refresh();
        $payment->refresh();

        $this->assertSame(PaymentStatus::Paid, $payment->status);
        $this->assertSame(OrderStatus::Processing, $order->status);
        $this->assertSame('TRF-2026-9988', $payment->transaction_id);

        // Admin updates shipping rate and verifies Google Merchant feed reflects it
        $rate = ShippingRate::firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.shipping.rates.update', $rate), [
                'calculation_type' => 'flat',
                'price' => 34.50,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->get('/feeds/google-merchant.xml')
            ->assertOk()
            ->assertSee('34.50 EUR', false);
    }
}

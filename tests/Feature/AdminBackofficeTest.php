<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\QuoteStatus;
use App\Mail\OrderBankTransferInstructionsMail;
use App\Mail\PaymentConfirmedMail;
use App\Models\Category;
use App\Models\ChatConversation;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Quote;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Checkout\CheckoutService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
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

    public function test_customer_support_role_can_handle_orders_quotes_messages_and_chat_but_not_settings_or_products(): void
    {
        $support = User::where('email', 'suporte@marioefelix.pt')->firstOrFail();

        $this->actingAs($support)->get('/admin')->assertOk();
        $this->actingAs($support)->get('/admin/encomendas')->assertOk();
        $this->actingAs($support)->get('/admin/orcamentos')->assertOk();
        $this->actingAs($support)->get('/admin/mensagens')->assertOk();
        $this->actingAs($support)->get('/admin/chat')->assertOk();

        $this->actingAs($support)->get('/admin/produtos')->assertForbidden();
        $this->actingAs($support)->get('/admin/definicoes')->assertForbidden();
    }

    public function test_super_admin_can_access_all_modules_and_execute_full_order_lifecycle(): void
    {
        Mail::fake();
        $admin = User::where('email', 'admin@lobolenha.pt')->firstOrFail();

        foreach (['/admin', '/admin/produtos', '/admin/produtos/criar', '/admin/encomendas', '/admin/orcamentos', '/admin/chat', '/admin/mensagens', '/admin/envios', '/admin/definicoes'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        // Create an order via CheckoutService
        $variant = ProductVariant::whereHas('product', fn ($q) => $q->where('is_active', true))->firstOrFail();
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

        // 1. View order detail page
        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee($order->reference);

        // 2. Verify & send manual IBAN to customer (IBAN, Titular, BIC, Motivo)
        $this->actingAs($admin)
            ->post(route('admin.orders.resend-bank-details', $order), [
                'iban' => 'PT50000201231234567890154',
                'beneficiary' => 'Mário & Félix – Comércio de Madeiras, Lda.',
                'bic' => 'BCOMPTPL',
                'motif' => 'Encomenda '.$order->reference,
                'admin_verified' => '1',
            ])
            ->assertRedirect();

        Mail::assertSent(OrderBankTransferInstructionsMail::class, fn ($m) => $m->hasTo('maria@example.pt') && str_contains($m->render(), 'Encomenda '.$order->reference) && str_contains($m->render(), 'comprovativo de pagamento'));
        $this->assertTrue((bool) ($payment->fresh()->instructions_payload['bank_details_sent'] ?? false));
        $this->assertSame('Encomenda '.$order->reference, $payment->fresh()->instructions_payload['motif']);

        // 3. Admin confirms bank transfer receipt
        $this->actingAs($admin)
            ->post(route('admin.payments.confirm', $payment), [
                'transaction_id' => 'TRF-2026-9988',
            ])
            ->assertRedirect();

        Mail::assertSent(PaymentConfirmedMail::class, fn ($m) => $m->hasTo('maria@example.pt'));
        $order->refresh();
        $payment->refresh();

        $this->assertSame(PaymentStatus::Paid, $payment->status);
        $this->assertSame(OrderStatus::Processing, $order->status);
        $this->assertSame('TRF-2026-9988', $payment->transaction_id);

        // 4. Register shipment & tracking
        $this->actingAs($admin)
            ->post(route('admin.orders.shipments.store', $order), [
                'carrier' => 'Transportes Palete PT',
                'tracking_number' => 'PT-TRK-778899',
            ])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Shipped, $order->fresh()->status);
        $this->assertDatabaseHas('shipments', [
            'order_id' => $order->id,
            'carrier' => 'Transportes Palete PT',
            'tracking_number' => 'PT-TRK-778899',
        ]);

        // 5. Update order status to Delivered
        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), [
                'status' => OrderStatus::Delivered->value,
                'comment' => 'Palete entregue ao cliente.',
            ])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Delivered, $order->fresh()->status);
    }

    public function test_admin_can_manage_products_variants_quotes_messages_chat_shipping_and_settings(): void
    {
        $admin = User::where('email', 'admin@lobolenha.pt')->firstOrFail();
        $category = Category::firstOrFail();

        // 1. Create product + initial variant
        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Palete Teste Admin Faia',
                'sku' => 'ADM-TEST-001',
                'variant_label' => '1 palete (900 kg)',
                'price' => 389.00,
                'weight_kg' => 900,
                'stock_quantity' => 12,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $newProduct = Product::where('name', 'Palete Teste Admin Faia')->firstOrFail();
        $this->assertSame('Mário & Félix', $newProduct->brand);
        $newVariant = $newProduct->variants()->firstOrFail();

        // 2. Edit product & update variant stock delta (+5)
        $this->actingAs($admin)->get(route('admin.products.edit', $newProduct))->assertOk();
        $this->actingAs($admin)
            ->put(route('admin.products.update', $newProduct), [
                'category_id' => $category->id,
                'name' => 'Palete Teste Admin Faia Editada',
                'brand' => 'Mário & Félix',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->put(route('admin.variants.update', $newVariant), [
                'label' => '1 palete (900 kg)',
                'price' => 369.00,
                'weight_kg' => 900,
                'stock_delta' => 5,
                'stock_note' => 'Entrada armazém',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(17, $newVariant->fresh()->stock_quantity);
        $this->assertEquals(369.00, (float) $newVariant->fresh()->price);

        // 3. Archive product
        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $newProduct))
            ->assertRedirect(route('admin.products.index'));
        $this->assertSoftDeleted('products', ['id' => $newProduct->id]);

        // 4. Manage B2B Quote
        $quote = Quote::create([
            'reference' => 'ORC-2027-00099',
            'customer_name' => 'Restaurante O Forno',
            'company_name' => 'O Forno Lda',
            'email' => 'forno@example.pt',
            'message' => 'Pedido de 6 paletes de lenha de azinho.',
            'status' => QuoteStatus::New,
        ]);

        $this->actingAs($admin)->get(route('admin.quotes.show', $quote))->assertOk();
        $this->actingAs($admin)
            ->put(route('admin.quotes.update', $quote), [
                'status' => QuoteStatus::Replied->value,
                'quoted_total' => 1890.00,
                'admin_notes' => 'Proposta enviada por e-mail.',
            ])
            ->assertRedirect();

        $this->assertSame(QuoteStatus::Replied, $quote->fresh()->status);
        $this->assertNotNull($quote->fresh()->replied_at);

        // 5. Manage Contact Message
        $msg = ContactMessage::create([
            'name' => 'João Silva',
            'email' => 'joao@example.pt',
            'message' => 'Entregam em Setúbal?',
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.messages.status', $msg), ['status' => 'replied'])
            ->assertRedirect();
        $this->assertSame('replied', $msg->fresh()->status);

        // 6. Manage Live Chat Console
        $conv = ChatConversation::create([
            'token' => 'tok_admin_test_1234567890',
            'visitor_name' => 'Pedro Martins',
            'visitor_email' => 'pedro@example.pt',
            'status' => 'open',
            'unread_for_agent' => 1,
            'last_message_at' => now(),
        ]);
        $conv->messages()->create([
            'sender_type' => 'client',
            'sender_name' => 'Pedro Martins',
            'body' => 'Bom dia, preciso de ajuda com uma salamandra.',
        ]);

        $this->actingAs($admin)->get(route('admin.chat.index', ['c' => $conv->id]))->assertOk();
        $this->actingAs($admin)
            ->postJson(route('admin.chat.reply', $conv), ['body' => 'Bom dia Pedro! Como podemos ajudar?'])
            ->assertOk()
            ->assertJsonFragment(['sender_type' => 'agent']);

        $this->actingAs($admin)
            ->patch(route('admin.chat.status', $conv), ['status' => 'closed'])
            ->assertRedirect();
        $this->assertSame('closed', $conv->fresh()->status);

        // 7. Update Shipping Zone & Rate + verify Google Merchant Feed sync
        $zone = ShippingZone::firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.shipping.zones.update', $zone), [
                'name' => 'Portugal Continental',
                'excluded_districts' => 'Açores, Madeira',
                'is_active' => 1,
            ])
            ->assertRedirect();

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

        // 8. Update Store Settings & Legal CMS Page
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'company_name' => 'Mário & Félix – Comércio de Madeiras, Lda.',
                'company_phone' => '+351 912 254 582',
                'announcement_bar_text' => 'Entrega em palete em todo o Portugal continental',
            ])
            ->assertRedirect();

        $page = Page::where('slug', 'aviso-legal')->firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.pages.update', $page), [
                'title' => 'Aviso Legal',
                'content' => $page->content,
                'is_published' => 1,
            ])
            ->assertRedirect();
    }
}

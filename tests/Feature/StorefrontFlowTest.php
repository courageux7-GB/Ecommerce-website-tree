<?php

namespace Tests\Feature;

use App\Mail\OrderReceivedMail;
use App\Models\Order;
use App\Models\ProductVariant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StorefrontFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_lobo_lenha_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Lenha à palete, preço direto.');
        $response->assertSee('Mais vendidos');
        $response->assertSee('Comprar por categoria');
        $response->assertSee('Como funciona');
    }

    public function test_category_and_product_pages_render(): void
    {
        $this->get('/collections/lenha?in_stock=1&sort=price-ascending')
            ->assertOk()
            ->assertSee('Palete de Lenha de Bétula Rachada');

        $this->get('/products/palete-lenha-betula-25cm')
            ->assertOk()
            ->assertSee('BE12100-1')
            ->assertSee('Adicionar ao carrinho');
    }

    public function test_guest_checkout_creates_order_snapshot_and_debits_stock(): void
    {
        Mail::fake();

        $variant = ProductVariant::where('sku', 'RO10100_96')->firstOrFail();
        $initialStock = $variant->stock_quantity;

        $this->post('/cart/add', [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect('/cart');

        $this->get('/cart')
            ->assertOk()
            ->assertSee('RO10100_96')
            ->assertSee('Finalizar compra');

        $checkoutResponse = $this->post('/checkout', [
            'email' => 'cliente.teste@example.pt',
            'shipping_first_name' => 'Carlos',
            'shipping_last_name' => 'Mendes',
            'shipping_address_line_1' => 'Rua Principal 12',
            'shipping_postal_code' => '3400-431',
            'shipping_city' => 'Oliveira do Hospital',
            'shipping_district' => 'Coimbra',
            'shipping_country_code' => 'PT',
            'payment_method' => 'bank_transfer',
        ]);

        $order = Order::with(['items', 'payments'])->firstOrFail();
        $checkoutResponse->assertRedirect(route('checkout.confirmation', [
            'reference' => $order->reference,
            'token' => $order->access_token,
        ]));

        // Verify stock decremented
        $this->assertSame($initialStock - 2, $variant->fresh()->stock_quantity);

        // Verify bank transfer payment initialized
        $this->assertCount(1, $order->payments);
        $this->assertSame('bank_transfer', $order->payments->first()->provider);

        // Verify immediate order-received email sent to customer (without IBAN)
        Mail::assertSent(OrderReceivedMail::class, function (OrderReceivedMail $mail) use ($order) {
            return $mail->hasTo('cliente.teste@example.pt')
                && $mail->order->id === $order->id
                && ! str_contains($mail->render(), 'PT50');
        });

        // Verify historical price snapshot survives catalog price change
        $expectedUnitPrice = (float) $variant->price;
        $this->assertEquals(353.70, $expectedUnitPrice);
        $stoveVariant = ProductVariant::whereHas('product', fn ($q) => $q->where('slug', 'salamandra-lenha-nera-13kw-plamen'))->firstOrFail();
        $this->assertEquals(307.50, (float) $stoveVariant->price);
        $variant->update(['price' => 999.99]);
        $this->assertEquals($expectedUnitPrice, (float) $order->items->first()->fresh()->unit_price);

        // Verify confirmation page shows bank transfer instructions
        $this->get(route('checkout.confirmation', [
            'reference' => $order->reference,
            'token' => $order->access_token,
        ]))
            ->assertOk()
            ->assertSee('Instruções de Transferência Bancária')
            ->assertSee($order->reference);
    }

    public function test_b2b_quote_and_contact_forms_persist(): void
    {
        Mail::fake();

        $this->get('/orcamento')
            ->assertOk()
            ->assertSee('Pedir orçamento');

        $variant = ProductVariant::whereHas('product', fn ($q) => $q->where('is_active', true))->firstOrFail();

        $this->post('/orcamento', [
            'customer_name' => 'Padaria Central',
            'company_name' => 'Padaria Central Lda',
            'email' => 'compras@padaria.pt',
            'variant_id' => $variant->id,
            'quantity' => 10,
            'message' => 'Necessitamos de 10 paletes para entrega em Coimbra.',
        ])->assertRedirect('/orcamento');

        $this->assertDatabaseHas('quotes', ['email' => 'compras@padaria.pt']);
        $this->assertDatabaseHas('quote_items', ['product_variant_id' => $variant->id, 'quantity' => 10]);

        $this->post('/contacto', [
            'name' => 'Ana Costa',
            'email' => 'ana@example.pt',
            'message' => 'Qual o prazo de entrega para o Porto?',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', ['email' => 'ana@example.pt']);
    }
}

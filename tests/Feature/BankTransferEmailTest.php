<?php

namespace Tests\Feature;

use App\Mail\OrderBankTransferInstructionsMail;
use App\Mail\PaymentConfirmedMail;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Checkout\CheckoutService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BankTransferEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_iban_is_only_sent_after_admin_enters_it_and_gives_ok(): void
    {
        Mail::fake();

        $variant = ProductVariant::firstOrFail();
        $cartService = app(CartService::class);
        $cartService->addItem($variant, 1);
        $cart = $cartService->getCurrentCart(false);

        $order = app(CheckoutService::class)->placeOrder($cart, [
            'email' => 'cliente.virement@example.pt',
            'shipping_first_name' => 'Rui',
            'shipping_last_name' => 'Ferreira',
            'shipping_address_line_1' => 'Rua da Liberdade 10',
            'shipping_postal_code' => '2950-057',
            'shipping_city' => 'Palmela',
            'shipping_district' => 'Setúbal',
            'shipping_country_code' => 'PT',
            'payment_method' => 'bank_transfer',
        ]);

        // 1. No IBAN email sent automatically on checkout
        Mail::assertNotSent(OrderBankTransferInstructionsMail::class);

        $this->get(route('checkout.confirmation', [
            'reference' => $order->reference,
            'token' => $order->access_token,
        ]))
            ->assertOk()
            ->assertSee('Em verificação');

        // 2. Admin blocked if IBAN/BIC or OK checkbox missing
        $admin = User::where('email', 'admin@lobolenha.pt')->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.orders.resend-bank-details', $order), [
                'beneficiary' => 'Mário & Félix – Comércio de Madeiras, Lda.',
                'iban' => 'PT50000201231234567890154',
                'bic' => 'BCOMPTPL',
                // admin_verified missing!
            ])
            ->assertSessionHasErrors('admin_verified');

        Mail::assertNotSent(OrderBankTransferInstructionsMail::class);

        // 3. Admin enters IBAN + BIC + checks OK -> email sent and logged
        $this->actingAs($admin)
            ->post(route('admin.orders.resend-bank-details', $order), [
                'beneficiary' => 'Mário & Félix – Comércio de Madeiras, Lda.',
                'iban' => 'PT50 0002 0123 1234 5678 9015 4',
                'bic' => 'BCOMPTPL',
                'admin_verified' => '1',
            ])
            ->assertRedirect();

        Mail::assertSent(OrderBankTransferInstructionsMail::class, function ($mail) use ($order) {
            return $mail->hasTo('cliente.virement@example.pt') && $mail->order->id === $order->id;
        });

        $this->assertDatabaseHas('payment_events', [
            'event_type' => 'bank_transfer.verified_and_sent',
        ]);

        // Confirmation page now displays the admin-verified IBAN
        $this->get(route('checkout.confirmation', [
            'reference' => $order->reference,
            'token' => $order->access_token,
        ]))
            ->assertOk()
            ->assertSee('PT50 0002 0123 1234 5678 9015 4');

        // 4. Admin confirms bank transfer receipt -> confirmation email sent
        $payment = $order->payments->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.payments.confirm', $payment), ['transaction_id' => 'TRF-PT-001'])
            ->assertRedirect();

        Mail::assertSent(PaymentConfirmedMail::class, function ($mail) use ($order) {
            return $mail->hasTo('cliente.virement@example.pt') && $mail->order->id === $order->id;
        });
    }
}

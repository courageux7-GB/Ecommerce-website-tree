<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;

class BankTransferGateway implements PaymentGatewayInterface
{
    public function code(): string
    {
        return 'bank_transfer';
    }

    public function label(): string
    {
        return 'Transferência Bancária';
    }

    public function initialize(Order $order): Payment
    {
        // IBAN/BIC are intentionally NOT populated or sent until an admin verifies the order and approves sending.
        $instructions = [
            'bank_details_sent' => false,
            'beneficiary' => Setting::getValue('bank_transfer_beneficiary', 'Mário & Félix – Comércio de Madeiras, Lda.'),
            'iban' => null,
            'bic' => null,
            'reference' => $order->reference,
            'amount' => (float) $order->total,
            'note' => Setting::getValue(
                'bank_transfer_instructions',
                'Indique a referência da sua encomenda na descrição da transferência. A encomenda será processada após confirmação da receção do pagamento.'
            ),
        ];

        $payment = Payment::create([
            'order_id' => $order->id,
            'provider' => $this->code(),
            'method_label' => $this->label(),
            'status' => PaymentStatus::Pending,
            'amount' => $order->total,
            'currency' => $order->currency,
            'instructions_payload' => $instructions,
        ]);

        $payment->events()->create([
            'event_type' => 'bank_transfer.awaiting_admin_verification',
            'payload' => ['reference' => $order->reference],
            'processed_at' => now(),
        ]);

        return $payment;
    }
}

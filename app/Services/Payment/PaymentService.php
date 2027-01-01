<?php

namespace App\Services\Payment;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\PaymentConfirmedMail;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Throwable;

class PaymentService
{
    public function __construct(
        private readonly BankTransferGateway $bankTransferGateway,
    ) {}

    public function resolveGateway(string $provider): PaymentGatewayInterface
    {
        return match ($provider) {
            'bank_transfer' => $this->bankTransferGateway,
            default => throw new InvalidArgumentException("Método de pagamento não suportado: {$provider}"),
        };
    }

    public function initializePayment(Order $order, string $provider = 'bank_transfer'): Payment
    {
        return $this->resolveGateway($provider)->initialize($order);
    }

    public function confirmManualPayment(Payment $payment, ?int $adminUserId = null, ?string $transactionId = null): Payment
    {
        return DB::transaction(function () use ($payment, $adminUserId, $transactionId) {
            $payment->update([
                'status' => PaymentStatus::Paid,
                'transaction_id' => $transactionId ?: $payment->transaction_id,
                'paid_at' => now(),
            ]);

            $payment->events()->create([
                'event_type' => 'bank_transfer.confirmed_manually',
                'payload' => [
                    'confirmed_by' => $adminUserId,
                    'transaction_id' => $transactionId,
                ],
                'processed_at' => now(),
            ]);

            $order = $payment->order;
            $previousStatus = $order->status->value;

            $order->update([
                'payment_status' => PaymentStatus::Paid,
                'status' => OrderStatus::Processing,
                'paid_at' => now(),
            ]);

            $order->statusHistories()->create([
                'from_status' => $previousStatus,
                'to_status' => OrderStatus::Processing->value,
                'user_id' => $adminUserId,
                'comment' => 'Pagamento por transferência bancária confirmado.',
            ]);

            $freshPayment = $payment->fresh();

            DB::afterCommit(function () use ($order, $freshPayment) {
                try {
                    Mail::to($order->customer_email)->send(new PaymentConfirmedMail($order, $freshPayment));
                } catch (Throwable $e) {
                    Log::error('Failed sending payment confirmed email', [
                        'order' => $order->reference,
                        'error' => $e->getMessage(),
                    ]);
                }
            });

            return $freshPayment;
        });
    }
}

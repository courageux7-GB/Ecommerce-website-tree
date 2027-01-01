<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderBankTransferInstructionsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Order $order,
        public readonly ?Payment $payment = null,
    ) {}

    public function envelope(): Envelope
    {
        $replyEmail = Setting::getValue('company_email', config('mail.from.address', 'infomariofelix@gmail.com'));

        return new Envelope(
            replyTo: [$replyEmail],
            subject: "Encomenda {$this->order->reference} — Instruções de Transferência Bancária | Mário & Félix",
        );
    }

    public function content(): Content
    {
        $payment = $this->payment ?? $this->order->payments()->latest()->first();

        return new Content(
            view: 'emails.order-bank-transfer',
            with: [
                'order' => $this->order->loadMissing('items'),
                'payment' => $payment,
                'instructions' => $payment?->instructions_payload ?? [],
            ],
        );
    }
}

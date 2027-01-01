<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Mail\OrderBankTransferInstructionsMail;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\Payment\PaymentService;
use App\Services\Stock\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly StockService $stockService,
    ) {}

    public function index(Request $request): View
    {
        $query = Order::query()->with(['items', 'payments']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(20)->withQueryString();
        $statuses = OrderStatus::cases();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'addresses', 'payments.events', 'shipments.histories', 'statusHistories.user']);
        $statuses = OrderStatus::cases();

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $newStatus = OrderStatus::from($validated['status']);
        $oldStatus = $order->status;

        DB::transaction(function () use ($order, $oldStatus, $newStatus, $validated) {
            $order->update([
                'status' => $newStatus,
                'cancelled_at' => $newStatus === OrderStatus::Cancelled ? now() : $order->cancelled_at,
            ]);

            $order->statusHistories()->create([
                'from_status' => $oldStatus->value,
                'to_status' => $newStatus->value,
                'user_id' => Auth::id(),
                'comment' => ($validated['comment'] ?? null) ?: "Estado alterado para {$newStatus->label()}.",
            ]);

            if ($newStatus === OrderStatus::Cancelled && $oldStatus !== OrderStatus::Cancelled) {
                foreach ($order->items as $item) {
                    if ($item->variant) {
                        $this->stockService->restockForCancellation($item->variant, $item->quantity, $order, Auth::id());
                    }
                }
            }
        });

        return back()->with('success', "Estado da encomenda {$order->reference} atualizado.");
    }

    public function confirmPayment(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_id' => ['nullable', 'string', 'max:120'],
        ]);

        $this->paymentService->confirmManualPayment(
            payment: $payment,
            adminUserId: Auth::id(),
            transactionId: $validated['transaction_id'] ?? null,
        );

        return back()->with('success', 'Transferência bancária confirmada com sucesso.');
    }

    public function resendBankDetails(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'iban' => ['required', 'string', 'min:15', 'max:40'],
            'beneficiary' => ['required', 'string', 'max:255'],
            'bic' => ['nullable', 'string', 'min:8', 'max:20'],
            'motif' => ['required', 'string', 'max:150'],
            'admin_verified' => ['accepted'],
        ], [
            'iban.required' => 'Deve introduzir o IBAN antes de enviar ao cliente.',
            'iban.min' => 'O IBAN deve ter pelo menos 15 caracteres (ex.: PT50 0000 0000 0000 0000 0000 0).',
            'beneficiary.required' => 'Deve indicar o Titular da conta.',
            'bic.min' => 'Se preencher o código BIC, este deve ter pelo menos 8 caracteres (ex.: BCOMPTPL).',
            'motif.required' => 'Deve indicar o Motivo da transferência.',
            'admin_verified.accepted' => 'Deve confirmar o seu OK após verificação antes de enviar os dados bancários.',
        ]);

        $payment = $order->payments()->latest()->firstOrFail();
        $motif = trim($validated['motif']);

        $payload = [
            'bank_details_sent' => true,
            'iban' => strtoupper(trim($validated['iban'])),
            'beneficiary' => trim($validated['beneficiary']),
            'bic' => ! empty($validated['bic']) ? strtoupper(trim($validated['bic'])) : null,
            'motif' => $motif,
            'reference' => $motif,
            'amount' => (float) $order->total,
            'note' => Setting::getValue(
                'bank_transfer_instructions',
                'Indique o motivo da transferência na descrição bancária. A encomenda será processada após confirmação da receção do pagamento.'
            ),
            'verified_by' => Auth::id(),
            'verified_at' => now()->toIso8601String(),
        ];

        $payment->update(['instructions_payload' => $payload]);
        $payment->refresh();

        try {
            Mail::to($order->customer_email)->send(new OrderBankTransferInstructionsMail($order, $payment));
        } catch (Throwable $e) {
            Log::error('Failed sending manual bank transfer instructions email', [
                'order' => $order->reference,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'mail' => "Dados bancários guardados, mas ocorreu um erro ao enviar o e-mail para {$order->customer_email}. Verifique a ligação SMTP e tente novamente.",
            ]);
        }

        $payment->events()->create([
            'event_type' => 'bank_transfer.verified_and_sent',
            'payload' => [
                'verified_by' => Auth::id(),
                'to' => $order->customer_email,
                'iban' => $payload['iban'],
                'beneficiary' => $payload['beneficiary'],
                'bic' => $payload['bic'],
                'motif' => $payload['motif'],
            ],
            'processed_at' => now(),
        ]);

        return back()->with('success', "Verificação OK — Dados bancários enviados por e-mail para {$order->customer_email}.");
    }

    public function storeShipment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'carrier' => ['required', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'tracking_url' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $shipment = $order->shipments()->create([
                'carrier' => $validated['carrier'],
                'tracking_number' => $validated['tracking_number'] ?? null,
                'tracking_url' => $validated['tracking_url'] ?? null,
                'status' => ShipmentStatus::Dispatched,
                'shipped_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $shipment->histories()->create([
                'status' => ShipmentStatus::Dispatched->value,
                'note' => 'Expedição registada em back-office.',
                'user_id' => Auth::id(),
            ]);

            $oldStatus = $order->status->value;
            $order->update(['status' => OrderStatus::Shipped]);
            $order->statusHistories()->create([
                'from_status' => $oldStatus,
                'to_status' => OrderStatus::Shipped->value,
                'user_id' => Auth::id(),
                'comment' => "Encomenda expedida via {$validated['carrier']}.",
            ]);
        });

        return back()->with('success', 'Expedição registada e encomenda marcada como enviada.');
    }
}

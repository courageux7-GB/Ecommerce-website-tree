<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Services\Quote\QuoteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class QuoteController extends Controller
{
    public function __construct(
        private readonly QuoteService $quoteService,
    ) {}

    public function create(Request $request): View
    {
        $variants = ProductVariant::query()
            ->with('product')
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->orderBy('product_id')
            ->get();

        $preselectedVariantId = $request->integer('variant') ?: null;

        return view('front.quote', compact('variants', 'preselectedVariantId'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website_hp')) {
            return redirect()->route('quote.create')->with('success', 'Pedido de orçamento enviado.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:180'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'delivery_postal_code' => ['nullable', 'string', 'max:20'],
            'delivery_city' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:3000'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $items = [];
        if (! empty($validated['variant_id'])) {
            $items[] = [
                'variant_id' => (int) $validated['variant_id'],
                'quantity' => (int) ($validated['quantity'] ?? 1),
            ];
        }

        $quote = $this->quoteService->createQuote($validated, $items, Auth::id());

        try {
            $adminEmail = Setting::getValue('company_email', config('mail.from.address', 'infomariofelix@gmail.com'));
            Mail::raw(
                "Novo pedido de orçamento B2B ({$quote->reference}):\n\n"
                ."Nome: {$quote->customer_name}\n"
                ."Empresa: ".($quote->company_name ?: '—')."\n"
                ."E-mail: {$quote->email}\n"
                ."Telefone: ".($quote->phone ?: '—')."\n"
                ."Mensagem:\n{$quote->message}",
                fn ($m) => $m->to($adminEmail)->replyTo($quote->email, $quote->customer_name)->subject("Novo orçamento {$quote->reference} — Mário & Félix")
            );
        } catch (Throwable $e) {
            Log::error('Failed sending quote alert email', ['quote' => $quote->reference, 'error' => $e->getMessage()]);
        }

        return redirect()
            ->route('quote.create')
            ->with('success', "Pedido de orçamento {$quote->reference} registado com sucesso. Entraremos em contacto brevemente.");
    }
}

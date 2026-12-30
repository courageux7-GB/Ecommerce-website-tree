<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Quote::query()->with('items');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $quotes = $query->latest()->paginate(20)->withQueryString();
        $statuses = QuoteStatus::cases();

        return view('admin.quotes.index', compact('quotes', 'statuses'));
    }

    public function show(Quote $quote): View
    {
        $quote->load('items.variant');
        $statuses = QuoteStatus::cases();

        return view('admin.quotes.show', compact('quote', 'statuses'));
    }

    public function update(Request $request, Quote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
            'quoted_total' => ['nullable', 'numeric', 'min:0'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $newStatus = QuoteStatus::from($validated['status']);

        $quote->update([
            'status' => $newStatus,
            'quoted_total' => ($validated['quoted_total'] ?? null) !== null && $validated['quoted_total'] !== '' ? $validated['quoted_total'] : null,
            'admin_notes' => $validated['admin_notes'] ?? null,
            'replied_at' => $newStatus === QuoteStatus::Replied && ! $quote->replied_at ? now() : $quote->replied_at,
        ]);

        return back()->with('success', "Orçamento {$quote->reference} atualizado.");
    }
}

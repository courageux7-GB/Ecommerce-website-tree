<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::query()->pluck('value', 'key')->all();
        $pages = Page::orderBy('title')->get();
        $messages = ContactMessage::latest()->take(15)->get();
        $subscribersCount = NewsletterSubscriber::whereNull('unsubscribed_at')->count();
        $feedItemsCount = ProductVariant::where('is_active', true)->whereHas('product', fn ($q) => $q->where('is_active', true))->count();

        return view('admin.settings.index', compact('settings', 'pages', 'messages', 'subscribersCount', 'feedItemsCount'));
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = [
            'company_name',
            'company_address',
            'company_nipc',
            'company_email',
            'company_phone',
            'announcement_bar_text',
            'default_tax_rate',
            'bank_transfer_beneficiary',
            'bank_transfer_iban',
            'bank_transfer_bic',
            'bank_transfer_instructions',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) $request->input($key), 'group' => 'store', 'type' => 'string']
                );
            }
        }

        return back()->with('success', 'Parâmetros da loja guardados com sucesso.');
    }

    public function updatePage(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $page->update([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', "Página « {$page->title} » atualizada.");
    }
}

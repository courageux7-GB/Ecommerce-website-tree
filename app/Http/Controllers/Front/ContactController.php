<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('front.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website_hp')) {
            return back()->with('success', 'Mensagem enviada com sucesso.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::create(array_merge($validated, [
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]));

        return back()->with('success', 'A sua mensagem foi enviada com sucesso. Responderemos o mais brevemente possível.');
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($validated['email']))],
            [
                'token' => Str::random(48),
                'consented_at' => now(),
                'unsubscribed_at' => null,
                'ip_address' => $request->ip(),
            ]
        );

        return back()->with('success', 'Subscrição na newsletter confirmada com sucesso.');
    }

    public function unsubscribeNewsletter(string $token): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::query()->where('token', $token)->first();
        if ($subscriber) {
            $subscriber->update(['unsubscribed_at' => now()]);
        }

        return redirect()->route('home')->with('success', 'Subscrição cancelada com sucesso.');
    }
}

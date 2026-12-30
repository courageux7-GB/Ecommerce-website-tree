<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $conversations = ChatConversation::query()
            ->with(['messages' => fn ($q) => $q->latest('id')->limit(1)])
            ->orderByDesc('unread_for_agent')
            ->orderByDesc('last_message_at')
            ->get();

        $activeId = $request->integer('c') ?: $conversations->first()?->id;
        $activeConversation = $activeId
            ? ChatConversation::with('messages')->find($activeId)
            : null;

        if ($activeConversation && $activeConversation->unread_for_agent > 0) {
            $activeConversation->update(['unread_for_agent' => 0]);
        }

        return view('admin.chat.index', compact('conversations', 'activeConversation'));
    }

    public function messages(ChatConversation $conversation): JsonResponse
    {
        if ($conversation->unread_for_agent > 0) {
            $conversation->update(['unread_for_agent' => 0]);
        }

        $conversation->load('messages');

        return response()->json([
            'status' => $conversation->status,
            'messages' => $conversation->messages->map(fn ($m) => [
                'id' => $m->id,
                'sender_type' => $m->sender_type,
                'sender_name' => $m->sender_name,
                'body' => $m->body,
                'time' => $m->created_at->format('H:i'),
            ])->values(),
        ]);
    }

    public function reply(Request $request, ChatConversation $conversation): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $agent = Auth::user();

        $conversation->messages()->create([
            'sender_type' => 'agent',
            'user_id' => $agent->id,
            'sender_name' => $agent->name,
            'body' => trim($validated['body']),
        ]);

        $conversation->update([
            'assigned_to' => $conversation->assigned_to ?: $agent->id,
            'status' => 'open',
            'unread_for_agent' => 0,
            'unread_for_client' => $conversation->unread_for_client + 1,
            'last_message_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return $this->messages($conversation);
        }

        return redirect()->route('admin.chat.index', ['c' => $conversation->id]);
    }

    public function updateStatus(Request $request, ChatConversation $conversation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,closed'],
        ]);

        $conversation->update(['status' => $validated['status']]);

        return redirect()->route('admin.chat.index', ['c' => $conversation->id])
            ->with('success', $validated['status'] === 'closed' ? 'Conversa encerrada.' : 'Conversa reaberta.');
    }
}

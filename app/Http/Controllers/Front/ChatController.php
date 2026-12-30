<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    private const SESSION_KEY = 'mf_chat_token';

    public function state(Request $request): JsonResponse
    {
        $conversation = $this->resolveConversation();

        if (! $conversation) {
            return response()->json([
                'active' => false,
                'conversation' => null,
                'messages' => [],
            ]);
        }

        if ($request->boolean('mark_read') && $conversation->unread_for_client > 0) {
            $conversation->update(['unread_for_client' => 0]);
        }

        return response()->json([
            'active' => true,
            'conversation' => [
                'id' => $conversation->id,
                'status' => $conversation->status,
                'visitor_name' => $conversation->visitor_name,
                'unread_for_client' => $conversation->unread_for_client,
            ],
            'messages' => $conversation->messages->map(fn ($m) => [
                'id' => $m->id,
                'sender_type' => $m->sender_type,
                'sender_name' => $m->sender_name,
                'body' => $m->body,
                'time' => $m->created_at->format('H:i'),
            ])->values(),
        ]);
    }

    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_name' => ['required', 'string', 'max:150'],
            'visitor_email' => ['nullable', 'email', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
            'page_url' => ['nullable', 'string', 'max:500'],
        ]);

        $token = Str::random(48);
        Session::put(self::SESSION_KEY, $token);

        $conversation = ChatConversation::create([
            'token' => $token,
            'user_id' => Auth::id(),
            'visitor_name' => trim($validated['visitor_name']),
            'visitor_email' => $validated['visitor_email'] ?? Auth::user()?->email,
            'page_url' => $validated['page_url'] ?? $request->headers->get('referer'),
            'status' => 'open',
            'unread_for_agent' => 1,
            'unread_for_client' => 0,
            'last_message_at' => now(),
        ]);

        $conversation->messages()->create([
            'sender_type' => 'client',
            'user_id' => Auth::id(),
            'sender_name' => $conversation->visitor_name,
            'body' => trim($validated['body']),
        ]);

        return $this->state($request);
    }

    public function send(Request $request): JsonResponse
    {
        $conversation = $this->resolveConversation();
        if (! $conversation) {
            return response()->json(['message' => 'Conversa não encontrada.'], 404);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $conversation->messages()->create([
            'sender_type' => 'client',
            'user_id' => Auth::id(),
            'sender_name' => $conversation->visitor_name,
            'body' => trim($validated['body']),
        ]);

        $conversation->update([
            'status' => 'open',
            'unread_for_agent' => $conversation->unread_for_agent + 1,
            'last_message_at' => now(),
        ]);

        return $this->state($request);
    }

    private function resolveConversation(): ?ChatConversation
    {
        $token = Session::get(self::SESSION_KEY);
        if ($token) {
            $conv = ChatConversation::with('messages')->where('token', $token)->first();
            if ($conv) {
                return $conv;
            }
        }

        if (Auth::check()) {
            $conv = ChatConversation::with('messages')
                ->where('user_id', Auth::id())
                ->latest('last_message_at')
                ->first();
            if ($conv) {
                Session::put(self::SESSION_KEY, $conv->token);

                return $conv;
            }
        }

        return null;
    }
}

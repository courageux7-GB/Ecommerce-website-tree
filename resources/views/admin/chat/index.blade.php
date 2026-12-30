@extends('layouts.admin')

@section('title', 'Chat em Direto')
@section('heading', 'Chat em Direto — Apoio ao Cliente')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 min-h-[540px]">
        {{-- Left Column: Conversations List --}}
        <aside class="lg:col-span-4 bg-white border-2 border-[#0A0A0A] rounded-[8px] overflow-hidden flex flex-col">
            <div class="px-4 py-3 bg-[#0A0A0A] text-white font-display font-extrabold text-xs uppercase tracking-wider">
                Conversas ({{ $conversations->count() }})
            </div>
            <div class="divide-y divide-[#E5E5E5] overflow-y-auto max-h-[560px]">
                @forelse ($conversations as $conv)
                    @php
                        $isSelected = $activeConversation && $activeConversation->id === $conv->id;
                        $lastMsg = $conv->messages->first();
                    @endphp
                    <a
                        href="{{ route('admin.chat.index', ['c' => $conv->id]) }}"
                        class="block p-4 transition {{ $isSelected ? 'bg-[#F3F3F3] border-l-4 border-[#DC2626]' : 'hover:bg-[#F5F5F5]' }}"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-sm text-[#0A0A0A] truncate">{{ $conv->visitor_name }}</span>
                            @if ($conv->unread_for_agent > 0)
                                <span class="px-2 py-0.5 rounded-full bg-[#DC2626] text-white text-[11px] font-bold">
                                    {{ $conv->unread_for_agent }}
                                </span>
                            @else
                                <span class="text-[11px] text-[#525252]">{{ $conv->last_message_at?->format('H:i') }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-[#525252] truncate mt-1">{{ $lastMsg?->body ?? 'Sem mensagens' }}</p>
                        <span class="inline-block mt-1.5 text-[10px] font-bold uppercase px-1.5 py-0.5 rounded {{ $conv->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200 text-neutral-600' }}">
                            {{ $conv->status === 'open' ? 'Aberta' : 'Fechada' }}
                        </span>
                    </a>
                @empty
                    <div class="p-6 text-center text-sm text-[#525252]">
                        Nenhuma conversa iniciada ainda.
                    </div>
                @endforelse
            </div>
        </aside>

        {{-- Right Column: Live Thread --}}
        <section class="lg:col-span-8 bg-white border-2 border-[#0A0A0A] rounded-[8px] overflow-hidden flex flex-col">
            @if ($activeConversation)
                @php
                    $initialMessages = $activeConversation->messages->map(fn ($m) => [
                        'id' => $m->id,
                        'sender_type' => $m->sender_type,
                        'sender_name' => $m->sender_name,
                        'body' => $m->body,
                        'time' => $m->created_at->format('H:i'),
                    ])->values();
                @endphp
                <div
                    class="flex flex-col flex-1"
                    x-data="{
                        messages: @js($initialMessages),
                        replyText: '',
                        sending: false,
                        init() {
                            this.$nextTick(() => this.scrollBottom());
                            setInterval(() => this.poll(), 3000);
                        },
                        async poll() {
                            try {
                                const res = await fetch('{{ route('admin.chat.messages', $activeConversation) }}', { headers: { 'Accept': 'application/json' } });
                                if (!res.ok) return;
                                const data = await res.json();
                                this.messages = data.messages || [];
                                this.$nextTick(() => this.scrollBottom());
                            } catch (e) {}
                        },
                        async sendReply() {
                            if (!this.replyText.trim() || this.sending) return;
                            this.sending = true;
                            try {
                                const res = await fetch('{{ route('admin.chat.reply', $activeConversation) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({ body: this.replyText })
                                });
                                if (res.ok) {
                                    const data = await res.json();
                                    this.messages = data.messages || [];
                                    this.replyText = '';
                                    this.$nextTick(() => this.scrollBottom());
                                }
                            } finally {
                                this.sending = false;
                            }
                        },
                        scrollBottom() {
                            const box = this.$refs.agentBox;
                            if (box) box.scrollTop = box.scrollHeight;
                        }
                    }"
                >
                    {{-- Conversation Header --}}
                    <div class="px-5 py-3.5 bg-[#F3F3F3] border-b border-[#D4D4D4] flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display font-black text-base text-[#0A0A0A]">{{ $activeConversation->visitor_name }}</h2>
                            <p class="text-xs text-[#525252]">
                                {{ $activeConversation->visitor_email ?: 'Visitante sem e-mail' }}
                                @if ($activeConversation->page_url)
                                    · Página: <span class="font-mono">{{ $activeConversation->page_url }}</span>
                                @endif
                            </p>
                        </div>

                        @can('contact.manage')
                            <form action="{{ route('admin.chat.status', $activeConversation) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $activeConversation->status === 'open' ? 'closed' : 'open' }}">
                                <button type="submit" class="px-3 py-1.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded cursor-pointer">
                                    {{ $activeConversation->status === 'open' ? 'Encerrar conversa' : 'Reabrir conversa' }}
                                </button>
                            </form>
                        @endcan
                    </div>

                    {{-- Messages Box --}}
                    <div x-ref="agentBox" class="flex-1 p-5 space-y-3 overflow-y-auto max-h-[420px] bg-[#F5F5F5]">
                        <template x-for="m in messages" :key="m.id">
                            <div :class="m.sender_type === 'agent' ? 'flex justify-end' : 'flex justify-start'">
                                <div
                                    :class="m.sender_type === 'agent' ? 'bg-[#0A0A0A] text-white' : 'bg-white text-[#0A0A0A] border border-[#D4D4D4]'"
                                    class="max-w-[75%] px-3.5 py-2.5 rounded-[8px] text-sm leading-relaxed"
                                >
                                    <p class="text-[11px] font-bold opacity-75 mb-0.5" x-text="m.sender_name + ' · ' + m.time"></p>
                                    <p class="whitespace-pre-line" x-text="m.body"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Reply Form --}}
                    @can('contact.manage')
                        <form @submit.prevent="sendReply" class="p-4 bg-white border-t border-[#E5E5E5] flex items-center gap-3">
                            <input
                                type="text"
                                x-model="replyText"
                                placeholder="Responder ao cliente em direto..."
                                class="flex-1 h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]"
                            >
                            <button type="submit" :disabled="sending" class="h-11 px-6 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-extrabold text-xs uppercase rounded-[6px] cursor-pointer">
                                Enviar resposta
                            </button>
                        </form>
                    @endcan
                </div>
            @else
                <div class="flex-1 flex items-center justify-center p-10 text-sm text-[#525252]">
                    Selecione uma conversa à esquerda para responder em direto.
                </div>
            @endif
        </section>
    </div>
@endsection

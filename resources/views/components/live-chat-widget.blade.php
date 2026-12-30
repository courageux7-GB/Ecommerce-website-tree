{{-- Floating Live Chat Widget (pt-PT, Alpine.js + 3s polling) --}}
<div
    x-data="{
        open: false,
        active: false,
        loading: false,
        unread: 0,
        visitorName: @js(Auth::user()?->name ?? ''),
        visitorEmail: @js(Auth::user()?->email ?? ''),
        firstMessage: '',
        replyText: '',
        messages: [],
        timer: null,
        init() {
            this.fetchState(false);
            this.timer = setInterval(() => this.fetchState(this.open), 3500);
        },
        async fetchState(markRead = false) {
            try {
                const res = await fetch('{{ route('chat.state') }}' + (markRead ? '?mark_read=1' : ''), {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                this.active = data.active;
                this.messages = data.messages || [];
                this.unread = data.conversation ? (data.conversation.unread_for_client || 0) : 0;
                if (this.open) this.$nextTick(() => this.scrollBottom());
            } catch (e) {}
        },
        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.unread = 0;
                this.fetchState(true);
            }
        },
        async startChat() {
            if (!this.visitorName.trim() || !this.firstMessage.trim() || this.loading) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('chat.start') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        visitor_name: this.visitorName,
                        visitor_email: this.visitorEmail || null,
                        body: this.firstMessage,
                        page_url: window.location.href
                    })
                });
                if (res.ok) {
                    const data = await res.json();
                    this.active = data.active;
                    this.messages = data.messages || [];
                    this.firstMessage = '';
                    this.$nextTick(() => this.scrollBottom());
                }
            } finally {
                this.loading = false;
            }
        },
        async sendMessage() {
            if (!this.replyText.trim() || this.loading) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('chat.send') }}', {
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
                this.loading = false;
            }
        },
        scrollBottom() {
            const box = this.$refs.msgBox;
            if (box) box.scrollTop = box.scrollHeight;
        }
    }"
    class="fixed bottom-5 right-5 z-50"
>
    {{-- Chat Window --}}
    <div
        x-show="open"
        x-cloak
        class="mb-3 w-[340px] sm:w-[370px] bg-white border-2 border-[#0A0A0A] rounded-[8px] shadow-2xl overflow-hidden flex flex-col"
    >
        {{-- Header --}}
        <div class="bg-[#0A0A0A] text-white px-4 py-3 flex items-center justify-between">
            <div>
                <p class="font-display font-black text-sm leading-tight">Apoio ao Cliente</p>
                <p class="text-[11px] text-[#A3A3A3] flex items-center gap-1.5 mt-0.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
                    <span>Mário &amp; Félix · Em direto</span>
                </p>
            </div>
            <button type="button" @click="open = false" class="p-1 text-white/70 hover:text-white cursor-pointer" aria-label="Fechar chat">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Start Conversation Form --}}
        <template x-if="!active">
            <form @submit.prevent="startChat" class="p-4 space-y-3 bg-white">
                <p class="text-xs text-[#525252] leading-relaxed">
                    Precisa de ajuda para escolher a sua lenha, pellets ou salamandra? Fale diretamente com um dos nossos agentes.
                </p>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[#0A0A0A] mb-1">O seu nome *</label>
                    <input type="text" x-model="visitorName" required placeholder="Ex.: João Silva" class="w-full h-9 px-3 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[#0A0A0A] mb-1">E-mail (opcional)</label>
                    <input type="email" x-model="visitorEmail" placeholder="email@exemplo.pt" class="w-full h-9 px-3 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[#0A0A0A] mb-1">Como podemos ajudar? *</label>
                    <textarea x-model="firstMessage" rows="3" required placeholder="Escreva a sua dúvida..." class="w-full p-2.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]"></textarea>
                </div>
                <button type="submit" :disabled="loading" class="w-full py-2.5 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-extrabold text-xs uppercase rounded-[6px] transition cursor-pointer">
                    <span x-text="loading ? 'A enviar...' : 'Iniciar conversa'"></span>
                </button>
            </form>
        </template>

        {{-- Active Conversation Messages --}}
        <template x-if="active">
            <div class="flex flex-col">
                <div x-ref="msgBox" class="h-72 overflow-y-auto p-3.5 space-y-2.5 bg-[#F5F5F5]">
                    <template x-for="m in messages" :key="m.id">
                        <div :class="m.sender_type === 'client' ? 'flex justify-end' : 'flex justify-start'">
                            <div
                                :class="m.sender_type === 'client' ? 'bg-[#0A0A0A] text-white' : 'bg-white text-[#0A0A0A] border border-[#D4D4D4]'"
                                class="max-w-[82%] px-3 py-2 rounded-[8px] text-xs leading-relaxed shadow-xs"
                            >
                                <p class="font-bold text-[10px] opacity-75 mb-0.5" x-text="m.sender_name + ' · ' + m.time"></p>
                                <p class="whitespace-pre-line" x-text="m.body"></p>
                            </div>
                        </div>
                    </template>
                </div>

                <form @submit.prevent="sendMessage" class="p-2.5 bg-white border-t border-[#E5E5E5] flex items-center gap-2">
                    <input
                        type="text"
                        x-model="replyText"
                        placeholder="Escreva a sua mensagem..."
                        class="flex-1 h-9 px-3 text-xs border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]"
                    >
                    <button type="submit" :disabled="loading" class="h-9 px-3.5 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-extrabold text-xs uppercase rounded-[6px] cursor-pointer">
                        Enviar
                    </button>
                </form>
            </div>
        </template>
    </div>

    {{-- Floating Trigger Button --}}
    <button
        type="button"
        @click="toggle()"
        class="ml-auto flex items-center gap-2.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white border-2 border-[#0A0A0A] px-4 py-3 rounded-full shadow-lg transition cursor-pointer relative"
    >
        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <span class="font-display font-extrabold text-xs uppercase tracking-wide">Chat · Apoio</span>
        <span
            x-show="unread > 0"
            x-text="unread"
            class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-[#DC2626] text-white text-[11px] font-bold flex items-center justify-center border border-white"
        ></span>
    </button>
</div>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="taUazeKEitm_HIbJj5IdIq5-X-ePjqJbqe-ZCjYXeuM" />
    <meta name="theme-color" content="#DC2626">
    <title>@yield('title', 'Mário & Félix — Madeira e Vigas | Lenha, Briquetes, Pellets e Salamandras')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/mario-felix-icon.png') }}">
    <meta name="description" content="@yield('meta_description', 'Lenha, briquetes, pellets e salamandras entregues em palete em todo o Portugal continental.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;700;800;900&family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-white text-[#0A0A0A] font-sans antialiased flex flex-col min-h-screen" x-data="{ mobileMenuOpen: false, mobileSearchOpen: false }">

    {{-- Top Announcement Bar (#DC2626) --}}
    <div class="bg-[#DC2626] text-white border-b border-[#0A0A0A]/10">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 h-10 flex items-center justify-between text-xs sm:text-sm font-semibold">
            <a href="{{ $storeSettings['announcement_bar_url'] ?? route('collections.show', 'all') }}" class="flex items-center gap-2 hover:underline">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                <span>{{ $storeSettings['announcement_bar_text'] ?? 'Entrega em palete em Portugal continental' }}</span>
            </a>
            <a href="#newsletter-footer" class="hidden sm:inline-flex items-center bg-[#0A0A0A] hover:bg-neutral-800 text-white text-xs font-bold px-3 py-1 rounded transition">
                Newsletter
            </a>
        </div>
    </div>

    {{-- Main Sticky Header (#0A0A0A) --}}
    <header class="sticky top-0 z-40 bg-[#0A0A0A] text-white shadow-sm">
        <div class="max-w-[1320px] mx-auto px-3 sm:px-6 py-2.5 sm:py-3.5 flex items-center justify-between gap-2 sm:gap-4">
            {{-- Left: Mobile Hamburger + Brand Logo --}}
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen; mobileSearchOpen = false" class="lg:hidden p-1.5 -ml-1 text-white hover:text-[#DC2626] shrink-0" aria-label="Abrir menu">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 shrink-0 group min-w-0">
                    <span class="bg-white rounded-[6px] p-1 flex items-center justify-center shadow-sm shrink-0">
                        <img src="{{ asset('images/brand/mario-felix-icon.png') }}" alt="Mário &amp; Félix" class="h-7 w-7 sm:h-9 sm:w-9 object-contain">
                    </span>
                    <span class="leading-tight truncate">
                        <span class="block font-display font-black text-white text-base sm:text-lg tracking-tight group-hover:text-[#DC2626] transition">Mário &amp; Félix</span>
                        <span class="block text-[9px] sm:text-[10px] font-bold tracking-[0.14em] sm:tracking-[0.18em] text-[#E5E5E5] uppercase">Madeira e Vigas</span>
                    </span>
                </a>
            </div>

            {{-- Desktop Search Bar --}}
            <form action="{{ route('search') }}" method="GET" class="hidden md:flex flex-1 max-w-xl mx-4">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Pesquisar..."
                    class="w-full h-10 px-4 bg-white text-[#0A0A0A] text-sm rounded-l-[4px] border-0 focus:outline-none focus:ring-2 focus:ring-[#DC2626]"
                >
                <button type="submit" class="h-10 px-5 bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-bold rounded-r-[4px] transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <span>Pesquisar</span>
                </button>
            </form>

            {{-- Mobile Search Icon + Account & Cart Actions --}}
            <div class="flex items-center gap-3.5 sm:gap-6 shrink-0">
                <button type="button" @click="mobileSearchOpen = !mobileSearchOpen; mobileMenuOpen = false" class="md:hidden p-1 text-white hover:text-[#DC2626] transition" aria-label="Pesquisar">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                </button>

                @auth
                    <a href="{{ route('account.index') }}" class="flex items-center gap-2 text-xs sm:text-sm text-[#E5E5E5] hover:text-[#DC2626] transition" aria-label="Minha conta">
                        <svg class="w-6 h-6 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 14.5-4 16 0"/></svg>
                        <span class="hidden sm:inline font-medium">Minha conta</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 text-xs sm:text-sm text-[#E5E5E5] hover:text-[#DC2626] transition" aria-label="Entrar / Criar conta">
                        <svg class="w-6 h-6 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 14.5-4 16 0"/></svg>
                        <span class="hidden sm:inline font-medium">Entrar / Criar conta</span>
                    </a>
                @endauth

                <a href="{{ route('cart.index') }}" class="flex items-center gap-2 text-sm font-semibold text-white hover:text-[#DC2626] transition pr-1 sm:pr-0" aria-label="Carrinho">
                    <span class="relative inline-flex">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.4 12.2a1 1 0 0 0 1 .8h9.7a1 1 0 0 0 1-.8L21 7H6"/></svg>
                        <span class="absolute -top-2 -right-2.5 min-w-[20px] h-5 px-1 rounded-full bg-[#DC2626] text-white text-[11px] font-bold flex items-center justify-center">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </span>
                    <span class="hidden sm:inline">Carrinho</span>
                </a>
            </div>
        </div>

        {{-- Desktop Horizontal Navigation --}}
        <nav class="hidden lg:block border-t border-white/10 bg-[#0A0A0A]">
            <div class="max-w-[1320px] mx-auto px-6 flex items-center gap-7 h-11 text-sm font-medium">
                @foreach ($headerMenu?->items ?? [] as $item)
                    @if ($item->children->isNotEmpty())
                        <div class="relative group h-full flex items-center">
                            <a href="{{ $item->url }}" class="flex items-center gap-1 text-[#E5E5E5] hover:text-[#DC2626] transition">
                                <span>{{ $item->label }}</span>
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                            </a>
                            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition absolute left-0 top-full w-56 bg-white text-[#0A0A0A] border-2 border-[#0A0A0A] rounded-[6px] shadow-lg py-1.5 z-50">
                                @foreach ($item->children as $child)
                                    <a href="{{ $child->url }}" class="block px-4 py-2 text-sm font-medium hover:bg-[#F3F3F3] hover:text-[#DC2626]">
                                        {{ $child->label }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $item->url }}" class="text-[#E5E5E5] hover:text-[#DC2626] transition">
                            {{ $item->label }}
                        </a>
                    @endif
                @endforeach
            </div>
        </nav>

        {{-- Mobile Collapsible Search Bar --}}
        <div x-show="mobileSearchOpen" x-cloak class="md:hidden bg-[#141414] border-t border-white/10 px-3 py-3">
            <form action="{{ route('search') }}" method="GET" class="flex">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar produtos..." class="w-full h-10 px-3 bg-white text-[#0A0A0A] text-sm rounded-l-[4px] focus:outline-none">
                <button type="submit" class="h-10 px-4 bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-bold rounded-r-[4px]">OK</button>
            </form>
        </div>

        {{-- Mobile Search & Drawer --}}
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden bg-[#141414] border-t border-white/10 px-4 py-4 space-y-3">
            <form action="{{ route('search') }}" method="GET" class="flex">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar..." class="w-full h-10 px-3 bg-white text-[#0A0A0A] text-sm rounded-l">
                <button type="submit" class="h-10 px-4 bg-[#DC2626] text-white text-sm font-bold rounded-r">OK</button>
            </form>
            <div class="flex flex-col space-y-2 text-sm font-medium">
                @foreach ($headerMenu?->items ?? [] as $item)
                    <a href="{{ $item->url }}" class="py-1.5 text-[#E5E5E5] hover:text-[#DC2626]">{{ $item->label }}</a>
                    @foreach ($item->children as $child)
                        <a href="{{ $child->url }}" class="py-1 pl-4 text-xs text-[#A3A3A3] hover:text-[#DC2626]">{{ $child->label }}</a>
                    @endforeach
                @endforeach
            </div>
        </div>
    </header>

    {{-- Flash Notifications --}}
    @if (session('success'))
        <div class="bg-[#0A0A0A] text-[#DC2626] text-sm font-semibold">
            <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-2.5 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-700 text-white text-sm font-medium">
            <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-2.5">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer Yellow Trust Bar (.lr-trust #DC2626) --}}
    <section class="bg-[#DC2626] text-white border-t-2 border-[#0A0A0A] mt-16">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                <div>
                    <p class="font-display font-extrabold text-sm uppercase tracking-tight">Entrega em palete</p>
                    <p class="text-xs text-white/85 mt-0.5">30,99 € por encomenda · Portugal continental</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                <div>
                    <p class="font-display font-extrabold text-sm uppercase tracking-tight">Devolução em 14 dias</p>
                    <p class="text-xs text-white/85 mt-0.5">Reembolso total em 14 dias</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <div>
                    <p class="font-display font-extrabold text-sm uppercase tracking-tight">Apoio ao cliente</p>
                    <p class="text-xs text-white/85 mt-0.5">Esclarecemos as suas dúvidas</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <div>
                    <p class="font-display font-extrabold text-sm uppercase tracking-tight">Pagamento seguro</p>
                    <p class="text-xs text-white/85 mt-0.5">Dados protegidos e encriptados</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Dark Footer (.lr #0A0A0A) --}}
    <footer id="newsletter-footer" class="bg-[#0A0A0A] text-[#A3A3A3]">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            {{-- Col 1: Brand & Legal Entity --}}
            <div>
                <div class="inline-block bg-white rounded-[6px] p-2.5 mb-4">
                    <img src="{{ asset('images/brand/mario-felix-logo.png') }}" alt="Mário &amp; Félix — Madeira e Vigas" class="h-16 w-auto object-contain">
                </div>
                <p class="text-sm leading-relaxed mb-4">
                    Lenha, briquetes, pellets e salamandras entregues em palete em todo o Portugal continental. Comércio de madeiras em Palmela, Setúbal (CAE 46731).
                </p>
                <p class="text-xs text-[#737373] leading-relaxed">
                    {{ $storeSettings['company_name'] ?? 'Mário & Félix – Comércio de Madeiras, Lda.' }}<br>
                    {{ $storeSettings['company_address'] ?? 'Rua Manuel Simões, nº 3, Brejos do Assa, 2950-057 Palmela, Setúbal, Portugal' }}<br>
                    NIPC: {{ $storeSettings['company_nipc'] ?? '509697232' }}<br>
                    Telefone: <a href="tel:+351912254582" class="hover:text-white">{{ $storeSettings['company_phone'] ?? '+351 912 254 582' }}</a><br>
                    E-mail: <a href="mailto:{{ $storeSettings['company_email'] ?? 'infomariofelix@gmail.com' }}" class="hover:text-white">{{ $storeSettings['company_email'] ?? 'infomariofelix@gmail.com' }}</a>
                </p>
            </div>

            {{-- Col 2: Loja --}}
            <div>
                <p class="font-display font-extrabold text-sm uppercase text-white tracking-wider mb-4">Loja</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('collections.show', 'lenha') }}" class="hover:text-[#DC2626] transition">Lenha</a></li>
                    <li><a href="{{ route('collections.show', 'briquetes') }}" class="hover:text-[#DC2626] transition">Briquetes</a></li>
                    <li><a href="{{ route('collections.show', 'pellets') }}" class="hover:text-[#DC2626] transition">Pellets</a></li>
                    <li><a href="{{ route('collections.show', 'salamandras') }}" class="hover:text-[#DC2626] transition">Salamandras</a></li>
                    <li><a href="{{ route('collections.show', 'caldeiras-a-pellets') }}" class="hover:text-[#DC2626] transition">Caldeiras</a></li>
                    <li><a href="{{ route('collections.show', 'acessorios') }}" class="hover:text-[#DC2626] transition">Acessórios</a></li>
                </ul>
            </div>

            {{-- Col 3: Informação --}}
            <div>
                <p class="font-display font-extrabold text-sm uppercase text-white tracking-wider mb-4">Informação</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('pages.show', 'termos-e-condicoes') }}" class="hover:text-[#DC2626] transition">Termos e Condições</a></li>
                    <li><a href="{{ route('pages.show', 'politica-de-privacidade') }}" class="hover:text-[#DC2626] transition">Política de Privacidade</a></li>
                    <li><a href="{{ route('pages.show', 'devolucoes-e-reembolsos') }}" class="hover:text-[#DC2626] transition">Devoluções e Reembolsos</a></li>
                    <li><a href="{{ route('pages.show', 'politica-de-envio') }}" class="hover:text-[#DC2626] transition">Política de Envio</a></li>
                    <li><a href="{{ route('pages.show', 'aviso-legal') }}" class="hover:text-[#DC2626] transition">Aviso Legal</a></li>
                    <li><a href="{{ route('contact.show') }}" class="hover:text-[#DC2626] transition">Contacto</a></li>
                    <li><a href="{{ route('quote.create') }}" class="hover:text-[#DC2626] transition">Pedir orçamento (Profissionais)</a></li>
                    <li><a href="https://www.livroreclamacoes.pt" target="_blank" rel="noopener noreferrer" class="hover:text-[#DC2626] transition">Livro de Reclamações</a></li>
                    <li><a href="{{ route('search') }}" class="hover:text-[#DC2626] transition">Pesquisa</a></li>
                </ul>
            </div>

            {{-- Col 4: Newsletter --}}
            <div>
                <p class="font-display font-extrabold text-sm uppercase text-white tracking-wider mb-4">Novidades e promoções</p>
                <p class="text-sm mb-4">Receba as nossas ofertas de inverno e novidades em primeira mão.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2.5">
                    @csrf
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="O seu e-mail"
                        class="w-full h-11 px-3.5 rounded-[4px] bg-[#1e1e1e] border border-white/15 text-white text-sm placeholder-[#737373] focus:outline-none focus:border-[#DC2626]"
                    >
                    <button type="submit" class="w-full h-11 bg-[#DC2626] hover:bg-[#DC2626] text-white hover:text-white font-display font-extrabold text-sm uppercase rounded-[4px] transition cursor-pointer">
                        Subscrever
                    </button>
                </form>
            </div>
        </div>
    </footer>

    <x-live-chat-widget />

</body>
</html>

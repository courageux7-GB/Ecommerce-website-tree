<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Back-office') — Mário &amp; Félix</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/mario-felix-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F3F3F3] text-[#0A0A0A] font-sans antialiased min-h-screen flex" x-data="{ adminMenuOpen: false }">
    @php
        $nav = [
            ['route' => 'admin.dashboard', 'label' => 'Painel', 'perm' => 'dashboard.view'],
            ['route' => 'admin.products.index', 'label' => 'Produtos & Stocks', 'perm' => 'products.view'],
            ['route' => 'admin.orders.index', 'label' => 'Encomendas & Pagamentos', 'perm' => 'orders.view'],
            ['route' => 'admin.quotes.index', 'label' => 'Orçamentos B2B', 'perm' => 'quotes.view'],
            ['route' => 'admin.chat.index', 'label' => 'Chat em Direto', 'perm' => 'contact.view'],
            ['route' => 'admin.messages.index', 'label' => 'Apoio ao Cliente', 'perm' => 'contact.view'],
            ['route' => 'admin.shipping.index', 'label' => 'Envios & Tarifas', 'perm' => 'shipping.view'],
            ['route' => 'admin.settings.index', 'label' => 'Definições, Páginas & GMC', 'perm' => 'settings.manage'],
        ];
    @endphp

    {{-- Left Sidebar (#0A0A0A) --}}
    <aside class="w-64 bg-[#0A0A0A] text-white shrink-0 hidden md:flex flex-col justify-between">
        <div>
            <div class="p-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="inline-block bg-white rounded-[6px] p-2">
                    <img src="{{ asset('images/brand/mario-felix-logo.png') }}" alt="Mário &amp; Félix" class="h-12 w-auto object-contain">
                </a>
                <p class="text-[11px] uppercase tracking-widest text-[#DC2626] font-bold mt-2">Back-office</p>
            </div>

            <nav class="p-3 space-y-1 text-sm font-medium">
                @foreach ($nav as $item)
                    @can($item['perm'])
                        @php $active = request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="block px-3.5 py-2.5 rounded-[6px] transition {{ $active ? 'bg-[#DC2626] text-white font-extrabold' : 'text-[#E5E5E5] hover:bg-white/10' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endcan
                @endforeach
            </nav>
        </div>

        <div class="p-4 border-t border-white/10 space-y-2 text-xs">
            <a href="{{ route('feeds.google-merchant') }}" target="_blank" class="block px-3 py-2 rounded bg-white/10 hover:bg-white/20 text-[#DC2626] font-semibold">
                Fluxo Google Merchant XML
            </a>
            <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2 rounded bg-white/5 hover:bg-white/15 text-white">
                Ver loja pública
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded text-[#A3A3A3] hover:text-white cursor-pointer">
                    Terminar sessão ({{ Auth::user()->name }})
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-[#E5E5E5] px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="adminMenuOpen = !adminMenuOpen" class="md:hidden p-2 -ml-2 text-[#0A0A0A] hover:text-[#DC2626]" aria-label="Menu">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>
                <h1 class="font-display font-black text-lg sm:text-xl text-[#0A0A0A] truncate">@yield('heading', 'Painel')</h1>
            </div>
            <div class="flex items-center gap-3 text-xs shrink-0">
                <span class="px-2.5 py-1 bg-[#F3F3F3] border border-[#D4D4D4] rounded font-semibold">
                    {{ Auth::user()->getRoleNames()->implode(', ') }}
                </span>
            </div>
        </header>

        {{-- Mobile Admin Navigation Drawer --}}
        <div x-show="adminMenuOpen" x-cloak class="md:hidden bg-[#0A0A0A] text-white px-4 py-4 space-y-1 border-b border-white/10">
            @foreach ($nav as $item)
                @can($item['perm'])
                    @php $active = request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="block px-3.5 py-2.5 rounded-[6px] text-sm {{ $active ? 'bg-[#DC2626] text-white font-extrabold' : 'text-[#E5E5E5] hover:bg-white/10' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endcan
            @endforeach
            <div class="pt-3 mt-2 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs">
                <a href="{{ route('home') }}" target="_blank" class="text-[#E5E5E5] underline">Ver loja pública</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[#DC2626] font-bold cursor-pointer">Terminar sessão</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mx-4 sm:mx-6 mt-4 px-4 py-3 bg-emerald-800 text-white text-sm font-semibold rounded-[6px] flex items-center gap-2.5">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-6 mt-4 px-4 py-3 bg-red-700 text-white text-sm rounded-[6px]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <main class="p-6 flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>

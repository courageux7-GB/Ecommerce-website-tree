@extends('layouts.front')

@php use App\Support\Format; @endphp

@section('title', 'Minha conta — Mário & Félix')

@section('content')
    <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-10 space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b-2 border-[#0A0A0A]">
            <div>
                <h1 class="font-display font-black text-3xl text-[#0A0A0A]">Olá, {{ $user->name }}</h1>
                <p class="text-sm text-[#525252]">{{ $user->email }}</p>
            </div>
            <div class="flex items-center gap-3">
                @if ($user->hasAnyRole(['super_admin', 'admin', 'catalog_manager', 'order_manager', 'sales_manager', 'content_manager', 'customer_support']))
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 bg-[#DC2626] border-2 border-[#0A0A0A] font-display font-extrabold text-xs uppercase rounded-[6px]">
                        Back-office
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase rounded-[6px] transition cursor-pointer">
                        Terminar sessão
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Orders & Quotes --}}
            <div class="lg:col-span-8 space-y-8">
                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6">
                    <h2 class="font-display font-black text-xl text-[#0A0A0A] mb-4">As minhas encomendas</h2>
                    @if ($orders->isEmpty())
                        <p class="text-sm text-[#525252]">Ainda não efetuou nenhuma encomenda.</p>
                    @else
                        <div class="divide-y divide-[#E5E5E5]">
                            @foreach ($orders as $order)
                                <div class="py-3.5 flex flex-wrap items-center justify-between gap-4 text-sm">
                                    <div>
                                        <p class="font-mono font-bold text-[#0A0A0A]">{{ $order->reference }}</p>
                                        <p class="text-xs text-[#525252]">{{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->status->label() }}</p>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="font-display font-black text-base">{{ Format::eur($order->total) }}</span>
                                        <a href="{{ route('account.orders.show', $order) }}" class="text-xs font-bold text-[#DC2626] hover:underline">Ver detalhes</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6">
                    <h2 class="font-display font-black text-xl text-[#0A0A0A] mb-4">Os meus pedidos de orçamento</h2>
                    @if ($quotes->isEmpty())
                        <p class="text-sm text-[#525252]">Nenhum pedido de orçamento registado.</p>
                    @else
                        <div class="divide-y divide-[#E5E5E5]">
                            @foreach ($quotes as $quote)
                                <div class="py-3 flex justify-between text-sm">
                                    <div>
                                        <p class="font-mono font-bold text-[#0A0A0A]">{{ $quote->reference }}</p>
                                        <p class="text-xs text-[#525252]">{{ $quote->created_at->format('d/m/Y') }} · {{ $quote->status->label() }}</p>
                                    </div>
                                    @if ($quote->quoted_total)
                                        <span class="font-display font-black">{{ Format::eur($quote->quoted_total) }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            {{-- Profile --}}
            <aside class="lg:col-span-4 space-y-6">
                <form action="{{ route('account.profile.update') }}" method="POST" class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-3">
                    @csrf
                    @method('PUT')
                    <h2 class="font-display font-black text-lg text-[#0A0A0A]">Perfil</h2>
                    <div>
                        <label class="block text-xs font-bold uppercase mb-1">Nome</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase mb-1">Telefone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase mb-1">Empresa</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="w-full h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase mb-1">NIF</label>
                        <input type="text" name="nif" value="{{ old('nif', $user->nif) }}" class="w-full h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase rounded-[6px] transition cursor-pointer">
                        Guardar perfil
                    </button>
                </form>
            </aside>
        </div>
    </div>
@endsection

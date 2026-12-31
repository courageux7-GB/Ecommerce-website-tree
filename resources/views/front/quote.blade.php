@extends('layouts.front')

@section('title', 'Pedir orçamento (Profissionais) — Mário & Félix')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <span class="inline-block bg-[#DC2626] text-white font-display font-black text-xs uppercase px-3 py-1 rounded-[4px] mb-3">
            Profissionais &amp; Grandes Volumes
        </span>
        <h1 class="font-display font-black text-3xl sm:text-4xl text-[#0A0A0A] mb-2">Pedir orçamento</h1>
        <p class="text-sm text-[#525252] mb-8">
            Várias paletes, restaurante, padaria ou revenda? Preencha o formulário abaixo e responderemos com uma proposta adaptada ao seu volume e destino.
        </p>

        <form action="{{ route('quote.store') }}" method="POST" class="bg-white border-2 border-[#0A0A0A] rounded-[10px] p-6 sm:p-8 space-y-5">
            @csrf
            <input type="text" name="website_hp" class="hidden" tabindex="-1" autocomplete="off">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Nome completo *</label>
                    <input type="text" name="customer_name" required value="{{ old('customer_name', Auth::user()?->name) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Empresa (opcional)</label>
                    <input type="text" name="company_name" value="{{ old('company_name', Auth::user()?->company_name) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">E-mail *</label>
                    <input type="email" name="email" required value="{{ old('email', Auth::user()?->email) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Telefone</label>
                    <input type="text" name="phone" value="{{ old('phone', Auth::user()?->phone) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">NIF (opcional)</label>
                    <input type="text" name="nif" value="{{ old('nif', Auth::user()?->nif) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Produto / Variante (opcional)</label>
                    <select name="variant_id" class="w-full h-11 px-3 text-sm border border-[#D4D4D4] rounded-[6px] bg-white">
                        <option value="">Selecionar um produto...</option>
                        @foreach ($variants as $v)
                            <option value="{{ $v->id }}" @selected(old('variant_id', $preselectedVariantId) == $v->id)>
                                {{ $v->product?->name }} — {{ $v->label }} ({{ $v->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Quantidade</label>
                    <input type="number" name="quantity" min="1" max="500" value="{{ old('quantity', 3) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Código postal de entrega</label>
                    <input type="text" name="delivery_postal_code" placeholder="2950-057" value="{{ old('delivery_postal_code') }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Cidade</label>
                    <input type="text" name="delivery_city" value="{{ old('delivery_city') }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Detalhes do pedido *</label>
                <textarea name="message" rows="4" required placeholder="Indique as quantidades pretendidas, condições de acesso para camião ou qualquer outra observação..." class="w-full p-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="w-full py-4 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-black text-base uppercase rounded-[6px] transition cursor-pointer">
                Enviar pedido de orçamento
            </button>
        </form>
    </div>
@endsection

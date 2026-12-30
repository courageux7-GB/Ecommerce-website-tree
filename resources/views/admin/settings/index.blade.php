@extends('layouts.admin')

@section('title', 'Definições, Páginas & GMC')
@section('heading', 'Definições da Loja, Páginas Legais & Google Merchant Center')

@section('content')
    <div class="space-y-8 max-w-5xl">
        {{-- Google Merchant Center Readiness Panel --}}
        <section class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[6px] p-6 space-y-3">
            <h2 class="font-display font-black text-lg text-[#0A0A0A] uppercase">Google Merchant Center — Fluxo XML &amp; SEO</h2>
            <p class="text-sm text-[#0A0A0A]">
                <strong>{{ $feedItemsCount }}</strong> variantes ativas prontas para sincronização automática no Google Merchant Center (`pt-PT` / `EUR`).
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="bg-white border border-[#0A0A0A] rounded p-3">
                    <p class="font-bold uppercase text-[#525252]">URL do Fluxo XML (RSS 2.0)</p>
                    <a href="{{ route('feeds.google-merchant') }}" target="_blank" class="font-mono font-bold text-[#DC2626] break-all hover:underline">
                        {{ route('feeds.google-merchant') }}
                    </a>
                </div>
                <div class="bg-white border border-[#0A0A0A] rounded p-3">
                    <p class="font-bold uppercase text-[#525252]">Sitemap XML</p>
                    <a href="{{ route('sitemap') }}" target="_blank" class="font-mono font-bold text-[#DC2626] break-all hover:underline">
                        {{ route('sitemap') }}
                    </a>
                </div>
            </div>
        </section>

        {{-- Store & Bank Transfer Settings --}}
        <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-5">
            @csrf
            @method('PUT')
            <h2 class="font-display font-black text-lg">Empresa, Fiscalidade &amp; Transferência Bancária</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Nome da empresa</label>
                    <input type="text" name="company_name" value="{{ $settings['company_name'] ?? '' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">NIPC</label>
                    <input type="text" name="company_nipc" value="{{ $settings['company_nipc'] ?? '' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase mb-1">Morada</label>
                    <input type="text" name="company_address" value="{{ $settings['company_address'] ?? '' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">E-mail de contacto (obrigatório GMC)</label>
                    <input type="email" name="company_email" value="{{ $settings['company_email'] ?? '' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Telefone (obrigatório GMC)</label>
                    <input type="text" name="company_phone" value="{{ $settings['company_phone'] ?? '' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Taxa de IVA (%)</label>
                    <input type="number" step="0.01" name="default_tax_rate" value="{{ $settings['default_tax_rate'] ?? '23.00' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Texto da barra de anúncio</label>
                    <input type="text" name="announcement_bar_text" value="{{ $settings['announcement_bar_text'] ?? '' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
            </div>

            <div class="border-t border-[#E5E5E5] pt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Beneficiário IBAN</label>
                    <input type="text" name="bank_transfer_beneficiary" value="{{ $settings['bank_transfer_beneficiary'] ?? '' }}" class="w-full h-10 px-3 border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">IBAN</label>
                    <input type="text" name="bank_transfer_iban" value="{{ $settings['bank_transfer_iban'] ?? '' }}" class="w-full h-10 px-3 font-mono border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">BIC / SWIFT</label>
                    <input type="text" name="bank_transfer_bic" value="{{ $settings['bank_transfer_bic'] ?? '' }}" class="w-full h-10 px-3 font-mono border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold uppercase mb-1">Instruções de transferência</label>
                    <textarea name="bank_transfer_instructions" rows="2" class="w-full p-3 border border-[#D4D4D4] rounded-[6px]">{{ $settings['bank_transfer_instructions'] ?? '' }}</textarea>
                </div>
            </div>

            <button type="submit" class="px-6 py-3 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase rounded-[6px] cursor-pointer">
                Guardar definições
            </button>
        </form>

        {{-- Legal Pages CMS --}}
        <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
            <h2 class="font-display font-black text-lg">Páginas legais &amp; políticas (exigidas pelo GMC)</h2>
            @foreach ($pages as $page)
                <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="p-4 bg-[#F5F5F5] border border-[#D4D4D4] rounded-[6px] space-y-2">
                    @csrf
                    @method('PUT')
                    <div class="flex items-center justify-between gap-3">
                        <input type="text" name="title" value="{{ $page->title }}" required class="h-9 px-2.5 text-sm font-bold bg-white border border-[#D4D4D4] rounded flex-1">
                        <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="text-xs font-mono text-[#DC2626] hover:underline">/pages/{{ $page->slug }}</a>
                    </div>
                    <textarea name="content" rows="2" class="w-full p-2.5 text-xs bg-white border border-[#D4D4D4] rounded">{{ $page->content }}</textarea>
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs">
                            <input type="checkbox" name="is_published" value="1" @checked($page->is_published)> Publicada
                        </label>
                        <button type="submit" class="px-3.5 py-1.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded cursor-pointer">Guardar página</button>
                    </div>
                </form>
            @endforeach
        </section>

        {{-- Contact Messages & Newsletter Summary --}}
        <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display font-black text-lg">Mensagens de contacto</h2>
                <span class="text-xs font-bold px-3 py-1 bg-[#F3F3F3] rounded">Newsletter: {{ $subscribersCount }} subscritor(es)</span>
            </div>
            @if ($messages->isEmpty())
                <p class="text-sm text-[#525252]">Nenhuma mensagem recebida.</p>
            @else
                <div class="divide-y divide-[#E5E5E5] text-sm">
                    @foreach ($messages as $msg)
                        <div class="py-3">
                            <p class="font-bold">{{ $msg->name }} <span class="text-xs font-normal text-[#525252]">({{ $msg->email }}) · {{ $msg->created_at->format('d/m/Y H:i') }}</span></p>
                            <p class="text-xs text-[#0A0A0A] mt-1">{{ $msg->message }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection

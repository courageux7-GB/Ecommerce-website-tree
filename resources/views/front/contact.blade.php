@extends('layouts.front')

@section('title', 'Contacto — Mário & Félix')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <h1 class="font-display font-black text-3xl sm:text-4xl text-[#0A0A0A] mb-2">Contacto</h1>
        <p class="text-sm text-[#0A0A0A] mb-2">
            Envie-nos a sua mensagem pelo formulário abaixo, por telefone para <a href="tel:+351912254582" class="font-bold hover:text-[#DC2626]">{{ $storeSettings['company_phone'] ?? '+351 912 254 582' }}</a> ou por e-mail para <a href="mailto:{{ $storeSettings['company_email'] ?? 'infomariofelix@gmail.com' }}" class="font-bold hover:text-[#DC2626]">{{ $storeSettings['company_email'] ?? 'infomariofelix@gmail.com' }}</a>.
        </p>
        <p class="text-xs text-[#525252] mb-8">
            {{ $storeSettings['company_name'] ?? 'Mário & Félix – Comércio de Madeiras, Lda.' }} ·
            {{ $storeSettings['company_address'] ?? 'Rua Manuel Simões, nº 3, Brejos do Assa, 2950-057 Palmela, Setúbal, Portugal' }} ·
            NIPC {{ $storeSettings['company_nipc'] ?? '509697232' }}
        </p>

        <form action="{{ route('contact.store') }}" method="POST" class="bg-white border-2 border-[#0A0A0A] rounded-[10px] p-6 sm:p-8 space-y-5">
            @csrf
            <input type="text" name="website_hp" class="hidden" tabindex="-1" autocomplete="off">

            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Seu nome *</label>
                <input type="text" name="name" required value="{{ old('name') }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Seu e-mail *</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Sua mensagem *</label>
                <textarea name="message" rows="5" required class="w-full p-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="px-8 py-3.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-black text-sm uppercase rounded-[6px] transition cursor-pointer">
                Enviar mensagem
            </button>
        </form>
    </div>
@endsection

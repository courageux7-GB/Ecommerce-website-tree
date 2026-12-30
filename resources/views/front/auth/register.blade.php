@extends('layouts.front')

@section('title', 'Criar conta — Mário & Félix')

@section('content')
    <div class="max-w-md mx-auto px-4 sm:px-6 py-14">
        <h1 class="font-display font-black text-3xl text-[#0A0A0A] mb-2">Criar conta</h1>
        <p class="text-sm text-[#525252] mb-6">Guarde as suas moradas e acompanhe as suas encomendas.</p>

        <form action="{{ route('register.store') }}" method="POST" class="bg-white border-2 border-[#0A0A0A] rounded-[10px] p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Nome completo</label>
                <input type="text" name="name" required value="{{ old('name') }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">E-mail</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Telefone (opcional)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Palavra-passe</label>
                <input type="password" name="password" required class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Confirmar palavra-passe</label>
                <input type="password" name="password_confirmation" required class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px]">
            </div>
            <button type="submit" class="w-full py-3.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-black text-sm uppercase rounded-[6px] transition cursor-pointer">
                Criar conta
            </button>
            <p class="text-xs text-center text-[#525252] pt-2">
                Já tem conta? <a href="{{ route('login') }}" class="font-bold text-[#DC2626] hover:underline">Entrar</a>
            </p>
        </form>
    </div>
@endsection

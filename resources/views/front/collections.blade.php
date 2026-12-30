@extends('layouts.front')

@section('title', 'Todas as Categorias — Mário & Félix')

@section('content')
    <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-10">
        <h1 class="font-display font-black text-3xl sm:text-4xl text-[#0A0A0A] mb-2">Categorias</h1>
        <p class="text-sm text-[#525252] mb-8">Explore toda a nossa gama de lenha, briquetes, pellets e equipamentos de aquecimento.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($categories as $category)
                <a href="{{ route('collections.show', $category->slug) }}" class="group bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] p-6 flex items-center justify-between hover:bg-[#DC2626] transition">
                    <div>
                        <h2 class="font-display font-black text-xl text-[#0A0A0A]">{{ $category->name }}</h2>
                        <p class="text-xs text-white/85 mt-1">{{ $category->products_count }} produto(s)</p>
                    </div>
                    <svg class="w-6 h-6 text-[#0A0A0A] group-hover:translate-x-1 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            @endforeach
        </div>
    </div>
@endsection

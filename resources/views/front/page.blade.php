@extends('layouts.front')

@section('title', ($page->meta_title ?: $page->title) . ' — Mário & Félix')
@section('meta_description', $page->meta_description ?: $page->title)

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        <h1 class="font-display font-black text-3xl sm:text-4xl text-[#0A0A0A] mb-6">{{ $page->title }}</h1>
        <div class="prose max-w-none text-[#0A0A0A] text-sm sm:text-base leading-relaxed space-y-4">
            {!! $page->content !!}
        </div>
    </div>
@endsection

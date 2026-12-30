@extends('layouts.admin')

@section('title', 'Apoio ao Cliente — Mensagens')
@section('heading', 'Apoio ao Cliente — Mensagens de Contacto')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex items-center gap-2">
            <select name="status" class="h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
                <option value="">Todos os estados</option>
                <option value="new" @selected(request('status') === 'new')>Novo</option>
                <option value="read" @selected(request('status') === 'read')>Lido</option>
                <option value="replied" @selected(request('status') === 'replied')>Respondido</option>
                <option value="archived" @selected(request('status') === 'archived')>Arquivado</option>
            </select>
            <button type="submit" class="h-10 px-4 bg-[#0A0A0A] text-white font-bold text-xs uppercase rounded-[6px] cursor-pointer">Filtrar</button>
        </form>

        <span class="px-3 py-1.5 bg-white border-2 border-[#0A0A0A] rounded-[6px] text-xs font-bold">
            Subscritores Newsletter: {{ $subscribersCount }}
        </span>
    </div>

    <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] divide-y divide-[#E5E5E5]">
        @forelse ($messages as $msg)
            <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1">
                    <p class="font-bold text-sm text-[#0A0A0A]">
                        {{ $msg->name }}
                        <span class="text-xs font-normal text-[#525252]">({{ $msg->email }}) · {{ $msg->created_at->format('d/m/Y H:i') }}</span>
                    </p>
                    <p class="text-sm text-[#0A0A0A] leading-relaxed">{{ $msg->message }}</p>
                </div>

                @can('contact.manage')
                    <form action="{{ route('admin.messages.status', $msg) }}" method="POST" class="flex items-center gap-2 shrink-0">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="h-9 px-2.5 text-xs bg-[#F3F3F3] border border-[#0A0A0A] rounded font-semibold">
                            <option value="new" @selected($msg->status === 'new')>Novo</option>
                            <option value="read" @selected($msg->status === 'read')>Lido</option>
                            <option value="replied" @selected($msg->status === 'replied')>Respondido</option>
                            <option value="archived" @selected($msg->status === 'archived')>Arquivado</option>
                        </select>
                    </form>
                @endcan
            </div>
        @empty
            <div class="p-8 text-center text-sm text-[#525252]">Nenhuma mensagem de contacto recebida.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $messages->links() }}</div>
@endsection

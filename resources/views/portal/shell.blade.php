@extends('layouts.app')

@section('content')
<div class="bg-blueprint-light min-h-[calc(100vh-118px)] lg:grid lg:grid-cols-[265px_minmax(0,1fr)]">
    {{-- Sidebar --}}
    <aside class="border-b border-navy2 bg-[#0d2136] text-slate-300 lg:sticky lg:top-[114px] lg:h-[calc(100vh-114px)] lg:overflow-y-auto lg:border-r lg:border-b-0">
        <div class="hidden border-b border-white/10 px-5 pt-6 pb-5 lg:block">
            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-warm">Ruang Belajar</p>
            <div class="mt-3 flex items-center gap-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-industrial font-display text-sm font-extrabold text-white">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        <nav class="flex gap-1.5 overflow-x-auto px-3 py-3 lg:grid lg:gap-1 lg:px-4 lg:py-4" aria-label="Menu peserta">
            @foreach($navigation as $key => $item)
                <a href="{{ route('portal.view', $key) }}"
                    class="flex shrink-0 items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-xs font-semibold whitespace-nowrap transition {{ $key === $view ? 'bg-industrial text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                    @if($key === $view) aria-current="page" @endif>
                    <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <form method="post" action="{{ route('logout') }}" class="shrink-0 lg:mt-4 lg:border-t lg:border-white/10 lg:pt-4">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-left text-xs font-semibold text-slate-300 transition hover:bg-rose-500/20 hover:text-white">
                    <i data-lucide="log-out" class="h-4 w-4 shrink-0"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </nav>
    </aside>

    {{-- Main Workspace --}}
    <main class="min-w-0 px-4 py-8 sm:px-8 lg:px-12 lg:py-10">
        <div class="mx-auto max-w-6xl">
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4 border-b border-slate-200/80 pb-4">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                    Portal Peserta / <span class="text-navy">{{ $navigation[$view]['label'] }}</span>
                </p>

                <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open"
                        class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-navy shadow-2xs transition hover:border-industrial"
                    >
                        <i data-lucide="bell" class="h-3.5 w-3.5 text-industrial"></i>
                        <span>Notifikasi {{ $unreadCount ? "($unreadCount)" : '' }}</span>
                    </button>
                    <div x-show="open" x-cloak x-transition.opacity class="absolute right-0 z-30 mt-2 w-80 max-w-[85vw] rounded-2xl border border-slate-200 bg-white p-4 shadow-xl">
                        <div class="divide-y divide-slate-100">
                            @forelse($notices as $notice)
                                @php $dest = $notice->data['destination'] ?? 'overview'; @endphp
                                <a href="{{ route('portal.view', isset($navigation[$dest]) ? $dest : 'notifications') }}" class="block py-2.5 text-xs transition hover:text-industrial">
                                    <p class="font-bold text-navy">{{ $notice->data['title'] ?? 'Notifikasi' }}</p>
                                    <p class="mt-0.5 line-clamp-2 text-slate-500">{{ $notice->data['body'] ?? '' }}</p>
                                </a>
                            @empty
                                <p class="py-2 text-xs text-slate-500">Belum ada notifikasi.</p>
                            @endforelse
                        </div>
                        <a href="{{ route('portal.view', 'notifications') }}" class="mt-3 block border-t border-slate-100 pt-2.5 text-center text-xs font-bold text-industrial hover:underline">
                            Lihat semua notifikasi
                        </a>
                    </div>
                </div>
            </div>

            @if($errors->any())
                <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('portal_flash'))
                <div role="status" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                    {{ session('portal_flash') }}
                </div>
            @endif

            @include('portal.views.' . $view)
        </div>
    </main>
</div>
@endsection

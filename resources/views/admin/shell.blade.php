@extends('layouts.admin')

@section('content')
<div
    x-data="{ sidebarOpen: false }"
    @keydown.escape.window="sidebarOpen = false"
    class="min-h-screen bg-[#f4f7fb] lg:grid lg:grid-cols-[272px_minmax(0,1fr)]"
>
    {{-- Mobile Sidebar Backdrop --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-navy-deep/70 backdrop-blur-xs lg:hidden"
        aria-hidden="true"
    ></div>

    {{-- Standalone Admin Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 flex w-[272px] flex-col border-r border-white/10 bg-[#0b1b2e] text-slate-300 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen"
    >
        {{-- Brand Header --}}
        <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                <img src="{{ asset('assets/images/jcp-migas-logo-dark.png') }}" alt="{{ config('migas.brand') }}" class="h-8 w-auto shrink-0">
                <span class="rounded-md bg-warm/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-warm">Admin</span>
            </a>
            <button
                type="button"
                @click="sidebarOpen = false"
                class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden"
                aria-label="Tutup menu"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        {{-- Navigation Groups --}}
        <nav
            id="admin-sidebar-nav"
            data-admin-sidebar-nav
            class="admin-sidebar-nav flex-1 space-y-4 overflow-y-auto overscroll-contain px-3.5 py-4"
            aria-label="Menu administrator"
        >
            @foreach($navigationGroups as $groupLabel => $items)
                <div class="space-y-0.5">
                    <p class="px-3 pb-1 text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400/90">
                        {{ $groupLabel }}
                    </p>
                    @foreach($items as $item)
                        @php $active = $item['key'] === $section; @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @click="sidebarOpen = false"
                            class="group flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold transition {{ $active ? 'bg-industrial text-white shadow-[0_8px_20px_-10px_rgba(36,120,234,0.85)]' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}"
                            @if($active) aria-current="page" @endif
                        >
                            <span class="flex min-w-0 items-center gap-2.5">
                                <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0 {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"></i>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            @if(($item['badge'] ?? 0) > 0)
                                <span class="shrink-0 rounded-full {{ $active ? 'bg-white/20 text-white' : 'bg-amber-400/20 text-amber-300' }} px-2 py-0.5 text-[10px] font-extrabold tabular-nums">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <script>
            (function () {
                var nav = document.getElementById('admin-sidebar-nav');
                if (!nav) return;
                try {
                    var saved = sessionStorage.getItem('migas.admin.sidebar.scrollTop');
                    if (saved !== null) {
                        nav.scrollTop = parseInt(saved, 10) || 0;
                    }
                    var active = nav.querySelector('[aria-current="page"]');
                    if (active) {
                        var navRect = nav.getBoundingClientRect();
                        var activeRect = active.getBoundingClientRect();
                        var pad = 24;
                        if (activeRect.top < navRect.top + pad || activeRect.bottom > navRect.bottom - pad) {
                            nav.scrollTop += (activeRect.top - navRect.top) - (nav.clientHeight / 2) + (activeRect.height / 2);
                        }
                        sessionStorage.setItem('migas.admin.sidebar.scrollTop', String(Math.max(0, Math.round(nav.scrollTop))));
                    }
                } catch (e) {}
            })();
        </script>

        {{-- Sidebar Footer: Admin Profile & Sign Out --}}
        <div class="shrink-0 border-t border-white/10 bg-black/15 p-3.5">
            <div class="flex items-center gap-2.5 px-1.5 pb-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-industrial font-display text-sm font-extrabold text-white">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ $user->email }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-1.5">
                <a
                    href="{{ route('portal.index') }}"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-white/12 bg-white/5 px-2.5 py-2 text-[11px] font-semibold text-slate-200 transition hover:bg-white/12 hover:text-white"
                >
                    <i data-lucide="external-link" class="h-3.5 w-3.5 shrink-0"></i>
                    <span class="truncate">Portal</span>
                </a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <input type="hidden" name="admin_logout" value="1">
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-rose-400/25 bg-rose-500/10 px-2.5 py-2 text-[11px] font-semibold text-rose-200 transition hover:bg-rose-500/25 hover:text-white"
                    >
                        <i data-lucide="log-out" class="h-3.5 w-3.5 shrink-0"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Right Workspace Column --}}
    <div class="flex min-w-0 flex-col">
        {{-- Sticky Admin Top Bar --}}
        <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur-md sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button
                    type="button"
                    data-admin-sidebar-open
                    @click="sidebarOpen = true"
                    class="grid h-9 w-9 shrink-0 place-items-center rounded-xl border border-slate-200 bg-white text-navy transition hover:border-industrial hover:text-industrial lg:hidden"
                    aria-label="Buka menu administrator"
                >
                    <i data-lucide="menu" class="h-4.5 w-4.5"></i>
                </button>
                <div class="min-w-0">
                    <p class="truncate text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">
                        Panel Admin <span class="mx-1 text-slate-300">/</span> <span class="text-navy">{{ $sectionTitle }}</span>
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                @if(($pendingTotal ?? 0) > 0)
                    <a
                        href="{{ route('admin.registrations.index') }}"
                        class="hidden items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-[11px] font-bold text-amber-800 transition hover:bg-amber-100 sm:inline-flex"
                    >
                        <i data-lucide="bell" class="h-3.5 w-3.5 shrink-0 text-amber-600"></i>
                        <span>{{ $pendingTotal }} perlu ditinjau</span>
                    </a>
                @endif

                <a
                    href="{{ route('admin.settings.edit') }}"
                    class="hidden items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-navy hover:text-navy md:inline-flex"
                >
                    <i data-lucide="settings" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Pengaturan</span>
                </a>

                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-navy px-3.5 py-2 text-xs font-bold text-white transition hover:bg-industrial"
                >
                    <span>Lihat Website</span>
                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0"></i>
                </a>
            </div>
        </header>

        {{-- Main Workspace Canvas --}}
        <main class="admin-workspace-main min-w-0 flex-1 px-4 py-7 sm:px-6 lg:px-8 lg:py-8">
            <div class="mx-auto max-w-7xl">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200/80 pb-5">
                    <div class="min-w-0">
                        <h1 class="font-display text-2xl font-extrabold tracking-tight text-navy sm:text-[1.75rem]">
                            {{ $sectionTitle }}
                        </h1>
                        @if(!empty($sectionDescription))
                            <p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-500 sm:text-sm">
                                {{ $sectionDescription }}
                            </p>
                        @endif
                    </div>
                    <p class="text-xs font-medium text-slate-400">
                        {{ now()->translatedFormat('l, d M Y') }}
                    </p>
                </div>

                @if($errors->any())
                    <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                        <p class="font-bold">Periksa kembali isian berikut:</p>
                        <ul class="mt-1.5 list-inside list-disc space-y-1 text-xs sm:text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('admin_flash'))
                    <div role="status" class="mb-6 flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                        <i data-lucide="check-circle-2" class="h-4.5 w-4.5 shrink-0 text-emerald-600"></i>
                        <span>{{ session('admin_flash') }}</span>
                    </div>
                @endif

                @if(session('attendance_link'))
                    <div role="status" class="mb-6 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900">
                        <p class="font-bold">Tautan Check-in Presensi Aktif:</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <code class="rounded-lg border border-sky-200 bg-white px-3 py-1.5 text-xs font-semibold text-navy break-all">{{ session('attendance_link') }}</code>
                        </div>
                    </div>
                @endif

                @include("admin.views.{$section}")
            </div>
        </main>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
@php
    $heroBackdrop = match ($reliabilityCategory) {
        'technology' => 'assets/images/services/engineering.jpg',
        'competency' => 'assets/images/services/learning.jpg',
        default => 'assets/images/services/plant.jpg',
    };
    $itemsCollection = collect($items);
    $categoryItems = $itemsCollection->where('category', $reliabilityCategory);
@endphp
<main>
    {{-- Industrial Header --}}
    <section class="page-hero-dark px-4 pt-10 pb-10 text-white sm:px-6 lg:px-8 lg:pt-14 lg:pb-12">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-20">
            <img src="{{ asset($heroBackdrop) }}" alt="" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#091829] via-[#0d2136]/92 to-[#091829]/80"></div>
        </div>

        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">{{ $category['title'] }}</span>
            </nav>

            <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">{{ $category['eyebrow'] }}</p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                        {{ $category['headline'] }}
                    </h1>
                </div>

                <div class="border-l-2 border-warm pl-6">
                    <p class="text-sm leading-7 text-slate-200">{{ $category['description'] }}</p>
                    <p class="mt-3 text-xs font-bold text-slate-300 tabular-nums">
                        {{ count($category['groups']) }} Kelompok Bidang &middot; {{ $categoryItems->count() }} Topik &amp; Solusi
                    </p>
                </div>
            </div>

            {{-- Underline Category Switcher --}}
            <div class="mt-9 flex flex-wrap gap-6 border-b border-white/15">
                @foreach($categories as $key => $tab)
                    @php $tabCount = $itemsCollection->where('category', $key)->count(); @endphp
                    <a href="{{ route('services.index', ['category' => $key]) }}"
                        class="-mb-px inline-flex items-center gap-2 border-b-2 pb-3 text-xs font-bold transition {{ $key === $reliabilityCategory ? 'border-warm text-white' : 'border-transparent text-slate-300 hover:text-white' }}"
                        @if($key === $reliabilityCategory) aria-current="page" @endif>
                        <span>{{ $tab['title'] }}</span>
                        <span class="text-[10px] opacity-70 tabular-nums">({{ $tabCount }})</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Group Quick-Jump Bar --}}
    <div class="border-b border-slate-200 bg-white px-4 py-3.5 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="mr-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelompok:</span>
                @foreach($category['groups'] as $group => $groupTitle)
                    <a href="#group-{{ $group }}" class="rounded-md border border-slate-200 bg-mist px-3 py-1 text-xs font-semibold text-navy transition hover:border-navy hover:bg-navy hover:text-white">
                        {{ $groupTitle }}
                    </a>
                @endforeach
            </div>
            <a href="{{ route('contact', ['type' => 'inhouse']) }}" class="text-xs font-bold text-industrial hover:underline">
                Konsultasikan kebutuhan tim &rarr;
            </a>
        </div>
    </div>

    {{-- Grouped Service Cards Grid --}}
    <div class="bg-blueprint-light px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl space-y-16">
            @foreach($category['groups'] as $group => $groupTitle)
                @php
                    $groupItems = $categoryItems->where('group', $group)->values();
                @endphp
                <section id="group-{{ $group }}" class="scroll-mt-28">
                    <div class="mb-7 flex flex-wrap items-end justify-between gap-4 border-b-2 border-navy pb-3.5">
                        <div>
                            <p class="eyebrow mb-1 text-teal-700 tabular-nums">0{{ $loop->iteration }} / {{ $category['title'] }}</p>
                            <h2 class="font-display text-2xl font-extrabold tracking-tight text-navy sm:text-3xl">{{ $groupTitle }}</h2>
                        </div>
                        <span class="text-xs font-bold text-slate-500 tabular-nums">
                            {{ $groupItems->count() }} topik
                        </span>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($groupItems as $item)
                            <a href="{{ route('services.show', $item['slug']) }}"
                                class="group flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white transition hover:border-navy/40 hover:shadow-md">
                                <div class="aspect-video overflow-hidden bg-navy">
                                    <img src="{{ asset($catalog->imagePath($item['image'])) }}" alt="Ilustrasi {{ $item['title'] }}"
                                        class="h-full w-full object-cover outline-1 -outline-offset-1 outline-black/10 transition duration-500 group-hover:scale-105" loading="lazy">
                                </div>
                                <div class="flex flex-1 flex-col p-6">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-industrial">{{ $groupTitle }}</p>
                                    <h3 class="mt-2 font-display text-lg font-extrabold leading-snug text-navy transition group-hover:text-industrial">
                                        {{ $item['title'] }}
                                    </h3>
                                    <p class="mt-2 line-clamp-3 text-xs leading-6 text-slate-500 sm:text-sm">{{ $item['subtitle'] }}</p>
                                    <span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-xs font-bold text-navy group-hover:text-industrial">
                                        <span>Jelajahi detail &amp; cakupan</span>
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition group-hover:translate-x-1"></i>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endforeach

            {{-- Closing Consultation Banner --}}
            <div class="grid items-center gap-8 rounded-lg border-t-4 border-industrial bg-navy p-8 text-white sm:p-10 lg:grid-cols-[1fr_auto]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Diskusi Kebutuhan Fasilitas</p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold text-white sm:text-3xl">Belum menemukan topik spesifik yang Anda cari?</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">Sampaikan karakteristik peralatan dan target keandalan tim Anda. Engineer kami siap membantu menyusun pendekatan yang paling relevan.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ config('migas.whatsapp_url') }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-md bg-industrial px-6 py-3 text-xs font-bold text-white transition hover:bg-blue-600">
                        Diskusi via WhatsApp <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-md border border-white/25 px-5 py-3 text-xs font-bold text-white transition hover:bg-white/10">
                        Formulir Kontak
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

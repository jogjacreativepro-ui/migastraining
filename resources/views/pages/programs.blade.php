@extends('layouts.app')

@section('content')
<main>
    {{-- Clean Industrial Catalog Header --}}
    <section class="page-hero-dark px-4 pt-9 pb-10 text-white sm:px-6 lg:px-8 lg:pt-12 lg:pb-12">
        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Katalog Pelatihan</span>
            </nav>

            <div class="grid gap-8 lg:grid-cols-[1.25fr_0.75fr] lg:items-end">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Katalog program</p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-[2.65rem] lg:leading-[1.12]">
                        Delapan Topik Pelatihan Prioritas.
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300 sm:text-base sm:leading-7">
                        Jadwal, biaya, durasi, kuota, dan informasi sertifikat hanya ditampilkan setelah dikonfirmasi.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="{{ route('public-training') }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                        <span>Jadwal Public Training</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                    <a href="{{ route('in-house') }}" class="inline-flex items-center gap-2 rounded-md border border-white/25 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-white/10">
                        <span>Ajukan In-House</span>
                    </a>
                </div>
            </div>

            {{-- Hairline Metric Strip (no icon boxes) --}}
            <div class="mt-8 grid grid-cols-2 divide-x divide-white/15 border-t border-white/15 pt-5 sm:grid-cols-4">
                <div class="pr-4">
                    <p class="font-display text-2xl font-extrabold leading-none text-white tabular-nums">{{ $programItems->count() }}</p>
                    <p class="mt-1.5 text-[11px] font-medium text-slate-300">Program Aktif</p>
                </div>
                <div class="px-4">
                    <p class="font-display text-2xl font-extrabold leading-none text-white tabular-nums">{{ $programItems->pluck('category')->unique()->count() }}</p>
                    <p class="mt-1.5 text-[11px] font-medium text-slate-300">Kategori Topik</p>
                </div>
                <div class="mt-4 pt-3 sm:mt-0 sm:px-4 sm:pt-0">
                    <p class="font-display text-base font-extrabold leading-none text-white sm:text-lg">Daring &middot; Offline</p>
                    <p class="mt-1.5 text-[11px] font-medium text-slate-300">Termasuk Hybrid</p>
                </div>
                <div class="mt-4 pt-3 pl-4 sm:mt-0 sm:pt-0">
                    <p class="font-display text-base font-extrabold leading-none text-white sm:text-lg">Resmi</p>
                    <p class="mt-1.5 text-[11px] font-medium text-slate-300">Jadwal &amp; Sertifikat</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Split-View Interactive Catalog --}}
    <livewire:catalog-search />

    {{-- Interactive Spotlight Carousel --}}
    <section class="border-t border-slate-200 bg-[#0b1b2e] px-4 py-14 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="mx-auto max-w-7xl">
            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Sorotan Visual</p>
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Telusuri Topik Prioritas.</h2>
                </div>
                <a href="#catalog-search" class="inline-flex items-center gap-2 self-start text-xs font-bold text-slate-200 underline decoration-white/30 underline-offset-4 transition hover:text-white sm:self-auto">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Kembali ke Filter Katalog
                </a>
            </div>

            <x-program-carousel :program-items="$programItems" />
        </div>
    </section>
</main>
@endsection

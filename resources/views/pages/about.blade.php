@extends('layouts.app')

@section('content')
<main>
    {{-- Industrial Header --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-6xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Tentang &amp; FAQ</span>
            </nav>

            <div class="grid items-end gap-10 lg:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Tentang MIGAS Training</p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                        Pembelajaran Teknis untuk Kebutuhan Industri.
                    </h1>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                        MIGAS Training menghadirkan informasi dan pengelolaan pelatihan minyak, gas, keandalan aset, serta pemeliharaan peralatan industri yang terstruktur dan terukur.
                    </p>
                </div>

                <div class="border-l-2 border-warm pl-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-warm">Identitas Pengelola</p>
                    <h2 class="mt-1.5 font-display text-xl font-extrabold text-white">{{ config('migas.company') }}</h2>
                    <p class="mt-1 text-xs text-slate-300">{{ config('migas.city') }}</p>
                    <p class="mt-3 text-xs leading-6 text-slate-300">
                        Mendukung pengembangan kompetensi teknis melalui kelas Public Training, In-House perusahaan, dan Guest Lecture untuk institusi pendidikan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Company Info & FAQ Accordion --}}
    <section class="bg-blueprint-light px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-6 md:grid-cols-2">
                <section class="flex flex-col justify-between rounded-lg border border-slate-200 border-t-2 border-t-industrial bg-white p-7 sm:p-8">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-industrial">01 / Cakupan</p>
                        <h2 class="mt-2 font-display text-2xl font-extrabold text-navy">Fokus Pembelajaran</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Program mencakup reliability, rotating &amp; static equipment, diagnostics, dan sesi berbagi pengetahuan untuk kampus. Pelatihan tersedia dalam format kelas publik maupun in-house sesuai kebutuhan organisasi.
                        </p>
                    </div>
                    <div class="mt-7">
                        <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                            Lihat Katalog Program <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </section>

                <section class="flex flex-col justify-between rounded-lg border border-slate-200 border-t-2 border-t-navy bg-white p-7 sm:p-8">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-teal-700">02 / Pengelola</p>
                        <h2 class="mt-2 font-display text-2xl font-extrabold text-navy">Informasi Perusahaan</h2>
                        <dl class="mt-5 divide-y divide-slate-200 border-y border-slate-200 text-sm">
                            <div class="flex items-center justify-between gap-2 py-3">
                                <dt class="text-xs font-medium text-slate-500">Perusahaan</dt>
                                <dd class="font-bold text-navy">{{ config('migas.company') }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2 py-3">
                                <dt class="text-xs font-medium text-slate-500">Kota</dt>
                                <dd class="font-bold text-navy">{{ config('migas.city') }}</dd>
                            </div>
                        </dl>
                        <p class="mt-4 text-xs leading-6 text-slate-500">Hubungi tim untuk membahas silabus, kebutuhan pelatihan perusahaan, dan konfirmasi jadwal resmi.</p>
                    </div>
                    <div class="mt-7 flex flex-wrap gap-2.5">
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-md bg-navy px-5 py-2.5 text-xs font-bold text-white transition hover:bg-industrial">Hubungi Tim</a>
                        <a href="{{ route('in-house') }}" class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-navy transition hover:border-navy">Pelatihan In-House</a>
                    </div>
                </section>
            </div>

            {{-- FAQ Accordion --}}
            <section class="mt-16">
                <div class="mb-7 max-w-2xl">
                    <p class="eyebrow">Tanya Jawab</p>
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-navy sm:text-3xl">Pertanyaan Umum</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Jawaban cepat mengenai perbedaan daftar minat, pendaftaran resmi, akses materi, dan alur sertifikasi.</p>
                </div>

                <div class="divide-y divide-slate-200 border-y border-slate-300 bg-white">
                    @foreach($faqs as $index => $faq)
                        <div x-data="{ open: {{ $index === 0 ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" :aria-expanded="open"
                                class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-5 text-left transition hover:bg-mist/60">
                                <span class="flex items-baseline gap-4">
                                    <span class="font-display text-xs font-extrabold tabular-nums transition"
                                        :class="open ? 'text-industrial' : 'text-slate-400'">
                                        {{ sprintf('%02d', $index + 1) }}
                                    </span>
                                    <span class="font-display text-base font-bold text-navy">{{ $faq->question }}</span>
                                </span>
                                <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-200" :class="open ? 'rotate-180 text-industrial' : ''"></i>
                            </button>
                            <div x-show="open" x-cloak class="px-6 pb-6 sm:pl-14">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-600">{{ $faq->answer }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </section>
</main>
@endsection

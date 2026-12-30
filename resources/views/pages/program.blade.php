@extends('layouts.app')

@section('content')
<main>
    {{-- Industrial Split Program Header --}}
    <section class="page-hero-dark px-4 py-10 text-white sm:px-6 lg:px-8 lg:py-14">
        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <a href="{{ route('programs.index') }}" class="transition hover:text-warm">Program</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">{{ $program->title }}</span>
            </nav>

            <div class="grid items-center gap-10 lg:grid-cols-[1.15fr_0.85fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">
                        {{ $program->category }} &middot; Detail Program
                    </p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                        {{ $program->title }}
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-slate-300 sm:text-lg">{{ $program->subtitle }}</p>

                    <dl class="mt-6 flex flex-wrap gap-x-8 gap-y-3 border-t border-white/15 pt-5 text-xs">
                        <div>
                            <dt class="uppercase tracking-wider text-slate-400">Level</dt>
                            <dd class="mt-1 font-bold text-white">{{ $program->detail?->level ?? 'Menyesuaikan' }}</dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-wider text-slate-400">Durasi</dt>
                            <dd class="mt-1 font-bold text-white">{{ $program->detail?->duration ?? 'Belum diumumkan' }}</dd>
                        </div>
                        <div>
                            <dt class="uppercase tracking-wider text-slate-400">Metode</dt>
                            <dd class="mt-1 font-bold text-white">{{ $program->detail?->method?->getLabel() ?? 'Fleksibel' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#program-schedules" class="inline-flex items-center gap-2 rounded-md bg-industrial px-6 py-3 text-xs font-bold text-white transition hover:bg-blue-600">
                            Lihat Jadwal Tersedia ({{ $batches->count() }})
                        </a>
                        <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 rounded-md border border-white/30 px-5 py-3 text-xs font-bold text-white transition hover:bg-white/10">
                            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                            Semua Program
                        </a>
                    </div>
                </div>

                <figure class="relative h-72 overflow-hidden rounded-lg bg-[#0a1b2d] sm:h-80 lg:h-[340px]">
                    <img src="{{ \App\Support\Formatters::safeAssetOrUrl($program->image) }}" alt="Ilustrasi {{ $program->title }}"
                        class="h-full w-full object-cover outline-1 -outline-offset-1 outline-white/10" fetchpriority="high">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#091829]/85 via-transparent to-transparent"></div>
                    <figcaption class="absolute inset-x-4 bottom-4 flex items-center justify-between gap-2 text-[11px] font-bold uppercase tracking-wider text-white">
                        <span class="text-warm tabular-nums">PROGRAM #{{ str_pad((string) $program->number, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-slate-200">{{ $program->category }}</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Course Detail Split Layout --}}
    <section class="bg-white px-4 py-14 sm:px-6 lg:px-8 lg:py-18">
        <div class="mx-auto max-w-7xl">
            <div class="grid gap-10 lg:grid-cols-[1fr_340px] lg:items-start">
                <div class="divide-y divide-slate-200 border-y border-slate-200">
                    <section class="py-8">
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-industrial">01 / Ringkasan</p>
                        <h2 class="mt-1.5 font-display text-2xl font-bold text-navy">Tentang Program</h2>
                        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600 sm:text-base">{{ $program->description }}</p>
                    </section>

                    @foreach([
                        'objectives' => ['02', 'Tujuan Pembelajaran'],
                        'curriculum' => ['03', 'Kurikulum & Modul'],
                        'requirements' => ['04', 'Persyaratan Awal'],
                        'audience' => ['05', 'Sasaran Peserta'],
                    ] as $field => [$num, $label])
                        <section class="py-8">
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 tabular-nums">{{ $num }} / Rincian</p>
                            <h2 class="mt-1.5 font-display text-2xl font-bold text-navy">{{ $label }}</h2>
                            <div class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-700 sm:text-base">
                                {{ $program->detail?->$field ?: 'Rincian belum dipublikasikan. Minta silabus untuk mendiskusikan kebutuhan belajar tim Anda bersama instruktur.' }}
                            </div>
                        </section>
                    @endforeach

                    <section class="py-8">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">06 / Pengajar</p>
                                <h2 class="mt-1.5 font-display text-2xl font-bold text-navy">Instruktur Praktisi</h2>
                            </div>
                            <a href="{{ route('instructors') }}" class="text-xs font-bold text-industrial hover:underline">Semua instruktur &rarr;</a>
                        </div>

                        @if($program->instructors->isEmpty())
                            <p class="mt-4 border-l-2 border-slate-300 pl-4 text-sm text-slate-500">
                                Penugasan instruktur akan diumumkan bersama konfirmasi batch resmi.
                            </p>
                        @else
                            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                @foreach($program->instructors as $instructor)
                                    <a href="{{ route('instructors', ['id' => $instructor->id]) }}"
                                        class="group flex items-center gap-3.5 rounded-md border border-slate-200 bg-mist/50 p-4 transition hover:border-navy hover:bg-white">
                                        @if($photo = \App\Support\Formatters::safeAssetOrUrl($instructor->photo))
                                            <img src="{{ $photo }}" alt="{{ $instructor->name }}" class="h-12 w-12 shrink-0 rounded-md object-cover outline-1 -outline-offset-1 outline-black/10">
                                        @else
                                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-md bg-navy font-display text-sm font-extrabold text-warm">
                                                {{ mb_strtoupper(mb_substr($instructor->name, 0, 1)) }}
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <h3 class="truncate text-sm font-bold text-navy group-hover:text-industrial">{{ $instructor->name }}</h3>
                                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $instructor->expertise }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>

                {{-- Sticky Summary Aside --}}
                <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
                    <section class="overflow-hidden rounded-lg border border-slate-200 bg-mist/60">
                        <div class="border-b-2 border-industrial bg-navy px-6 py-5 text-white">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-warm">Informasi Cepat</p>
                            <h2 class="mt-1 font-display text-lg font-bold">Ringkasan Pelatihan</h2>
                        </div>

                        <div class="p-6">
                            <dl class="divide-y divide-slate-200 text-sm">
                                <div class="flex items-center justify-between py-2.5">
                                    <dt class="text-xs font-medium text-slate-500">Kategori</dt>
                                    <dd class="font-bold text-navy">{{ $program->category }}</dd>
                                </div>
                                <div class="flex items-center justify-between py-2.5">
                                    <dt class="text-xs font-medium text-slate-500">Level</dt>
                                    <dd class="font-bold text-navy">{{ $program->detail?->level ?? 'Belum diumumkan' }}</dd>
                                </div>
                                <div class="flex items-center justify-between py-2.5">
                                    <dt class="text-xs font-medium text-slate-500">Durasi</dt>
                                    <dd class="font-bold text-navy">{{ $program->detail?->duration ?? 'Belum diumumkan' }}</dd>
                                </div>
                                <div class="flex items-center justify-between py-2.5">
                                    <dt class="text-xs font-medium text-slate-500">Metode</dt>
                                    <dd class="font-bold text-navy">{{ $program->detail?->method?->getLabel() ?? 'Belum diumumkan' }}</dd>
                                </div>
                            </dl>

                            <p class="mt-4 text-xs leading-5 text-slate-500">
                                Biaya, kuota, lokasi, dan status pendaftaran mengikuti jadwal masing-masing batch resmi.
                            </p>

                            <div class="mt-6 flex flex-col gap-2.5">
                                <a href="{{ route('contact', ['type' => 'public', 'program' => $program->slug]) }}" class="inline-flex items-center justify-center rounded-md bg-industrial px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                                    Minta Silabus / Daftar Minat
                                </a>
                                <a href="{{ route('public-training') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-navy transition hover:border-navy">
                                    Kalender Public Training
                                </a>
                            </div>
                        </div>
                    </section>

                    <div class="rounded-lg border-t-4 border-turquoise bg-navy p-6 text-white">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-warm">Untuk Tim Perusahaan</p>
                        <h3 class="mt-2 font-display text-base font-bold">Ingin topik ini secara In-House?</h3>
                        <p class="mt-2 text-xs leading-6 text-slate-300">Sesuaikan studi kasus dan jadwal khusus untuk engineer di fasilitas Anda.</p>
                        <a href="{{ route('in-house') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-warm transition hover:text-white">
                            Pelajari opsi In-House <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </aside>
            </div>

            {{-- Available Batches Showcase --}}
            <section id="program-schedules" class="mt-16 scroll-mt-28 border-t border-slate-200 pt-12">
                <div class="flex flex-wrap items-end justify-between gap-4 pb-5">
                    <div>
                        <p class="eyebrow mb-1">Batch &amp; Pendaftaran</p>
                        <h2 class="font-display text-2xl font-extrabold text-navy sm:text-3xl">Jadwal Tersedia</h2>
                    </div>
                    <a href="{{ route('public-training') }}" class="text-xs font-bold text-industrial hover:underline">
                        Lihat seluruh kalender Public Training &rarr;
                    </a>
                </div>

                @if($batches->isEmpty())
                    <div class="mt-4 rounded-lg border border-slate-200 bg-mist/60 p-10 text-center">
                        <h3 class="font-display text-lg font-bold text-navy">Belum ada batch terjadwal untuk topik ini</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">Kirim daftar minat agar tim admin dapat menginformasikan jadwal resmi berikutnya terlebih dahulu.</p>
                        <a href="{{ route('contact', ['type' => 'public', 'program' => $program->slug]) }}" class="mt-5 inline-flex items-center gap-2 rounded-md bg-navy px-5 py-2.5 text-xs font-bold text-white transition hover:bg-industrial">
                            Kirim Daftar Minat <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                @else
                    <div class="mt-4 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($batches as $batch)
                            <x-batch-card :batch="$batch" />
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </section>
</main>
@endsection

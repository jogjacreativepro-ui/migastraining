@extends('layouts.app')

@section('content')
<main>
    {{-- Industrial Header --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Instruktur</span>
            </nav>

            <div class="grid items-end gap-10 lg:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Instruktur &amp; Praktisi</p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                        Belajar dari Praktisi Industri.
                    </h1>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                        Informasi instruktur mencakup profil profesional, kualifikasi, bidang keahlian, dan rekam jejak industri yang ditampilkan setelah memperoleh izin publikasi resmi.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('contact', ['type' => 'public']) }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-6 py-3 text-xs font-bold text-white transition hover:bg-blue-600">
                            Tanyakan Program Pelatihan <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                        @if($selectedId > 0)
                            <a href="{{ route('instructors') }}" class="inline-flex items-center gap-2 rounded-md border border-white/30 px-5 py-3 text-xs font-bold text-white transition hover:bg-white/10">
                                Lihat Semua Instruktur
                            </a>
                        @endif
                    </div>
                </div>

                <div class="border-l-2 border-warm pl-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-warm">Profil Terpublikasi</p>
                    <p class="mt-1 font-display text-3xl font-extrabold text-white tabular-nums">{{ $instructors->count() }} <span class="text-sm font-semibold text-slate-300">Instruktur</span></p>
                    <p class="mt-3 text-xs leading-6 text-slate-300">
                        Setiap kelas dipandu oleh engineer dan praktisi berpengalaman di bidang reliability, rotating equipment, serta diagnostik aset industri.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Instructor Profiles Grid --}}
    <section class="bg-blueprint-light px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            @if($instructors->isEmpty())
                <div class="rounded-lg border border-slate-200 bg-white p-12 text-center">
                    <h2 class="font-display text-xl font-extrabold text-navy">
                        {{ $selectedId > 0 ? 'Profil instruktur tidak ditemukan atau belum dipublikasikan.' : 'Profil instruktur sedang disiapkan' }}
                    </h2>
                    <p class="mx-auto mt-2.5 max-w-lg text-sm leading-6 text-slate-600">
                        Bio, pengalaman, dan kualifikasi instruktur akan ditampilkan di halaman ini setelah proses persetujuan publikasi selesai.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        @if($selectedId > 0)
                            <a href="{{ route('instructors') }}" class="inline-flex items-center gap-2 rounded-md bg-navy px-5 py-2.5 text-xs font-bold text-white transition hover:bg-industrial">
                                Lihat Semua Instruktur
                            </a>
                        @endif
                        <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-navy transition hover:border-navy">
                            Jelajahi Program Pelatihan
                        </a>
                    </div>
                </div>
            @else
                <div class="grid gap-7 lg:grid-cols-2">
                    @foreach($instructors as $person)
                        <article class="flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white">
                            <div class="border-b-2 border-industrial bg-navy p-6 text-white sm:p-7">
                                <div class="flex items-center gap-4">
                                    @if($photo = \App\Support\Formatters::safeAssetOrUrl($person->photo))
                                        <img src="{{ $photo }}" alt="{{ $person->name }}" class="h-18 w-18 shrink-0 rounded-md object-cover outline-1 -outline-offset-1 outline-white/10">
                                    @else
                                        <span class="grid h-18 w-18 shrink-0 place-items-center rounded-md border border-white/20 bg-white/10 font-display text-2xl font-extrabold text-warm">
                                            {{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-warm">Praktisi MIGAS</p>
                                        <h2 class="mt-1 font-display text-xl font-extrabold tracking-tight text-white sm:text-2xl">{{ $person->name }}</h2>
                                        @if($person->expertise)
                                            <p class="mt-0.5 text-xs font-semibold text-blue-200 sm:text-sm">{{ $person->expertise }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="grid flex-1 divide-y divide-slate-100 p-6 sm:grid-cols-2 sm:gap-6 sm:divide-y-0 sm:p-7">
                                @foreach([
                                    'bio' => 'Profil Profesional',
                                    'experience' => 'Pengalaman Kerja',
                                    'certifications' => 'Kualifikasi & Sertifikasi',
                                    'training_history' => 'Riwayat Pelatihan',
                                ] as $key => $label)
                                    <div class="py-3 sm:border-t sm:border-slate-200 sm:py-4">
                                        <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-navy">{{ $label }}</h3>
                                        <p class="mt-2 whitespace-pre-line text-xs leading-6 {{ $person->$key ? 'text-slate-700' : 'italic text-slate-400' }}">
                                            {{ $person->$key ?: 'Belum dipublikasikan' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</main>
@endsection

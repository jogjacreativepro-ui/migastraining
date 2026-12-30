@extends('layouts.app')

@section('content')
@php
    $confirmedCount = $batches->where('status', \App\Enums\BatchStatus::Confirmed)->count();
    $proposedCount = $batches->where('status', \App\Enums\BatchStatus::Proposed)->count();
@endphp
<main>
    {{-- Industrial Header --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Jadwal Public Training</span>
            </nav>

            <div class="grid gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-end">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Public Training</p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                        Temukan Jadwal Pelatihan Anda.
                    </h1>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                        Tinjau kalender pelatihan, bandingkan metode pelaksanaan dan investasi, lalu daftar langsung pada batch resmi atau kirim daftar minat untuk jadwal usulan.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#agenda" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-industrial px-6 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                            Lihat Agenda Pelatihan
                        </a>
                        <a href="{{ route('programs.index') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md border border-white/30 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-white/10">
                            Lihat Semua Program <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                {{-- Status Summary --}}
                <div class="border-t border-white/15 pt-5 lg:border-t-0 lg:border-l lg:border-white/15 lg:pt-0 lg:pl-8">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-300">Batch Resmi</p>
                            <p class="mt-1 font-display text-3xl font-extrabold text-white tabular-nums">{{ $confirmedCount }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-300">Terbuka untuk pendaftaran</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-warm">Jadwal Usulan</p>
                            <p class="mt-1 font-display text-3xl font-extrabold text-white tabular-nums">{{ $proposedCount }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-300">Menerima daftar minat</p>
                        </div>
                    </div>

                    <p class="mt-5 border-t border-white/15 pt-4 text-xs leading-6 text-slate-300">
                        <strong class="text-warm">Perlu diketahui:</strong> jadwal berlabel <strong class="text-white">Usulan</strong> belum dikonfirmasi dan belum membuka pendaftaran final. Mengirim minat tidak mengunci kursi; admin akan menghubungi Anda setelah jadwal dan biaya resmi tersedia.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive Calendar & Agenda Grid --}}
    <section id="agenda" class="bg-blueprint-light scroll-mt-28 px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <div class="mx-auto max-w-7xl">
            <x-calendar :calendar-start="$calendarStart" :calendar-events="$calendarEvents" :base-url="route('public-training')" :default-open="true" />

            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-300/70 pb-5">
                <div>
                    <p class="eyebrow mb-1">Daftar Batch</p>
                    <h2 class="font-display text-2xl font-extrabold text-navy sm:text-3xl">Agenda Pelatihan</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Tanggal, durasi, format, sisa kuota, dan status setiap batch ditampilkan secara transparan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs font-bold">
                    <span class="inline-flex items-center gap-1.5 text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Resmi / Terkonfirmasi
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-amber-800">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span> Jadwal Usulan
                    </span>
                </div>
            </div>

            @if($batches->isNotEmpty())
                <div class="mt-7 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($batches as $batch)
                        <x-batch-card :batch="$batch" />
                    @endforeach
                </div>
            @else
                <div class="mt-7 rounded-lg border border-slate-200 bg-white p-12 text-center">
                    <h3 class="font-display text-lg font-extrabold text-navy">Belum ada batch yang ditampilkan</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">Pilih program yang diminati dan kirim daftar minat; admin akan menghubungi setelah jadwal resmi tersedia.</p>
                    <a href="{{ route('contact', ['type' => 'public']) }}" class="mt-5 inline-flex items-center gap-2 rounded-md bg-industrial px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                        Kirim Daftar Minat <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- 4-Step Process Timeline --}}
    <section class="bg-white px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="max-w-3xl">
                <p class="eyebrow">Alur Pendaftaran</p>
                <h2 class="section-title">Apa yang Terjadi Setelah Anda Mengirim Minat?</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600 sm:text-base">Daftar minat bukan pendaftaran final. Admin menghubungi Anda setelah informasi batch disahkan agar Anda dapat mengambil keputusan dengan data lengkap.</p>
            </div>

            @php
                $steps = [
                    ['Pilih topik', 'Pilih program yang sesuai dengan kebutuhan teknis atau target sertifikasi Anda.'],
                    ['Kirim daftar minat', 'Lengkapi kontak dan topik pilihan. Permintaan Anda dicatat untuk ditindaklanjuti.'],
                    ['Konfirmasi admin', 'Admin menyampaikan tanggal resmi, investasi, kuota, dan persyaratan pelaksanaan.'],
                    ['Mulai belajar', 'Ikuti sesi pelatihan sesuai jadwal resmi, materi, dan evaluasi yang disepakati.'],
                ];
            @endphp

            <ol class="mt-10 grid gap-7 sm:grid-cols-2 xl:grid-cols-4">
                @foreach($steps as $i => [$title, $desc])
                    <li class="border-t-2 border-navy pt-4">
                        <span class="block font-display text-sm font-extrabold text-industrial tabular-nums">0{{ $i + 1 }}</span>
                        <h3 class="mt-1.5 font-display text-base font-bold text-navy">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>

            {{-- Closing Corporate Banner --}}
            <div class="mt-14 grid items-center gap-6 rounded-lg border-t-4 border-industrial bg-navy p-8 text-white sm:p-10 lg:grid-cols-[1fr_auto]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Jadwal Khusus Tim</p>
                    <h2 class="mt-1.5 font-display text-2xl font-bold text-white sm:text-3xl">Perlu kelas In-House dengan jadwal khusus perusahaan?</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-300">Ajukan kebutuhan peserta dan topik prioritas untuk disusun bersama instruktur kami.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('in-house') }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-6 py-3 text-xs font-bold text-white transition hover:bg-blue-600">
                        Pelajari In-House <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('contact', ['type' => 'inhouse']) }}" class="inline-flex items-center rounded-md border border-white/25 px-5 py-3 text-xs font-semibold text-white transition hover:bg-white/10">
                        Ajukan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

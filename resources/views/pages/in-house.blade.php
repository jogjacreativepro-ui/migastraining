@extends('layouts.app')

@section('content')
<main>
    {{-- Industrial Hero --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-20">
            <img src="{{ asset('assets/images/services/plant.jpg') }}" alt="" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#091829] via-[#0d2136]/92 to-[#091829]/80"></div>
        </div>

        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Pelatihan In-House</span>
            </nav>

            <div class="grid items-end gap-10 lg:grid-cols-[1.15fr_0.85fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Pelatihan untuk Perusahaan &amp; Tim</p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                        Ajukan Kebutuhan Pelatihan Perusahaan.
                    </h1>
                    <p class="mt-5 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base lg:text-lg">
                        Bagikan informasi fasilitas, tantangan operasional, dan kebutuhan kompetensi tim Anda untuk pembahasan silabus khusus, studi kasus lapangan, serta proposal pelaksanaan.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('contact', ['type' => 'inhouse']) }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-6 py-3 text-xs font-bold uppercase tracking-[0.08em] text-white transition hover:bg-blue-600">
                            Ajukan Kebutuhan Pelatihan <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ config('migas.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-md border border-white/30 px-5 py-3 text-xs font-bold text-white transition hover:bg-white/10">
                            Konsultasi via WhatsApp
                        </a>
                    </div>
                </div>

                <div class="border-l-2 border-warm pl-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-warm">Mengapa In-House MIGAS</p>
                    <h2 class="mt-1.5 font-display text-xl font-extrabold text-white">Dirancang Mengikuti Kondisi Plant Anda</h2>

                    <ul class="mt-5 divide-y divide-white/15 text-sm text-slate-200">
                        @foreach([
                            ['Silabus & Studi Kasus Kustom', 'Materi merujuk pada jenis mesin, data keandalan, dan persoalan nyata di unit kerja Anda.'],
                            ['Fleksibel: Site, Daring, atau Hybrid', 'Jadwal dan lokasi pelaksanaan menyesuaikan shift serta agenda operasional perusahaan.'],
                            ['Evaluasi & Sertifikasi Terukur', 'Progres belajar, kehadiran, asesmen kompetensi, dan sertifikat terkelola sistematis.'],
                        ] as [$title, $desc])
                            <li class="py-3.5">
                                <p class="font-display text-sm font-bold text-white">{{ $title }}</p>
                                <p class="mt-1 text-xs leading-5 text-slate-300">{{ $desc }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Preparation Checklist Section --}}
    <section class="bg-blueprint-light px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="max-w-2xl">
                <p class="eyebrow">Persiapan Diskusi</p>
                <h2 class="section-title">Informasi untuk Diskusi Awal.</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600 sm:text-base">
                    Menyiapkan dua kelompok informasi di bawah ini membantu tim pengajar menyusun usulan silabus dan jadwal yang tepat sejak pertemuan pertama.
                </p>
            </div>

            <div class="mt-9 grid gap-6 lg:grid-cols-2">
                <article class="rounded-lg border border-slate-200 border-t-2 border-t-industrial bg-white p-7 sm:p-9">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-industrial">01 / Teknis</p>
                    <h3 class="mt-2 font-display text-2xl font-extrabold text-navy">Profil Kebutuhan</h3>
                    <p class="mt-2.5 text-sm leading-7 text-slate-600">
                        Sektor industri, topik pelatihan prioritas, tujuan belajar, serta kebutuhan penyesuaian silabus dan studi kasus operasional.
                    </p>
                    <ul class="mt-6 divide-y divide-slate-100 border-t border-slate-200 text-xs font-medium text-slate-700 sm:text-sm">
                        <li class="py-3">Sektor fasilitas (hulu, hilir, kilang, pembangkit, atau manufaktur)</li>
                        <li class="py-3">Topik utama seperti RCM, Vibration Analysis, Lube Oil, atau Reliability</li>
                        <li class="py-3">Latar belakang peserta &amp; target capaian kompetensi tim</li>
                    </ul>
                </article>

                <article class="rounded-lg border border-slate-200 border-t-2 border-t-turquoise bg-white p-7 sm:p-9">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-teal-700">02 / Operasional</p>
                    <h3 class="mt-2 font-display text-2xl font-extrabold text-navy">Rencana Pelaksanaan</h3>
                    <p class="mt-2.5 text-sm leading-7 text-slate-600">
                        Perkiraan jumlah peserta, preferensi lokasi atau format pelatihan (daring, tatap muka, atau hybrid), serta rentang waktu yang diinginkan.
                    </p>
                    <ul class="mt-6 divide-y divide-slate-100 border-t border-slate-200 text-xs font-medium text-slate-700 sm:text-sm">
                        <li class="py-3">Jumlah peserta dan pembagian batch bila tim bertugas bergilir</li>
                        <li class="py-3">Pilihan lokasi: di site perusahaan, ruang pelatihan, atau daring</li>
                        <li class="py-3">Target kuartal/bulan pelaksanaan serta kebutuhan sesi praktik</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- 4-Step Proposal Workflow + Final CTA --}}
    <section class="bg-white px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="max-w-2xl">
                <p class="eyebrow">Tahapan Kerja Sama</p>
                <h2 class="section-title">Dari Diskusi Kebutuhan hingga Pelaksanaan.</h2>
            </div>

            <ol class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['01', 'Kirim Kebutuhan', 'Sampaikan profil perusahaan, topik, dan jumlah peserta melalui formulir In-House.'],
                    ['02', 'Tinjauan Teknis', 'Tim kami bersama instruktur meninjau ruang lingkup dan penyesuaian silabus.'],
                    ['03', 'Proposal & Jadwal', 'Anda menerima rincian silabus, opsi jadwal, dan penawaran resmi untuk disepakati.'],
                    ['04', 'Pelaksanaan & Laporan', 'Kelas berjalan sesuai rencana disertai evaluasi, presensi, dan penerbitan sertifikat.'],
                ] as [$num, $stepTitle, $stepDesc])
                    <li class="border-t-2 border-navy pt-4">
                        <span class="block font-display text-sm font-extrabold text-industrial tabular-nums">{{ $num }}</span>
                        <h3 class="mt-1.5 font-display text-base font-bold text-navy">{{ $stepTitle }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $stepDesc }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-14 grid items-center gap-8 rounded-lg border-t-4 border-industrial bg-navy p-8 text-white sm:p-10 lg:grid-cols-[1fr_auto]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Langkah Berikutnya</p>
                    <h2 class="mt-2 font-display text-2xl font-bold text-white sm:text-3xl">Siap merancang pelatihan untuk tim Anda?</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                        Jadwal, biaya, dan proposal dibahas setelah kebutuhan awal ditinjau. Informasi final akan dikonfirmasi secara resmi oleh admin kami.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('contact', ['type' => 'inhouse']) }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-6 py-3 text-xs font-bold uppercase tracking-[0.08em] text-white transition hover:bg-blue-600">
                        Isi Formulir In-House <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 rounded-md border border-white/25 px-5 py-3 text-xs font-bold text-white transition hover:bg-white/10">
                        Tinjau Topik Program
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

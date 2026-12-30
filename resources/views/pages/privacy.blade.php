@extends('layouts.app')

@section('content')
<main>
    {{-- Industrial Header --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-4xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Kebijakan Privasi</span>
            </nav>

            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Privasi &amp; Data</p>
            <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                Penggunaan Data Akun.
            </h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                Komitmen MIGAS Training dalam mengelola informasi pendaftaran pelatihan, catatan evaluasi, dan verifikasi sertifikat secara bertanggung jawab.
            </p>
        </div>
    </section>

    {{-- Structured Policy Document --}}
    <section class="bg-blueprint-light px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <div class="mx-auto max-w-4xl">
            <div class="divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white">
                @foreach([
                    [
                        '01',
                        'Data untuk Administrasi dan Pembelajaran',
                        'Nama, email, kontak, dan informasi yang Anda kirim digunakan untuk mengelola permintaan pelatihan, menindaklanjuti pendaftaran, memberikan akses materi, serta mencatat tugas, kehadiran, hasil evaluasi, dan sertifikat. Informasi identitas tambahan bersifat opsional.',
                    ],
                    [
                        '02',
                        'Keamanan Sesi dan Verifikasi Sertifikat',
                        'Data peserta hanya dapat diakses oleh pemilik dan pengelola yang berwenang. Nomor sertifikat, nama peserta, program, dan tanggal terbit dapat dilihat melalui tautan verifikasi sertifikat yang dibagikan pemiliknya.',
                    ],
                    [
                        '03',
                        'Pembaruan, Koreksi, dan Penghapusan Data',
                        'Untuk permintaan pembaruan data, penghapusan informasi, atau koreksi catatan pelatihan, silakan hubungi pengelola melalui halaman Kontak.',
                    ],
                ] as [$num, $heading, $body])
                    <section class="grid gap-4 p-6 sm:grid-cols-[56px_1fr] sm:p-8">
                        <span class="font-display text-sm font-extrabold text-industrial tabular-nums">{{ $num }}</span>
                        <div>
                            <h2 class="font-display text-lg font-extrabold text-navy sm:text-xl">{{ $heading }}</h2>
                            <p class="mt-2.5 text-sm leading-7 text-slate-600 sm:text-base">{{ $body }}</p>
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-lg border-t-4 border-industrial bg-navy p-6 text-white sm:p-8">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-warm">Bantuan Privasi</p>
                    <h2 class="mt-1 font-display text-lg font-extrabold">Ada pertanyaan terkait data Anda?</h2>
                </div>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                    Hubungi Pengelola <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection

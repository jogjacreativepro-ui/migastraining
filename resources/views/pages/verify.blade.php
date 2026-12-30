@extends('layouts.app')

@section('content')
<main>
    {{-- Dark Verification Masthead --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-warm/30 bg-warm/10 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.18em] text-warm">
                <i data-lucide="qr-code" class="h-3.5 w-3.5"></i>
                Verifikasi Sertifikat Resmi
            </span>
            <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                {{ $certificate ? 'Sertifikat Terverifikasi.' : 'Sertifikat Tidak Ditemukan.' }}
            </h1>
            <p class="mt-3 text-sm leading-7 text-slate-300">
                {{ $certificate
                    ? 'Rekam digital sertifikat berikut tercatat resmi dalam sistem MIGAS Training.'
                    : 'Tautan verifikasi tidak valid atau sertifikat tersebut telah dicabut oleh pengelola.' }}
            </p>
        </div>
    </section>

    {{-- Official Verification Card --}}
    <section class="bg-blueprint-light px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="mx-auto max-w-3xl">
            <section class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm">
                @if($certificate)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-200/70 bg-emerald-50 px-6 py-5 sm:px-8">
                        <span class="inline-flex items-center gap-2 text-sm font-extrabold text-emerald-800">
                            <span class="grid h-8 w-8 place-items-center rounded-xl bg-emerald-600 text-white">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                            </span>
                            Terverifikasi Resmi &middot; Aktif
                        </span>
                        <span class="rounded-full bg-white px-3 py-1 font-mono text-xs font-bold text-navy shadow-2xs">
                            {{ $certificate->certificate_number }}
                        </span>
                    </div>

                    <div class="p-6 sm:p-8">
                        <dl class="grid gap-4 rounded-2xl bg-mist/70 p-5 text-sm sm:grid-cols-2">
                            <div class="rounded-xl bg-white p-4 shadow-2xs">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Peserta</dt>
                                <dd class="mt-1.5 font-display text-base font-extrabold text-navy">{{ $certificate->participant_name }}</dd>
                            </div>
                            <div class="rounded-xl bg-white p-4 shadow-2xs">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Program Pelatihan</dt>
                                <dd class="mt-1.5 font-display text-base font-extrabold text-navy">{{ $certificate->program_name }}</dd>
                            </div>
                            <div class="rounded-xl bg-white p-4 shadow-2xs">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor Sertifikat</dt>
                                <dd class="mt-1.5 font-mono text-sm font-bold text-industrial">{{ $certificate->certificate_number }}</dd>
                            </div>
                            <div class="rounded-xl bg-white p-4 shadow-2xs">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal Terbit</dt>
                                <dd class="mt-1.5 font-semibold text-navy">{{ $certificate->issued_at->format('d M Y H:i') }} WIB</dd>
                            </div>
                        </dl>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('home', ['return' => 'home']) }}" class="inline-flex items-center gap-2 rounded-xl bg-navy px-5 py-3 text-xs font-bold text-white transition hover:bg-industrial">
                                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                                Kembali ke Beranda
                            </a>
                            <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs font-bold text-navy transition hover:border-industrial hover:text-industrial">
                                Lihat Program Pelatihan
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-6 sm:p-8">
                        <div class="flex items-start gap-3.5 rounded-2xl border border-rose-200 bg-rose-50 p-5 text-sm leading-7 text-rose-900">
                            <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600"></i>
                            <p>Tautan tidak valid atau sertifikat telah dicabut. Hubungi tim MIGAS Training melalui halaman kontak untuk konfirmasi lebih lanjut.</p>
                        </div>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-xl bg-industrial px-5 py-3 text-xs font-bold text-white transition hover:bg-blue-600">
                                Hubungi Tim MIGAS
                            </a>
                            <a href="{{ route('home', ['return' => 'home']) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs font-bold text-navy hover:border-industrial">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </section>
</main>
@endsection

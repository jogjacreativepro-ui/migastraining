@extends('layouts.app')

@section('content')
<main>
    {{-- Dark Industrial Hero --}}
    <section class="page-hero-dark px-4 py-10 text-white sm:px-6 lg:px-8 lg:py-14">
        <div class="relative mx-auto max-w-4xl">
            <nav class="mb-6 inline-flex flex-wrap items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] px-4 py-1.5 text-xs text-slate-300 backdrop-blur-xs" aria-label="Breadcrumb">
                <a href="{{ route('public-training') }}" class="transition hover:text-warm">Jadwal Public Training</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Konfirmasi Pendaftaran</span>
            </nav>

            <span class="inline-flex items-center gap-2 rounded-full border border-warm/30 bg-warm/10 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.18em] text-warm">
                <i data-lucide="clipboard-list" class="h-3.5 w-3.5"></i>
                Pendaftaran Peserta
            </span>
            <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Konfirmasi Pilihan Pelatihan.
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                Tinjau ringkasan jadwal dan investasi di bawah ini. Admin akan memverifikasi pendaftaran Anda sebelum membuka akses kelas dan materi.
            </p>
        </div>
    </section>

    {{-- Enrollment Checkout Card --}}
    <section class="bg-blueprint-light px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="mx-auto max-w-4xl">
            @if($errors->any())
                <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 shadow-2xs">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <section class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-[#0e2238] via-navy to-[#18385a] px-6 py-6 text-white sm:px-8">
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-warm">Program Dipilih</p>
                    <h2 class="mt-1.5 font-display text-2xl font-extrabold">{{ $batch->program->title }}</h2>
                    @if($batch->program?->subtitle)
                        <p class="mt-1 text-xs text-slate-300 sm:text-sm">{{ $batch->program->subtitle }}</p>
                    @endif
                </div>

                <div class="p-6 sm:p-8">
                    <dl class="grid gap-4 rounded-2xl border border-slate-100 bg-mist/70 p-5 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-white p-4 shadow-2xs">
                            <dt class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <i data-lucide="calendar" class="h-3.5 w-3.5 text-industrial"></i> Periode
                            </dt>
                            <dd class="mt-1.5 font-bold text-navy">{{ $batch->dateRangeLabel() }}</dd>
                        </div>
                        <div class="rounded-xl bg-white p-4 shadow-2xs">
                            <dt class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <i data-lucide="layers" class="h-3.5 w-3.5 text-teal-600"></i> Metode
                            </dt>
                            <dd class="mt-1.5 font-bold text-navy">{{ $batch->delivery_format }}</dd>
                        </div>
                        <div class="rounded-xl bg-white p-4 shadow-2xs">
                            <dt class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <i data-lucide="award" class="h-3.5 w-3.5 text-amber-600"></i> Biaya Pelatihan
                            </dt>
                            <dd class="mt-1.5 font-display text-lg font-extrabold text-industrial">{{ \App\Support\Formatters::rupiah($batch->setting?->price) }}</dd>
                        </div>
                        <div class="rounded-xl bg-white p-4 shadow-2xs">
                            <dt class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-navy"></i> Lokasi
                            </dt>
                            <dd class="mt-1.5 font-bold text-navy">{{ $batch->location ?: 'Diumumkan oleh admin' }}</dd>
                        </div>
                    </dl>

                    @if($batch->isOpenForEnrollment())
                        <form method="post" action="{{ route('enroll.store', $batch->id) }}" class="mt-7 grid gap-5 border-t border-slate-100 pt-6" data-consent-form data-busy-form>
                            @csrf
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200/80 bg-mist/50 p-4 text-sm leading-6 text-slate-600">
                                <input type="checkbox" name="consent" value="1" required class="mt-1 h-4 w-4 shrink-0 accent-industrial">
                                <span>Saya telah membaca jadwal dan biaya, serta menyetujui penggunaan data untuk pendaftaran pelatihan ini.</span>
                            </label>
                            <div class="flex flex-wrap items-center gap-3">
                                <button type="submit" disabled class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl bg-industrial px-6 py-3.5 text-sm font-bold text-white shadow-xs transition hover:bg-blue-600 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500">
                                    <span>Kirim Pendaftaran</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </button>
                                <a href="{{ route('public-training') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3.5 text-xs font-bold text-navy transition hover:border-industrial hover:text-industrial">
                                    Kembali ke Jadwal
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="mt-6 flex items-start gap-3 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
                            <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-industrial"></i>
                            <span>Pendaftaran resmi belum tersedia atau kuota telah penuh untuk jadwal ini.</span>
                        </div>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('contact', ['type' => 'public', 'program' => $batch->program_slug]) }}" class="inline-flex items-center gap-2 rounded-xl bg-navy px-5 py-3 text-xs font-bold text-white transition hover:bg-industrial">
                                Kirim Daftar Minat <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                            <a href="{{ route('public-training') }}" class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs font-bold text-navy transition hover:border-industrial">
                                Kembali ke Jadwal
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </section>
</main>
@endsection

@extends('layouts.app')

@section('content')
@php $isCompetency = $reliabilityCategory === 'competency'; @endphp
<main>
    {{-- Industrial Split Hero --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <a href="{{ route('services.index', ['category' => $reliabilityCategory]) }}" class="transition hover:text-warm">{{ $category['title'] }}</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">{{ $service['title'] }}</span>
            </nav>

            <div class="grid items-center gap-10 lg:grid-cols-[1.1fr_0.95fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">
                        {{ $category['groups'][$service['group']] }}
                    </p>
                    <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                        {{ $service['title'] }}
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-7 text-slate-300 sm:text-lg">{{ $service['subtitle'] }}</p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ $catalog->inquiryUrl($service) }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-industrial px-6 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                            {{ $isCompetency ? 'Diskusikan Pelatihan' : 'Diskusikan Kebutuhan' }}
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                        <a href="#scope" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-white/30 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-white/10">
                            Lihat Cakupan <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </a>
                    </div>
                    <p class="mt-4 text-xs text-slate-400">
                        Mulai dari kebutuhan operasional Anda. Ruang lingkup dibahas bersama tim teknis.
                    </p>
                </div>

                <figure class="relative h-72 overflow-hidden rounded-lg bg-[#0a1b2d] sm:h-96 lg:h-[380px]">
                    <img src="{{ asset($catalog->imagePath($service['image'])) }}"
                        alt="Ilustrasi {{ $service['title'] }}" class="h-full w-full object-cover outline-1 -outline-offset-1 outline-white/10" fetchpriority="high">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#091829]/85 via-transparent to-transparent"></div>
                    <figcaption class="absolute inset-x-4 bottom-4 flex flex-wrap items-center justify-between gap-2 text-[10px] font-bold tracking-wider text-white uppercase">
                        <span class="text-warm">MIGAS / {{ $isCompetency ? 'LEARNING' : 'RELIABILITY' }}</span>
                        <span class="text-slate-200">{{ $category['title'] }}</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- 01 / Approach --}}
    <section class="bg-white px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[0.9fr_1.3fr] lg:items-start">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-teal-700">01 / Pendekatan</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-navy sm:text-3xl">
                    {{ $isCompetency ? 'Belajar dengan konteks yang jelas.' : 'Mulai dari persoalan yang ingin dijawab.' }}
                </h2>
                <p class="mt-3 text-sm leading-7 text-slate-500">
                    Pembahasan difokuskan pada kondisi peralatan, data lapangan, dan sasaran keandalan yang relevan dengan operasional perusahaan Anda.
                </p>
            </div>
            <div class="border-l-2 border-navy pl-6 sm:pl-8">
                <p class="text-base leading-8 text-slate-700">{{ $service['intro'] }}</p>
                <div class="mt-6 border-t border-slate-200 pt-5">
                    <span class="block text-[10px] font-bold uppercase tracking-[0.16em] text-teal-700">{{ $isCompetency ? 'Untuk Siapa' : 'Tim yang Terlibat' }}</span>
                    <p class="mt-1 text-sm font-semibold leading-6 text-navy">{{ $service['audience'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 02 / Scope --}}
    <section id="scope" class="bg-blueprint-light scroll-mt-28 border-y border-slate-200 px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-industrial">
                    02 / {{ $isCompetency ? 'Ruang Belajar' : 'Cakupan Pembahasan' }}
                </p>
                <h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-navy sm:text-3xl">
                    {{ $isCompetency ? 'Apa yang akan dipelajari.' : 'Fokus yang dibahas bersama.' }}
                </h2>
            </div>

            <div class="mt-9 grid gap-6 md:grid-cols-3">
                @foreach($service['scope'] as $index => $scopeItem)
                    <article class="border-t-2 border-navy bg-white p-6">
                        <span class="font-display text-xs font-extrabold text-industrial tabular-nums">{{ sprintf('%02d', $index + 1) }}</span>
                        <h3 class="mt-3 font-display text-base font-bold leading-relaxed text-navy">{{ $scopeItem }}</h3>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 03 / Deliverables & Outputs --}}
    <section class="bg-white px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[0.9fr_1.25fr]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-teal-700">03 / Hasil yang Dituju</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-navy sm:text-3xl">
                    {{ $isCompetency ? 'Bawa pembelajaran ke pekerjaan.' : 'Informasi yang bisa ditindaklanjuti.' }}
                </h2>
                <p class="mt-4 max-w-md text-sm leading-7 text-slate-600">Hasil akhir disesuaikan dengan kebutuhan fasilitas, ketersediaan data lapangan, dan ruang lingkup yang disepakati bersama.</p>
            </div>
            <ol class="divide-y divide-slate-200 border-y border-slate-200">
                @foreach($service['outputs'] as $index => $output)
                    <li class="grid grid-cols-[36px_1fr] gap-3 py-4">
                        <span class="font-display text-xs font-extrabold text-teal-700 tabular-nums">{{ sprintf('%02d', $index + 1) }}</span>
                        <span class="text-sm leading-6 font-semibold text-navy sm:text-base">{{ $output }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Consultation CTA + Related Topics --}}
    <section class="bg-blueprint-light border-t border-slate-200 px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="grid items-center gap-8 rounded-lg border-t-4 border-industrial bg-navy p-8 text-white sm:p-10 lg:grid-cols-[1fr_auto]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Mulai Percakapan</p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold text-white sm:text-3xl">Ceritakan kebutuhan tim Anda.</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">Sampaikan topik, konteks pekerjaan, dan target waktu. Tim kami akan membahas kebutuhan serta ketersediaan ruang lingkup ini bersama Anda.</p>
                </div>
                <div class="flex flex-col items-start gap-3 sm:items-end">
                    <a href="{{ $catalog->inquiryUrl($service) }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-industrial px-6 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                        Hubungi Tim via WhatsApp <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                    <a href="mailto:{{ config('migas.email') }}?subject={{ rawurlencode('Diskusi '.$service['title']) }}"
                        class="text-xs font-bold text-warm underline decoration-warm/40 underline-offset-4 transition hover:text-white">
                        Kirim pertanyaan melalui email
                    </a>
                </div>
            </div>

            <div class="mt-14">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow mb-1 text-teal-700">Lanjutkan Eksplorasi</p>
                        <h2 class="font-display text-2xl font-extrabold text-navy">Topik Terkait</h2>
                    </div>
                    <a href="{{ route('services.index', ['category' => $reliabilityCategory]) }}" class="text-xs font-bold text-industrial hover:underline">
                        Lihat semua {{ $category['title'] }} &rarr;
                    </a>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    @foreach($related as $rel)
                        <a href="{{ route('services.show', $rel['slug']) }}" class="group flex items-center justify-between gap-3 rounded-md border border-slate-200 bg-white p-5 text-sm font-bold text-navy transition hover:border-navy">
                            <span class="group-hover:text-industrial">{{ $rel['title'] }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-industrial"></i>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    <a href="{{ route('home', ['return' => 'home']) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 transition hover:text-navy">
                        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                        Kembali ke beranda
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

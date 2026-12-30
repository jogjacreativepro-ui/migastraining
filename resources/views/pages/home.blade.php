@extends('layouts.app')

@section('content')
<main>
    {{-- HERO: Preserved Cinematic Video Backdrop --}}
    <section id="home" class="cinematic-hero relative isolate overflow-hidden bg-navy" aria-labelledby="hero-headline">
        <picture class="hero-poster" aria-hidden="true">
            <source media="(max-width: 767px)" srcset="{{ asset('assets/images/refinery-cinematic-mobile.jpg') }}" type="image/jpeg">
            <img class="hero-backdrop" src="{{ asset('assets/images/refinery-cinematic-poster.jpg') }}" width="1920" height="1080" alt="" fetchpriority="high" decoding="async">
        </picture>
        <video class="hero-video" autoplay muted loop playsinline webkit-playsinline preload="metadata"
            poster="{{ asset('assets/images/refinery-cinematic-poster.jpg') }}"
            data-mobile-poster="{{ asset('assets/images/refinery-cinematic-mobile.jpg') }}"
            width="1920" height="1080" aria-hidden="true" tabindex="-1" disablepictureinpicture disableremoteplayback>
            <source data-src="{{ asset('assets/videos/refinery-cinematic.mp4') }}" data-mobile-src="{{ asset('assets/videos/refinery-cinematic-mobile.mp4') }}" type="video/mp4">
        </video>
        <div class="cinematic-shade" aria-hidden="true"></div>
        <div class="hero-content relative mx-auto flex max-w-7xl items-center px-6 lg:px-8">
            <div class="hero-copy text-white" lang="en">
                <p class="hero-eyebrow text-warm">OIL &amp; GAS / PROFESSIONAL TRAINING</p>
                <h1 id="hero-headline" class="hero-headline font-extrabold">
                    <span>BUILDING EXPERTISE.</span>
                    <span>DRIVING ENERGY.</span>
                </h1>
                <p class="hero-description text-slate-200">Professional Oil &amp; Gas Training for the Next Generation of Industry Experts.</p>
                <div class="hero-actions flex flex-wrap gap-4">
                    <a href="{{ route('programs.index') }}" class="hero-cta hero-cta-primary inline-flex items-center justify-center bg-industrial font-bold text-white">Explore Training</a>
                    <a href="#programs" class="hero-cta hero-cta-secondary inline-flex items-center justify-center border border-white/50 font-bold text-white">Discover Our Programs</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Learning Pathways: Pure Swiss Editorial Spread --}}
    <section class="relative overflow-x-clip border-b border-slate-200 bg-[#F5F9FC] pt-16 pb-16 sm:pt-20 sm:pb-20 lg:pt-24 lg:pb-24" aria-labelledby="pathway-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Upper Spread: Editorial Typography + Unboxed Living Studio Portrait on Baseline --}}
            <div class="reveal grid grid-cols-1 items-end gap-8 border-b border-navy/15 lg:grid-cols-12 lg:gap-10">
                <div class="min-w-0 pb-4 lg:col-span-5 lg:pb-12">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500">
                        Jalur Belajar
                    </p>
                    <h2 id="pathway-heading" class="mt-3 font-display text-3xl font-extrabold leading-[1.08] tracking-[-0.03em] text-navy sm:text-4xl lg:text-[2.65rem]">
                        Dari kebutuhan teknis ke pembelajaran terarah.
                    </h2>
                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-600 sm:text-[15px]">
                        Materi disusun dari praktik operasional dan pemeliharaan peralatan industri, mengikuti silabus resmi yang ditinjau pengajar.
                    </p>
                    <a href="{{ route('programs.index') }}"
                        class="mt-7 inline-flex items-center gap-2 border-b border-navy pb-1 text-xs font-bold tracking-wide text-navy transition-colors duration-200 hover:border-industrial hover:text-industrial">
                        <span>Jelajahi seluruh katalog ({{ $stats['programs'] }} program)</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0"></i>
                    </a>
                </div>

                <div class="min-w-0 select-none lg:col-span-7">
                    <div class="living-portrait-editorial" data-living-portrait data-pose="0">
                        <img
                            src="{{ asset('assets/images/migas-practitioners.jpg') }}?v=2"
                            alt="Praktisi dan Instruktur MIGAS Training mengenakan wearpack biru navy dan helm keselamatan"
                            width="1344"
                            height="756"
                            loading="eager"
                            decoding="async"
                            class="living-frame living-frame--base"
                        >
                        <img
                            src="{{ asset('assets/images/migas-practitioners-active.jpg') }}?v=2"
                            alt=""
                            aria-hidden="true"
                            width="1344"
                            height="756"
                            loading="eager"
                            decoding="async"
                            class="living-frame living-frame--alt"
                        >
                    </div>
                </div>
            </div>

            {{-- Lower Spread: Oversized Typographic Selector + Single Calm Detail Pane --}}
            @php
                $learningPathways = [
                    [
                        'id' => 'public',
                        'label' => 'Public Training',
                        'title' => 'Pilih Program & Jadwal Terbuka',
                        'desc' => 'Lihat delapan topik kompetensi industri, pelajari cakupan silabus resmi, cek rencana jadwal kelas terdekat, lalu kirim daftar minat peserta.',
                        'meta_left_label' => 'Format kelas',
                        'meta_left_value' => 'Daring, Tatap Muka & Hybrid',
                        'meta_right_label' => 'Cakupan materi',
                        'meta_right_value' => $stats['programs'].' Program Industri Aktif',
                        'cta' => 'Lihat Jadwal Public Training',
                        'href' => route('public-training'),
                    ],
                    [
                        'id' => 'inhouse',
                        'label' => 'In-House',
                        'title' => 'Rancang Pelatihan Khusus Tim',
                        'desc' => 'Diskusikan kebutuhan teknis perusahaan bersama tim pengajar—menyesuaikan sektor operasi, komposisi peserta, lokasi, hingga target kompetensi tim.',
                        'meta_left_label' => 'Penyesuaian',
                        'meta_left_value' => 'Silabus, Lokasi & Jadwal Tim',
                        'meta_right_label' => 'Diperuntukkan bagi',
                        'meta_right_value' => 'Perusahaan & Divisi Operasi',
                        'cta' => 'Konsultasi Program In-House',
                        'href' => route('in-house'),
                    ],
                    [
                        'id' => 'guest',
                        'label' => 'Guest Lecture',
                        'title' => 'Berbagi Pengetahuan di Kampus & Asosiasi',
                        'desc' => 'Institusi pendidikan, himpunan profesi, atau komunitas teknik dapat mengajukan kuliah tamu dan sesi diskusi praktik keandalan industri.',
                        'meta_left_label' => 'Bentuk kegiatan',
                        'meta_left_value' => 'Kuliah Tamu & Knowledge Sharing',
                        'meta_right_label' => 'Diperuntukkan bagi',
                        'meta_right_value' => 'Universitas & Asosiasi Teknik',
                        'cta' => 'Ajukan Sesi Guest Lecture',
                        'href' => route('contact', ['type' => 'guest-lecture']),
                    ],
                ];
            @endphp

            <div class="reveal grid grid-cols-1 gap-8 pt-10 lg:grid-cols-12 lg:items-start lg:gap-10 lg:pt-12" data-pathway-switcher>
                {{-- Left (5 cols): Pure Typographic Tab Selector with Vertical Scroll Rail --}}
                <div class="min-w-0 lg:col-span-5">
                    <div class="mb-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">
                                Pilih format
                            </p>
                            <span aria-hidden="true" class="text-slate-300">&middot;</span>
                            <span class="text-[11px] font-medium text-slate-400">Gulir atau klik</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span data-pathway-counter class="font-display text-[11px] font-bold text-slate-500 tabular-nums">
                                01 / 03
                            </span>
                            <div class="inline-flex items-center gap-1">
                                <button type="button" data-pathway-prev aria-label="Format sebelumnya"
                                    class="grid h-7 w-7 cursor-pointer place-items-center rounded-md border border-navy/15 bg-white/70 text-navy transition-[border-color,background-color,color,opacity,transform] duration-150 hover:border-navy hover:bg-white enabled:active:scale-[0.96] disabled:cursor-not-allowed disabled:opacity-30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial">
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m18 15-6-6-6 6" />
                                    </svg>
                                </button>
                                <button type="button" data-pathway-next aria-label="Format berikutnya"
                                    class="grid h-7 w-7 cursor-pointer place-items-center rounded-md border border-navy/15 bg-white/70 text-navy transition-[border-color,background-color,color,opacity,transform] duration-150 hover:border-navy hover:bg-white enabled:active:scale-[0.96] disabled:cursor-not-allowed disabled:opacity-30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial">
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pathway-rail-wrap" data-pathway-rail style="--pathway-index: 0;">
                        <div aria-hidden="true" class="pathway-rail-track">
                            <span class="pathway-rail-thumb"></span>
                        </div>
                        <div role="tablist" aria-label="Format jalur belajar" class="flex flex-col items-start gap-1">
                            @foreach($learningPathways as $idx => $item)
                                <button
                                    type="button"
                                    role="tab"
                                    id="pathway-tab-{{ $item['id'] }}"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="pathway-panel-{{ $item['id'] }}"
                                    tabindex="{{ $idx === 0 ? '0' : '-1' }}"
                                    class="pathway-tab">
                                    <span>{{ $item['label'] }}</span>
                                    <i data-lucide="arrow-right" class="pathway-tab-arrow h-4 w-4 shrink-0" aria-hidden="true"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Right (7 cols): Single Focused Editorial Detail Panel --}}
                <div class="min-w-0 lg:col-span-7">
                    @foreach($learningPathways as $idx => $item)
                        <div
                            role="tabpanel"
                            id="pathway-panel-{{ $item['id'] }}"
                            aria-labelledby="pathway-tab-{{ $item['id'] }}"
                            class="pathway-panel"
                            @if($idx !== 0) hidden @endif>
                            <h3 class="font-display text-xl font-bold tracking-tight text-navy sm:text-2xl">
                                {{ $item['title'] }}
                            </h3>
                            <p class="mt-3 max-w-xl text-sm leading-7 text-slate-600 sm:text-[15px]">
                                {{ $item['desc'] }}
                            </p>

                            <dl class="mt-6 grid max-w-xl grid-cols-1 gap-4 border-y border-navy/12 py-4 sm:grid-cols-2 sm:gap-8">
                                <div class="min-w-0">
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $item['meta_left_label'] }}</dt>
                                    <dd class="mt-1 text-sm font-semibold text-navy">{{ $item['meta_left_value'] }}</dd>
                                </div>
                                <div class="min-w-0">
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $item['meta_right_label'] }}</dt>
                                    <dd class="mt-1 text-sm font-semibold text-navy">{{ $item['meta_right_value'] }}</dd>
                                </div>
                            </dl>

                            <div class="mt-6">
                                <a href="{{ $item['href'] }}"
                                    class="inline-flex items-center gap-2.5 rounded-md bg-navy px-6 py-3 text-xs font-bold tracking-wide text-white transition-[background-color,transform] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:bg-industrial motion-safe:active:scale-[0.96] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial">
                                    <span>{{ $item['cta'] }}</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Programs Carousel --}}
    @php $catalogCms = $homeContent['catalog']; @endphp
    <section id="programs" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-22">
        <div class="reveal mb-8 flex flex-col justify-between gap-5 border-b border-slate-200 pb-6 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">{{ $catalogCms['eyebrow'] }}</p>
                <h2 class="section-title max-w-2xl">{{ $catalogCms['title'] }}</h2>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <span class="hidden text-xs font-semibold text-slate-500 tabular-nums sm:inline">
                    {{ $featuredPrograms->count() }} program tersedia
                </span>
                <a href="{{ route('programs.index') }}" class="inline-flex shrink-0 items-center gap-2 rounded-md border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-navy transition hover:border-navy hover:bg-navy hover:text-white">
                    {{ $catalogCms['cta_label'] }} <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        <x-program-carousel
            :program-items="$featuredPrograms"
            :autoplay="(bool) $catalogCms['autoplay']"
            :autoplay-interval="(int) $catalogCms['autoplay_interval']"
        />
    </section>

    {{-- Featured Spotlight Editorial Index --}}
    @if($featuredPrograms->isNotEmpty())
        <section class="pg-feat-spot py-18 lg:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[minmax(260px,1fr)_1.85fr] lg:items-start lg:px-8">
                <div class="reveal lg:sticky lg:top-28">
                    <p class="font-display text-xs font-extrabold uppercase tracking-[0.16em] text-warm">Topik prioritas</p>
                    <h2 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Delapan Topik Pelatihan Prioritas.
                    </h2>
                    <p class="mt-4 max-w-sm text-sm leading-7 text-slate-300">
                        Jadwal, biaya, durasi, kuota, dan informasi sertifikat hanya ditampilkan setelah dikonfirmasi.
                    </p>
                    <a href="{{ route('public-training') }}"
                        class="mt-7 inline-flex items-center gap-2 rounded-md bg-industrial px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-600">
                        Lihat Jadwal Resmi <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>

                <ol class="pg-feat-list reveal">
                    @foreach($featuredPrograms->take(4) as $index => $program)
                        <li>
                            <a href="{{ route('programs.show', $program->slug) }}" class="pg-feat-row">
                                <span class="pg-feat-num tabular-nums" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
                                <span class="pg-feat-main">
                                    <span class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-warm">
                                        PROGRAM #{{ str_pad((string) $program->number, 2, '0', STR_PAD_LEFT) }} &middot; {{ $program->category }}
                                    </span>
                                    <span class="font-display text-lg font-bold leading-snug text-white sm:text-xl">{{ $program->title }}</span>
                                    <span class="text-xs text-slate-300 sm:text-sm">{{ $program->subtitle }}</span>
                                </span>
                                <span class="pg-feat-go" aria-hidden="true">
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- Learning Approach: Swiss Editorial Typography & Live Statistics --}}
    @php
        $approachCms = $homeContent['approach'];
        $approachStatValues = [
            (int) $stats['programs'],
            (int) $stats['instructors'],
            (int) $stats['completed'],
        ];
    @endphp
    <section id="approach" data-approach-section class="approach-section bg-white py-20 sm:py-26 lg:py-32" aria-labelledby="approach-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Editorial Masthead --}}
            <div class="approach-reveal grid grid-cols-1 gap-5 lg:grid-cols-12 lg:items-end lg:gap-12">
                <div class="min-w-0 lg:col-span-7">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500">
                        {{ $approachCms['eyebrow'] }}
                    </p>
                    <h2 id="approach-heading" class="mt-3.5 font-display text-[clamp(1.95rem,4vw,3.25rem)] font-extrabold leading-[1.06] tracking-[-0.035em] text-navy">
                        {{ $approachCms['title_line_1'] }}<br>{{ $approachCms['title_line_2'] }}
                    </h2>
                </div>

                <p class="min-w-0 max-w-md text-sm leading-[1.7] text-slate-600 [text-wrap:pretty] sm:text-base lg:col-span-5 lg:justify-self-end lg:pb-1">
                    {{ $approachCms['lead'] }}
                </p>
            </div>

            {{-- Monumental Statistics Strip (Zero Card Boxes) --}}
            <dl class="approach-stats approach-reveal mt-12 grid grid-cols-1 divide-y divide-navy/12 border-y border-navy/15 sm:mt-16 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                @foreach($approachCms['stats'] as $statIdx => $statMeta)
                    @php $statValue = $approachStatValues[$statIdx] ?? 0; @endphp
                    <div class="approach-stat">
                        <dd class="approach-stat-num font-display font-extrabold leading-none tracking-[-0.04em] text-navy tabular-nums" data-approach-count="{{ $statValue }}">
                            {{ $statValue }}
                        </dd>
                        <dt class="mt-3.5">
                            <span class="approach-stat-label block text-sm font-bold text-navy">{{ $statMeta['label'] }}</span>
                            <span class="mt-1 block text-xs leading-[1.6] text-slate-500">{{ $statMeta['note'] }}</span>
                        </dt>
                    </div>
                @endforeach
            </dl>

            {{-- 3-Row Minimalist Editorial Index (Solid Navy Ink Sweep on Hover) --}}
            <ul class="approach-rows divide-y divide-navy/12 border-b border-navy/12">
                @foreach($approachCms['rows'] as $rowIndex => $rowItem)
                    <li class="approach-row grid grid-cols-1 gap-1.5 md:grid-cols-12 md:items-baseline md:gap-8" style="--item-index: {{ $rowIndex }};">
                        <h3 class="approach-row-title font-display text-lg font-extrabold leading-[1.25] tracking-[-0.02em] text-navy sm:text-xl md:col-span-4">
                            {{ $rowItem['title'] }}
                        </h3>
                        <p class="approach-row-desc text-sm leading-[1.65] text-slate-600 [text-wrap:pretty] sm:text-[15px] md:col-span-8">
                            {{ $rowItem['desc'] }}
                        </p>
                    </li>
                @endforeach
            </ul>

            {{-- Quiet Closing Action Row --}}
            <div class="approach-reveal approach-foot mt-8 flex flex-wrap items-center justify-between gap-4">
                <p class="text-xs leading-5 text-slate-500 sm:text-[13px]">
                    {{ $approachCms['footer_note'] }}
                </p>

                <a href="{{ route('programs.index') }}" class="approach-cta-link inline-flex items-center gap-2 text-xs font-extrabold tracking-wide text-navy sm:text-[13px]">
                    <span>{{ $approachCms['cta_label'] }}</span>
                    <i data-lucide="arrow-right" class="approach-cta-arrow h-4 w-4 shrink-0"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- In-House Three-Step Path --}}
    @php $inhouseCms = $homeContent['inhouse']; @endphp
    <section id="inhouse" class="pg-drives py-18 lg:py-24">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal grid gap-6 lg:grid-cols-[1.25fr_1fr] lg:items-end">
                <div>
                    <p class="font-display text-xs font-extrabold uppercase tracking-[0.16em] text-warm">{{ $inhouseCms['eyebrow'] }}</p>
                    <h2 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        {{ $inhouseCms['title'] }}
                    </h2>
                </div>
                <p class="text-sm leading-7 text-slate-300 sm:text-base">
                    {{ $inhouseCms['lead'] }}
                </p>
            </div>

            <ol class="reveal pg-drives-path mt-12 -mx-4 grid border-t border-white/15 lg:-mx-7 lg:grid-cols-3 lg:divide-x lg:divide-white/12">
                @foreach($inhouseCms['steps'] as $stepIdx => $stepItem)
                    <li class="pg-drives-step border-t border-white/15 first:border-t-0 lg:border-t-0">
                        <span class="pg-drives-num block font-display text-2xl font-extrabold text-warm tabular-nums">{{ sprintf('%02d', $stepIdx + 1) }}</span>
                        <h3 class="pg-drives-title mt-3 font-display text-xl font-bold text-white">{{ $stepItem['title'] }}</h3>
                        <p class="pg-drives-desc mt-2 text-sm leading-7 text-slate-300">{{ $stepItem['desc'] }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="reveal mt-8 flex flex-wrap gap-3 lg:mt-10">
                <a href="{{ route('in-house') }}" class="group inline-flex items-center gap-2 rounded-md bg-industrial px-5 py-3 text-sm font-bold text-white transition-[background-color,transform] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:-translate-y-0.5 hover:bg-blue-600 active:scale-[0.96] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                    <span>{{ $inhouseCms['primary_cta'] }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 transition-transform duration-200 ease-out group-hover:translate-x-1"></i>
                </a>
                <a href="{{ route('contact', ['type' => 'inhouse']) }}" class="inline-flex items-center gap-2 rounded-md border border-white/30 px-5 py-3 text-sm font-semibold text-white transition-[background-color,border-color,color,transform] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:-translate-y-0.5 hover:border-white hover:bg-white hover:text-navy active:scale-[0.96] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                    {{ $inhouseCms['secondary_cta'] }}
                </a>
            </div>
        </div>
    </section>

    {{-- Instructors & Practitioner Standards (Clean Editorial, Zero Images) --}}
    @php $instructorsCms = $homeContent['instructors']; @endphp
    <section id="instructors" data-instructors-section class="instructors-section border-b border-slate-200 bg-mist py-20 sm:py-24 lg:py-28" aria-labelledby="instructors-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-start lg:gap-14">
                {{-- Left (5 cols): Calm Editorial Lead --}}
                <div class="instructors-lead min-w-0 lg:sticky lg:top-28 lg:col-span-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500">
                        {{ $instructorsCms['eyebrow'] }}
                    </p>
                    <h2 id="instructors-heading" class="mt-3.5 font-display text-[clamp(1.9rem,3.6vw,2.85rem)] font-extrabold leading-[1.08] tracking-[-0.03em] text-navy">
                        {{ $instructorsCms['title'] }}
                    </h2>
                    <p class="mt-4 max-w-md text-sm leading-[1.7] text-slate-600 [text-wrap:pretty] sm:text-[15px]">
                        {{ $instructorsCms['lead'] }}
                    </p>

                    @if($instructors->isNotEmpty())
                        <p class="mt-5 text-xs font-semibold text-navy tabular-nums">
                            {{ $stats['instructors'] }} profil instruktur sudah tersedia untuk ditinjau.
                        </p>
                    @endif

                    <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <a href="{{ route('instructors') }}"
                            class="group inline-flex shrink-0 items-center gap-2 rounded-md bg-navy px-5 py-3 text-xs font-bold tracking-wide text-white transition-[background-color,transform] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:-translate-y-0.5 hover:bg-industrial active:scale-[0.96] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial sm:text-sm">
                            <span>{{ $instructorsCms['primary_cta'] }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 transition-transform duration-200 ease-out group-hover:translate-x-1"></i>
                        </a>
                        <a href="{{ route('contact', ['type' => $instructors->isNotEmpty() ? 'guest-lecture' : 'inhouse']) }}"
                            class="instructors-text-link inline-flex items-center gap-1.5 text-xs font-bold text-navy sm:text-[13px]">
                            <span>{{ $instructors->isNotEmpty() ? $instructorsCms['secondary_cta_published'] : $instructorsCms['secondary_cta_empty'] }}</span>
                            <i data-lucide="arrow-right" class="instructors-link-arrow h-3.5 w-3.5 shrink-0"></i>
                        </a>
                    </div>
                </div>

                {{-- Right (7 cols): Text-First Roster or 4 Plain-Language Pillars (Zero Images, Zero Nested Containers) --}}
                <div class="min-w-0 lg:col-span-7">
                    @if($instructors->isNotEmpty())
                        <ul class="space-y-4">
                            @foreach($instructors as $personIndex => $person)
                                <li class="instructors-item" style="--item-index: {{ $personIndex }};">
                                    <a href="{{ route('instructors', ['id' => $person->id]) }}"
                                        class="instructors-card instructors-card--link group flex items-start gap-4 rounded-lg border border-navy/10 bg-white p-5 sm:items-center sm:gap-5 sm:p-6">
                                        <span class="instructors-badge grid h-11 w-11 shrink-0 place-items-center rounded-md bg-mist font-display text-sm font-extrabold text-navy" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#1d63c4]">
                                                {{ $person->expertise ?: 'Praktisi Industri' }}
                                            </p>
                                            <h3 class="instructors-card-title mt-1 truncate font-display text-base font-extrabold text-navy sm:text-lg">
                                                {{ $person->name }}
                                            </h3>
                                            @if($person->bio || $person->experience)
                                                <p class="mt-1.5 line-clamp-2 text-xs leading-[1.65] text-slate-600 sm:text-[13px]">
                                                    {{ $person->bio ?: $person->experience }}
                                                </p>
                                            @endif
                                        </div>
                                        <i data-lucide="arrow-up-right" class="instructors-card-arrow mt-1 h-4 w-4 shrink-0 text-slate-400 sm:mt-0"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <p class="instructors-note mt-6 border-t border-navy/10 pt-5 text-xs leading-6 text-slate-500 sm:text-[13px]">
                            {{ $instructorsCms['footer_note_published'] }}
                        </p>
                    @else
                        <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach($instructorsCms['pillars'] as $pillarIndex => $pillar)
                                <li class="instructors-item" style="--item-index: {{ $pillarIndex }};">
                                    <div class="instructors-card h-full rounded-lg border border-navy/10 bg-white p-6">
                                        <span class="instructors-badge grid h-10 w-10 place-items-center rounded-md bg-mist text-navy" aria-hidden="true">
                                            <i data-lucide="{{ $pillar['icon'] }}" class="h-4.5 w-4.5"></i>
                                        </span>
                                        <h3 class="instructors-card-title mt-5 font-display text-base font-extrabold leading-[1.3] tracking-[-0.015em] text-navy">
                                            {{ $pillar['title'] }}
                                        </h3>
                                        <p class="mt-2 text-xs leading-[1.65] text-slate-600 [text-wrap:pretty] sm:text-[13px]">
                                            {{ $pillar['desc'] }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <p class="instructors-note mt-6 border-t border-navy/10 pt-5 text-xs leading-6 text-slate-500 sm:text-[13px]">
                            {{ $instructorsCms['footer_note_empty'] }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Articles & Participant Experience --}}
    <section id="insights" class="bg-white py-18 lg:py-24" aria-labelledby="insights-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Swiss Editorial Masthead --}}
            <div class="reveal grid grid-cols-1 gap-6 border-b border-navy/15 pb-8 lg:grid-cols-12 lg:items-end lg:gap-10">
                <div class="min-w-0 lg:col-span-7">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500">Artikel</p>
                    <h2 id="insights-heading" class="mt-3 font-display text-3xl font-extrabold leading-[1.08] tracking-[-0.03em] text-navy sm:text-4xl lg:text-[2.65rem]">
                        Bacaan teknis untuk praktisi industri.
                    </h2>
                </div>
                <div class="flex min-w-0 flex-col items-start gap-4 lg:col-span-5 lg:items-end">
                    @if($publishedArticles->isEmpty())
                        <p class="text-sm leading-6 text-slate-500 lg:text-right">
                            Topik berikut merupakan daftar usulan redaksi yang sedang menunggu tinjauan instruktur sebelum diterbitkan.
                        </p>
                    @else
                        <p class="text-sm leading-6 text-slate-600 lg:text-right">
                            Catatan lapangan, panduan keandalan peralatan, dan analisis teknis yang ditinjau tim pengajar.
                        </p>
                    @endif
                    <a href="{{ route('insights') }}"
                        class="inline-flex shrink-0 items-center gap-2 border-b border-navy pb-1 text-xs font-bold tracking-wide text-navy transition-colors duration-200 hover:border-industrial hover:text-industrial">
                        <span>Lihat semua artikel</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0"></i>
                    </a>
                </div>
            </div>

            {{-- Editorial Ruled Article Index (7 cols) + Live Synced Photo Stage (5 cols) --}}
            @php
                $articleItems = $publishedArticles->isNotEmpty()
                    ? $publishedArticles->map(fn ($article) => [
                        'url' => route('articles.show', $article->slug),
                        'image' => \App\Support\Formatters::safeAssetOrUrl($article->image) ?: asset('assets/images/services/plant.jpg'),
                        'alt' => $article->title,
                        'category' => $article->category,
                        'date' => $article->published_at->format('d M Y'),
                        'title' => $article->title,
                        'excerpt' => $article->excerpt ?: 'Pembahasan teknis terstruktur seputar keandalan aset dan praktik pemeliharaan industri.',
                        'cta' => 'Baca artikel',
                    ])->values()
                    : collect($proposedInsights)->map(fn ($topic) => [
                        'url' => route('insights', ['category' => $topic['category']]),
                        'image' => $topic['image'],
                        'alt' => 'Ilustrasi '.$topic['category'],
                        'category' => $topic['category'],
                        'date' => $topic['date'],
                        'title' => $topic['title'],
                        'excerpt' => $topic['excerpt'] ?? 'Rencana pembahasan praktis seputar keandalan dan pemeliharaan peralatan operasi.',
                        'cta' => 'Lihat kategori '.$topic['category'],
                    ])->values();
            @endphp

            @if($articleItems->isNotEmpty())
                <div class="reveal mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start lg:gap-12" data-article-index>
                    {{-- Left (7 cols): Pure Typographic Ruled Index --}}
                    <div class="min-w-0 lg:col-span-7">
                        <ol class="divide-y divide-navy/12 border-b border-navy/12">
                            @foreach($articleItems as $idx => $item)
                                <li>
                                    <a href="{{ $item['url'] }}"
                                        data-article-trigger
                                        data-active="{{ $idx === 0 ? 'true' : 'false' }}"
                                        class="article-index-row group grid grid-cols-1 gap-3 py-6 pl-5 transition-colors duration-200 hover:bg-mist/60 focus-visible:bg-mist/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial sm:grid-cols-[120px_minmax(0,1fr)_24px] sm:items-start sm:gap-6">
                                        <div class="min-w-0 pt-0.5">
                                            <span class="block text-[11px] font-bold uppercase tracking-[0.14em] text-industrial">
                                                {{ $item['category'] }}
                                            </span>
                                            <span class="mt-1 block text-xs text-slate-500">
                                                {{ $item['date'] }}
                                            </span>
                                        </div>

                                        <div class="min-w-0">
                                            <h3 class="font-display text-lg font-extrabold leading-snug tracking-tight text-navy transition-colors duration-200 group-hover:text-industrial sm:text-[1.3rem]">
                                                {{ $item['title'] }}
                                            </h3>
                                            <p class="mt-2 line-clamp-2 text-xs leading-6 text-slate-600 sm:text-sm">
                                                {{ $item['excerpt'] }}
                                            </p>
                                        </div>

                                        <span aria-hidden="true" class="hidden pt-1 text-slate-400 transition-[color,transform] duration-200 group-hover:text-navy motion-safe:group-hover:translate-x-0.5 motion-safe:group-hover:-translate-y-0.5 sm:block">
                                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ol>

                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                            <span>Punya studi kasus atau topik peralatan yang ingin dibahas?</span>
                            <a href="{{ route('contact') }}"
                                class="inline-flex items-center gap-1.5 font-bold text-navy underline-offset-4 transition-colors hover:text-industrial hover:underline">
                                <span>Usulkan topik artikel</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Right (5 cols): Single Calm Live-Synced Editorial Photo Stage --}}
                    <aside class="hidden min-w-0 lg:sticky lg:top-28 lg:col-span-5 lg:block" aria-label="Pratinjau artikel">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-lg bg-slate-100">
                            @foreach($articleItems as $idx => $item)
                                <img src="{{ $item['image'] }}"
                                    alt="{{ $item['alt'] }}"
                                    data-article-frame
                                    data-active="{{ $idx === 0 ? 'true' : 'false' }}"
                                    class="article-preview-frame absolute inset-0 h-full w-full object-cover outline-1 -outline-offset-1 outline-black/10"
                                    loading="lazy">
                            @endforeach
                        </div>

                        @foreach($articleItems as $idx => $item)
                            <div data-article-caption @if($idx !== 0) hidden @endif class="mt-4">
                                <div class="flex items-center justify-between gap-3 border-b border-navy/12 pb-3 text-[11px]">
                                    <span class="font-display font-bold text-navy/45 tabular-nums">
                                        {{ sprintf('%02d', $idx + 1) }} / {{ sprintf('%02d', $articleItems->count()) }}
                                    </span>
                                    <span class="font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        {{ $item['category'] }}
                                    </span>
                                </div>
                                <p class="mt-3 text-xs leading-6 text-slate-600">
                                    {{ $item['excerpt'] }}
                                </p>
                                <a href="{{ $item['url'] }}"
                                    class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-navy transition-colors hover:text-industrial">
                                    <span>{{ $item['cta'] }}</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0"></i>
                                </a>
                            </div>
                        @endforeach
                    </aside>
                </div>
            @endif
        </div>
    </section>

    {{-- Participant Experience Centerpiece Hook: Expanding Editorial Blades (#experience) --}}
    @php
        $expCms = $homeContent['experience'];
        $hasTestimonials = $testimonials->isNotEmpty();
        $defaultExperienceChapters = collect($expCms['blades'])->map(fn ($b) => [
            'type' => 'chapter',
            'tag' => $b['tag'],
            'short_title' => $b['short_title'],
            'short_meta' => $b['short_meta'],
            'headline' => $b['headline'],
            'body' => $b['body'],
            'points' => array_map(fn ($p) => [$p['title'], $p['desc']], $b['points']),
        ])->all();

        $bladeItems = $hasTestimonials
            ? $testimonials->values()->map(fn ($item) => [
                'type' => 'testimonial',
                'tag' => 'Ulasan Terverifikasi',
                'short_title' => $item->name,
                'short_meta' => $item->organization ?: 'Peserta Pelatihan',
                'quote' => $item->quote,
                'author' => $item->name,
                'org' => $item->organization ?: 'Peserta Pelatihan Industri',
                'initial' => mb_strtoupper(mb_substr($item->name, 0, 1)),
            ])->all()
            : [];

        if (count($bladeItems) < 3) {
            foreach ($defaultExperienceChapters as $chapter) {
                if (count($bladeItems) >= 3) {
                    break;
                }
                $bladeItems[] = $chapter;
            }
        }

        $bladeItems = collect($bladeItems)->values()->map(function ($item, $index) {
            $item['num'] = sprintf('%02d', $index + 1);
            return $item;
        });
    @endphp
    <section id="experience" data-experience-section class="experience-section relative isolate overflow-hidden py-22 text-white sm:py-28 lg:py-34" aria-labelledby="experience-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Centered Monumental Statement Hook --}}
            <div class="mx-auto max-w-3xl text-center">
                <p class="exp-eyebrow font-display text-[11px] font-extrabold uppercase tracking-[0.24em] text-warm">
                    {{ $expCms['eyebrow'] }}
                </p>
                <h2 id="experience-heading" class="mt-4 font-display text-[clamp(2.2rem,5.2vw,4.15rem)] font-extrabold leading-[1.03] tracking-[-0.04em] text-white">
                    @if($hasTestimonials)
                        <span class="exp-mask-line"><span class="exp-mask-inner">{{ $expCms['published_title_1'] }}</span></span>
                        <span class="exp-mask-line"><span class="exp-mask-inner">{{ rtrim($expCms['published_title_2'], '.') }}<span class="text-warm">.</span></span></span>
                    @else
                        <span class="exp-mask-line"><span class="exp-mask-inner">{{ rtrim($expCms['empty_title_1'], '.') }}<span class="text-warm">.</span></span></span>
                        <span class="exp-mask-line"><span class="exp-mask-inner">{{ rtrim($expCms['empty_title_2'], '.') }}<span class="text-warm">.</span></span></span>
                    @endif
                </h2>
                <p class="exp-sub mx-auto mt-5 max-w-xl text-sm leading-[1.75] text-slate-300 [text-wrap:pretty] sm:text-base">
                    {{ $hasTestimonials ? $expCms['published_subtitle'] : $expCms['empty_subtitle'] }}
                </p>
            </div>

            {{-- Full-Width Horizontal Expanding Editorial Blade Deck --}}
            <div class="exp-deck mt-12 sm:mt-14 lg:mt-16" data-exp-deck>
                @foreach($bladeItems as $idx => $blade)
                    <article
                        class="exp-blade"
                        data-exp-blade="{{ $idx }}"
                        data-active="{{ $idx === 0 ? 'true' : 'false' }}"
                        style="--blade-index: {{ $idx }};">
                        {{-- Native Interactive Trigger (Full collapsed shutter on desktop, compact header bar on mobile) --}}
                        <button
                            type="button"
                            class="exp-blade-trigger"
                            data-exp-trigger="{{ $idx }}"
                            aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-controls="exp-blade-body-{{ $idx }}">
                            <span class="exp-blade-num font-display font-extrabold leading-none tracking-[-0.04em] tabular-nums">
                                {{ $blade['num'] }}
                            </span>
                            <span class="exp-blade-label min-w-0 text-left">
                                <span class="exp-blade-short-title block font-display text-lg font-extrabold leading-snug tracking-[-0.02em] sm:text-xl">
                                    {{ $blade['short_title'] }}
                                </span>
                                <span class="exp-blade-short-meta mt-1 block text-xs font-medium">
                                    {{ $blade['short_meta'] }}
                                </span>
                            </span>
                            <span class="exp-blade-cue" aria-hidden="true">
                                <i data-lucide="plus" class="exp-blade-plus h-4 w-4"></i>
                            </span>
                        </button>

                        {{-- Expanded Pure-White Editorial Stage --}}
                        <div id="exp-blade-body-{{ $idx }}" class="exp-blade-body">
                            <div class="exp-blade-body-inner">
                                @if($blade['type'] === 'testimonial')
                                    <div class="flex h-full flex-col justify-between">
                                        <div class="min-w-0">
                                            <div class="flex items-center justify-between gap-4 border-b border-navy/10 pb-4">
                                                <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-[#1d63c4]">
                                                    {{ $blade['tag'] }}
                                                </span>
                                                <span class="font-display text-xs font-extrabold text-navy/35 tabular-nums">
                                                    {{ $blade['num'] }} / {{ sprintf('%02d', $bladeItems->count()) }}
                                                </span>
                                            </div>

                                            <span aria-hidden="true" class="mt-5 block font-display text-5xl font-extrabold leading-[0.75] text-industrial/25">&ldquo;</span>
                                            <blockquote class="mt-3 font-display text-xl font-bold leading-[1.45] tracking-[-0.02em] text-navy sm:text-2xl">
                                                {{ $blade['quote'] }}
                                            </blockquote>
                                        </div>

                                        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-navy/10 pt-5">
                                            <div class="flex min-w-0 items-center gap-3.5">
                                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-navy font-display text-sm font-extrabold text-warm" aria-hidden="true">
                                                    {{ $blade['initial'] }}
                                                </span>
                                                <div class="min-w-0">
                                                    <cite class="block truncate font-display text-sm font-extrabold not-italic text-navy sm:text-base">
                                                        {{ $blade['author'] }}
                                                    </cite>
                                                    <span class="block truncate text-xs text-slate-500">
                                                        {{ $blade['org'] }}
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-navy/60">
                                                <i data-lucide="shield-check" class="h-4 w-4 shrink-0 text-industrial"></i>
                                                <span>Terkonfirmasi</span>
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex h-full flex-col justify-between">
                                        <div class="min-w-0">
                                            <div class="flex items-center justify-between gap-4 border-b border-navy/10 pb-4">
                                                <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-[#1d63c4]">
                                                    {{ $blade['tag'] }}
                                                </span>
                                                <span class="font-display text-xs font-extrabold text-navy/35 tabular-nums">
                                                    {{ $blade['num'] }} / {{ sprintf('%02d', $bladeItems->count()) }}
                                                </span>
                                            </div>

                                            <h3 class="mt-6 font-display text-2xl font-extrabold leading-[1.15] tracking-[-0.03em] text-navy sm:text-[1.9rem]">
                                                {{ $blade['headline'] }}
                                            </h3>

                                            <p class="mt-3.5 max-w-xl text-sm leading-[1.75] text-slate-600 [text-wrap:pretty] sm:text-[15px]">
                                                {{ $blade['body'] }}
                                            </p>
                                        </div>

                                        <dl class="mt-8 grid grid-cols-1 gap-5 border-t border-navy/10 pt-5 sm:grid-cols-2 sm:gap-6">
                                            @foreach($blade['points'] as [$ptTitle, $ptDesc])
                                                <div class="min-w-0">
                                                    <dt class="font-display text-sm font-extrabold text-navy">
                                                        {{ $ptTitle }}
                                                    </dt>
                                                    <dd class="mt-1 text-xs leading-[1.6] text-slate-600 sm:text-[13px]">
                                                        {{ $ptDesc }}
                                                    </dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Centered Magnetic Pill Conversion Hook --}}
            <div class="exp-hook mt-12 flex flex-col items-center text-center sm:mt-14">
                <p class="text-sm font-medium text-slate-300 sm:text-[15px]">
                    {{ $expCms['hook_prompt'] }}
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3.5">
                    <a href="{{ route('public-training') }}" class="exp-pill exp-pill--primary group">
                        <span class="relative z-10 inline-flex items-center gap-2">
                            <span>{{ $expCms['primary_cta'] }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 transition-transform duration-200 ease-out group-hover:translate-x-1"></i>
                        </span>
                    </a>
                    <a href="{{ route('contact') }}" class="exp-pill exp-pill--ghost">
                        <span class="relative z-10">{{ $expCms['secondary_cta'] }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact & Location: Editorial Contact Studio + Compact Dark Map Card --}}
    @php $contactCms = $homeContent['contact']; @endphp
    <section id="location" data-contact-section class="contact-hub bg-white py-20 sm:py-24 lg:py-28" aria-labelledby="location-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
                {{-- Left (7 cols): Integrated Headline + 2 Interactive Contact Tiles + Address --}}
                <div class="min-w-0 lg:col-span-7">
                    <div class="contact-hub-reveal">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500">
                            {{ $contactCms['eyebrow'] }}
                        </p>
                        <h2 id="location-heading" class="mt-3 font-display text-[clamp(1.9rem,3.6vw,2.85rem)] font-extrabold leading-[1.08] tracking-[-0.03em] text-navy">
                            {{ $contactCms['title'] }}
                        </h2>
                        <p class="mt-3 max-w-lg text-sm leading-[1.7] text-slate-600 [text-wrap:pretty] sm:text-[15px]">
                            {{ $contactCms['lead'] }}
                        </p>
                    </div>

                    {{-- 2 Interactive Direct Channel Tiles (Solid Navy Invert on Hover) --}}
                    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <a href="{{ config('migas.whatsapp_url') }}" target="_blank" rel="noopener noreferrer"
                            class="contact-tile group" style="--tile-index: 0;">
                            <div class="flex items-center justify-between gap-3">
                                <span class="contact-tile-label text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500">{{ $contactCms['whatsapp_label'] }}</span>
                                <i data-lucide="arrow-up-right" class="contact-tile-arrow h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                            </div>
                            <p class="contact-tile-value mt-4 font-display text-lg font-extrabold tracking-[-0.02em] text-navy">
                                {{ $contactCms['whatsapp_cta'] }}
                            </p>
                            <p class="contact-tile-note mt-1.5 text-xs leading-5 text-slate-500">
                                {{ $contactCms['whatsapp_note'] }}
                            </p>
                        </a>

                        <a href="mailto:{{ config('migas.email') }}"
                            class="contact-tile group" style="--tile-index: 1;">
                            <div class="flex items-center justify-between gap-3">
                                <span class="contact-tile-label text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500">{{ $contactCms['email_label'] }}</span>
                                <i data-lucide="arrow-up-right" class="contact-tile-arrow h-4 w-4 shrink-0 text-slate-400" aria-hidden="true"></i>
                            </div>
                            <p class="contact-tile-value mt-4 break-all font-display text-base font-extrabold tracking-[-0.015em] text-navy sm:text-[17px]">
                                {{ config('migas.email') }}
                            </p>
                            <p class="contact-tile-note mt-1.5 text-xs leading-5 text-slate-500">
                                {{ $contactCms['email_note'] }}
                            </p>
                        </a>
                    </div>

                    {{-- Clean Single Address Row & Actions --}}
                    <div class="contact-hub-foot mt-7 border-t border-navy/12 pt-6">
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">
                            {{ $contactCms['address_label'] }}
                        </p>
                        <p class="mt-2 max-w-xl text-sm font-medium leading-[1.65] text-navy [text-wrap:pretty]">
                            {{ config('migas.studio_address') }}
                        </p>

                        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                            <a href="{{ route('contact') }}"
                                class="group inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-xs font-bold tracking-wide text-white transition-[background-color,transform] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:-translate-y-0.5 hover:bg-industrial active:scale-[0.96] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial sm:text-sm">
                                <span>{{ $contactCms['primary_cta'] }}</span>
                                <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 transition-transform duration-200 ease-out group-hover:translate-x-1"></i>
                            </a>

                            <button
                                type="button"
                                data-copy-address="{{ config('migas.studio_address') }}"
                                data-copied="false"
                                data-copied-label="Alamat tersalin"
                                class="contact-hub-copy inline-flex cursor-pointer items-center gap-1.5 text-xs font-bold text-navy transition-colors duration-200 hover:text-industrial focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial sm:text-[13px]">
                                <span data-copy-icon="copy" class="inline-flex shrink-0"><i data-lucide="copy" class="h-3.5 w-3.5"></i></span>
                                <span data-copy-icon="check" class="inline-flex shrink-0"><i data-lucide="check" class="h-3.5 w-3.5"></i></span>
                                <span data-copy-label aria-live="polite">Salin alamat</span>
                            </button>

                            <a href="{{ route('about') }}" class="contact-hub-link inline-flex items-center gap-1.5 text-xs font-bold text-navy sm:text-[13px]">
                                <span>{{ $contactCms['secondary_cta'] }}</span>
                                <i data-lucide="arrow-right" class="contact-hub-link-arrow h-3.5 w-3.5 shrink-0"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Right (5 cols): Compact Matte Dark-Navy Map Card --}}
                <div class="contact-hub-map min-w-0 lg:col-span-5" data-interactive-map data-map-mode="roadmap" data-map-loading="true">
                    <div class="contact-map-card rounded-2xl bg-[#0f2238] p-3.5 text-white sm:p-4">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2 px-0.5">
                            <p class="inline-flex min-w-0 items-center gap-1.5 text-xs font-bold text-white">
                                <i data-lucide="map-pin" class="h-3.5 w-3.5 shrink-0 text-warm"></i>
                                <span class="truncate">{{ config('migas.city') }}</span>
                            </p>

                            <div class="inline-flex shrink-0 items-center rounded-md border border-white/12 bg-white/[0.06] p-0.5" role="group" aria-label="Mode tampilan peta">
                                <button
                                    type="button"
                                    data-map-mode-btn="roadmap"
                                    data-map-src="{{ config('migas.maps_embed_url') }}"
                                    data-active="true"
                                    aria-pressed="true"
                                    class="location-mode-btn--dark inline-flex cursor-pointer items-center gap-1.5 rounded px-2.5 py-1 text-[11px] font-bold tracking-wide [-webkit-tap-highlight-color:transparent] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                                    <i data-lucide="map" class="h-3.5 w-3.5 shrink-0"></i>
                                    <span>Peta</span>
                                </button>
                                <button
                                    type="button"
                                    data-map-mode-btn="satellite"
                                    data-map-src="{{ config('migas.maps_embed_satellite_url') }}"
                                    data-active="false"
                                    aria-pressed="false"
                                    class="location-mode-btn--dark inline-flex cursor-pointer items-center gap-1.5 rounded px-2.5 py-1 text-[11px] font-bold tracking-wide [-webkit-tap-highlight-color:transparent] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                                    <i data-lucide="layers" class="h-3.5 w-3.5 shrink-0"></i>
                                    <span>Satelit</span>
                                </button>
                            </div>
                        </div>

                        <div class="location-map-viewport relative h-[270px] w-full overflow-hidden rounded-xl bg-[#162d47] outline-1 -outline-offset-1 outline-white/10 sm:h-[300px]">
                            <div class="location-map-loader absolute inset-0 z-10 flex items-center justify-center" aria-hidden="true">
                                <span class="inline-flex items-center gap-2 rounded-md border border-navy/12 bg-white/95 px-3 py-1.5 text-[11px] font-bold text-navy shadow-xs">
                                    <i data-lucide="map-pin" class="h-3.5 w-3.5 text-industrial"></i>
                                    <span>Memuat peta lokasi…</span>
                                </span>
                            </div>
                            <iframe
                                data-map-iframe
                                class="location-map-iframe absolute inset-0 h-full w-full border-0"
                                src="{{ config('migas.maps_embed_url') }}"
                                title="Peta lokasi {{ config('migas.company') }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                        </div>

                        <div class="mt-3 flex items-center justify-between gap-3 px-0.5 text-xs">
                            <span class="truncate font-medium text-slate-300">{{ config('migas.company') }}</span>
                            <a href="{{ config('migas.maps_directions_url') }}" target="_blank" rel="noopener noreferrer"
                                class="group inline-flex shrink-0 items-center gap-1 font-bold text-warm transition-colors duration-200 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                                <span>{{ $contactCms['directions_label'] }}</span>
                                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 ease-out group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@props(['isHomePage' => false])

<footer id="{{ $isHomePage ? 'contact' : 'site-footer' }}" class="border-t border-white/10 bg-[#091829] text-white">
    <div class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8 lg:pt-14">
        {{-- Navy Spotlight CTA Banner --}}
        <div class="relative isolate overflow-hidden rounded-3xl border border-white/12 bg-gradient-to-br from-[#122e4d] via-[#142B45] to-[#0c1f34] px-6 py-14 text-center text-white shadow-2xl sm:px-12 sm:py-18 lg:py-20">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_75%_60%_at_50%_-5%,rgba(36,120,234,0.34),transparent_68%)]"></div>
                <div class="absolute inset-0 opacity-35 [background-image:repeating-linear-gradient(100deg,transparent_0,transparent_44px,rgba(255,255,255,0.06)_45px,rgba(19,185,173,0.04)_62px,transparent_64px)] [mask-image:radial-gradient(ellipse_80%_75%_at_50%_10%,black,transparent_85%)]"></div>
                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#0b1b2e]/90 to-transparent"></div>
            </div>

            <h2 class="mx-auto max-w-2xl font-display text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">
                Siap Meningkatkan Kompetensi &amp; Keandalan Tim Anda?
            </h2>
            <div class="mt-7 flex justify-center">
                <a href="{{ route('programs.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-warm px-6 py-3 text-xs font-extrabold text-navy shadow-sm transition hover:bg-amber-300 sm:text-sm">
                    <span>Jelajahi Program</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </div>

        {{-- Brand + 3 Navigation Columns --}}
        <div class="grid gap-10 pt-14 pb-12 sm:grid-cols-2 lg:grid-cols-[1.5fr_repeat(3,minmax(0,1fr))] lg:gap-10 lg:pt-16 lg:pb-14">
            <div>
                <a href="{{ $isHomePage ? route('home') : route('home', ['return' => 'home']) }}" class="inline-flex items-center transition hover:opacity-90" aria-label="Beranda JCP MIGAS Training">
                    <img src="{{ asset('assets/images/jcp-migas-logo-dark.png') }}"
                        alt="JCP MIGAS Training"
                        class="h-12 w-auto max-w-[230px] object-contain">
                </a>
                <p class="mt-4 max-w-xs text-xs leading-6 text-slate-300 sm:text-[13px]">
                    Pelatihan minyak, gas, keandalan aset, dan pemeliharaan peralatan industri untuk tim operasional dan praktisi teknik.
                </p>
                <div class="mt-6 flex items-center gap-3">
                    <a href="{{ config('migas.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp"
                        class="group grid h-10 w-10 place-items-center rounded-xl border border-white/12 bg-white/[0.03] text-slate-300 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition-[background-color,border-color,color,transform,box-shadow] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:border-white/30 hover:bg-white/[0.09] hover:text-white hover:shadow-[0_8px_20px_-8px_rgba(0,0,0,0.6),inset_0_1px_0_rgba(255,255,255,0.14)] motion-safe:hover:-translate-y-0.5 motion-safe:active:scale-[0.96] active:duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                        <svg aria-hidden="true" class="h-5 w-5 transition-transform duration-200 ease-out motion-safe:group-hover:scale-105" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.42 16.38A8.75 8.75 0 1 1 7.62 19.58L3.75 20.25Z" />
                            <path fill="currentColor" stroke="none" d="M9.55 7.95c.25 0 .48.14.6.35l.65 1.4c.11.24.08.52-.1.7l-.55.65c-.14.17-.16.4-.05.6.5.95 1.3 1.75 2.25 2.25.2.11.43.09.6-.05l.65-.55c.18-.18.46-.21.7-.1l1.4.65c.21.12.35.35.35.6v.6c0 .72-.62 1.25-1.3 1.15-3.55.35-7.3-3.4-6.95-6.95-.1-.68.43-1.3 1.15-1.3Z" />
                        </svg>
                    </a>
                    <a href="mailto:{{ config('migas.email') }}" aria-label="Email" title="Email"
                        class="group grid h-10 w-10 place-items-center rounded-xl border border-white/12 bg-white/[0.03] text-slate-300 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition-[background-color,border-color,color,transform,box-shadow] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:border-white/30 hover:bg-white/[0.09] hover:text-white hover:shadow-[0_8px_20px_-8px_rgba(0,0,0,0.6),inset_0_1px_0_rgba(255,255,255,0.14)] motion-safe:hover:-translate-y-0.5 motion-safe:active:scale-[0.96] active:duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                        <svg aria-hidden="true" class="h-5 w-5 transition-transform duration-200 ease-out motion-safe:group-hover:scale-105" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2.75" y="4.75" width="18.5" height="14.5" rx="3" />
                            <path d="M5.75 8.25 10.65 11.8a2.3 2.3 0 0 0 2.7 0l4.9-3.55" />
                        </svg>
                    </a>
                    <a href="{{ config('migas.maps_directions_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Google Maps" title="Lokasi di Google Maps"
                        class="group grid h-10 w-10 place-items-center rounded-xl border border-white/12 bg-white/[0.03] text-slate-300 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] transition-[background-color,border-color,color,transform,box-shadow] duration-200 ease-out [-webkit-tap-highlight-color:transparent] hover:border-white/30 hover:bg-white/[0.09] hover:text-white hover:shadow-[0_8px_20px_-8px_rgba(0,0,0,0.6),inset_0_1px_0_rgba(255,255,255,0.14)] motion-safe:hover:-translate-y-0.5 motion-safe:active:scale-[0.96] active:duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                        <svg aria-hidden="true" class="h-5 w-5 transition-transform duration-200 ease-out motion-safe:group-hover:scale-105" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19.5 10.25c0 4.65-4.7 9.2-6.62 10.78a1.4 1.4 0 0 1-1.76 0C9.2 19.45 4.5 14.9 4.5 10.25a7.5 7.5 0 1 1 15 0Z" />
                            <circle cx="12" cy="10.25" r="2.65" />
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="font-display text-xs font-extrabold uppercase tracking-wider text-warm sm:text-[13px]">Program</h3>
                <nav class="mt-4 flex flex-col items-start gap-2.5 text-xs text-slate-300 sm:text-[13px]" aria-label="Navigasi program">
                    <a class="transition hover:text-white" href="{{ route('programs.index') }}">Program Pelatihan</a>
                    <a class="transition hover:text-white" href="{{ route('public-training') }}">Jadwal Public Training</a>
                    <a class="transition hover:text-white" href="{{ route('in-house') }}">Pelatihan In-House</a>
                    <a class="transition hover:text-white" href="{{ route('services.index', ['category' => 'services']) }}">Layanan Reliability</a>
                </nav>
            </div>

            <div>
                <h3 class="font-display text-xs font-extrabold uppercase tracking-wider text-warm sm:text-[13px]">Bantuan</h3>
                <nav class="mt-4 flex flex-col items-start gap-2.5 text-xs text-slate-300 sm:text-[13px]" aria-label="Navigasi bantuan">
                    <a class="transition hover:text-white" href="{{ route('contact') }}">Hubungi Kami</a>
                    <a class="transition hover:text-white" href="{{ route('about') }}">Tentang &amp; FAQ</a>
                    <a class="break-all transition hover:text-white" href="mailto:{{ config('migas.email') }}">{{ config('migas.email') }}</a>
                </nav>
            </div>

            <div>
                <h3 class="font-display text-xs font-extrabold uppercase tracking-wider text-warm sm:text-[13px]">Informasi</h3>
                <nav class="mt-4 flex flex-col items-start gap-2.5 text-xs text-slate-300 sm:text-[13px]" aria-label="Navigasi informasi">
                    <a class="transition hover:text-white" href="{{ route('instructors') }}">Instruktur</a>
                    <a class="transition hover:text-white" href="{{ route('insights') }}">Artikel</a>
                    <a class="transition hover:text-white" href="{{ route('privacy') }}">Kebijakan Privasi</a>
                </nav>
            </div>
        </div>
    </div>

    {{-- Giant Fading Brand Wordmark --}}
    <div aria-hidden="true" class="relative mx-auto max-w-7xl overflow-hidden px-4 pt-2 select-none sm:px-6 lg:px-8">
        <span class="migas-liquid-wordmark block text-center font-display text-[clamp(2.75rem,11.2vw,9.25rem)] font-extrabold leading-[0.86] tracking-[-0.055em] whitespace-nowrap">
            MIGAS Training
        </span>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[48%] bg-gradient-to-t from-[#091829] via-[#091829]/85 to-transparent"></div>
    </div>
</footer>

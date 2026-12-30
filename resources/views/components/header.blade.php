@props([
    'isHomePage' => false,
    'reliabilityCategory' => '',
    'service' => null,
])

@php
    $catalog = app(\App\Services\ReliabilityCatalog::class);
    $navigationCategories = $catalog->categories();
    $navigationItems = collect($catalog->items());

    $primaryLinks = [
        [
            'label' => 'Program',
            'mobileLabel' => 'Program Pelatihan',
            'href' => route('programs.index'),
            'icon' => 'book-open',
            'active' => request()->routeIs('programs.*'),
        ],
        [
            'label' => 'Jadwal',
            'mobileLabel' => 'Jadwal Public Training',
            'href' => route('public-training'),
            'icon' => 'calendar',
            'active' => request()->routeIs('public-training'),
        ],
        [
            'label' => 'In-House',
            'mobileLabel' => 'Pelatihan In-House',
            'href' => route('in-house'),
            'icon' => 'building-2',
            'active' => request()->routeIs('in-house'),
        ],
    ];

    $secondaryLinks = [
        [
            'label' => 'Instruktur',
            'mobileLabel' => 'Instruktur & Praktisi',
            'href' => route('instructors'),
            'icon' => 'award',
            'active' => request()->routeIs('instructors'),
        ],
        [
            'label' => 'Artikel',
            'mobileLabel' => 'Artikel Industri',
            'href' => route('insights'),
            'icon' => 'file-text',
            'active' => request()->routeIs('insights') || request()->routeIs('articles.*'),
        ],
        [
            'label' => 'Tentang',
            'mobileLabel' => 'Tentang & FAQ',
            'href' => route('about'),
            'icon' => 'info',
            'active' => request()->routeIs('about'),
        ],
    ];

    $categoryMeta = [
        'services' => ['desc' => 'Analisis kondisi & strategi keandalan aset', 'icon' => 'shield-check'],
        'technology' => ['desc' => 'Pemantauan & teknologi peralatan industri', 'icon' => 'sliders-horizontal'],
        'competency' => ['desc' => 'Pengembangan kompetensi & jalur sertifikasi', 'icon' => 'award'],
    ];

    $serviceLinks = [];
    foreach ($navigationCategories as $key => $category) {
        $serviceLinks[] = [
            'key' => $key,
            'label' => $category['title'],
            'desc' => $categoryMeta[$key]['desc'] ?? $category['eyebrow'],
            'icon' => $categoryMeta[$key]['icon'] ?? 'layers',
            'count' => $navigationItems->where('category', $key)->count(),
            'href' => route('services.index', ['category' => $key]),
        ];
    }

    $isServicesActive = request()->routeIs('services.*') || $reliabilityCategory !== '';
    $homeReturnUrl = $isHomePage ? route('home') : route('home', ['return' => 'home']);
@endphp

<header id="site-header" class="{{ $isHomePage ? 'fixed inset-x-0 top-0' : 'sticky top-0 is-inner-page' }} z-50">
    {{-- Single-Row Adaptive Navbar --}}
    <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ $homeReturnUrl }}" class="header-logo-wrap flex shrink-0 items-center hover:opacity-95" aria-label="Beranda JCP MIGAS Training">
            <img src="{{ asset('assets/images/jcp-migas-logo-dark.png') }}"
                alt="JCP MIGAS Training"
                class="header-logo--dark h-10 w-auto max-w-[185px] object-contain sm:h-12 sm:max-w-[225px]">
            <img src="{{ asset('assets/images/jcp-migas-logo.png') }}"
                alt="JCP MIGAS Training"
                class="header-logo--light h-10 w-auto max-w-[185px] object-contain sm:h-12 sm:max-w-[225px]">
        </a>

        {{-- Desktop Single-Row Navigation --}}
        <nav class="reliability-nav hidden items-center gap-0.5 lg:flex" aria-label="Navigasi utama">
            <a href="{{ $homeReturnUrl }}"
                class="nav-link relative flex items-center rounded-lg px-3 py-2 text-[13px] font-semibold whitespace-nowrap {{ $isHomePage ? 'is-nav-active' : '' }}"
                @if($isHomePage) aria-current="page" @endif>
                Beranda
                @if($isHomePage)
                    <span class="absolute inset-x-3 -bottom-0.5 h-0.5 rounded-full bg-turquoise"></span>
                @endif
            </a>

            @foreach($primaryLinks as $item)
                <a href="{{ $item['href'] }}"
                    class="nav-link relative flex items-center rounded-lg px-3 py-2 text-[13px] font-semibold whitespace-nowrap {{ $item['active'] ? 'is-nav-active' : '' }}"
                    @if($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                    @if($item['active'])
                        <span class="absolute inset-x-3 -bottom-0.5 h-0.5 rounded-full bg-turquoise"></span>
                    @endif
                </a>
            @endforeach

            <div class="nav-section relative flex items-center">
                <button type="button"
                    class="nav-trigger relative flex cursor-pointer items-center gap-1 rounded-lg px-3 py-2 text-[13px] font-semibold whitespace-nowrap {{ $isServicesActive ? 'is-nav-active' : '' }}"
                    aria-expanded="false" aria-controls="nav-services">
                    <span>Layanan</span>
                    <i data-lucide="chevron-down" class="h-3.5 w-3.5 opacity-80"></i>
                    @if($isServicesActive)
                        <span class="absolute inset-x-3 -bottom-0.5 h-0.5 rounded-full bg-turquoise"></span>
                    @endif
                </button>
                <div class="nav-panel nav-dropdown-panel mt-3 overflow-hidden rounded-2xl border border-slate-200/90 bg-white text-navy shadow-2xl" id="nav-services" hidden>
                    <div class="bg-gradient-to-r from-[#0e2238] to-[#18385a] px-5 py-4 text-white">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-warm">Solusi Reliability</p>
                        <p class="mt-0.5 font-display text-sm font-bold tracking-tight text-white">Pilih kategori layanan yang relevan.</p>
                    </div>
                    <div class="grid gap-1 p-2.5">
                        @foreach($serviceLinks as $item)
                            <a href="{{ $item['href'] }}"
                                class="group flex items-start gap-3 rounded-xl px-3 py-2.5 transition {{ $reliabilityCategory === $item['key'] ? 'bg-[#eef6ff]' : 'hover:bg-[#eef6ff]' }}"
                                @if($reliabilityCategory === $item['key'] && request()->routeIs('services.index')) aria-current="page" @endif>
                                <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg transition {{ $reliabilityCategory === $item['key'] ? 'bg-industrial text-white' : 'bg-mist text-navy group-hover:bg-industrial group-hover:text-white' }}">
                                    <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="block text-xs font-bold transition {{ $reliabilityCategory === $item['key'] ? 'text-industrial' : 'text-navy group-hover:text-industrial' }}">{{ $item['label'] }}</span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500">{{ $item['count'] }}</span>
                                    </span>
                                    <span class="mt-0.5 block text-[11px] leading-snug text-slate-500">{{ $item['desc'] }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            @foreach($secondaryLinks as $item)
                <a href="{{ $item['href'] }}"
                    class="nav-link relative flex items-center rounded-lg px-3 py-2 text-[13px] font-semibold whitespace-nowrap {{ $item['active'] ? 'is-nav-active' : '' }}"
                    @if($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                    @if($item['active'])
                        <span class="absolute inset-x-3 -bottom-0.5 h-0.5 rounded-full bg-turquoise"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Right Actions (No Login / Portal) --}}
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('contact') }}"
                class="hidden items-center gap-1.5 whitespace-nowrap rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-600 sm:inline-flex">
                <span>Ajukan Pelatihan</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>

            <button id="menu-toggle" class="grid h-10 w-10 place-items-center rounded-xl border lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka menu">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Menu Drawer --}}
    <div id="mobile-menu" class="hidden max-h-[calc(100dvh-76px)] overflow-y-auto border-t-2 border-turquoise bg-[#f4f8fc] px-5 py-5 text-navy shadow-xl lg:hidden">
        <form action="{{ route('programs.index') }}#catalog-search" method="get" role="search"
            class="mb-4 flex items-center overflow-hidden rounded-full border border-slate-200 bg-white focus-within:border-industrial focus-within:ring-2 focus-within:ring-industrial/20">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari program, topik, layanan..."
                aria-label="Cari program pelatihan"
                class="min-w-0 flex-1 border-0 bg-transparent px-4 py-2.5 text-sm text-navy placeholder:text-slate-400 focus:outline-none">
            <button type="submit" aria-label="Cari" class="mr-1 grid h-9 w-9 place-items-center rounded-full text-navy">
                <i data-lucide="search" class="h-4 w-4"></i>
            </button>
        </form>

        <nav class="reliability-mobile-nav grid gap-1" aria-label="Navigasi seluler">
            <a href="{{ $homeReturnUrl }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold transition {{ $isHomePage ? 'bg-white text-industrial shadow-2xs' : 'text-navy hover:bg-white hover:text-industrial' }}">
                <i data-lucide="house" class="h-4 w-4 text-industrial"></i>
                <span>Beranda</span>
            </a>

            @foreach($primaryLinks as $item)
                <a href="{{ $item['href'] }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold transition {{ $item['active'] ? 'bg-white text-industrial shadow-2xs' : 'text-navy hover:bg-white hover:text-industrial' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 text-industrial"></i>
                    <span>{{ $item['mobileLabel'] }}</span>
                </a>
            @endforeach

            <details class="rounded-xl {{ $isServicesActive ? 'bg-white/70' : '' }}" @if($isServicesActive) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-3 text-sm font-bold text-navy hover:bg-white hover:text-industrial">
                    <span class="flex items-center gap-3">
                        <i data-lucide="layers" class="h-4 w-4 text-industrial"></i>
                        <span>Layanan Reliability</span>
                    </span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
                </summary>
                <div class="grid gap-1 pt-1 pb-2 pl-7">
                    @foreach($serviceLinks as $item)
                        <a href="{{ $item['href'] }}" class="flex items-center justify-between gap-2 rounded-lg px-3 py-2 text-xs font-semibold transition {{ $reliabilityCategory === $item['key'] ? 'bg-white text-industrial shadow-2xs' : 'text-slate-700 hover:bg-white hover:text-industrial' }}">
                            <span>{{ $item['label'] }}</span>
                            <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[10px] font-bold text-slate-600">{{ $item['count'] }}</span>
                        </a>
                    @endforeach
                </div>
            </details>

            @foreach($secondaryLinks as $item)
                <a href="{{ $item['href'] }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold transition {{ $item['active'] ? 'bg-white text-industrial shadow-2xs' : 'text-navy hover:bg-white hover:text-industrial' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 text-industrial"></i>
                    <span>{{ $item['mobileLabel'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="mt-4 border-t border-slate-200 pt-4">
            <a href="{{ route('contact') }}" class="block rounded-xl bg-industrial px-4 py-3 text-center text-sm font-bold text-white shadow-sm">Ajukan Pelatihan</a>
        </div>
    </div>
</header>

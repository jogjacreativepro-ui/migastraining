<section id="catalog-search" class="bg-blueprint-light scroll-mt-32 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
    <div class="mx-auto max-w-7xl">
        {{-- Mobile Filter Trigger Bar --}}
        <div class="mb-5 flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white p-3.5 lg:hidden">
            <button type="button"
                wire:click="$toggle('showMobileFilters')"
                class="inline-flex cursor-pointer items-center gap-2 rounded-md bg-navy px-4 py-2 text-xs font-bold text-white transition hover:bg-industrial"
                aria-expanded="{{ $showMobileFilters ? 'true' : 'false' }}"
                aria-controls="catalog-filter-sidebar">
                <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
                <span>{{ $showMobileFilters ? 'Tutup Filter' : 'Filter Program' }}</span>
                @if(count($activeFilters) > 0)
                    <span class="grid h-5 min-w-5 place-items-center rounded-sm bg-warm px-1 text-[10px] font-extrabold text-navy tabular-nums">
                        {{ count($activeFilters) }}
                    </span>
                @endif
            </button>
            <span class="text-xs font-bold text-slate-600 tabular-nums">
                <span class="text-navy">{{ $programs->count() }}</span> / {{ $totalCount }} program
            </span>
        </div>

        <div class="lg:grid lg:grid-cols-[290px_minmax(0,1fr)] lg:items-start lg:gap-8 xl:grid-cols-[310px_minmax(0,1fr)]">
            {{-- Sticky Left Filter Sidebar --}}
            <aside id="catalog-filter-sidebar"
                class="{{ $showMobileFilters ? 'block' : 'hidden' }} mb-6 space-y-5 lg:sticky lg:top-28 lg:mb-0 lg:block">
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                    {{-- Sidebar Header --}}
                    <div class="flex items-center justify-between gap-2 border-b border-slate-200 bg-mist/70 px-5 py-3.5">
                        <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.14em] text-navy">
                            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-industrial"></i>
                            Filter Katalog
                        </span>
                        @if(count($activeFilters) > 0 || $sort !== '')
                            <button type="button" wire:click="resetFilters"
                                class="inline-flex cursor-pointer items-center gap-1 rounded-sm bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700 transition hover:bg-rose-100">
                                <i data-lucide="x" class="h-3 w-3"></i>
                                Reset
                            </button>
                        @endif
                    </div>

                    <div class="divide-y divide-slate-100">
                        {{-- Search Input --}}
                        <div class="p-5">
                            <label for="catalog-search-input" class="mb-2 block text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                                Cari Kata Kunci
                            </label>
                            <div class="relative">
                                <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                                <input id="catalog-search-input"
                                    wire:model.live.debounce.250ms="q"
                                    name="q"
                                    type="search"
                                    placeholder="Nama, topik, atau materi..."
                                    class="w-full rounded-md border border-slate-300 bg-white py-2.5 pr-3 pl-10 text-sm text-navy placeholder:text-slate-400 focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                            </div>
                        </div>

                        {{-- Category List with Counts --}}
                        <div class="p-5">
                            <p class="mb-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Kategori Kompetensi</p>
                            <div class="space-y-1">
                                <button type="button" wire:click="$set('category', '')"
                                    class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-md px-3 py-2 text-left text-xs font-bold transition {{ $category === '' ? 'bg-navy text-white' : 'text-slate-600 hover:bg-mist hover:text-navy' }}">
                                    <span class="truncate">Semua Kategori</span>
                                    <span class="text-[10px] font-extrabold tabular-nums {{ $category === '' ? 'text-white/80' : 'text-slate-400' }}">
                                        {{ $totalCount }}
                                    </span>
                                </button>
                                @foreach($categories as $opt)
                                    @php $isActive = $category === $opt; @endphp
                                    <button type="button" wire:click="$set('category', '{{ $opt }}')"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-md px-3 py-2 text-left text-xs font-semibold transition {{ $isActive ? 'bg-industrial text-white' : 'text-slate-600 hover:bg-mist hover:text-navy' }}">
                                        <span class="truncate">{{ $opt }}</span>
                                        <span class="text-[10px] font-extrabold tabular-nums {{ $isActive ? 'text-white/80' : 'text-slate-400' }}">
                                            {{ $categoryCounts[$opt] ?? 0 }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Delivery Method Pills --}}
                        <div class="p-5">
                            <p class="mb-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Metode Pelatihan</p>
                            @php
                                $methodOptions = [
                                    '' => ['label' => 'Semua', 'count' => $totalCount],
                                    'online' => ['label' => 'Daring', 'count' => $methodCounts['online'] ?? 0],
                                    'offline' => ['label' => 'Tatap Muka', 'count' => $methodCounts['offline'] ?? 0],
                                    'hybrid' => ['label' => 'Hybrid', 'count' => $methodCounts['hybrid'] ?? 0],
                                ];
                            @endphp
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($methodOptions as $val => $meta)
                                    @php $isActive = $method === $val; @endphp
                                    <button type="button" wire:click="$set('method', '{{ $val }}')"
                                        class="flex cursor-pointer items-center justify-between gap-1 rounded-md border px-3 py-2 text-xs font-bold transition {{ $isActive ? 'border-industrial bg-industrial/10 text-industrial' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-navy' }}">
                                        <span class="truncate">{{ $meta['label'] }}</span>
                                        <span class="text-[10px] font-extrabold tabular-nums opacity-70">{{ $meta['count'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Level Pills --}}
                        @if($levels->isNotEmpty())
                            <div class="p-5">
                                <p class="mb-3 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Level Kompetensi</p>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" wire:click="$set('level', '')"
                                        class="cursor-pointer rounded-md border px-3 py-1.5 text-[11px] font-bold transition {{ $level === '' ? 'border-navy bg-navy text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-industrial hover:text-industrial' }}">
                                        Semua
                                    </button>
                                    @foreach($levels as $opt)
                                        @php $isActive = $level === $opt; @endphp
                                        <button type="button" wire:click="$set('level', '{{ $opt }}')"
                                            class="cursor-pointer rounded-md border px-3 py-1.5 text-[11px] font-bold transition {{ $isActive ? 'border-industrial bg-industrial text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-industrial hover:text-industrial' }}">
                                            {{ $opt }}
                                            <span class="ml-0.5 tabular-nums opacity-75">({{ $levelCounts[$opt] ?? 0 }})</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Start Date Filter --}}
                        <div class="p-5">
                            <label for="catalog-date-input" class="mb-2 block text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                                Jadwal Mulai Dari
                            </label>
                            <input id="catalog-date-input"
                                wire:model.live="date"
                                name="date"
                                type="date"
                                class="w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                        </div>
                    </div>
                </div>

                {{-- Sidebar In-House Consultation Card --}}
                <div class="rounded-lg border border-navy bg-navy p-5 text-white">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-warm">Solusi Korporasi</p>
                    <h3 class="mt-2 font-display text-base font-extrabold leading-snug text-white">
                        Butuh kurikulum khusus untuk tim Anda?
                    </h3>
                    <p class="mt-1.5 text-xs leading-5 text-slate-300">
                        Jadwalkan pelatihan in-house yang disesuaikan dengan kebutuhan operasional dan studi kasus fasilitas.
                    </p>
                    <a href="{{ route('in-house') }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-md bg-industrial px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                        <span>Konsultasi In-House</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </aside>

            {{-- Right Results Canvas --}}
            <div class="min-w-0">
                {{-- Results Toolbar --}}
                <div class="rounded-lg border border-slate-200 bg-white px-4 py-3.5 sm:px-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-2.5">
                            <p class="text-sm font-medium text-slate-600 tabular-nums">
                                Menampilkan <span class="font-extrabold text-navy">{{ $programs->count() }}</span> dari <span class="font-bold text-navy">{{ $totalCount }}</span> program
                            </p>
                            <span wire:loading.delay class="text-[11px] font-bold text-industrial">
                                Memuat...
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            {{-- Sort Select --}}
                            <div class="flex items-center gap-2">
                                <label for="catalog-sort-select" class="hidden text-[11px] font-bold uppercase tracking-wider text-slate-400 sm:inline">
                                    Urutkan
                                </label>
                                <select id="catalog-sort-select"
                                    wire:model.live="sort"
                                    name="sort"
                                    class="migas-select cursor-pointer rounded-md border border-slate-300 bg-white py-2 pr-8 pl-3 text-xs font-bold text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                    <option value="">Urutan default</option>
                                    <option value="popular">Pendaftaran terbanyak</option>
                                    <option value="schedule">Jadwal terdekat</option>
                                </select>
                            </div>

                            {{-- Grid / List View Switcher --}}
                            <div class="inline-flex items-center rounded-md border border-slate-300 bg-mist p-0.5" role="group" aria-label="Mode tampilan katalog">
                                <button type="button"
                                    wire:click="setView('grid')"
                                    title="Tampilan Grid"
                                    aria-label="Tampilan Grid"
                                    aria-pressed="{{ $viewMode === 'grid' ? 'true' : 'false' }}"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-sm px-2.5 py-1.5 text-xs font-bold transition {{ $viewMode === 'grid' ? 'bg-white text-navy shadow-2xs' : 'text-slate-500 hover:text-navy' }}">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="2" y="2" width="5" height="5" rx="1"/>
                                        <rect x="9" y="2" width="5" height="5" rx="1"/>
                                        <rect x="2" y="9" width="5" height="5" rx="1"/>
                                        <rect x="9" y="9" width="5" height="5" rx="1"/>
                                    </svg>
                                    <span class="hidden sm:inline">Grid</span>
                                </button>
                                <button type="button"
                                    wire:click="setView('list')"
                                    title="Tampilan Daftar"
                                    aria-label="Tampilan Daftar"
                                    aria-pressed="{{ $viewMode === 'list' ? 'true' : 'false' }}"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-sm px-2.5 py-1.5 text-xs font-bold transition {{ $viewMode === 'list' ? 'bg-white text-navy shadow-2xs' : 'text-slate-500 hover:text-navy' }}">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5.5 4h8.5M5.5 8h8.5M5.5 12h8.5M2 4h.5M2 8h.5M2 12h.5"/>
                                    </svg>
                                    <span class="hidden sm:inline">List</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Active Filter Chips --}}
                    @if(count($activeFilters) > 0)
                        <div class="mt-3.5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                            <span class="text-[11px] font-bold text-slate-400">Filter aktif:</span>
                            @foreach($activeFilters as $filterKey => $filterLabel)
                                <button type="button"
                                    wire:click="removeFilter('{{ $filterKey }}')"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-sm border border-industrial/25 bg-industrial/8 px-2.5 py-1 text-[11px] font-bold text-industrial transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">
                                    <span>{{ $filterLabel }}</span>
                                    <i data-lucide="x" class="h-3 w-3"></i>
                                </button>
                            @endforeach
                            <button type="button" wire:click="resetFilters"
                                class="ml-1 cursor-pointer text-[11px] font-bold text-slate-500 underline decoration-slate-300 underline-offset-2 transition hover:text-rose-600 hover:decoration-rose-300">
                                Hapus semua
                            </button>
                        </div>
                    @endif
                </div>

                {{-- Results Area --}}
                <div class="mt-6 transition-opacity duration-200" wire:loading.class="opacity-55">
                    @if($programs->isNotEmpty())
                        @if($viewMode === 'list')
                            {{-- Horizontal Comparison List View --}}
                            <div class="space-y-4">
                                @foreach($programs as $item)
                                    @php $batchCount = $item->batches->count(); @endphp
                                    <article class="group overflow-hidden rounded-lg border border-slate-200 bg-white transition hover:border-navy/40 hover:shadow-md sm:flex">
                                        {{-- Thumbnail --}}
                                        <a href="{{ route('programs.show', $item->slug) }}" class="relative block h-44 shrink-0 overflow-hidden bg-navy sm:h-auto sm:w-52 md:w-56">
                                            <img src="{{ \App\Support\Formatters::safeAssetOrUrl($item->image) }}" alt="Ilustrasi {{ $item->title }}"
                                                class="h-full w-full object-cover outline-1 -outline-offset-1 outline-black/10 transition duration-500 group-hover:scale-105" loading="lazy">
                                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#091829]/80 via-transparent to-transparent"></div>
                                            <span class="absolute bottom-3 left-3 font-display text-[11px] font-extrabold tracking-widest text-white/90 tabular-nums">
                                                #{{ str_pad((string) $item->number, 2, '0', STR_PAD_LEFT) }} &middot; {{ $item->category }}
                                            </span>
                                        </a>

                                        {{-- Center Content --}}
                                        <div class="flex min-w-0 flex-1 flex-col justify-between p-5">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-3 text-[11px] font-bold uppercase tracking-wider">
                                                    @if($item->detail?->level)
                                                        <span class="text-slate-500">{{ $item->detail->level }}</span>
                                                    @endif
                                                    @if($batchCount > 0)
                                                        <span class="text-emerald-700">{{ $batchCount }} batch terbuka</span>
                                                    @endif
                                                </div>

                                                <a href="{{ route('programs.show', $item->slug) }}" class="mt-2 block">
                                                    <h3 class="font-display text-lg font-extrabold tracking-tight text-navy transition group-hover:text-industrial">
                                                        {{ $item->title }}
                                                    </h3>
                                                </a>
                                                <p class="mt-1.5 line-clamp-2 text-sm leading-6 text-slate-500">{{ $item->subtitle }}</p>
                                            </div>

                                            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-slate-100 pt-3.5 text-xs text-slate-600">
                                                <span class="font-semibold">{{ $item->detail?->method?->getLabel() ?? 'Belum diumumkan' }}</span>
                                                <span class="text-slate-300" aria-hidden="true">|</span>
                                                <span class="font-semibold">{{ $item->detail?->duration ?? 'Belum diumumkan' }}</span>
                                                <span class="text-slate-300" aria-hidden="true">|</span>
                                                <span class="font-semibold">{{ $item->nearest_date?->format('d M Y') ?? 'Menunggu konfirmasi' }}</span>
                                            </div>
                                        </div>

                                        {{-- Right Action Column --}}
                                        <div class="flex shrink-0 flex-row items-center justify-between gap-4 border-t border-slate-100 bg-mist/60 px-5 py-4 sm:w-48 sm:flex-col sm:items-end sm:justify-center sm:border-t-0 sm:border-l">
                                            <div class="sm:text-right">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Investasi mulai</p>
                                                <p class="mt-0.5 font-display text-base font-extrabold text-navy tabular-nums">
                                                    {{ \App\Support\Formatters::rupiah($item->starting_price) }}
                                                </p>
                                            </div>
                                            <a href="{{ route('programs.show', $item->slug) }}"
                                                class="inline-flex items-center justify-center gap-2 rounded-md bg-navy px-4 py-2.5 text-xs font-bold text-white transition group-hover:bg-industrial sm:w-full">
                                                <span>Detail &amp; Silabus</span>
                                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5"></i>
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            {{-- Clean Architectural Grid View --}}
                            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach($programs as $item)
                                    @php $batchCount = $item->batches->count(); @endphp
                                    <article class="group flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white transition hover:border-navy/40 hover:shadow-lg">
                                        <a href="{{ route('programs.show', $item->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-navy">
                                            <img src="{{ \App\Support\Formatters::safeAssetOrUrl($item->image) }}" alt="Ilustrasi {{ $item->title }}"
                                                class="h-full w-full object-cover outline-1 -outline-offset-1 outline-black/10 transition duration-500 group-hover:scale-105" loading="lazy">
                                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#091829]/85 via-[#091829]/15 to-transparent"></div>

                                            <div class="absolute inset-x-3.5 bottom-3 flex items-end justify-between gap-2 text-white">
                                                <span class="font-display text-[11px] font-extrabold tracking-widest text-warm uppercase tabular-nums">
                                                    #{{ str_pad((string) $item->number, 2, '0', STR_PAD_LEFT) }} &middot; {{ $item->category }}
                                                </span>
                                                @if($batchCount > 0)
                                                    <span class="text-[10px] font-bold text-emerald-300">
                                                        {{ $batchCount }} batch
                                                    </span>
                                                @endif
                                            </div>
                                        </a>

                                        <div class="flex flex-1 flex-col p-5">
                                            <a href="{{ route('programs.show', $item->slug) }}" class="block">
                                                <h3 class="line-clamp-2 font-display text-[1.06rem] font-extrabold leading-snug tracking-tight text-navy transition group-hover:text-industrial">
                                                    {{ $item->title }}
                                                </h3>
                                            </a>
                                            <p class="mt-2 line-clamp-2 text-xs leading-5 text-slate-500">{{ $item->subtitle }}</p>

                                            <dl class="mt-4 grid grid-cols-2 gap-x-3 gap-y-2 border-y border-slate-100 py-3 text-[11px]">
                                                <div>
                                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Metode</dt>
                                                    <dd class="mt-0.5 truncate font-bold text-navy">{{ $item->detail?->method?->getLabel() ?? 'Belum diumumkan' }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Durasi</dt>
                                                    <dd class="mt-0.5 truncate font-bold text-navy">{{ $item->detail?->duration ?? 'Belum diumumkan' }}</dd>
                                                </div>
                                                <div class="col-span-2 flex items-center justify-between gap-2 pt-1">
                                                    <dt class="font-semibold text-slate-500">Jadwal terdekat</dt>
                                                    <dd class="font-bold text-navy tabular-nums">{{ $item->nearest_date?->format('d M Y') ?? 'Menunggu konfirmasi' }}</dd>
                                                </div>
                                            </dl>

                                            <div class="mt-auto flex items-center justify-between gap-3 pt-4">
                                                <div class="min-w-0">
                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Mulai dari</p>
                                                    <p class="truncate font-display text-sm font-extrabold text-navy tabular-nums">
                                                        {{ \App\Support\Formatters::rupiah($item->starting_price) }}
                                                    </p>
                                                </div>
                                                <a href="{{ route('programs.show', $item->slug) }}"
                                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-md bg-navy px-3.5 py-2 text-xs font-bold text-white transition group-hover:bg-industrial">
                                                    <span>Detail</span>
                                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    @else
                        {{-- Empty State --}}
                        <div class="rounded-lg border border-slate-200 bg-white p-12 text-center">
                            <h3 class="font-display text-lg font-extrabold text-navy">Belum ada program yang cocok</h3>
                            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                                Coba ubah kata kunci pencarian atau hapus beberapa filter untuk melihat seluruh topik pelatihan yang tersedia.
                            </p>
                            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                                <button type="button" wire:click="resetFilters"
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-md bg-navy px-5 py-2.5 text-xs font-bold text-white transition hover:bg-industrial">
                                    Reset Semua Filter
                                </button>
                                <a href="{{ route('in-house') }}"
                                    class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-navy transition hover:border-navy">
                                    Ajukan Topik Khusus
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

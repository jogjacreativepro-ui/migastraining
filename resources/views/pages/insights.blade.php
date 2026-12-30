@extends('layouts.app')

@section('content')
<main>
    {{-- Industrial Editorial Masthead --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-7xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Artikel</span>
            </nav>

            <div class="max-w-3xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">Artikel Teknis</p>
                <h1 class="mt-2.5 font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                    Bacaan Teknis untuk Praktik Industri.
                </h1>
                <p class="mt-4 text-sm leading-7 text-slate-300 sm:text-base">
                    Artikel teknis, studi kasus edukatif yang telah mendapat izin publikasi, serta topik pembahasan keandalan dan pemeliharaan peralatan yang ditinjau oleh instruktur.
                </p>
            </div>

            {{-- Search & Filter Bar --}}
            <form class="mt-8 grid gap-3 border-t border-white/15 pt-6 sm:grid-cols-[2fr_1fr_auto_auto]" method="get" action="{{ route('insights') }}">
                <div class="relative">
                    <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-300"></i>
                    <input name="q" type="search" value="{{ $search }}" placeholder="Cari artikel, metode, atau topik teknis..."
                        class="w-full rounded-xl border border-white/20 bg-white/10 py-2.5 pr-3.5 pl-10 text-sm text-white placeholder:text-slate-300 focus:border-warm focus:bg-navy focus:outline-none">
                </div>
                <select name="category" class="migas-select-dark cursor-pointer rounded-xl border border-white/20 bg-white/10 px-3.5 py-2.5 text-sm font-medium text-white focus:border-warm focus:bg-navy focus:outline-none">
                    <option value="" class="text-navy">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" class="text-navy" @selected($selectedCategory === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <button class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-industrial px-6 py-2.5 text-xs font-bold text-white transition-[background-color,transform] duration-200 hover:bg-blue-600 motion-safe:active:scale-[0.96]" type="submit">
                    Cari
                </button>
                <a class="inline-flex items-center justify-center rounded-xl border border-white/25 px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-white/10" href="{{ route('insights') }}">
                    Reset
                </a>
            </form>

            @if($categories->isNotEmpty())
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <a href="{{ route('insights') }}" class="rounded-lg px-3.5 py-1.5 text-xs font-bold transition-colors {{ $selectedCategory === '' ? 'bg-warm text-navy' : 'border border-white/20 text-slate-200 hover:bg-white/10' }}">
                        Semua
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('insights', ['category' => $cat, 'q' => $search]) }}" class="rounded-lg px-3.5 py-1.5 text-xs font-bold transition-colors {{ $selectedCategory === $cat ? 'bg-warm text-navy' : 'border border-white/20 text-slate-200 hover:bg-white/10' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Articles & Editorial Pipeline --}}
    <section class="bg-blueprint-light px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-slate-300/70 pb-4">
                <div>
                    <p class="eyebrow mb-1">Publikasi Terbit</p>
                    <h2 class="font-display text-2xl font-extrabold text-navy sm:text-3xl">Artikel Terbaru</h2>
                </div>
                <span class="text-xs font-bold text-slate-500 tabular-nums">
                    {{ $articles->count() }} artikel ditampilkan
                </span>
            </div>

            @if($articles->isNotEmpty())
                @php
                    $featuredArticle = $articles->first();
                    $remainingArticles = $articles->slice(1);
                @endphp

                {{-- Featured Lead Story (12-col split) --}}
                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition-[border-color,box-shadow] duration-200 hover:border-navy/35 hover:shadow-[0_14px_34px_-22px_rgba(20,43,69,0.28)]">
                    <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="grid grid-cols-1 lg:grid-cols-12">
                        <div class="aspect-[16/10] overflow-hidden bg-navy lg:col-span-7 lg:aspect-auto lg:min-h-[320px]">
                            <img src="{{ \App\Support\Formatters::safeAssetOrUrl($featuredArticle->image) ?: asset('assets/images/services/plant.jpg') }}"
                                alt="{{ $featuredArticle->title }}"
                                class="h-full w-full object-cover outline-1 -outline-offset-1 outline-black/10 transition-transform duration-500 ease-out motion-safe:group-hover:scale-[1.03]"
                                loading="lazy">
                        </div>
                        <div class="flex min-w-0 flex-col justify-between p-6 sm:p-8 lg:col-span-5">
                            <div class="min-w-0">
                                <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] font-bold uppercase tracking-[0.14em] text-industrial">
                                    <span>{{ $featuredArticle->category }}</span>
                                    @if($featuredArticle->published_at)
                                        <span aria-hidden="true" class="text-slate-300">&middot;</span>
                                        <span class="font-semibold text-slate-500 normal-case tracking-normal">{{ $featuredArticle->published_at->format('d M Y') }}</span>
                                    @endif
                                </p>
                                <h3 class="mt-3 font-display text-2xl font-extrabold leading-snug text-navy transition-colors group-hover:text-industrial">
                                    {{ $featuredArticle->title }}
                                </h3>
                                @if($featuredArticle->excerpt)
                                    <p class="mt-3 line-clamp-3 text-sm leading-7 text-slate-600">{{ $featuredArticle->excerpt }}</p>
                                @endif
                            </div>

                            <span class="mt-6 inline-flex items-center gap-2 border-t border-slate-100 pt-4 text-xs font-extrabold uppercase tracking-[0.12em] text-navy transition-colors group-hover:text-industrial">
                                <span>Baca artikel</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 motion-safe:group-hover:translate-x-1"></i>
                            </span>
                        </div>
                    </a>
                </article>

                @if($remainingArticles->isNotEmpty())
                    <div class="mt-8 grid gap-6 md:grid-cols-2">
                        @foreach($remainingArticles as $article)
                            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition-[border-color,box-shadow,transform] duration-200 hover:border-navy/35 hover:shadow-[0_12px_28px_-18px_rgba(20,43,69,0.26)] motion-safe:hover:-translate-y-0.5">
                                <a href="{{ route('articles.show', $article->slug) }}" class="flex h-full flex-col">
                                    @if($thumb = \App\Support\Formatters::safeAssetOrUrl($article->image))
                                        <div class="aspect-[16/9] overflow-hidden bg-navy">
                                            <img src="{{ $thumb }}" alt="{{ $article->title }}" class="h-full w-full object-cover outline-1 -outline-offset-1 outline-black/10 transition-transform duration-500 ease-out motion-safe:group-hover:scale-[1.03]" loading="lazy">
                                        </div>
                                    @endif

                                    <div class="flex min-w-0 flex-1 flex-col p-6">
                                        <p class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] font-bold uppercase tracking-[0.14em] text-industrial">
                                            <span>{{ $article->category }}</span>
                                            @if($article->published_at)
                                                <span aria-hidden="true" class="text-slate-300">&middot;</span>
                                                <span class="font-semibold text-slate-500 normal-case tracking-normal">{{ $article->published_at->format('d M Y') }}</span>
                                            @endif
                                        </p>
                                        <h3 class="mt-2.5 font-display text-xl font-extrabold leading-snug text-navy transition-colors group-hover:text-industrial">
                                            {{ $article->title }}
                                        </h3>
                                        @if($article->excerpt)
                                            <p class="mt-2.5 line-clamp-3 text-sm leading-6 text-slate-600">{{ $article->excerpt }}</p>
                                        @endif
                                        <span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-xs font-bold text-navy transition-colors group-hover:text-industrial">
                                            <span>Baca artikel</span>
                                            <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 motion-safe:group-hover:translate-x-1"></i>
                                        </span>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center">
                    <h3 class="font-display text-lg font-extrabold text-navy">Belum ada artikel terbit yang sesuai</h3>
                    <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-600">
                        Coba ubah kata kunci pencarian, atau lihat daftar topik usulan artikel yang saat ini sedang ditinjau oleh instruktur di bawah ini.
                    </p>
                </div>
            @endif

            {{-- Editorial Roadmap Ledger --}}
            <div class="mt-16">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-slate-300/70 pb-4">
                    <div>
                        <p class="eyebrow mb-1 text-teal-700">Redaksi Artikel</p>
                        <h2 class="font-display text-2xl font-extrabold text-navy sm:text-3xl">Topik Usulan dalam Peninjauan</h2>
                    </div>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-industrial transition-colors hover:text-navy">
                        <span>Usulkan topik bahasan</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0"></i>
                    </a>
                </div>

                <ol class="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    @foreach($proposedTopics as $index => $topic)
                        <li class="flex flex-col justify-between gap-4 px-6 py-5 sm:flex-row sm:items-center">
                            <div class="flex min-w-0 items-start gap-4 sm:items-center">
                                <span class="font-display text-sm font-extrabold text-navy/35 tabular-nums">0{{ $index + 1 }}</span>
                                <div class="min-w-0">
                                    <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-industrial">{{ $topic['category'] }}</span>
                                    <h3 class="mt-0.5 font-display text-base font-extrabold leading-snug text-navy sm:text-lg">{{ $topic['title'] }}</h3>
                                </div>
                            </div>
                            <span class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-lg border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-800 sm:self-center">
                                <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                <span>Menunggu tinjauan instruktur</span>
                            </span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
</main>
@endsection

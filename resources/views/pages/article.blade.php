@extends('layouts.app')

@section('content')
<main>
    {{-- Industrial Editorial Masthead --}}
    <section class="page-hero-dark px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
        <div class="relative mx-auto max-w-4xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <a href="{{ route('insights') }}" class="transition hover:text-warm">Artikel</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="line-clamp-1 font-semibold text-white" aria-current="page">{{ $article->title }}</span>
            </nav>

            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">{{ $article->category }}</p>
            <h1 class="mt-2.5 font-display text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                {{ $article->title }}
            </h1>
            <p class="mt-5 text-xs font-semibold text-slate-300">
                Diterbitkan {{ $article->published_at->format('d M Y H:i') }} WIB
                <span class="mx-2 text-white/30">&middot;</span>
                Ditinjau Tim MIGAS Training
            </p>
        </div>
    </section>

    {{-- Article Body --}}
    <div class="bg-blueprint-light px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <article class="mx-auto max-w-4xl">
            @if($photo = \App\Support\Formatters::safeAssetOrUrl($article->image))
                <figure class="mb-8 overflow-hidden rounded-lg bg-navy">
                    <img src="{{ $photo }}" alt="{{ $article->title }}" class="max-h-[480px] w-full object-cover outline-1 -outline-offset-1 outline-black/10">
                </figure>
            @endif

            <div class="rounded-lg border border-slate-200 bg-white p-6 sm:p-10 lg:p-12">
                @if($article->excerpt)
                    <p class="mb-7 border-l-4 border-industrial pl-5 text-base font-medium leading-7 text-navy">
                        {{ $article->excerpt }}
                    </p>
                @endif
                <div class="whitespace-pre-line text-base leading-8 text-slate-700">{{ $article->body }}</div>

                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-6">
                    <a href="{{ route('insights') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-navy transition hover:border-navy">
                        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                        Kembali ke Artikel
                    </a>
                    <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 rounded-md bg-industrial px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                        Lihat Program Pelatihan Terkait <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>

            @if($related->isNotEmpty())
                <section class="mt-14">
                    <div class="mb-6">
                        <p class="eyebrow mb-1">Bacaan Lanjutan</p>
                        <h2 class="font-display text-2xl font-extrabold text-navy">Artikel Terkait</h2>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-3">
                        @foreach($related as $item)
                            <a href="{{ route('articles.show', $item->slug) }}" class="group flex flex-col justify-between border-t-2 border-navy bg-white p-5 transition hover:border-industrial">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-industrial">{{ $item->category }}</span>
                                    <h3 class="mt-2 font-display text-base font-extrabold leading-snug text-navy group-hover:text-industrial">{{ $item->title }}</h3>
                                </div>
                                <span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-industrial">
                                    Baca artikel <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </article>
    </div>
</main>
@endsection

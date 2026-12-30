@props(['title', 'body', 'url', 'cta'])

<div class="rounded-2xl border border-slate-200/90 bg-white p-10 text-center shadow-xs sm:p-12">
    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#eef6ff] text-industrial">
        <i data-lucide="layers" class="h-5 w-5"></i>
    </span>
    <h2 class="mt-4 font-display text-lg font-extrabold text-navy">{{ $title }}</h2>
    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">{{ $body }}</p>
    <a href="{{ $url }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-navy px-5 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-industrial">
        <span>{{ $cta }}</span>
        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
    </a>
</div>

@props([
    'title',
    'buttonLabel',
    'buttonClass' => 'inline-flex items-center gap-1.5 rounded-xl bg-industrial px-3.5 py-2 text-xs font-bold text-white transition hover:bg-blue-600',
    'icon' => null,
    'maxWidth' => 'max-w-2xl',
])

<div x-data="{ open: false }" @keydown.escape.window="open = false" class="inline-block">
    <button type="button" @click="open = true" class="{{ $buttonClass }}">
        @if($icon)
            <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>
        @endif
        <span>{{ $buttonLabel }}</span>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-navy/60 p-4 backdrop-blur-xs"
    >
        <div
            @click.outside="open = false"
            class="flex max-h-[90vh] w-full {{ $maxWidth }} flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
        >
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h2 class="font-display text-lg font-bold text-navy">{{ $title }}</h2>
                <button type="button" @click="open = false" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-navy" aria-label="Tutup">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div class="overflow-y-auto overscroll-contain px-6 py-5">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

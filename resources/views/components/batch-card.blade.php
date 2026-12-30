@props(['batch'])

@php
    $isConfirmed = $batch->status === \App\Enums\BatchStatus::Confirmed;
    $remaining = $batch->remainingSeats();
@endphp

<article class="group flex min-w-0 flex-col overflow-hidden rounded-lg border border-slate-200 border-t-[3px] {{ $isConfirmed ? 'border-t-emerald-600' : 'border-t-amber-500' }} bg-white transition hover:border-slate-300 hover:shadow-md" id="batch-{{ $batch->id }}">
    <div class="flex flex-1 flex-col p-6">
        <div class="flex flex-wrap items-baseline justify-between gap-2 text-[11px] font-bold uppercase tracking-wider">
            <span class="text-industrial">{{ $batch->program?->category ?? 'Training' }}</span>
            <span class="{{ $isConfirmed ? 'text-emerald-700' : 'text-amber-700' }}">{{ $batch->status->getLabel() }}</span>
        </div>

        <h3 class="mt-3 font-display text-xl font-extrabold tracking-tight text-navy transition group-hover:text-industrial">
            {{ $batch->program?->title }}
        </h3>
        @if($batch->program?->subtitle)
            <p class="mt-1.5 line-clamp-2 text-sm leading-6 text-slate-500">{{ $batch->program->subtitle }}</p>
        @endif

        {{-- Schedule & Price Strip --}}
        <div class="mt-5 grid grid-cols-2 gap-3 border-y border-slate-200 py-3.5">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tanggal</p>
                <p class="mt-1 text-xs font-extrabold text-navy tabular-nums sm:text-[13px]">{{ $batch->dateRangeLabel() }}</p>
            </div>
            <div class="min-w-0 border-l border-slate-200 pl-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Investasi</p>
                <p class="mt-1 text-xs font-extrabold text-industrial tabular-nums sm:text-[13px]">{{ $isConfirmed ? \App\Support\Formatters::rupiah($batch->setting?->price) : 'Menunggu Konfirmasi' }}</p>
            </div>
        </div>

        <dl class="mt-4 grid gap-2 text-xs">
            <div class="flex items-center justify-between gap-2">
                <dt class="font-medium text-slate-500">Durasi &amp; Format</dt>
                <dd class="text-right font-semibold text-navy">{{ $batch->durationDays() }} hari &middot; {{ $batch->delivery_format }}</dd>
            </div>
            @if($batch->location)
                <div class="flex items-center justify-between gap-2">
                    <dt class="font-medium text-slate-500">Lokasi</dt>
                    <dd class="text-right font-semibold text-navy">{{ $batch->location }}</dd>
                </div>
            @endif
            <div class="flex items-center justify-between gap-2">
                <dt class="font-medium text-slate-500">Sisa Kuota</dt>
                <dd class="text-right font-semibold text-navy tabular-nums">{{ $remaining !== null ? $remaining . ' peserta' : 'Belum diumumkan' }}</dd>
            </div>
            <div class="flex items-center justify-between gap-2">
                <dt class="font-medium text-slate-500">Batas Daftar</dt>
                <dd class="text-right font-semibold text-navy tabular-nums">{{ $batch->setting?->registration_deadline?->format('d M Y H:i') ?? 'Belum diumumkan' }}</dd>
            </div>
        </dl>

        @if(!$isConfirmed)
            <p class="mt-4 border-l-2 border-amber-400 pl-3 text-xs leading-5 text-amber-900">
                Jadwal usulan &mdash; mengirim minat tidak mengunci kursi hingga batch disahkan.
            </p>
        @endif

        <div class="mt-auto flex flex-wrap gap-2.5 pt-6">
            @if($batch->isOpenForEnrollment())
                <a href="{{ route('enroll.show', $batch->id) }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-md bg-industrial px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600">
                    <span>Daftar Pelatihan</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            @else
                <a href="{{ route('contact', ['type' => 'public', 'program' => $batch->program_slug]) }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-md bg-navy px-4 py-2.5 text-xs font-bold text-white transition hover:bg-industrial">
                    <span>Kirim Daftar Minat</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            @endif
            <a href="{{ route('programs.show', $batch->program_slug) }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-navy transition hover:border-navy">
                Detail
            </a>
        </div>
    </div>
</article>

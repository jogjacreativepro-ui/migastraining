@props(['calendarStart', 'calendarEvents' => [], 'baseUrl' => '', 'defaultOpen' => false])

@php
    $month = $calendarStart->format('Y-m');
    $days = $calendarStart->daysInMonth;
    $startDay = $calendarStart->dayOfWeekIso;
    $previous = $calendarStart->subMonth()->format('Y-m');
    $next = $calendarStart->addMonth()->format('Y-m');
    $query = request()->except('month');
    $prefix = ($baseUrl ?: url()->current()) . ($query ? '?' . http_build_query($query) . '&' : '?');
    $monthEventCount = collect($calendarEvents)->filter(fn ($e) => str_starts_with($e['date'], $month))->count();
@endphp

<section class="mb-10 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm" x-data="{ open: {{ $defaultOpen ? 'true' : 'false' }} }">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-gradient-to-r from-[#0e2238] via-navy to-[#18385a] px-5 py-4 text-white sm:px-6">
        <div class="flex items-center gap-3.5">
            <span class="grid h-10 w-10 place-items-center rounded-xl border border-white/15 bg-white/10 text-warm">
                <i data-lucide="calendar" class="h-4 w-4"></i>
            </span>
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-warm">Kalender Bulanan</p>
                <div class="mt-0.5 flex flex-wrap items-center gap-2.5">
                    <h3 class="font-display text-base font-extrabold text-white sm:text-lg">{{ $calendarStart->translatedFormat('F Y') }}</h3>
                    <span class="rounded-full border border-white/15 bg-white/10 px-2.5 py-0.5 text-[10px] font-bold text-slate-200">
                        {{ $monthEventCount }} agenda bulan ini
                    </span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ $prefix }}month={{ $previous }}" class="grid h-9 w-9 place-items-center rounded-xl border border-white/15 bg-white/10 text-white transition hover:border-warm/60 hover:bg-white/20" aria-label="Bulan sebelumnya">
                <i data-lucide="chevron-left" class="h-4 w-4"></i>
            </a>
            <a href="{{ $prefix }}month={{ $next }}" class="grid h-9 w-9 place-items-center rounded-xl border border-white/15 bg-white/10 text-white transition hover:border-warm/60 hover:bg-white/20" aria-label="Bulan berikutnya">
                <i data-lucide="chevron-right" class="h-4 w-4"></i>
            </a>
            <button type="button" @click="open = !open"
                class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-industrial px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-blue-600">
                <span x-text="open ? 'Tutup Kalender' : 'Buka Kalender'">{{ $defaultOpen ? 'Tutup Kalender' : 'Buka Kalender' }}</span>
                <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition" :class="open ? 'rotate-180' : ''"></i>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition class="p-4 sm:p-6">
        <div class="overflow-x-auto">
            <div class="grid min-w-[560px] grid-cols-7 gap-px overflow-hidden rounded-xl border border-slate-200 bg-slate-200">
                @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $dayName)
                    <div class="bg-[#eef5fc] py-2.5 text-center text-[11px] font-extrabold uppercase tracking-wider text-navy">{{ $dayName }}</div>
                @endforeach

                @for($blank = 1; $blank < $startDay; $blank++)
                    <div class="min-h-20 bg-slate-50/80 p-1.5 sm:min-h-24"></div>
                @endfor

                @for($day = 1; $day <= $days; $day++)
                    @php
                        $date = $month . '-' . str_pad((string) $day, 2, '0', STR_PAD_LEFT);
                        $isToday = $date === now()->format('Y-m-d');
                        $dayEvents = collect($calendarEvents)->where('date', $date);
                    @endphp
                    <div class="min-h-20 min-w-0 p-2 text-xs transition sm:min-h-24 {{ $isToday ? 'bg-[#f0f7ff]' : 'bg-white hover:bg-mist/40' }}">
                        <strong class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $isToday ? 'bg-industrial text-white shadow-xs' : 'text-navy' }}">{{ $day }}</strong>
                        @foreach($dayEvents as $event)
                            <a href="{{ $event['url'] }}" class="mt-1.5 block break-words rounded-lg border border-industrial/20 bg-[#e7f1ff] px-2 py-1 text-[10px] font-bold leading-snug text-[#145aa4] transition hover:border-industrial hover:bg-industrial hover:text-white">{{ $event['title'] }}</a>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>

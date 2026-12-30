<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Jadwal Saya</h1>
    <p class="mt-2 text-sm text-slate-600">Sesi daring, pertemuan tatap muka, dan tautan kelas untuk pelatihan Anda. Seluruh waktu menggunakan WIB.</p>
</div>

<x-calendar :calendar-start="$calendarStart" :calendar-events="$calendarEvents" :base-url="route('portal.view', 'schedule')" />

@if($sessions->isEmpty())
    <x-portal-empty
        title="Belum ada sesi terjadwal"
        body="Sesi akan ditampilkan setelah admin menerbitkan jadwal untuk kelas Anda."
        :url="route('portal.view', 'training')"
        cta="Lihat kelas"
    />
@else
    <div class="grid gap-4">
        @foreach($sessions as $session)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs" id="session-{{ $session->id }}">
                <span class="rounded-full bg-[#e8f4ff] px-3 py-1 text-[11px] font-bold uppercase text-industrial">{{ $session->method->getLabel() }}</span>
                <h2 class="mt-3 font-display text-xl font-bold text-navy">{{ $session->title }}</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $session->batch?->program?->title }}</p>

                <dl class="mt-4 grid gap-3 border-t border-slate-100 pt-4 text-sm sm:grid-cols-3">
                    <div>
                        <dt class="text-xs text-slate-500">Waktu (WIB)</dt>
                        <dd class="mt-0.5 font-semibold text-navy">{{ $session->starts_at->format('d M Y H:i') }} — {{ $session->ends_at->format('H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Instruktur</dt>
                        <dd class="mt-0.5 font-semibold text-navy">{{ $session->instructor?->name ?? 'Belum diumumkan' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Lokasi</dt>
                        <dd class="mt-0.5 font-semibold text-navy">{{ $session->location ?: 'Lihat tautan sesi daring' }}</dd>
                    </div>
                </dl>

                @if($url = \App\Support\Formatters::safeUrl($session->meeting_url))
                    <a class="mt-5 inline-flex items-center rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600"
                        href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                        Masuk ke sesi daring
                    </a>
                @endif
            </article>
        @endforeach
    </div>
@endif

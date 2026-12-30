<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Kehadiran Saya</h1>
    <p class="mt-2 text-sm text-slate-600">Catatan kehadiran pribadi. Gunakan kode atau pindai QR yang dibagikan admin saat presensi dibuka.</p>
</div>

@if($checkinSession)
    <section class="mb-6 rounded-2xl border border-industrial/30 bg-white p-6 shadow-xs">
        <h2 class="font-display text-lg font-bold text-navy">Konfirmasi presensi — {{ $checkinSession->title }}</h2>
        <form class="mt-4 grid gap-4 sm:max-w-md" method="post" action="{{ route('portal.attendance.checkin', $checkinSession->id) }}" data-busy-form>
            @csrf
            <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                Kode presensi
                <input name="token" required value="{{ old('token', $checkinToken) }}" maxlength="128"
                    placeholder="Masukkan kode presensi"
                    class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
            </label>
            <button class="cursor-pointer justify-self-start rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-blue-600" type="submit">
                Catat kehadiran saya
            </button>
        </form>
    </section>
@endif

@if($sessions->isEmpty())
    <x-portal-empty
        title="Belum ada catatan kehadiran"
        body="Kehadiran akan muncul bersama sesi pelatihan yang telah diterbitkan."
        :url="route('portal.view', 'schedule')"
        cta="Lihat jadwal"
    />
@else
    <div class="grid gap-4">
        @foreach($sessions as $session)
            @php
                $rec = $attendanceRecords[$session->id] ?? null;
                $statusEnum = $rec ? \App\Enums\AttendanceStatus::tryFrom($rec->status) : null;
            @endphp
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display text-lg font-bold text-navy">{{ $session->title }}</h2>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusEnum === \App\Enums\AttendanceStatus::Present ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $statusEnum ? $statusEnum->getLabel() : 'Belum tercatat' }}
                    </span>
                </div>
                <p class="mt-1.5 text-xs text-slate-500">{{ $session->batch?->program?->title }} &middot; {{ $session->starts_at->format('d M Y H:i') }} WIB</p>
                <p class="mt-1 text-xs text-slate-500">Waktu presensi: {{ $rec?->checked_in_at ?: '—' }}</p>

                @if(!$rec && $session->isAttendanceWindowOpen())
                    <a href="{{ route('portal.view', ['view' => 'attendance', 'session' => $session->id]) }}"
                        class="mt-4 inline-flex items-center rounded-xl border border-slate-300 bg-mist px-4 py-2 text-xs font-bold text-navy hover:border-industrial">
                        Masukkan kode presensi
                    </a>
                @endif
            </article>
        @endforeach
    </div>
@endif

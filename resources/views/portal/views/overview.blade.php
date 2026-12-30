{{-- Executive Welcome Banner --}}
<div class="page-hero-dark mb-7 rounded-3xl p-7 text-white shadow-lg sm:p-9">
    <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-warm">Belajar. Terapkan. Bertumbuh.</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Halo, {{ $user->name }}.</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">Pantau perjalanan belajar Anda, mulai dari status pendaftaran hingga akses materi, jadwal, dan pencapaian sertifikat.</p>
        </div>
        <a href="{{ route('public-training') }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-blue-600 sm:self-auto">
            <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
            Cari Jadwal Baru
        </a>
    </div>
</div>

{{-- KPI Grid --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Pelatihan diikuti', $enrollments->count(), 'book-open', 'bg-[#eef6ff] text-industrial'],
        ['Sedang berlangsung', $active, 'play-circle', 'bg-teal-50 text-teal-700'],
        ['Akan datang', $upcoming, 'calendar', 'bg-amber-50 text-amber-700'],
        ['Menunggu verifikasi', $pendingCount, 'clock', 'bg-slate-100 text-navy'],
    ] as [$label, $value, $icon, $badgeClass])
        <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs transition hover:border-industrial/40 hover:shadow-sm">
            <div>
                <span class="text-xs font-semibold text-slate-500">{{ $label }}</span>
                <strong class="mt-1.5 block font-display text-3xl font-extrabold text-navy">{{ $value }}</strong>
            </div>
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl {{ $badgeClass }}">
                <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
            </span>
        </div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs sm:p-7">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display text-lg font-extrabold text-navy">Langkah belajar berikutnya</h2>
            @if($enrollments->isNotEmpty())
                @php $overallPercent = $total > 0 ? (int) floor($done * 100 / $total) : 0; @endphp
                <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-extrabold text-teal-700">{{ $overallPercent }}%</span>
            @endif
        </div>
        @if($enrollments->isNotEmpty())
            <p class="mt-3 text-xs font-semibold text-slate-500">Kemajuan seluruh aktivitas belajar</p>
            <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100">
                <span class="block h-full rounded-full bg-gradient-to-r from-turquoise to-industrial transition-all" style="width: {{ $overallPercent }}%"></span>
            </div>
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $done }} dari {{ $total }} aktivitas selesai. Materi, tugas yang lulus, dan kehadiran dihitung terpisah.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('portal.view', 'learning') }}" class="inline-flex items-center gap-2 rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-blue-600">
                    Lanjutkan belajar <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
                <a href="{{ route('portal.view', 'schedule') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-navy transition hover:border-industrial hover:text-industrial">
                    Lihat jadwal
                </a>
            </div>
        @else
            <p class="mt-3 text-sm leading-6 text-slate-600">Pilih program yang sesuai kebutuhan Anda. Setelah pendaftaran disetujui, materi dan jadwal pribadi akan tersedia di sini.</p>
            <a href="{{ route('programs.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-blue-600">
                Temukan pelatihan <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        @endif
    </section>

    <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs sm:p-7">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display text-lg font-extrabold text-navy">Kabar terbaru</h2>
            <a href="{{ route('portal.view', 'notifications') }}" class="text-xs font-bold text-industrial hover:underline">Semua notifikasi</a>
        </div>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($notices as $notice)
                <div class="py-3.5 first:pt-0 last:pb-0">
                    <h3 class="text-sm font-bold text-navy">{{ $notice->data['title'] ?? 'Pembaruan' }}</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-600">{{ $notice->data['body'] ?? '' }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada kabar terbaru.</p>
            @endforelse
        </div>
    </section>
</div>

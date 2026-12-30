{{-- Row 1: Primary Operational KPIs --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Batch Resmi Aktif', $stats['active_batches'], 'calendar', 'bg-emerald-50 text-emerald-700', 'Kelola jadwal', route('admin.batches.index')],
        ['Menunggu Verifikasi', $stats['pending_registrations'], 'clipboard-list', $stats['pending_registrations'] > 0 ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-600', 'Tinjau antrean', route('admin.registrations.index')],
        ['Daftar Minat & Lead', $stats['new_requests'], 'mail', $stats['new_requests'] > 0 ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-600', 'Lihat lead', route('admin.requests.index')],
        ['Sertifikat Aktif', $stats['active_certificates'], 'award', 'bg-blue-50 text-industrial', 'Daftar sertifikat', route('admin.certificates.index')],
    ] as [$label, $value, $icon, $iconTone, $cta, $url])
        <a href="{{ $url }}" class="group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs transition hover:border-industrial hover:shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <span class="text-xs font-bold text-slate-500">{{ $label }}</span>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $iconTone }}">
                    <i data-lucide="{{ $icon }}" class="h-4.5 w-4.5"></i>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between gap-2">
                <strong class="font-display text-3xl font-extrabold tabular-nums text-navy group-hover:text-industrial">{{ $value }}</strong>
                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-400 transition group-hover:text-industrial">
                    <span>{{ $cta }}</span>
                    <i data-lucide="arrow-right" class="h-3 w-3 shrink-0"></i>
                </span>
            </div>
        </a>
    @endforeach
</div>

{{-- Row 2: Content Inventory + Quick Actions --}}
<div class="mt-6 grid gap-6 lg:grid-cols-12">
    <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs lg:col-span-8">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-display text-base font-extrabold text-navy sm:text-lg">Inventaris Konten Website</h2>
                <p class="mt-0.5 text-xs text-slate-500">Klik modul untuk mengelola isi katalog, profil, dan publikasi website.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.home-content.edit') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-navy/15 bg-navy px-3 py-1.5 text-xs font-bold text-white transition hover:bg-industrial">
                    <i data-lucide="layers" class="h-3.5 w-3.5 shrink-0 text-warm"></i>
                    <span>Konten Beranda</span>
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-mist px-3 py-1.5 text-xs font-bold text-navy transition hover:border-industrial hover:text-industrial">
                    <i data-lucide="settings" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Kontak &amp; Peta</span>
                </a>
            </div>
        </div>

        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                ['Program Aktif', $contentStats['active_programs'].' / '.$contentStats['total_programs'], 'book-open', route('admin.programs.index')],
                ['Instruktur Terbit', (string) $contentStats['published_instructors'], 'users', route('admin.instructors.index')],
                ['Artikel Terbit', (string) $contentStats['published_articles'], 'file-text', route('admin.articles.index')],
                ['Testimoni Terbit', (string) $contentStats['published_testimonials'], 'message-circle', route('admin.testimonials.index')],
                ['FAQ Aktif', (string) $contentStats['published_faqs'], 'help-circle', route('admin.faqs.index')],
                ['Akun Peserta', (string) $contentStats['total_participants'], 'user', route('admin.enrollments.index')],
            ] as [$title, $metric, $icon, $route])
                <a href="{{ $route }}" class="group flex items-center gap-3.5 rounded-xl border border-slate-200/80 bg-mist/45 p-3.5 transition hover:border-industrial/40 hover:bg-white">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-navy shadow-2xs ring-1 ring-slate-200/80 transition group-hover:bg-industrial group-hover:text-white group-hover:ring-industrial">
                        <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-semibold text-slate-500">{{ $title }}</p>
                        <p class="font-display text-base font-extrabold tabular-nums text-navy">{{ $metric }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="flex flex-col justify-between rounded-2xl border border-navy/10 bg-[#0d2136] p-6 text-white shadow-2xs lg:col-span-4">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-warm">Aksi Cepat</p>
            <h2 class="mt-1.5 font-display text-lg font-extrabold text-white">Kelola Konten Utama</h2>
            <p class="mt-1.5 text-xs leading-5 text-slate-300">
                Pintasan menuju modul yang paling sering diperbarui administrator.
            </p>

            <div class="mt-5 grid gap-2">
                @foreach([
                    ['Edit Konten Section Beranda', 'layers', route('admin.home-content.edit')],
                    ['Kelola Program Pelatihan', 'book-open', route('admin.programs.index')],
                    ['Atur Jadwal & Batch', 'calendar', route('admin.batches.index')],
                    ['Publikasikan Artikel Baru', 'file-text', route('admin.articles.index')],
                    ['Edit Kontak, Alamat & Peta', 'map-pin', route('admin.settings.edit')],
                ] as [$label, $icon, $url])
                    <a href="{{ $url }}" class="flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-white/6 px-3.5 py-2.5 text-xs font-bold text-white transition hover:border-industrial hover:bg-industrial">
                        <span class="flex min-w-0 items-center gap-2.5">
                            <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0 text-warm"></i>
                            <span class="truncate">{{ $label }}</span>
                        </span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 shrink-0 opacity-75"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>

{{-- Row 3: Operational Queues --}}
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-display text-base font-extrabold text-navy sm:text-lg">Antrean Verifikasi Pendaftaran</h2>
            <a href="{{ route('admin.registrations.index') }}" class="text-xs font-bold text-industrial hover:underline">Lihat semua</a>
        </div>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($pendingRegistrations as $reg)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-navy">{{ $reg->user?->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $reg->code }} &middot; {{ $reg->batch?->program?->title }}</p>
                    </div>
                    <x-status-badge :label="$reg->status->getLabel()" :tone="$reg->status->getColor()" />
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-slate-200 bg-mist/40 px-4 py-6 text-center text-xs text-slate-500">
                    Tidak ada pendaftaran yang menunggu verifikasi saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-display text-base font-extrabold text-navy sm:text-lg">Permintaan &amp; Lead Baru</h2>
            <a href="{{ route('admin.requests.index') }}" class="text-xs font-bold text-industrial hover:underline">Lihat semua</a>
        </div>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($newRequests as $req)
                <div class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-navy">{{ $req->full_name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $req->request_type->getLabel() }} &middot; {{ $req->organization ?: $req->contact }}</p>
                    </div>
                    <x-status-badge :label="$req->status->getLabel()" :tone="$req->status->getColor()" />
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-slate-200 bg-mist/40 px-4 py-6 text-center text-xs text-slate-500">
                    Belum ada permintaan atau lead baru yang masuk.
                </div>
            @endforelse
        </div>
    </section>
</div>

{{-- Row 4: Recent Audit Trail --}}
<section class="mt-6 rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs">
    <div class="flex items-center justify-between gap-2">
        <h2 class="font-display text-base font-extrabold text-navy sm:text-lg">Aktivitas Audit Terbaru</h2>
        <a href="{{ route('admin.audit-logs.index') }}" class="text-xs font-bold text-industrial hover:underline">Log lengkap</a>
    </div>
    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead>
                <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-2.5 pr-4">Waktu</th>
                    <th class="py-2.5 pr-4">Aktor</th>
                    <th class="py-2.5 pr-4">Aksi</th>
                    <th class="py-2.5">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($recentLogs as $log)
                    <tr>
                        <td class="py-2.5 pr-4 whitespace-nowrap tabular-nums text-slate-500">{{ $log->created_at?->format('d M Y H:i') }}</td>
                        <td class="py-2.5 pr-4 font-semibold text-navy">{{ $log->actor?->email ?? 'Sistem' }}</td>
                        <td class="py-2.5 pr-4"><span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-navy">{{ $log->action }}</span></td>
                        <td class="py-2.5 text-slate-500">{{ \Illuminate\Support\Str::limit((string) ($log->detail ?? '—'), 72) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-slate-500">Belum ada aktivitas audit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

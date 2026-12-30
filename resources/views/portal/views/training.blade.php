<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Pelatihan Saya</h1>
    <p class="mt-2 text-sm text-slate-600">Seluruh kelas yang sudah disetujui dan riwayat pembelajaran Anda.</p>
</div>

@if($enrollments->isEmpty())
    <x-portal-empty
        title="Belum ada kelas yang dapat diakses"
        body="Pendaftaran yang telah disetujui admin akan muncul di sini."
        :url="route('portal.view', 'registrations')"
        cta="Lihat pendaftaran"
    />
@else
    <div class="grid gap-5 md:grid-cols-2">
        @foreach($enrollments as $en)
            @php
                $batch = $en->registration->batch;
                $pr = $progressByBatch[$batch->id] ?? ['percent' => 0];
                $instructors = $batch->program?->instructors?->pluck('name')->implode(', ');
                $badgeText = $en->status === \App\Enums\EnrollmentStatus::Completed
                    ? 'Selesai'
                    : ($batch->start_date->gt(today()) ? 'Akan datang' : ($batch->end_date->lt(today()) ? 'Menunggu penyelesaian' : 'Aktif'));
            @endphp
            <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">{{ $badgeText }}</span>
                    <span class="text-xs text-slate-500">{{ $batch->delivery_format }}</span>
                </div>

                <h2 class="mt-4 font-display text-xl font-bold text-navy">{{ $batch->program?->title }}</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $batch->dateRangeLabel() }}</p>
                <p class="mt-2 text-xs text-slate-600">Instruktur: {{ $instructors ?: 'Belum diumumkan' }}</p>

                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100">
                    <span class="block h-full rounded-full bg-turquoise" style="width: {{ $pr['percent'] }}%"></span>
                </div>
                <p class="mt-2 text-xs font-medium text-slate-500">{{ $pr['percent'] }}% aktivitas selesai</p>

                <div class="mt-auto pt-5">
                    <a href="{{ route('portal.view', ['view' => 'learning', 'batch' => $batch->id]) }}"
                        class="inline-flex items-center rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600">
                        Buka ruang belajar
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endif

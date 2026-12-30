<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Pusat Belajar</h1>
    <p class="mt-2 text-sm text-slate-600">Pelajari materi, kumpulkan tugas, dan siapkan sesi praktik Anda.</p>
</div>

@if(!$selectedBatch)
    @if($enrollments->isEmpty())
        <x-portal-empty
            title="Ruang belajar Anda masih kosong"
            body="Akses materi tersedia setelah pendaftaran disetujui."
            :url="route('portal.view', 'registrations')"
            cta="Lihat pendaftaran"
        />
    @else
        <div class="grid gap-5 md:grid-cols-2">
            @foreach($enrollments as $en)
                @php $b = $en->registration->batch; @endphp
                <a href="{{ route('portal.view', ['view' => 'learning', 'batch' => $b->id]) }}"
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs transition hover:border-industrial hover:shadow-md">
                    <h2 class="font-display text-xl font-bold text-navy">{{ $b->program?->title }}</h2>
                    <p class="mt-1.5 text-xs text-slate-500">{{ $b->delivery_format }} &middot; {{ $b->dateRangeLabel() }}</p>
                    <span class="mt-5 inline-flex rounded-xl bg-industrial px-4 py-2 text-xs font-bold text-white">Buka materi</span>
                </a>
            @endforeach
        </div>
    @endif
@else
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-bold text-navy">{{ $selectedBatch->program?->title }}</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $selectedBatch->location ?: 'Lokasi mengikuti informasi sesi' }} &middot; {{ $selectedBatch->delivery_format }}</p>
            </div>
            <a href="{{ route('portal.view', 'learning') }}" class="rounded-xl border border-slate-200 bg-mist px-4 py-2 text-xs font-bold text-navy hover:border-industrial">Semua kelas</a>
        </div>

        <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-100">
            <span class="block h-full rounded-full bg-turquoise" style="width: {{ $batchProgress['percent'] }}%"></span>
        </div>
        <div class="mt-3 flex flex-wrap gap-5 text-xs font-medium text-slate-600">
            <span>Materi {{ $batchProgress['lessons']['done'] }}/{{ $batchProgress['lessons']['total'] }}</span>
            <span>Tugas lulus {{ $batchProgress['assignments']['done'] }}/{{ $batchProgress['assignments']['total'] }}</span>
            <span>Kehadiran {{ $batchProgress['attendance']['done'] }}/{{ $batchProgress['attendance']['total'] }}</span>
        </div>

        @if($selectedBatch->setting?->practical_info || $selectedBatch->setting?->equipment)
            <div class="mt-5 border-t border-slate-100 pt-4">
                <h3 class="text-sm font-bold text-navy">Persiapan praktik</h3>
                @if($selectedBatch->setting?->practical_info)
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $selectedBatch->setting->practical_info }}</p>
                @endif
                @if($selectedBatch->setting?->equipment)
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $selectedBatch->setting->equipment }}</p>
                @endif
            </div>
        @endif
    </section>

    <div class="mt-6 grid gap-4">
        @if($lessons->isEmpty())
            <x-portal-empty
                title="Materi belum dipublikasikan"
                body="Admin akan mengumumkan materi yang siap dipelajari."
                :url="route('portal.view', 'schedule')"
                cta="Lihat jadwal kelas"
            />
        @else
            @foreach($lessons as $lesson)
                @php $completedAt = $completedLessonIds[$lesson->id] ?? null; @endphp
                <div
                    x-data="{ open: {{ $openLessonId === $lesson->id ? 'true' : 'false' }} }"
                    class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-2xs transition hover:border-slate-300"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open"
                        class="flex w-full cursor-pointer items-center justify-between gap-4 p-6 text-left transition hover:bg-mist/50"
                    >
                        <div class="min-w-0">
                            <span class="inline-flex items-center rounded-full bg-industrial/10 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-industrial">{{ $lesson->module_title }}</span>
                            <h3 class="mt-2 font-display text-lg font-bold text-navy">{{ $lesson->title }}</h3>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            @if($completedAt)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                    Selesai &check;
                                </span>
                            @endif
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-mist text-slate-500 transition-transform duration-200" :class="open ? 'rotate-180 border-industrial/40 text-industrial' : ''">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </div>
                    </button>

                    <div x-show="open" x-cloak class="border-t border-slate-100 px-6 pb-6 pt-5">
                        @if($lesson->body)
                            <div class="whitespace-pre-line text-sm leading-7 text-slate-700">{{ $lesson->body }}</div>
                        @endif

                        @if($lesson->kind === \App\Enums\LessonKind::Video && $lesson->file_path && strtolower(pathinfo($lesson->file_path, PATHINFO_EXTENSION)) === 'mp4')
                            <video class="mt-4 max-h-[500px] w-full rounded-xl bg-navy" controls preload="metadata"
                                src="{{ route('files.show', ['kind' => 'lesson', 'id' => $lesson->id, 'inline' => 1]) }}">
                                Browser Anda belum mendukung video ini.
                            </video>
                        @endif

                        <div class="mt-4 flex flex-wrap gap-3">
                            @if($videoUrl = \App\Support\Formatters::safeUrl($lesson->video_url))
                                <a href="{{ $videoUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-mist px-4 py-2 text-xs font-bold text-navy transition hover:border-industrial hover:text-industrial">
                                    <i data-lucide="play-circle" class="h-3.5 w-3.5 text-industrial"></i>
                                    Tonton video pembelajaran
                                </a>
                            @endif
                            @if($lesson->file_path)
                                <a href="{{ route('files.show', ['kind' => 'lesson', 'id' => $lesson->id]) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-mist px-4 py-2 text-xs font-bold text-navy transition hover:border-industrial hover:text-industrial">
                                    <i data-lucide="download" class="h-3.5 w-3.5 text-industrial"></i>
                                    Unduh {{ $lesson->file_name ?: 'materi' }}
                                </a>
                            @endif
                        </div>

                        @if(!$completedAt)
                            <form method="post" action="{{ route('portal.lessons.complete', $lesson->id) }}" class="mt-5 grid gap-3 rounded-xl border border-slate-200/80 bg-mist/60 p-4" data-consent-form data-busy-form>
                                @csrf
                                <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700">
                                    <input type="checkbox" name="completed" value="1" required class="h-4 w-4 accent-industrial">
                                    <span>Saya sudah mempelajari materi ini.</span>
                                </label>
                                <button type="submit" disabled class="justify-self-start rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-600 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500">
                                    Tandai materi selesai
                                </button>
                            </form>
                        @else
                            <div class="mt-4 flex items-center gap-2 rounded-xl border border-emerald-200/70 bg-emerald-50/70 px-4 py-2.5 text-xs font-semibold text-emerald-800">
                                <i data-lucide="check-circle-2" class="h-4 w-4 text-emerald-600"></i>
                                Ditandai selesai pada {{ $completedAt }}.
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    @if($assignments->isNotEmpty())
        <section class="mt-10">
            <h2 class="font-display text-2xl font-extrabold text-navy">Tugas dan praktik</h2>
            <div class="mt-4 grid gap-5">
                @foreach($assignments as $assignment)
                    @php $submission = $assignment->submissions->first(); @endphp
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="font-display text-lg font-bold text-navy">{{ $assignment->title }}</h3>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-navy">
                                {{ $submission ? $submission->status->getLabel() : 'Belum dikumpulkan' }}
                            </span>
                        </div>

                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $assignment->instructions }}</p>
                        <p class="mt-2 text-xs text-slate-500">Batas pengumpulan: {{ $assignment->due_at?->format('d M Y H:i') ?? 'Belum ditetapkan' }}</p>

                        @if($submission?->feedback)
                            <div class="mt-4 rounded-xl bg-blue-50 p-4 text-xs leading-6 text-navy">{{ $submission->feedback }}</div>
                        @endif

                        @if($submission?->file_path)
                            <a href="{{ route('files.show', ['kind' => 'submission', 'id' => $submission->id]) }}" class="mt-3 inline-block text-xs font-bold text-industrial hover:underline">
                                Unduh kiriman Anda ({{ $submission->file_name ?: 'dokumen.pdf' }})
                            </a>
                        @endif

                        @if($submission?->status !== \App\Enums\SubmissionStatus::Passed && (! $assignment->due_at || $assignment->due_at->isFuture()))
                            <form class="mt-5 grid gap-4 border-t border-slate-100 pt-4" method="post" action="{{ route('portal.assignments.submit', $assignment->id) }}" enctype="multipart/form-data" data-busy-form>
                                @csrf
                                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Jawaban
                                    <textarea name="answer" maxlength="20000" rows="4" class="rounded-xl border border-slate-200 bg-mist/40 p-3 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">{{ $submission?->answer }}</textarea>
                                </label>
                                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Dokumen tugas <span class="font-normal normal-case text-slate-400">(PDF, maksimal 2 MB)</span>
                                    <input type="file" name="document" accept="application/pdf" class="migas-file-input rounded-xl border border-slate-200 bg-mist/40 p-2 text-xs font-normal text-slate-600">
                                </label>
                                <button class="cursor-pointer justify-self-start rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-blue-600" type="submit">Kumpulkan tugas</button>
                            </form>
                        @endif
                    </section>
                @endforeach
            </div>
        </section>
    @endif
@endif

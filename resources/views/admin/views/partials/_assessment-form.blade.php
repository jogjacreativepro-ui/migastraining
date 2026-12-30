@php
    $locked = $assessment ? $assessment->attempts_count > 0 : false;
    $initialQuestions = $assessment
        ? $assessment->questions->map(fn ($q) => [
            'question' => $q->question,
            'options_text' => implode("\n", $q->options_json ?? []),
            'correct_option' => $q->correct_option,
            'sort_order' => $q->sort_order,
        ])->values()->all()
        : [];
@endphp

<form
    method="post"
    action="{{ $action }}"
    class="grid gap-4 text-left sm:grid-cols-2"
    x-data="{ questions: {{ \Illuminate\Support\Js::from($initialQuestions) }} }"
    data-busy-form
>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Batch Pelatihan
        <select name="batch_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($batches as $b)
                <option value="{{ $b->id }}" @selected($assessment?->batch_id === $b->id)>
                    {{ $b->program?->title ?? $b->program_slug }} ({{ $b->start_date->format('d M Y') }})
                </option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Judul Evaluasi
        <input name="title" required maxlength="200" value="{{ $assessment?->title }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Jenis Evaluasi
        <select name="kind" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($kinds as $k)
                <option value="{{ $k->value }}" @selected(($assessment?->kind ?? \App\Enums\AssessmentKind::Quiz) === $k)>{{ $k->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Dibuka (WIB)
        <input type="datetime-local" name="opens_at" required value="{{ $assessment?->opens_at?->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Ditutup (WIB)
        <input type="datetime-local" name="closes_at" required value="{{ $assessment?->closes_at?->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Durasi (Menit)
        <input type="number" name="duration_minutes" required min="1" value="{{ $assessment?->duration_minutes ?? 30 }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Nilai Lulus (%)
        <input type="number" step="0.01" name="pass_score" required min="0" max="100" value="{{ $assessment?->pass_score ?? 70 }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Instruksi
        <textarea name="instructions" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $assessment?->instructions }}</textarea>
    </label>
    <label class="flex items-center gap-2 text-xs font-bold text-navy">
        <input type="checkbox" name="reveal_answers" value="1" @checked($assessment?->reveal_answers) class="h-4 w-4 accent-industrial">
        <span>Tampilkan Pembahasan Setelah Ditutup</span>
    </label>
    <label class="flex items-center gap-2 text-xs font-bold text-navy">
        <input type="checkbox" name="is_published" value="1" @checked($assessment?->is_published) class="h-4 w-4 accent-industrial">
        <span>Terbitkan ke Peserta</span>
    </label>

    <div class="border-t border-slate-200 pt-3 sm:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Daftar Soal Pilihan Ganda</p>
                @if($locked)
                    <p class="mt-0.5 text-xs font-medium text-amber-700">Soal terkunci karena sudah ada peserta yang memulai percobaan.</p>
                @endif
            </div>
            @if(! $locked)
                <input type="hidden" name="sync_questions" value="1">
                <button type="button" @click="questions.push({ question: '', options_text: '', correct_option: 0, sort_order: questions.length + 1 })"
                    class="inline-flex items-center gap-1 rounded-lg border border-industrial/40 bg-blue-50 px-3 py-1.5 text-xs font-bold text-industrial hover:bg-blue-100">
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Tambah Soal</span>
                </button>
            @endif
        </div>

        @if(! $locked)
            <div class="mt-3 grid gap-3">
                <template x-for="(q, idx) in questions" :key="idx">
                    <div class="grid gap-3 rounded-xl border border-slate-200 bg-mist/60 p-4 sm:grid-cols-2">
                        <div class="flex items-center justify-between sm:col-span-2">
                            <span class="text-xs font-extrabold text-navy" x-text="'Soal #' + (idx + 1)"></span>
                            <button type="button" @click="questions.splice(idx, 1)" class="text-xs font-bold text-rose-600 hover:underline">Hapus Soal</button>
                        </div>
                        <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
                            Pertanyaan
                            <textarea :name="'questions[' + idx + '][question]'" x-model="q.question" required rows="2" class="rounded-xl border border-slate-300 bg-white p-2.5 text-xs font-normal"></textarea>
                        </label>
                        <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
                            Pilihan Jawaban (satu opsi per baris)
                            <textarea :name="'questions[' + idx + '][options_text]'" x-model="q.options_text" required rows="3" placeholder="Opsi A&#10;Opsi B&#10;Opsi C" class="rounded-xl border border-slate-300 bg-white p-2.5 text-xs font-normal"></textarea>
                        </label>
                        <label class="grid gap-1 text-xs font-bold text-navy">
                            Index Jawaban Benar (mulai dari 0)
                            <input type="number" :name="'questions[' + idx + '][correct_option]'" x-model="q.correct_option" required min="0" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-normal">
                        </label>
                        <label class="grid gap-1 text-xs font-bold text-navy">
                            Urutan
                            <input type="number" :name="'questions[' + idx + '][sort_order]'" x-model="q.sort_order" min="0" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-normal">
                        </label>
                    </div>
                </template>
            </div>
        @endif
    </div>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Evaluasi</button>
    </div>
</form>

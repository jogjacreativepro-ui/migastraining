<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Evaluasi &amp; Hasil Belajar</h1>
    <p class="mt-2 text-sm text-slate-600">Kerjakan evaluasi sesuai waktu yang ditetapkan. Hasil praktik diisi oleh instruktur.</p>
</div>

@if($selectedAssessment)
    <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="font-display text-xl font-bold text-navy">{{ $selectedAssessment->title }}</h2>
        @if($selectedAssessment->instructions)
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $selectedAssessment->instructions }}</p>
        @endif

        @if($selectedAttempt && !$selectedAttempt->submitted_at && $selectedAssessment->kind !== \App\Enums\AssessmentKind::Practical)
            <div class="mt-4 rounded-xl bg-blue-50 p-4 text-xs font-semibold text-navy" data-exam-expiry="{{ $selectedAttempt->expires_at->toIso8601String() }}">
                Batas waktu: {{ $selectedAttempt->expires_at->format('d M Y H:i:s') }} WIB
            </div>
            <p class="mt-2 text-xs text-slate-500">Jawaban yang dikirim setelah waktu berakhir tidak dinilai. Kirim sebelum waktu habis.</p>

            <form class="mt-5 grid gap-5" method="post" action="{{ route('portal.assessments.submit', $selectedAssessment->id) }}" data-busy-form>
                @csrf
                @foreach($questions as $index => $question)
                    <fieldset class="rounded-xl border border-slate-200 p-5">
                        <legend class="px-1 text-sm font-bold text-navy">{{ ($index + 1) . '. ' . $question->question }}</legend>
                        <div class="mt-3 grid gap-2.5">
                            @foreach(($question->options_json ?? []) as $key => $option)
                                <label class="flex cursor-pointer items-start gap-2.5 text-sm text-slate-700">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $key }}" class="mt-1 accent-industrial">
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
                <button type="submit" class="justify-self-start rounded-xl bg-industrial px-6 py-3 text-xs font-bold text-white hover:bg-blue-600">
                    Kirim jawaban final
                </button>
            </form>
        @elseif($selectedAttempt && $selectedAttempt->submitted_at)
            <div class="mt-4 rounded-xl {{ $selectedAttempt->passed ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-900' }} p-4 text-sm font-bold">
                Nilai: {{ $selectedAttempt->score }} &middot; {{ $selectedAttempt->passed ? 'Lulus' : 'Belum lulus' }}
            </div>
            @if($selectedAttempt->feedback)
                <p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $selectedAttempt->feedback }}</p>
            @endif

            @if($selectedAssessment->canRevealAnswers())
                <div class="mt-5 grid gap-3">
                    @foreach($answers as $answer)
                        @php $opts = json_decode($answer->options_json, true) ?: []; @endphp
                        <div class="rounded-xl border border-slate-200 bg-mist/60 p-4">
                            <h3 class="text-sm font-bold text-navy">{{ $answer->question }}</h3>
                            <p class="mt-1.5 text-xs text-slate-600">Jawaban Anda: {{ $opts[$answer->selected_option] ?? 'Tidak dijawab' }}</p>
                            <p class="mt-1 text-xs font-semibold text-emerald-700">Jawaban benar: {{ $opts[$answer->correct_option] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-xs text-slate-500">Pembahasan belum dibuka oleh instruktur.</p>
            @endif
        @else
            <p class="mt-3 text-xs text-slate-500">Mulai evaluasi melalui daftar di bawah sesuai jadwal yang tersedia.</p>
        @endif
    </section>
@endif

@if($assessments->isEmpty())
    <x-portal-empty
        title="Belum ada evaluasi"
        body="Evaluasi dan hasil penilaian praktik akan tersedia setelah diterbitkan instruktur."
        :url="route('portal.view', 'learning')"
        cta="Kembali belajar"
    />
@else
    <div class="grid gap-5 md:grid-cols-2">
        @foreach($assessments as $item)
            @php
                $attempt = $item->attempts->first();
                $isOpen = $item->kind !== \App\Enums\AssessmentKind::Practical && $item->opens_at->lte(now()) && $item->closes_at->gt(now());
            @endphp
            <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <span class="self-start rounded-full bg-[#e8f4ff] px-3 py-1 text-[11px] font-bold text-industrial">{{ $item->kind->getLabel() }}</span>
                <h2 class="mt-3 font-display text-xl font-bold text-navy">{{ $item->title }}</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $item->batch?->program?->title }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $item->opens_at->format('d M Y H:i') }} — {{ $item->closes_at->format('d M Y H:i') }} WIB</p>
                <p class="mt-1 text-xs text-slate-500">Durasi {{ $item->duration_minutes }} menit &middot; Nilai lulus {{ $item->pass_score }}</p>

                <div class="mt-auto pt-5">
                    @if($attempt?->submitted_at)
                        <a href="{{ route('portal.view', ['view' => 'assessments', 'assessment' => $item->id]) }}"
                            class="inline-flex rounded-xl border border-slate-200 bg-mist px-4 py-2.5 text-xs font-bold text-navy hover:border-industrial">
                            Nilai {{ $attempt->score }} &middot; {{ $attempt->passed ? 'Lulus' : 'Belum lulus' }}
                        </a>
                    @elseif($attempt)
                        <a href="{{ route('portal.view', ['view' => 'assessments', 'assessment' => $item->id]) }}"
                            class="inline-flex rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600">
                            Lanjutkan evaluasi
                        </a>
                    @elseif($isOpen)
                        <form method="post" action="{{ route('portal.assessments.start', $item->id) }}" data-busy-form>
                            @csrf
                            <button type="submit" class="rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600">
                                Mulai evaluasi
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-slate-500">
                            {{ $item->kind === \App\Enums\AssessmentKind::Practical ? 'Menunggu hasil instruktur' : 'Di luar waktu evaluasi' }}
                        </span>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif

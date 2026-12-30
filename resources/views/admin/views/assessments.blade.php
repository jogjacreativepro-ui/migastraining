<div class="mb-5 flex justify-end">
    <x-admin-modal title="Tambah Evaluasi & Soal" button-label="Tambah Evaluasi" icon="plus" max-width="max-w-3xl">
        @include('admin.views.partials._assessment-form', ['action' => route('admin.assessments.store'), 'method' => 'POST', 'assessment' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Evaluasi &amp; Program</th>
                    <th class="px-5 py-3.5">Jenis</th>
                    <th class="px-5 py-3.5">Jadwal (WIB)</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($assessments as $assessment)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $assessment->title }}</p>
                            <p class="text-slate-500">{{ $assessment->batch?->program?->title }} &middot; {{ $assessment->questions->count() }} soal</p>
                        </td>
                        <td class="px-5 py-4"><x-status-badge :label="$assessment->kind->getLabel()" tone="primary" /></td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                            {{ $assessment->opens_at->format('d M Y H:i') }} — {{ $assessment->closes_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-5 py-4"><x-status-badge :label="$assessment->is_published ? 'Terbit' : 'Draft'" :tone="$assessment->is_published ? 'success' : 'gray'" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                @if($assessment->kind === \App\Enums\AssessmentKind::Practical)
                                    <x-admin-modal
                                        :title="'Nilai Praktik — ' . $assessment->title"
                                        button-label="Nilai Praktik"
                                        icon="award"
                                        button-class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200 hover:bg-emerald-100"
                                    >
                                        <form method="post" action="{{ route('admin.assessments.grade-practical', $assessment) }}" class="grid gap-4 text-left" data-busy-form>
                                            @csrf
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Peserta
                                                <select name="user_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
                                                    @foreach($participantsByBatch[$assessment->batch_id] ?? [] as $participant)
                                                        <option value="{{ $participant->id }}">{{ $participant->name }} ({{ $participant->email }})</option>
                                                    @endforeach
                                                </select>
                                            </label>
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Skor (0–100)
                                                <input type="number" step="0.01" name="score" required min="0" max="100" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
                                            </label>
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Catatan Instruktur
                                                <textarea name="feedback" rows="3" class="rounded-xl border border-slate-300 p-3 text-sm font-normal"></textarea>
                                            </label>
                                            <div class="flex justify-end">
                                                <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">Simpan Nilai Praktik</button>
                                            </div>
                                        </form>
                                    </x-admin-modal>
                                @endif

                                <x-admin-modal
                                    :title="'Edit Evaluasi — ' . $assessment->title"
                                    button-label="Edit"
                                    icon="pencil"
                                    max-width="max-w-3xl"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._assessment-form', ['action' => route('admin.assessments.update', $assessment), 'method' => 'PUT', 'assessment' => $assessment])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.assessments.destroy', $assessment) }}" onsubmit="return confirm('Hapus evaluasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada evaluasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $assessments->links() }}</div>

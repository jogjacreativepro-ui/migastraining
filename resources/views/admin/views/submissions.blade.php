<form method="get" class="mb-6 flex flex-wrap items-center gap-2.5 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
    <select name="status" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
        <option value="">Semua Status</option>
        @foreach($statuses as $s)
            <option value="{{ $s->value }}" @selected($statusFilter === $s->value)>{{ $s->getLabel() }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-xl bg-navy px-3.5 py-1.5 text-xs font-bold text-white hover:bg-industrial">Filter</button>
</form>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Peserta &amp; Tugas</th>
                    <th class="px-5 py-3.5">Jawaban &amp; Lampiran</th>
                    <th class="px-5 py-3.5">Dikirim</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($submissions as $sub)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $sub->user?->name }}</p>
                            <p class="text-slate-500">{{ $sub->assignment?->title }}</p>
                        </td>
                        <td class="max-w-sm px-5 py-4 text-slate-600">
                            <p>{{ \Illuminate\Support\Str::limit((string) ($sub->answer ?? '—'), 90) }}</p>
                            @if($sub->file_path)
                                <a href="{{ route('files.show', ['kind' => 'submission', 'id' => $sub->id]) }}" class="mt-1 inline-flex items-center gap-1 font-semibold text-industrial hover:underline">
                                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                                    <span>{{ $sub->file_name ?: 'Unduh Lampiran PDF' }}</span>
                                </a>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-500">{{ $sub->submitted_at?->format('d M Y H:i') }}</td>
                        <td class="px-5 py-4"><x-status-badge :label="$sub->status->getLabel()" :tone="$sub->status->getColor()" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <x-admin-modal
                                :title="'Nilai Tugas — ' . $sub->user?->name"
                                button-label="Nilai Tugas"
                                icon="check-circle-2"
                                button-class="inline-flex items-center gap-1.5 rounded-xl bg-industrial px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-600"
                            >
                                <form method="post" action="{{ route('admin.submissions.grade', $sub) }}" class="grid gap-4 text-left" data-busy-form>
                                    @csrf
                                    <label class="grid gap-1 text-xs font-bold text-navy">
                                        Keputusan
                                        <select name="status" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
                                            <option value="{{ \App\Enums\SubmissionStatus::Passed->value }}" @selected($sub->status !== \App\Enums\SubmissionStatus::Revision)>Lulus</option>
                                            <option value="{{ \App\Enums\SubmissionStatus::Revision->value }}" @selected($sub->status === \App\Enums\SubmissionStatus::Revision)>Perlu revisi</option>
                                        </select>
                                    </label>
                                    <label class="grid gap-1 text-xs font-bold text-navy">
                                        Masukan Instruktur
                                        <textarea name="feedback" rows="3" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $sub->feedback }}</textarea>
                                    </label>
                                    <div class="flex justify-end">
                                        <button type="submit" class="rounded-xl bg-industrial px-4 py-2 text-xs font-bold text-white hover:bg-blue-600">Simpan Penilaian</button>
                                    </div>
                                </form>
                            </x-admin-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada pengumpulan tugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $submissions->links() }}</div>

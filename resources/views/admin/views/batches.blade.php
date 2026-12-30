<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <form method="get" class="flex flex-wrap items-center gap-2.5 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
        <select name="status" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
            <option value="">Semua Status</option>
            @foreach($statuses as $s)
                <option value="{{ $s->value }}" @selected($statusFilter === $s->value)>{{ $s->getLabel() }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-navy px-3.5 py-1.5 text-xs font-bold text-white hover:bg-industrial">Filter</button>
    </form>

    <x-admin-modal title="Tambah Batch Pelatihan" button-label="Tambah Batch" icon="plus" max-width="max-w-3xl">
        @include('admin.views.partials._batch-form', ['action' => route('admin.batches.store'), 'method' => 'POST', 'batch' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Program</th>
                    <th class="px-5 py-3.5">Periode</th>
                    <th class="px-5 py-3.5">Format</th>
                    <th class="px-5 py-3.5">Kuota &amp; Biaya</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($batches as $batch)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $batch->program?->title ?? $batch->program_slug }}</p>
                            <p class="text-[11px] text-slate-400">{{ $batch->registrations_count }} pendaftar</p>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-700">{{ $batch->dateRangeLabel() }}</td>
                        <td class="px-5 py-4 text-slate-600">{{ $batch->delivery_format }}</td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-navy">{{ $batch->setting?->capacity ? $batch->setting->capacity.' kursi' : '—' }}</p>
                            <p class="text-slate-500">{{ $batch->setting?->price !== null ? \App\Support\Formatters::rupiah($batch->setting->price) : '—' }}</p>
                        </td>
                        <td class="px-5 py-4"><x-status-badge :label="$batch->status->getLabel()" :tone="$batch->status->getColor()" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Edit Batch — ' . ($batch->program?->title ?? $batch->program_slug)"
                                    button-label="Edit"
                                    icon="pencil"
                                    max-width="max-w-3xl"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._batch-form', ['action' => route('admin.batches.update', $batch), 'method' => 'PUT', 'batch' => $batch])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.batches.destroy', $batch) }}" onsubmit="return confirm('Hapus batch ini?')">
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
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada jadwal batch pelatihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $batches->links() }}</div>

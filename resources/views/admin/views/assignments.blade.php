<div class="mb-5 flex justify-end">
    <x-admin-modal title="Tambah Tugas & Praktik" button-label="Tambah Tugas" icon="plus">
        @include('admin.views.partials._assignment-form', ['action' => route('admin.assignments.store'), 'method' => 'POST', 'assignment' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Tugas</th>
                    <th class="px-5 py-3.5">Program</th>
                    <th class="px-5 py-3.5">Batas Waktu</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($assignments as $assignment)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $assignment->title }}</p>
                            <p class="text-[11px] text-slate-400">{{ $assignment->submissions_count }} pengumpulan</p>
                        </td>
                        <td class="px-5 py-4 text-slate-600">{{ $assignment->batch?->program?->title }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-500">{{ $assignment->due_at?->format('d M Y H:i') ?? 'Tidak ada' }}</td>
                        <td class="px-5 py-4"><x-status-badge :label="$assignment->is_published ? 'Terbit' : 'Draft'" :tone="$assignment->is_published ? 'success' : 'gray'" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Edit Tugas — ' . $assignment->title"
                                    button-label="Edit"
                                    icon="pencil"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._assignment-form', ['action' => route('admin.assignments.update', $assignment), 'method' => 'PUT', 'assignment' => $assignment])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.assignments.destroy', $assignment) }}" onsubmit="return confirm('Hapus tugas ini?')">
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
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada tugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $assignments->links() }}</div>

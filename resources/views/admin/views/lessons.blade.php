<div class="mb-5 flex justify-end">
    <x-admin-modal title="Tambah Materi Pembelajaran" button-label="Tambah Materi" icon="plus" max-width="max-w-3xl">
        @include('admin.views.partials._lesson-form', ['action' => route('admin.lessons.store'), 'method' => 'POST', 'lesson' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Materi &amp; Modul</th>
                    <th class="px-5 py-3.5">Program</th>
                    <th class="px-5 py-3.5">Jenis</th>
                    <th class="px-5 py-3.5">Lampiran</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($lessons as $lesson)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="text-[11px] font-bold text-industrial">{{ $lesson->module_title }}</p>
                            <p class="font-bold text-navy">{{ $lesson->title }}</p>
                        </td>
                        <td class="px-5 py-4 text-slate-600">{{ $lesson->batch?->program?->title }}</td>
                        <td class="px-5 py-4"><x-status-badge :label="$lesson->kind->getLabel()" tone="primary" /></td>
                        <td class="px-5 py-4">
                            @if($lesson->file_path)
                                <a href="{{ route('files.show', ['kind' => 'lesson', 'id' => $lesson->id]) }}" class="inline-flex items-center gap-1 font-semibold text-industrial hover:underline">
                                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                                    <span>{{ \Illuminate\Support\Str::limit($lesson->file_name ?: 'Unduh', 24) }}</span>
                                </a>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge :label="$lesson->is_published ? 'Terbit' : 'Draft'" :tone="$lesson->is_published ? 'success' : 'gray'" />
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Edit Materi — ' . $lesson->title"
                                    button-label="Edit"
                                    icon="pencil"
                                    max-width="max-w-3xl"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._lesson-form', ['action' => route('admin.lessons.update', $lesson), 'method' => 'PUT', 'lesson' => $lesson])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.lessons.destroy', $lesson) }}" onsubmit="return confirm('Hapus materi ini?')">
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
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada materi pembelajaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $lessons->links() }}</div>

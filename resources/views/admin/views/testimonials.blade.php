<div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/90 bg-white px-5 py-3.5 text-xs">
    <p class="text-slate-600">
        Hingga <strong class="text-navy">3 testimoni terbit terbaru</strong> otomatis mengisi panel melebar (Expanding Blades) di section <strong class="text-navy">Pengalaman Peserta</strong> beranda.
    </p>
    <a href="{{ route('admin.home-content.edit', ['tab' => 'experience']) }}" class="inline-flex shrink-0 items-center gap-1.5 font-bold text-industrial hover:underline">
        <i data-lucide="layers" class="h-3.5 w-3.5 shrink-0"></i>
        <span>Edit panel bawaan &amp; hook</span>
    </a>
</div>

<div class="mb-5 flex justify-end">
    <x-admin-modal title="Tambah Testimoni" button-label="Tambah Testimoni" icon="plus">
        @include('admin.views.partials._testimonial-form', ['action' => route('admin.testimonials.store'), 'method' => 'POST', 'testimonial' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Nama &amp; Instansi</th>
                    <th class="px-5 py-3.5">Kutipan</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($testimonials as $item)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $item->name }}</p>
                            <p class="text-slate-500">{{ $item->organization ?: '—' }}</p>
                        </td>
                        <td class="max-w-md px-5 py-4 text-slate-600">{{ \Illuminate\Support\Str::limit($item->quote, 90) }}</td>
                        <td class="px-5 py-4"><x-status-badge :label="$item->is_published ? 'Terbit' : 'Draft'" :tone="$item->is_published ? 'success' : 'gray'" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Edit Testimoni — ' . $item->name"
                                    button-label="Edit"
                                    icon="pencil"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._testimonial-form', ['action' => route('admin.testimonials.update', $item), 'method' => 'PUT', 'testimonial' => $item])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('Hapus testimoni ini?')">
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
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada testimoni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $testimonials->links() }}</div>

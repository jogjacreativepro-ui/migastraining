<div class="mb-5 flex justify-end">
    <x-admin-modal title="Tambah FAQ" button-label="Tambah FAQ" icon="plus">
        @include('admin.views.partials._faq-form', ['action' => route('admin.faqs.store'), 'method' => 'POST', 'faq' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">#</th>
                    <th class="px-5 py-3.5">Pertanyaan</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($faqs as $faq)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4 font-bold text-slate-400">{{ $faq->sort_order }}</td>
                        <td class="px-5 py-4 font-bold text-navy">{{ $faq->question }}</td>
                        <td class="px-5 py-4"><x-status-badge :label="$faq->is_published ? 'Terbit' : 'Draft'" :tone="$faq->is_published ? 'success' : 'gray'" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Edit FAQ'"
                                    button-label="Edit"
                                    icon="pencil"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._faq-form', ['action' => route('admin.faqs.update', $faq), 'method' => 'PUT', 'faq' => $faq])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Hapus FAQ ini?')">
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
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada FAQ.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $faqs->links() }}</div>

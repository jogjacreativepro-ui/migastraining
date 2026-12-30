<div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/90 bg-white px-5 py-3.5 text-xs">
    <p class="text-slate-600">
        Profil berstatus <strong class="text-navy">Terbit</strong> otomatis tampil di halaman Instruktur dan di section <strong class="text-navy">Instruktur &amp; Praktisi</strong> beranda (format tipografi dengan inisial tanpa foto).
    </p>
    <a href="{{ route('admin.home-content.edit', ['tab' => 'instructors']) }}" class="inline-flex shrink-0 items-center gap-1.5 font-bold text-industrial hover:underline">
        <i data-lucide="layers" class="h-3.5 w-3.5 shrink-0"></i>
        <span>Edit teks section beranda</span>
    </a>
</div>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="get" action="{{ route('admin.instructors.index') }}" class="flex w-full max-w-sm items-center gap-2">
        <div class="relative flex-1">
            <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input name="q" value="{{ $search ?? '' }}" placeholder="Cari nama atau keahlian instruktur…"
                class="w-full rounded-xl border border-slate-200 bg-white py-2 pr-3 pl-9 text-xs text-navy placeholder:text-slate-400 focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </div>
        @if(!empty($search))
            <a href="{{ route('admin.instructors.index') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 hover:text-navy">Reset</a>
        @endif
    </form>

    <x-admin-modal title="Tambah Instruktur" button-label="Tambah Instruktur" icon="plus" max-width="max-w-3xl">
        @include('admin.views.partials._instructor-form', ['action' => route('admin.instructors.store'), 'method' => 'POST', 'instructor' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Nama</th>
                    <th class="px-5 py-3.5">Keahlian</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($instructors as $inst)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($avatar = \App\Support\Formatters::safeAssetOrUrl($inst->photo))
                                    <img src="{{ $avatar }}" alt="" class="h-9 w-9 shrink-0 rounded-full object-cover outline-1 -outline-offset-1 outline-black/10" loading="lazy">
                                @else
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-navy/8 font-display text-xs font-extrabold text-navy">
                                        {{ mb_strtoupper(mb_substr($inst->name, 0, 1)) }}
                                    </span>
                                @endif
                                <span class="font-bold text-navy">{{ $inst->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-600">{{ \Illuminate\Support\Str::limit((string) ($inst->expertise ?? '—'), 65) }}</td>
                        <td class="px-5 py-4"><x-status-badge :label="$inst->is_published ? 'Terbit' : 'Draft'" :tone="$inst->is_published ? 'success' : 'gray'" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Edit Instruktur — ' . $inst->name"
                                    button-label="Edit"
                                    icon="pencil"
                                    max-width="max-w-3xl"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._instructor-form', ['action' => route('admin.instructors.update', $inst), 'method' => 'PUT', 'instructor' => $inst])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.instructors.destroy', $inst) }}" onsubmit="return confirm('Hapus instruktur {{ $inst->name }}?')">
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
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada data instruktur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $instructors->links() }}</div>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="get" action="{{ route('admin.articles.index') }}" class="flex w-full max-w-sm items-center gap-2">
        <div class="relative flex-1">
            <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input name="q" value="{{ $search ?? '' }}" placeholder="Cari judul, slug, atau kategori…"
                class="w-full rounded-xl border border-slate-200 bg-white py-2 pr-3 pl-9 text-xs text-navy placeholder:text-slate-400 focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </div>
        @if(!empty($search))
            <a href="{{ route('admin.articles.index') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 hover:text-navy">Reset</a>
        @endif
    </form>

    <x-admin-modal title="Tambah Artikel" button-label="Tambah Artikel" icon="plus" max-width="max-w-3xl">
        @include('admin.views.partials._article-form', ['action' => route('admin.articles.store'), 'method' => 'POST', 'article' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Judul</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Terbit</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($articles as $article)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($thumb = \App\Support\Formatters::safeAssetOrUrl($article->image))
                                    <img src="{{ $thumb }}" alt="" class="h-10 w-14 shrink-0 rounded-lg object-cover outline-1 -outline-offset-1 outline-black/10" loading="lazy">
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-navy">{{ $article->title }}</p>
                                    <p class="font-mono text-[11px] text-slate-400">{{ $article->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4"><x-status-badge :label="$article->category" tone="info" /></td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-600">{{ $article->published_at?->format('d M Y H:i') ?? 'Draft' }}</td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Edit Artikel — ' . $article->title"
                                    button-label="Edit"
                                    icon="pencil"
                                    max-width="max-w-3xl"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._article-form', ['action' => route('admin.articles.update', $article->id), 'method' => 'PUT', 'article' => $article])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.articles.destroy', $article->id) }}" onsubmit="return confirm('Hapus artikel ini?')">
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
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $articles->links() }}</div>

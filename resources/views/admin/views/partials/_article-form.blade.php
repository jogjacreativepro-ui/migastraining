<form method="post" action="{{ $action }}" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy">
        Judul Artikel
        <input name="title" required maxlength="200" value="{{ $article?->title }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Slug (URL)
        <input name="slug" required maxlength="140" pattern="[a-z0-9-]+" value="{{ $article?->slug }}" class="rounded-xl border border-slate-300 px-3 py-2 font-mono text-xs font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Kategori
        <input name="category" required maxlength="80" value="{{ $article?->category }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Tanggal Terbit (WIB, kosongkan = draft)
        <input type="datetime-local" name="published_at" value="{{ $article?->published_at?->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        URL Gambar (HTTPS)
        <input type="url" name="image" maxlength="500" value="{{ $article?->image }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Ringkasan
        <textarea name="excerpt" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $article?->excerpt }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Isi Artikel
        <textarea name="body" required rows="7" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $article?->body }}</textarea>
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Artikel</button>
    </div>
</form>

<form method="post" action="{{ $action }}" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Pertanyaan
        <input name="question" required maxlength="255" value="{{ $faq?->question }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Jawaban
        <textarea name="answer" required rows="4" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $faq?->answer }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Urutan
        <input type="number" name="sort_order" required min="0" value="{{ $faq?->sort_order ?? 0 }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="flex items-center gap-2.5 self-end pb-2 text-xs font-bold text-navy">
        <input type="checkbox" name="is_published" value="1" @checked($faq?->is_published) class="h-4 w-4 accent-industrial">
        <span>Publikasikan FAQ</span>
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan FAQ</button>
    </div>
</form>

<form method="post" action="{{ $action }}" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Batch Pelatihan
        <select name="batch_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($batches as $b)
                <option value="{{ $b->id }}" @selected($assignment?->batch_id === $b->id)>
                    {{ $b->program?->title ?? $b->program_slug }} ({{ $b->start_date->format('d M Y') }})
                </option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Judul Tugas
        <input name="title" required maxlength="200" value="{{ $assignment?->title }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Batas Pengumpulan (WIB)
        <input type="datetime-local" name="due_at" value="{{ $assignment?->due_at?->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Instruksi Tugas
        <textarea name="instructions" required rows="4" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $assignment?->instructions }}</textarea>
    </label>
    <label class="flex items-center gap-2.5 sm:col-span-2 text-xs font-bold text-navy">
        <input type="checkbox" name="is_published" value="1" @checked($assignment?->is_published) class="h-4 w-4 accent-industrial">
        <span>Terbitkan ke Peserta</span>
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Tugas</button>
    </div>
</form>

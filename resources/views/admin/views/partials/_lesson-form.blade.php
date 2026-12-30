<form method="post" action="{{ $action }}" enctype="multipart/form-data" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Batch Pelatihan
        <select name="batch_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($batches as $b)
                <option value="{{ $b->id }}" @selected($lesson?->batch_id === $b->id)>
                    {{ $b->program?->title ?? $b->program_slug }} ({{ $b->start_date->format('d M Y') }})
                </option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Nama Modul
        <input name="module_title" required maxlength="180" value="{{ $lesson?->module_title }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Jenis Materi
        <select name="kind" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($lessonKinds as $k)
                <option value="{{ $k->value }}" @selected(($lesson?->kind ?? \App\Enums\LessonKind::Reading) === $k)>{{ $k->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Judul Materi
        <input name="title" required maxlength="200" value="{{ $lesson?->title }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Urutan
        <input type="number" name="sort_order" min="0" value="{{ $lesson?->sort_order ?? 0 }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Isi Materi / Ringkasan
        <textarea name="body" rows="4" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $lesson?->body }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        URL Video Eksternal (HTTPS)
        <input type="url" name="video_url" maxlength="500" value="{{ $lesson?->video_url }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        File Privat (PDF / PPTX / MP4, maks. 200 MB)
        @if($lesson?->file_name)
            <span class="text-[11px] font-normal text-slate-500">File saat ini: {{ $lesson->file_name }} (unggah ulang untuk mengganti)</span>
        @endif
        <input type="file" name="lesson_file" accept=".pdf,.mp4,.pptx,application/pdf,video/mp4,application/vnd.openxmlformats-officedocument.presentationml.presentation" class="rounded-xl border border-slate-300 p-2 text-xs font-normal">
    </label>
    <label class="flex items-center gap-2.5 sm:col-span-2 text-xs font-bold text-navy">
        <input type="checkbox" name="is_published" value="1" @checked($lesson?->is_published) class="h-4 w-4 accent-industrial">
        <span>Terbitkan ke Peserta</span>
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Materi</button>
    </div>
</form>

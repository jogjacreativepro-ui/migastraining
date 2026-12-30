@php $selectedInstructors = $program ? $program->instructors->pluck('id')->all() : []; @endphp
<form method="post" action="{{ $action }}" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy">
        Judul Program
        <input name="title" required maxlength="180" value="{{ $program?->title }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Slug (URL)
        <input name="slug" required maxlength="100" pattern="[a-z0-9-]+" value="{{ $program?->slug }}" class="rounded-xl border border-slate-300 px-3 py-2 font-mono text-xs font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Subjudul
        <input name="subtitle" required maxlength="255" value="{{ $program?->subtitle }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Kategori
        <input name="category" required maxlength="80" value="{{ $program?->category }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Urutan
        <input type="number" name="sort_order" required min="0" value="{{ $program?->sort_order ?? 1 }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="flex items-center gap-2.5 self-end rounded-xl border border-slate-200 bg-mist px-3.5 py-2.5 text-xs font-bold text-navy">
        <input type="checkbox" name="is_active" value="1" @checked($program ? $program->is_active : true) class="h-4 w-4 accent-industrial">
        <span>Tampilkan Program Aktif</span>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Path / URL Gambar
        <input name="image" required maxlength="500" value="{{ $program?->image ?? '/assets/images/migas-refinery-hero.png' }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Deskripsi Singkat
        <textarea name="description" required rows="3" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $program?->description }}</textarea>
    </label>

    <div class="grid gap-1.5 sm:col-span-2">
        <span class="text-xs font-bold text-navy">Instruktur Pengajar</span>
        <div class="flex flex-wrap gap-2 rounded-xl border border-slate-200 bg-mist/60 p-3">
            @forelse($instructors as $inst)
                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-navy">
                    <input type="checkbox" name="instructor_ids[]" value="{{ $inst->id }}" @checked(in_array($inst->id, $selectedInstructors, true)) class="accent-industrial">
                    <span>{{ $inst->name }}</span>
                </label>
            @empty
                <span class="text-xs text-slate-500">Belum ada data instruktur.</span>
            @endforelse
        </div>
    </div>

    <div class="border-t border-slate-200 pt-3 sm:col-span-2">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Detail Kurikulum</p>
    </div>

    <label class="grid gap-1 text-xs font-bold text-navy">
        Level
        <input name="level" maxlength="80" value="{{ $program?->detail?->level }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Durasi
        <input name="duration" maxlength="100" value="{{ $program?->detail?->duration }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Metode
        <select name="method" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            <option value="">— Pilih Metode —</option>
            @foreach($methods as $m)
                <option value="{{ $m->value }}" @selected($program?->detail?->method === $m)>{{ $m->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Tujuan Pembelajaran
        <textarea name="objectives" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $program?->detail?->objectives }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Kurikulum &amp; Modul
        <textarea name="curriculum" rows="3" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $program?->detail?->curriculum }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Persyaratan
        <textarea name="requirements" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $program?->detail?->requirements }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Sasaran Peserta
        <textarea name="audience" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $program?->detail?->audience }}</textarea>
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Program</button>
    </div>
</form>

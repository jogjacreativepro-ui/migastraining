<form method="post" action="{{ $action }}" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy">
        Nama Lengkap
        <input name="name" required maxlength="160" value="{{ $instructor?->name }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        URL Foto (Opsional, untuk halaman Instruktur)
        <input type="url" name="photo" maxlength="500" value="{{ $instructor?->photo }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Bio Profesional
        <textarea name="bio" required rows="3" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $instructor?->bio }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Bidang Keahlian
        <textarea name="expertise" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $instructor?->expertise }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Pengalaman Kerja
        <textarea name="experience" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $instructor?->experience }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Kualifikasi &amp; Sertifikasi
        <textarea name="certifications" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $instructor?->certifications }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Riwayat Pelatihan
        <textarea name="training_history" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $instructor?->training_history }}</textarea>
    </label>
    <label class="flex items-center gap-2.5 sm:col-span-2 text-xs font-bold text-navy">
        <input type="checkbox" name="is_published" value="1" @checked($instructor?->is_published) class="h-4 w-4 accent-industrial">
        <span>Publikasikan Profil</span>
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Instruktur</button>
    </div>
</form>

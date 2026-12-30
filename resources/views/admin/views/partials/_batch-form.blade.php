<form method="post" action="{{ $action }}" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy">
        Program Pelatihan
        <select name="program_slug" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($programs as $p)
                <option value="{{ $p->slug }}" @selected($batch?->program_slug === $p->slug)>{{ $p->title }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Status Batch
        <select name="status" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($statuses as $s)
                <option value="{{ $s->value }}" @selected(($batch?->status ?? \App\Enums\BatchStatus::Proposed) === $s)>{{ $s->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Tanggal Mulai
        <input type="date" name="start_date" required value="{{ $batch?->start_date?->format('Y-m-d') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Tanggal Selesai
        <input type="date" name="end_date" required value="{{ $batch?->end_date?->format('Y-m-d') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Format Penyampaian
        <input name="delivery_format" required maxlength="80" value="{{ $batch?->delivery_format ?? 'Daring' }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Lokasi
        <input name="location" maxlength="180" value="{{ $batch?->location }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>

    <div class="border-t border-slate-200 pt-3 sm:col-span-2">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Pengaturan Pendaftaran Resmi</p>
    </div>

    <label class="grid gap-1 text-xs font-bold text-navy">
        Kuota Peserta
        <input type="number" name="capacity" min="1" value="{{ $batch?->setting?->capacity }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Biaya (IDR, 0 jika gratis)
        <input type="number" step="0.01" name="price" min="0" value="{{ $batch?->setting?->price }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Batas Pendaftaran (WIB)
        <input type="datetime-local" name="registration_deadline" value="{{ $batch?->setting?->registration_deadline?->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Metode
        <select name="method" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            <option value="">— Opsional —</option>
            @foreach($methods as $m)
                <option value="{{ $m->value }}" @selected($batch?->setting?->method === $m)>{{ $m->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Instruksi Pembayaran
        <textarea name="payment_instructions" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $batch?->setting?->payment_instructions }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Perlengkapan Peserta
        <textarea name="equipment" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $batch?->setting?->equipment }}</textarea>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Informasi Praktik
        <textarea name="practical_info" rows="2" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $batch?->setting?->practical_info }}</textarea>
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Batch</button>
    </div>
</form>

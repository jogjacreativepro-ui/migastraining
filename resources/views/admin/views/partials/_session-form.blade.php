<form method="post" action="{{ $action }}" class="grid gap-4 text-left sm:grid-cols-2" data-busy-form>
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Batch Pelatihan
        <select name="batch_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($batches as $b)
                <option value="{{ $b->id }}" @selected($session?->batch_id === $b->id)>
                    {{ $b->program?->title ?? $b->program_slug }} ({{ $b->start_date->format('d M Y') }})
                </option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Judul Sesi
        <input name="title" required maxlength="200" value="{{ $session?->title }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Metode
        <select name="method" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            @foreach($methods as $m)
                <option value="{{ $m->value }}" @selected(($session?->method ?? \App\Enums\DeliveryMethod::Online) === $m)>{{ $m->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Mulai (WIB)
        <input type="datetime-local" name="starts_at" required value="{{ $session?->starts_at?->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Selesai (WIB)
        <input type="datetime-local" name="ends_at" required value="{{ $session?->ends_at?->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Instruktur
        <select name="instructor_id" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
            <option value="">— Belum Ditentukan —</option>
            @foreach($instructors as $inst)
                <option value="{{ $inst->id }}" @selected($session?->instructor_id === $inst->id)>{{ $inst->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy">
        Lokasi Tatap Muka
        <input name="location" maxlength="255" value="{{ $session?->location }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>
    <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
        Tautan Kelas Daring (HTTPS)
        <input type="url" name="meeting_url" maxlength="500" value="{{ $session?->meeting_url }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
    </label>

    <div class="flex justify-end sm:col-span-2">
        <button type="submit" class="rounded-xl bg-industrial px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Sesi</button>
    </div>
</form>

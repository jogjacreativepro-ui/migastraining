<form method="get" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
    <label class="grid min-w-[180px] gap-1 text-xs font-bold text-navy">
        Jenis Permintaan
        <select name="request_type" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-normal focus:border-industrial focus:outline-none">
            <option value="">Semua jenis</option>
            @foreach(\App\Enums\TrainingRequestType::cases() as $t)
                <option value="{{ $t->value }}" @selected($typeFilter === $t->value)>{{ $t->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid min-w-[180px] gap-1 text-xs font-bold text-navy">
        Status
        <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-normal focus:border-industrial focus:outline-none">
            <option value="">Semua status</option>
            @foreach($requestStatuses as $rs)
                <option value="{{ $rs->value }}" @selected($statusFilter === $rs->value)>{{ $rs->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <button type="submit" class="rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-industrial">Filter</button>
    @if($typeFilter !== '' || $statusFilter !== '')
        <a href="{{ route('admin.requests.index') }}" class="rounded-xl border border-slate-200 bg-mist px-3.5 py-2 text-xs font-bold text-navy">Reset</a>
    @endif
</form>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Jenis &amp; Tanggal</th>
                    <th class="px-5 py-3.5">Pemohon</th>
                    <th class="px-5 py-3.5">Ringkasan Kebutuhan</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Ubah Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($requests as $req)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <x-status-badge :label="$req->request_type->getLabel()" tone="primary" />
                            <p class="mt-1 text-[11px] text-slate-400">{{ $req->created_at?->format('d M Y H:i') }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $req->full_name }}</p>
                            <p class="text-slate-500">{{ $req->organization ?: 'Perorangan' }}</p>
                            <p class="text-slate-600">{{ $req->contact }}</p>
                        </td>
                        <td class="max-w-md px-5 py-4 text-slate-600">
                            @if($req->program?->title)<p class="font-semibold text-navy">{{ $req->program->title }}</p>@endif
                            @if($req->schedule_location)<p>Jadwal/Lokasi: {{ $req->schedule_location }}</p>@endif
                            @if($req->sector_program)<p>Sektor: {{ $req->sector_program }}</p>@endif
                            @if($req->participants)<p>Peserta: {{ $req->participants }} orang</p>@endif
                            @if($req->learning_goal || $req->session_topic || $req->preferences)
                                <p class="mt-1 text-slate-500">{{ \Illuminate\Support\Str::limit($req->learning_goal ?: $req->session_topic ?: $req->preferences, 120) }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4"><x-status-badge :label="$req->status->getLabel()" :tone="$req->status->getColor()" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <form method="post" action="{{ route('admin.requests.update', $req) }}" class="inline-flex items-center gap-2" data-busy-form>
                                @csrf
                                @method('PUT')
                                <select name="status" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                    @foreach($requestStatuses as $rs)
                                        <option value="{{ $rs->value }}" @selected($req->status === $rs)>{{ $rs->getLabel() }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg bg-industrial px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-600">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada permintaan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $requests->links() }}</div>

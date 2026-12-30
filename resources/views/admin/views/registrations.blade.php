<form method="get" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
    <label class="grid min-w-[200px] flex-1 gap-1 text-xs font-bold text-navy">
        Cari peserta
        <input type="search" name="q" value="{{ $search }}" placeholder="Nama atau email peserta"
            class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-normal focus:border-industrial focus:outline-none">
    </label>
    <label class="grid min-w-[160px] gap-1 text-xs font-bold text-navy">
        Status Pendaftaran
        <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-normal focus:border-industrial focus:outline-none">
            <option value="">Semua status</option>
            @foreach($allStatuses as $s)
                <option value="{{ $s->value }}" @selected($statusFilter === $s->value)>{{ $s->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <label class="grid min-w-[160px] gap-1 text-xs font-bold text-navy">
        Pembayaran
        <select name="payment_status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-normal focus:border-industrial focus:outline-none">
            <option value="">Semua status</option>
            @foreach($paymentStatuses as $p)
                <option value="{{ $p->value }}" @selected($paymentFilter === $p->value)>{{ $p->getLabel() }}</option>
            @endforeach
        </select>
    </label>
    <button type="submit" class="rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-industrial">Filter</button>
    @if($search !== '' || $statusFilter !== '' || $paymentFilter !== '')
        <a href="{{ route('admin.registrations.index') }}" class="rounded-xl border border-slate-200 bg-mist px-3.5 py-2 text-xs font-bold text-navy">Reset</a>
    @endif
</form>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Kode &amp; Peserta</th>
                    <th class="px-5 py-3.5">Program &amp; Jadwal</th>
                    <th class="px-5 py-3.5">Biaya</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Pembayaran</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registrations as $reg)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <span class="font-mono text-[11px] text-slate-400">{{ $reg->code }}</span>
                            <p class="font-bold text-navy">{{ $reg->user?->name }}</p>
                            <p class="text-slate-500">{{ $reg->user?->email }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-navy">{{ $reg->batch?->program?->title }}</p>
                            <p class="text-slate-500">{{ $reg->batch?->dateRangeLabel() }}</p>
                        </td>
                        <td class="px-5 py-4 font-semibold text-navy whitespace-nowrap">{{ \App\Support\Formatters::rupiah($reg->price) }}</td>
                        <td class="px-5 py-4"><x-status-badge :label="$reg->status->getLabel()" :tone="$reg->status->getColor()" /></td>
                        <td class="px-5 py-4"><x-status-badge :label="$reg->payment_status->getLabel()" :tone="$reg->payment_status->getColor()" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <x-admin-modal
                                :title="'Verifikasi ' . $reg->code"
                                button-label="Tinjau"
                                icon="check-circle-2"
                                button-class="inline-flex items-center gap-1.5 rounded-xl bg-industrial px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-600"
                            >
                                <form method="post" action="{{ route('admin.registrations.review', $reg) }}" class="grid gap-4 text-left" data-busy-form>
                                    @csrf
                                    <div class="rounded-xl bg-mist p-3.5 text-xs text-slate-600">
                                        <p class="font-bold text-navy">{{ $reg->user?->name }} ({{ $reg->user?->email }})</p>
                                        <p class="mt-0.5">{{ $reg->batch?->program?->title }} &middot; {{ \App\Support\Formatters::rupiah($reg->price) }}</p>
                                    </div>
                                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                                        Status Pendaftaran
                                        <select name="status" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
                                            @foreach($reviewStatuses as $rs)
                                                <option value="{{ $rs->value }}" @selected($reg->status === $rs)>{{ $rs->getLabel() }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                                        Status Pembayaran
                                        <select name="payment_status" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
                                            @foreach($paymentStatuses as $ps)
                                                <option value="{{ $ps->value }}" @selected($reg->payment_status === $ps)>{{ $ps->getLabel() }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                                        Catatan Admin untuk Peserta
                                        <textarea name="admin_remarks" rows="3" class="rounded-xl border border-slate-300 p-3 text-sm font-normal">{{ $reg->admin_remarks }}</textarea>
                                    </label>
                                    <div class="flex justify-end">
                                        <button type="submit" class="rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Simpan Keputusan</button>
                                    </div>
                                </form>
                            </x-admin-modal>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data pendaftaran yang sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $registrations->links() }}</div>

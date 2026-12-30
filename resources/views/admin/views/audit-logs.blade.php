<form method="get" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
    <label class="grid min-w-[220px] flex-1 gap-1 text-xs font-bold text-navy">
        Cari aksi atau detail
        <input type="search" name="q" value="{{ $search }}" placeholder="Contoh: registration.review, attendance"
            class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-normal focus:border-industrial focus:outline-none">
    </label>
    <button type="submit" class="rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-industrial">Cari</button>
</form>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Waktu</th>
                    <th class="px-5 py-3.5">Aktor</th>
                    <th class="px-5 py-3.5">Aksi</th>
                    <th class="px-5 py-3.5">Subjek ID</th>
                    <th class="px-5 py-3.5">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-5 py-3.5 whitespace-nowrap text-slate-500">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                        <td class="px-5 py-3.5 font-semibold text-navy">{{ $log->actor?->email ?? 'Sistem' }}</td>
                        <td class="px-5 py-3.5"><span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-navy">{{ $log->action }}</span></td>
                        <td class="px-5 py-3.5 text-slate-500">{{ $log->subject_id ?? '—' }}</td>
                        <td class="max-w-md px-5 py-3.5 font-mono text-[11px] text-slate-600 break-all">{{ $log->detail ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada catatan audit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $logs->links() }}</div>

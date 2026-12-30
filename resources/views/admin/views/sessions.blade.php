<div class="mb-5 flex justify-end">
    <x-admin-modal title="Tambah Sesi Pelatihan" button-label="Tambah Sesi" icon="plus">
        @include('admin.views.partials._session-form', ['action' => route('admin.sessions.store'), 'method' => 'POST', 'session' => null])
    </x-admin-modal>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Sesi &amp; Program</th>
                    <th class="px-5 py-3.5">Waktu (WIB)</th>
                    <th class="px-5 py-3.5">Metode</th>
                    <th class="px-5 py-3.5">Presensi Hingga</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sessions as $session)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $session->title }}</p>
                            <p class="text-slate-500">{{ $session->batch?->program?->title }}</p>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                            {{ $session->starts_at->format('d M Y H:i') }} — {{ $session->ends_at->format('H:i') }}
                        </td>
                        <td class="px-5 py-4"><x-status-badge :label="$session->method->getLabel()" tone="primary" /></td>
                        <td class="px-5 py-4 text-slate-500 whitespace-nowrap">{{ $session->attendance_close_at?->format('d M Y H:i') ?? 'Belum dibuka' }}</td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-admin-modal
                                    :title="'Buka Presensi — ' . $session->title"
                                    button-label="Buka Presensi"
                                    icon="qr-code"
                                    max-width="max-w-md"
                                    button-class="inline-flex items-center gap-1 rounded-lg bg-sky-50 px-2.5 py-1.5 text-xs font-bold text-sky-700 ring-1 ring-inset ring-sky-200 hover:bg-sky-100"
                                >
                                    <form method="post" action="{{ route('admin.sessions.open-attendance', $session) }}" class="grid gap-4 text-left" data-busy-form>
                                        @csrf
                                        <label class="grid gap-1 text-xs font-bold text-navy">
                                            Buka Presensi
                                            <input type="datetime-local" name="opens_at" required value="{{ now()->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
                                        </label>
                                        <label class="grid gap-1 text-xs font-bold text-navy">
                                            Tutup Presensi
                                            <input type="datetime-local" name="closes_at" required value="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-normal">
                                        </label>
                                        <div class="flex justify-end">
                                            <button type="submit" class="rounded-xl bg-industrial px-4 py-2 text-xs font-bold text-white hover:bg-blue-600">Terbitkan Tautan Presensi</button>
                                        </div>
                                    </form>
                                </x-admin-modal>

                                <x-admin-modal
                                    :title="'Edit Sesi — ' . $session->title"
                                    button-label="Edit"
                                    icon="pencil"
                                    button-class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial"
                                >
                                    @include('admin.views.partials._session-form', ['action' => route('admin.sessions.update', $session), 'method' => 'PUT', 'session' => $session])
                                </x-admin-modal>

                                <form method="post" action="{{ route('admin.sessions.destroy', $session) }}" onsubmit="return confirm('Hapus sesi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada sesi terjadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $sessions->links() }}</div>

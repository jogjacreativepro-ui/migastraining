<form method="get" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
    <label class="grid min-w-[220px] flex-1 gap-1 text-xs font-bold text-navy">
        Cari peserta
        <input type="search" name="q" value="{{ $search }}" placeholder="Nama atau email peserta"
            class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-normal focus:border-industrial focus:outline-none">
    </label>
    <button type="submit" class="rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white hover:bg-industrial">Cari</button>
    @if($search !== '')
        <a href="{{ route('admin.enrollments.index') }}" class="rounded-xl border border-slate-200 bg-mist px-3.5 py-2 text-xs font-bold text-navy">Reset</a>
    @endif
</form>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Peserta</th>
                    <th class="px-5 py-3.5">Program &amp; Selesai Kelas</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">No. Sertifikat</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($enrollments as $en)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $en->registration?->user?->name }}</p>
                            <p class="text-slate-500">{{ $en->registration?->user?->email }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-navy">{{ $en->registration?->batch?->program?->title }}</p>
                            <p class="text-slate-500">Berakhir {{ $en->registration?->batch?->end_date?->format('d M Y') }}</p>
                        </td>
                        <td class="px-5 py-4"><x-status-badge :label="$en->status->getLabel()" :tone="$en->status->getColor()" /></td>
                        <td class="px-5 py-4 font-mono text-xs text-navy">{{ $en->certificate?->certificate_number ?? 'Belum diterbitkan' }}</td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            @if($en->certificate === null)
                                <x-admin-modal
                                    :title="'Terbitkan Sertifikat — ' . $en->registration?->user?->name"
                                    button-label="Terbitkan Sertifikat"
                                    icon="award"
                                    button-class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700"
                                >
                                    <form method="post" action="{{ route('admin.enrollments.issue-certificate', $en) }}" enctype="multipart/form-data" class="grid gap-4 text-left" data-busy-form>
                                        @csrf
                                        <p class="rounded-xl bg-mist p-3.5 text-xs leading-relaxed text-slate-600">
                                            Sistem memvalidasi kelulusan kelas (kelas selesai, pembayaran lunas, seluruh materi/tugas/presensi terpenuhi, dan seluruh evaluasi lulus) sebelum menyimpan sertifikat resmi.
                                        </p>
                                        <label class="grid gap-1.5 text-xs font-bold text-navy">
                                            Nomor Sertifikat Resmi
                                            <input name="certificate_number" required maxlength="100" pattern="[A-Za-z0-9\/._-]{3,100}" placeholder="MIGAS/2026/001"
                                                class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-normal">
                                        </label>
                                        <label class="grid gap-1.5 text-xs font-bold text-navy">
                                            File PDF Sertifikat Resmi (maks. 10 MB)
                                            <input type="file" name="pdf_file" required accept="application/pdf"
                                                class="rounded-xl border border-slate-300 p-2 text-xs font-normal">
                                        </label>
                                        <div class="flex justify-end">
                                            <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-emerald-700">Terbitkan Sertifikat</button>
                                        </div>
                                    </form>
                                </x-admin-modal>
                            @else
                                <a href="{{ route('verify.show', $en->certificate->verification_token) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-mist px-3 py-1.5 text-xs font-bold text-navy hover:border-industrial">
                                    <span>Verifikasi</span>
                                    <i data-lucide="external-link" class="h-3 w-3"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada peserta terdaftar aktif atau selesai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $enrollments->links() }}</div>

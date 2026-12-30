<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
            <thead class="bg-mist/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Nomor Sertifikat</th>
                    <th class="px-5 py-3.5">Peserta &amp; Program</th>
                    <th class="px-5 py-3.5">Diterbitkan</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($certificates as $cert)
                    <tr class="hover:bg-mist/30">
                        <td class="px-5 py-4 font-mono font-bold text-navy">{{ $cert->certificate_number }}</td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-navy">{{ $cert->participant_name }}</p>
                            <p class="text-slate-500">{{ $cert->program_name }}</p>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-600">{{ $cert->issued_at->format('d M Y H:i') }}</td>
                        <td class="px-5 py-4">
                            @if($cert->revoked_at)
                                <x-status-badge :label="'Dicabut ' . $cert->revoked_at->format('d M Y')" tone="danger" />
                            @else
                                <x-status-badge label="Aktif" tone="success" />
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('verify.show', $cert->verification_token) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-navy hover:border-industrial">
                                    <span>Verifikasi</span>
                                    <i data-lucide="external-link" class="h-3 w-3"></i>
                                </a>
                                @if($cert->revoked_at === null)
                                    <form method="post" action="{{ route('admin.certificates.revoke', $cert) }}" onsubmit="return confirm('Cabut sertifikat {{ $cert->certificate_number }}?')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100">
                                            Cabut
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada sertifikat diterbitkan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $certificates->links() }}</div>

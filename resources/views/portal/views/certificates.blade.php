<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Sertifikat Saya</h1>
    <p class="mt-2 text-sm text-slate-600">Sertifikat diterbitkan setelah persyaratan pembelajaran dan kelulusan terpenuhi serta disetujui admin.</p>
</div>

@if($certificates->isEmpty())
    <x-portal-empty
        title="Belum ada sertifikat diterbitkan"
        body="Selesaikan aktivitas dan evaluasi pelatihan. Sertifikat yang sudah disetujui admin akan muncul di sini."
        :url="route('portal.view', 'training')"
        cta="Lihat kemajuan pelatihan"
    />
@else
    <div class="grid gap-6 md:grid-cols-2">
        @foreach($certificates as $certificate)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i> Terverifikasi
                </span>
                <h2 class="mt-4 font-display text-xl font-bold text-navy">{{ $certificate->program_name }}</h2>
                <p class="mt-1 text-sm font-semibold text-navy">{{ $certificate->participant_name }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $certificate->certificate_number }}</p>
                <p class="mt-0.5 text-xs text-slate-500">Diterbitkan {{ $certificate->issued_at->format('d M Y H:i') }} WIB</p>

                <img class="mt-4 h-36 w-36 rounded-xl border border-slate-200 p-1"
                    src="{{ route('verify.qr', $certificate->verification_token) }}"
                    alt="QR verifikasi sertifikat">

                <div class="mt-5 flex flex-wrap gap-2.5">
                    <a href="{{ route('files.show', ['kind' => 'certificate', 'id' => $certificate->id]) }}"
                        class="rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600">
                        Unduh PDF
                    </a>
                    <a href="{{ route('verify.show', $certificate->verification_token) }}"
                        class="rounded-xl border border-slate-200 bg-mist px-4 py-2.5 text-xs font-bold text-navy hover:border-industrial">
                        Verifikasi
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endif

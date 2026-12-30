<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Pendaftaran Saya</h1>
    <p class="mt-2 text-sm text-slate-600">Pantau verifikasi, informasi biaya, dan arahan admin untuk setiap pendaftaran.</p>
</div>

@if($registrations->isEmpty())
    <x-portal-empty
        title="Belum ada pendaftaran"
        body="Daftar pada batch resmi melalui halaman jadwal. Daftar minat sebelumnya merupakan permintaan kontak, bukan pendaftaran kelas."
        :url="route('public-training')"
        cta="Lihat jadwal"
    />
@else
    <div class="grid gap-5">
        @foreach($registrations as $registration)
            @php
                $badgeClass = match($registration->status) {
                    \App\Enums\RegistrationStatus::Approved => 'bg-emerald-50 text-emerald-700',
                    \App\Enums\RegistrationStatus::Rejected, \App\Enums\RegistrationStatus::Cancelled => 'bg-rose-50 text-rose-700',
                    default => 'bg-blue-50 text-industrial',
                };
            @endphp
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs" id="registration-{{ $registration->id }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">{{ $registration->code }} &middot; {{ $registration->created_at?->format('d M Y H:i') }}</span>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">{{ $registration->status->getLabel() }}</span>
                </div>

                <h2 class="mt-3 font-display text-xl font-bold text-navy">{{ $registration->batch?->program?->title }}</h2>

                <dl class="mt-5 grid gap-4 border-t border-slate-100 pt-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <dt class="text-xs text-slate-500">Periode</dt>
                        <dd class="mt-0.5 font-semibold text-navy">{{ $registration->batch?->dateRangeLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Biaya pendaftaran</dt>
                        <dd class="mt-0.5 font-bold text-navy">{{ \App\Support\Formatters::rupiah($registration->price) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Status pembayaran</dt>
                        <dd class="mt-0.5 font-semibold text-navy">{{ $registration->payment_status->getLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Metode</dt>
                        <dd class="mt-0.5 font-semibold text-navy">{{ $registration->batch?->delivery_format }}</dd>
                    </div>
                </dl>

                <div class="mt-4 rounded-xl bg-blue-50/70 p-4 text-xs leading-6 text-navy">
                    {{ $registration->admin_remarks ?: 'Admin belum memberikan catatan. Tunggu pemberitahuan verifikasi di portal ini.' }}
                </div>

                @if((float) $registration->price > 0)
                    <p class="mt-3 whitespace-pre-line text-xs leading-6 text-slate-600">
                        {{ $registration->batch?->setting?->payment_instructions ?: 'Instruksi pembayaran belum diterbitkan. Hubungi admin sebelum melakukan pembayaran.' }}
                    </p>
                @endif

                <div class="mt-5 flex flex-wrap gap-2.5">
                    @if($registration->status === \App\Enums\RegistrationStatus::Approved)
                        <a href="{{ route('portal.view', ['view' => 'learning', 'batch' => $registration->batch_id]) }}"
                            class="rounded-xl bg-industrial px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-600">
                            Buka pelatihan
                        </a>
                    @elseif(in_array($registration->status, [\App\Enums\RegistrationStatus::Pending, \App\Enums\RegistrationStatus::UnderReview], true))
                        <form method="post" action="{{ route('portal.registrations.cancel', $registration->id) }}" data-busy-form>
                            @csrf
                            <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-navy hover:border-rose-300 hover:text-rose-700">
                                Batalkan pendaftaran ini
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('contact') }}" class="rounded-xl border border-slate-200 bg-mist px-4 py-2.5 text-xs font-bold text-navy hover:border-industrial">
                        Hubungi admin
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endif

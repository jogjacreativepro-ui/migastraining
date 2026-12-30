<div class="mb-7">
    <h1 class="font-display text-3xl font-extrabold text-navy">Notifikasi</h1>
    <p class="mt-2 text-sm text-slate-600">Informasi pendaftaran, materi, jadwal, dan hasil belajar Anda.</p>
</div>

@if($notifications->isNotEmpty())
    <form method="post" action="{{ route('portal.notifications.read') }}" class="mb-5" data-busy-form>
        @csrf
        <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-navy hover:border-industrial">
            Tandai semua sudah dibaca
        </button>
    </form>

    <div class="grid gap-4">
        @foreach($notifications as $notification)
            @php $dest = $notification->data['destination'] ?? 'overview'; @endphp
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display text-lg font-bold text-navy">{{ $notification->data['title'] ?? 'Notifikasi' }}</h2>
                    @if(!$notification->read_at)
                        <span class="rounded-full bg-[#e8f4ff] px-3 py-1 text-[11px] font-bold text-industrial">Baru</span>
                    @endif
                </div>
                <p class="mt-1 text-xs text-slate-400">{{ $notification->created_at?->format('d M Y H:i') }} WIB</p>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $notification->data['body'] ?? '' }}</p>
                <a href="{{ route('portal.view', isset($navigation[$dest]) ? $dest : 'overview') }}"
                    class="mt-4 inline-flex items-center rounded-xl border border-slate-200 bg-mist px-4 py-2 text-xs font-bold text-navy hover:border-industrial">
                    Lihat informasi
                </a>
            </article>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
@else
    <x-portal-empty
        title="Belum ada notifikasi"
        body="Pemberitahuan terbaru akan muncul di sini."
        :url="route('portal.view', 'overview')"
        cta="Kembali ke ringkasan"
    />
@endif

<div class="grid gap-6 lg:grid-cols-12 lg:items-start">
    {{-- Left (7 cols): Settings Form --}}
    <div class="space-y-6 lg:col-span-7">
        <form method="post" action="{{ route('admin.settings.update') }}" class="space-y-6" data-busy-form>
            @csrf
            @method('PUT')

            {{-- Card 1: Brand & Contact Identity --}}
            <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs">
                <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-navy/5 text-navy">
                        <i data-lucide="building-2" class="h-4.5 w-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-display text-base font-extrabold text-navy">Identitas &amp; Saluran Kontak</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Digunakan di beranda, halaman kontak, footer, tentang kami, dan template pesan WhatsApp.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Nama Perusahaan / Penyelenggara
                        <input name="company" required maxlength="180" value="{{ old('company', $settings['company']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                    </label>

                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Nama Brand
                        <input name="brand" required maxlength="120" value="{{ old('brand', $settings['brand']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                    </label>

                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Kota / Wilayah
                        <input name="city" required maxlength="140" value="{{ old('city', $settings['city']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                    </label>

                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Email Admin Resmi
                        <input name="email" type="email" required maxlength="190" value="{{ old('email', $settings['email']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                    </label>

                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Nomor WhatsApp Tujuan
                        <input name="whatsapp_display" required maxlength="60" value="{{ old('whatsapp_display', $settings['whatsapp_display']) }}"
                            placeholder="+62 856-0060-4388"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                        <span class="text-[11px] font-normal text-slate-400">Hanya dipakai untuk tautan chat; halaman publik menampilkan tombol Mulai Chat WhatsApp tanpa nomor.</span>
                    </label>

                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Tautan WhatsApp (Opsional)
                        <input name="whatsapp_url" type="url" maxlength="255" value="{{ old('whatsapp_url', $settings['whatsapp_url']) }}"
                            placeholder="https://wa.me/6285600604388"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                        <span class="text-[11px] font-normal text-slate-400">Kosongkan agar otomatis dibuat dari nomor WhatsApp di samping.</span>
                    </label>
                </div>
            </section>

            {{-- Card 2: Address & Google Maps --}}
            <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs">
                <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-blue-50 text-industrial">
                        <i data-lucide="map-pin" class="h-4.5 w-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-display text-base font-extrabold text-navy">Alamat Kantor &amp; Peta Google Maps</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Perubahan alamat dan titik lokasi akan otomatis memperbarui peta interaktif di Beranda dan Halaman Kontak.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4">
                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Alamat Lengkap Pusat Koordinasi
                        <textarea name="studio_address" required rows="3" maxlength="600"
                            class="w-full rounded-xl border border-slate-300 p-3.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">{{ old('studio_address', $settings['studio_address']) }}</textarea>
                    </label>

                    <label class="grid gap-1.5 text-xs font-bold text-navy">
                        Query Lokasi Google Maps
                        <input name="maps_query" maxlength="400" value="{{ old('maps_query', $settings['maps_query']) }}"
                            placeholder="Nama tempat atau alamat untuk pin Google Maps"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                        <span class="text-[11px] font-normal text-slate-400">Jika URL embed di bawah dikosongkan, sistem otomatis membangun peta jalan, peta satelit, dan rute dari query ini.</span>
                    </label>

                    <details class="rounded-xl border border-slate-200 bg-mist/50 p-4">
                        <summary class="cursor-pointer text-xs font-bold text-navy select-none">
                            Opsi URL Google Maps Lanjutan (Opsional)
                        </summary>
                        <div class="mt-4 grid gap-3.5">
                            <label class="grid gap-1 text-xs font-bold text-slate-700">
                                URL Embed Mode Peta
                                <input name="maps_embed_url" type="url" maxlength="800" value="{{ old('maps_embed_url', $settings['maps_embed_url']) }}"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 font-mono text-xs font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                            </label>
                            <label class="grid gap-1 text-xs font-bold text-slate-700">
                                URL Embed Mode Satelit
                                <input name="maps_embed_satellite_url" type="url" maxlength="800" value="{{ old('maps_embed_satellite_url', $settings['maps_embed_satellite_url']) }}"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 font-mono text-xs font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                            </label>
                            <label class="grid gap-1 text-xs font-bold text-slate-700">
                                URL Petunjuk Arah (Google Maps Directions)
                                <input name="maps_directions_url" type="url" maxlength="800" value="{{ old('maps_directions_url', $settings['maps_directions_url']) }}"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 font-mono text-xs font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20">
                            </label>
                            <p class="text-[11px] text-slate-500">Tips: Kosongkan ketiga kolom di atas saat mengubah Query Lokasi agar semua tautan peta dibuat ulang secara otomatis.</p>
                        </div>
                    </details>
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    @if($lastUpdatedAt)
                        Terakhir diperbarui {{ $lastUpdatedAt->format('d M Y H:i') }}@if($lastUpdatedBy) oleh <strong class="text-navy">{{ $lastUpdatedBy }}</strong>@endif.
                    @else
                        Menggunakan konfigurasi bawaan aplikasi.
                    @endif
                </p>

                <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-navy px-5 py-3 text-xs font-bold text-white shadow-xs transition hover:bg-industrial focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial">
                    <i data-lucide="save" class="h-4 w-4 shrink-0"></i>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>

        <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white px-5 py-4">
            <div class="min-w-0">
                <p class="text-xs font-bold text-navy">Kembalikan ke Bawaan</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Hapus penyesuaian database dan gunakan kembali nilai awal di <code class="font-mono text-navy">config/migas.php</code>.</p>
            </div>
            <form method="post" action="{{ route('admin.settings.reset') }}" onsubmit="return confirm('Kembalikan seluruh pengaturan website ke nilai bawaan?')">
                @csrf
                <button type="submit" class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-mist px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Reset</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Right (5 cols): Live Preview Card --}}
    <aside class="space-y-5 lg:sticky lg:top-24 lg:col-span-5">
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.14em] text-industrial">
                    <i data-lucide="globe" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Pratinjau Aktif</span>
                </span>
                <a href="{{ route('home') }}#location" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-bold text-navy hover:text-industrial">
                    <span>Buka di beranda</span>
                    <i data-lucide="arrow-up-right" class="h-3 w-3 shrink-0"></i>
                </a>
            </div>

            <div class="mt-4 space-y-2.5 text-xs">
                <p class="font-display text-base font-extrabold text-navy">{{ $settings['company'] }}</p>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-industrial">{{ $settings['brand'] }} &middot; {{ $settings['city'] }}</p>
                <p class="leading-5 text-slate-600">{{ $settings['studio_address'] }}</p>

                <div class="grid gap-1.5 border-t border-slate-100 pt-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-400">WhatsApp Publik</span>
                        <span class="font-bold text-navy">Mulai Chat WhatsApp</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-400">Tujuan Link WA</span>
                        <span class="truncate font-mono text-[11px] font-semibold text-slate-600">{{ $settings['whatsapp_url'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-400">Email</span>
                        <span class="truncate font-bold text-navy">{{ $settings['email'] }}</span>
                    </div>
                </div>
            </div>

            <div
                data-interactive-map
                data-map-mode="roadmap"
                data-map-loading="true"
                class="mt-4 rounded-2xl bg-[#0f2238] p-3 text-white"
            >
                <div class="mb-2.5 flex items-center justify-between gap-2 px-0.5">
                    <span class="inline-flex min-w-0 items-center gap-1.5 text-[11px] font-bold text-white">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5 shrink-0 text-warm"></i>
                        <span class="truncate">{{ $settings['city'] }}</span>
                    </span>
                    <div class="inline-flex shrink-0 items-center rounded-md border border-white/12 bg-white/[0.06] p-0.5">
                        <button
                            type="button"
                            data-map-mode-btn="roadmap"
                            data-map-src="{{ $settings['maps_embed_url'] }}"
                            data-active="true"
                            aria-pressed="true"
                            class="location-mode-btn--dark cursor-pointer rounded px-2 py-1 text-[10px] font-bold"
                        >
                            Peta
                        </button>
                        <button
                            type="button"
                            data-map-mode-btn="satellite"
                            data-map-src="{{ $settings['maps_embed_satellite_url'] }}"
                            data-active="false"
                            aria-pressed="false"
                            class="location-mode-btn--dark cursor-pointer rounded px-2 py-1 text-[10px] font-bold"
                        >
                            Satelit
                        </button>
                    </div>
                </div>
                <div class="location-map-viewport relative h-52 overflow-hidden rounded-xl bg-[#162d47] outline-1 -outline-offset-1 outline-white/10">
                    <div class="location-map-loader absolute inset-0 z-10 flex items-center justify-center" aria-hidden="true">
                        <span class="rounded-md bg-white/95 px-3 py-1 text-[10px] font-bold text-navy">Memuat peta…</span>
                    </div>
                    <iframe
                        data-map-iframe
                        class="location-map-iframe absolute inset-0 h-full w-full border-0"
                        src="{{ $settings['maps_embed_url'] }}"
                        title="Pratinjau peta lokasi {{ $settings['company'] }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>

            <div class="mt-4 border-t border-slate-100 pt-3.5">
                <a href="{{ route('admin.home-content.edit', ['tab' => 'contact']) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-industrial hover:underline">
                    <i data-lucide="layers" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Edit judul &amp; teks kartu section Informasi Kontak</span>
                </a>
            </div>
        </div>
    </aside>
</div>

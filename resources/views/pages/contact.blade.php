@extends('layouts.app')

@section('content')
@php
    $isInHouse = $type === 'inhouse';
    $isGuest = $type === 'guest-lecture';
    $selectedProgramTitle = $availablePrograms->firstWhere('slug', $selectedProgram)?->title;

    $quickWaTemplate = match ($type) {
        'inhouse' => "Halo Admin MIGAS Training,\n\nSaya ingin mengajukan *Pelatihan In-House*.\n• Nama PIC: \n• Perusahaan/Institusi: \n• Sektor & Program: \n• Jumlah Peserta: \n• Target Waktu/Lokasi: \n\nMohon informasi lanjut. Terima kasih.",
        'guest-lecture' => "Halo Admin MIGAS Training,\n\nSaya ingin mengajukan *Guest Lecture*.\n• Nama PIC: \n• Institusi/Asosiasi: \n• Topik Sesi: \n• Perkiraan Peserta & Waktu: \n\nMohon informasi ketersediaan narasumber. Terima kasih.",
        default => "Halo Admin MIGAS Training,\n\nSaya ingin mengajukan pendaftaran / daftar minat *Public Training*.\n• Nama: \n• Perusahaan/Institusi: \n• Program: ".($selectedProgramTitle ?? '')."\n• Jadwal/Lokasi diminati: \n\nMohon informasi jadwal resmi. Terima kasih.",
    };
    $quickWaUrl = config('migas.whatsapp_url').'?text='.rawurlencode($quickWaTemplate);
@endphp

<main>
    {{-- Clean Industrial Header --}}
    <section class="page-hero-dark px-4 pt-10 pb-12 text-white sm:px-6 lg:px-8 lg:pt-14 lg:pb-14">
        <div class="relative mx-auto max-w-6xl">
            <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-slate-300" aria-label="Breadcrumb">
                <a href="{{ route('home', ['return' => 'home']) }}" class="transition hover:text-warm">Beranda</a>
                <span class="text-white/30" aria-hidden="true">/</span>
                <span class="font-semibold text-white" aria-current="page">Kontak &amp; Formulir Permintaan</span>
            </nav>

            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-warm">
                {{ $isInHouse ? 'In-House Training' : ($isGuest ? 'Guest Lecture' : 'Public Training') }}
            </p>

            <h1 class="mt-2.5 max-w-3xl font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                {{ $isInHouse ? 'Ajukan Kebutuhan Pelatihan Perusahaan.' : ($isGuest ? 'Ajukan Sesi Guest Lecture.' : 'Kirim Daftar Minat Pelatihan.') }}
            </h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                {{ $isInHouse
                    ? 'Bagikan informasi perusahaan dan kebutuhan belajar tim untuk pembahasan silabus serta proposal pelaksanaan.'
                    : ($isGuest
                        ? 'Kampus atau asosiasi profesi dapat menyampaikan kebutuhan kuliah tamu atau sesi berbagi teknis.'
                        : 'Jika jadwal kelas belum tersedia, permintaan Anda dicatat sebagai daftar minat untuk ditindaklanjuti saat batch resmi dibuka.') }}
            </p>

            {{-- Underline Type Switcher --}}
            <div class="mt-8 flex flex-wrap gap-6 border-b border-white/15">
                @foreach([
                    'public' => 'Public Training',
                    'inhouse' => 'In-House',
                    'guest-lecture' => 'Guest Lecture',
                ] as $tabKey => $tabLabel)
                    <a href="{{ route('contact', ['type' => $tabKey]) }}"
                        class="-mb-px border-b-2 pb-3 text-xs font-bold transition {{ $type === $tabKey ? 'border-warm text-white' : 'border-transparent text-slate-300 hover:text-white' }}">
                        {{ $tabLabel }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contact Grid --}}
    <section id="contact-request" class="bg-blueprint-light px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-[1.4fr_0.85fr] lg:items-start">
            <div>
                @if(session('request_success'))
                    <div role="status" class="mb-6 rounded-lg border border-emerald-200 border-l-4 border-l-emerald-600 bg-emerald-50 p-5 text-sm text-emerald-900">
                        <p class="font-bold">{{ session('request_success') }}</p>
                        @if(session('whatsapp_url'))
                            <div class="mt-4 flex flex-wrap items-center gap-3">
                                <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 rounded-md bg-emerald-700 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-800">
                                    <span>Kirim ke WhatsApp Admin</span>
                                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                </a>
                                <span class="text-xs text-emerald-800">WhatsApp dibuka otomatis. Jika diblokir browser, klik tombol di atas.</span>
                            </div>
                            @if(session('whatsapp_message'))
                                <details class="mt-4 border-t border-emerald-200/80 pt-3 text-xs">
                                    <summary class="cursor-pointer font-bold text-emerald-900">Lihat isi template pesan</summary>
                                    <pre class="mt-2 whitespace-pre-wrap rounded-md border border-emerald-200 bg-white p-3 font-sans text-xs leading-5 text-slate-700">{{ session('whatsapp_message') }}</pre>
                                </details>
                            @endif
                            <script>
                                window.addEventListener('DOMContentLoaded', () => {
                                    window.open(@json(session('whatsapp_url')), '_blank', 'noopener,noreferrer');
                                });
                            </script>
                        @endif
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 shadow-2xs">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form data-consent-gated-form class="overflow-hidden rounded-lg border border-slate-200 bg-white"
                    action="{{ route('contact.store', ['type' => $type]) }}" method="post">
                    @csrf
                    <input type="hidden" name="request_type" value="{{ $type }}">
                    <div aria-hidden="true" class="absolute -left-[10000px] top-auto h-px w-px overflow-hidden">
                        <label>Jangan isi kolom ini<input name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div class="border-b border-slate-100 bg-mist/60 px-6 py-5 sm:px-8">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-industrial">Formulir Permintaan</p>
                        <h2 class="mt-1 font-display text-xl font-bold text-navy">
                            {{ $isInHouse ? 'Detail Kebutuhan Perusahaan' : ($isGuest ? 'Detail Permintaan Guest Lecture' : 'Informasi Peserta & Program') }}
                        </h2>
                    </div>

                    <div class="grid min-w-0 gap-5 p-6 sm:p-8">
                        @if($isInHouse || $isGuest)
                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Nama PIC
                                    <input required maxlength="160" autocomplete="name" name="contact_name" value="{{ old('contact_name') }}"
                                        placeholder="Nama penanggung jawab"
                                        class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                </label>
                                <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Perusahaan / Institusi
                                    <input required maxlength="180" name="organization" value="{{ old('organization') }}"
                                        placeholder="Nama perusahaan atau kampus"
                                        class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                </label>
                            </div>
                        @else
                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Nama Lengkap
                                    <input required maxlength="160" autocomplete="name" name="name" value="{{ old('name') }}"
                                        placeholder="Nama lengkap Anda"
                                        class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                </label>
                                <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Perusahaan / Institusi <span class="font-normal normal-case text-slate-400">(opsional)</span>
                                    <input maxlength="180" name="organization" value="{{ old('organization') }}"
                                        placeholder="Nama perusahaan atau instansi"
                                        class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                </label>
                            </div>
                        @endif

                        <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                            Email atau Nomor WhatsApp
                            <input required maxlength="190" autocomplete="email" name="contact" value="{{ old('contact') }}"
                                placeholder="nama@perusahaan.com atau +62 8xx-xxxx-xxxx"
                                class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                        </label>

                        @if($isInHouse)
                            <div class="grid gap-5 sm:grid-cols-[1.5fr_0.75fr]">
                                <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Sektor Industri &amp; Program Dibutuhkan
                                    <input required maxlength="255" name="sector_program" value="{{ old('sector_program') }}"
                                        placeholder="Contoh: Kilang / RCM & Vibration Analysis"
                                        class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                </label>
                                <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                    Jumlah Peserta
                                    <input required min="1" max="100000" type="number" inputmode="numeric" name="participants" value="{{ old('participants') }}"
                                        placeholder="Mis. 20"
                                        class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                </label>
                            </div>
                            <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                Preferensi Lokasi, Format, dan Target Waktu
                                <input maxlength="5000" name="preferences" value="{{ old('preferences') }}"
                                    placeholder="Contoh: Onsite Balikpapan / Hybrid, Q3 2026"
                                    class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                            </label>
                            <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                Kebutuhan dan Tujuan Belajar
                                <textarea required maxlength="10000" name="learning_goal" rows="4"
                                    placeholder="Jelaskan tantangan peralatan, profil peserta, dan sasaran kompetensi tim..."
                                    class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">{{ old('learning_goal') }}</textarea>
                            </label>
                        @elseif($isGuest)
                            <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                Topik Sesi dan Tujuan Berbagi
                                <textarea required maxlength="10000" name="session_topic" rows="4"
                                    placeholder="Sampaikan mata kuliah, topik teknis, atau agenda seminar yang diharapkan..."
                                    class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">{{ old('session_topic') }}</textarea>
                            </label>
                            <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                Perkiraan Peserta dan Preferensi Waktu
                                <input maxlength="5000" name="preferences" value="{{ old('preferences') }}"
                                    placeholder="Contoh: 120 mahasiswa Teknik Mesin, daring / kampus, bulan depan"
                                    class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                            </label>
                        @else
                            <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                Program yang Diminati
                                <select required name="program"
                                    class="migas-select mt-2 block w-full cursor-pointer rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-medium text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                                    <option value="">Pilih program pelatihan</option>
                                    @foreach($availablePrograms as $option)
                                        <option value="{{ $option->slug }}" @selected(old('program', $selectedProgram) === $option->slug)>{{ $option->title }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                Jadwal atau Lokasi yang Diminati <span class="font-normal normal-case text-slate-400">(opsional)</span>
                                <input maxlength="255" name="schedule_location" value="{{ old('schedule_location') }}"
                                    placeholder="Contoh: Kelas daring akhir pekan atau tatap muka Yogyakarta"
                                    class="mt-2 block w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                            </label>
                        @endif

                        <label class="flex items-start gap-3 rounded-xl border border-slate-200/80 bg-mist/50 p-4 text-xs leading-6 text-slate-600 sm:text-sm">
                            <input required type="checkbox" value="1" name="privacy_consent" @checked(old('privacy_consent')) class="mt-1 h-4 w-4 shrink-0 accent-industrial">
                            <span>Saya menyetujui informasi ini digunakan untuk menindaklanjuti permintaan pelatihan sesuai <a href="{{ route('privacy') }}" class="font-bold text-industrial underline">kebijakan privasi</a>.</span>
                        </label>

                        <button type="submit" disabled class="consent-submit w-full cursor-pointer rounded-md bg-industrial px-5 py-3.5 text-sm font-bold text-white transition hover:bg-blue-600 disabled:cursor-not-allowed disabled:opacity-45">
                            Kirim &amp; Lanjut ke WhatsApp Admin
                        </button>
                        <p class="flex items-start gap-2 text-xs leading-5 text-slate-500">
                            <i data-lucide="lock" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                            <span>Data permintaan hanya digunakan untuk menindaklanjuti kebutuhan pelatihan. Jangan kirimkan kata sandi atau data pembayaran melalui formulir ini.</span>
                        </p>
                    </div>
                </form>
            </div>

            {{-- Clean Contact Sidebar --}}
            <aside class="space-y-5 lg:sticky lg:top-28">
                <div class="border-t-4 border-industrial bg-navy p-6 text-white sm:p-7">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-warm">Kontak Langsung</p>
                    <h2 class="mt-2 font-display text-xl font-bold">Butuh diskusi cepat?</h2>
                    <p class="mt-2 text-xs leading-6 text-slate-300">Tim kami siap membantu pembahasan silabus, jadwal resmi, maupun konsultasi pelatihan perusahaan.</p>

                    <div class="mt-6 divide-y divide-white/15 border-t border-white/15 text-xs">
                        <a href="{{ $quickWaUrl }}" target="_blank" rel="noopener noreferrer"
                            class="block py-4 transition hover:text-warm">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">WhatsApp Admin (Template Cepat)</span>
                            <span class="mt-1 inline-flex items-center gap-1.5 text-sm font-bold text-white">
                                <span>Chat via WhatsApp</span>
                                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 text-warm"></i>
                            </span>
                        </a>

                        <a href="mailto:{{ config('migas.email') }}"
                            class="block py-4 transition hover:text-warm">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Email Admin</span>
                            <span class="mt-1 block break-all text-sm font-bold text-white">{{ config('migas.email') }}</span>
                        </a>

                        <div class="py-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ config('migas.company') }}</span>
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-teal-300">
                                    <span class="location-live-dot" aria-hidden="true"></span>
                                    <span>Sleman, DIY</span>
                                </span>
                            </div>
                            <p class="mt-1.5 text-xs leading-5 text-slate-200">{{ config('migas.studio_address') }}</p>

                            <div
                                data-interactive-map
                                data-map-mode="roadmap"
                                data-map-loading="true"
                                class="location-map-shell--dark mt-3.5 rounded-[18px] p-1.5">
                                <div class="flex items-center justify-between gap-2 px-1.5 pb-1.5 pt-0.5">
                                    <span class="truncate text-[11px] font-semibold text-slate-300">Griya Mlati Indah B4</span>
                                    <div class="inline-flex shrink-0 items-center rounded-full border border-white/15 bg-white/5 p-0.5" role="group" aria-label="Mode tampilan peta">
                                        <button
                                            type="button"
                                            data-map-mode-btn="roadmap"
                                            data-map-src="{{ config('migas.maps_embed_url') }}"
                                            data-active="true"
                                            aria-pressed="true"
                                            class="location-mode-btn--dark cursor-pointer rounded-full px-2.5 py-1 text-[10px] font-bold tracking-wide [-webkit-tap-highlight-color:transparent] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                                            Peta
                                        </button>
                                        <button
                                            type="button"
                                            data-map-mode-btn="satellite"
                                            data-map-src="{{ config('migas.maps_embed_satellite_url') }}"
                                            data-active="false"
                                            aria-pressed="false"
                                            class="location-mode-btn--dark cursor-pointer rounded-full px-2.5 py-1 text-[10px] font-bold tracking-wide [-webkit-tap-highlight-color:transparent] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                                            Satelit
                                        </button>
                                    </div>
                                </div>

                                <div class="location-map-viewport relative h-56 overflow-hidden rounded-[12px] bg-slate-800 outline-1 -outline-offset-1 outline-white/10">
                                    <div class="location-map-loader absolute inset-0 z-10 flex items-center justify-center" aria-hidden="true">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-navy/90 px-3 py-1 text-[10px] font-bold text-slate-200">
                                            <i data-lucide="map-pin" class="h-3 w-3 text-warm"></i>
                                            <span>Memuat peta…</span>
                                        </span>
                                    </div>
                                    <iframe
                                        data-map-iframe
                                        class="location-map-iframe absolute inset-0 h-full w-full border-0"
                                        src="{{ config('migas.maps_embed_url') }}"
                                        title="Peta lokasi {{ config('migas.company') }}"
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                        allowfullscreen></iframe>
                                </div>

                                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 px-1 pb-0.5">
                                    <button
                                        type="button"
                                        data-copy-address="{{ config('migas.studio_address') }}"
                                        data-copied="false"
                                        data-copied-label="Tersalin"
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] font-bold text-slate-200 transition-colors [-webkit-tap-highlight-color:transparent] hover:border-white/30 hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                                        <span data-copy-icon="copy" class="inline-flex shrink-0"><i data-lucide="copy" class="h-3 w-3"></i></span>
                                        <span data-copy-icon="check" class="inline-flex shrink-0"><i data-lucide="check" class="h-3 w-3"></i></span>
                                        <span data-copy-label aria-live="polite">Salin alamat</span>
                                    </button>
                                    <a href="{{ config('migas.maps_directions_url') }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-warm px-3 py-1.5 text-[11px] font-bold text-navy transition hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm">
                                        <i data-lucide="navigation" class="h-3 w-3 shrink-0"></i>
                                        <span>Petunjuk arah</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border border-slate-200 bg-white p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-industrial">Tindak Lanjut</p>
                    <h3 class="mt-1.5 font-display text-base font-bold text-navy">Alur Respons Tim Kami</h3>
                    <ol class="mt-4 divide-y divide-slate-100 text-xs leading-6 text-slate-600">
                        <li class="grid grid-cols-[24px_1fr] gap-2 py-2.5">
                            <span class="font-display font-bold text-navy">01</span>
                            <span>Permintaan dicatat dan ditinjau langsung oleh admin pelatihan.</span>
                        </li>
                        <li class="grid grid-cols-[24px_1fr] gap-2 py-2.5">
                            <span class="font-display font-bold text-navy">02</span>
                            <span>Silabus, konfirmasi jadwal, dan rincian biaya dikirim melalui kontak pilihan Anda.</span>
                        </li>
                        <li class="grid grid-cols-[24px_1fr] gap-2 py-2.5">
                            <span class="font-display font-bold text-navy">03</span>
                            <span>Setelah disetujui, pelaksanaan kelas dikoordinasikan bersama tim Anda.</span>
                        </li>
                    </ol>
                </div>
            </aside>
        </div>
    </section>
</main>
@endsection

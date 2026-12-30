@php
    $currentTabMeta = $tabs[$activeTab];
    $data = $content[$activeTab];
    $meta = $sectionMeta[$activeTab] ?? null;
    $inputClass = 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20';
    $textareaClass = 'w-full rounded-xl border border-slate-300 bg-white p-3.5 text-sm font-normal text-navy focus:border-industrial focus:outline-none focus:ring-2 focus:ring-industrial/20';
@endphp

{{-- Section Switcher Tabs --}}
<nav class="mb-6 flex flex-wrap gap-2" aria-label="Pilih section beranda">
    @foreach($tabs as $tabKey => $tab)
        @php $isActive = $tabKey === $activeTab; @endphp
        <a href="{{ route('admin.home-content.edit', ['tab' => $tabKey]) }}"
            class="inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ $isActive ? 'border-navy bg-navy text-white shadow-xs' : 'border-slate-200 bg-white text-slate-600 hover:border-industrial/40 hover:text-navy' }}"
            @if($isActive) aria-current="page" @endif>
            <i data-lucide="{{ $tab['icon'] }}" class="h-3.5 w-3.5 shrink-0 {{ $isActive ? 'text-warm' : 'text-slate-400' }}"></i>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>

<div class="grid gap-6 lg:grid-cols-12 lg:items-start">
    {{-- Main Section Editor (8 cols) --}}
    <div class="space-y-5 lg:col-span-8">
        <form method="post" action="{{ route('admin.home-content.update', $activeTab) }}" class="space-y-5" data-busy-form>
            @csrf
            @method('PUT')

            <section class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="flex items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-navy/6 text-navy">
                            <i data-lucide="{{ $currentTabMeta['icon'] }}" class="h-4.5 w-4.5"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 class="font-display text-base font-extrabold text-navy">{{ $currentTabMeta['label'] }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $currentTabMeta['summary'] }}</p>
                        </div>
                    </div>
                    <a href="{{ route('home') . $currentTabMeta['anchor'] }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-slate-200 bg-mist px-3 py-1.5 text-[11px] font-bold text-navy transition hover:border-industrial hover:text-industrial">
                        <span>Lihat di beranda</span>
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0"></i>
                    </a>
                </div>

                <div class="mt-5 space-y-5">
                    @if($activeTab === 'catalog')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Label Atas (Eyebrow)
                                <input name="eyebrow" required maxlength="80" value="{{ old('eyebrow', $data['eyebrow']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tombol Katalog
                                <input name="cta_label" required maxlength="80" value="{{ old('cta_label', $data['cta_label']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Judul Section
                                <input name="title" required maxlength="180" value="{{ old('title', $data['title']) }}" class="{{ $inputClass }}">
                            </label>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-mist/60 p-4">
                            <p class="text-xs font-extrabold text-navy">Pengaturan Gulir Otomatis (Auto-Scroll Kanan)</p>
                            <div class="mt-3 grid gap-4 sm:grid-cols-2 sm:items-center">
                                <label class="flex items-center gap-2.5 text-xs font-bold text-navy">
                                    <input type="checkbox" name="autoplay" value="1" @checked(old('autoplay', $data['autoplay'])) class="h-4 w-4 accent-industrial">
                                    <span>Aktifkan gulir otomatis ke kanan</span>
                                </label>
                                <label class="grid gap-1 text-xs font-bold text-navy">
                                    Interval Perpindahan (ms)
                                    <input name="autoplay_interval" type="number" min="1500" max="15000" step="100" required value="{{ old('autoplay_interval', $data['autoplay_interval']) }}" class="{{ $inputClass }} tabular-nums">
                                    <span class="text-[11px] font-normal text-slate-400">Standar 3500 ms (3,5 detik per kartu).</span>
                                </label>
                            </div>
                        </div>

                    @elseif($activeTab === 'approach')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Label Atas (Eyebrow)
                                <input name="eyebrow" required maxlength="80" value="{{ old('eyebrow', $data['eyebrow']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Judul Baris 1
                                <input name="title_line_1" required maxlength="120" value="{{ old('title_line_1', $data['title_line_1']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Judul Baris 2
                                <input name="title_line_2" required maxlength="120" value="{{ old('title_line_2', $data['title_line_2']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Penjelasan Singkat
                                <textarea name="lead" required rows="2" maxlength="400" class="{{ $textareaClass }}">{{ old('lead', $data['lead']) }}</textarea>
                            </label>
                        </div>

                        <div class="border-t border-slate-100 pt-5">
                            <p class="text-xs font-extrabold text-navy">Label 3 Angka Statistik (Angka Otomatis Real-Time dari Database)</p>
                            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                                @foreach(['Jumlah Program Aktif', 'Jumlah Instruktur Terbit', 'Jumlah Pelatihan Selesai'] as $idx => $sourceHint)
                                    <div class="rounded-xl border border-slate-200 bg-mist/50 p-3.5 space-y-2.5">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-industrial">{{ $sourceHint }}</p>
                                        <label class="grid gap-1 text-xs font-bold text-navy">
                                            Label
                                            <input name="stats[{{ $idx }}][label]" required maxlength="80" value="{{ old("stats.{$idx}.label", $data['stats'][$idx]['label']) }}" class="{{ $inputClass }}">
                                        </label>
                                        <label class="grid gap-1 text-xs font-bold text-navy">
                                            Keterangan Ringkas
                                            <input name="stats[{{ $idx }}][note]" required maxlength="160" value="{{ old("stats.{$idx}.note", $data['stats'][$idx]['note']) }}" class="{{ $inputClass }}">
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-5">
                            <p class="text-xs font-extrabold text-navy">3 Baris Pendekatan Utama</p>
                            <div class="mt-3 space-y-3">
                                @foreach($data['rows'] as $idx => $row)
                                    <div class="grid gap-3 rounded-xl border border-slate-200 bg-mist/40 p-4 sm:grid-cols-12">
                                        <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-4">
                                            Judul Baris {{ $idx + 1 }}
                                            <input name="rows[{{ $idx }}][title]" required maxlength="100" value="{{ old("rows.{$idx}.title", $row['title']) }}" class="{{ $inputClass }}">
                                        </label>
                                        <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-8">
                                            Penjelasan Singkat
                                            <input name="rows[{{ $idx }}][desc]" required maxlength="300" value="{{ old("rows.{$idx}.desc", $row['desc']) }}" class="{{ $inputClass }}">
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-12">
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-8">
                                Catatan Bawah
                                <input name="footer_note" required maxlength="200" value="{{ old('footer_note', $data['footer_note']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-4">
                                Teks Tautan Program
                                <input name="cta_label" required maxlength="80" value="{{ old('cta_label', $data['cta_label']) }}" class="{{ $inputClass }}">
                            </label>
                        </div>

                    @elseif($activeTab === 'inhouse')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Label Atas (Eyebrow)
                                <input name="eyebrow" required maxlength="80" value="{{ old('eyebrow', $data['eyebrow']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Judul Section
                                <input name="title" required maxlength="180" value="{{ old('title', $data['title']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Paragraf Pengantar
                                <textarea name="lead" required rows="3" maxlength="500" class="{{ $textareaClass }}">{{ old('lead', $data['lead']) }}</textarea>
                            </label>
                        </div>

                        <div class="border-t border-slate-100 pt-5">
                            <p class="text-xs font-extrabold text-navy">3 Langkah Penyesuaian In-House (01, 02, 03)</p>
                            <div class="mt-3 space-y-3">
                                @foreach($data['steps'] as $idx => $step)
                                    <div class="grid gap-3 rounded-xl border border-slate-200 bg-mist/40 p-4 sm:grid-cols-12">
                                        <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-5">
                                            Langkah 0{{ $idx + 1 }} (Judul)
                                            <input name="steps[{{ $idx }}][title]" required maxlength="120" value="{{ old("steps.{$idx}.title", $step['title']) }}" class="{{ $inputClass }}">
                                        </label>
                                        <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-7">
                                            Deskripsi
                                            <input name="steps[{{ $idx }}][desc]" required maxlength="300" value="{{ old("steps.{$idx}.desc", $step['desc']) }}" class="{{ $inputClass }}">
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tombol Utama
                                <input name="primary_cta" required maxlength="80" value="{{ old('primary_cta', $data['primary_cta']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tombol Formulir
                                <input name="secondary_cta" required maxlength="80" value="{{ old('secondary_cta', $data['secondary_cta']) }}" class="{{ $inputClass }}">
                            </label>
                        </div>

                    @elseif($activeTab === 'instructors')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Label Atas (Eyebrow)
                                <input name="eyebrow" required maxlength="80" value="{{ old('eyebrow', $data['eyebrow']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Judul Section
                                <input name="title" required maxlength="180" value="{{ old('title', $data['title']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Paragraf Pengantar
                                <textarea name="lead" required rows="3" maxlength="450" class="{{ $textareaClass }}">{{ old('lead', $data['lead']) }}</textarea>
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tombol Utama
                                <input name="primary_cta" required maxlength="80" value="{{ old('primary_cta', $data['primary_cta']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Tautan Sekunder (Jika Profil Terbit)
                                <input name="secondary_cta_published" required maxlength="80" value="{{ old('secondary_cta_published', $data['secondary_cta_published']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Tautan Sekunder (Jika Belum Ada Profil Terbit)
                                <input name="secondary_cta_empty" required maxlength="80" value="{{ old('secondary_cta_empty', $data['secondary_cta_empty']) }}" class="{{ $inputClass }}">
                            </label>
                        </div>

                        <div class="border-t border-slate-100 pt-5">
                            <p class="text-xs font-extrabold text-navy">4 Poin Standar Pengajar (Tampil Saat Belum Ada Profil Terbit)</p>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                @foreach($data['pillars'] as $idx => $pillar)
                                    <div class="space-y-2.5 rounded-xl border border-slate-200 bg-mist/40 p-4">
                                        <div class="grid gap-2 sm:grid-cols-2">
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Ikon
                                                <select name="pillars[{{ $idx }}][icon]" class="{{ $inputClass }}">
                                                    @foreach($pillarIcons as $iconName)
                                                        <option value="{{ $iconName }}" @selected(old("pillars.{$idx}.icon", $pillar['icon']) === $iconName)>{{ $iconName }}</option>
                                                    @endforeach
                                                </select>
                                            </label>
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Judul Kartu {{ $idx + 1 }}
                                                <input name="pillars[{{ $idx }}][title]" required maxlength="100" value="{{ old("pillars.{$idx}.title", $pillar['title']) }}" class="{{ $inputClass }}">
                                            </label>
                                        </div>
                                        <label class="grid gap-1 text-xs font-bold text-navy">
                                            Penjelasan Singkat
                                            <textarea name="pillars[{{ $idx }}][desc]" required rows="2" maxlength="260" class="{{ $textareaClass }}">{{ old("pillars.{$idx}.desc", $pillar['desc']) }}</textarea>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Catatan Bawah (Ada Profil Terbit)
                                <textarea name="footer_note_published" required rows="2" maxlength="260" class="{{ $textareaClass }}">{{ old('footer_note_published', $data['footer_note_published']) }}</textarea>
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Catatan Bawah (Belum Ada Profil Terbit)
                                <textarea name="footer_note_empty" required rows="2" maxlength="260" class="{{ $textareaClass }}">{{ old('footer_note_empty', $data['footer_note_empty']) }}</textarea>
                            </label>
                        </div>

                    @elseif($activeTab === 'experience')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Label Atas (Eyebrow)
                                <input name="eyebrow" required maxlength="80" value="{{ old('eyebrow', $data['eyebrow']) }}" class="{{ $inputClass }}">
                            </label>
                        </div>

                        <div class="grid gap-4 rounded-xl border border-slate-200 bg-mist/40 p-4 sm:grid-cols-2">
                            <p class="text-xs font-extrabold text-navy sm:col-span-2">Headline Hook (Saat Belum Ada Testimoni Terbit)</p>
                            <label class="grid gap-1 text-xs font-bold text-navy">
                                Judul Baris 1
                                <input name="empty_title_1" required maxlength="100" value="{{ old('empty_title_1', $data['empty_title_1']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1 text-xs font-bold text-navy">
                                Judul Baris 2
                                <input name="empty_title_2" required maxlength="100" value="{{ old('empty_title_2', $data['empty_title_2']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
                                Subjudul
                                <textarea name="empty_subtitle" required rows="2" maxlength="350" class="{{ $textareaClass }}">{{ old('empty_subtitle', $data['empty_subtitle']) }}</textarea>
                            </label>
                        </div>

                        <div class="grid gap-4 rounded-xl border border-slate-200 bg-mist/40 p-4 sm:grid-cols-2">
                            <p class="text-xs font-extrabold text-navy sm:col-span-2">Headline Hook (Saat Testimoni Terverifikasi Sudah Terbit)</p>
                            <label class="grid gap-1 text-xs font-bold text-navy">
                                Judul Baris 1
                                <input name="published_title_1" required maxlength="100" value="{{ old('published_title_1', $data['published_title_1']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1 text-xs font-bold text-navy">
                                Judul Baris 2
                                <input name="published_title_2" required maxlength="100" value="{{ old('published_title_2', $data['published_title_2']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1 text-xs font-bold text-navy sm:col-span-2">
                                Subjudul
                                <textarea name="published_subtitle" required rows="2" maxlength="350" class="{{ $textareaClass }}">{{ old('published_subtitle', $data['published_subtitle']) }}</textarea>
                            </label>
                        </div>

                        <div class="border-t border-slate-100 pt-5">
                            <p class="text-xs font-extrabold text-navy">3 Panel Melebar Bawaan (Expanding Editorial Blades)</p>
                            <p class="mt-1 text-[11px] text-slate-500">Testimoni yang dipublikasikan di menu Testimoni akan otomatis mengisi panel depan (maksimal 3); sisa slot diisi panel bawaan ini.</p>

                            <div class="mt-3 space-y-4">
                                @foreach($data['blades'] as $bIdx => $blade)
                                    <div class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
                                        <p class="text-xs font-extrabold uppercase tracking-wider text-industrial">Panel 0{{ $bIdx + 1 }}</p>
                                        <div class="grid gap-3 sm:grid-cols-3">
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Tag Kategori
                                                <input name="blades[{{ $bIdx }}][tag]" required maxlength="80" value="{{ old("blades.{$bIdx}.tag", $blade['tag']) }}" class="{{ $inputClass }}">
                                            </label>
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Judul Saat Terlipat
                                                <input name="blades[{{ $bIdx }}][short_title]" required maxlength="80" value="{{ old("blades.{$bIdx}.short_title", $blade['short_title']) }}" class="{{ $inputClass }}">
                                            </label>
                                            <label class="grid gap-1 text-xs font-bold text-navy">
                                                Sub-label Lipat
                                                <input name="blades[{{ $bIdx }}][short_meta]" required maxlength="100" value="{{ old("blades.{$bIdx}.short_meta", $blade['short_meta']) }}" class="{{ $inputClass }}">
                                            </label>
                                        </div>
                                        <label class="grid gap-1 text-xs font-bold text-navy">
                                            Headline Panel Saat Terbuka
                                            <input name="blades[{{ $bIdx }}][headline]" required maxlength="160" value="{{ old("blades.{$bIdx}.headline", $blade['headline']) }}" class="{{ $inputClass }}">
                                        </label>
                                        <label class="grid gap-1 text-xs font-bold text-navy">
                                            Penjelasan Panel
                                            <textarea name="blades[{{ $bIdx }}][body]" required rows="2" maxlength="500" class="{{ $textareaClass }}">{{ old("blades.{$bIdx}.body", $blade['body']) }}</textarea>
                                        </label>
                                        <div class="grid gap-3 border-t border-slate-100 pt-3 sm:grid-cols-2">
                                            @foreach($blade['points'] as $pIdx => $pt)
                                                <div class="space-y-2 rounded-lg bg-mist/60 p-3">
                                                    <label class="grid gap-1 text-xs font-bold text-navy">
                                                        Poin {{ $pIdx + 1 }} (Judul)
                                                        <input name="blades[{{ $bIdx }}][points][{{ $pIdx }}][title]" required maxlength="80" value="{{ old("blades.{$bIdx}.points.{$pIdx}.title", $pt['title']) }}" class="{{ $inputClass }}">
                                                    </label>
                                                    <label class="grid gap-1 text-xs font-bold text-navy">
                                                        Keterangan
                                                        <input name="blades[{{ $bIdx }}][points][{{ $pIdx }}][desc]" required maxlength="220" value="{{ old("blades.{$bIdx}.points.{$pIdx}.desc", $pt['desc']) }}" class="{{ $inputClass }}">
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Kalimat Ajakan Penutup
                                <input name="hook_prompt" required maxlength="220" value="{{ old('hook_prompt', $data['hook_prompt']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tombol Utama (Emas)
                                <input name="primary_cta" required maxlength="80" value="{{ old('primary_cta', $data['primary_cta']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tombol Sekunder
                                <input name="secondary_cta" required maxlength="80" value="{{ old('secondary_cta', $data['secondary_cta']) }}" class="{{ $inputClass }}">
                            </label>
                        </div>

                    @elseif($activeTab === 'contact')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Label Atas (Eyebrow)
                                <input name="eyebrow" required maxlength="80" value="{{ old('eyebrow', $data['eyebrow']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Judul Section
                                <input name="title" required maxlength="160" value="{{ old('title', $data['title']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy sm:col-span-2">
                                Pengantar Singkat
                                <textarea name="lead" required rows="2" maxlength="350" class="{{ $textareaClass }}">{{ old('lead', $data['lead']) }}</textarea>
                            </label>
                        </div>

                        <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                            <div class="space-y-3 rounded-xl border border-slate-200 bg-mist/40 p-4">
                                <p class="text-xs font-extrabold text-navy">Kartu WhatsApp (Tanpa Menampilkan Nomor)</p>
                                <label class="grid gap-1 text-xs font-bold text-navy">
                                    Label Atas
                                    <input name="whatsapp_label" required maxlength="60" value="{{ old('whatsapp_label', $data['whatsapp_label']) }}" class="{{ $inputClass }}">
                                </label>
                                <label class="grid gap-1 text-xs font-bold text-navy">
                                    Teks Judul Aksi
                                    <input name="whatsapp_cta" required maxlength="80" value="{{ old('whatsapp_cta', $data['whatsapp_cta']) }}" class="{{ $inputClass }}">
                                </label>
                                <label class="grid gap-1 text-xs font-bold text-navy">
                                    Keterangan Singkat
                                    <input name="whatsapp_note" required maxlength="180" value="{{ old('whatsapp_note', $data['whatsapp_note']) }}" class="{{ $inputClass }}">
                                </label>
                            </div>

                            <div class="space-y-3 rounded-xl border border-slate-200 bg-mist/40 p-4">
                                <p class="text-xs font-extrabold text-navy">Kartu Email Resmi</p>
                                <label class="grid gap-1 text-xs font-bold text-navy">
                                    Label Atas
                                    <input name="email_label" required maxlength="60" value="{{ old('email_label', $data['email_label']) }}" class="{{ $inputClass }}">
                                </label>
                                <label class="grid gap-1 text-xs font-bold text-navy">
                                    Keterangan Singkat
                                    <input name="email_note" required maxlength="180" value="{{ old('email_note', $data['email_note']) }}" class="{{ $inputClass }}">
                                </label>
                            </div>
                        </div>

                        <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Label Alamat Kantor
                                <input name="address_label" required maxlength="80" value="{{ old('address_label', $data['address_label']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tautan Peta
                                <input name="directions_label" required maxlength="60" value="{{ old('directions_label', $data['directions_label']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tombol Kirim Pesan
                                <input name="primary_cta" required maxlength="80" value="{{ old('primary_cta', $data['primary_cta']) }}" class="{{ $inputClass }}">
                            </label>
                            <label class="grid gap-1.5 text-xs font-bold text-navy">
                                Teks Tautan Tentang &amp; FAQ
                                <input name="secondary_cta" required maxlength="80" value="{{ old('secondary_cta', $data['secondary_cta']) }}" class="{{ $inputClass }}">
                            </label>
                        </div>
                    @endif
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    @if(!empty($meta['updated_at']))
                        Diperbarui {{ $meta['updated_at']->format('d M Y H:i') }}@if(!empty($meta['updated_by'])) oleh <strong class="text-navy">{{ $meta['updated_by'] }}</strong>@endif.
                    @else
                        Menggunakan teks bawaan section ini.
                    @endif
                </p>

                <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-navy px-5 py-3 text-xs font-bold text-white shadow-xs transition hover:bg-industrial focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial">
                    <i data-lucide="save" class="h-4 w-4 shrink-0"></i>
                    <span>Simpan Section {{ $currentTabMeta['label'] }}</span>
                </button>
            </div>
        </form>

        <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white px-5 py-4">
            <div class="min-w-0">
                <p class="text-xs font-bold text-navy">Kembalikan Section ke Bawaan</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Hanya mengatur ulang section <strong>{{ $currentTabMeta['label'] }}</strong> tanpa mengubah section lain.</p>
            </div>
            <form method="post" action="{{ route('admin.home-content.reset', $activeTab) }}" onsubmit="return confirm('Kembalikan konten section {{ $currentTabMeta['label'] }} ke bawaan?')">
                @csrf
                <button type="submit" class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-mist px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Reset Section</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Right Sidebar (4 cols): Contextual Guidance & Connected CMS Modules --}}
    <aside class="space-y-4 lg:sticky lg:top-24 lg:col-span-4">
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-industrial">Sinkronisasi Konten</p>
            <h3 class="mt-1.5 font-display text-base font-extrabold text-navy">Sumber Data Terkait</h3>
            <p class="mt-1.5 text-xs leading-5 text-slate-500">
                Setiap perubahan pada halaman ini langsung aktif di beranda tanpa perlu ubah kode. Untuk data dinamis, gunakan modul terkait di bawah ini:
            </p>

            <div class="mt-4 space-y-2">
                @foreach([
                    ['Program Pelatihan', 'Mengisi carousel Katalog Pelatihan & statistik program aktif.', route('admin.programs.index'), 'book-open'],
                    ['Instruktur', 'Mengisi profil di section Instruktur & statistik pengajar terbit.', route('admin.instructors.index'), 'users'],
                    ['Testimoni Peserta', 'Mengisi panel depan section Pengalaman Peserta (maks. 3).', route('admin.testimonials.index'), 'message-circle'],
                    ['Pengaturan Website', 'Mengubah link WhatsApp, email, alamat kantor, dan peta Maps.', route('admin.settings.edit'), 'settings'],
                ] as [$modTitle, $modDesc, $modUrl, $modIcon])
                    <a href="{{ $modUrl }}" class="group flex items-start gap-3 rounded-xl border border-slate-200/80 bg-mist/45 p-3 transition hover:border-industrial/40 hover:bg-white">
                        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-navy ring-1 ring-slate-200/80 transition group-hover:bg-industrial group-hover:text-white group-hover:ring-industrial">
                            <i data-lucide="{{ $modIcon }}" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-navy group-hover:text-industrial">{{ $modTitle }}</p>
                            <p class="mt-0.5 text-[11px] leading-4 text-slate-500">{{ $modDesc }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </aside>
</div>

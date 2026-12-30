<div class="mb-7">
    <p class="eyebrow mb-1">Pengaturan Akun</p>
    <h1 class="font-display text-3xl font-extrabold tracking-tight text-navy">Profil Saya</h1>
    <p class="mt-2 text-sm text-slate-600">Perbarui data kontak dan informasi profesional Anda. Data identitas bersifat opsional dan hanya digunakan untuk administrasi pelatihan.</p>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
        <div class="border-b border-slate-100 bg-mist/60 px-6 py-4">
            <h2 class="font-display text-lg font-extrabold text-navy">Informasi Peserta</h2>
        </div>

        <div class="p-6">
            @if($profile?->photo_path)
                <div class="mb-5 flex items-center gap-4 rounded-2xl border border-slate-100 bg-mist/50 p-3.5">
                    <img class="h-16 w-16 rounded-2xl border-2 border-white object-cover shadow-xs"
                        src="{{ route('files.show', ['kind' => 'photo']) }}" alt="Foto profil Anda">
                    <div>
                        <p class="text-sm font-bold text-navy">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">Foto profil aktif</p>
                    </div>
                </div>
            @endif

            <form class="grid gap-4" method="post" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data" data-busy-form>
                @csrf
                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    Nama lengkap
                    <input name="full_name" required maxlength="160" value="{{ old('full_name', $user->name) }}" autocomplete="name"
                        class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                </label>

                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    Email
                    <input name="email" type="email" required maxlength="190" value="{{ old('email', $user->email) }}" autocomplete="email"
                        class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                </label>

                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    <span>Kata sandi saat ini <small class="font-normal normal-case text-slate-500">(Wajib jika mengganti email)</small></span>
                    <input type="password" name="current_password" autocomplete="current-password" maxlength="72"
                        class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach([
                        'phone' => ['Nomor telepon', 40],
                        'company' => ['Perusahaan', 180],
                        'position' => ['Jabatan', 140],
                        'identity_info' => ['Informasi identitas (opsional)', 190],
                    ] as $key => [$label, $max])
                        <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                            {{ $label }}
                            <input name="{{ $key }}" maxlength="{{ $max }}" value="{{ old($key, $profile?->$key) }}"
                                class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                        </label>
                    @endforeach
                </div>

                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    Alamat
                    <textarea name="address" maxlength="2000" rows="3"
                        class="rounded-xl border border-slate-200 bg-mist/40 p-3 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">{{ old('address', $profile?->address) }}</textarea>
                </label>

                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    Foto profil <span class="font-normal normal-case text-slate-400">(JPG, PNG, WebP; maksimal 2 MB)</span>
                    <input name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="migas-file-input rounded-xl border border-slate-200 bg-mist/40 p-2 text-xs font-normal text-slate-600">
                </label>

                <button class="mt-2 cursor-pointer justify-self-start rounded-xl bg-industrial px-6 py-3 text-xs font-bold text-white shadow-xs transition hover:bg-blue-600" type="submit">
                    Simpan Profil
                </button>
            </form>
        </div>
    </section>

    <section class="self-start overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
        <div class="border-b border-slate-100 bg-mist/60 px-6 py-4">
            <h2 class="font-display text-lg font-extrabold text-navy">Keamanan Akun</h2>
            <p class="mt-1 text-xs text-slate-500">Mengubah kata sandi akan mengakhiri sesi aktif pada perangkat lain.</p>
        </div>

        <div class="p-6">
            <form class="grid gap-4" method="post" action="{{ route('portal.password.update') }}" data-busy-form>
                @csrf
                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    Kata sandi saat ini
                    <input type="password" name="current_password" required autocomplete="current-password" maxlength="72"
                        class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                </label>

                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    Kata sandi baru <span class="font-normal normal-case text-slate-400">(12–72 karakter)</span>
                    <input type="password" name="password" required autocomplete="new-password" minlength="12" maxlength="72"
                        class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                </label>

                <label class="grid gap-1.5 text-xs font-extrabold uppercase tracking-wider text-navy">
                    Konfirmasi kata sandi baru
                    <input type="password" name="password_confirmation" required autocomplete="new-password" minlength="12" maxlength="72"
                        class="rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-2.5 text-sm font-normal text-navy focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
                </label>

                <button class="mt-2 cursor-pointer justify-self-start rounded-xl bg-navy px-6 py-3 text-xs font-bold text-white shadow-xs transition hover:bg-industrial" type="submit">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </section>
</div>

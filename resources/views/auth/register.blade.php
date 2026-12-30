@extends('auth.shell')

@section('auth_headline', 'Mulai perjalanan belajar Anda.')
@section('auth_form_title', 'Daftar akun peserta')
@section('auth_form_subtitle', 'Buat akun untuk mendaftar pelatihan, mengakses materi, dan mengunduh sertifikat.')

@section('auth_content')
    <form method="post" action="{{ route('register.store') }}" class="grid gap-4" data-busy-form>
        @csrf
        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Nama lengkap
            <input name="full_name" autocomplete="name" required maxlength="160" value="{{ old('full_name') }}"
                placeholder="Nama lengkap sesuai sertifikat"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>

        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Email
            <input name="email" type="email" autocomplete="email" required maxlength="190" value="{{ old('email') }}"
                placeholder="nama@perusahaan.com"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>

        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Kata sandi
            <input name="password" type="password" autocomplete="new-password" required minlength="12" maxlength="72"
                placeholder="Minimal 12 karakter"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>
        <p class="-mt-2 text-xs text-slate-500">Gunakan 12–72 karakter untuk kata sandi.</p>

        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Konfirmasi kata sandi
            <input name="password_confirmation" type="password" autocomplete="new-password" required minlength="12" maxlength="72"
                placeholder="Ulangi kata sandi"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>

        <label class="flex items-start gap-3 text-xs leading-6 text-slate-600">
            <input type="checkbox" name="consent" value="1" required class="mt-1 h-4 w-4 shrink-0 accent-industrial">
            <span>Saya menyetujui penggunaan data untuk pengelolaan akun dan pelatihan sesuai <a href="{{ route('privacy') }}" class="font-semibold text-industrial underline">kebijakan privasi</a>.</span>
        </label>

        <button type="submit" class="mt-2 w-full cursor-pointer rounded-xl bg-industrial px-5 py-3.5 text-sm font-bold text-white shadow-xs transition hover:bg-blue-600">
            Buat akun
        </button>
    </form>

@endsection

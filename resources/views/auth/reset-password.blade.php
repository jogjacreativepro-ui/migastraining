@extends('auth.shell')

@section('auth_headline', 'Buat kata sandi baru.')
@section('auth_form_title', 'Atur ulang kata sandi')
@section('auth_form_subtitle', 'Masukkan kata sandi baru untuk kembali mengakses portal peserta Anda.')

@section('auth_content')
    <form method="post" action="{{ route('password.update') }}" class="grid gap-4" data-busy-form>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Email
            <input name="email" type="email" autocomplete="email" required maxlength="190" value="{{ old('email', $email) }}"
                placeholder="nama@perusahaan.com"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>

        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Kata sandi baru
            <input name="password" type="password" autocomplete="new-password" required minlength="12" maxlength="72"
                placeholder="Minimal 12 karakter"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>
        <p class="-mt-2 text-xs text-slate-500">Gunakan 12–72 karakter untuk kata sandi.</p>

        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Konfirmasi kata sandi baru
            <input name="password_confirmation" type="password" autocomplete="new-password" required minlength="12" maxlength="72"
                placeholder="Ulangi kata sandi baru"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>

        <button type="submit" class="mt-2 w-full cursor-pointer rounded-xl bg-industrial px-5 py-3.5 text-sm font-bold text-white shadow-xs transition hover:bg-blue-600">
            Simpan kata sandi
        </button>
    </form>

    <div class="mt-6 border-t border-slate-100 pt-5 text-xs font-semibold">
        <a href="{{ route('login') }}" class="text-industrial underline underline-offset-4 hover:text-navy">Kembali ke halaman masuk</a>
    </div>
@endsection

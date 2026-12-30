@extends('auth.shell')

@section('auth_headline', 'Pulihkan akses akun.')
@section('auth_form_title', 'Lupa kata sandi')
@section('auth_form_subtitle', 'Masukkan alamat email yang terdaftar untuk menerima tautan pengaturan ulang kata sandi.')

@section('auth_content')
    <form method="post" action="{{ route('password.email') }}" class="grid gap-4" data-busy-form>
        @csrf
        <label class="grid gap-1.5 text-sm font-bold text-navy">
            Email terdaftar
            <input name="email" type="email" autocomplete="email" required maxlength="190" value="{{ old('email') }}"
                placeholder="nama@perusahaan.com"
                class="w-full rounded-xl border border-slate-200 bg-mist/40 px-3.5 py-3 text-sm font-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20">
        </label>

        <button type="submit" class="mt-2 w-full cursor-pointer rounded-xl bg-industrial px-5 py-3.5 text-sm font-bold text-white shadow-xs transition hover:bg-blue-600">
            Kirim tautan pemulihan
        </button>
    </form>

    <div class="mt-6 border-t border-slate-100 pt-5 text-xs font-semibold">
        <a href="{{ route('login') }}" class="text-industrial underline underline-offset-4 hover:text-navy">Kembali ke halaman masuk</a>
    </div>
@endsection

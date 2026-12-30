@extends('layouts.auth')

@section('auth_form_title', 'Masuk Panel Admin')

@section('content')
<div class="auth-flow relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-12 sm:px-6">
    <div aria-hidden="true" class="auth-flow-grid pointer-events-none absolute inset-0"></div>

    <div class="relative z-10 w-full max-w-md">
        <div class="mb-7 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-warm">
                <img src="{{ asset('assets/images/jcp-migas-logo-dark.png') }}" alt="{{ config('migas.brand') }}" class="h-11 w-auto">
            </a>
            <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.18em] text-warm backdrop-blur-xs">
                <i data-lucide="shield-check" class="h-3.5 w-3.5 shrink-0"></i>
                <span>Admin Console</span>
            </div>
        </div>

        <div class="rounded-[24px] border border-white/15 bg-white p-7 shadow-[0_32px_80px_-24px_rgba(3,10,20,0.65)] sm:p-8">
            <div class="border-b border-slate-100 pb-5">
                <h1 class="font-display text-2xl font-extrabold tracking-tight text-navy">Masuk Administrator</h1>
                <p class="mt-1.5 text-xs leading-5 text-slate-500 sm:text-sm">
                    Kelola program pelatihan, jadwal batch, peserta, artikel, dan pengaturan website {{ config('migas.brand') }}.
                </p>
            </div>

            @if(session('status'))
                <div role="status" class="mt-5 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-xs font-semibold text-emerald-800">
                    <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-600"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-3 text-xs font-semibold text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="post" action="{{ route('admin.login.store') }}" class="mt-6 grid gap-4" data-busy-form>
                @csrf
                <label class="grid gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                    <span>Kata Sandi Administrator</span>
                    <input
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        autofocus
                        required
                        maxlength="72"
                        placeholder="Masukkan kata sandi admin"
                        class="w-full rounded-xl border border-slate-200 bg-mist/50 px-3.5 py-3 text-sm font-normal normal-case tracking-normal text-navy placeholder:text-slate-400 focus:border-industrial focus:bg-white focus:outline-none focus:ring-2 focus:ring-industrial/20"
                    >
                </label>

                <button type="submit" class="mt-2 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-navy px-5 py-3.5 text-sm font-bold text-white shadow-[0_12px_28px_-14px_rgba(20,43,69,0.65)] transition hover:bg-industrial focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-industrial">
                    <span>Masuk ke Panel Admin</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 shrink-0"></i>
                </button>
            </form>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-5 text-xs font-semibold text-slate-500">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 transition hover:text-navy">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Kembali ke Website</span>
                </a>
                <a href="{{ route('login') }}" class="text-industrial transition hover:text-navy">
                    Portal Peserta
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

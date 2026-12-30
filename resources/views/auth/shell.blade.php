@extends('layouts.auth')

@section('content')
<main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#eef3f7] p-3 sm:p-6 lg:p-8">
    <div aria-hidden="true" class="pointer-events-none absolute -top-40 -left-24 h-96 w-96 rounded-full bg-industrial/10 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-24 -bottom-40 h-96 w-96 rounded-full bg-turquoise/10 blur-3xl"></div>

    <div class="relative grid w-full max-w-6xl overflow-hidden rounded-[1.75rem] border border-white bg-white shadow-[0_24px_80px_rgba(20,43,69,0.14)] lg:min-h-[690px] lg:grid-cols-[1.04fr_0.96fr]">
        {{-- Account form --}}
        <section class="flex flex-col px-6 py-7 sm:px-10 sm:py-9 lg:px-14 lg:py-11">
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('home', ['return' => 'home']) }}" class="inline-flex w-fit items-center gap-2.5" aria-label="MIGAS Training, kembali ke beranda">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-navy font-display text-sm font-extrabold text-warm shadow-sm">M</span>
                    <span class="font-display text-sm font-extrabold tracking-tight text-navy">MIGAS <span class="text-industrial">Training</span></span>
                </a>
                <a href="{{ route('home', ['return' => 'home']) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-bold text-slate-600 transition hover:border-industrial/30 hover:bg-[#eef6ff] hover:text-industrial sm:text-xs">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Kembali ke beranda
                </a>
            </div>

            <div class="mx-auto my-auto w-full max-w-md py-9 lg:py-12">
                <div class="mb-7 text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-industrial">Portal Peserta</p>
                    <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-navy sm:text-3xl">@yield('auth_headline')</h1>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">@yield('auth_form_subtitle', 'Masuk atau buat akun untuk mengelola pelatihan Anda.') </p>
                </div>

                <nav class="mb-6 grid grid-cols-2 rounded-xl bg-slate-100 p-1" aria-label="Pilihan autentikasi">
                    <a href="{{ route('login') }}" @class(['rounded-lg px-4 py-2.5 text-center text-sm font-bold transition', 'bg-white text-navy shadow-sm' => !request()->routeIs('register'), 'text-slate-500 hover:text-navy' => request()->routeIs('register')]) @if(!request()->routeIs('register')) aria-current="page" @endif>
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" @class(['rounded-lg px-4 py-2.5 text-center text-sm font-bold transition', 'bg-white text-navy shadow-sm' => request()->routeIs('register'), 'text-slate-500 hover:text-navy' => !request()->routeIs('register')]) @if(request()->routeIs('register')) aria-current="page" @endif>
                        Daftar
                    </a>
                </nav>

                <div class="mb-5">
                    <h2 class="font-display text-xl font-extrabold tracking-tight text-navy">@yield('auth_form_title')</h2>
                </div>

                @if(session('status'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('auth_content')

                <p class="mt-7 text-center text-[11px] leading-5 text-slate-400">
                    Dengan melanjutkan, Anda menyetujui <a href="{{ route('privacy') }}" class="font-semibold text-slate-600 underline underline-offset-2 hover:text-industrial">kebijakan privasi</a> MIGAS Training.
                </p>
            </div>
        </section>

        {{-- Branded training visual --}}
        <aside class="auth-flow relative isolate hidden min-h-[690px] overflow-hidden p-8 text-white sm:p-10 lg:flex lg:flex-col lg:justify-between">
            <div aria-hidden="true" class="auth-flow-grid pointer-events-none absolute inset-0 -z-10"></div>
            <div aria-hidden="true" class="auth-flow-orbit pointer-events-none absolute -right-28 top-24 h-[26rem] w-[26rem] rounded-full border border-turquoise/20"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -right-16 top-44 h-80 w-80 rounded-full bg-turquoise/10 blur-3xl"></div>

            <div class="relative flex items-center justify-between gap-4">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.07] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.15em] text-teal-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-turquoise shadow-[0_0_10px_#13b9ad]"></span>
                    MIGAS Training
                </span>
                <span class="text-[10px] font-semibold uppercase tracking-[0.15em] text-slate-300">Portal pembelajaran</span>
            </div>

            <div class="relative mx-auto my-8 flex w-full max-w-lg flex-1 items-center">
                <div class="relative w-full overflow-hidden rounded-[1.5rem] border border-white/15 bg-[#0b1b2e]/65 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-turquoise">Engineering &amp; operations</p>
                            <p class="mt-1 font-display text-sm font-bold text-white">Dari lapangan ke fasilitas proses</p>
                        </div>
                        <span class="rounded-lg border border-warm/25 bg-warm/10 px-2.5 py-1.5 text-[9px] font-extrabold uppercase tracking-wider text-warm">Migas</span>
                    </div>

                    <svg aria-hidden="true" class="mt-3 h-auto w-full" viewBox="0 0 520 310" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="facility-stroke" x1="24" y1="40" x2="489" y2="280" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#13B9AD" />
                                <stop offset="0.55" stop-color="#2478EA" />
                                <stop offset="1" stop-color="#FFCF65" />
                            </linearGradient>
                            <linearGradient id="facility-fill" x1="257" y1="75" x2="257" y2="281" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#2478EA" stop-opacity="0.18" />
                                <stop offset="1" stop-color="#13B9AD" stop-opacity="0.025" />
                            </linearGradient>
                            <filter id="facility-glow" x="-50%" y="-50%" width="200%" height="200%">
                                <feGaussianBlur stdDeviation="4" result="blur" />
                                <feMerge><feMergeNode in="blur" /><feMergeNode in="SourceGraphic" /></feMerge>
                            </filter>
                        </defs>

                        <path d="M20 268H500" stroke="#C6D7E4" stroke-opacity=".26" />
                        <path d="M30 263H142V228H198V246H285V222H356V253H476" stroke="url(#facility-stroke)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="auth-flow-pipeline" />
                        <path d="M42 257V240H61V257M50 240V226M39 226H62L50.5 211L39 226Z" stroke="#13B9AD" stroke-width="2" stroke-linejoin="round" />
                        <path d="M74 257V234H94V257M80 234V220H88V234M77 220H91L84 210L77 220Z" stroke="#13B9AD" stroke-width="2" stroke-linejoin="round" />
                        <rect x="112" y="191" width="64" height="77" rx="8" fill="url(#facility-fill)" stroke="url(#facility-stroke)" stroke-width="2" />
                        <path d="M112 207H176M126 191V181H162V191M126 224H162M126 241H162" stroke="#9AC5D7" stroke-opacity=".75" stroke-width="1.5" />
                        <rect x="205" y="149" width="46" height="119" rx="12" fill="url(#facility-fill)" stroke="url(#facility-stroke)" stroke-width="2" />
                        <path d="M210 164H246M210 181H246M210 198H246M210 215H246M210 232H246M228 149V137" stroke="#9AC5D7" stroke-opacity=".7" stroke-width="1.5" />
                        <path d="M267 268V119C267 108 276 99 287 99H316C327 99 336 108 336 119V268" fill="url(#facility-fill)" stroke="url(#facility-stroke)" stroke-width="2" />
                        <path d="M273 133H330M273 154H330M273 175H330M273 196H330M273 217H330M273 238H330" stroke="#9AC5D7" stroke-opacity=".68" stroke-width="1.5" />
                        <path d="M286 99V83H317V99M292 83V73H311V83" stroke="#9AC5D7" stroke-width="1.5" />
                        <path d="M365 268V184H407V268M365 201H407M365 221H407M365 241H407M376 184V171H396V184" fill="url(#facility-fill)" stroke="url(#facility-stroke)" stroke-width="2" />
                        <path d="M425 268V157H454V268M425 177H454M425 198H454M425 219H454M425 240H454" stroke="#9AC5D7" stroke-opacity=".7" stroke-width="1.5" />
                        <path d="M440 157V141M434 141H446L440 132L434 141Z" stroke="#FFCF65" stroke-width="2" stroke-linejoin="round" />
                        <circle cx="142" cy="228" r="5" fill="#FFCF65" filter="url(#facility-glow)" />
                        <circle cx="285" cy="222" r="5" fill="#13B9AD" filter="url(#facility-glow)" />
                        <circle cx="356" cy="253" r="5" fill="#2478EA" filter="url(#facility-glow)" />
                        <path d="M142 228V168H187M285 222V79H348M356 253V151H412" stroke="#A7C6D5" stroke-opacity=".36" stroke-width="1" stroke-dasharray="4 5" />
                        <circle cx="187" cy="168" r="3" fill="#FFCF65" />
                        <circle cx="348" cy="79" r="3" fill="#13B9AD" />
                        <circle cx="412" cy="151" r="3" fill="#2478EA" />
                    </svg>

                    <div class="mt-1 grid grid-cols-3 gap-2 border-t border-white/10 pt-3 text-center">
                        <div><p class="text-[8px] font-extrabold uppercase tracking-wider text-slate-400">Hulu</p><p class="mt-1 text-[9px] font-bold text-teal-200">Operasi lapangan</p></div>
                        <div class="border-x border-white/10"><p class="text-[8px] font-extrabold uppercase tracking-wider text-slate-400">Proses</p><p class="mt-1 text-[9px] font-bold text-blue-200">Fasilitas produksi</p></div>
                        <div><p class="text-[8px] font-extrabold uppercase tracking-wider text-slate-400">Keandalan</p><p class="mt-1 text-[9px] font-bold text-warm">Aset &amp; pemeliharaan</p></div>
                    </div>
                </div>
            </div>

            <div class="relative max-w-md">
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-turquoise">Belajar. Praktik. Berkembang.</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl">@yield('auth_headline')</h2>
                <p class="mt-3 max-w-sm text-xs leading-6 text-slate-300 sm:text-sm">Satu akun untuk pelatihan, materi pembelajaran, jadwal kelas, evaluasi, dan sertifikat Anda.</p>
            </div>
        </aside>
    </div>
</main>
@endsection

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white pt-[env(safe-area-inset-top)]">
    <div class="mx-auto flex h-14 max-w-[1400px] items-center gap-2 px-4 sm:px-6 lg:h-[68px] lg:px-8">
        <button type="button" data-sidebar-toggle aria-label="Buka menu"
            class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 transition active:scale-95 lg:hidden">
            <span class="material-symbols-outlined text-[22px]">menu</span>
        </button>

        <div class="flex min-w-0 flex-1 items-center gap-2.5">
            {{-- Logo aplikasi: hanya tampil saat sidebar tersembunyi (mobile/tablet). --}}
            <a href="{{ auth()->user()?->isAdmin() ? route('dashboard') : route('wali.dashboard') }}" aria-label="E-Absensi MAKN Ende"
                class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-xl bg-white p-0.5 ring-1 ring-slate-200 transition active:scale-95 lg:hidden">
                <img src="{{ asset('images/logo.png') }}" alt="Logo MAKN Ende" class="h-full w-full object-contain">
            </a>

            <div class="min-w-0">
                <p class="hidden text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400 sm:block">
                    @yield('breadcrumb', 'E-Absensi')
                </p>
                <p class="truncate text-[9.5px] font-bold uppercase leading-none tracking-[0.14em] text-brand-600 sm:hidden">
                    E-Absensi MAKN Ende
                </p>
                <h1 class="mt-1 truncate text-[15px] font-extrabold tracking-tight text-ink sm:mt-0 sm:text-[17px]">
                    @yield('title', 'Dasbor')
                </h1>
            </div>
        </div>

        <div class="hidden items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2 text-[12px] font-medium text-slate-500 md:flex">
            <span class="material-symbols-outlined text-[16px] text-brand-500">schedule</span>
            <span data-clock class="tabular-nums">--:--</span>
            <span class="text-[10px] font-bold text-slate-400">WITA</span>
        </div>

        <button type="button" data-install-app
            class="hidden h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-brand-600 transition active:scale-95 sm:h-auto sm:min-h-[42px] sm:w-auto sm:gap-1.5 sm:rounded-2xl sm:border-0 sm:bg-brand-500 sm:px-3.5 sm:text-[12px] sm:font-bold sm:text-white sm:hover:bg-brand-600">
            <span class="material-symbols-outlined text-[20px] sm:text-[18px]">install_mobile</span>
            <span class="hidden sm:inline">Pasang aplikasi</span>
        </button>
    </div>
</header>

<header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white pt-[env(safe-area-inset-top)] lg:border-white/50 lg:bg-white/60 lg:backdrop-blur-2xl">
    <div class="mx-auto flex h-14 max-w-[1400px] items-center gap-2 px-4 sm:px-6 lg:h-[68px] lg:px-8">
        <button type="button" data-sidebar-toggle aria-label="Buka menu"
            class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 transition active:scale-95 lg:hidden">
            <span class="material-symbols-outlined text-[22px]">menu</span>
        </button>

        <div class="min-w-0 flex-1">
            <p class="hidden text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400 sm:block">
                @yield('breadcrumb', 'E-Absensi')
            </p>
            <h1 class="truncate text-[15px] font-extrabold tracking-tight text-ink sm:text-[17px]">
                @yield('title', 'Dasbor')
            </h1>
        </div>

        <div class="hidden items-center gap-2 rounded-2xl border border-white/70 bg-white/60 px-3 py-2 text-[12px] font-medium text-slate-500 backdrop-blur md:flex">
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

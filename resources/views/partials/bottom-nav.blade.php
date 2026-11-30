@php
    $user = auth()->user();

    $left = [
        [
            'label' => 'Dasbor',
            'icon' => 'space_dashboard',
            'route' => $user?->isAdmin() ? 'dashboard' : 'wali.dashboard',
            'match' => $user?->isAdmin() ? ['dashboard'] : ['wali.*'],
        ],
        [
            'label' => 'Rekap',
            'icon' => 'fact_check',
            'route' => 'attendances.index',
            'match' => ['attendances.*'],
        ],
    ];

    $right = $user?->isAdmin()
        ? [
            [
                'label' => 'Siswa',
                'icon' => 'groups',
                'route' => 'students.index',
                'match' => ['students.*', 'classes.*', 'users.*'],
            ],
            [
                'label' => 'Profil',
                'icon' => 'person',
                'route' => 'profile.edit',
                'match' => ['profile.*'],
            ],
        ]
        : [
            [
                'label' => 'Analisa',
                'icon' => 'insights',
                'route' => 'assistant.index',
                'match' => ['assistant.*'],
            ],
            [
                'label' => 'Profil',
                'icon' => 'person',
                'route' => 'profile.edit',
                'match' => ['profile.*'],
            ],
        ];

    $scanActive = request()->routeIs('scan.*');
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 px-3 pb-[max(env(safe-area-inset-bottom),0.75rem)] lg:hidden">
    <div
        class="relative mx-auto grid max-w-md grid-cols-5 items-center rounded-[26px] border border-slate-200 bg-white py-1.5 shadow-[0_12px_32px_-14px_rgba(15,23,42,0.3)]">

        @foreach ($left as $item)
            @php($active = request()->routeIs(...$item['match']))
            <a href="{{ route($item['route']) }}"
                class="tabbar-item {{ $active ? 'tabbar-item-active' : '' }}">
                <span
                    class="material-symbols-outlined text-[24px] {{ $active ? 'icon-filled' : '' }}">{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        {{-- Slot tengah dikosongkan; tombol pindai melayang di atasnya. --}}
        <span aria-hidden="true"></span>

        @foreach ($right as $item)
            @php($active = request()->routeIs(...$item['match']))
            <a href="{{ route($item['route']) }}"
                class="tabbar-item {{ $active ? 'tabbar-item-active' : '' }}">
                <span
                    class="material-symbols-outlined text-[24px] {{ $active ? 'icon-filled' : '' }}">{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        {{-- Tombol pindai: melayang di tengah, separuh di atas bar. --}}
        <a href="{{ route('scan.index') }}" aria-label="Pindai kartu"
            class="group absolute left-1/2 top-0 -translate-x-1/2 -translate-y-[42%]">
            <span
                class="grid h-[58px] w-[58px] place-items-center rounded-full bg-brand-500 text-white ring-[5px] ring-white shadow-[0_14px_26px_-12px_rgba(13,92,58,0.95)] transition duration-150 group-active:scale-95 {{ $scanActive ? 'ring-brand-100' : '' }}">
                <span class="material-symbols-outlined text-[27px]">qr_code_scanner</span>
            </span>
        </a>
    </div>
</nav>

@php
    $links = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'permission' => 'view dashboard'],
        ['label' => 'Employees', 'route' => 'employees.index', 'permission' => 'view employees page'],
        ['label' => 'Departments', 'route' => 'departments.index', 'permission' => 'view departments page'],
        ['label' => 'User Accounts', 'route' => 'user-accounts.index', 'permission' => 'view user accounts page'],
        ['label' => 'Messages', 'route' => 'messages', 'permission' => 'view about page'],
        ['label' => 'Profile', 'route' => 'profile', 'permission' => 'view contact page'],
    ];
@endphp

<aside id="app-sidebar" class="push-sidebar fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r-4 border-black bg-[var(--color-cream)] p-4 shadow-[8px_0_0_0_#111111] md:static md:translate-x-0">
    <div class="neo-panel bg-[var(--color-cream)] p-4">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-xs font-black uppercase">EMS</p>
                <h1 class="text-2xl">Staff Hub</h1>
            </div>
            <button id="sidebar-close" class="neo-button-secondary md:hidden">Close</button>
        </div>
    </div>

    <nav class="mt-6 space-y-4">
        @foreach ($links as $link)
            @can($link['permission'])
                <a href="{{ route($link['route']) }}" data-sidebar-nav-link class="neo-link {{ request()->routeIs($link['route']) ? 'neo-link-active' : 'neo-link-idle' }}">
                    {{ $link['label'] }}
                </a>
            @endcan
        @endforeach
    </nav>

    <div class="neo-card mt-auto">
        <p class="text-sm font-black uppercase">Signed in as</p>
        <p class="mt-2 text-xl">{{ auth()->user()->name }}</p>
        <p class="mt-1 font-semibold">{{ auth()->user()->roles->pluck('name')->join(', ') }}</p>
        @role('Admin')
            <a href="{{ url('/admin') }}" data-sidebar-nav-link class="neo-button mt-4 w-full">Open Filament Admin</a>
        @endrole
    </div>
</aside>

<header class="border-b-4 border-black bg-white px-4 py-4 md:px-8">
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div id="sidebar-toggle" data-vue-component="sidebar-controller" data-props='@json(['sidebarId' => 'app-sidebar', 'overlayId' => 'sidebar-overlay'])'></div>
            <div>
                <p class="text-xs font-black uppercase">Employee Management System</p>
                <h1 class="text-3xl">{{ $title }}</h1>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="neo-button-danger">Logout</button>
        </form>
    </div>
</header>


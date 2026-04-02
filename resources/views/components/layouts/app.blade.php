<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Employee Management System' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="neo-shell overflow-x-hidden">
    <div id="app-shell" class="relative flex min-h-screen overflow-x-hidden">
        <div id="sidebar-overlay" class="push-sidebar-overlay pointer-events-none fixed inset-0 z-30 bg-black/30 opacity-0 md:hidden"></div>
        <x-layouts.sidebar />
        <div id="app-main" class="push-sidebar-main relative flex min-h-screen min-w-0 flex-1 flex-col bg-transparent">
            <x-layouts.header :title="$title ?? 'Employee Management System'" />
            <main class="flex-1 p-4 md:p-8">
                <div id="flash-alert" data-vue-component="flash-alert" data-props='@json(['message' => session('status')])'></div>
                <div class="mt-4">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>

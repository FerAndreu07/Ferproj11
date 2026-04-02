<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="neo-shell flex min-h-screen items-center justify-center p-6">
    <div class="grid w-full max-w-5xl gap-6 lg:grid-cols-2">
        <section class="neo-card-blue">
            <p class="text-sm font-black uppercase">Join the Workspace</p>
            <h1 class="mt-3 text-5xl">Register Bold.</h1>
            <p class="mt-4 text-lg font-semibold">New signups are assigned the Employee role automatically, with a frontend dashboard and limited admin access through Filament permissions.</p>
            <a href="{{ url('/admin/register') }}" class="neo-button mt-6">Filament Register</a>
        </section>
        <section class="neo-card bg-white">
            <h2 class="text-3xl">Create Account</h2>
            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf
                <input name="name" type="text" value="{{ old('name') }}" class="neo-input" placeholder="Full name" />
                <input name="email" type="email" value="{{ old('email') }}" class="neo-input" placeholder="Email address" />
                <input name="password" type="password" class="neo-input" placeholder="Password" />
                <input name="password_confirmation" type="password" class="neo-input" placeholder="Confirm password" />
                @if ($errors->any())
                    <div class="neo-card-pink p-4">
                        <p class="font-black uppercase">{{ $errors->first() }}</p>
                    </div>
                @endif
                <button class="neo-button w-full">Register</button>
            </form>
            <p class="mt-4 font-semibold">Already registered? <a href="{{ route('login') }}" class="underline">Log in</a>.</p>
        </section>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="neo-shell flex min-h-screen items-center justify-center p-6">
    <section class="neo-card w-full max-w-md">
        <h2 class="text-3xl">Sign In</h2>
        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf
            <input name="email" type="email" value="{{ old('email') }}" class="neo-input" placeholder="Email address" />
            <input name="password" type="password" class="neo-input" placeholder="Password" />
            @if ($errors->any())
                <div class="neo-card-pink p-4">
                    <p class="font-black uppercase">{{ $errors->first() }}</p>
                </div>
            @endif
            <button class="neo-button w-full">Login</button>
        </form>
    </section>
</body>
</html>


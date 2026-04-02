<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials, remember: true)) {
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        ActivityLogger::log('auth.login', 'Logged into the system as ' . $request->user()->name, $request->user());

        return $this->redirectAfterLogin($request->user());
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->validated()['name'],
            'email' => $request->validated()['email'],
            'password' => Hash::make($request->validated()['password']),
            'email_verified_at' => now(),
        ]);

        $user->assignRole('Employee');

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log('auth.register', 'Registered a new account for ' . $user->name, $user);

        return $this->redirectAfterLogin($user);
    }

    public function logout(): RedirectResponse
    {
        $user = request()->user();

        if ($user) {
            ActivityLogger::log('auth.logout', 'Logged out of the system', $user);
        }

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function redirectAfterLogin(User $user): RedirectResponse
    {
        if ($user->hasRole('Admin')) {
            return redirect('/admin');
        }

        return redirect()->route('dashboard');
    }
}

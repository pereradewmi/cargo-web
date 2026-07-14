<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class BackendController extends Controller
{
    private const ADMIN_EMAIL = 'admin@laravel.com';
    private const ADMIN_PASSWORD = 'admin';

    public function dashboard()
    {
        return view('backend.dashboard');
    }

    public function profile()
    {
        return view('backend.profile');
    }

    public function tables()
    {
        return view('backend.tables');
    }

    public function signIn()
    {
        if (Auth::check()) {
            return redirect()->route('backend.dashboard');
        }

        return view('backend.sign-in');
    }

    public function signUp()
    {
        if (Auth::check()) {
            return redirect()->route('backend.dashboard');
        }

        return view('backend.sign-up');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('backend.dashboard');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (
            $credentials['email'] !== self::ADMIN_EMAIL ||
            $credentials['password'] !== self::ADMIN_PASSWORD
        ) {
            return back()->withErrors([
                'email' => 'Use admin@laravel.com with password admin.',
            ])->onlyInput('email');
        }

        $admin = User::firstOrCreate(
            ['email' => self::ADMIN_EMAIL],
            [
                'name' => 'Administrator',
                'password' => self::ADMIN_PASSWORD,
            ]
        );

        if (! Hash::check(self::ADMIN_PASSWORD, $admin->password)) {
            $admin->password = self::ADMIN_PASSWORD;
            $admin->save();
        }

        Auth::login($admin, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('backend.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('backend.sign-in');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\BlockedRegistrationAttemptNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    // À modifier dans la méthode login()
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $credentials['email'] = Str::lower(trim($credentials['email']));

    $blockedUser = User::whereRaw('LOWER(email) = ?', [$credentials['email']])
        ->whereNotNull('blocked_at')
        ->exists();

    if ($blockedUser) {
        return back()->withErrors([
            'email' => 'Ce compte est bloqué.',
        ])->onlyInput('email');
    }

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // ✅ Redirection vers welcome.blade.php
        return redirect()->route('home');
    }

    return back()->withErrors([
        'email' => 'Invalid credentials.',
    ])->onlyInput('email');
}


    /**
     * Show the register form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $email = Str::lower(trim((string) $request->input('email')));

        $blockedUser = User::whereRaw('LOWER(email) = ?', [$email])
            ->whereNotNull('blocked_at')
            ->exists();

        if ($email !== '' && $blockedUser) {
            $adminEmails = User::where('role', 'admin')
                ->whereNull('blocked_at')
                ->pluck('email')
                ->all();

            Notification::route('mail', $adminEmails)->notify(
                new BlockedRegistrationAttemptNotification(
                    $email,
                    trim((string) $request->input('name'))
                )
            );

            return back()->withErrors([
                'email' => 'Cette adresse e-mail est associée à un compte bloqué.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        if ($email !== '' && User::whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return back()->withErrors([
                'email' => 'Cette adresse e-mail est déjà utilisée.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        $request->merge(['email' => $email]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Registration successful!');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

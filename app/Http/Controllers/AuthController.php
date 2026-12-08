<?php

namespace App\Http\Controllers;

use App\Models\RegistrationInvite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Those credentials do not match our records.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function showRegister(string $token)
    {
        $invite = RegistrationInvite::findValid($token);
        abort_unless($invite, 404);

        return view('auth.register', compact('token', 'invite'));
    }

    public function register(Request $request, string $token)
    {
        $invite = RegistrationInvite::findValid($token);
        abort_unless($invite, 404);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
        ]);
        if ($invite->email && strcasecmp($invite->email, $validated['email']) !== 0) {
            return back()->withErrors(['email' => 'This invitation was issued for a different email address.'])->withInput();
        }
        $user = DB::transaction(function () use ($validated, $invite) {
            $user = User::create($validated);
            $invite->update(['used_at' => now()]);

            return $user;
        });
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

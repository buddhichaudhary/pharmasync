<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    /** FR-01: log in. Only active users can sign in. */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $ok = Auth::attempt([
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
            'status'   => 'active',
        ]);

        if ($ok) {
            $request->session()->regenerate();   // stops session fixation
            return redirect()->intended(route('dashboard'));
        }

        // One general message: never reveal whether the username or the password was wrong.
        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Invalid username or password, or the account is inactive.']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // OWASP Session Fixation: sessie regenereren bij privilege escalation/login
        $request->session()->regenerate();

        return redirect()->intended(route('profile.edit', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // OWASP Session Hijacking: sessie invalideren en CSRF-token regenereren bij uitloggen
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

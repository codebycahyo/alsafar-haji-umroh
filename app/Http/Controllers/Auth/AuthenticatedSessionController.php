<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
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

        $request->session()->regenerate();

        $user = $request->user();
        $defaultDestination = ($user?->isAdmin() && Route::has('admin.dashboard'))
            ? route('admin.dashboard', absolute: false)
            : (Route::has('jamaah.dashboard') && $user?->isJamaah() && $user->id_jamaah !== null
                ? route('jamaah.dashboard', absolute: false)
                : route('dashboard', absolute: false));

        return redirect()->intended($defaultDestination);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    private const REMEMBER_EMAIL_COOKIE = 'alsafar_remember_email';

    public function create(Request $request): View
    {
        return view('auth.login', [
            'rememberedEmail' => $request->cookie(self::REMEMBER_EMAIL_COOKIE),
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // Simpan atau hapus cookie email sesuai pilihan "Ingat saya" (selaras materi Cookie P5)
        if ($request->boolean('remember') && $user) {
            Cookie::queue(self::REMEMBER_EMAIL_COOKIE, $user->email, 60 * 24 * 30);
        } else {
            Cookie::queue(Cookie::forget(self::REMEMBER_EMAIL_COOKIE));
        }

        $defaultDestination = ($user?->isAdmin() && Route::has('admin.dashboard'))
            ? route('admin.dashboard', absolute: false)
            : (Route::has('jamaah.dashboard') && $user?->isJamaah() && $user->id_jamaah !== null
                ? route('jamaah.dashboard', absolute: false)
                : route('dashboard', absolute: false));

        // Validasi url.intended agar tidak me-redirect ke area milik peran lain (mencegah 403 setelah login)
        $intended = $request->session()->pull('url.intended');
        if (is_string($intended) && $intended !== '' && $this->isIntendedAllowedForUser($intended, $user)) {
            return redirect()->to($intended);
        }

        return redirect()->to($defaultDestination);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function isIntendedAllowedForUser(string $intendedUrl, ?\App\Models\User $user): bool
    {
        if (! $user) {
            return false;
        }

        $path = '/'.ltrim((string) parse_url($intendedUrl, PHP_URL_PATH), '/');

        if ($user->isAdmin()) {
            return ! str_starts_with($path, '/akun');
        }

        if ($user->isJamaah()) {
            return ! str_starts_with($path, '/admin');
        }

        return ! str_starts_with($path, '/admin') && ! str_starts_with($path, '/akun');
    }
}

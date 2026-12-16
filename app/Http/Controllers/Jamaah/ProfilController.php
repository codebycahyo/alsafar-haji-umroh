<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jamaah\UpdateProfilJamaahRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $jamaah = $user->jamaah()->firstOrFail();

        return view('jamaah.profil.edit', [
            'user' => $user,
            'jamaah' => $jamaah,
        ]);
    }

    public function update(UpdateProfilJamaahRequest $request): RedirectResponse
    {
        $user = $request->user();
        $jamaah = $user->jamaah()->firstOrFail();
        Gate::authorize('update', $jamaah);

        $validated = $request->validated();
        $newFotoPath = null;
        $oldFotoPath = $jamaah->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');

            if (preg_match('/\.(php\d*|phtml|phar|exe|sh|bat|cmd|js|html?)\./i', $foto->getClientOriginalName())) {
                throw ValidationException::withMessages([
                    'foto' => __('site.jamaah.profil.berkas_foto_tidak_valid'),
                ]);
            }

            $realPath = $foto->getRealPath();
            $detectedMime = $realPath ? (new \finfo(FILEINFO_MIME_TYPE))->file($realPath) : false;

            if (! in_array($detectedMime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                throw ValidationException::withMessages([
                    'foto' => __('site.jamaah.profil.berkas_foto_tidak_valid'),
                ]);
            }

            $newFotoPath = $foto->store('jamaah/foto', 'local');
        }

        try {
            DB::transaction(function () use ($user, $jamaah, $validated, $newFotoPath) {
                $jamaah->fill([
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'no_hp' => $validated['no_hp'],
                    'no_paspor' => $validated['no_paspor'] ?: null,
                    'status_pernikahan' => $validated['status_pernikahan'],
                    'status_keluarga' => $validated['status_keluarga'] ?: null,
                ]);

                if ($newFotoPath !== null) {
                    $jamaah->foto = $newFotoPath;
                }

                $jamaah->save();

                $user->fill([
                    'name' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                ]);
                $user->save();
            });
        } catch (\Throwable $e) {
            if ($newFotoPath) {
                Storage::disk('local')->delete($newFotoPath);
            }
            throw $e;
        }

        if ($newFotoPath && $oldFotoPath && $oldFotoPath !== $newFotoPath && Storage::disk('local')->exists($oldFotoPath)) {
            Storage::disk('local')->delete($oldFotoPath);
        }

        return redirect()
            ->route('jamaah.profil.edit')
            ->with('success', __('site.jamaah.profil.sukses_profil'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('jamaah.profil.edit')
            ->with('success', __('site.jamaah.profil.sukses_sandi'));
    }
}

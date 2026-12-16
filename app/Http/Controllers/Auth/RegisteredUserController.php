<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterJamaahRequest;
use App\Models\Jamaah;
use App\Models\User;
use App\Services\KodeGenerator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Membuat baris jamaah + users secara atomik dalam satu transaksi database.
     */
    public function store(RegisterJamaahRequest $request, KodeGenerator $kodeGenerator): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated, $kodeGenerator): User {
            $idJamaah = $kodeGenerator->idJamaah();

            $jamaah = Jamaah::create([
                'id_jamaah' => $idJamaah,
                'nik' => $validated['nik'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tgl_lahir' => $validated['tgl_lahir'],
                'status_pernikahan' => 'Belum Menikah',
                'no_hp' => $validated['no_hp'],
                'poin_loyalitas' => 0,
            ]);

            $newUser = new User([
                'name' => $jamaah->nama_lengkap,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'id_jamaah' => $jamaah->id_jamaah,
            ]);
            $newUser->role = 'jamaah';
            $newUser->save();

            return $newUser;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->intended(route('jamaah.dashboard', absolute: false));
    }
}

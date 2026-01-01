<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email'],
            'nik'       => ['required', 'string', 'max:20'],
            'no_hp'     => ['required', 'string', 'max:20'], // wajib untuk profile.complete
            'alamat'    => ['required', 'string'],           // wajib untuk profile.complete
            'foto_ktp'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        // Update user
        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Handle upload foto KTP (opsional)
        $fotoPath = null;
        if ($request->hasFile('foto_ktp')) {
            $fotoPath = $request->file('foto_ktp')->store('ktp', 'public');
        }

        // Update or create profile
        $profileData = [
            'nik'    => $validated['nik'],
            'no_hp'  => $validated['no_hp'],
            'alamat' => $validated['alamat'],
        ];

        if ($fotoPath) {
            $profileData['foto_ktp'] = $fotoPath;
        }

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile berhasil diperbarui');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}

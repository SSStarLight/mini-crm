<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class SalesProfileController extends Controller
{
    public function show(): View
    {
        return view('sales.profile.show', ['sales' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $sales = $request->user();
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($sales->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($sales->id)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $previousPhoto = $sales->profile_photo;

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->storePublicly('profiles', 'public');

            if ($path === false) {
                throw new RuntimeException('Foto profil gagal disimpan.');
            }

            $data['profile_photo'] = $path;
        }

        $sales->update($data);

        if (
            $request->hasFile('profile_photo')
            && $previousPhoto
            && ! Storage::disk('public')->delete($previousPhoto)
        ) {
            throw new RuntimeException('Foto profil lama gagal dihapus.');
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password_hash' => $data['password']]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8',
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'unique'   => ':attribute sudah dipakai akun lain.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute minimal :min karakter.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat JPG atau PNG.',
        ], [
            'name'     => 'Nama',
            'email'    => 'Email',
            'phone'    => 'No. telepon',
            'address'  => 'Alamat',
            'password' => 'Password baru',
            'photo'    => 'Foto profil',
        ]);

        // Pw kosong = tidak diubah
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // foto diproses terpisah: hanya berubah jika ada file baru
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);   // buang file lama
            }
            $data['photo'] = $request->file('photo')->store('profil', 'public');
        }

        $user->update($data);

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}

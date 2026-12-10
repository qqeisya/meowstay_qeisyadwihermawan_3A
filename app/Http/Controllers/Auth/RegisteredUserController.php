<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman daftar.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Menyimpan akun baru. Role tidak diisi dari form, jadi otomatis "user".
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'unique'   => ':attribute sudah terdaftar.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute minimal :min karakter.',
        ], [
            'name'     => 'Nama lengkap',
            'email'    => 'Email',
            'password' => 'Password',
        ]);

        $user = User::create($data);   // password di-hash oleh cast, role bawaan = user

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}

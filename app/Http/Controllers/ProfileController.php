<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('profile', [
            'nama' => 'required|string|max:255',
            'no_ktp' => 'required|numeric|digits_between:1,16|unique:users,no_ktp,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp' => 'required|numeric|digits_between:1,15',
            'alamat' => 'required|string',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'no_ktp.required' => 'No. KTP wajib diisi.',
            'no_ktp.numeric' => 'No. KTP harus berupa angka.',
            'no_ktp.digits_between' => 'No. KTP maksimal 16 digit.',
            'no_ktp.unique' => 'No. KTP sudah dipakai pengguna lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai pengguna lain.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.numeric' => 'No. HP harus berupa angka.',
            'no_hp.digits_between' => 'No. HP maksimal 15 digit.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        // Hanya kolom ini yang boleh diubah; role dan no. RM tidak ikut
        $user->update([
            'nama' => $data['nama'],
            'no_ktp' => $data['no_ktp'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'alamat' => $data['alamat'],
        ]);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|current_password',
            'password' => 'required|min:6|confirmed|different:password_lama',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}

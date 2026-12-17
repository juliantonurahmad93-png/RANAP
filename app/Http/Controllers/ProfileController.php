<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil akun.
     */
    public function show()
    {
        $user = Auth::user();
        $avatarPath = $user->avatar ? public_path('avatars/' . $user->avatar) : null;
        $hasAvatar  = $avatarPath && file_exists($avatarPath);

        return view('profil', compact('user', 'hasAvatar'));
    }

    /**
     * Update informasi profil (nama, email, jabatan).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'jabatan' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah digunakan akun lain.',
        ]);

        $user->name    = $validated['name'];
        $user->jabatan = $validated['jabatan'] ?? null;

        if ($user->email !== $validated['email']) {
            $user->email              = $validated['email'];
            $user->email_verified_at  = null;
        }

        $user->save();

        return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Upload foto profil — disimpan langsung di public/avatars (tanpa symlink).
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'avatar.required' => 'Pilih foto terlebih dahulu.',
            'avatar.image'    => 'File harus berupa gambar.',
            'avatar.mimes'    => 'Format gambar: JPG, PNG, atau WebP.',
            'avatar.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        $user = Auth::user();

        // Hapus avatar lama jika ada
        if ($user->avatar) {
            $oldPath = public_path('avatars/' . $user->avatar);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Simpan langsung ke public/avatars (tanpa symlink)
        $avatarDir = public_path('avatars');
        if (!is_dir($avatarDir)) {
            mkdir($avatarDir, 0755, true);
        }

        $fileName  = 'avatar_' . $user->id . '_' . time() . '.' . $request->file('avatar')->getClientOriginalExtension();
        $request->file('avatar')->move($avatarDir, $fileName);

        $user->avatar = $fileName;
        $user->save();

        return redirect()->route('profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Hapus foto profil.
     */
    public function removeAvatar()
    {
        $user = Auth::user();

        if ($user->avatar) {
            $path = public_path('avatars/' . $user->avatar);
            if (file_exists($path)) {
                unlink($path);
            }
            $user->avatar = null;
            $user->save();
        }

        return redirect()->route('profil')->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Ganti password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required'    => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak cocok.',
            'password.required'            => 'Password baru wajib diisi.',
            'password.confirmed'           => 'Konfirmasi password tidak cocok.',
            'password.min'                 => 'Password minimal 8 karakter.',
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profil')->with('success', 'Password berhasil diubah.');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

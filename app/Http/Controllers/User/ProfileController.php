<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show the profile page pre-filled with logged-in user data.
     */
    public function show()
    {
        return view('user.profile.show', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update profile information (name, email, company_name, avatar).
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'company_name' => ['nullable', 'string', 'max:255'],
            'avatar'       => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah digunakan oleh akun lain.',
            'avatar.image'   => 'File harus berupa gambar.',
            'avatar.max'     => 'Ukuran foto maksimal 2MB.',
        ]);

        // ── Handle avatar upload ─────────────────────────────────────────
        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {

            // Delete old photo from disk if it exists and is stored locally
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $file      = $request->file('avatar');
            $extension = strtolower($file->getClientOriginalExtension());

            // Store in storage/app/public/profile-photos/
            // Path saved to DB: profile-photos/user_id_timestamp.ext
            $path = $file->storeAs(
                'profile-photos',
                $user->id . '_' . time() . '.' . $extension,
                'public'          // disk = storage/app/public
            );

            // $path = "profile-photos/1_1721234567.jpg"
            $user->profile_photo = $path;
        }

        // ── Save all fields ──────────────────────────────────────────────
        $user->name         = $request->input('name');
        $user->email        = $request->input('email');
        $user->company_name = $request->input('company_name');
        $user->save();

        // ── IMPORTANT: refresh the auth guard's cached user instance ─────
        // Without this, Auth::user() still returns the old (pre-save) object
        // for the remainder of the request and any subsequent cached reads.
        Auth::setUser($user->fresh());

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Change password (only if all three password fields are filled).
     */
    public function changePassword(Request $request)
    {
        // Skip silently if none of the password fields are filled
        if (!$request->filled('current_password') && !$request->filled('new_password')) {
            return back()->with('info', 'Password tidak diubah.');
        }

        $request->validate([
            'current_password'          => ['required', 'string'],
            'new_password'              => ['required', 'string', 'confirmed', Password::min(8)],
            'new_password_confirmation' => ['required'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'new_password.min'          => 'Password minimal 8 karakter.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah!');
    }
}

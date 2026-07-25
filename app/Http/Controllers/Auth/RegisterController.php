<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'=> ['required', 'confirmed', Password::min(8)],
            'company' => ['nullable', 'string', 'max:255'],
            'terms'   => ['required', 'accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'terms.required' => 'Anda harus menyetujui Syarat & Ketentuan.',
            'terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan.',
        ]);

        // Get default user role (not admin)
        $userRole = \App\Models\Role::where('role_name', 'User')->first();
        
        if (!$userRole) {
            return back()->withErrors(['error' => 'User role not found. Please contact administrator.']);
        }

        // Create user — company_name holds the company, position is reserved for job title
        $user = User::create([
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'role_id'      => $userRole->id,
            'company_name' => $validated['company'] ?? null,
            'status'       => 'active',
        ]);

        \App\Services\ActivityLogService::register($user);

        // Redirect to login with success message
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
}

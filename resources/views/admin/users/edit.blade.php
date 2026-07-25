@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-white">Edit User</h1>
        <p class="text-sm text-slate-400 mt-1">Update data pengguna: {{ $user->name }}</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.users.show', $user) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            Lihat Detail
        </a>
        <a href="{{ route('admin.users.index') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>
</div>

<div class="bg-slate-900 rounded-xl border border-slate-800 p-8">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-slate-300 mb-2">
                    Nama Lengkap <span class="text-red-400">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-2">
                    Email <span class="text-red-400">*</span>
                </label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">
                    Password Baru
                </label>
                <input type="password" name="password" id="password"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror">
                <p class="text-slate-400 text-xs mt-1">Kosongkan jika tidak ingin mengubah password</p>
                @error('password')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Role -->
            <div>
                <label for="role_id" class="block text-sm font-medium text-slate-300 mb-2">
                    Role <span class="text-red-400">*</span>
                </label>
                <select name="role_id" id="role_id" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('role_id') border-red-500 @enderror">
                    <option value="">Pilih Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Company Name -->
            <div>
                <label for="company_name" class="block text-sm font-medium text-slate-300 mb-2">
                    Nama Perusahaan
                </label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $user->company_name) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('company_name') border-red-500 @enderror">
                @error('company_name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-300 mb-2">
                    Nomor Telepon
                </label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Profile Photo -->
            @if($user->profile_photo)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-300 mb-2">Foto Profil Saat Ini</label>
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" 
                         alt="Current Profile Photo" 
                         class="w-16 h-16 rounded-full object-cover border-2 border-slate-700">
                    <div class="text-sm text-slate-400">
                        <p>Foto profil saat ini</p>
                        <p class="text-xs">Upload foto baru untuk mengganti</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Profile Photo -->
            <div class="md:col-span-2">
                <label for="profile_photo" class="block text-sm font-medium text-slate-300 mb-2">
                    {{ $user->profile_photo ? 'Foto Profil Baru' : 'Foto Profil' }}
                </label>
                <input type="file" name="profile_photo" id="profile_photo" accept="image/*"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-600 file:text-white hover:file:bg-blue-700 @error('profile_photo') border-red-500 @enderror">
                <p class="text-slate-400 text-sm mt-1">Maksimal 2MB, format: JPG, PNG, GIF</p>
                @error('profile_photo')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Active Status -->
        <div class="flex items-center">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $user->status === 'active' ? 1 : 0) ? 'checked' : '' }}
                   class="w-4 h-4 text-blue-600 bg-slate-800 border-slate-700 rounded focus:ring-blue-500 focus:ring-2">
            <label for="is_active" class="ml-2 text-sm text-slate-300">
                User aktif (dapat login)
            </label>
        </div>

        <!-- User Info -->
        <div class="bg-slate-800 rounded-lg p-4 space-y-2">
            <h3 class="text-sm font-medium text-slate-300">Informasi User</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-400">
                <div>
                    <span class="font-medium">Bergabung:</span> 
                    {{ $user->created_at->format('d M Y H:i') }}
                </div>
                <div>
                    <span class="font-medium">Terakhir Update:</span> 
                    {{ $user->updated_at->format('d M Y H:i') }}
                </div>
                <div>
                    <span class="font-medium">User ID:</span> 
                    #{{ $user->id }}
                </div>
                @if($user->last_login_at)
                <div>
                    <span class="font-medium">Login Terakhir:</span> 
                    {{ $user->last_login_at->format('d M Y H:i') }}
                </div>
                @endif
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-3 pt-6 border-t border-slate-700">
            <button type="submit" 
                    class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Update User
            </button>
            <a href="{{ route('admin.users.show', $user) }}" 
               class="inline-flex items-center gap-2 px-6 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Lihat Detail
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center gap-2 px-6 py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm font-medium rounded-lg transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
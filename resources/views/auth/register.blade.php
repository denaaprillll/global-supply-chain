<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Global Supply Chain Risk Intelligence</title>
    
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <!-- Flower Decorations -->
    <img src="{{ asset('assets/bunga1.png') }}" alt="" class="flower-decoration flower-left">
    <img src="{{ asset('assets/bunga2.png') }}" alt="" class="flower-decoration flower-right">
    
    <!-- Login Container -->
    <div class="login-container">
        <div class="login-card">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo-container">
                    <img src="{{ asset('assets/logorisk.png') }}" alt="Logo" class="logo-img">
                    <div class="logo-text">
                        Daisy<span>Risk</span>
                    </div>
                </div>
                <p class="logo-subtitle">Global Supply Chain Risk Intelligence Platform</p>
            </div>
            
            <!-- Illustration -->
            <div class="illustration">
                <img src="{{ asset('assets/bunga3.png') }}" alt="Welcome Illustration">
            </div>
            
            <!-- Welcome Text -->
            <h1 class="welcome-title">Buat Akun Baru</h1>
            <p class="welcome-subtitle">Daftar untuk mulai memantau risiko rantai pasok global</p>
            
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Oops!</strong> 
                    <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Name Fields Row -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-input" 
                                placeholder="Masukkan nama lengkap"
                                value="{{ old('name') }}"
                                required 
                                autofocus
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="company" class="form-label">Nama Perusahaan</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <input 
                                type="text" 
                                id="company" 
                                name="company" 
                                class="form-input" 
                                placeholder="Masukkan nama perusahaan"
                                value="{{ old('company') }}"
                            >
                        </div>
                    </div>
                </div>
                
                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            placeholder="Masukkan email anda"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                </div>
                
                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input" 
                            placeholder="Buat password Anda"
                            required
                        >
                    </div>
                </div>
                
                <!-- Confirm Password Field -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-input" 
                            placeholder="Konfirmasi password Anda"
                            required
                        >
                    </div>
                </div>
                
                <!-- Terms Checkbox -->
                <div class="form-group" style="margin-top: 16px;">
                    <label class="checkbox-container">
                        <input type="checkbox" name="terms" required>
                        <span class="checkbox-text">
                            Saya setuju dengan <a href="#" class="link-yellow">Syarat & Ketentuan</a> dan <a href="#" class="link-yellow">Kebijakan Privasi</a>
                        </span>
                    </label>
                </div>
                
                <!-- Register Button -->
                <button type="submit" class="btn-login" style="margin-top: 24px;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Daftar Sekarang
                </button>
            </form>
            
            <!-- Login Link -->
            <div class="register-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>
        </div>
    </div>
</body>
</html>

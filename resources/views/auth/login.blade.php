<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Global Supply Chain Risk Intelligence</title>
    
    @vite(['resources/css/login.css', 'resources/js/login.js'])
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
            <h1 class="welcome-title">Welcome</h1>
            <p class="welcome-subtitle">Masuk untuk melanjutkan ke dashboard DaisyRisk</p>
            
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Oops!</strong> {{ $errors->first() }}
                </div>
            @endif
            
            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif
            
            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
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
                            placeholder="Masukkan email Anda"
                            value="{{ old('email') }}"
                            required 
                            autofocus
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
                            placeholder="Masukkan password Anda"
                            required
                        >
                        <svg class="toggle-password" id="togglePassword" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Forgot Password Link -->
                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </div>
                
                <!-- Login Button -->
                <button type="submit" class="btn-login">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk
                </button>
            </form>
            
            <!-- Register Link -->
            <div class="register-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>

@extends('layouts.auth')

@section('title', 'Login - PT Lematang Coal Lestari')

@section('content')
<div class="auth-container">
    <!-- Animated Header Section -->
    <div class="coal-pattern bg-gradient-to-r from-blue-700 to-blue-900 p-8 text-center relative overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-20 h-20 bg-white rounded-full animate-pulse"></div>
            <div class="absolute bottom-5 right-5 w-16 h-16 bg-white rounded-full animate-ping"></div>
            <div class="absolute top-1/3 right-1/4 w-12 h-12 bg-white rounded-full animate-bounce"></div>
        </div>
        
        <div class="relative z-10">
            <div class="flex items-center justify-center mb-6">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-2xl transform hover:scale-110 transition-transform duration-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-800 rounded-full flex items-center justify-center">
                         <img src="{{asset('images/logo.jpeg')}}" alt="Logo" class="w-22 h-16 mx-auto  rounded-full shadow-lg">
                    </div>
                </div>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">TechTive</h1>
            <p class="text-blue-200 text-lg">Sistem Manajemen Terintegrasi</p>
            <div class="mt-4 flex justify-center">
                <div class="w-16 h-1 bg-blue-400 rounded-full"></div>
            </div>
        </div>
    </div>
    
    <!-- Login Form Section -->
    <div class="p-8 relative">
        <!-- Decorative elements -->
        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
            <div class="w-6 h-6 bg-white rotate-45"></div>
        </div>
        
        @if(session('status'))
            <div class="success-message mb-6 p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl border-l-4 border-green-500 shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-green-700 font-medium">{{ session('status') }}</p>
                    </div>
                </div>
            </div>
        @endif
        
        @if($errors->any())
            <div class="error-message mb-6 p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border-l-4 border-red-500 shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-red-700 font-medium">{{ $errors->first() }}</p>
                    </div>
                </div>
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}" class="space-y-6" id="loginForm">
            @csrf
            
            <!-- Email Input -->
            <div class="input-group transform hover:scale-[1.02] transition-transform duration-200">
                <i class="fas fa-envelope text-blue-500"></i>
                <input 
                    type="email" 
                    name="email" 
                    placeholder=" "
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    autofocus
                    class="peer"
                    oninput="validateEmail(this)"
                >
                <label class="floating-label">Email Perusahaan</label>
                <div class="validation-icon hidden absolute right-3 top-1/2 transform -translate-y-1/2">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
            </div>
            
            <!-- Password Input -->
            <div class="input-group transform hover:scale-[1.02] transition-transform duration-200">
                <i class="fas fa-lock text-blue-500"></i>
                <input 
                    type="password" 
                    name="password" 
                    placeholder=" "
                    required
                    autocomplete="current-password"
                    id="password"
                    class="peer"
                    oninput="validatePassword(this)"
                >
                <label class="floating-label">Kata Sandi</label>
                <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-500 focus:outline-none" onclick="togglePassword()">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>
            
            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mb-4">
                <label class="flex items-center group cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" name="remember" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </div>
                    <span class="ml-3 text-sm text-gray-600 group-hover:text-blue-600 transition-colors">Ingat saya</span>
                </label>
                
               
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn-auth group relative overflow-hidden" id="loginButton">
                <span class="relative z-10 flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-3 group-hover:animate-bounce"></i>
                    Akses Sistem
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-blue-800 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </button>
        </form>
        
        <!-- Security Badge -->
        <div class="mt-8 p-4 bg-gray-50 rounded-xl border border-gray-200">
            <div class="flex items-center justify-center space-x-2 text-gray-600">
                <i class="fas fa-shield-alt text-green-500"></i>
                <span class="text-sm">Sistem terjamin keamanannya dengan enkripsi SSL</span>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-sm text-gray-500">
                © 2025 TechTive
                <span class="block mt-1">All rights reserved.</span>
            </p>
            <div class="mt-2 flex justify-center space-x-4">
                <a href="#" class="text-gray-400 hover:text-blue-500 transition-colors">
                    <i class="fab fa-linkedin text-lg"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-blue-500 transition-colors">
                    <i class="fab fa-instagram text-lg"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-blue-500 transition-colors">
                    <i class="fab fa-facebook text-lg"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .auth-container {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow: 
            0 25px 50px -12px rgba(0, 0, 0, 0.25),
            inset 0 1px 0 0 rgba(255, 255, 255, 0.1);
        overflow: hidden;
        width: 100%;
        max-width: 440px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .auth-container:hover {
        transform: translateY(-8px) scale(1.01);
        box-shadow: 
            0 35px 60px -12px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 0 rgba(255, 255, 255, 0.1);
    }
    
    .input-group {
        position: relative;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }
    
    .input-group input {
        width: 100%;
        padding: 16px 20px 16px 50px;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .input-group input:focus {
        border-color: #3b82f6;
        box-shadow: 
            0 0 0 4px rgba(59, 130, 246, 0.1),
            0 4px 12px rgba(0, 0, 0, 0.05);
        outline: none;
    }
    
    .input-group input:valid ~ .floating-label,
    .input-group input:focus ~ .floating-label {
        top: -12px;
        left: 20px;
        font-size: 12px;
        background: linear-gradient(to bottom, white 50%, transparent 50%);
        padding: 0 8px;
        color: #3b82f6;
        font-weight: 600;
    }
    
    .btn-auth {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        color: white;
        padding: 18px;
        border: none;
        border-radius: 14px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(30, 64, 175, 0.3);
    }
    
    .btn-auth:hover {
        transform: translateY(-3px);
        box-shadow: 
            0 12px 25px -5px rgba(30, 64, 175, 0.5),
            0 4px 6px rgba(30, 64, 175, 0.3);
    }
    
    .btn-auth:active {
        transform: translateY(0);
    }
    
    .particle {
        position: absolute;
        background: rgba(255, 255, 255, 0.4);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { 
            transform: translateY(0) rotate(0deg) scale(1); 
            opacity: 0.7;
        }
        50% { 
            transform: translateY(-25px) rotate(180deg) scale(1.2); 
            opacity: 1;
        }
    }
    
    /* Custom animations */
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 5px rgba(59, 130, 246, 0.5); }
        50% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.8); }
    }
    
    .animate-pulse-glow {
        animation: pulse-glow 2s infinite;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced animations
        const authContainer = document.querySelector('.auth-container');
        authContainer.style.opacity = '0';
        authContainer.style.transform = 'translateY(30px) scale(0.95)';
        
        setTimeout(() => {
            authContainer.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
            authContainer.style.opacity = '1';
            authContainer.style.transform = 'translateY(0) scale(1)';
        }, 100);
        
        // Add interactive effects to inputs
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.zIndex = '10';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
                this.parentElement.style.zIndex = '1';
            });
        });
        
        // Form submission animation
        const form = document.getElementById('loginForm');
        form.addEventListener('submit', function(e) {
            const button = document.getElementById('loginButton');
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
            button.disabled = true;
        });
    });
    
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
    
    function validateEmail(input) {
        const email = input.value;
        const validationIcon = input.parentElement.querySelector('.validation-icon');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (emailRegex.test(email)) {
            validationIcon.classList.remove('hidden');
            input.style.borderColor = '#10b981';
        } else {
            validationIcon.classList.add('hidden');
            input.style.borderColor = '#e2e8f0';
        }
    }
    
    function validatePassword(input) {
        if (input.value.length >= 6) {
            input.style.borderColor = '#10b981';
        } else {
            input.style.borderColor = '#e2e8f0';
        }
    }
</script>
@endpush
@endsection
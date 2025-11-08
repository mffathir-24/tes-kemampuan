<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TechTive')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #0f172a;
            --accent: #f59e0b;
            --gray-800: #1f2937;
        }
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
        }
        
        .coal-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23000000' fill-opacity='0.05'%3E%3Cpath d='M30 30L45 15v30L30 30zM30 30L15 45h30L30 30z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .nav-active {
            color: var(--primary);
            font-weight: 600;
        }
        
        .section-padding {
            padding: 5rem 0;
        }
        
        .hero-height {
            min-height: 100vh;
            padding-top: 5rem;
        }
        .nav-scroll {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .chatbot-msg-user {
            background-color: var(--primary);
            color: white;
            border-radius: 18px 18px 4px 18px;
            margin-left: 2rem;
        }
        
        .chatbot-msg-bot {
            background-color: #e2e8f0;
            color: var(--dark);
            border-radius: 18px 18px 18px 4px;
            margin-right: 2rem;
        }
        
        /* Animations */
        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeIn 0.8s ease forwards;
        }
        
        .animate-bounce {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
        }

        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .nav-link {
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link.active::after {
            width: 100%;
        }

        .logo-text {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
        
        .typing-indicator {
            display: inline-block;
            position: relative;
            width: 60px;
            height: 18px;
        }
        
        .typing-indicator span {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #94a3b8;
            animation: typing 1.4s infinite ease-in-out;
        }
        
        .typing-indicator span:nth-child(1) {
            left: 0;
            animation-delay: 0s;
        }
        
        .typing-indicator span:nth-child(2) {
            left: 15px;
            animation-delay: 0.2s;
        }
        
        .typing-indicator span:nth-child(3) {
            left: 30px;
            animation-delay: 0.4s;
        }
        
        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }

        /* Map Styles */
        #map { 
            height: 500px; 
            width: 100%; 
            border-radius: 10px; 
            z-index: 1;
        }
        .leaflet-popup-content { 
            font-size: 14px; 
        }
        .info-box { 
            background: #fff; 
            padding: 10px; 
            border-radius: 8px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.2); 
        }
        .chat-message { 
            margin-bottom: 10px; 
            padding: 8px 12px; 
            border-radius: 8px; 
        }
        .bot-message { 
            background: #e3f2fd; 
            border-left: 4px solid #2196f3; 
        }
        .user-message { 
            background: #f3e5f5; 
            border-left: 4px solid #9c27b0; 
        }
        .custom-typing-indicator { 
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .footer-gradient {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--gray-800) 100%);
        }
        .social-icon {
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        .footer-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .footer-link::before {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: -2px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }
        
        .footer-link:hover::before {
            width: 100%;
        }
        
        .contact-item {
            transition: all 0.3s ease;
        }
        
        .contact-item:hover {
            transform: translateX(5px);
        }
        
        .newsletter-input {
            transition: all 0.3s ease;
        }
        
        .newsletter-input:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }
        
        .subscribe-btn {
            transition: all 0.3s ease;
        }
        
        .subscribe-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }
        
        .back-to-top {
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        .footer-divider {
            background: linear-gradient(90deg, transparent 0%, rgba(59, 130, 246, 0.5) 50%, transparent 100%);
        }
        
        .logo-text {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .map-placeholder {
            background: linear-gradient(135deg, rgba(30, 64, 175, 0.2) 0%, rgba(30, 58, 138, 0.2) 100%);
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body class="bg-gray-50">
    <body class="bg-gray-50">
    <nav id="navbar" class="bg-white/90 backdrop-blur-md shadow-sm fixed w-full z-50 transition-all duration-300 py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <div class="w-12 h-12 rounded-full bg-white p-1 shadow-md flex items-center justify-center mr-3">
                            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo PT Lematang Coal Lestari" class="w-10 h-10 rounded-full object-contain">
                        </div>
                        <h1 class="text-xl font-bold logo-text hidden sm:block">TechTive</h1>
                    </div>
                </div>
                
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-1">
                        <a href="#home" class="nav-link text-gray-700 hover:text-blue-600 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200 active">Beranda</a>
                        <a href="#about" class="nav-link text-gray-700 hover:text-blue-600 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">Tentang</a>
                        <a href="#products" class="nav-link text-gray-700 hover:text-blue-600 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">Produk</a>
                        <a href="#gallery" class="nav-link text-gray-700 hover:text-blue-600 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">Galeri</a>
                        <a href="#news" class="nav-link text-gray-700 hover:text-blue-600 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">Berita</a>
                        <a href="#contact" class="nav-link text-gray-700 hover:text-blue-600 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">Kontak</a>


                        @auth
                            <div class="relative ml-3">
                                <div>
                                    <button type="button" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 hover:bg-gray-100 pl-1 pr-3 py-1" id="user-menu-button">
                                        <div class="w-9 h-9 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                        <span class="ml-2 text-gray-700 text-sm font-medium">{{ Auth::user()->name }}</span>
                                        <svg class="ml-1 h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-lg shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none hidden transition-all duration-200 transform opacity-0 scale-95" role="menu" id="user-menu">
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150" role="menuitem">
                                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Dashboard
                                    </a>
                                    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150" role="menuitem">
                                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                            </svg>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="/login" class="ml-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-4 py-2 rounded-md text-sm font-medium shadow-md hover:shadow-lg transition-all duration-200">Login</a>
                        @endauth
                    </div>
                </div>
                

                <script>
                        const userMenuButton = document.getElementById('user-menu-button');
                        const userMenu = document.getElementById('user-menu');

                        if (userMenuButton && userMenu) {
                            userMenuButton.addEventListener('click', function(e) {
                                e.stopPropagation();
                                userMenu.classList.toggle('hidden');
                                userMenu.classList.toggle('opacity-0');
                                userMenu.classList.toggle('scale-95');
                                
                                if (!userMenu.classList.contains('hidden')) {
                                    setTimeout(() => {
                                        userMenu.classList.remove('opacity-0');
                                        userMenu.classList.remove('scale-95');
                                    }, 20);
                                }
                            });
                            
                            document.addEventListener('click', function(event) {
                                if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
                                    userMenu.classList.add('hidden');
                                    userMenu.classList.add('opacity-0');
                                    userMenu.classList.add('scale-95');
                                }
                            });
                        }
                </script>
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-blue-600 p-2 rounded-md transition-colors duration-200 bg-gray-100 hover:bg-gray-200">
                        <svg class="h-6 w-6 fill-current" viewBox="0 0 24 24">
                            <path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
                <div id="mobile-menu" class="hidden md:hidden bg-white shadow-xl rounded-b-lg">
            <div class="px-2 pt-2 pb-4 space-y-1 sm:px-3 border-t">
                <a href="#home" class="nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Beranda
                </a>
                <a href="#about" class="nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tentang
                </a>
                <a href="#products" class="nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Produk
                </a>
                <a href="#gallery" class="nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Galeri
                </a>
                <a href="#news" class="nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    Berita
                </a>
                <a href="#contact" class="nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    Kontak
                </a>
                
                @auth
                    <div class="pt-2 border-t">
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors duration-200 font-medium flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="/login" class="block px-4 py-3 mt-2 bg-blue-600 text-white rounded-md font-medium text-center shadow-md hover:bg-blue-700 transition-colors duration-200">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <section id="home" class="hero-height gradient-bg text-white relative overflow-hidden">
        <div class="coal-pattern absolute inset-0 opacity-10"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-blue-900/30 to-gray-900/80"></div>
        
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-600 rounded-full mix-blend-soft-light opacity-20 animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-800 rounded-full mix-blend-soft-light opacity-20 animate-pulse delay-1000"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex items-center h-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center w-full">
                <div class="animate-fade-in text-center lg:text-left">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-medium mb-6">
                        <span class="w-2 h-2 bg-blue-400 rounded-full mr-2 animate-pulse"></span>
                        Pengembang Terpercaya
                    </div>
                    
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">Tech<span class="text-blue-300">Tive</span></h1>
                    <p class="text-xl mb-8 opacity-90 max-w-2xl">Menyediakan Pengembangan web berkualitas tinggi dengan komitmen terhadap praktik berkelanjutan.</p>
                    
                    <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                        <a href="#about" class="bg-white text-blue-700 px-8 py-4 rounded-lg font-semibold shadow-lg hover:bg-blue-50 transition-all duration-300 transform hover:-translate-y-1 flex items-center">
                            Tentang Kami
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="#contact" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-blue-700 transition-all duration-300 transform hover:-translate-y-1 flex items-center">
                            Kontak Kami
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <div class="mt-12 flex flex-wrap gap-6 justify-center lg:justify-start">
                        <div class="flex items-center">
                            <div class="text-3xl font-bold text-blue-300">0+</div>
                            <div class="ml-3 text-sm text-blue-100">Klien<br>Terpercaya</div>
                        </div>
                        <div class="flex items-center">
                            <div class="text-3xl font-bold text-blue-300">10+</div>
                            <div class="ml-3 text-sm text-blue-100">-<br>Produksi</div>
                        </div>
                        <div class="flex items-center">
                            <div class="text-3xl font-bold text-blue-300">2+</div>
                            <div class="ml-3 text-sm text-blue-100">Tahun<br>Pengalaman Proyek</div>
                        </div>
                    </div>
                </div>
                
                <div class="animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="bg-white/10 backdrop-blur-sm p-8 rounded-2xl border border-white/20 shadow-2xl feature-card">
                        <h3 class="text-2xl font-semibold mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Keunggulan Kami
                        </h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                                    <svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium">Kualitas Terjamin</h4>
                                    <p class="text-sm opacity-80 mt-1">untuk efisiensi kinerja</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                                    <svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium">Praktik Ramah</h4>
                                    <p class="text-sm opacity-80 mt-1">Penggunaan dijelaskan</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0 mr-3 mt-1">
                                    <svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium">Layanan Profesional</h4>
                                    <p class="text-sm opacity-80 mt-1">Tim ahli siap memberikan solusi terbaik dengan respons cepat</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="absolute bottom-0 left-0 right-0 flex justify-center pb-8">
            <a href="#about" class="animate-bounce inline-flex items-center p-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 hover:bg-white/20 transition-colors duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </a>
        </div>
    </section>

    @yield('content')

    <div id="chatbot-container" class="fixed bottom-4 right-4 z-40">
        <button id="chatbot-toggle" class="bg-green-600 hover:bg-green-700 text-white rounded-full p-4 shadow-lg transition-all duration-300 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-4l-4 4z"></path>
            </svg>
            <span class="absolute -top-1 -right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-green-500"></span>
            </span>
        </button>
        
        <div id="chatbot-window" class="hidden absolute bottom-16 right-0 w-80 h-96 bg-white rounded-lg shadow-xl border border-gray-200 flex flex-col">
            <div class="bg-gradient-to-r from-green-600 to-green-800 text-white p-4 rounded-t-lg flex justify-between items-center">
                <div>
                    <h3 class="font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        AI Assistant
                    </h3>
                    <p class="text-xs opacity-90">Tanya tentang kami</p>
                </div>
                <button id="chatbot-close" class="text-white hover:text-green-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="bg-green-50 p-3 border-b">
                <div class="grid grid-cols-2 gap-2">
                    <button onclick="quickAction('produk')" class="bg-white text-green-700 text-xs p-2 rounded border border-green-200 hover:bg-green-100 transition-colors">
                        📦 Info Produk
                    </button>
                    <button onclick="quickAction('kontak')" class="bg-white text-green-700 text-xs p-2 rounded border border-green-200 hover:bg-green-100 transition-colors">
                        📞 Kontak Kami
                    </button>
                    <button onclick="quickAction('lokasi')" class="bg-white text-green-700 text-xs p-2 rounded border border-green-200 hover:bg-green-100 transition-colors">
                        🗺️ Lokasi Kantor
                    </button>
                    <button onclick="quickAction('karir')" class="bg-white text-green-700 text-xs p-2 rounded border border-green-200 hover:bg-green-100 transition-colors">
                        💼 Karir & Lowongan
                    </button>
                </div>
            </div>
            
            <div id="chat-messages" class="flex-1 p-4 overflow-y-auto bg-white flex flex-col space-y-3">
                <div class="flex">
                    <div class="bg-green-100 text-green-800 p-3 rounded-lg rounded-bl-none max-w-xs">
                        <p class="text-sm">Halo! Saya AI Assistant TechTive. Saya siap membantu Anda dengan informasi tentang Kami, produk, dan layanan kami. Ada yang bisa saya bantu?</p>
                    </div>
                </div>
            </div>
            
            <div class="p-3 border-t bg-gray-50">
                <div class="flex gap-2">
                    <input type="text" id="chat-input" placeholder="Tanya tentang kami..." class="flex-1 px-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <button id="send-message" class="bg-green-600 hover:bg-green-700 text-white p-2 rounded-full transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const chatbotToggle = document.getElementById('chatbot-toggle');
        const chatbotClose = document.getElementById('chatbot-close');
        const chatbotWindow = document.getElementById('chatbot-window');
        const chatInput = document.getElementById('chat-input');
        const sendButton = document.getElementById('send-message');
        const chatMessages = document.getElementById('chat-messages');

        chatbotToggle.addEventListener('click', function() {
            chatbotWindow.classList.toggle('hidden');
            chatInput.focus();
        });

        chatbotClose.addEventListener('click', function() {
            chatbotWindow.classList.add('hidden');
        });

        function sendMessage() {
            const message = chatInput.value.trim();
            if (!message) return;

            addMessageToChat(message, 'user');
            chatInput.value = '';

            const typingDiv = addTypingIndicator();

            const localResponse = processCompanyQueryLocal(message);
            
            if (localResponse.found) {
                setTimeout(() => {
                    typingDiv.remove();
                    addMessageToChat(localResponse.message, 'bot');
                }, 1500);
            } else {
                fetch('/chatbot', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message })
                })
                .then(res => res.json())
                .then(data => {
                    typingDiv.remove();
                    addMessageToChat(data.reply, 'bot');
                })
                .catch(err => {
                    typingDiv.remove();
                    addMessageToChat("Maaf, saya tidak memahami pertanyaan Anda. Silakan coba tanyakan tentang informasi kami, produk, atau layanan kami.", 'bot');
                    console.error("Fetch error:", err);
                });
            }
        }

        function processCompanyQueryLocal(query) {
            const lowerQuery = query.toLowerCase();
            
            if (lowerQuery.includes('produk') || lowerQuery.includes('batu bara') || lowerQuery.includes('kualitas') || lowerQuery.includes('jenis') || lowerQuery.includes('kalori')) {
                return {
                    found: true,
                    message: `🛢️ <strong>Informasi Layanan IT:</strong>
                            Kami menyediakan berbagai jenis solusi IT berkualitas tinggi:
                            • <strong>Layanan Cloud Computing</strong> (Scalable & High-Availability)
                            • <strong>Layanan Jaringan & Keamanan</strong> (Managed Security & Infrastructure)
                            • <strong>Layanan Pengembangan Perangkat Lunak</strong> (Custom Application Development)
                            Semua layanan kami melalui proses quality assurance ketat untuk memastikan kualitas dan keandalan terbaik.`
                };
            }
            else if (lowerQuery.includes('kontak') || lowerQuery.includes('hubungi') || lowerQuery.includes('customer service') || lowerQuery.includes('telepon') || lowerQuery.includes('email') || lowerQuery.includes('whatsapp')) {
                return {
                    found: true,
                    message: `📞 <strong>Informasi Kontak:</strong><br><br>
                    Anda dapat menghubungi kami melalui:<br>
                    • <strong>Telepon:</strong> +62-711-XXXXXX<br>
                    • <strong>Email:</strong> fathirfarhansyah24@gmail.com<br>
                    • <strong>WhatsApp:</strong> +62-858-0973-5614<br>
                    • <strong>Alamat:</strong> Palembang, Sumatera Selatan<br><br>
                    Jam operasional: Senin - Jumat, 08:00 - 17:00 WIB`
                };
            }
            // Informasi lokasi
            else if (lowerQuery.includes('lokasi') || lowerQuery.includes('alamat') || lowerQuery.includes('kantor') || lowerQuery.includes('map')) {
                return {
                    found: true,
                    message: `🏢 <strong>Lokasi Kantor Pusat:</strong><br><br>
                    <strong>TechTive</strong><br>
                    Jl. Matamerah D6<br>
                    Palembang, Sumatera Selatan<br>
                    Indonesia 30119<br><br>
                    📍 <a href="#location" onclick="document.getElementById('chatbot-window').classList.add('hidden');" class="text-green-700 underline">Lihat di peta</a>`
                };
            }
            // Informasi karir
            else if (lowerQuery.includes('karir') || lowerQuery.includes('lowongan') || lowerQuery.includes('kerja') || lowerQuery.includes('rekrutmen') || lowerQuery.includes('hrd') || lowerQuery.includes('cv')) {
                return {
                    found: true,
                    message: `💼 <strong>Tidak ada:</strong><br><br>`
                };
            }
            else if (lowerQuery.includes('tentang') || lowerQuery.includes('perusahaan') || lowerQuery.includes('visi') || lowerQuery.includes('misi') || lowerQuery.includes('sejarah')) {
                return {
                    found: true,
                    message: `🏭 <strong>Tentang Perusahaan:</strong>
                                <strong>TechTive</strong> adalah perusahaan teknologi informasi yang berkomitmen pada pengembangan solusi digital inovatif dan berkelanjutan.
                                <strong>Visi:</strong> Menjadi penyedia solusi teknologi terdepan yang berkelanjutan di Indonesia.
                                <strong>Misi:</strong> Memberikan nilai terbaik bagi stakeholder dengan inovasi dan layanan teknologi terkini.`
                };
            }
            else if (lowerQuery.includes('jam') || lowerQuery.includes('operasional') || lowerQuery.includes('buka') || lowerQuery.includes('waktu') || lowerQuery.includes('senin') || lowerQuery.includes('jumat')) {
                return {
                    found: true,
                    message: `⏰ <strong>Jam Operasional:</strong><br><br>
                    <strong>Kantor Administrasi:</strong><br>
                    Senin - Jumat: 08:00 - 17:00 WIB<br>
                    Sabtu: 08:00 - 12:00 WIB<br>
                    Minggu: Libur<br><br>
                    <strong>Operasional:</strong><br>
                    24/7 (Shift-based)`
                };
            }
            else if (lowerQuery.includes('halo') || lowerQuery.includes('hai') || lowerQuery.includes('hello') || lowerQuery.includes('hi ') || lowerQuery === 'hi') {
                return {
                    found: true,
                    message: `👋 Halo! Senang bisa membantu Anda. Ada yang bisa saya bantu terkait TechTive?`
                };
            }
            else if (lowerQuery.includes('apa kabar') || lowerQuery.includes('how are you') || lowerQuery.includes('bagaimana kabar')) {
                return {
                    found: true,
                    message: `😊 Saya baik-baik saja, terima kasih! Siap membantu Anda dengan informasi tentang kami. Ada yang bisa saya bantu?`
                };
            }
            else if (lowerQuery.includes('terima kasih') || lowerQuery.includes('thanks') || lowerQuery.includes('thank you')) {
                return {
                    found: true,
                    message: `👍 Sama-sama! Senang bisa membantu. Jika ada pertanyaan lain tentang TechTive, jangan ragu untuk bertanya.`
                };
            }

            return { found: false, message: '' };
        }

        function quickAction(action) {
            const actions = {
                'produk': 'Bisa beri tahu saya tentang layanan IT yang ditawarkan?',
                'kontak': 'Bagaimana cara menghubungi customer service?',
                'lokasi': 'Dimana alamat kami?',
                'karir': 'Apakah ada lowongan kerja yang tersedia?'
            };
            
            chatInput.value = actions[action];
            sendMessage();
        }

        function addMessageToChat(message, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'flex';
            
            if (sender === 'user') {
                messageDiv.classList.add('justify-end');
                messageDiv.innerHTML = `
                    <div class="bg-blue-100 text-blue-800 p-3 rounded-lg rounded-br-none max-w-xs">
                        <p class="text-sm">${message}</p>
                    </div>
                `;
            } else {
                messageDiv.classList.add('justify-start');
                messageDiv.innerHTML = `
                    <div class="bg-green-100 text-green-800 p-3 rounded-lg rounded-bl-none max-w-xs">
                        <p class="text-sm">${message}</p>
                    </div>
                `;
            }

            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            return messageDiv;
        }
        
        function addTypingIndicator() {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'flex justify-start';
            messageDiv.innerHTML = `
                <div class="bg-green-100 p-3 rounded-lg rounded-bl-none">
                    <div class="flex space-x-1">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                </div>
            `;

            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            return messageDiv;
        }

        sendButton.addEventListener('click', sendMessage);
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        const originalAddMessage = addMessageToChat;
        addMessageToChat = function(message, sender) {
            const result = originalAddMessage(message, sender);
            scrollToBottom();
            return result;
        };
    </script>

    <footer class="footer-gradient text-white relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-transparent"></div>
            <div class="absolute -top-20 -left-20 w-40 h-40 bg-blue-600 rounded-full opacity-10"></div>
            <div class="absolute -bottom-20 -right-20 w-40 h-40 bg-blue-800 rounded-full opacity-10"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                    <div>
                        <div class="flex items-center mb-6">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 p-2 shadow-lg mr-4 flex items-center justify-center">
                                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo PT Lematang Coal Lestari" class="w-10 h-10 rounded-lg object-contain">
                            </div>
                            <h2 class="text-2xl font-bold logo-text">TechTive</h2>
                        </div>
                        
                        <p class="text-gray-300 mb-8 max-w-xl text-lg leading-relaxed">
                            TechTive terpercaya yang berkomitmen pada praktik penambangan berkelanjutan dan ramah lingkungan untuk masa depan energi yang lebih baik.
                        </p>
                        
                        <div class="mb-8">
                            <h4 class="text-lg font-semibold mb-4 flex items-center">
                                <i class="fas fa-paper-plane mr-2 text-blue-400"></i>
                                Berlangganan Newsletter
                            </h4>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="email" placeholder="Alamat email Anda" class="newsletter-input flex-grow bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500">
                                <button class="subscribe-btn bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 px-6 py-3 rounded-lg font-medium shadow-md">
                                    Berlangganan
                                </button>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Terhubung Dengan Kami</h4>
                            <div class="flex space-x-3">
                                <a href="#" class="social-icon w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center hover:bg-blue-600">
                                    <i class="fab fa-twitter text-lg"></i>
                                </a>
                                <a href="#" class="social-icon w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center hover:bg-blue-600">
                                    <i class="fab fa-facebook-f text-lg"></i>
                                </a>
                                <a href="#" class="social-icon w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center hover:bg-blue-600">
                                    <i class="fab fa-linkedin-in text-lg"></i>
                                </a>
                                <a href="#" class="social-icon w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center hover:bg-blue-600">
                                    <i class="fab fa-instagram text-lg"></i>
                                </a>
                                <a href="#" class="social-icon w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center hover:bg-blue-600">
                                    <i class="fab fa-youtube text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <h4 class="text-lg font-semibold mb-4 pb-2 border-b border-gray-700 flex items-center">
                                <i class="fas fa-link mr-2 text-blue-400"></i>
                                Link Cepat
                            </h4>
                            <div class="space-y-3">
                                <a href="#about" class="footer-link block text-gray-300 hover:text-white py-2">Tentang Kami</a>
                                <a href="#products" class="footer-link block text-gray-300 hover:text-white py-2">Produk & Layanan</a>
                                <a href="#gallery" class="footer-link block text-gray-300 hover:text-white py-2">Galeri</a>
                                <a href="#news" class="footer-link block text-gray-300 hover:text-white py-2">Berita</a>
                                <a href="#careers" class="footer-link block text-gray-300 hover:text-white py-2">Karir</a>
                                <a href="#contact" class="footer-link block text-gray-300 hover:text-white py-2">Kontak</a>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-lg font-semibold mb-4 pb-2 border-b border-gray-700 flex items-center">
                                <i class="fas fa-building mr-2 text-blue-400"></i>
                                Perusahaan
                            </h4>
                            <div class="space-y-3">
                                <a href="#vision" class="footer-link block text-gray-300 hover:text-white py-2">Visi & Misi</a>
                                <a href="#values" class="footer-link block text-gray-300 hover:text-white py-2">Nilai Perusahaan</a>
                                <a href="#management" class="footer-link block text-gray-300 hover:text-white py-2">Manajemen</a>
                                <a href="#csr" class="footer-link block text-gray-300 hover:text-white py-2">Tanggung Jawab Sosial</a>
                                <a href="#sustainability" class="footer-link block text-gray-300 hover:text-white py-2">Keberlanjutan</a>
                                <a href="#certification" class="footer-link block text-gray-300 hover:text-white py-2">Sertifikasi</a>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-lg font-semibold mb-4 pb-2 border-b border-gray-700 flex items-center">
                                <i class="fas fa-map-marker-alt mr-2 text-blue-400"></i>
                                Kontak Kami
                            </h4>
                            <div class="space-y-4">
                                <div class="contact-item flex items-start">
                                    <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                                        <i class="fas fa-map-marker-alt text-blue-200 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-300">Jl. Matamerah D6</p>
                                        <p class="text-gray-300">Palembang, Sumatera Selatan</p>
                                        <p class="text-gray-300">Indonesia, 30119</p>
                                    </div>
                                </div>
                                
                                <div class="contact-item flex items-center">
                                    <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                                        <i class="fas fa-phone-alt text-blue-200 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-300">+62 858 0973 5614</p>
                                        <p class="text-gray-300">+62 858 0973 5614</p>
                                    </div>
                                </div>
                                
                                <div class="contact-item flex items-center">
                                    <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                                        <i class="fas fa-envelope text-blue-200 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-300">fathirfarhanysah24@gmail.com</p>
                                        <p class="text-gray-300">mffathir10@gmail.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    <div class="map-placeholder rounded-xl p-6 flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt text-4xl text-blue-400 mb-4"></i>
                            <h4 class="font-semibold mb-2">Lokasi Kami</h4>
                            <p class="text-gray-300 mb-4">Kunjungi kami di Palembang</p>
                            <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium">
                                <a href="https://maps.app.goo.gl/rcbZ4eyVqLrM4T2M6" target="_blank" rel="noopener noreferrer">
                                Buka di Google Maps
                                </a>
                            </button>
                        </div>
                    </div>
                    
                    <div class="bg-gray-700/50 rounded-xl p-6">
                        <h4 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="fas fa-clock mr-2 text-blue-400"></i>
                            Jam Operasional
                        </h4>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-300">Senin - Jumat</span>
                                <span class="font-medium">08:00 - 17:00 WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-300">Sabtu</span>
                                <span class="font-medium">08:00 - 14:00 WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-300">Minggu & Hari Libur</span>
                                <span class="font-medium">Tutup</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-600">
                            <h4 class="text-lg font-semibold mb-3 flex items-center">
                                <i class="fas fa-certificate mr-2 text-blue-400"></i>
                                Sertifikasi
                            </h4>
                            <div class="flex space-x-3">
                                <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-award text-blue-400"></i>
                                </div>
                                <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-leaf text-blue-400"></i>
                                </div>
                                <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-shield-alt text-blue-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="footer-divider h-px w-full my-8"></div>
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-center md:text-left mb-4 md:mb-0">
                        <p class="text-gray-300">© 2025 <span class="text-white font-medium">TechTive</span>. Seluruh hak cipta dilindungi.</p>
                    </div>
                    
                    <div class="flex items-center space-x-6 text-sm text-gray-300">
                        <a href="#privacy" class="footer-link hover:text-white">Kebijakan Privasi</a>
                        <a href="#terms" class="footer-link hover:text-white">Syarat & Ketentuan</a>
                        <a href="#sitemap" class="footer-link hover:text-white">Peta Situs</a>
                    </div>
                </div>
            </div>

        </footer>
        <script>

            const backToTopButton = document.querySelector('.back-to-top');
            
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('show');
                } else {
                    backToTopButton.classList.remove('show');
                }
            });
            
            backToTopButton.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            

            const newsletterForm = document.querySelector('.newsletter-input');
            const subscribeButton = document.querySelector('.subscribe-btn');
            
            subscribeButton.addEventListener('click', (e) => {
                e.preventDefault();
                
                if (!newsletterForm.value || !newsletterForm.value.includes('@')) {
                    newsletterForm.focus();
                    newsletterForm.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.2)';
                    setTimeout(() => {
                        newsletterForm.style.boxShadow = '';
                    }, 2000);
                } else {

                    newsletterForm.value = '';
                    alert('Terima kasih telah berlangganan newsletter kami!');
                }
            });
        </script>

        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
        
        <script>

            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }


            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const target = document.querySelector(targetId);
                    if (target) {

                        document.querySelectorAll('.nav-link').forEach(navLink => {
                            navLink.classList.remove('nav-active');
                        });
                        this.classList.add('nav-active');
                        

                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        

                        const mobileMenu = document.getElementById('mobile-menu');
                        if (!mobileMenu.classList.contains('hidden')) {
                            mobileMenu.classList.add('hidden');
                        }
                    }
                });
            });


            window.addEventListener('scroll', function() {
                const nav = document.querySelector('nav');
                if (window.scrollY > 50) {
                    nav.classList.add('shadow-lg');
                } else {
                    nav.classList.remove('shadow-lg');
                }
            });



            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');    
            
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.5
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('id');
                        navLinks.forEach(link => {
                            if (link.getAttribute('href') === `#${id}`) {
                                link.classList.add('nav-active');
                            } else {
                                link.classList.remove('nav-active');
                            }
                        });
                    }
                });
            }, observerOptions);
            
            sections.forEach(section => {
                observer.observe(section);
            });


            const companyLocation = [-2.9571085833099975, 104.82282360616465];
            let map;
            let currentMarkers = [];


            function initMap() {
                map = L.map('map').setView(companyLocation, 13);
                

                L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 18
                }).addTo(map);

      
                const companyIcon = L.divIcon({
                    className: 'custom-company-marker',
                    html: `<div style="background: linear-gradient(45deg, #3B82F6, #1E40AF); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 8px rgba(0,0,0,0.3); border: 3px solid white;">
                            <svg width="20" height="20" fill="white" viewBox="0 0 24 24">
                                <path d="M12 2C13.1 2 14 2.9 14 4V8C14 9.1 13.1 10 12 10S10 9.1 10 8V4C10 2.9 10.9 2 12 2M21 11H19L18.5 9.5C18.1 8.4 17 7.6 15.8 7.6H14V8C14 10.2 12.2 12 10 12S6 10.2 6 8V7.6H4.2C3 7.6 1.9 8.4 1.5 9.5L1 11H-1V13H1L1.4 14.5C1.8 15.6 2.9 16.4 4.1 16.4H6V17C6 19.2 7.8 21 10 21S14 19.2 14 17V16.4H15.9C17.1 16.4 18.2 15.6 18.6 14.5L19 13H21V11Z"/>
                            </svg>
                        </div>`,
                    iconSize: [40, 40],
                    iconAnchor: [20, 20]
                });

                const companyMarker = L.marker(companyLocation, { icon: companyIcon }).addTo(map);
                companyMarker.bindPopup(`
                    <div class="p-3">
                        <h3 class="font-bold text-lg mb-2 text-blue-600">🏭 PT Lematang Coal Lestari</h3>
                        <p class="text-gray-600 mb-3">Perusahaan Pertambangan Batu bara</p>
                        <p class="text-sm text-gray-500 mb-3">📍 Palembang, Sumatera Selatan</p>
                        <button onclick="getDirections()" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600 transition">
                            🗺️ Dapatkan Rute
                        </button>
                    </div>
                `);


                L.Control.geocoder({
                    defaultMarkGeocode: false
                }).on('markgeocode', function(e) {
                    L.marker(e.geocode.center).addTo(map)
                        .bindPopup(e.geocode.name)
                        .openPopup();
                    map.setView(e.geocode.center, 16);
                }).addTo(map);
            }


            window.findNearby = function(type) {
                clearMarkers();
                addBotMessage("🔍 Mencari " + getTypeName(type) + " terdekat...");
                
                setTimeout(() => {
                    const places = aiLocationData[type] || [];
                    const sortedPlaces = places.sort((a, b) => {
                        const distA = calculateDistance(companyLocation, a.coords);
                        const distB = calculateDistance(companyLocation, b.coords);
                        return distA - distB;
                    });

                    const topPlaces = sortedPlaces.slice(0, 3);
                    
                    if (topPlaces.length > 0) {
                        topPlaces.forEach((place, index) => {
                            addMarkerWithAI(place, type, index);
                        });
                        
                        generateAIRecommendation(topPlaces, type);
                    } else {
                        addBotMessage("❌ Maaf, tidak ditemukan " + getTypeName(type) + " di database AI.");
                    }
                }, 1500);
            };

            window.showAIRecommendation = function() {
                addBotMessage("🤖 Menganalisis lokasi terbaik di sekitar kantor...");
                
                setTimeout(() => {
                    const currentTime = new Date().getHours();
                    let recommendation = `✨ <strong>Rekomendasi Cerdas AI berdasarkan waktu saat ini (${currentTime}:00):</strong><br><br>`;
                    
                    if (currentTime >= 6 && currentTime < 10) {
                        recommendation += `🌅 <strong>Pagi hari - Sarapan & Kopi:</strong><br>`;
                        recommendation += `☕ Warung Kopi Ulu Palembang - untuk kopi lokal terbaik<br>`;
                        recommendation += `🥐 Bakso Akiaw - sarapan hangat yang mengenyangkan<br><br>`;
                    } else if (currentTime >= 10 && currentTime < 14) {
                        recommendation += `🌞 <strong>Siang hari - Makan Siang Bisnis:</strong><br>`;
                        recommendation += `🍽️ Rumah Makan Kuto Besak - pempek terbaik untuk makan siang<br>`;
                        recommendation += `🏢 Hotel Santika Restaurant - suasana bisnis yang nyaman<br><br>`;
                    } else if (currentTime >= 14 && currentTime < 18) {
                        recommendation += `☀️ <strong>Sore hari - Coffee Break & Networking:</strong><br>`;
                        recommendation += `☕ Cafe di The Excelton - untuk meeting informal<br>`;
                        recommendation += `🍰 Es Kacang Merah 501 - dessert segar khas Palembang<br><br>`;
                    } else {
                        recommendation += `🌙 <strong>Malam hari - Makan Malam & Istirahat:</strong><br>`;
                        recommendation += `🍽️ RM Sederhana - makan malam dengan cita rasa Minang<br>`;
                        recommendation += `🏨 Swiss-Belhotel - untuk menginap yang nyaman<br><br>`;
                    }
                    
                    recommendation += `📊 <em>Rekomendasi ini didasarkan pada algoritma AI yang mempertimbangkan: waktu, jarak, rating pengguna, dan preferensi bisnis lokal.</em>`;
                    
                    addBotMessage(recommendation);
                }, 2000);
            };

            window.getDirections = function() {
                if (navigator.geolocation) {
                    addBotMessage("🗺️ Mendapatkan rute ke kantor PT Lematang Coal Lestari...");
                    
                    navigator.geolocation.getCurrentPosition((position) => {
                        const userLocation = [position.coords.latitude, position.coords.longitude];
                        const distance = calculateDistance(userLocation, companyLocation);
                        const estimatedTime = Math.round(distance * 3);
                        

                        const routeLine = L.polyline([userLocation, companyLocation], {
                            color: '#8B5CF6',
                            weight: 5,
                            opacity: 0.8
                        }).addTo(map);
                        

                        const userMarker = L.marker(userLocation, {
                            icon: L.divIcon({
                                className: 'user-marker',
                                html: `<div style="background: #10B981; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.3); border: 2px solid white;">
                                        📍
                                    </div>`,
                                iconSize: [30, 30],
                                iconAnchor: [15, 15]
                            })
                        }).addTo(map);
                        
                        currentMarkers.push(routeLine, userMarker);
                        

                        map.fitBounds(routeLine.getBounds().pad(0.1));
                        
                        setTimeout(() => {
                            let message = `🎯 <strong>Rute ke PT Lematang Coal Lestari:</strong><br><br>`;
                            message += `📍 Jarak: ${distance.toFixed(1)} km<br>`;
                            message += `⏱️ Estimasi waktu: ${estimatedTime} menit<br>`;
                            message += `🚗 Transportasi direkomendasikan: ${distance < 3 ? 'Ojek/Motor' : 'Mobil/Taksi'}<br><br>`;
                            message += `💡 <em>Tip: Kantor berada di area pusat Palembang dengan akses jalan yang baik.</em>`;
                            
                            addBotMessage(message);
                        }, 1000);
                    });
                }
            };

            document.addEventListener('DOMContentLoaded', function() {
                initMap();
                
                setTimeout(() => {
                    addBotMessage(`🌟 <strong>Selamat datang di Sistem Navigasi AI!</strong><br><br>Saya siap membantu Anda menemukan lokasi terbaik di sekitar PT Lematang Coal Lestari dengan teknologi AI yang canggih. Mulai dengan memilih kategori di atas atau bertanya langsung kepada saya!`);
                }, 1000);
            });


            const aiLocationData = {
                hotel: [
                    { name: "Hotel Santika Palembang", coords: [-2.9883, 104.7565], rating: 4.3, price: "$$", type: "Business Hotel", features: ["WiFi", "Pool", "Restaurant"] },
                    { name: "The Excelton Palembang", coords: [-2.9912, 104.7632], rating: 4.4, price: "$$$", type: "Luxury Hotel", features: ["Spa", "Pool", "Gym"] },
                    { name: "Swiss-Belhotel Palembang", coords: [-2.9598, 104.7456], rating: 4.2, price: "$$", type: "International Hotel", features: ["Business Center", "Restaurant"] },
                    { name: "Aryaduta Palembang", coords: [-2.9734, 104.7523], rating: 4.1, price: "$$$", type: "Heritage Hotel", features: ["River View", "Spa"] },
                    { name: "Hotel Dafam Palembang", coords: [-2.9845, 104.7612], rating: 4.0, price: "$", type: "Budget Hotel", features: ["WiFi", "Restaurant"] }
                ],
                restaurant: [
                    { name: "Rumah Makan Kuto Besak", coords: [-2.9889, 104.7567], rating: 4.5, price: "$$", type: "Palembang Cuisine", specialty: "Pempek & Tekwan" },
                    { name: "RM Sederhana Palembang", coords: [-2.9823, 104.7534], rating: 4.3, price: "$", type: "Minang Cuisine", specialty: "Rendang & Gulai" },
                    { name: "Pempek Candy", coords: [-2.9678, 104.7445], rating: 4.4, price: "$", type: "Local Specialty", specialty: "Pempek Kapal Selam" },
                    { name: "Sate Celup Pak Demang", coords: [-2.9756, 104.7598], rating: 4.2, price: "$", type: "Local Street Food", specialty: "Sate Celup" },
                    { name: "Es Kacang Merah 501", coords: [-2.9812, 104.7589], rating: 4.6, price: "$", type: "Dessert", specialty: "Es Kacang Merah" }
                ],
                hospital: [
                    { name: "RS Charitas Palembang", coords: [-2.9934, 104.7623], rating: 4.2, price: "$$", type: "General Hospital", services: ["Emergency", "Surgery", "Maternity"] },
                    { name: "RSMH Palembang", coords: [-2.9567, 104.7234], rating: 4.0, price: "$$$", type: "Teaching Hospital", services: ["Specialist", "Emergency"] },
                    { name: "RS Myria Palembang", coords: [-2.9823, 104.7456], rating: 4.1, price: "$$", type: "Private Hospital", services: ["Surgery", "Cardiology"] },
                    { name: "RS Siti Fatimah", coords: [-2.9678, 104.7678], rating: 3.9, price: "$", type: "Public Hospital", services: ["General", "Emergency"] }
                ],
                atm: [
                    { name: "ATM BCA Palembang", coords: [-2.9845, 104.7567], rating: 4.0, price: "Free", type: "Bank ATM", services: ["Tarik Tunai", "Transfer"] },
                    { name: "ATM Mandiri PIM", coords: [-2.9823, 104.7534], rating: 4.1, price: "Free", type: "Bank ATM", services: ["Tarik Tunai", "Setor Tunai"] },
                    { name: "ATM BNI Sudirman", coords: [-2.9789, 104.7445], rating: 3.9, price: "Free", type: "Bank ATM", services: ["Tarik Tunai", "Transfer"] },
                    { name: "ATM BRI Veteran", coords: [-2.9756, 104.7598], rating: 4.0, price: "Free", type: "Bank ATM", services: ["Tarik Tunai", "QRIS"] }
                ]
            };


            function addMarkerWithAI(place, type, index) {
                const distance = calculateDistance(companyLocation, place.coords);
                
                const markerIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background: ${getTypeColor(type)}; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 6px rgba(0,0,0,0.3); border: 2px solid white; font-size: 16px;">
                            ${getTypeEmoji(type)}
                        </div>`,
                    iconSize: [35, 35],
                    iconAnchor: [17, 17]
                });

                const marker = L.marker(place.coords, { icon: markerIcon }).addTo(map);
                
                const popupContent = `
                    <div class="p-3 max-w-xs">
                        <h4 class="font-bold text-base mb-2">${getTypeEmoji(type)} ${place.name}</h4>
                        <div class="space-y-1 text-sm">
                            <p>⭐ Rating: ${place.rating}/5</p>
                            <p>💰 Harga: ${place.price}</p>
                            <p>📍 Jarak: ${distance.toFixed(1)} km</p>
                            ${place.specialty ? `<p>🍽️ Spesial: ${place.specialty}</p>` : ''}
                            ${place.services ? `<p>🏥 Layanan: ${place.services.join(', ')}</p>` : ''}
                            ${place.features ? `<p>✨ Fasilitas: ${place.features.join(', ')}</p>` : ''}
                        </div>
                        <button onclick="showRouteToPlace(${place.coords[0]}, ${place.coords[1]}, '${place.name}')" 
                                class="mt-2 bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600 transition w-full">
                            🗺️ Rute ke Sini
                        </button>
                    </div>
                `;
                
                marker.bindPopup(popupContent);
                currentMarkers.push(marker);
            }

            function generateAIRecommendation(places, type) {
                const bestPlace = places[0];
                const typeName = getTypeName(type);
                
                let recommendation = `🤖 <strong>Rekomendasi AI untuk ${typeName}:</strong><br><br>`;
                recommendation += `🏆 <strong>Terbaik: ${bestPlace.name}</strong><br>`;
                recommendation += `📍 Jarak: ${calculateDistance(companyLocation, bestPlace.coords).toFixed(1)} km<br>`;
                recommendation += `⭐ Rating: ${bestPlace.rating}/5<br>`;
                recommendation += `💰 Kategori harga: ${bestPlace.price}<br><br>`;
                
 
                if (type === 'hotel') {
                    recommendation += `💡 <em>Analisis AI: Hotel ini dipilih karena kombinasi terbaik antara jarak, rating, dan fasilitas. `;
                    recommendation += `Cocok untuk tamu bisnis dengan akses mudah ke kantor.</em>`;
                } else if (type === 'restaurant') {
                    recommendation += `💡 <em>Analisis AI: Restoran ini menawarkan kuliner khas Palembang dengan rating tinggi. `;
                    recommendation += `Ideal untuk pengalaman kuliner lokal yang autentik.</em>`;
                } else if (type === 'hospital') {
                    recommendation += `💡 <em>Analisis AI: Fasilitas kesehatan ini dipilih berdasarkan kelengkapan layanan dan akses cepat. `;
                    recommendation += `Penting untuk keadaan darurat atau pemeriksaan rutin.</em>`;
                } else if (type === 'atm') {
                    recommendation += `💡 <em>Analisis AI: ATM ini dipilih berdasarkan ketersediaan 24 jam dan jaringan yang luas. `;
                    recommendation += `Lokasi strategis untuk kemudahan transaksi finansial.</em>`;
                }
                
                addBotMessage(recommendation);
                

                const group = new L.featureGroup([...currentMarkers, L.marker(companyLocation)]);
                map.fitBounds(group.getBounds().pad(0.1));
            }

            function clearMarkers() {
                currentMarkers.forEach(marker => {
                    map.removeLayer(marker);
                });
                currentMarkers = [];
            }

            function calculateDistance(pos1, pos2) {
                const R = 6371; 
                const dLat = (pos2[0] - pos1[0]) * Math.PI / 180;
                const dLon = (pos2[1] - pos1[1]) * Math.PI / 180;
                const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                        Math.cos(pos1[0] * Math.PI / 180) * Math.cos(pos2[0] * Math.PI / 180) *
                        Math.sin(dLon/2) * Math.sin(dLon/2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                return R * c;
            }

            function getTypeName(type) {
                const names = {
                    hotel: 'Hotel',
                    restaurant: 'Restoran',
                    hospital: 'Rumah Sakit',
                    atm: 'ATM'
                };
                return names[type] || type;
            }

            function getTypeColor(type) {
                const colors = {
                    hotel: 'linear-gradient(45deg, #F59E0B, #D97706)',
                    restaurant: 'linear-gradient(45deg, #DC2626, #B91C1C)',
                    hospital: 'linear-gradient(45deg, #10B981, #059669)',
                    atm: 'linear-gradient(45deg, #3B82F6, #2563EB)'
                };
                return colors[type] || colors.hotel;
            }

            function getTypeEmoji(type) {
                const emojis = {
                    hotel: '🏨',
                    restaurant: '🍽️',
                    hospital: '🏥',
                    atm: '🏧'
                };
                return emojis[type] || '📍';
            }

            function addBotMessage(message) {
                const chatMessages = document.getElementById('chat-messagesg');
                const messageDiv = document.createElement('div');
                messageDiv.className = 'chat-message bot-message';
                messageDiv.innerHTML = `
                    <div class="flex items-start space-x-2">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold">AI</div>
                        <div class="flex-1">
                            <p class="text-sm">${message}</p>
                        </div>
                    </div>
                `;
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            window.showRouteToPlace = function(lat, lng, placeName) {
                if (navigator.geolocation) {
                    addBotMessage(`🗺️ Menghitung rute ke ${placeName}...`);
                    
                    navigator.geolocation.getCurrentPosition((position) => {
                        const userLocation = [position.coords.latitude, position.coords.longitude];
                        const destination = [lat, lng];
                        

                        const distance = calculateDistance(userLocation, destination);
                        const estimatedTime = Math.round(distance * 3); 
                        
   
                        const routeLine = L.polyline([userLocation, destination], {
                            color: '#3B82F6',
                            weight: 4,
                            opacity: 0.7
                        }).addTo(map);
                        
                        currentMarkers.push(routeLine);
                        
                  
                        const userMarker = L.marker(userLocation, {
                            icon: L.divIcon({
                                className: 'user-marker',
                                html: `<div style="background: #10B981; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.3); border: 2px solid white;">
                                        <svg width="16" height="16" fill="white" viewBox="0 0 24 24">
                                            <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 7V9C15 10.1 15.9 11 17 11V20C17 21.1 16.1 22 15 22H9C7.9 22 7 21.1 7 20V11C8.1 11 9 10.1 9 9V7H3V9H5V20C5 21.1 5.9 22 7 22H17C18.1 22 19 21.1 19 20V9H21Z"/>
                                        </svg>
                                    </div>`,
                                iconSize: [30, 30],
                                iconAnchor: [15, 15]
                            })
                        }).addTo(map);
                        
                        currentMarkers.push(userMarker);
                        

                        map.fitBounds(routeLine.getBounds().pad(0.1));
                        

                        setTimeout(() => {
                            let routeAnalysis = `🗺️ <strong>Analisis Rute AI ke ${placeName}:</strong><br><br>`;
                            routeAnalysis += `📍 Jarak: ${distance.toFixed(1)} km<br>`;
                            routeAnalysis += `⏱️ Estimasi waktu: ${estimatedTime} menit<br>`;
                            
                            if (distance < 2) {
                                routeAnalysis += `🚶 Rekomendasi: Bisa ditempuh dengan jalan kaki<br>`;
                            } else if (distance < 5) {
                                routeAnalysis += `🏍️ Rekomendasi: Ideal dengan sepeda motor atau ojek<br>`;
                            } else {
                                routeAnalysis += `🚗 Rekomendasi: Sebaiknya menggunakan kendaraan pribadi atau taksi<br>`;
                            }
                            
                            const currentHour = new Date().getHours();
                            if (currentHour >= 7 && currentHour <= 9 || currentHour >= 17 && currentHour <= 19) {
                                routeAnalysis += `⚠️ Perhatian: Waktu rush hour, tambahkan 10-15 menit perjalanan<br>`;
                            }
                            
                            routeAnalysis += `<br>💡 <em>Tip AI: Gunakan aplikasi maps untuk navigasi real-time dan update lalu lintas terkini.</em>`;
                            
                            addBotMessage(routeAnalysis);
                        }, 1000);
                        
                    }, (error) => {
                        addBotMessage("❌ Tidak dapat mengakses lokasi Anda. Pastikan GPS diaktifkan.");
                    });
                } else {
                    addBotMessage("❌ Browser Anda tidak mendukung geolokasi.");
                }
            };


            window.openLightbox = function(src, caption) {
                document.getElementById('lightbox-img').src = src;
                document.getElementById('lightbox-caption').textContent = caption;
                document.getElementById('lightbox').classList.remove('hidden');
            }

            window.closeLightbox = function() {
                document.getElementById('lightbox').classList.add('hidden');
            }


            document.getElementById('user-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });

            window.sendMessage = function() {
                const input = document.getElementById('user-input');
                const message = input.value.trim();
                
                if (message) {
                    addUserMessage(message);
                    input.value = '';
                    

                    const typingDiv = document.createElement('div');
                    typingDiv.className = 'chat-message bot-message typing-msg';
                    typingDiv.innerHTML = `
                        <div class="flex items-start space-x-2">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold">AI</div>
                            <div class="flex-1">
                                <div class="typing-indicator"></div>
                                <span class="text-sm ml-2">AI sedang mengetik...</span>
                            </div>
                        </div>
                    `;
                    document.getElementById('chat-messagesg').appendChild(typingDiv);
                    scrollToBottom();
                    

                    setTimeout(() => {
                        document.querySelector('.typing-msg').remove();
                        processAIQuery(message);
                    }, 1500);
                }
            }

            function addUserMessage(message) {
                const chatMessages = document.getElementById('chat-messagesg');
                const messageDiv = document.createElement('div');
                messageDiv.className = 'chat-message user-message';
                messageDiv.innerHTML = `
                    <div class="flex items-start space-x-2 justify-end">
                        <div class="flex-1 text-right">
                            <p class="text-sm">${message}</p>
                        </div>
                        <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white text-sm font-bold">U</div>
                    </div>
                `;
                chatMessages.appendChild(messageDiv);
                scrollToBottom();
            }

            function scrollToBottom() {
                const chatMessages = document.getElementById('chat-messagesg');
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            function processAIQuery(query) {
                const lowerQuery = query.toLowerCase();
                let response = '';
                
                if (lowerQuery.includes('hotel') || lowerQuery.includes('menginap') || lowerQuery.includes('penginapan')) {
                    findNearby('hotel');
                    return;
                } else if (lowerQuery.includes('makan') || lowerQuery.includes('restoran') || lowerQuery.includes('kuliner') || lowerQuery.includes('pempek')) {
                    findNearby('restaurant');
                    return;
                } else if (lowerQuery.includes('rumah sakit') || lowerQuery.includes('hospital') || lowerQuery.includes('dokter') || lowerQuery.includes('kesehatan')) {
                    findNearby('hospital');
                    return;
                } else if (lowerQuery.includes('atm') || lowerQuery.includes('bank') || lowerQuery.includes('uang') || lowerQuery.includes('tarik tunai')) {
                    findNearby('atm');
                    return;
                } else if (lowerQuery.includes('rute') || lowerQuery.includes('jalan') || lowerQuery.includes('arah') || lowerQuery.includes('ke kantor')) {
                    getDirections();
                    return;
                } else if (lowerQuery.includes('jam') || lowerQuery.includes('waktu') || lowerQuery.includes('buka') || lowerQuery.includes('operasional')) {
                    response = `🕐 <strong>Informasi Jam Operasional:</strong><br><br>`;
                    response += `🏢 PT Lematang Coal Lestari: 24/7 (Operasional tambang)<br>`;
                    response += `🏪 Kantor Administrasi: Senin-Jumat 08:00-17:00 WIB<br>`;
                    response += `📞 Customer Service: Senin-Sabtu 08:00-20:00 WIB<br><br>`;
                    response += `💡 <em>Untuk kunjungan, disarankan membuat janji terlebih dahulu.</em>`;
                } else if (lowerQuery.includes('cuaca') || lowerQuery.includes('weather') || lowerQuery.includes('hujan')) {
                    response = `🌤️ <strong>Informasi Cuaca Palembang:</strong><br><br>`;
                    response += `🌡️ Suhu rata-rata: 26-32°C<br>`;
                    response += `☔ Musim hujan: Oktober - Maret<br>`;
                    response += `☀️ Musim kemarau: April - September<br>`;
                    response += `💨 Kelembaban: 70-85%<br><br>`;
                    response += `💡 <em>Tip: Bawa payung saat berkunjung, cuaca tropis bisa berubah cepat.</em>`;
                } else if (lowerQuery.includes('transportasi') || lowerQuery.includes('transport') || lowerQuery.includes('kendaraan')) {
                    response = `🚗 <strong>Opsi Transportasi di Palembang:</strong><br><br>`;
                    response += `🏍️ Ojek Online: Gojek, Grab (tercepat)<br>`;
                    response += `🚗 Taksi Online: Grab Car, Blue Bird<br>`;
                    response += `🚌 Trans Musi: Bus kota (ekonomis)<br>`;
                    response += `🚤 Speedboat: Transportasi sungai<br><br>`;
                    response += `💡 <em>Rekomendasi AI: Ojek online paling praktis untuk jarak dekat, mobil untuk grup atau cuaca hujan.</em>`;
                } else if (lowerQuery.includes('parkit') || lowerQuery.includes('parkir') || lowerQuery.includes('tempat parkir')) {
                    response = `🅿️ <strong>Informasi Parkir:</strong><br><br>`;
                    response += `🏢 Parkir kantor: Tersedia area parkir luas<br>`;
                    response += `🚗 Kapasitas: 100+ mobil<br>`;
                    response += `🏍️ Area motor: Terpisah dan aman<br>`;
                    response += `💰 Biaya: Gratis untuk tamu dan karyawan<br><br>`;
                    response += `🔒 <em>Keamanan 24 jam dengan sistem CCTV.</em>`;
                } else {

                    response = `🤖 <strong>Asisten AI Lokasi siap membantu!</strong><br><br>`;
                    response += `Saya bisa membantu Anda dengan:<br>`;
                    response += `🏨 Mencari hotel dan penginapan<br>`;
                    response += `🍽️ Rekomendasi restoran dan kuliner<br>`;
                    response += `🏥 Lokasi fasilitas kesehatan<br>`;
                    response += `🏧 ATM dan layanan perbankan<br>`;
                    response += `🗺️ Rute dan navigasi<br>`;
                    response += `🌤️ Informasi cuaca dan transportasi<br><br>`;
                    response += `💬 <em>Coba tanya: "Cari hotel terdekat" atau "Rute ke kantor"</em>`;
                }
                
                addBotMessage(response);
            }
        </script>
    </body>
    </html>
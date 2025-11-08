<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - TechTive</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary-color: #64748b;
            --accent-color: #f59e0b;
            --dark-blue: #1e40af;
            --light-blue: #dbeafe;
        }
        
        * {
            transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        
        .sidebar-gradient {
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--dark-blue) 100%);
        }
        
        .nav-item {
            position: relative;
            border-radius: 0.5rem;
            margin: 0.25rem 0.5rem;
            overflow: hidden;
        }
        
        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: rgba(255, 255, 255, 0.1);
            transition: width 0.3s ease;
        }
        
        .nav-item:hover::before {
            width: 100%;
        }
        
        .nav-item.active {
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .notification-badge {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .content-area {
            background: transparent;
        }
        
        .card-hover {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .mobile-menu-button {
            display: none;
        }
        
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 50;
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .mobile-menu-button {
                display: block;
            }
            
            .main-content {
                margin-left: 0 !important;
            }
            
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 40;
            }
            
            .overlay.active {
                display: block;
            }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .scrollbar-thin {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }
        
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        .company-name {
            font-size: 15px;
            line-height: 1.2;
            max-width: 140px;
            word-wrap: break-word;
        }
        
        .company-subtitle {
            font-size: 11px;
        }
        
        .logo-container {
            min-width: 40px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">

    <div class="mobile-menu-button fixed top-4 left-4 z-50 lg:hidden">
        <button id="mobile-menu-toggle" class="p-2 rounded-lg bg-blue-600 text-white shadow-lg">
            <i class="fas fa-bars"></i>
        </button>
    </div>


    <div id="overlay" class="overlay"></div>


    <div class="sidebar fixed h-full w-64 sidebar-gradient text-white z-30 transform transition-transform duration-300 lg:translate-x-0">
        <div class="p-4 border-b border-blue-700 flex items-center space-x-3">
            <div class="logo-container">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="w-10 h-10 rounded-lg object-cover border-2 border-white">
            </div>
            <div class="flex-1 min-w-0">
                <h1 class="company-name font-bold text-white">PT Lematang Coal Lestari</h1>
                <p class="company-subtitle text-blue-200 opacity-80 mt-1">Admin Panel</p>
            </div>
        </div>
        

        <nav class="mt-4 px-2 scrollbar-thin" style="max-height: calc(100vh - 120px); overflow-y: auto;">
            <a href="{{ route('admin.dashboard') }}" class="nav-item flex items-center p-3 text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt w-5 text-blue-200"></i>
                <span class="ml-3">Dashboard</span>
            </a>
            
            <a href="{{ route('admin.galleries.index') }}" class="nav-item flex items-center p-3 text-white {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                <i class="fas fa-images w-5 text-blue-200"></i>
                <span class="ml-3">Galeri</span>
            </a>
            
            <a href="{{ route('admin.messages.index') }}" class="nav-item flex items-center p-3 text-white {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="fas fa-envelope w-5 text-blue-200"></i>
                <span class="ml-3">Pesan</span>
                @if($unreadCount = \App\Models\Message::where('is_read', false)->count())
                <span class="ml-auto notification-badge bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $unreadCount }}</span>
                @endif
            </a>
            
            <a href="{{ route('admin.news.index') }}" class="nav-item flex items-center p-3 text-white {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper w-5 text-blue-200"></i>
                <span class="ml-3">Berita</span>
            </a>
            
            <a href="{{ route('admin.products.index') }}" class="nav-item flex items-center p-3 text-white {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-box w-5 text-blue-200"></i>
                <span class="ml-3">Produk</span>
            </a>

            <a href="{{ route('admin.chatbotdata.index') }}" class="nav-item flex items-center p-3 text-white {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-robot w-5 text-blue-200"></i>
                <span class="ml-3">ChatBot</span>
            </a>
            
            <div class="mt-8 pt-4 border-t border-blue-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item flex items-center w-full p-3 text-white hover:bg-red-500/10">
                        <i class="fas fa-sign-out-alt w-5 text-blue-200"></i>
                        <span class="ml-3">Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
        

        <div class="absolute bottom-0 left-0 right-0 p-4 text-center text-xs text-blue-200 opacity-70 border-t border-blue-700">
            © {{ date('Y') }} PT LCL
        </div>
    </div>


    <div class="main-content ml-0 lg:ml-64 min-h-screen flex flex-col">

        <header class="bg-white shadow-sm sticky top-0 z-20">
            <div class="flex justify-between items-center p-4 lg:px-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                        <span class="gradient-text font-bold">@yield('title', 'Dashboard')</span>
                    </h2>
                </div>
                
                <div class="flex items-center space-x-4">

                    <div class="hidden md:flex items-center space-x-4">
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Pesan Belum dibaca</div>
                            <div class="font-semibold text-blue-600">{{ \App\Models\Message::where('is_read', false)->count() }}</div>
                        </div>
                    </div>
                    

                    <a href="{{ url('/') }}" target="_blank" class="flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 shadow-md">
                        <i class="fas fa-external-link-alt mr-2 text-sm"></i>
                        <span class="hidden sm:inline">Lihat Situs</span>
                    </a>
                    

                    <div class="relative">
                        <button id="user-menu-button" class="flex items-center focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </button>
                        

                        <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 hidden z-30">
                            <div class="px-4 py-2 border-b">
                                <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>


        <main class="flex-1 p-4 lg:p-6 content-area fade-in">
            @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg shadow-sm animate-pulse">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                    <div class="ml-auto pl-3">
                        <button class="text-green-500 hover:text-green-700" onclick="this.parentElement.parentElement.parentElement.style.display='none'">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">Ada {{ $errors->count() }} kesalahan dengan pengiriman Anda</p>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="ml-auto pl-3">
                        <button class="text-red-500 hover:text-red-700" onclick="this.parentElement.parentElement.parentElement.style.display='none'">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endif

            @yield('content')
        </main>


        <div id="admin-chatbot-container" class="fixed bottom-4 right-4 z-50">
            <button id="admin-chatbot-toggle" class="bg-purple-600 hover:bg-purple-700 text-white rounded-full p-4 shadow-lg transition-all duration-300 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-4l-4 4z"></path>
                </svg>
                <span class="absolute -top-1 -right-1 flex h-4 w-4">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-4 w-4 bg-purple-500"></span>
                </span>
            </button>
        
            <div id="admin-chatbot-window" class="hidden absolute bottom-16 right-0 w-96 h-[500px] bg-white rounded-lg shadow-xl border border-gray-200 flex flex-col">
                <div class="bg-gradient-to-r from-purple-600 to-purple-800 text-white p-4 rounded-t-lg flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            AI Assistant Admin
                        </h3>
                        <p class="text-xs opacity-90">Bantuan untuk tugas administratif</p>
                    </div>
                    <button id="admin-chatbot-close" class="text-white hover:text-purple-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="bg-purple-50 p-3 border-b">
                    <div class="grid grid-cols-2 gap-2">
                        <button onclick="adminQuickAction('produk')" class="bg-white text-purple-700 text-xs p-2 rounded border border-purple-200 hover:bg-purple-100 transition-colors">
                            📦 Kelola Produk
                        </button>
                        <button onclick="adminQuickAction('laporan')" class="bg-white text-purple-700 text-xs p-2 rounded border border-purple-200 hover:bg-purple-100 transition-colors">
                            📊 Kelola Berita
                        </button>
                        <button onclick="adminQuickAction('user')" class="bg-white text-purple-700 text-xs p-2 rounded border border-purple-200 hover:bg-purple-100 transition-colors">
                            👥 Manajemen User
                        </button>
                        <button onclick="adminQuickAction('statistik')" class="bg-white text-purple-700 text-xs p-2 rounded border border-purple-200 hover:bg-purple-100 transition-colors">
                            📈 Data Statistik
                        </button>
                    </div>
                </div>
                
                <div id="admin-chat-messages" class="flex-1 p-4 overflow-y-auto bg-white flex flex-col space-y-3">
                    <div class="flex">
                        <div class="bg-purple-100 text-purple-800 p-3 rounded-lg rounded-bl-none max-w-xs">
                            <p class="text-sm">Halo Admin! Saya AI Assistant untuk membantu tugas administratif Anda. Saya bisa membantu dengan informasi produk, laporan, statistik, dan manajemen sistem.</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-3 border-t bg-gray-50">
                    <div class="flex gap-2">
                        <input type="text" id="admin-chat-input" placeholder="Tanya tentang sistem admin..." class="flex-1 px-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <button id="admin-send-message" class="bg-purple-600 hover:bg-purple-700 text-white p-2 rounded-full transition-colors duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script src="{{ asset('js/admin-chatbot.js') }}"></script>

        <footer class="bg-white border-t border-gray-200 py-4 px-6 text-center text-sm text-gray-500">
            <p>© {{ date('Y') }} TechTive. Hak cipta dilindungi. | v1.0.0</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('overlay');
            
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('mobile-open');
                    overlay.classList.toggle('active');
                    document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
                });
            }
            
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                });
            }
            
            const userMenuButton = document.getElementById('user-menu-button');
            const userDropdown = document.getElementById('user-dropdown');
            
            if (userMenuButton && userDropdown) {
                userMenuButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });
                
                document.addEventListener('click', function(e) {
                    if (!userMenuButton.contains(e.target) && !userDropdown.contains(e.target)) {
                        userDropdown.classList.add('hidden');
                    }
                });
            }
            
            const deleteForms = document.querySelectorAll('form.delete-form');
            
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                        e.preventDefault();
                    }
                });
            });
            
            const notifications = document.querySelectorAll('.bg-green-50, .bg-red-50');
            notifications.forEach(notification => {
                setTimeout(() => {
                    notification.style.opacity = '0';
                    setTimeout(() => {
                        notification.style.display = 'none';
                    }, 300);
                }, 5000);
            });
            
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
            
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                    e.preventDefault();
                    const searchInput = document.querySelector('input[type="search"]');
                    if (searchInput) {
                        searchInput.focus();
                    }
                }
                
                if (e.key === 'Escape') {
                    userDropdown.classList.add('hidden');
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });
        
        function preloadImage(url) {
            const img = new Image();
            img.src = url;
        }
        
        window.addEventListener('load', function() {
            preloadImage("{{ asset('images/logo.jpeg') }}");
        });
    </script>
    @stack('scripts')
</body>
</html>
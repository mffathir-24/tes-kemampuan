<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login - TechTive')</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col lg:flex-row bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600">
    
    <!-- Left Side (Form Login) -->
    
    <div class="flex-1 flex items-center justify-center p-6">
        <!-- Form Container -->
        @yield('content')
    </div>

    <!-- Right Side (Branding / Illustration) -->
    <div class="hidden lg:flex flex-1 items-center justify-center relative overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute inset-0 bg-gradient-to-tr from-blue-700/40 to-indigo-900/40"></div>
        <div class="absolute w-[600px] h-[600px] bg-blue-500/20 rounded-full blur-3xl -top-20 -right-20"></div>
        <div class="absolute w-[400px] h-[400px] bg-indigo-400/20 rounded-full blur-2xl bottom-10 left-10"></div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-lg text-center text-white px-6">
            <img src="{{asset('images/logo.jpeg')}}" alt="Logo" class="w-28 h-28 mx-auto mb-6 rounded-full shadow-lg">
            <h2 class="text-3xl font-bold mb-4">TechTive</h2>
            <p class="text-lg text-blue-100 leading-relaxed mb-6">
                Sistem Manajemen Terintegrasi untuk mendukung <br> 
                <span class="font-semibold text-white">efisiensi, keamanan, dan transparansi</span>.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-linkedin text-2xl"></i></a>
                <a href="#" class="hover:text-pink-400 transition"><i class="fab fa-instagram text-2xl"></i></a>
                <a href="#" class="hover:text-blue-400 transition"><i class="fab fa-facebook text-2xl"></i></a>
            </div>
        </div>
    </div>

</body>
</html>

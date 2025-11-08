@extends('layouts.app')

@section('title', 'Beranda - TechTive')

@section('content')

@push('styles')
<script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            900: '#0c4a6e',
                        },
                        secondary: {
                            50: '#faf6ff',
                            100: '#f3e8ff',
                            500: '#a855f7',
                            600: '#9333ea',
                            700: '#7c3aed',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 6px 20px rgba(0, 0, 0, 0.08)',
                        'soft-hover': '0 12px 30px rgba(0, 0, 0, 0.12)',
                    }
                }
            }
        }
    </script>
    <style>
        #map { height: 500px; width: 100%; border-radius: 10px; }
        .leaflet-popup-content { font-size: 14px; }
        .info-box { background: #fff; padding: 10px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
        .chat-message { margin-bottom: 10px; padding: 8px 12px; border-radius: 8px; }
        .bot-message { background: #e3f2fd; border-left: 4px solid #2196f3; }
        .user-message { background: #f3e5f5; border-left: 4px solid #9c27b0; }
        .typing-indicator { 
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
                .contact-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .input-focus {
            transition: all 0.3s ease;
        }
        
        .input-focus:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.2);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .animate-pulse-slow {
            animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        .success-toast {
            animation: slideIn 0.5s ease forwards, fadeOut 0.5s ease 4.5s forwards;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; visibility: hidden; }
        }

        .section-title {
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 3px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        
        .gallery-item {
            overflow: hidden;
            border-radius: 8px;
        }
        
        .gallery-item img {
            transition: transform 0.5s ease;
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            background: linear-gradient(0deg, rgba(0,0,0,0.7) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        .news-card {
            transition: all 0.3s ease;
        }
        
        .news-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .service-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .testimonial-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-left: 4px solid var(--primary);
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .counter {
            transition: all 0.5s ease;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
        }
        
        .it-solutions-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        .news-card {
            transition: all 0.3s ease;
            border-top: 3px solid transparent;
        }
        .news-card:hover {
            transform: translateY(-5px);
            border-top-color: #0ea5e9;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        }
        .read-more {
            position: relative;
            display: inline-block;
        }
        .read-more::after {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: -2px;
            left: 0;
            background-color: #0284c7;
            transition: width 0.3s ease;
        }
        .read-more:hover::after {
            width: 100%;
        }
        .date-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .image-placeholder {
            background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
        }
        .skeleton {
            animation: skeleton-loading 1s linear infinite alternate;
        }
        @keyframes skeleton-loading {
            0% {
                background-color: hsl(200, 20%, 80%);
            }
            100% {
                background-color: hsl(200, 20%, 95%);
            }
        }
        location-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .location-card:hover {
            transform: translateY(-3px);
            border-left-color: #0ea5e9;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }
        .ai-button {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .ai-button:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.6s ease;
        }
        .ai-button:hover:before {
            left: 100%;
        }
        .chat-bubble {
            border-radius: 18px;
            position: relative;
        }
        .user-bubble {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }
        .bot-bubble {
            background: #f8fafc;
            color: #334155;
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        .pulse-dot {
            width: 10px;
            height: 10px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); opacity: 0.8; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.8; }
        }
        .smooth-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .map-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .info-icon {
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
        }
        @keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
@keyframes blob {
    0%, 100% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.6s ease-out;
}

#chat-messagesg::-webkit-scrollbar {
    width: 6px;
}

#chat-messagesg::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

#chat-messagesg::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #818cf8, #a855f7);
    border-radius: 10px;
}

#chat-messagesg::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #6366f1, #9333ea);
}
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            900: '#0c4a6e',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
@endpush
    
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
                    Tentang Kami
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 section-title">Tentang Kami</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    TechTive Menyediakan solusi digital berkualitas tinggi dengan komitmen terhadap praktik berkelanjutan.
                </p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Visi & Misi</h3>
                    <div class="space-y-8">
                        <div class="flex">
                            <div class="bg-blue-100 p-3 rounded-xl mr-4 flex-shrink-0">
                                <i class="fas fa-bullseye text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-blue-600 mb-2">Visi</h4>
                                <p class="text-gray-600">
                                    Menjadi solusi digital terdepan yang berkelanjutan dan bertanggung jawab.
                                </p>
                            </div>
                        </div>
                        <div class="flex">
                            <div class="bg-blue-100 p-3 rounded-xl mr-4 flex-shrink-0">
                                <i class="fas fa-tasks text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-blue-600 mb-2">Misi</h4>
                                <ul class="text-gray-600 space-y-2">
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                                        Susunan code yang rapih atau clean code
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                                        Memberikan tampilan ui yang menarik dan modern
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                                        Berkomitmen dalam menyelesaikan tepat waktu
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                                        Mendukung berbagai bahasa pemmograman
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div class="stat-card bg-gray-50 rounded-xl p-6 text-center border border-gray-100">
                        <div class="text-3xl font-bold text-blue-600 mb-2 counter" data-target="15">2</div>
                        <div class="text-gray-600 font-medium">Tahun Pengalaman Pengembangan Projek</div>
                    </div>
                    <div class="stat-card bg-gray-50 rounded-xl p-6 text-center border border-gray-100">
                        <div class="text-3xl font-bold text-blue-600 mb-2 counter" data-target="500">7</div>
                        <div class="text-gray-600 font-medium">Bahasa Pemmograman</div>
                    </div>
                    <div class="stat-card bg-gray-50 rounded-xl p-6 text-center border border-gray-100">
                        <div class="text-3xl font-bold text-blue-600 mb-2 counter" data-target="100">2</div>
                        <div class="text-gray-600 font-medium">Database</div>
                    </div>
                    <div class="stat-card bg-gray-50 rounded-xl p-6 text-center border border-gray-100">
                        <div class="text-3xl font-bold text-blue-600 mb-2">24/7</div>
                        <div class="text-gray-600 font-medium">Operasional</div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 md:p-12">
                <div class="text-center mb-12">
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Nilai-Nilai Kami</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto">Prinsip-prinsip yang menjadi pedoman dalam setiap aktivitas bisnis kami</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl p-6 text-center card-hover">
                        <div class="service-icon mx-auto">
                            <i class="fas fa-shield-alt text-white text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Integritas</h4>
                        <p class="text-gray-600 text-sm">Menjunjung tinggi kejujuran dan transparansi dalam semua aspek bisnis</p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-6 text-center card-hover">
                        <div class="service-icon mx-auto">
                            <i class="fas fa-handshake text-white text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Tanggung Jawab</h4>
                        <p class="text-gray-600 text-sm">Komitmen terhadap Tugas, lingkungan digital, dan masyarakat</p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-6 text-center card-hover">
                        <div class="service-icon mx-auto">
                            <i class="fas fa-lightbulb text-white text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Inovasi</h4>
                        <p class="text-gray-600 text-sm">Terus mengembangkan teknologi yang lebih baik</p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-6 text-center card-hover">
                        <div class="service-icon mx-auto">
                            <i class="fas fa-users text-white text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Kerjasama</h4>
                        <p class="text-gray-600 text-sm">Membangun hubungan kolaboratif dengan semua pemangku kepentingan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
                    Layanan & Solusi
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 section-title">Layanan & Solusi</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Menyediakan berbagai layanan dan solusi pertambangan yang komprehensif untuk memenuhi kebutuhan bisnis Anda
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl p-6 card-hover border border-gray-100">
                    <div class="service-icon">
                        <i class="fas fa-coal text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Meningkatkan operasi bisnis Anda</h3>
                    <p class="text-gray-600 mb-4">Layanan cloud kami dirancang untuk meningkatkan fleksibilitas, skalabilitas, dan efisiensi bisnis Anda. Kami menyediakan solusi yang disesuaikan, mulai dari penyimpanan cloud dan cadangan hingga aplikasi berbasis cloud yang canggih.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Menulis baris kode
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Debugging
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Autentifikasi
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white rounded-xl p-6 card-hover border border-gray-100">
                    <div class="service-icon">
                        <i class="fas fa-truck-loading text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Menguatkan perlindungan digital Anda</h3>
                    <p class="text-gray-600 mb-4">Di era digital saat ini, mengamankan data dan operasi bisnis Anda sangat penting. Wallblock menawarkan solusi keamanan siber yang komprehensif untuk melindungi bisnis Anda dari ancaman siber yang terus berkembang.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Role-Based access
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Encripsi
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Autentifikasi
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white rounded-xl p-6 card-hover border border-gray-100">
                    <div class="service-icon">
                        <i class="fas fa-leaf text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Menyederhanakan kebutuhan teknologi Anda.</h3>
                    <p class="text-gray-600 mb-4">Dari pemantauan dan pemeliharaan proaktif hingga dukungan dan konsultasi, tim ahli kami memastikan bahwa sistem IT Anda beroperasi dengan lancar dan efisien.</p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Analisis
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Manajemen reklamasi
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-400 mr-2 mt-1"></i>
                            Pengelolaan
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="it-solutions" class="py-20 it-solutions-bg text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/20 backdrop-blur-sm border border-blue-400/30 text-sm font-medium mb-6">
                        <span class="w-2 h-2 bg-blue-400 rounded-full mr-2 animate-pulse"></span>
                        Solusi Teknologi
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">Layanan IT Komprehensif</h2>
                    <p class="text-xl text-blue-100 mb-6">Yang Disesuaikan untuk Bisnis Anda</p>
                    <p class="text-blue-200 mb-8">
                        Kami menyediakan solusi teknologi informasi terintegrasi untuk mengoptimalkan semua operasi, meningkatkan efisiensi, dan memastikan keamanan data bisnis Anda.
                    </p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex items-start">
                            <div class="bg-blue-600 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-database text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">Manajemen Data</h4>
                                <p class="text-blue-200 text-sm">Sistem terintegrasi untuk pengelolaan data operasional</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-blue-600 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">Keamanan Siber</h4>
                                <p class="text-blue-200 text-sm">Perlindungan data dari ancaman siber</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-blue-600 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">Analitik & IoT</h4>
                                <p class="text-blue-200 text-sm">Monitoring real-time dengan sensor IoT</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-blue-600 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-cloud text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold mb-1">Cloud Computing</h4>
                                <p class="text-blue-200 text-sm">Infrastruktur cloud yang skalabel</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="relative">
                    <div class="bg-blue-700/20 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/30">
                        <h3 class="text-2xl font-bold mb-6">Kesuksesan Anda Adalah Komitmen Kami</h3>
                        <p class="text-blue-100 mb-6">
                            Dengan dukungan teknologi terkini dan tim ahli yang berpengalaman, kami berkomitmen untuk mendukung kesuksesan operasional bisnis Anda.
                        </p>
                        
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mr-4">
                                    <i class="fas fa-check text-white"></i>
                                </div>
                                <p class="text-blue-100">Optimasi proses bisnis dengan solusi digital</p>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mr-4">
                                    <i class="fas fa-check text-white"></i>
                                </div>
                                <p class="text-blue-100">Pengurangan biaya operasional hingga 25%</p>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mr-4">
                                    <i class="fas fa-check text-white"></i>
                                </div>
                                <p class="text-blue-100">Peningkatan produktivitas dan efisiensi</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-blue-500 rounded-full opacity-20 animate-float"></div>
                    <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-blue-700 rounded-full opacity-20 animate-float" style="animation-delay: 2s;"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="products" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
                    Produk Unggulan
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 section-title">Produk Kami</h2>
                <p class="text-xl text-gray-600">Berbagai jenis batu bara berkualitas tinggi untuk kebutuhan industri</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($products as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="h-48 bg-gradient-to-r from-blue-50 to-indigo-50 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($product->description, 100) }}</p>
                        
                    </div>
                </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <p class="text-gray-500">Belum ada produk yang ditampilkan.</p>
                        </div>
            @endforelse
            </div>
        </div>
    </section>

    <section id="testimonials" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
                    Apa Kata Mereka
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 section-title">Testimonial</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Pendapat klien dan mitra kami tentang layanan yang diberikan</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="testimonial-card rounded-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-4">
                            AS
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Ahmad Santoso</h4>
                            <p class="text-blue-600 text-sm">Direktur PT Energi Prima</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic mb-4">
                        "Kerjasama dengan PT Lematang Coal Lestari telah memberikan nilai tambah bagi operasional kami. Kualitas batu bara yang konsisten dan layanan yang profesional."
                    </p>
                    <div class="flex text-amber-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                
                <div class="testimonial-card rounded-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold mr-4">
                            DS
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Dewi Sartika</h4>
                            <p class="text-blue-600 text-sm">Manajer Procurement</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic mb-4">
                        "Solusi IT yang diberikan telah mengoptimalkan proses bisnis kami. Tim yang responsif dan berkompeten di bidangnya."
                    </p>
                    <div class="flex text-amber-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
                
                <div class="testimonial-card rounded-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold mr-4">
                            RJ
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Rudi Jatmiko</h4>
                            <p class="text-blue-600 text-sm">CEO Steel Manufacturing</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic mb-4">
                        "Pendekatan ramah lingkungan dan komitmen terhadap sustainability membuat kami percaya untuk menjalin kerjasama jangka panjang."
                    </p>
                    <div class="flex text-amber-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section id="gallery" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
                    Dokumentasi
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 section-title">Galeri</h2>
                <p class="text-xl text-gray-600">Dokumentasi kegiatan dan fasilitas perusahaan</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                 @forelse($galleries as $gallery)
                    <div class="gallery-item relative rounded-xl overflow-hidden">
                        <div class="aspect-square bg-gradient-to-r from-blue-50 to-indigo-50 flex items-center justify-center" onclick="openLightbox('{{ asset('storage/' . $gallery->image) }}', '{{ $gallery->title }}')">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                        </div>
                        <div class="gallery-overlay absolute inset-0 flex items-end p-4">
                            <h4 class="text-white font-medium">{{ $gallery->title }}</h4>
                        </div>
                    </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <p class="text-gray-500">Belum ada galeri yang ditampilkan.</p>
                        </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="news" class="py-20 bg-gradient-to-br from-gray-50 via-white to-primary-50 relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 animate-fade-in">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-primary-500 to-blue-500 text-white text-sm font-semibold mb-6 shadow-lg hover:scale-105 transition-transform">
                    <svg class="w-4 h-4 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"/>
                    </svg>
                    UPDATE TERBARU
                </div>
                <h2 class="text-5xl font-bold text-gray-900 mb-6 tracking-tight">
                    Berita & Informasi 
                    <span class="bg-gradient-to-r from-primary-600 to-blue-600 bg-clip-text text-transparent">Terkini</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Ikuti perkembangan terbaru dan informasi terkini dari Kami
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($news as $article)
                <article class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" 
                            alt="{{ $article->title }}" 
                            class="w-full h-56 object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                        <div class="w-full h-56 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        @endif
                        
                        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-2 rounded-full shadow-lg">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm font-semibold text-gray-700">{{ $article->created_at->format('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="px-3 py-1.5 text-xs font-bold bg-gradient-to-r from-primary-500 to-blue-500 text-white rounded-full shadow-md">
                                Teknologi
                            </span>
                            <div class="flex gap-1">
                                <div class="w-1.5 h-1.5 rounded-full bg-primary-400 animate-pulse"></div>
                                <div class="w-1.5 h-1.5 rounded-full bg-primary-400 animate-pulse" style="animation-delay: 0.2s"></div>
                                <div class="w-1.5 h-1.5 rounded-full bg-primary-400 animate-pulse" style="animation-delay: 0.4s"></div>
                            </div>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-primary-600 transition-colors duration-300">
                            {{ $article->title }}
                        </h3>

                        <p class="text-gray-600 mb-5 leading-relaxed line-clamp-3">
                            {{ Str::limit(strip_tags($article->content), 120) }}
                        </p>

                        <a href="{{ route('detailnews', ['id' => $article->id]) }}" 
                        class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-semibold text-sm group/link transition-all duration-300">
                            <span class="relative">
                                Baca Selengkapnya
                                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-600 group-hover/link:w-full transition-all duration-300"></span>
                            </span>
                            <svg class="w-5 h-5 transform group-hover/link:translate-x-1 transition-transform duration-300" 
                                fill="none" 
                                stroke="currentColor" 
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>

                    <div class="h-1 bg-gradient-to-r from-primary-500 via-blue-500 to-primary-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                </article>
                @empty
                <div class="col-span-full text-center py-20">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <p class="text-xl text-gray-500 font-medium">Belum ada berita yang ditampilkan.</p>
                    <p class="text-gray-400 mt-2">Nantikan informasi terbaru dari kami</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="location" class="py-20 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 -right-32 w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute top-1/2 left-1/2 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 animate-fade-in">
                <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white shadow-lg text-sm font-semibold text-gray-700 mb-6 hover:scale-105 transition-transform border border-gray-200">
                    <div class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></div>
                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                    LOKASI KAMI
                </div>
                <h2 class="text-5xl font-bold text-gray-900 mb-6 tracking-tight">
                    Jelajahi 
                    <span class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 bg-clip-text text-transparent">Lokasi Kami</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Temukan kami dan dapatkan rekomendasi tempat di sekitar dengan bantuan AI
                </p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="group bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100">
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-4">
                            <div class="flex items-center justify-between text-white">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                        <i class="fas fa-map-location-dot text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-lg">Peta Interaktif</h3>
                                        <p class="text-blue-100 text-sm">PT Lematang Coal Lestari</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-sm bg-white/20 backdrop-blur-sm px-3 py-1.5 rounded-full">
                                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                    Live
                                </div>
                            </div>
                        </div>
                        <div class="p-2">
                            <div id="map" class="w-full h-96 rounded-lg"></div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-500">
                        <div class="bg-gradient-to-r from-slate-700 to-slate-800 p-5">
                            <div class="flex items-center gap-3 text-white">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                                    <i class="fas fa-info text-lg"></i>
                                </div>
                                <h3 class="text-lg font-bold">Informasi Lokasi</h3>
                            </div>
                        </div>
                        <div class="p-6 space-y-5">
                            <div class="flex items-start group/item hover:bg-blue-50 p-3 rounded-xl transition-colors">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mr-4 shadow-md group-hover/item:scale-110 transition-transform">
                                    <i class="fas fa-map-pin text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Alamat</p>
                                    <p class="text-gray-900 font-medium">Palembang, Sumatera Selatan</p>
                                </div>
                            </div>
                            <div class="flex items-start group/item hover:bg-indigo-50 p-3 rounded-xl transition-colors">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center mr-4 shadow-md group-hover/item:scale-110 transition-transform">
                                    <i class="fas fa-location-dot text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Koordinat</p>
                                    <p class="text-gray-900 font-mono font-medium">-2.9571032260351404, 104.82287188592824</p>
                                </div>
                            </div>
                            <div class="flex items-start group/item hover:bg-purple-50 p-3 rounded-xl transition-colors">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mr-4 shadow-md group-hover/item:scale-110 transition-transform">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Zona Waktu</p>
                                    <p class="text-gray-900 font-medium">WIB (UTC+7)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-500">
                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 p-5">
                            <div class="flex items-center gap-3 text-white">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                                    <i class="fas fa-robot text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold">Asisten AI Lokasi</h3>
                                    <p class="text-purple-100 text-sm">Pencarian Cerdas</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <button onclick="findNearby('hotel')" class="group/btn relative overflow-hidden flex flex-col items-center justify-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 hover:from-blue-500 hover:to-blue-600 text-blue-700 hover:text-white rounded-xl border border-blue-200 hover:border-blue-600 transition-all duration-300 hover:shadow-lg hover:scale-105">
                                    <div class="w-12 h-12 rounded-xl bg-blue-100 group-hover/btn:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                                        <i class="fas fa-hotel text-blue-600 group-hover/btn:text-white text-lg transition-colors"></i>
                                    </div>
                                    <span class="text-sm font-bold">Hotel</span>
                                </button>
                                <button onclick="findNearby('restaurant')" class="group/btn relative overflow-hidden flex flex-col items-center justify-center p-4 bg-gradient-to-br from-red-50 to-red-100 hover:from-red-500 hover:to-red-600 text-red-700 hover:text-white rounded-xl border border-red-200 hover:border-red-600 transition-all duration-300 hover:shadow-lg hover:scale-105">
                                    <div class="w-12 h-12 rounded-xl bg-red-100 group-hover/btn:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                                        <i class="fas fa-utensils text-red-600 group-hover/btn:text-white text-lg transition-colors"></i>
                                    </div>
                                    <span class="text-sm font-bold">Restoran</span>
                                </button>
                                <button onclick="findNearby('hospital')" class="group/btn relative overflow-hidden flex flex-col items-center justify-center p-4 bg-gradient-to-br from-green-50 to-green-100 hover:from-green-500 hover:to-green-600 text-green-700 hover:text-white rounded-xl border border-green-200 hover:border-green-600 transition-all duration-300 hover:shadow-lg hover:scale-105">
                                    <div class="w-12 h-12 rounded-xl bg-green-100 group-hover/btn:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                                        <i class="fas fa-hospital text-green-600 group-hover/btn:text-white text-lg transition-colors"></i>
                                    </div>
                                    <span class="text-sm font-bold">RS</span>
                                </button>
                                <button onclick="findNearby('atm')" class="group/btn relative overflow-hidden flex flex-col items-center justify-center p-4 bg-gradient-to-br from-yellow-50 to-yellow-100 hover:from-yellow-500 hover:to-yellow-600 text-yellow-700 hover:text-white rounded-xl border border-yellow-200 hover:border-yellow-600 transition-all duration-300 hover:shadow-lg hover:scale-105">
                                    <div class="w-12 h-12 rounded-xl bg-yellow-100 group-hover/btn:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                                        <i class="fas fa-money-bill-wave text-yellow-600 group-hover/btn:text-white text-lg transition-colors"></i>
                                    </div>
                                    <span class="text-sm font-bold">ATM</span>
                                </button>
                            </div>
                            <button onclick="showAIRecommendation()" class="group/ai w-full py-4 bg-gradient-to-r from-purple-600 via-pink-600 to-purple-600 hover:from-purple-700 hover:via-pink-700 hover:to-purple-700 text-white rounded-xl font-bold flex items-center justify-center transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                                <i class="fas fa-sparkles mr-2 animate-pulse"></i>
                                Rekomendasi AI Premium
                                <i class="fas fa-arrow-right ml-2 transform group-hover/ai:translate-x-1 transition-transform"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-500">
                        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 p-5">
                            <div class="flex items-center justify-between text-white">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                                        <i class="fas fa-comments text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-lg">Chat AI</h4>
                                        <p class="text-purple-100 text-xs">Tanyakan apapun</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                    <span class="text-xs font-semibold">Online</span>
                                </div>
                            </div>
                        </div>
                        <div id="chat-messagesg" class="p-5 h-72 overflow-y-auto space-y-4 bg-gradient-to-b from-gray-50 to-white">
                            <div class="flex items-start animate-fade-in">
                                <div class="w-9 h-9 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-sm font-bold mr-3 shadow-md">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-100 rounded-2xl rounded-tl-sm py-3 px-4 shadow-sm">
                                        <p class="text-sm text-gray-800">👋 Halo! Saya asisten AI untuk membantu Anda mencari lokasi di sekitar PT Lematang Coal Lestari. Apa yang bisa saya bantu?</p>
                                    </div>
                                    <span class="text-xs text-gray-400 ml-2 mt-1 inline-block">Baru saja</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 p-4 bg-gray-50">
                            <div class="flex gap-2">
                                <div class="flex-1 relative">
                                    <input type="text" id="user-input" placeholder="Ketik pesan Anda..." class="w-full pl-4 pr-12 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-white">
                                    <button class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center transition-colors">
                                        <i class="fas fa-paperclip text-gray-600 text-sm"></i>
                                    </button>
                                </div>
                                <button onclick="sendMessage()" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition-all hover:shadow-lg hover:scale-105 flex items-center gap-2">
                                    <i class="fas fa-paper-plane"></i>
                                    <span class="hidden sm:inline">Kirim</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section id="contact" class="py-20 contact-gradient text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-transparent"></div>
        <div class="absolute -top-20 -left-20 w-40 h-40 bg-blue-600 rounded-full opacity-10 animate-float"></div>
        <div class="absolute -bottom-20 -right-20 w-40 h-40 bg-blue-800 rounded-full opacity-10 animate-float" style="animation-delay: 2s;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-600/20 backdrop-blur-sm border border-blue-500/30 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-blue-400 rounded-full mr-2 animate-pulse"></span>
                    Hubungi Kami
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Mari Berbincang Bersama Kami</h2>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto">Tim kami siap membantu menjawab pertanyaan dan mendukung kebutuhan digital berkualitas tinggi</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                <div class="lg:col-span-2 space-y-8">
                    <div class="card-hover bg-gray-800/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700">
                        <h3 class="text-2xl font-bold mb-6 flex items-center">
                            <i class="fas fa-info-circle mr-3 text-blue-400"></i>
                            Informasi Kontak
                        </h3>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-blue-600 p-3 rounded-xl mr-4 flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-white text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-lg mb-1">Alamat</h4>
                                    <p class="text-blue-100">Jl. Matamerah D6, Palembang</p>
                                    <p class="text-blue-100">Sumatera Selatan, Indonesia 30129</p>
                                    <button class="mt-2 text-blue-400 hover:text-blue-300 text-sm flex items-center">
                                        <i class="fas fa-map-marked-alt mr-1"></i> Buka di Google Maps
                                    </button>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="bg-blue-600 p-3 rounded-xl mr-4 flex-shrink-0">
                                    <i class="fas fa-phone-alt text-white text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-lg mb-1">Telepon</h4>
                                    <p class="text-blue-100">+62 858 0973 5614 (Telepon Rumah)</p>
                                    <p class="text-blue-100">+62 858 0973 5614 (WhatsApp)</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="bg-blue-600 p-3 rounded-xl mr-4 flex-shrink-0">
                                    <i class="fas fa-envelope text-white text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-lg mb-1">Email</h4>
                                    <p class="text-blue-100">fathirfarhansyah24@gmail.com</p>
                                    <p class="text-blue-100">mffathir10@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-hover bg-gray-800/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700">
                        <h3 class="text-2xl font-bold mb-6 flex items-center">
                            <i class="fas fa-clock mr-3 text-blue-400"></i>
                            Jam Operasional
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                                <span class="text-blue-100">Senin - Jumat</span>
                                <span class="font-semibold">08:00 - 17:00 WIB</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                                <span class="text-blue-100">Sabtu</span>
                                <span class="font-semibold">08:00 - 14:00 WIB</span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-blue-100">Minggu & Hari Libur</span>
                                <span class="font-semibold">Tutup</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-hover bg-blue-900/30 backdrop-blur-sm p-6 rounded-2xl border border-blue-700/30">
                        <div class="flex items-start">
                            <div class="bg-blue-600 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-lg mb-1">Kontak Darurat</h4>
                                <p class="text-blue-100 text-sm mb-2">Untuk kebutuhan mendesak di luar jam operasional</p>
                                <p class="font-medium">+62 858 0973 5614 (24/7)</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <div class="lg:col-span-2 card-hover bg-gray-800/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700">
                            <h3 class="text-2xl font-bold mb-6 flex items-center">
                                <i class="fas fa-paper-plane mr-3 text-blue-400"></i>
                                Kirim Pesan
                            </h3>
                            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6" id="contactForm">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-medium mb-2 flex items-center">
                                            <i class="fas fa-user text-blue-400 mr-2 text-xs"></i>
                                            Nama Lengkap
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="name" name="name" required 
                                                class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg input-focus focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white placeholder-gray-400"
                                                placeholder="Masukkan nama lengkap">
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 hidden" id="nameCheck">
                                                <i class="fas fa-check-circle text-green-400"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label for="email" class="block text-sm font-medium mb-2 flex items-center">
                                            <i class="fas fa-envelope text-blue-400 mr-2 text-xs"></i>
                                            Alamat Email
                                        </label>
                                        <div class="relative">
                                            <input type="email" id="email" name="email" required 
                                                class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg input-focus focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white placeholder-gray-400"
                                                placeholder="nama@email.com">
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 hidden" id="emailCheck">
                                                <i class="fas fa-check-circle text-green-400"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                <div>
                                    <label for="message" class="block text-sm font-medium mb-2 flex items-center">
                                        <i class="fas fa-comment-dots text-blue-400 mr-2 text-xs"></i>
                                        Pesan
                                    </label>
                                    <textarea id="message" name="message" rows="5" required 
                                        class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-lg input-focus focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white placeholder-gray-400"
                                        placeholder="Tulis pesan detail Anda di sini..."></textarea>
                                </div>
                                
                                <div class="flex items-center">
                                    <button type="submit" class="btn-primary text-white font-semibold py-3 px-8 rounded-lg flex items-center">
                                        <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                                    </button>
                                    <div class="ml-4 text-sm text-blue-200">
                                        <i class="fas fa-clock mr-1"></i> Response time: < 24 jam
                                    </div>
                                </div>
                            </form>
                            
                            <div id="successToast" class="success-toast hidden mt-4 p-4 bg-green-600/90 backdrop-blur-sm rounded-lg text-white">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-xl mr-3"></i>
                                    <div>
                                        <p class="font-medium">Pesan Terkirim!</p>
                                        <p class="text-sm">Terima kasih telah menghubungi kami. Tim akan merespons segera.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        const contactForm = document.getElementById('contactForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const nameCheck = document.getElementById('nameCheck');
        const emailCheck = document.getElementById('emailCheck');
        const successToast = document.getElementById('successToast');
        
        nameInput.addEventListener('input', function() {
            if (nameInput.value.length > 2) {
                nameCheck.classList.remove('hidden');
            } else {
                nameCheck.classList.add('hidden');
            }
        });
        
        emailInput.addEventListener('input', function() {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailPattern.test(emailInput.value)) {
                emailCheck.classList.remove('hidden');
            } else {
                emailCheck.classList.add('hidden');
            }
        });
        

        
        function animateOnScroll() {
            const elements = document.querySelectorAll('.card-hover');
            
            elements.forEach(element => {
                const position = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if (position < screenPosition) {
                    element.style.opacity = 1;
                    element.style.transform = 'translateY(0)';
                }
            });
        }
        
        document.querySelectorAll('.card-hover').forEach(element => {
            element.style.opacity = 0;
            element.style.transform = 'translateY(20px)';
            element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        });
        
        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll();
    </script>

<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center" onclick="closeLightbox()">
    <div class="max-w-4xl max-h-full p-4">
        <img id="lightbox-img" src="" alt="" class="max-w-full max-h-full object-contain">
        <p id="lightbox-caption" class="text-white text-center mt-4"></p>
    </div>
    <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white text-4xl">&times;</button>
</div>

<script>
    let map;
    let markers = [];
    const companyLocation = { 
        lat: {{ config('services.company.latitude') }}, 
        lng: {{ config('services.company.longitude') }} 
    };

    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            zoom: 13,
            center: companyLocation,
            styles: [
                {
                    "featureType": "all",
                    "elementType": "geometry.fill",
                    "stylers": [{"weight": "2.00"}]
                },
                {
                    "featureType": "all",
                    "elementType": "geometry.stroke",
                    "stylers": [{"color": "#9c9c9c"}]
                },
                {
                    "featureType": "all",
                    "elementType": "labels.text",
                    "stylers": [{"visibility": "on"}]
                }
            ]
        });

        const companyMarker = new google.maps.Marker({
            position: companyLocation,
            map: map,
            title: 'TechTive',
            icon: {
                url: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxNiIgcj0iMTYiIGZpbGw9IiMzQjgyRjYiLz4KPHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJMMTMuMDkgOC4yNkwyMCA5TDEzLjA5IDE1Ljc0TDEyIDIyTDEwLjkxIDE1Ljc0TDQgOUwxMC45MSA4LjI2TDEyIDJaIiBmaWxsPSJ3aGl0ZSIvPgo8L3N2Zz4KPC9zdmc+',
                scaledSize: new google.maps.Size(40, 40)
            }
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `
                <div style="padding: 10px;">
                    <h3 style="margin: 0 0 10px 0; color: #1f2937;">TechTive</h3>
                    <p style="margin: 0; color: #6b7280;">Palembang, Sumatera Selatan</p>
                    <button onclick="getDirections()" style="background: #3b82f6; color: white; border: none; padding: 8px 16px; border-radius: 4px; margin-top: 10px; cursor: pointer;">Dapatkan Rute</button>
                </div>
            `
        });

        companyMarker.addListener('click', () => {
            infoWindow.open(map, companyMarker);
        });
    }

    function findNearbyPlaces(type) {

        markers.forEach(marker => marker.setMap(null));
        markers = [];

        const service = new google.maps.places.PlacesService(map);
        const request = {
            location: companyLocation,
            radius: 10000, 
            type: type
        };

        service.nearbySearch(request, (results, status) => {
            if (status === google.maps.places.PlacesServiceStatus.OK && results) {
                const topResults = results.slice(0, 5);
                
                topResults.forEach((place, index) => {
                    const marker = new google.maps.Marker({
                        position: place.geometry.location,
                        map: map,
                        title: place.name,
                        icon: {
                            url: getMarkerIcon(type),
                            scaledSize: new google.maps.Size(30, 30)
                        }
                    });

                    const infoWindow = new google.maps.InfoWindow({
                        content: `
                            <div style="padding: 10px;">
                                <h4 style="margin: 0 0 5px 0;">${place.name}</h4>
                                <p style="margin: 0 0 5px 0; color: #666;">${place.vicinity}</p>
                                <div style="margin: 5px 0;">
                                    ${place.rating ? `⭐ ${place.rating}` : ''}
                                    ${place.price_level ? ' • ' + '.repeat(place.price_level) : ''}
                                </div>
                                <button onclick="getDirectionsTo(${place.geometry.location.lat()}, ${place.geometry.location.lng()})" 
                                        style="background: #10b981; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; margin-top: 5px;">
                                    Rute ke Sini
                                </button>
                            </div>
                        `
                    });

                    marker.addListener('click', () => {
                        infoWindow.open(map, marker);
                    });

                    markers.push(marker);
                });

                // Show AI recommendation
                showAIRecommendation(topResults, type);
            }
        });
    }

    function getMarkerIcon(type) {
        const icons = {
            hotel: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxNiIgcj0iMTYiIGZpbGw9IiNGNTk5NDMiLz4KPHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTcgMTNIMTdWMTlIN1YxM1oiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0zIDEzSDdWMTlIM1YxM1oiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0zIDlIMjFWMTFIM1Y5WiIgZmlsbD0id2hpdGUiLz4KPHBhdGggZD0iTTMgNUgyMVY3SDNWNVoiIGZpbGw9IndoaXRlIi8+CjwvcGF0aD4KPC9zdmc+Cjwvc3ZnPg==',
            airport: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxNiIgcj0iMTYiIGZpbGw9IiMxMEI5ODEiLz4KPHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIxIDEyTDE5IDEwSDEzTDEyIDhWNkMxMiA1LjQ1IDExLjU1IDUgMTEgNUM5LjkgNSA5IDUuOSA5IDdWOEw4IDEwSDJMMCA5TDE0IDEyTDAgMTVMMiAxNEg4TDkgMTZWMTdDOSAxOC4xIDkuOSAxOSAxMSAxOUMxMS41NSAxOSAxMiAxOC41NSAxMiAxOFYxNkwxMyAxNEgxOUwyMSAxMloiIGZpbGw9IndoaXRlIi8+Cjwvc3ZnPgo8L3N2Zz4K',
            restaurant: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxNiIgcj0iMTYiIGZpbGw9IiNEQzI2MjYiLz4KPHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTggM0M4IDIuNDUgOC40NSAyIDkgMkMxMC4xIDIgMTEgMi45IDExIDRWN0M5IDcgOCA2IDggM1oiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0xNCA5TDE4IDJIM19MTTY3TDE0IDlaIiBmaWxsPSJ3aGl0ZSIvPgo8cGF0aCBkPSJNOSA3VjIxSDE5VjdIOU0xMCAxOEgxMVYxNkgxMFYxOFoiIGZpbGw9IndoaXRlIi8+Cjwvc3ZnPgo8L3N2Zz4K'
        };
        return icons[type] || icons.hotel;
    }

    function showAIRecommendation(places, type) {
        const typeNames = {
            hotel: 'Hotel',
            airport: 'Bandara',
            restaurant: 'Restoran'
        };

        let recommendation = `🤖 <strong>Rekomendasi AI untuk ${typeNames[type]}:</strong><br><br>`;
        
        if (places.length > 0) {
            const topPlace = places[0];
            recommendation += `📍 <strong>${topPlace.name}</strong><br>`;
            recommendation += `📍 ${topPlace.vicinity}<br>`;
            if (topPlace.rating) {
                recommendation += `⭐ Rating: ${topPlace.rating}/5<br>`;
            }
            recommendation += `<br>Dipilih berdasarkan jarak terdekat dan rating tertinggi.`;
        } else {
            recommendation += `Maaf, tidak ditemukan ${typeNames[type].toLowerCase()} di sekitar area ini.`;
        }


        addMessageToChat(recommendation, 'bot');
        

        document.getElementById('chatbot-window').classList.remove('hidden');
    }

    function getDirections() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                
                const directionsService = new google.maps.DirectionsService();
                const directionsRenderer = new google.maps.DirectionsRenderer({
                    suppressMarkers: false
                });
                directionsRenderer.setMap(map);

                directionsService.route({
                    origin: userLocation,
                    destination: companyLocation,
                    travelMode: google.maps.TravelMode.DRIVING,
                    unitSystem: google.maps.UnitSystem.METRIC
                }, (response, status) => {
                    if (status === 'OK') {
                        directionsRenderer.setDirections(response);
                        
                        const route = response.routes[0];
                        const leg = route.legs[0];
                        
                        addMessageToChat(
                            `🗺️ <strong>Rute Tercepat ke PT Lematang Coal Lestari:</strong><br><br>` +
                            `📍 Jarak: ${leg.distance.text}<br>` +
                            `⏱️ Waktu: ${leg.duration.text}<br>` +
                            `🛣️ Via: ${leg.start_address} ke ${leg.end_address}`,
                            'bot'
                        );
                        
                        document.getElementById('chatbot-window').classList.remove('hidden');
                    }
                });
            }, () => {
                alert('Gagal mendapatkan lokasi Anda. Pastikan GPS diaktifkan.');
            });
        } else {
            alert('Browser Anda tidak mendukung geolokasi.');
        }
    }

    function getDirectionsTo(lat, lng) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                
                const destination = { lat: lat, lng: lng };
                
                const directionsService = new google.maps.DirectionsService();
                const directionsRenderer = new google.maps.DirectionsRenderer();
                directionsRenderer.setMap(map);

                directionsService.route({
                    origin: userLocation,
                    destination: destination,
                    travelMode: google.maps.TravelMode.DRIVING
                }, (response, status) => {
                    if (status === 'OK') {
                        directionsRenderer.setDirections(response);
                    }
                });
            });
        }
    }

    // Initialize map when page loads
    window.onload = function() {
        initMap();
    };

    // Lightbox functions
    function openLightbox(src, caption) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox-caption').textContent = caption;
        document.getElementById('lightbox').classList.remove('hidden');
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
    }

    // Smooth scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
            }
        });
    }, observerOptions);

    // Observe all sections
    document.querySelectorAll('section').forEach(section => {
        observer.observe(section);
    });
</script>

<style>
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

    .animation-delay-300 {
        animation-delay: 0.3s;
    }

    .animation-delay-600 {
        animation-delay: 0.6s;
    }
</style>


@endsection
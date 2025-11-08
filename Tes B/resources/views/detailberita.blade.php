<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - TechTive</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .article-content {
            line-height: 1.8;
            font-size: 1.125rem;
        }
        .article-content p {
            margin-bottom: 1.5rem;
        }
        .article-content h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin: 2rem 0 1rem 0;
            color: #1f2937;
        }
        .article-content h3 {
            font-size: 1.25rem;
            font-weight: bold;
            margin: 1.5rem 0 1rem 0;
            color: #374151;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo PT Lematang Coal Lestari" class="w-11 h-11">
                    <a href="{{ url('/') }}" class="text-xl font-bold text-gray-800">
                        TechTive
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        Home
                    </a>
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                        Admin Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li>
                    <a href="{{ url('/') }}" class="hover:text-blue-600 transition-colors">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                </li>
                <li class="flex items-center">
                    <span class="mx-2">/</span>
                    <a href="{{ url('/') }}" class="hover:text-blue-600 transition-colors">News</a>
                </li>
                <li class="flex items-center">
                    <span class="mx-2">/</span>
                    <span class="text-gray-400">{{ Str::limit($news->title, 30) }}</span>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <article class="bg-white rounded-xl shadow-md overflow-hidden">
            <!-- Article Header -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            News
                        </span>
                        <span class="text-sm text-gray-500">•</span>
                        <span class="text-sm text-gray-500">{{ $news->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors" onclick="window.print()">
                            <i class="fas fa-print"></i>
                        </button>
                        <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors" onclick="shareArticle()">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
                
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ $news->title }}
                </h1>
                
                <div class="flex items-center text-sm text-gray-600">
                    <div class="flex items-center mr-4">
                        <i class="fas fa-calendar mr-2"></i>
                        {{ $news->created_at->format('F j, Y') }}
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2"></i>
                        {{ $news->created_at->format('g:i A') }}
                    </div>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="relative">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" 
                     class="w-full h-64 md:h-96 object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-20"></div>
            </div>

            <!-- Article Content -->
            <div class="p-6 md:p-8">
                <div class="article-content text-gray-700">
                    {!! nl2br(e($news->content)) !!}
                </div>
                
                <!-- Tags and Social Share -->
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-600">Share:</span>
                            <div class="flex space-x-2">
                                <a href="#" class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors">
                                    <i class="fab fa-facebook-f text-xs"></i>
                                </a>
                                <a href="#" class="w-8 h-8 bg-blue-400 text-white rounded-full flex items-center justify-center hover:bg-blue-500 transition-colors">
                                    <i class="fab fa-twitter text-xs"></i>
                                </a>
                                <a href="#" class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors">
                                    <i class="fab fa-pinterest text-xs"></i>
                                </a>
                                <a href="#" class="w-8 h-8 bg-gray-800 text-white rounded-full flex items-center justify-center hover:bg-gray-900 transition-colors">
                                    <i class="fab fa-linkedin-in text-xs"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-600">Reading Time:</span>
                            <span class="text-sm text-gray-500">~{{ calculateReadingTime($news->content) }} min read</span>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related News -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Related News</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @php
                    $relatedNews = \App\Models\News::where('id', '!=', $news->id)
                        ->latest()
                        ->take(2)
                        ->get();
                @endphp
                
                @forelse($relatedNews as $related)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover-lift">
                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" 
                         class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                            <a href="{{ url('/news/' . $related->slug) }}" class="hover:text-blue-600 transition-colors">
                                {{ $related->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                            {{ Str::limit(strip_tags($related->content), 100) }}
                        </p>
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>{{ $related->created_at->diffForHumans() }}</span>
                            <a href="{{ route('detailnews', ['id' => $related->id]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                Read More →
                            </a>
                        </div>
                    </div>
                </article>
                @empty
                <div class="col-span-full text-center py-8">
                    <i class="fas fa-newspaper text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No related articles found</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Newsletter Subscription -->
        <div class="mt-12 bg-gradient-to-r from-blue-600 to-purple-700 rounded-xl p-8 text-center text-white">
            <h2 class="text-2xl font-bold mb-4">Stay Updated</h2>
            <p class="mb-6 opacity-90">Subscribe to our newsletter to get the latest news and updates</p>
            <form class="max-w-md mx-auto flex gap-2">
                <input type="email" placeholder="Enter your email" 
                       class="flex-1 px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-white focus:ring-opacity-50">
                <button type="submit" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    Subscribe
                </button>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">{{ config('app.name') }}</h3>
                    <p class="text-gray-400">Bringing you the latest news and updates from around the world.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/') }}" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ url('/news') }}" class="text-gray-400 hover:text-white transition-colors">News</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Connect With Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function shareArticle() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ $news->title }}',
                    text: '{{ Str::limit(strip_tags($news->content), 100) }}',
                    url: window.location.href
                })
                .catch(console.error);
            } else {
                alert('Web Share API not supported in your browser');
            }
        }

        function calculateReadingTime(content) {
            const wordsPerMinute = 200;
            const words = content.split(/\s+/).length;
            return Math.ceil(words / wordsPerMinute);
        }

        // Add reading time to the page
        document.addEventListener('DOMContentLoaded', function() {
            const content = `{{ $news->content }}`;
            const readingTime = calculateReadingTime(content);
            document.querySelector('[reading-time]').textContent = readingTime;
        });
    </script>
</body>
</html>
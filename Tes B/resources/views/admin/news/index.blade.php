@extends('admin.layouts.admin')

@section('title', 'Manajemen Berita')

@section('content')
<div class="container-fluid px-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Artikel Berita</h2>
        <a href="{{ route('admin.news.create') }}" class="mt-4 md:mt-0 inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
            <i class="fas fa-plus-circle mr-2"></i> Buat Artikel Baru
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-blue-100 text-blue-500 mr-4">
                    <i class="fas fa-newspaper text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Artikel</p>
                    <h3 class="text-2xl font-bold">{{ $news->total() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-green-100 text-green-500 mr-4">
                    <i class="fas fa-eye text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Dipublikasikan Bulan Ini</p>
                    <h3 class="text-2xl font-bold">{{ \App\Models\News::whereMonth('created_at', now()->month)->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-purple-100 text-purple-500 mr-4">
                    <i class="fas fa-calendar text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Artikel Terbaru</p>
                    <h3 class="text-lg font-bold">
                        @if($latest = \App\Models\News::latest()->first())
                            {{ $latest->created_at->diffForHumans() }}
                        @else
                            Tidak ada artikel
                        @endif
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <div class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
            <div class="flex-1">
                <div class="relative">
                    <input type="text" id="search-news" placeholder="Search news articles..." 
                        class="pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full">
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
            </div>
            <div class="flex space-x-2">
                <select id="filter-sort" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full md:w-auto">
                    <option value="newest">Terbaru Terlebih Dahulu</option>
                    <option value="oldest">Tertua Terlebih Dahulu</option>
                    <option value="az">A-Z</option>
                    <option value="za">Z-A</option>
                </select>
                <button class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- News Grid/List View Toggle -->
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-700">Semua Artikel</h3>
        <div class="flex space-x-2">
            <button id="grid-view" class="p-2 rounded-lg bg-blue-100 text-blue-600">
                <i class="fas fa-th-large"></i>
            </button>
            <button id="list-view" class="p-2 rounded-lg text-gray-400 hover:bg-gray-100">
                <i class="fas fa-list"></i>
            </button>
        </div>
    </div>

    <!-- News Articles - Grid View -->
    <div id="news-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($news as $article)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300 news-card">
            <div class="relative">
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" 
                    class="w-full h-48 object-cover">
                <div class="absolute top-3 right-3">
                    <span class="px-2.5 py-1 bg-blue-600 text-white text-xs font-medium rounded-full">
                        {{ $article->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $article->title }}</h3>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit(strip_tags($article->content), 120) }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">Slug: {{ $article->slug }}</span>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.news.show', $article) }}" 
                           class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                           title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.news.edit', $article) }}" 
                           class="text-green-600 hover:text-green-800 p-1.5 rounded-lg hover:bg-green-50 transition-colors"
                           title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.news.destroy', $article) }}" method="POST" class="inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-800 p-1.5 rounded-lg hover:bg-red-50 transition-colors"
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                <div class="flex flex-col items-center justify-center text-gray-400 py-4">
                    <i class="fas fa-newspaper text-5xl mb-4"></i>
                    <p class="text-xl font-medium mb-2">Belum ada artikel berita</p>
                    <p class="text-sm mb-4">Mulailah dengan membuat artikel berita pertama Anda</p>
                    <a href="{{ route('admin.news.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus-circle mr-2"></i> Buat Artikel Baru
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- News Articles - List View (Hidden by default) -->
    <div id="news-list" class="hidden bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Artikel</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($news as $article)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ Str::limit($article->title, 50) }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit(strip_tags($article->content), 60) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $article->slug }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $article->created_at->format('M j, Y') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.news.show', $article) }}" class="text-blue-600 hover:text-blue-900">Lihat</a>
                            <a href="{{ route('admin.news.edit', $article) }}" class="text-green-600 hover:text-green-900">Ubah</a>
                            <form action="{{ route('admin.news.destroy', $article) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($news->hasPages())
    <div class="mt-6 bg-white px-4 py-3 rounded-xl shadow-sm">
        {{ $news->links() }}
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // View toggle functionality
    const gridViewBtn = document.getElementById('grid-view');
    const listViewBtn = document.getElementById('list-view');
    const newsGrid = document.getElementById('news-grid');
    const newsList = document.getElementById('news-list');

    gridViewBtn.addEventListener('click', function() {
        newsGrid.classList.remove('hidden');
        newsList.classList.add('hidden');
        gridViewBtn.classList.add('bg-blue-100', 'text-blue-600');
        listViewBtn.classList.remove('bg-blue-100', 'text-blue-600');
        listViewBtn.classList.add('text-gray-400', 'hover:bg-gray-100');
    });

    listViewBtn.addEventListener('click', function() {
        newsGrid.classList.add('hidden');
        newsList.classList.remove('hidden');
        listViewBtn.classList.add('bg-blue-100', 'text-blue-600');
        gridViewBtn.classList.remove('bg-blue-100', 'text-blue-600');
        gridViewBtn.classList.add('text-gray-400', 'hover:bg-gray-100');
    });

    // Search functionality
    const searchInput = document.getElementById('search-news');
    const newsCards = document.querySelectorAll('.news-card');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        newsCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const content = card.querySelector('p').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || content.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Sort functionality
    const filterSort = document.getElementById('filter-sort');
    
    filterSort.addEventListener('change', function() {
        // This would typically reload the page with sort parameters
        window.location.href = "{{ route('admin.news.index') }}?sort=" + this.value;
    });

    // Animation for new articles
    const cards = document.querySelectorAll('.news-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fade-in');
    });
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.animate-fade-in {
    animation: fadeIn 0.6s ease-out forwards;
    opacity: 0;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.news-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.news-card:hover {
    transform: translateY(-5px);
}
</style>
@endsection
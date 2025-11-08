@extends('admin.layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')
<div class="container-fluid px-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Katalog Produk</h2>
        <a href="{{ route('admin.products.create') }}" class="mt-4 md:mt-0 inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white hover:from-purple-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
            <i class="fas fa-plus-circle mr-2"></i> Tambahkan Produk Baru
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-purple-100 text-purple-500 mr-4">
                    <i class="fas fa-box text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <h3 class="text-2xl font-bold">{{ $products->total() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-blue-100 text-blue-500 mr-4">
                    <i class="fas fa-eye text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Baru Ditambahkan</p>
                    <h3 class="text-2xl font-bold">{{ \App\Models\Product::whereDate('created_at', today())->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-green-100 text-green-500 mr-4">
                    <i class="fas fa-star text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Unggulan</p>
                    <h3 class="text-2xl font-bold">0</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-orange-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-orange-100 text-orange-500 mr-4">
                    <i class="fas fa-calendar text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Terakhir Diperbarui</p>
                    <h3 class="text-lg font-bold">
                        @if($latest = \App\Models\Product::latest()->first())
                            {{ $latest->updated_at->diffForHumans() }}
                        @else
                            Tidak pernah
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
                    <input type="text" id="search-products" placeholder="Cari Produk..." 
                        class="pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 w-full"
                        value="{{ request('search') }}">
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
            </div>
            <div class="flex space-x-2">
                <select id="filter-sort" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 w-full md:w-auto">
                    <option value="newest">Terbaru Terlebih Dahulu</option>
                    <option value="oldest">Tertua Terlebih Dahulu</option>
                    <option value="az">A-Z</option>
                    <option value="za">Z-A</option>
                </select>
                <button class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="fas fa-filter"></i>
                </button>
                <button class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors" id="toggle-view">
                    <i class="fas fa-th-large"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Products Grid View -->
    <div id="products-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $product)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 product-card group">
            <div class="relative overflow-hidden">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                    class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                <div class="absolute top-3 right-3">
                    <span class="px-2.5 py-1 bg-purple-600 text-white text-xs font-medium rounded-full">
                        Baru
                    </span>
                </div>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center">
                    <div class="opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 space-x-2">
                        <a href="{{ route('admin.products.show', $product) }}" 
                           class="bg-white p-2 rounded-full shadow-md hover:bg-gray-100 transition-colors"
                           title="View">
                            <i class="fas fa-eye text-purple-600"></i>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" 
                           class="bg-white p-2 rounded-full shadow-md hover:bg-gray-100 transition-colors"
                           title="Edit">
                            <i class="fas fa-edit text-blue-600"></i>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-white p-2 rounded-full shadow-md hover:bg-gray-100 transition-colors"
                                    title="Delete">
                                <i class="fas fa-trash text-red-600"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-1">{{ $product->name }}</h3>
                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">Diperbarui {{ $product->updated_at->diffForHumans() }}</span>
                    <div class="flex space-x-1">
                        <a href="{{ route('admin.products.show', $product) }}" 
                           class="text-purple-600 hover:text-purple-800 p-1.5 rounded-lg hover:bg-purple-50 transition-colors"
                           title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" 
                           class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                           title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                <div class="flex flex-col items-center justify-center text-gray-400 py-4">
                    <i class="fas fa-box-open text-5xl mb-4"></i>
                    <p class="text-xl font-medium mb-2">Belum ada produk</p>
                    <p class="text-sm mb-4">Mulai membangun katalog produk Anda</p>
                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="fas fa-plus-circle mr-2"></i> Tambahkan Produk Pertama
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Products Table View (Hidden by default) -->
    <div id="products-table" class="hidden bg-white rounded-xl shadow-sm overflow-hidden mt-6">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Terakhir diperbarui</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($products as $product)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded object-cover" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900 max-w-xs truncate">{{ $product->description }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $product->updated_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.products.show', $product) }}" class="text-purple-600 hover:text-purple-900 p-1.5 rounded-lg hover:bg-purple-50 transition-colors">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:text-blue-900 p-1.5 rounded-lg hover:bg-blue-50 transition-colors">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 p-1.5 rounded-lg hover:bg-red-50 transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="mt-6 bg-white px-4 py-3 rounded-xl shadow-sm">
        {{ $products->links() }}
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // View toggle functionality
    const toggleViewBtn = document.getElementById('toggle-view');
    const productsGrid = document.getElementById('products-grid');
    const productsTable = document.getElementById('products-table');
    let isGridView = true;

    toggleViewBtn.addEventListener('click', function() {
        isGridView = !isGridView;
        
        if (isGridView) {
            productsGrid.classList.remove('hidden');
            productsTable.classList.add('hidden');
            toggleViewBtn.innerHTML = '<i class="fas fa-th-large"></i>';
        } else {
            productsGrid.classList.add('hidden');
            productsTable.classList.remove('hidden');
            toggleViewBtn.innerHTML = '<i class="fas fa-list"></i>';
        }
    });

    // Search functionality
    const searchInput = document.getElementById('search-products');
    const productCards = document.querySelectorAll('.product-card');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        productCards.forEach(card => {
            const name = card.querySelector('h3').textContent.toLowerCase();
            const description = card.querySelector('p').textContent.toLowerCase();
            
            if (name.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Sort functionality
    const filterSort = document.getElementById('filter-sort');
    
    filterSort.addEventListener('change', function() {
        window.location.href = "{{ route('admin.products.index') }}?sort=" + this.value;
    });

    // Animation for product cards
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fade-in');
    });

    // Quick actions with keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey || e.metaKey) {
            switch(e.key) {
                case 'n':
                    e.preventDefault();
                    window.location.href = "{{ route('admin.products.create') }}";
                    break;
                case 'f':
                    e.preventDefault();
                    searchInput.focus();
                    break;
            }
        }
    });
});
</script>

<style>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.animate-fade-in {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
    transform: translateY(20px);
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
}

.delete-form {
    display: inline;
}

/* Custom scrollbar for table */
#products-table::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

#products-table::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

#products-table::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

#products-table::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
@endsection
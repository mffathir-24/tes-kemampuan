@extends('admin.layouts.admin')

@section('title', $product->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('admin.products.index') }}" class="text-purple-600 hover:text-purple-800 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-800">Detail Produk</h2>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.products.edit', $product) }}" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors flex items-center">
                    <i class="fas fa-edit mr-1"></i> Ubah
                </a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-3 py-1.5 rounded-lg text-sm font-medium bg-red-100 text-red-700 hover:bg-red-200 transition-colors flex items-center">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Product Image -->
                <div class="lg:order-2">
                    <div class="rounded-lg overflow-hidden shadow-lg">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             class="w-full h-64 lg:h-80 object-cover">
                    </div>
                </div>

                <!-- Product Details -->
                <div class="lg:order-1 space-y-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                        <div class="flex items-center text-sm text-gray-500">
                            <span class="mr-4"><i class="fas fa-calendar mr-1"></i> {{ $product->created_at->format('F j, Y') }}</span>
                            <span><i class="fas fa-clock mr-1"></i> {{ $product->created_at->format('g:i A') }}</span>
                        </div>
                    </div>

                    <div class="prose max-w-none">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <!-- Metadata -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">Informasi Produk</h3>
                        <div class="grid grid-cols-1 gap-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Dibuat:</span>
                                <span class="text-gray-900 font-medium">{{ $product->created_at->format('M j, Y \\a\\t g:i A') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Terakhir diperbarui:</span>
                                <span class="text-gray-900 font-medium">{{ $product->updated_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                    Active
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between">
            <div>
                <a href="{{ route('admin.products.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Produk
                </a>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.products.edit', $product) }}" 
                   class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition">
                    <i class="fas fa-edit mr-2"></i> Ubah Produk
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.prose {
    max-width: none;
}

.prose p {
    margin-bottom: 0;
}

.shadow-lg {
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.transition {
    transition: all 0.2s ease-in-out;
}

.bg-gradient-to-r {
    background-image: linear-gradient(to right, var(--tw-gradient-stops));
}
</style>
@endsection
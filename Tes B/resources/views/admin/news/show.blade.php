@extends('admin.layouts.admin')

@section('title', $news->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('admin.news.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-800">Detail Artikel</h2>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.news.edit', $news) }}" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium bg-green-100 text-green-700 hover:bg-green-200 transition-colors flex items-center">
                    <i class="fas fa-edit mr-1"></i> Ubah
                </a>
                <form action="{{ route('admin.news.destroy', $news) }}" method="POST" class="inline delete-form">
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
            <!-- Article Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $news->title }}</h1>
                <div class="flex items-center text-sm text-gray-500">
                    <span class="mr-4"><i class="fas fa-calendar mr-1"></i> {{ $news->created_at->format('F j, Y') }}</span>
                    <span><i class="fas fa-clock mr-1"></i> {{ $news->created_at->format('g:i A') }}</span>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="mb-6">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" 
                     class="w-full h-64 object-cover rounded-lg shadow-md">
            </div>

            <!-- Article Content -->
            <div class="prose max-w-none mb-6">
                {!! nl2br(e($news->content)) !!}
            </div>

            <!-- Metadata -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-sm font-medium text-gray-700 mb-3">Informasi Artikel</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-gray-600">Slug:</span>
                        <span class="text-gray-900 ml-2 font-mono">{{ $news->slug }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-600">Dibuat:</span>
                        <span class="text-gray-900 ml-2">{{ $news->created_at->format('M j, Y \\a\\t g:i A') }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-600">Terakhir Diperbarui:</span>
                        <span class="text-gray-900 ml-2">{{ $news->updated_at->format('M j, Y \\a\\t g:i A') }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-600">URL:</span>
                        <a href="{{ url('/detailnews/' . $news->id) }}" target="_blank" 
                           class="text-blue-600 hover:text-blue-800 ml-2 truncate">
                            {{ url('/detailnews/' . $news->slug) }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between">
            <div>
                <a href="{{ url('/news/' . $news->slug) }}" target="_blank" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    <i class="fas fa-external-link-alt mr-2"></i> Lihat Langsung
                </a>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.news.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    Kembali ke Daftar
                </a>
                <a href="{{ route('admin.news.edit', $news) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    <i class="fas fa-edit mr-2"></i> Sunting Artikel
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
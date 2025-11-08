@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="rounded-full p-3 bg-blue-100 text-blue-500 mr-4">
            <i class="fas fa-images text-xl"></i>
        </div>
        <div>
            <h3 class="text-sm text-gray-500">Total Galeri</h3>
            <p class="text-2xl font-bold">{{ $stats['galleries'] }}</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="rounded-full p-3 bg-green-100 text-green-500 mr-4">
            <i class="fas fa-envelope text-xl"></i>
        </div>
        <div>
            <h3 class="text-sm text-gray-500">Total Pesan</h3>
            <p class="text-2xl font-bold">{{ $stats['messages'] }}</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="rounded-full p-3 bg-red-100 text-red-500 mr-4">
            <i class="fas fa-envelope-open text-xl"></i>
        </div>
        <div>
            <h3 class="text-sm text-gray-500">Pesan Belum Dibaca</h3>
            <p class="text-2xl font-bold">{{ $stats['unread_messages'] }}</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="rounded-full p-3 bg-purple-100 text-purple-500 mr-4">
            <i class="fas fa-newspaper text-xl"></i>
        </div>
        <div>
            <h3 class="text-sm text-gray-500">Artikel Berita</h3>
            <p class="text-2xl font-bold">{{ $stats['news'] }}</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 flex items-center">
        <div class="rounded-full p-3 bg-yellow-100 text-yellow-500 mr-4">
            <i class="fas fa-box text-xl"></i>
        </div>
        <div>
            <h3 class="text-sm text-gray-500">Produk</h3>
            <p class="text-2xl font-bold">{{ $stats['products'] }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Messages -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold">Pesan Terbaru</h2>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentMessages as $message)
            <div class="p-4 hover:bg-gray-50 {{ !$message->is_read ? 'bg-blue-50' : '' }}">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-medium">{{ $message->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $message->email }}</p>
                        <p class="text-sm mt-1 truncate">{{ Str::limit($message->message, 60) }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                        @if(!$message->is_read)
                        <span class="ml-2 inline-block h-2 w-2 rounded-full bg-blue-500"></span>
                        @endif
                    </div>
                </div>
                <div class="mt-2 flex space-x-2">
                    <a href="{{ route('admin.messages.show', $message) }}" class="text-xs text-blue-600 hover:text-blue-800">Lihat</a>
                    <form action="{{ route('admin.messages.toggle-read', $message) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs text-gray-600 hover:text-gray-800">
                            {{ $message->is_read ? 'Tandai sebagai Sudah Dibaca' : 'Tandai sebagai Belum Dibaca' }}
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="p-4 text-center text-gray-500">
                Tidak ada pesan yang ditemukan.
            </div>
            @endforelse
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            <a href="{{ route('admin.messages.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">Lihat semua pesan</a>
        </div>
    </div>
    
    <!-- Recent News -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold">Berita Terbaru</h2>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentNews as $news)
            <div class="p-4 hover:bg-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-medium">{{ $news->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit(strip_tags($news->content), 80) }}</p>
                    </div>
                    <span class="text-xs text-gray-500">{{ $news->created_at->diffForHumans() }}</span>
                </div>
                <div class="mt-2">
                    <a href="{{ route('admin.news.show', $news) }}" class="text-xs text-blue-600 hover:text-blue-800">Lihat</a>
                </div>
            </div>
            @empty
            <div class="p-4 text-center text-gray-500">
                Tidak ada artikel berita yang ditemukan.
            </div>
            @endforelse
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            <a href="{{ route('admin.news.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">Lihat semua berita</a>
        </div>
    </div>
</div>
@endsection
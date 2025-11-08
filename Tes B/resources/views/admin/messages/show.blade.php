@extends('admin.layouts.admin')

@section('title', 'View Message')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Message Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('admin.messages.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-800">Detail Pesan</h2>
            </div>
            <div class="flex items-center space-x-2">
                <form action="{{ route('admin.messages.toggle-read', $message) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="px-3 py-1.5 rounded-lg text-sm font-medium flex items-center
                                {{ $message->is_read ? 'bg-gray-100 text-gray-700 hover:bg-gray-200' : 'bg-blue-100 text-blue-700 hover:bg-blue-200' }}">
                        @if($message->is_read)
                        <i class="fas fa-envelope mr-1"></i> Tandai Belum dibaca
                        @else
                        <i class="fas fa-envelope-open mr-1"></i> Tandai Sudah dibaca
                        @endif
                    </button>
                </form>
                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-3 py-1.5 rounded-lg text-sm font-medium bg-red-100 text-red-700 hover:bg-red-200 flex items-center">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Message Content -->
        <div class="px-6 py-4">
            <!-- Sender Info -->
            <div class="flex items-start space-x-4 mb-6">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-blue-600 font-medium text-lg">{{ strtoupper(substr($message->name, 0, 1)) }}</span>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $message->name }}</h3>
                        <span class="text-sm text-gray-500">{{ $message->created_at->format('M j, Y \\a\\t g:i A') }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ $message->email }}</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                        @if($message->category == 'general') bg-blue-100 text-blue-800
                        @elseif($message->category == 'support') bg-purple-100 text-purple-800
                        @elseif($message->category == 'feedback') bg-green-100 text-green-800
                        @elseif($message->category == 'complaint') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($message->category) }}
                    </span>
                </div>
            </div>

            <!-- Message Body -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h4 class="text-sm font-medium text-gray-500 mb-2">Pesan</h4>
                <div class="prose max-w-none text-gray-800">
                    {{ $message->message }}
                </div>
            </div>

            <!-- Message Metadata -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <h4 class="font-medium text-gray-500 mb-1">Diterima</h4>
                    <p class="text-gray-900">{{ $message->created_at->format('F j, Y, g:i a') }}</p>
                </div>
                <div>
                    <h4 class="font-medium text-gray-500 mb-1">Status</h4>
                    <p class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $message->is_read ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $message->is_read ? 'Read' : 'Unread' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between">
            <div>
                <a href="mailto:{{ $message->email }}?subject=Re: Your message from {{ config('app.name') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition">
                    <i class="fas fa-reply mr-2"></i> Reply
                </a>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.messages.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition">
                    Kembali ke Kotak Masuk
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation to adjacent messages -->
    <div class="mt-6 flex justify-between">
        @if($previousMessage)
        <a href="{{ route('admin.messages.show', $previousMessage) }}" 
           class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition">
            <i class="fas fa-chevron-left mr-2"></i> Sebelumnya
        </a>
        @else
        <div></div>
        @endif

        @if($nextMessage)
        <a href="{{ route('admin.messages.show', $nextMessage) }}" 
           class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition">
            Selanjutnya <i class="fas fa-chevron-right ml-2"></i>
        </a>
        @else
        <div></div>
        @endif
    </div>
</div>
@endsection
@extends('admin.layouts.admin')

@section('title', 'Message Management')

@section('content')
<div class="container-fluid px-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Kotak Masuk Pesan</h2>
        <div class="flex items-center space-x-2 mt-4 md:mt-0">
            <div class="relative">
                <input type="text" id="search-messages" placeholder="Cari Pesan..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full md:w-64">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            <div class="relative">
                <select id="filter-category" class="pl-10 pr-8 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none w-full md:w-48">
                    <option value="">Semua Kategori</option>
                    <option value="general">Pertanyaan Umum</option>
                    <option value="support">Dukungan</option>
                    <option value="feedback">Umpan balik</option>
                    <option value="complaint">Keluhan</option>
                    <option value="other">Lainnya</option>
                </select>
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <i class="fas fa-filter"></i>
                </div>
                <div class="absolute right-2 top-2.5 text-gray-400 pointer-events-none">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-blue-100 text-blue-500 mr-4">
                    <i class="fas fa-envelope text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Pesan</p>
                    <h3 class="text-2xl font-bold">{{ $messages->total() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-red-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-red-100 text-red-500 mr-4">
                    <i class="fas fa-envelope-open text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pesan Belum dibaca</p>
                    <h3 class="text-2xl font-bold">{{ $unreadCount = \App\Models\Message::where('is_read', false)->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-green-100 text-green-500 mr-4">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pesan dibaca</p>
                    <h3 class="text-2xl font-bold">{{ $messages->total() - $unreadCount }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="rounded-full p-3 bg-purple-100 text-purple-500 mr-4">
                    <i class="fas fa-layer-group text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Kategori</p>
                    <h3 class="text-2xl font-bold">5</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <span>Dari</span>
                                <button class="ml-1 sort-button" data-sort="name">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <span>Email</span>
                                <button class="ml-1 sort-button" data-sort="email">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tinjauan Pesan
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <span>Tanggal</span>
                                <button class="ml-1 sort-button" data-sort="date">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="messages-table-body">
                    @forelse($messages as $message)
                    <tr class="message-row hover:bg-gray-50 transition-colors duration-150 {{ !$message->is_read ? 'bg-blue-50' : '' }}" 
                        data-category="{{ $message->category }}" data-read="{{ $message->is_read ? 'true' : 'false' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        <span class="text-blue-600 font-medium">{{ strtoupper(substr($message->name, 0, 1)) }}</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $message->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $message->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($message->category == 'general') bg-blue-100 text-blue-800
                                @elseif($message->category == 'support') bg-purple-100 text-purple-800
                                @elseif($message->category == 'feedback') bg-green-100 text-green-800
                                @elseif($message->category == 'complaint') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($message->category) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 truncate max-w-xs">{{ Str::limit($message->message, 60) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $message->created_at->format('M j, Y') }}</div>
                            <div class="text-xs text-gray-400">{{ $message->created_at->format('g:i A') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($message->is_read)
                            <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Dibaca
                            </span>
                            @else
                            <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Belum Dibaca
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.messages.show', $message) }}" 
                                   class="text-blue-600 hover:text-blue-900 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                                   title="View Message">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.messages.toggle-read', $message) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="text-gray-600 hover:text-gray-900 p-1.5 rounded-lg hover:bg-gray-50 transition-colors"
                                            title="{{ $message->is_read ? 'Mark as Unread' : 'Mark as Read' }}">
                                        @if($message->is_read)
                                        <i class="fas fa-envelope"></i>
                                        @else
                                        <i class="fas fa-envelope-open"></i>
                                        @endif
                                    </button>
                                </form>
                                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-900 p-1.5 rounded-lg hover:bg-red-50 transition-colors"
                                            title="Delete Message">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400 py-4">
                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                <p class="text-lg font-medium">Tidak ada pesan yang ditemukan</p>
                                <p class="text-sm">Semua pesan akan muncul di sini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($messages->hasPages())
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $messages->links() }}
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('search-messages');
    const filterCategory = document.getElementById('filter-category');
    const messageRows = document.querySelectorAll('.message-row');
    
    function filterMessages() {
        const searchTerm = searchInput.value.toLowerCase();
        const categoryValue = filterCategory.value;
        
        messageRows.forEach(row => {
            const name = row.querySelector('.text-sm.font-medium').textContent.toLowerCase();
            const email = row.querySelector('.text-sm.text-gray-900').textContent.toLowerCase();
            const message = row.querySelector('.truncate').textContent.toLowerCase();
            const category = row.getAttribute('data-category');
            const isRead = row.getAttribute('data-read');
            
            const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm) || message.includes(searchTerm);
            const matchesCategory = categoryValue === '' || category === categoryValue;
            
            if (matchesSearch && matchesCategory) {
                row.style.display = 'table-row';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    searchInput.addEventListener('input', filterMessages);
    filterCategory.addEventListener('change', filterMessages);
    
    // Sort functionality
    const sortButtons = document.querySelectorAll('.sort-button');
    let currentSort = {
        column: 'date',
        direction: 'desc'
    };
    
    sortButtons.forEach(button => {
        button.addEventListener('click', function() {
            const column = this.getAttribute('data-sort');
            
            if (currentSort.column === column) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.column = column;
                currentSort.direction = 'asc';
            }
            
            // Update UI to show current sort
            sortButtons.forEach(btn => {
                btn.innerHTML = '<i class="fas fa-sort"></i>';
            });
            
            this.innerHTML = currentSort.direction === 'asc' 
                ? '<i class="fas fa-sort-up"></i>' 
                : '<i class="fas fa-sort-down"></i>';
            
            // Here you would typically reload the page with sort parameters
            // or implement client-side sorting for better UX
            window.location.href = "{{ route('admin.messages.index') }}?sort=" + column + "&direction=" + currentSort.direction;
        });
    });
    
    // Highlight new rows animation
    document.querySelectorAll('tr.message-row:not([data-read="true"])').forEach(row => {
        row.classList.add('animate-pulse');
        setTimeout(() => {
            row.classList.remove('animate-pulse');
        }, 3000);
    });
});
</script>

<style>
.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}

.sort-button {
    background: none;
    border: none;
    cursor: pointer;
    color: #6b7280;
}

.sort-button:hover {
    color: #374151;
}

.delete-form {
    display: inline;
}
</style>
@endsection
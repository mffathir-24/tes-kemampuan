@extends('admin.layouts.admin')

@section('title', 'AI Assistant - Admin Panel')

@section('content')
<div class="container-fluid px-6 py-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">AI Assistant</h1>
            <p class="text-gray-600">Asisten virtual untuk membantu tugas administratif</p>
        </div>
        <div class="flex items-center space-x-3">
            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                <span class="w-2 h-2 bg-green-500 rounded-full inline-block mr-2"></span>
                Online
            </span>
            <button onclick="resetChat()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-sm">
                Reset Chat
            </button>
        </div>
    </div>

    <!-- Full Page Chatbot -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-purple-800 text-white p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">AI Assistant Admin</h2>
                        <p class="text-purple-200 text-sm">Siap membantu tugas administratif Anda 24/7</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-purple-200">Response Time</div>
                    <div class="text-lg font-bold">< 1 detik</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-purple-50 p-4 border-b">
            <h3 class="text-sm font-semibold text-purple-800 mb-3">Quick Actions:</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <button onclick="fullPageQuickAction('produk')" class="bg-white text-purple-700 p-3 rounded-lg border border-purple-200 hover:bg-purple-50 transition-all duration-200 flex items-center space-x-2 group">
                    <span class="text-lg">📦</span>
                    <span class="text-sm font-medium">Kelola Produk</span>
                </button>
                <button onclick="fullPageQuickAction('laporan')" class="bg-white text-purple-700 p-3 rounded-lg border border-purple-200 hover:bg-purple-50 transition-all duration-200 flex items-center space-x-2 group">
                    <span class="text-lg">📊</span>
                    <span class="text-sm font-medium">Kelola Berita</span>
                </button>
                <button onclick="fullPageQuickAction('user')" class="bg-white text-purple-700 p-3 rounded-lg border border-purple-200 hover:bg-purple-50 transition-all duration-200 flex items-center space-x-2 group">
                    <span class="text-lg">👥</span>
                    <span class="text-sm font-medium">Manajemen User</span>
                </button>
                <button onclick="fullPageQuickAction('statistik')" class="bg-white text-purple-700 p-3 rounded-lg border border-purple-200 hover:bg-purple-50 transition-all duration-200 flex items-center space-x-2 group">
                    <span class="text-lg">📈</span>
                    <span class="text-sm font-medium">Data Statistik</span>
                </button>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="flex flex-col h-[600px]">
            <div id="fullpage-chat-messages" class="flex-1 p-6 overflow-y-auto bg-gray-50 flex flex-col space-y-4">
                <div class="flex justify-start">
                    <div class="bg-white border border-purple-200 p-4 rounded-lg rounded-bl-none max-w-2xl shadow-sm">
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-purple-600">AI Assistant</span>
                        </div>
                        <p class="text-gray-700">Halo Admin! 👋 Selamat datang di halaman AI Assistant. Saya siap membantu Anda dengan berbagai tugas administratif seperti manajemen produk, generate laporan, statistik, dan lainnya. Ada yang bisa saya bantu?</p>
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-6 bg-white border-t">
                <div class="flex space-x-4">
                    <input 
                        type="text" 
                        id="fullpage-chat-input" 
                        placeholder="Ketik pertanyaan Anda tentang sistem admin..." 
                        class="flex-1 px-6 py-4 border border-gray-300 rounded-xl text-base focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    >
                    <button 
                        id="fullpage-send-message" 
                        class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-4 rounded-xl transition-all duration-200 flex items-center space-x-2 font-semibold"
                    >
                        <span>Kirim</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
                <div class="mt-3 text-xs text-gray-500 text-center">
                    AI Assistant dapat membantu dengan pertanyaan tentang produk, laporan, users, dan statistik sistem
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Full Page Chatbot Functionality
function fullPageQuickAction(action) {
    const actions = {
        'produk': 'Bagaimana cara menambah produk baru di sistem?',
        'laporan': 'Bagaimana cara mengelola berita?',
        'user': 'Bagaimana mengatur permissions untuk user baru?',
        'statistik': 'Tampilkan statistik penjualan terkini'
    };
    
    const input = document.getElementById('fullpage-chat-input');
    if (input && actions[action]) {
        input.value = actions[action];
        fullPageSendMessage();
    }
}

function fullPageSendMessage() {
    const input = document.getElementById('fullpage-chat-input');
    const message = input.value.trim();
    if (!message) return;

    // Add user message
    addFullPageMessage(message, 'user');
    input.value = '';

    // Show typing indicator
    const typingDiv = addFullPageTyping();

    // Coba proses secara lokal dulu
    const localResponse = processAdminQueryLocal(message);
    
    if (localResponse.found) {
        // Jika ditemukan jawaban lokal
        setTimeout(() => {
            if (typingDiv && typingDiv.parentNode) {
                typingDiv.remove();
            }
            addFullPageMessage(localResponse.message, 'bot');
        }, 1500);
    } else {
        // Jika tidak ditemukan, kirim ke server API
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 detik timeout

        fetch('/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message }),
            signal: controller.signal
        })
        .then(res => {
            clearTimeout(timeoutId);
            
            console.log('Full Page Response status:', res.status); // Debug log
            
            // Cek apakah response OK (200-299)
            if (!res.ok) {
                throw new Error(`Server error: ${res.status}`);
            }
            return res.json();
        })
        .then(data => {
            console.log('Full Page Response data:', data); // Debug log
            
            // Hapus typing indicator
            if (typingDiv && typingDiv.parentNode) {
                typingDiv.remove();
            }
            
            if (data.success) {
                // Bersihkan response dari thinking tags jika ada
                let cleanReply = data.reply.replace(/<think>[\s\S]*?<\/think>/gi, '').trim();
                
                // Jika setelah dibersihkan kosong, tampilkan pesan default
                if (!cleanReply) {
                    cleanReply = "Maaf, saya tidak dapat memberikan jawaban yang sesuai. Silakan coba pertanyaan lain.";
                }
                
                addFullPageMessage(cleanReply, 'bot');
            } else {
                addFullPageMessage(data.reply || "Maaf, terjadi kesalahan sistem. Silakan coba lagi.", 'bot');
            }
        })
        .catch(err => {
            clearTimeout(timeoutId);
            
            console.error("Full Page Fetch error:", err); // Debug log
            
            // Hapus typing indicator
            if (typingDiv && typingDiv.parentNode) {
                typingDiv.remove();
            }
            
            // Tentukan pesan error berdasarkan jenis error
            let errorMessage;
            
            if (err.name === 'AbortError') {
                errorMessage = "⏱️ Koneksi timeout. Server membutuhkan waktu terlalu lama. Silakan coba lagi.";
            } else if (err.message.includes('Server error: 500')) {
                errorMessage = "🔧 Server sedang mengalami gangguan. Silakan coba lagi dalam beberapa saat.";
            } else if (err.message.includes('Server error: 422')) {
                errorMessage = "⚠️ Format pesan tidak valid. Silakan coba dengan pertanyaan yang lebih jelas.";
            } else if (err.message.includes('Server error: 503')) {
                errorMessage = "🌐 Koneksi ke server gagal. Periksa koneksi internet Anda.";
            } else if (err.message.includes('Failed to fetch')) {
                errorMessage = "❌ Tidak dapat terhubung ke server. Pastikan Anda terhubung ke internet.";
            } else {
                errorMessage = "⚠️ Terjadi kesalahan. Silakan coba lagi dalam beberapa saat.";
            }
            
            addFullPageMessage(errorMessage, 'bot');
        });
    }
}

function processAdminQueryLocal(query) {
    const lowerQuery = query.toLowerCase();
    
    // Manajemen Produk
    if (lowerQuery.includes('produk') || lowerQuery.includes('tambah produk') || lowerQuery.includes('edit produk') || lowerQuery.includes('hapus produk') || lowerQuery.includes('kelola produk')) {
        return {
            found: true,
            message: `📦 <strong>Manajemen Produk:</strong><br><br>
            Untuk mengelola produk:<br>
            • <strong>Tambah Produk:</strong> Pergi ke menu Products → Add New<br>
            • <strong>Edit Produk:</strong> Klik tombol edit pada daftar produk<br>
            • <strong>Hapus Produk:</strong> Klik tombol delete (pastikan backup data)<br>
            • <strong>Kelola Stok:</strong> Update quantity dan status produk<br><br>
            <a href="/admin/products" class="text-purple-700 underline">→ Buka Halaman Produk</a>`
        };
    }
    // Laporan dan Berita
    else if (lowerQuery.includes('laporan') || lowerQuery.includes('report') || lowerQuery.includes('export') || lowerQuery.includes('download') || lowerQuery.includes('berita') || lowerQuery.includes('news')) {
        return {
            found: true,
            message: `📊 <strong>Manajemen Berita:</strong><br><br>
            Untuk mengelola berita:<br>
            • <strong>Tambah Berita Terbaru</strong> (Harian/Mingguan/Bulanan)<br>
            • <strong>Edit Berita</strong> - Update konten dan gambar<br>
            • <strong>Hapus Berita</strong> - Hapus berita yang sudah kadaluarsa<br>
            • <strong>Jadwalkan Publikasi</strong> - Atur waktu publish otomatis<br><br>
            <a href="/admin/news" class="text-purple-700 underline">→ Buka Halaman Berita</a>`
        };
    }
    // Manajemen User dan Pesan
    else if (lowerQuery.includes('user') || lowerQuery.includes('pengguna') || lowerQuery.includes('admin') || lowerQuery.includes('role') || lowerQuery.includes('permission') || lowerQuery.includes('pesan') || lowerQuery.includes('message')) {
        return {
            found: true,
            message: `👥 <strong>Manajemen Pesan & User:</strong><br><br>
            Fitur manajemen yang tersedia:<br>
            • <strong>Baca Pesan</strong> - Lihat pesan dari pengunjung<br>
            • <strong>Balas Pesan</strong> - Langsung melalui email<br>
            • <strong>Hapus Pesan</strong> - Bersihkan inbox<br>
            • <strong>Kelola User</strong> - Tambah/edit admin<br>
            • <strong>Atur Permission</strong> - Hak akses user<br><br>
            <a href="/admin/messages" class="text-purple-700 underline">→ Buka Halaman Pesan</a><br>`
        };
    }
    // Statistik dan Dashboard
    else if (lowerQuery.includes('statistik') || lowerQuery.includes('dashboard') || lowerQuery.includes('data') || lowerQuery.includes('analytics') || lowerQuery.includes('metric')) {
        return {
            found: true,
            message: `📈 <strong>Data Statistik:</strong><br><br>
            Statistik yang tersedia di dashboard:<br>
            • <strong>Total Produk:</strong> Monitoring inventory<br>
            • <strong>Total Users:</strong> Data pengguna sistem<br>
            • <strong>Penjualan:</strong> Grafik revenue bulanan<br>
            • <strong>Traffic Website:</strong> Pengunjung dan page views<br>
            • <strong>Produk Terpopuler:</strong> Analytics penjualan<br><br>
            <a href="/admin/dashboard" class="text-purple-700 underline">→ Lihat Dashboard Lengkap</a>`
        };
    }
    // Help & Support Admin
    else if (lowerQuery.includes('bantuan') || lowerQuery.includes('help') || lowerQuery.includes('support') || lowerQuery.includes('tutorial') || lowerQuery.includes('panduan')) {
        return {
            found: true,
            message: `❓ <strong>Bantuan & Support Admin:</strong><br><br>
            Jika membutuhkan bantuan teknis:<br>
            • <strong>Dokumentasi:</strong> Baca panduan penggunaan sistem<br>
            • <strong>Technical Support:</strong> Hubungi tim IT internal<br>
            • <strong>Bug Report:</strong> Laporkan masalah teknis<br>
            • <strong>Feature Request:</strong> Ajukan fitur baru<br>
            • <strong>Backup Data:</strong> Panduan backup rutin<br><br>
            Email support: it-support@lematangcoal.com`
        };
    }
    // Pengaturan Sistem
    else if (lowerQuery.includes('pengaturan') || lowerQuery.includes('setting') || lowerQuery.includes('config') || lowerQuery.includes('system')) {
        return {
            found: true,
            message: `⚙️ <strong>Pengaturan Sistem:</strong><br><br>
            Konfigurasi sistem yang tersedia:<br>
            • <strong>General Settings:</strong> Nama perusahaan, logo<br>
            • <strong>Email Settings:</strong> Konfigurasi SMTP<br>
            • <strong>Backup Settings:</strong> Jadwal backup otomatis<br>
            • <strong>Security Settings:</strong> Keamanan sistem<br><br>
            <a href="/admin/settings" class="text-purple-700 underline">→ Buka Pengaturan</a>`
        };
    }
    // Salam pembuka
    else if (lowerQuery.includes('halo') || lowerQuery.includes('hai') || lowerQuery.includes('hello') || lowerQuery.includes('hi ') || lowerQuery === 'hi') {
        return {
            found: true,
            message: `👋 Halo Admin! Senang bisa membantu Anda. Ada yang bisa saya bantu untuk tugas administratif hari ini?`
        };
    }
    // Pertanyaan sapaan
    else if (lowerQuery.includes('apa kabar') || lowerQuery.includes('how are you') || lowerQuery.includes('bagaimana kabar')) {
        return {
            found: true,
            message: `😊 Saya baik-baik saja, terima kasih! Siap membantu Anda dengan manajemen sistem admin. Ada yang bisa saya bantu?`
        };
    }
    // Ucapan terima kasih
    else if (lowerQuery.includes('terima kasih') || lowerQuery.includes('thanks') || lowerQuery.includes('thank you')) {
        return {
            found: true,
            message: `👍 Sama-sama! Senang bisa membantu. Jika ada pertanyaan lain tentang sistem admin, jangan ragu untuk bertanya.`
        };
    }

    // Jika tidak ada yang cocok
    return { found: false, message: '' };
}

function addFullPageMessage(message, sender) {
    const chatContainer = document.getElementById('fullpage-chat-messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = 'mb-4';
    
    if (sender === 'user') {
        messageDiv.classList.add('flex', 'justify-end');
        messageDiv.innerHTML = `
            <div class="bg-purple-600 text-white p-4 rounded-lg rounded-br-none max-w-2xl shadow-sm">
                <p class="text-sm">${message}</p>
            </div>
        `;
    } else {
        messageDiv.classList.add('flex', 'justify-start');
        messageDiv.innerHTML = `
            <div class="bg-white border border-purple-200 p-4 rounded-lg rounded-bl-none max-w-2xl shadow-sm">
                <div class="flex items-center space-x-2 mb-2">
                    <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-purple-600">AI Assistant</span>
                </div>
                <p class="text-gray-700 text-sm">${message}</p>
            </div>
        `;
    }

    chatContainer.appendChild(messageDiv);
    chatContainer.scrollTop = chatContainer.scrollHeight;
    
    return messageDiv;
}

function addFullPageTyping() {
    const chatContainer = document.getElementById('fullpage-chat-messages');
    const typingDiv = document.createElement('div');
    typingDiv.className = 'flex justify-start mb-4';
    typingDiv.innerHTML = `
        <div class="bg-white border border-purple-200 p-4 rounded-lg rounded-bl-none">
            <div class="flex items-center space-x-2">
                <div class="flex space-x-1">
                    <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                    <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                </div>
                <span class="text-sm text-purple-600 font-medium">AI Assistant sedang mengetik...</span>
            </div>
        </div>
    `;

    chatContainer.appendChild(typingDiv);
    chatContainer.scrollTop = chatContainer.scrollHeight;
    
    return typingDiv;
}

function resetChat() {
    const chatContainer = document.getElementById('fullpage-chat-messages');
    chatContainer.innerHTML = `
        <div class="flex justify-start mb-4">
            <div class="bg-white border border-purple-200 p-4 rounded-lg rounded-bl-none max-w-2xl shadow-sm">
                <div class="flex items-center space-x-2 mb-2">
                    <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-purple-600">AI Assistant</span>
                </div>
                <p class="text-gray-700 text-sm">Halo Admin! 👋 Selamat datang di halaman AI Assistant. Saya siap membantu Anda dengan berbagai tugas administratif seperti manajemen produk, generate laporan, statistik, dan lainnya. Ada yang bisa saya bantu?</p>
            </div>
        </div>
    `;
}

// Event Listeners for Full Page Chat
document.addEventListener('DOMContentLoaded', function() {
    const sendButton = document.getElementById('fullpage-send-message');
    const input = document.getElementById('fullpage-chat-input');

    if (sendButton) {
        sendButton.addEventListener('click', fullPageSendMessage);
    }

    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                fullPageSendMessage();
            }
        });
    }
});
</script>
@endsection
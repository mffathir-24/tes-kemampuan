// Admin Chatbot functionality - ADMIN (Beda dengan Chatbot Perusahaan)
const adminChatbotToggle = document.getElementById('admin-chatbot-toggle');
const adminChatbotClose = document.getElementById('admin-chatbot-close');
const adminChatbotWindow = document.getElementById('admin-chatbot-window');
const adminChatInput = document.getElementById('admin-chat-input');
const adminSendButton = document.getElementById('admin-send-message');
const adminChatMessages = document.getElementById('admin-chat-messages');

adminChatbotToggle.addEventListener('click', function() {
    adminChatbotWindow.classList.toggle('hidden');
    if (!adminChatbotWindow.classList.contains('hidden')) {
        adminChatInput.focus();
    }
});

adminChatbotClose.addEventListener('click', function() {
    adminChatbotWindow.classList.add('hidden');
});

window.adminSendMessage = function() {
    const message = adminChatInput.value.trim();
    if (!message) return;

    // Add user message to chat
    addAdminMessageToChat(message, 'user');
    adminChatInput.value = '';

    // Show typing indicator
    const typingDiv = addAdminTypingIndicator();

    // Coba proses secara lokal dulu
    const localResponse = processAdminQueryLocal(message);
    
    if (localResponse.found) {
        // Jika ditemukan jawaban lokal
        setTimeout(() => {
            if (typingDiv && typingDiv.parentNode) {
                typingDiv.remove();
            }
            addAdminMessageToChat(localResponse.message, 'bot');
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
            
            console.log('Response status:', res.status); // Debug log
            
            // Cek apakah response OK (200-299)
            if (!res.ok) {
                throw new Error(`Server error: ${res.status}`);
            }
            return res.json();
        })
        .then(data => {
            console.log('Response data:', data); // Debug log
            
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
                
                addAdminMessageToChat(cleanReply, 'bot');
            } else {
                addAdminMessageToChat(data.reply || "Maaf, terjadi kesalahan sistem. Silakan coba lagi.", 'bot');
            }
        })
        .catch(err => {
            clearTimeout(timeoutId);
            
            console.error("Fetch error:", err); // Debug log
            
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
            
            addAdminMessageToChat(errorMessage, 'bot');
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
            <a href="/admin/messages" class="text-purple-700 underline">→ Buka Halaman Pesan</a><br>
            <a href="/admin/users" class="text-purple-700 underline">→ Buka Halaman User</a>`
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

window.adminQuickAction = function(action) {
    const actions = {
        'produk': 'Bagaimana cara menambah produk baru?',
        'laporan': 'Bagaimana cara mengelola berita?',
        'user': 'Bagaimana manajemen user dan permissions?',
        'statistik': 'Apa saja statistik yang tersedia di dashboard?'
    };
    
    if (adminChatInput && actions[action]) {
        adminChatInput.value = actions[action];
        adminSendMessage();
    }
}

function addAdminMessageToChat(message, sender) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'flex mb-3';
    
    if (sender === 'user') {
        messageDiv.classList.add('justify-end');
        messageDiv.innerHTML = `
            <div class="bg-blue-100 text-blue-800 p-3 rounded-lg rounded-br-none max-w-xs">
                <p class="text-sm">${message}</p>
            </div>
        `;
    } else {
        messageDiv.classList.add('justify-start');
        messageDiv.innerHTML = `
            <div class="bg-purple-100 text-purple-800 p-3 rounded-lg rounded-bl-none max-w-xs">
                <p class="text-sm">${message}</p>
            </div>
        `;
    }

    adminChatMessages.appendChild(messageDiv);
    adminChatMessages.scrollTop = adminChatMessages.scrollHeight;
    
    return messageDiv;
}

function addAdminTypingIndicator() {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'flex justify-start mb-3';
    messageDiv.innerHTML = `
        <div class="bg-purple-100 p-3 rounded-lg rounded-bl-none">
            <div class="flex space-x-1">
                <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce"></div>
                <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
            </div>
        </div>
    `;

    adminChatMessages.appendChild(messageDiv);
    adminChatMessages.scrollTop = adminChatMessages.scrollHeight;
    
    return messageDiv;
}

// Event listeners
if (adminSendButton) {
    adminSendButton.addEventListener('click', adminSendMessage);
}

if (adminChatInput) {
    adminChatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            adminSendMessage();
        }
    });
}
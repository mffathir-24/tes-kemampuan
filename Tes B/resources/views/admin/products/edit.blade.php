@extends('admin.layouts.admin')

@section('title', isset($product) ? 'Ubah Produk' : 'Tambahkan Produk Baru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-gray-50 border-b border-gray-200">
            <div class="flex items-center">
                <a href="{{ route('admin.products.index') }}" class="text-purple-600 hover:text-purple-800 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ isset($product) ? 'Ubah Produk' : 'Tambahkan Produk Baru' }}
                </h2>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" 
              method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk*</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Masukan Nama Pruduk" required>
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                        <textarea name="description" id="description" rows="6"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Deskripsi Produk..." required>{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Image Upload -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ isset($product) ? 'Ubah Gambar Produk' : 'Unggah Gambar Produk' }} *
                        </label>
                        
                        @if(isset($product) && $product->image)
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini</label>
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                 class="w-full h-48 object-cover rounded-lg border border-gray-200 shadow-sm">
                        </div>
                        @endif

                        <div class="flex items-center justify-center w-full">
                            <label for="image" class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                    <p class="mb-1 text-sm text-gray-500">Klik untuk mengunggah atau seret dan lepas</p>
                                    <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (MAX. 2MB)</p>
                                </div>
                                <input id="image" name="image" type="file" class="hidden" 
                                    {{ !isset($product) ? 'required' : '' }} accept="image/*">
                            </label>
                        </div>
                        @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        
                        <!-- Image Preview -->
                        <div id="image-preview" class="mt-4 hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tinjau Gambar</label>
                            <div class="border border-gray-200 rounded-lg p-2 bg-gray-50">
                                <img id="preview" class="w-full h-48 object-cover rounded-lg">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Fields (can be extended) -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">Informasi Tambahan</h3>
                        <div class="space-y-3 text-sm text-gray-600">
                            <p>🔄 Terakhir diperbarui: {{ isset($product) ? $product->updated_at->diffForHumans() : 'Belum dibuat' }}</p>
                            <p>📅 Dibuat: {{ isset($product) ? $product->created_at->format('M j, Y') : 'Akan diatur saat pembuatan' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}" 
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" 
                    class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 border border-transparent rounded-lg text-sm font-medium text-white hover:from-purple-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition flex items-center">
                    <i class="fas fa-save mr-2"></i> 
                    {{ isset($product) ? 'Perbarui Produk' : 'Buat Produk' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const preview = document.getElementById('preview');
    
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            
            reader.addEventListener('load', function() {
                preview.setAttribute('src', this.result);
                imagePreview.classList.remove('hidden');
            });
            
            reader.readAsDataURL(file);
        } else {
            imagePreview.classList.add('hidden');
        }
    });

    // Drag and drop functionality
    const dropArea = document.querySelector('label[for="image"]');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight() {
        dropArea.classList.add('border-purple-400', 'bg-purple-50');
    }
    
    function unhighlight() {
        dropArea.classList.remove('border-purple-400', 'bg-purple-50');
    }
    
    dropArea.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        imageInput.files = files;
        
        const event = new Event('change');
        imageInput.dispatchEvent(event);
    }

    // Character counter for description
    const descriptionTextarea = document.getElementById('description');
    const charCount = document.createElement('div');
    charCount.className = 'text-xs text-gray-500 mt-1';
    descriptionTextarea.parentNode.appendChild(charCount);

    descriptionTextarea.addEventListener('input', function() {
        const length = this.value.length;
        charCount.textContent = `${length} characters`;
        
        if (length > 500) {
            charCount.classList.add('text-red-600');
        } else {
            charCount.classList.remove('text-red-600');
        }
    });

    // Trigger initial count
    descriptionTextarea.dispatchEvent(new Event('input'));
});
</script>

<style>
.transition {
    transition: all 0.2s ease-in-out;
}

label[for="image"]:hover {
    border-color: #8b5cf6;
    background-color: #f8fafc;
}

/* Custom focus styles */
input:focus, textarea:focus {
    outline: none;
    ring: 2px;
}

/* Smooth transitions for all interactive elements */
button, a, input, textarea, select {
    transition: all 0.2s ease-in-out;
}

/* Loading state for form submission */
form.loading {
    opacity: 0.7;
    pointer-events: none;
}

form.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection
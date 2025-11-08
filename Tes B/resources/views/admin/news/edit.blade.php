@extends('admin.layouts.admin')

@section('title', isset($news) ? 'Ubah Artikel' : 'Buat Artikel Baru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-gray-50 border-b border-gray-200">
            <div class="flex items-center">
                <a href="{{ route('admin.news.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ isset($news) ? 'Ubah Artikel' : 'Buat Artikel Baru' }}
                </h2>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ isset($news) ? route('admin.news.update', $news) : route('admin.news.store') }}" 
              method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @if(isset($news)) @method('PUT') @endif

            <div class="grid grid-cols-1 gap-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $news->title ?? '') }}" 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Enter news article title" required>
                    @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug Preview -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tinjau Slug</label>
                    <div class="px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg">
                        <span id="slug-preview" class="text-sm text-gray-600">
                            {{ isset($news) ? $news->slug : 'slug-will-appear-here' }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Slug dihasilkan secara otomatis dari judul</p>
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Konten *</label>
                    <textarea name="content" id="content" rows="12"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Tulis konten artikel berita Anda di sini..." required>{{ old('content', $news->content ?? '') }}</textarea>
                    @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                        {{ isset($news) ? 'Perbarui Gambar' : 'Unggah Gambar' }} *
                    </label>
                    
                    @if(isset($news) && $news->image)
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini</label>
                        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" 
                             class="w-full h-48 object-cover rounded-lg border border-gray-200">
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
                                {{ !isset($news) ? 'required' : '' }} accept="image/*">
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
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.news.index') }}" 
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" 
                    class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg text-sm font-medium text-white hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition flex items-center">
                    <i class="fas fa-save mr-2"></i> 
                    {{ isset($news) ? 'Perbarui Gambar' : 'Unggah Gambar' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Slug generation from title
    const titleInput = document.getElementById('title');
    const slugPreview = document.getElementById('slug-preview');

    titleInput.addEventListener('input', function() {
        const title = this.value;
        const slug = title.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
        slugPreview.textContent = slug;
    });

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
        dropArea.classList.add('border-blue-400', 'bg-blue-50');
    }
    
    function unhighlight() {
        dropArea.classList.remove('border-blue-400', 'bg-blue-50');
    }
    
    dropArea.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        imageInput.files = files;
        
        // Trigger change event manually
        const event = new Event('change');
        imageInput.dispatchEvent(event);
    }

    // Simple text editor enhancements (could be replaced with a proper rich text editor)
    const contentTextarea = document.getElementById('content');
    contentTextarea.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            e.preventDefault();
            const start = this.selectionStart;
            const end = this.selectionEnd;
            
            this.value = this.value.substring(0, start) + '    ' + this.value.substring(end);
            this.selectionStart = this.selectionEnd = start + 4;
        }
    });
});
</script>

<style>
.transition {
    transition: all 0.2s ease-in-out;
}

label[for="image"]:hover {
    border-color: #3b82f6;
    background-color: #f8fafc;
}

#slug-preview {
    font-family: ui-monospace, SFMono-Regular, "SF Mono", Consolas, "Liberation Mono", Menlo, monospace;
}
</style>
@endsection
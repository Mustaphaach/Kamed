@extends('admin.layout')

@section('title', 'Créer une Actualité')
@section('page-title', 'Nouvelle Actualité')
@section('page-subtitle', 'Créez un nouvel article ou actualité')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <form action="{{ route('admin.actualites.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    Titre <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="Entrez le titre de l'actualité">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Excerpt -->
            <div>
                <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">
                    Extrait (court résumé)
                </label>
                <textarea id="excerpt" name="excerpt" rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="Bref résumé de l'actualité">{{ old('excerpt') }}</textarea>
                @error('excerpt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                    Contenu <span class="text-red-500">*</span>
                </label>
                <textarea id="content" name="content" rows="10" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="Rédigez le contenu complet de l'actualité">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                    Image
                </label>
                <div class="flex items-center space-x-4">
                    <label class="flex-1 flex items-center justify-center px-4 py-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-[#144586] transition cursor-pointer">
                        <div class="text-center">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-600">Cliquez pour télécharger une image</p>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG jusqu'à 2MB</p>
                        </div>
                        <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                    </label>
                    <div id="imagePreview" class="hidden">
                        <img src="" alt="Preview" class="w-32 h-32 rounded-lg object-cover">
                    </div>
                </div>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Author -->
            <div>
                <label for="author" class="block text-sm font-semibold text-gray-700 mb-2">
                    Auteur
                </label>
                <input type="text" id="author" name="author" value="{{ old('author', auth()->user()->name) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="Nom de l'auteur">
                @error('author')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Published At -->
            <div>
                <label for="published_at" class="block text-sm font-semibold text-gray-700 mb-2">
                    Date de publication
                </label>
                <input type="date" id="published_at" name="published_at" value="{{ old('published_at', now()->format('Y-m-d')) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('published_at')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Published -->
            <div class="flex items-center space-x-3">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                    class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                <label for="is_published" class="text-sm font-medium text-gray-700">
                    Publier immédiatement
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.actualites.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Annuler
                </a>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-[#144586] to-[#1958ab] text-white font-semibold rounded-lg hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i> Créer l'Actualité
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const img = preview.querySelector('img');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.classList.remove('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection

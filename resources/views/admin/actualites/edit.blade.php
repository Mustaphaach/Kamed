@extends('admin.layout')

@section('title', 'Modifier l\'Actualité')
@section('page-title', 'Modifier l\'Actualité')
@section('page-subtitle', 'Modifiez les informations de l\'actualité')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <form action="{{ route('admin.actualites.update', $actualite) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    Titre <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title', $actualite->title) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Excerpt -->
            <div>
                <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">
                    Extrait
                </label>
                <textarea id="excerpt" name="excerpt" rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">{{ old('excerpt', $actualite->excerpt) }}</textarea>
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
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">{{ old('content', $actualite->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Image -->
            @if($actualite->image)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Image actuelle</label>
                <img src="{{ Storage::url($actualite->image) }}" alt="" class="w-48 h-48 rounded-lg object-cover">
            </div>
            @endif

            <!-- New Image Upload -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nouvelle Image (laissez vide pour garder l'actuelle)
                </label>
                <input type="file" id="image" name="image" accept="image/*"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Author -->
            <div>
                <label for="author" class="block text-sm font-semibold text-gray-700 mb-2">Auteur</label>
                <input type="text" id="author" name="author" value="{{ old('author', $actualite->author) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('author')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Published At -->
            <div>
                <label for="published_at" class="block text-sm font-semibold text-gray-700 mb-2">Date de publication</label>
                <input type="date" id="published_at" name="published_at" value="{{ old('published_at', $actualite->published_at?->format('Y-m-d')) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('published_at')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Published -->
            <div class="flex items-center space-x-3">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $actualite->is_published) ? 'checked' : '' }}
                    class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                <label for="is_published" class="text-sm font-medium text-gray-700">Publier</label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.actualites.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Annuler
                </a>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-[#144586] to-[#1958ab] text-white font-semibold rounded-lg hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i> Mettre à Jour
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@extends('admin.layout')

@section('title', 'Modifier la Catégorie')
@section('page-title', 'Modifier la Catégorie')
@section('page-subtitle', 'Modifiez les informations de la catégorie')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nom de la Catégorie <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Icon -->
                <div>
                    <label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">
                        Icône Font Awesome
                    </label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                        placeholder="fa-box">
                    <p class="text-xs text-gray-500 mt-1">Ex: fa-oil-can, fa-car-battery, fa-droplet</p>
                    @error('icon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div>
                    <label for="color" class="block text-sm font-semibold text-gray-700 mb-2">
                        Couleur <span class="text-red-500">*</span>
                    </label>
                    <input type="color" id="color" name="color" value="{{ old('color', $category->color) }}" required
                        class="w-full h-12 px-2 py-1 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                    @error('color')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order -->
                <div>
                    <label for="order" class="block text-sm font-semibold text-gray-700 mb-2">Ordre d'Affichage</label>
                    <input type="number" id="order" name="order" value="{{ old('order', $category->order) }}" min="0"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                    @error('order')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="flex items-center pt-8">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                        class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                    <label for="is_active" class="ml-3 text-sm font-medium text-gray-700">Catégorie Active</label>
                </div>
            </div>

            <!-- Products Count Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    Cette catégorie contient <strong>{{ $category->products()->count() }}</strong> produit(s)
                </p>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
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

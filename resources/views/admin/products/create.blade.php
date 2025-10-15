@extends('admin.layout')

@section('title', 'Créer un Produit')
@section('page-title', 'Nouveau Produit')
@section('page-subtitle', 'Ajoutez un nouveau produit au catalogue')

@section('content')
<div class="max-w-6xl mx-auto">
    
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- BASIC INFORMATION --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-[#144586] mr-2"></i>
                    Informations de Base
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nom du Produit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subtitle -->
                    <div class="md:col-span-2">
                        <label for="subtitle" class="block text-sm font-semibold text-gray-700 mb-2">
                            Sous-titre / Tagline
                        </label>
                        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle') }}"
                            placeholder="Ex: Lubrifiant moteur haute performance pour applications racing"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('subtitle')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Catégorie <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" name="category_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <option value="">Sélectionner une catégorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Artikel Nr -->
                    <div>
                        <label for="artikel_nr" class="block text-sm font-semibold text-gray-700 mb-2">
                            Artikel Nr / SKU
                        </label>
                        <input type="text" id="artikel_nr" name="artikel_nr" value="{{ old('artikel_nr') }}"
                            placeholder="Ex: DOT4-1L-001"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('artikel_nr')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">
                            Type de Produit
                        </label>
                        <input type="text" id="type" name="type" value="{{ old('type') }}"
                            placeholder="Ex: DOT 4, 5W-30, AGM"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Volume -->
                    <div>
                        <label for="volume" class="block text-sm font-semibold text-gray-700 mb-2">
                            Volume / Capacité
                        </label>
                        <input type="text" id="volume" name="volume" value="{{ old('volume') }}"
                            placeholder="Ex: 1 Litre, 5L, 200ml"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('volume')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Usage -->
                    <div class="md:col-span-2">
                        <label for="usage" class="block text-sm font-semibold text-gray-700 mb-2">
                            Utilisation / Application
                        </label>
                        <input type="text" id="usage" name="usage" value="{{ old('usage') }}"
                            placeholder="Ex: Tous véhicules, Voitures diesel, Motos sportives"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('usage')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">
                            Prix (MAD) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unit -->
                    <div>
                        <label for="unit" class="block text-sm font-semibold text-gray-700 mb-2">
                            Unité <span class="text-red-500">*</span>
                        </label>
                        <select id="unit" name="unit" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <option value="pièce" {{ old('unit') == 'pièce' ? 'selected' : '' }}>Pièce</option>
                            <option value="L" {{ old('unit') == 'L' ? 'selected' : '' }}>Litre (L)</option>
                            <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                            <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Millilitre (ml)</option>
                            <option value="pack" {{ old('unit') == 'pack' ? 'selected' : '' }}>Pack</option>
                        </select>
                        @error('unit')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stock -->
                    <div>
                        <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">
                            Stock <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Badge -->
                    <div>
                        <label for="badge" class="block text-sm font-semibold text-gray-700 mb-2">
                            Badge Principal
                        </label>
                        <select id="badge" name="badge"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <option value="">Aucun badge</option>
                            <option value="Nouveau" {{ old('badge') == 'Nouveau' ? 'selected' : '' }}>Nouveau</option>
                            <option value="Promo" {{ old('badge') == 'Promo' ? 'selected' : '' }}>Promo</option>
                            <option value="Top" {{ old('badge') == 'Top' ? 'selected' : '' }}>Top</option>
                            <option value="Best Seller" {{ old('badge') == 'Best Seller' ? 'selected' : '' }}>Best Seller</option>
                            <option value="Eco" {{ old('badge') == 'Eco' ? 'selected' : '' }}>Eco</option>
                        </select>
                        @error('badge')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description Principale</label>
                        <textarea id="description" name="description" rows="4"
                            placeholder="Décrivez les caractéristiques principales et les avantages du produit..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- IMAGES --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-images text-[#144586] mr-2"></i>
                    Images et Galerie
                </h2>
                
                <div class="space-y-4">
                    <!-- Main Image -->
                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                            Image Principale <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="image" name="image" accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Cette image sera affichée en premier dans la galerie</p>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gallery Images -->
                    <div>
                        <label for="gallery_images" class="block text-sm font-semibold text-gray-700 mb-2">
                            Galerie d'Images (3-4 images recommandées)
                        </label>
                        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Vous pouvez sélectionner plusieurs images (différentes vues du produit)</p>
                        @error('gallery_images.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- CERTIFICATIONS & BADGES --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-certificate text-[#144586] mr-2"></i>
                    Certifications et Badges
                </h2>
                
                <div class="space-y-4">
                    <!-- Certifications -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Certifications / Normes
                        </label>
                        <div id="certifications-container" class="space-y-2">
                            <div class="flex gap-2 certification-row">
                                <input type="text" name="certifications[]" value="{{ old('certifications.0') }}"
                                    placeholder="Ex: DOT 4, ISO 4925, SAE J1703"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                                <button type="button" onclick="addCertificationRow()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Ajoutez les certifications et normes du produit (une par ligne)</p>
                    </div>

                    <!-- Product Badges -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Badges Produit (Caractéristiques)
                        </label>
                        <div id="badges-container" class="space-y-2">
                            <div class="flex gap-2 badge-row">
                                <input type="text" name="badges[]" value="{{ old('badges.0') }}"
                                    placeholder="Ex: Haute Performance, Anti-Corrosion, Longue Durée"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                                <button type="button" onclick="addBadgeRow()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Ajoutez les badges de caractéristiques (Ex: Haute Performance, Écologique, etc.)</p>
                    </div>
                </div>
            </div>

            {{-- TECHNICAL SPECIFICATIONS --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-cogs text-[#144586] mr-2"></i>
                    Spécifications Techniques
                </h2>
                
                <div>
                    <div id="specs-container" class="space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 spec-row">
                            <input type="text" name="spec_property[]" value="{{ old('spec_property.0') }}"
                                placeholder="Propriété (Ex: Viscosité)"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <input type="text" name="spec_unit[]" value="{{ old('spec_unit.0') }}"
                                placeholder="Unité (Ex: mm²/s)"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <input type="text" name="spec_value[]" value="{{ old('spec_value.0') }}"
                                placeholder="Valeur (Ex: ≥ 1.5)"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <div class="flex gap-2">
                                <input type="text" name="spec_standard[]" value="{{ old('spec_standard.0') }}"
                                    placeholder="Norme (Ex: ISO 4925)"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                                <button type="button" onclick="addSpecRow()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Ajoutez les spécifications techniques du produit (Propriété, Unité, Valeur, Norme)</p>
                </div>
            </div>

            {{-- DATASHEET --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-pdf text-[#144586] mr-2"></i>
                    Fiche Technique (PDF)
                </h2>
                
                <div class="space-y-4">
                    <!-- Option 1: Upload PDF File -->
                    <div>
                        <label for="datasheet_file" class="block text-sm font-semibold text-gray-700 mb-2">
                            📤 Télécharger un Fichier PDF
                        </label>
                        <input type="file" id="datasheet_file" name="datasheet_file" accept=".pdf,application/pdf"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Téléchargez le fichier PDF de la fiche technique (recommandé)</p>
                        @error('datasheet_file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="text-sm text-gray-500 font-medium">OU</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>

                    <!-- Option 2: Enter URL -->
                    <div>
                        <label for="datasheet_url" class="block text-sm font-semibold text-gray-700 mb-2">
                            🔗 URL de la Fiche Technique
                        </label>
                        <input type="url" id="datasheet_url" name="datasheet_url" value="{{ old('datasheet_url') }}"
                            placeholder="https://example.com/fichestechniques/produit.pdf"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Ou entrez l'URL d'un PDF hébergé ailleurs</p>
                        @error('datasheet_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <p class="text-xs text-blue-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Conseil:</strong> Si vous téléchargez un fichier PDF, il sera automatiquement stocké sur votre serveur. 
                            Sinon, vous pouvez entrer une URL externe.
                        </p>
                    </div>
                </div>
            </div>

            {{-- STATUS --}}
            <div class="pb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-toggle-on text-[#144586] mr-2"></i>
                    Statut
                </h2>
                
                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-3">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                            class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                        <label for="is_featured" class="text-sm font-medium text-gray-700">Produit en vedette</label>
                    </div>

                    <div class="flex items-center space-x-3">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                            class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                        <label for="is_active" class="text-sm font-medium text-gray-700">Actif</label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Annuler
                </a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-[#144586] to-[#1958ab] text-white font-semibold rounded-lg hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-save mr-2"></i> Créer le Produit
                </button>
            </div>
        </form>
    </div>

</div>

<script>
// Add certification row
function addCertificationRow() {
    const container = document.getElementById('certifications-container');
    const newRow = document.createElement('div');
    newRow.className = 'flex gap-2 certification-row';
    newRow.innerHTML = `
        <input type="text" name="certifications[]"
            placeholder="Ex: DOT 4, ISO 4925, SAE J1703"
            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
        <button type="button" onclick="removeRow(this)" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newRow);
}

// Add badge row
function addBadgeRow() {
    const container = document.getElementById('badges-container');
    const newRow = document.createElement('div');
    newRow.className = 'flex gap-2 badge-row';
    newRow.innerHTML = `
        <input type="text" name="badges[]"
            placeholder="Ex: Haute Performance, Anti-Corrosion"
            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
        <button type="button" onclick="removeRow(this)" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newRow);
}

// Add specification row
function addSpecRow() {
    const container = document.getElementById('specs-container');
    const newRow = document.createElement('div');
    newRow.className = 'grid grid-cols-1 md:grid-cols-4 gap-3 spec-row';
    newRow.innerHTML = `
        <input type="text" name="spec_property[]"
            placeholder="Propriété"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
        <input type="text" name="spec_unit[]"
            placeholder="Unité"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
        <input type="text" name="spec_value[]"
            placeholder="Valeur"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
        <div class="flex gap-2">
            <input type="text" name="spec_standard[]"
                placeholder="Norme"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
            <button type="button" onclick="removeRow(this.parentElement.parentElement)" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    `;
    container.appendChild(newRow);
}

// Remove row
function removeRow(button) {
    button.closest('.certification-row, .badge-row, .spec-row').remove();
}
</script>
@endsection

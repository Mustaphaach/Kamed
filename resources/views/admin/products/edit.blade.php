@extends('admin.layout')

@section('title', 'Modifier le Produit')
@section('page-title', 'Modifier le Produit: ' . $product->name)
@section('page-subtitle', 'Modifiez les informations du produit')

@section('content')
<div class="max-w-6xl mx-auto">
    
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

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
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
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
                        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $product->subtitle) }}"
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
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                        <input type="text" id="artikel_nr" name="artikel_nr" value="{{ old('artikel_nr', $product->artikel_nr) }}"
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
                        <input type="text" id="type" name="type" value="{{ old('type', $product->type) }}"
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
                        <input type="text" id="volume" name="volume" value="{{ old('volume', $product->volume) }}"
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
                        <input type="text" id="usage" name="usage" value="{{ old('usage', $product->usage) }}"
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
                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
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
                            <option value="pièce" {{ old('unit', $product->unit) == 'pièce' ? 'selected' : '' }}>Pièce</option>
                            <option value="L" {{ old('unit', $product->unit) == 'L' ? 'selected' : '' }}>Litre (L)</option>
                            <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                            <option value="ml" {{ old('unit', $product->unit) == 'ml' ? 'selected' : '' }}>Millilitre (ml)</option>
                            <option value="pack" {{ old('unit', $product->unit) == 'pack' ? 'selected' : '' }}>Pack</option>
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
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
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
                            <option value="Nouveau" {{ old('badge', $product->badge) == 'Nouveau' ? 'selected' : '' }}>Nouveau</option>
                            <option value="Promo" {{ old('badge', $product->badge) == 'Promo' ? 'selected' : '' }}>Promo</option>
                            <option value="Top" {{ old('badge', $product->badge) == 'Top' ? 'selected' : '' }}>Top</option>
                            <option value="Best Seller" {{ old('badge', $product->badge) == 'Best Seller' ? 'selected' : '' }}>Best Seller</option>
                            <option value="Eco" {{ old('badge', $product->badge) == 'Eco' ? 'selected' : '' }}>Eco</option>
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
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">{{ old('description', $product->description) }}</textarea>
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
                    <!-- Current Main Image -->
                    @if($product->image)
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Image Principale Actuelle</label>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded-lg border-2 border-gray-300">
                    </div>
                    @endif

                    <!-- Main Image -->
                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nouvelle Image Principale
                        </label>
                        <input type="file" id="image" name="image" accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Laissez vide pour garder l'image actuelle</p>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Gallery Images -->
                    @if($product->gallery_images && count($product->gallery_images) > 0)
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Galerie d'Images Actuelle</label>
                        <div class="grid grid-cols-4 gap-4">
                            @foreach($product->gallery_images as $galleryImage)
                                <img src="{{ asset('storage/' . $galleryImage) }}" alt="Gallery" class="w-full h-24 object-cover rounded-lg border-2 border-gray-300">
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Gallery Images -->
                    <div>
                        <label for="gallery_images" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nouvelles Images de Galerie
                        </label>
                        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Sélectionnez de nouvelles images pour remplacer la galerie actuelle</p>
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
                            @php
                                $certifications = old('certifications', $product->certifications ?? []);
                                if (empty($certifications)) $certifications = [''];
                            @endphp
                            
                            @foreach($certifications as $index => $certification)
                            <div class="flex gap-2 certification-row">
                                <input type="text" name="certifications[]" value="{{ $certification }}"
                                    placeholder="Ex: DOT 4, ISO 4925, SAE J1703"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                                @if($index === 0)
                                    <button type="button" onclick="addCertificationRow()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                @else
                                    <button type="button" onclick="removeRow(this)" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Ajoutez les certifications et normes du produit</p>
                    </div>

                    <!-- Product Badges -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Badges Produit (Caractéristiques)
                        </label>
                        <div id="badges-container" class="space-y-2">
                            @php
                                $badges = old('badges', $product->badges ?? []);
                                if (empty($badges)) $badges = [''];
                            @endphp
                            
                            @foreach($badges as $index => $badge)
                            <div class="flex gap-2 badge-row">
                                <input type="text" name="badges[]" value="{{ $badge }}"
                                    placeholder="Ex: Haute Performance, Anti-Corrosion, Longue Durée"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                                @if($index === 0)
                                    <button type="button" onclick="addBadgeRow()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                @else
                                    <button type="button" onclick="removeRow(this)" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Ajoutez les badges de caractéristiques</p>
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
                        @php
                            $technicalSpecs = old('spec_property') ? 
                                array_map(function($index) {
                                    return [
                                        'property' => old('spec_property')[$index] ?? '',
                                        'unit' => old('spec_unit')[$index] ?? '',
                                        'value' => old('spec_value')[$index] ?? '',
                                        'standard' => old('spec_standard')[$index] ?? '',
                                    ];
                                }, array_keys(old('spec_property'))) :
                                ($product->technical_specs ?? [['property' => '', 'unit' => '', 'value' => '', 'standard' => '']]);
                            
                            if (empty($technicalSpecs)) {
                                $technicalSpecs = [['property' => '', 'unit' => '', 'value' => '', 'standard' => '']];
                            }
                        @endphp
                        
                        @foreach($technicalSpecs as $index => $spec)
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 spec-row">
                            <input type="text" name="spec_property[]" value="{{ $spec['property'] ?? '' }}"
                                placeholder="Propriété (Ex: Viscosité)"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <input type="text" name="spec_unit[]" value="{{ $spec['unit'] ?? '' }}"
                                placeholder="Unité (Ex: mm²/s)"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <input type="text" name="spec_value[]" value="{{ $spec['value'] ?? '' }}"
                                placeholder="Valeur (Ex: ≥ 1.5)"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <div class="flex gap-2">
                                <input type="text" name="spec_standard[]" value="{{ $spec['standard'] ?? '' }}"
                                    placeholder="Norme (Ex: ISO 4925)"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                                @if($index === 0)
                                    <button type="button" onclick="addSpecRow()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                @else
                                    <button type="button" onclick="removeRow(this.parentElement.parentElement)" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Ajoutez les spécifications techniques du produit</p>
                </div>
            </div>

            {{-- DATASHEET --}}
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-pdf text-[#144586] mr-2"></i>
                    Fiche Technique (PDF)
                </h2>
                
                <div class="space-y-4">
                    <!-- Current Datasheet -->
                    @if($product->datasheet_url)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <p class="text-sm text-blue-800 mb-2">
                            <i class="fas fa-file-pdf mr-1"></i>
                            <strong>Fiche Technique Actuelle:</strong>
                        </p>
                        <a href="{{ $product->datasheet_url }}" target="_blank" class="text-blue-600 hover:underline text-sm break-all">
                            {{ $product->datasheet_url }}
                        </a>
                    </div>
                    @endif

                    <!-- Option 1: Upload PDF File -->
                    <div>
                        <label for="datasheet_file" class="block text-sm font-semibold text-gray-700 mb-2">
                            📤 Télécharger un Nouveau Fichier PDF
                        </label>
                        <input type="file" id="datasheet_file" name="datasheet_file" accept=".pdf,application/pdf"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Téléchargez un nouveau fichier pour remplacer l'actuel</p>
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
                        <input type="url" id="datasheet_url" name="datasheet_url" value="{{ old('datasheet_url', $product->datasheet_url) }}"
                            placeholder="https://example.com/fichestechniques/produit.pdf"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <p class="text-xs text-gray-500 mt-1">Ou modifiez l'URL</p>
                        @error('datasheet_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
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
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                            class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                        <label for="is_featured" class="text-sm font-medium text-gray-700">Produit en vedette</label>
                    </div>

                    <div class="flex items-center space-x-3">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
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
                    <i class="fas fa-save mr-2"></i> Mettre à Jour le Produit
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

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nom du Produit <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                    @error('name')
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
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">
                        Prix (MAD) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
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
                        <option value="pièce" {{ old('unit', $product->unit) == 'pièce' ? 'selected' : '' }}>Pièce</option>
                        <option value="L" {{ old('unit', $product->unit) == 'L' ? 'selected' : '' }}>Litre (L)</option>
                        <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                        <option value="ml" {{ old('unit', $product->unit) == 'ml' ? 'selected' : '' }}>Millilitre (ml)</option>
                        <option value="pack" {{ old('unit', $product->unit) == 'pack' ? 'selected' : '' }}>Pack</option>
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
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                    @error('stock')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Badge -->
                <div class="md:col-span-2">
                    <label for="badge" class="block text-sm font-semibold text-gray-700 mb-2">
                        Badge (optionnel)
                    </label>
                    <select id="badge" name="badge"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        <option value="">Aucun badge</option>
                        <option value="Nouveau" {{ old('badge', $product->badge) == 'Nouveau' ? 'selected' : '' }}>Nouveau</option>
                        <option value="Promo" {{ old('badge', $product->badge) == 'Promo' ? 'selected' : '' }}>Promo</option>
                        <option value="Top" {{ old('badge', $product->badge) == 'Top' ? 'selected' : '' }}>Top</option>
                        <option value="Best Seller" {{ old('badge', $product->badge) == 'Best Seller' ? 'selected' : '' }}>Best Seller</option>
                        <option value="Eco" {{ old('badge', $product->badge) == 'Eco' ? 'selected' : '' }}>Eco</option>
                    </select>
                    @error('badge')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Image -->
            @if($product->image)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Image actuelle</label>
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-48 h-48 rounded-lg object-cover">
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

            <!-- Checkboxes -->
            <div class="flex items-center space-x-6">
                <div class="flex items-center space-x-3">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                        class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                    <label for="is_featured" class="text-sm font-medium text-gray-700">Produit en vedette</label>
                </div>

                <div class="flex items-center space-x-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                        class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Actif</label>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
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

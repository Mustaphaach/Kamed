@extends('layouts.app')

@section('title', $product->name . ' - Kamed')

@section('content')

{{-- Breadcrumb --}}
<section class="bg-gray-100 py-6">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-[#144586] hover:text-[#0d3461]">
                <i class="fas fa-home"></i> Accueil
            </a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('products.filter') }}" class="text-[#144586] hover:text-[#0d3461]">
                Produits
            </a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('products.filter', ['category' => $product->category->slug]) }}" class="text-[#144586] hover:text-[#0d3461]">
                {{ $product->category->name }}
            </a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-gray-600">{{ $product->name }}</span>
        </nav>
    </div>
</section>

{{-- Product Detail Section --}}
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            {{-- Product Image --}}
            <div class="space-y-4">
                <div class="relative bg-gray-50 rounded-2xl overflow-hidden shadow-2xl">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             class="w-full h-auto object-contain p-8">
                    @else
                        <div class="w-full aspect-square bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <i class="fas fa-box text-9xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    {{-- Badge --}}
                    @if($product->badge)
                    <div class="absolute top-6 right-6 
                        @if($product->badge == 'Nouveau') bg-[#144586]
                        @elseif($product->badge == 'Promo') bg-red-500
                        @elseif($product->badge == 'Top') bg-green-500
                        @elseif($product->badge == 'Pro') bg-yellow-500
                        @elseif($product->badge == 'Best Seller') bg-purple-500
                        @elseif($product->badge == 'Eco') bg-emerald-500
                        @else bg-[#144586]
                        @endif
                        text-white px-4 py-2 rounded-full text-lg font-bold shadow-xl">
                        {{ $product->badge }}
                    </div>
                    @endif
                </div>
            </div>
            
            {{-- Product Info --}}
            <div class="space-y-6">
                {{-- Category --}}
                <div>
                    <a href="{{ route('products.filter', ['category' => $product->category->slug]) }}" 
                       class="inline-block bg-[#144586]/10 text-[#144586] px-4 py-2 rounded-full text-sm font-semibold hover:bg-[#144586] hover:text-white transition-colors">
                        <i class="fas fa-tag mr-1"></i> {{ $product->category->name }}
                    </a>
                </div>
                
                {{-- Product Name --}}
                <h1 class="text-4xl lg:text-5xl font-black text-[#144586]">
                    {{ $product->name }}
                </h1>
                
                {{-- Price --}}
                <div class="bg-gradient-to-r from-[#144586]/5 to-[#b6b4ad]/5 p-6 rounded-xl">
                    @if($product->price > 0)
                        <div class="text-4xl font-black text-[#144586]">
                            {{ number_format($product->price, 0) }} MAD
                            @if($product->unit)
                                <span class="text-2xl font-normal text-gray-600">/{{ $product->unit }}</span>
                            @endif
                        </div>
                    @else
                        <div class="text-3xl font-bold text-[#144586]">Prix sur devis</div>
                        <p class="text-gray-600 mt-2">Contactez-nous pour obtenir un devis personnalisé</p>
                    @endif
                </div>
                
                {{-- Description --}}
                <div class="prose prose-lg max-w-none">
                    <h3 class="text-2xl font-bold text-[#144586] mb-3">Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>
                
                {{-- Features (if available) --}}
                @if($product->features)
                <div>
                    <h3 class="text-2xl font-bold text-[#144586] mb-3">Caractéristiques</h3>
                    <ul class="space-y-2">
                        @foreach(explode("\n", $product->features) as $feature)
                            @if(trim($feature))
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">{{ trim($feature) }}</span>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif
                
                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <a href="{{ route('contact') }}" 
                       class="flex-1 bg-[#144586] text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#0d3461] transition-all duration-300 transform hover:scale-105 shadow-xl text-center">
                        <i class="fas fa-envelope mr-2"></i> Demander un Devis
                    </a>
                    <a href="tel:+212522000000" 
                       class="flex-1 bg-[#b6b4ad] text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#a09e97] transition-all duration-300 transform hover:scale-105 shadow-xl text-center">
                        <i class="fas fa-phone mr-2"></i> Nous Appeler
                    </a>
                </div>
                
                {{-- Share Buttons --}}
                <div class="pt-6 border-t border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-600 mb-3">Partager ce produit:</h4>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                           target="_blank" 
                           class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($product->name) }}" 
                           target="_blank" 
                           class="w-12 h-12 bg-sky-500 text-white rounded-full flex items-center justify-center hover:bg-sky-600 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($product->name) }}" 
                           target="_blank" 
                           class="w-12 h-12 bg-blue-700 text-white rounded-full flex items-center justify-center hover:bg-blue-800 transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($product->name . ' - ' . request()->fullUrl()) }}" 
                           target="_blank" 
                           class="w-12 h-12 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition-colors">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Products --}}
@if($relatedProducts->count() > 0)
<section class="py-24 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-[#144586] mb-4">Produits Similaires</h2>
            <p class="text-xl text-gray-600">Découvrez d'autres produits de la catégorie {{ $product->category->name }}</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $relatedProduct)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:scale-105 transition-all duration-300">
                <div class="relative h-48 overflow-hidden">
                    @if($relatedProduct->image)
                        <img src="{{ asset('storage/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <i class="fas fa-box text-5xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    @if($relatedProduct->badge)
                    <div class="absolute top-3 right-3 
                        @if($relatedProduct->badge == 'Nouveau') bg-[#144586]
                        @elseif($relatedProduct->badge == 'Promo') bg-red-500
                        @elseif($relatedProduct->badge == 'Top') bg-green-500
                        @elseif($relatedProduct->badge == 'Pro') bg-yellow-500
                        @elseif($relatedProduct->badge == 'Best Seller') bg-purple-500
                        @elseif($relatedProduct->badge == 'Eco') bg-emerald-500
                        @else bg-[#144586]
                        @endif
                        text-white px-2 py-1 rounded-full text-xs font-semibold">
                        {{ $relatedProduct->badge }}
                    </div>
                    @endif
                </div>
                
                <div class="p-4">
                    <h4 class="text-lg font-bold text-[#144586] mb-2 line-clamp-1">{{ $relatedProduct->name }}</h4>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($relatedProduct->description, 60) }}</p>
                    
                    <div class="flex items-center justify-between mb-3">
                        @if($relatedProduct->price > 0)
                            <span class="text-xl font-bold text-[#144586]">
                                {{ number_format($relatedProduct->price, 0) }} MAD
                            </span>
                        @else
                            <span class="text-sm font-bold text-[#144586]">Sur devis</span>
                        @endif
                    </div>
                    
                    <a href="{{ route('product.show', $relatedProduct->slug) }}" 
                       class="block w-full btn-primary-custom px-4 py-2 text-white rounded-lg text-sm hover:bg-[#0d3461] transition-colors text-center">
                        <i class="fas fa-eye mr-1"></i> Voir Détails
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('products.filter', ['category' => $product->category->slug]) }}" 
               class="inline-block bg-[#144586] text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#0d3461] transition-all duration-300 transform hover:scale-105 shadow-xl">
                <i class="fas fa-th-large mr-2"></i> Voir Tous les {{ $product->category->name }}
            </a>
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute w-96 h-96 bg-white rounded-full blur-3xl animate-float" style="top: 10%; right: 10%;"></div>
        <div class="absolute w-96 h-96 bg-[#b6b4ad] rounded-full blur-3xl animate-float" style="bottom: 10%; left: 10%; animation-delay: 1s;"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 text-center relative z-10">
        <h2 class="text-5xl font-extrabold text-white mb-6">Intéressé par ce produit?</h2>
        <p class="text-2xl text-white opacity-90 mb-12 max-w-3xl mx-auto">
            Contactez-nous pour obtenir plus d'informations ou demander un devis personnalisé
        </p>
        <a href="{{ route('contact') }}"
            class="inline-block bg-white text-[#144586] px-12 py-5 rounded-xl font-bold text-xl hover:bg-[#b6b4ad] hover:text-white transition-all duration-300 transform hover:scale-105 shadow-2xl">
            <i class="fas fa-envelope mr-3"></i> Contactez-Nous
        </a>
    </div>
</section>

@include('profile.partials.footer')

@endsection

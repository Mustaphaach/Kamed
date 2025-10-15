@extends('layouts.app')

@section('title', __('messages.our_products') . ' - Kamed')

@section('content')

{{-- Hero Section - Redesigned --}}
<section class="relative h-[70vh] min-h-[600px] flex items-center justify-center overflow-hidden bg-gradient-to-br from-[#144586] via-[#1a5aa8] to-[#0d3461]">
    {{-- Animated Background --}}
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-[500px] h-[500px] bg-[#b6b4ad]/20 rounded-full blur-3xl animate-float" style="top: -10%; right: -5%;"></div>
        <div class="absolute w-[400px] h-[400px] bg-white/10 rounded-full blur-3xl animate-float" style="top: 40%; left: -10%; animation-delay: 2s;"></div>
        <div class="absolute w-[600px] h-[600px] bg-[#b6b4ad]/15 rounded-full blur-3xl animate-float" style="bottom: -20%; right: 20%; animation-delay: 4s;"></div>
    </div>
    
    {{-- Grid Pattern Overlay --}}
    <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
        <div class="text-center mb-12">
            {{-- Breadcrumb --}}
            <nav class="flex justify-center items-center space-x-2 text-sm mb-8">
                <a href="{{ route('home') }}" class="text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-home mr-1"></i> {{ __('messages.home') }}
                </a>
                <i class="fas fa-chevron-right text-white/60 text-xs"></i>
                <span class="text-white font-semibold">{{ __('messages.our_products') }}</span>
            </nav>
            
            {{-- Title with animation --}}
            <h1 class="text-6xl md:text-7xl lg:text-8xl font-black text-white mb-6 tracking-tight" data-gsap="hero-title">
                {{ __('messages.our') }} <span class="text-[#b6b4ad]">{{ __('messages.products') }}</span>
            </h1>
            <div class="w-32 h-1.5 bg-gradient-to-r from-transparent via-[#b6b4ad] to-transparent mx-auto mb-8"></div>
            <p class="text-xl md:text-2xl text-white/90 max-w-3xl mx-auto leading-relaxed" data-gsap="hero-subtitle">
                {{ __('messages.products_hero_subtitle') }}
            </p>
            
            {{-- Stats --}}
            <div class="flex flex-wrap justify-center gap-8 mt-12">
                <div class="text-center">
                    <div class="text-4xl font-black text-[#b6b4ad]">{{ $products->total() }}+</div>
                    <div class="text-white/80 text-sm uppercase tracking-wider mt-1">{{ __('messages.products') }}</div>
                </div>
                <div class="h-12 w-px bg-white/20"></div>
                <div class="text-center">
                    <div class="text-4xl font-black text-[#b6b4ad]">{{ $categories->count() }}</div>
                    <div class="text-white/80 text-sm uppercase tracking-wider mt-1">{{ __('messages.categories') }}</div>
                </div>
                <div class="h-12 w-px bg-white/20"></div>
                <div class="text-center">
                    <div class="text-4xl font-black text-[#b6b4ad]">100%</div>
                    <div class="text-white/80 text-sm uppercase tracking-wider mt-1">{{ __('messages.quality') }}</div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Scroll Indicator --}}
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce" data-gsap="scroll-indicator">
        <div class="w-8 h-12 border-2 border-white/50 rounded-full flex items-start justify-center p-2">
            <div class="w-1 h-3 bg-white/70 rounded-full animate-pulse"></div>
        </div>
    </div>
</section>

{{-- Products Section - Redesigned --}}
<section class="py-20 bg-gradient-to-br from-gray-50 via-white to-gray-50 relative">
    {{-- Decorative Elements --}}
    <div class="absolute top-0 right-0 w-64 h-64 bg-[#144586]/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-[#b6b4ad]/5 rounded-full blur-3xl"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
        
        {{-- Category Quick Filter Pills - New Design --}}
        <div class="mb-12">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('products.filter') }}" 
                   class="group px-6 py-3 rounded-full font-semibold transition-all duration-300 {{ !request('category') ? 'bg-[#144586] text-white shadow-lg shadow-[#144586]/30' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                    <i class="fas fa-th mr-2"></i> {{ __('messages.all') }}
                    <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ !request('category') ? 'bg-white/20' : 'bg-gray-200' }}">{{ $products->total() }}</span>
                </a>
                @foreach($categories as $category)
                <a href="{{ route('products.filter', ['category' => $category->slug]) }}" 
                   class="group px-6 py-3 rounded-full font-semibold transition-all duration-300 {{ request('category') == $category->slug ? 'bg-[#144586] text-white shadow-lg shadow-[#144586]/30' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                    <i class="fas fa-tag mr-2"></i> {{ $category->name }}
                    <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ request('category') == $category->slug ? 'bg-white/20' : 'bg-gray-200' }}">{{ $category->products_count }}</span>
                </a>
                @endforeach
            </div>
        </div>
        
        <div class="flex flex-col lg:flex-row gap-8">
            
            {{-- Sidebar Filters - Redesigned --}}
            <div class="lg:w-80 flex-shrink-0">
                <div class="bg-white rounded-3xl shadow-2xl p-8 sticky top-8 border border-gray-100">
                    {{-- Filter Header --}}
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-black text-[#144586] flex items-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-[#144586] to-[#0d3461] rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-sliders-h text-white text-lg"></i>
                            </div>
                            {{ __('messages.filters') }}
                        </h3>
                        @if(request()->hasAny(['search', 'category', 'min_price', 'max_price', 'badge']))
                        <a href="{{ route('products.filter') }}" 
                           class="text-sm text-red-500 hover:text-red-600 font-semibold flex items-center group">
                            <i class="fas fa-times-circle mr-1 group-hover:rotate-90 transition-transform"></i>
                            {{ __('messages.clear') }}
                        </a>
                        @endif
                    </div>
                    
                    <form method="GET" action="{{ route('products.filter') }}" id="filterForm" class="space-y-6">
                        
                        {{-- Search - Enhanced --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-search text-[#144586] mr-2"></i> {{ __('messages.search') }}
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}" 
                                       placeholder="{{ __('messages.search_product_placeholder') }}"
                                       class="w-full pl-12 pr-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#144586] focus:border-[#144586] transition-all text-sm placeholder:text-gray-400">
                                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        
                        {{-- Divider --}}
                        <div class="border-t border-gray-100"></div>
                        
                        {{-- Categories - Enhanced with Icons --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-th-large text-[#144586] mr-2"></i> {{ __('messages.categories') }}
                            </label>
                            <div class="space-y-2 max-h-64 overflow-y-auto custom-scrollbar">
                                <label class="flex items-center cursor-pointer group p-3 rounded-xl hover:bg-gray-50 transition-all">
                                    <input type="radio" 
                                           name="category" 
                                           value="" 
                                           {{ !request('category') ? 'checked' : '' }}
                                           class="form-radio text-[#144586] focus:ring-[#144586] w-4 h-4">
                                    <span class="ml-3 text-gray-700 group-hover:text-[#144586] font-medium flex-1">{{ __('messages.all_categories') }}</span>
                                    <span class="px-2 py-0.5 bg-gray-200 rounded-full text-xs font-semibold text-gray-600">{{ $products->total() }}</span>
                                </label>
                                @foreach($categories as $category)
                                <label class="flex items-center cursor-pointer group p-3 rounded-xl hover:bg-gray-50 transition-all {{ request('category') == $category->slug ? 'bg-[#144586]/5 border border-[#144586]/20' : '' }}">
                                    <input type="radio" 
                                           name="category" 
                                           value="{{ $category->slug }}" 
                                           {{ request('category') == $category->slug ? 'checked' : '' }}
                                           class="form-radio text-[#144586] focus:ring-[#144586] w-4 h-4">
                                    <span class="ml-3 text-gray-700 group-hover:text-[#144586] font-medium flex-1">{{ $category->name }}</span>
                                    <span class="px-2 py-0.5 bg-[#144586]/10 rounded-full text-xs font-semibold text-[#144586]">{{ $category->products_count }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        
                        {{-- Divider --}}
                        <div class="border-t border-gray-100"></div>
                        
                        {{-- Price Range - Enhanced --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-money-bill-wave text-[#144586] mr-2"></i> {{ __('messages.price_mad') }}
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="relative">
                                    <input type="number" 
                                           name="min_price" 
                                           value="{{ request('min_price') }}" 
                                           placeholder="{{ __('messages.min') }}"
                                           class="w-full pl-8 pr-3 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#144586] focus:border-[#144586] transition-all text-sm">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-semibold">DH</span>
                                </div>
                                <div class="relative">
                                    <input type="number" 
                                           name="max_price" 
                                           value="{{ request('max_price') }}" 
                                           placeholder="{{ __('messages.max') }}"
                                           class="w-full pl-8 pr-3 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#144586] focus:border-[#144586] transition-all text-sm">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-semibold">DH</span>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Divider --}}
                        <div class="border-t border-gray-100"></div>
                        
                        {{-- Badge Filter - Enhanced --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-star text-[#144586] mr-2"></i> {{ __('messages.badges') }}
                            </label>
                            <select name="badge" 
                                    class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#144586] focus:border-[#144586] transition-all text-sm font-medium appearance-none bg-white bg-no-repeat bg-right pr-10" 
                                    style="background-image: url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%23144586\'%3E%3Cpath stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 9l-7 7-7-7\'%3E%3C/path%3E%3C/svg%3E'); background-size: 1.5rem; background-position: right 0.75rem center;">
                                <option value="">{{ __('messages.all_badges') }}</option>
                                <option value="Nouveau" {{ request('badge') == 'Nouveau' ? 'selected' : '' }}>🆕 {{ __('messages.badge_new') }}</option>
                                <option value="Promo" {{ request('badge') == 'Promo' ? 'selected' : '' }}>🔥 {{ __('messages.badge_promo') }}</option>
                                <option value="Top" {{ request('badge') == 'Top' ? 'selected' : '' }}>⭐ {{ __('messages.badge_top') }}</option>
                                <option value="Pro" {{ request('badge') == 'Pro' ? 'selected' : '' }}>💼 {{ __('messages.badge_pro') }}</option>
                                <option value="Eco" {{ request('badge') == 'Eco' ? 'selected' : '' }}>🌿 {{ __('messages.badge_eco') }}</option>
                                <option value="Best Seller" {{ request('badge') == 'Best Seller' ? 'selected' : '' }}>👑 {{ __('messages.badge_best_seller') }}</option>
                            </select>
                        </div>
                        
                        {{-- Filter Buttons - Enhanced --}}
                        <div class="pt-4">
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-[#144586] to-[#0d3461] text-white px-6 py-4 rounded-xl font-bold hover:shadow-lg hover:shadow-[#144586]/30 transition-all duration-300 transform hover:scale-[1.02] mb-3">
                                <i class="fas fa-check-circle mr-2"></i> {{ __('messages.apply_filters') }}
                            </button>
                            <a href="{{ route('products.filter') }}" 
                               class="block w-full bg-gray-100 text-gray-700 px-6 py-4 rounded-xl font-bold hover:bg-gray-200 transition-all duration-300 text-center">
                                <i class="fas fa-redo mr-2"></i> {{ __('messages.reset') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            {{-- Products Grid - Redesigned --}}
            <div class="flex-1">
                
                {{-- Results Header - Enhanced --}}
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-3xl font-black text-[#144586] mb-2">
                                {{ $products->total() }} 
                                <span class="text-gray-600 font-normal text-xl">
                                    {{ $products->total() > 1 ? __('messages.products_found') : __('messages.product_found') }}
                                </span>
                            </h2>
                            @if(request('category'))
                                <p class="text-gray-600 flex items-center">
                                    <i class="fas fa-tag text-[#144586] mr-2"></i>
                                    {{ __('messages.category') }}: <span class="font-semibold ml-1">{{ $categories->where('slug', request('category'))->first()->name ?? __('messages.this_category') }}</span>
                                </p>
                            @endif
                        </div>
                        
                        {{-- View Toggle --}}
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-600 font-medium mr-2">Affichage:</span>
                            <button onclick="setGridView('grid')" id="gridViewBtn" 
                                    class="p-2.5 rounded-lg bg-[#144586] text-white transition-all">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button onclick="setGridView('list')" id="listViewBtn" 
                                    class="p-2.5 rounded-lg bg-gray-200 text-gray-600 hover:bg-gray-300 transition-all">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                @if($products->count() > 0)
                    {{-- Products Grid - Modern Design --}}
                    <div id="productsContainer" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-12">
                        @foreach($products as $product)
                        <div class="group product-card-item bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-[#144586]/30 transform hover:-translate-y-2">
                            {{-- Product Image --}}
                            <div class="relative h-64 overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <div class="text-center">
                                            <i class="fas fa-box text-7xl text-gray-300 mb-3"></i>
                                            <p class="text-gray-400 text-sm">Aucune image</p>
                                        </div>
                                    </div>
                                @endif
                                
                                {{-- Overlay Gradient --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                {{-- Badge --}}
                                @if($product->badge)
                                <div class="absolute top-4 right-4 z-10">
                                    <div class="
                                        @if($product->badge == 'Nouveau') bg-gradient-to-r from-[#144586] to-[#1a5aa8]
                                        @elseif($product->badge == 'Promo') bg-gradient-to-r from-red-500 to-red-600
                                        @elseif($product->badge == 'Top') bg-gradient-to-r from-green-500 to-green-600
                                        @elseif($product->badge == 'Pro') bg-gradient-to-r from-yellow-500 to-yellow-600
                                        @elseif($product->badge == 'Best Seller') bg-gradient-to-r from-purple-500 to-purple-600
                                        @elseif($product->badge == 'Eco') bg-gradient-to-r from-emerald-500 to-emerald-600
                                        @else bg-gradient-to-r from-[#144586] to-[#1a5aa8]
                                        @endif
                                        text-white px-4 py-2 rounded-full text-sm font-bold shadow-xl backdrop-blur-sm
                                        flex items-center gap-2 transform group-hover:scale-110 transition-transform">
                                        <i class="fas fa-star text-xs"></i>
                                        {{ $product->badge }}
                                    </div>
                                </div>
                                @endif
                                
                                {{-- Category Badge --}}
                                <div class="absolute top-4 left-4 z-10">
                                    <a href="{{ route('products.filter', ['category' => $product->category->slug]) }}" 
                                       class="inline-flex items-center gap-2 bg-white/95 backdrop-blur-sm px-4 py-2 rounded-full text-xs font-bold text-[#144586] hover:bg-[#144586] hover:text-white transition-all shadow-lg group/cat">
                                        <i class="fas fa-tag text-xs"></i>
                                        {{ $product->category->name }}
                                    </a>
                                </div>
                                
                                {{-- Quick View Overlay --}}
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 z-20">
                                    <a href="{{ route('product.show', $product->slug) }}" 
                                       class="bg-white text-[#144586] px-6 py-3 rounded-full font-bold shadow-2xl transform scale-90 group-hover:scale-100 transition-all hover:bg-[#144586] hover:text-white">
                                        <i class="fas fa-eye mr-2"></i> Voir Détails
                                    </a>
                                </div>
                            </div>
                            
                            {{-- Product Info --}}
                            <div class="p-6">
                                <a href="{{ route('product.show', $product->slug) }}" 
                                   class="block group/title">
                                    <h4 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover/title:text-[#144586] transition-colors">
                                        {{ $product->name }}
                                    </h4>
                                </a>
                                
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                                    {{ Str::limit($product->description, 80) }}
                                </p>
                                
                                {{-- Price Section - Enhanced --}}
                                <div class="flex items-center justify-between mb-5 pb-5 border-b border-gray-100">
                                    @if($product->price > 0)
                                        <div>
                                            <span class="text-3xl font-black text-[#144586]">
                                                {{ number_format($product->price, 0) }}
                                            </span>
                                            <span class="text-gray-600 font-semibold">
                                                MAD
                                                @if($product->unit)
                                                    <span class="text-sm">/{{ $product->unit }}</span>
                                                @endif
                                            </span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-calculator text-[#144586]"></i>
                                            <span class="text-lg font-bold text-[#144586]">Sur devis</span>
                                        </div>
                                    @endif
                                    
                                    {{-- Favorite Button --}}
                                    <button class="w-10 h-10 rounded-full bg-gray-100 hover:bg-red-500 text-gray-400 hover:text-white transition-all flex items-center justify-center group/fav">
                                        <i class="far fa-heart group-hover/fav:fas"></i>
                                    </button>
                                </div>
                                
                                {{-- Actions --}}
                                <div class="flex gap-3">
                                    <a href="{{ route('product.show', $product->slug) }}" 
                                       class="flex-1 bg-gradient-to-r from-[#144586] to-[#0d3461] text-white px-4 py-3 rounded-xl font-bold text-center hover:shadow-lg hover:shadow-[#144586]/30 transition-all transform hover:scale-[1.02]">
                                        <i class="fas fa-info-circle mr-2"></i> Détails
                                    </a>
                                    <a href="{{ route('contact') }}" 
                                       class="bg-[#b6b4ad] hover:bg-[#a09e97] text-white px-4 py-3 rounded-xl transition-all flex items-center justify-center group/contact">
                                        <i class="fas fa-envelope group-hover/contact:scale-110 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    {{-- Pagination - Enhanced --}}
                    <div class="flex justify-center">
                        <div class="bg-white rounded-2xl shadow-lg px-6 py-4 border border-gray-100">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    </div>
                    
                @else
                    {{-- Empty State - Redesigned --}}
                    <div class="bg-white rounded-3xl shadow-2xl p-16 text-center border border-gray-100">
                        <div class="max-w-md mx-auto">
                            {{-- Animated Icon --}}
                            <div class="relative inline-block mb-8">
                                <div class="absolute inset-0 bg-[#144586]/10 rounded-full blur-2xl animate-pulse"></div>
                                <div class="relative w-32 h-32 mx-auto bg-gradient-to-br from-[#144586]/10 to-[#b6b4ad]/10 rounded-full flex items-center justify-center">
                                    <i class="fas fa-search text-6xl text-[#144586]/30"></i>
                                </div>
                            </div>
                            
                            <h3 class="text-3xl font-black text-gray-800 mb-4">{{ __('messages.no_products_found') }}</h3>
                            <p class="text-gray-600 mb-8 text-lg">
                                {{ __('messages.no_products_message') }}
                            </p>
                            
                            {{-- Suggestions --}}
                            <div class="bg-gray-50 rounded-2xl p-6 mb-8 text-left">
                                <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                                    {{ __('messages.suggestions') }}:
                                </h4>
                                <ul class="space-y-2 text-gray-600">
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                        <span>{{ __('messages.check_spelling') }}</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                        <span>{{ __('messages.use_general_keywords') }}</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                        <span>{{ __('messages.try_another_category') }}</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                        <span>{{ __('messages.expand_price_range') }}</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                <a href="{{ route('products.filter') }}" 
                                   class="inline-flex items-center justify-center bg-gradient-to-r from-[#144586] to-[#0d3461] text-white px-8 py-4 rounded-xl font-bold hover:shadow-lg hover:shadow-[#144586]/30 transition-all transform hover:scale-105">
                                    <i class="fas fa-undo mr-2"></i> {{ __('messages.reset_filters') }}
                                </a>
                                <a href="{{ route('contact') }}" 
                                   class="inline-flex items-center justify-center bg-[#b6b4ad] text-white px-8 py-4 rounded-xl font-bold hover:bg-[#a09e97] transition-all transform hover:scale-105">
                                    <i class="fas fa-envelope mr-2"></i> {{ __('messages.contact_us') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
                
            </div>
        </div>
        
    </div>
</section>

{{-- CTA Section - Redesigned --}}
<section class="py-32 relative overflow-hidden">
    {{-- Animated Background --}}
    <div class="absolute inset-0 bg-gradient-to-br from-[#144586] via-[#1a5aa8] to-[#0d3461]"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute w-[600px] h-[600px] bg-white rounded-full blur-3xl animate-float" style="top: -20%; right: -10%;"></div>
        <div class="absolute w-[500px] h-[500px] bg-[#b6b4ad] rounded-full blur-3xl animate-float" style="bottom: -20%; left: -10%; animation-delay: 2s;"></div>
    </div>
    
    {{-- Pattern Overlay --}}
    <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 text-center relative z-10">
        <div class="max-w-4xl mx-auto">
            {{-- Icon --}}
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl mb-8">
                <i class="fas fa-headset text-4xl text-white"></i>
            </div>
            
            <h2 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                Besoin d'Aide pour<br>Choisir un Produit?
            </h2>
            <div class="w-32 h-1.5 bg-gradient-to-r from-transparent via-[#b6b4ad] to-transparent mx-auto mb-8"></div>
            <p class="text-xl md:text-2xl text-white/90 mb-12 leading-relaxed">
                Notre équipe d'experts est à votre disposition pour vous conseiller<br class="hidden md:block">
                et répondre à toutes vos questions sur nos produits
            </p>
            
            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('contact') }}"
                    class="group inline-flex items-center bg-white text-[#144586] px-10 py-5 rounded-2xl font-bold text-lg hover:bg-[#b6b4ad] hover:text-white transition-all duration-300 transform hover:scale-105 shadow-2xl">
                    <i class="fas fa-envelope mr-3 group-hover:rotate-12 transition-transform"></i> 
                    Contactez-Nous
                    <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
                </a>
                <a href="tel:+212522000000"
                    class="group inline-flex items-center bg-[#b6b4ad] text-white px-10 py-5 rounded-2xl font-bold text-lg hover:bg-white hover:text-[#144586] transition-all duration-300 transform hover:scale-105 shadow-2xl">
                    <i class="fas fa-phone mr-3 group-hover:rotate-12 transition-transform"></i> 
                    Appelez-Nous
                </a>
            </div>
            
            {{-- Contact Info --}}
            <div class="mt-12 pt-8 border-t border-white/20">
                <div class="flex flex-wrap justify-center gap-8 text-white/80">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-clock text-[#b6b4ad]"></i>
                        <span>Lun - Ven: 8h - 18h</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-envelope text-[#b6b4ad]"></i>
                        <span>contact@kamed.ma</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone text-[#b6b4ad]"></i>
                        <span>+212 522 00 00 00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('profile.partials.footer')

{{-- Custom JavaScript --}}
<script>
    // Grid/List View Toggle
    function setGridView(view) {
        const container = document.getElementById('productsContainer');
        const gridBtn = document.getElementById('gridViewBtn');
        const listBtn = document.getElementById('listViewBtn');
        
        if (view === 'grid') {
            container.classList.remove('grid-cols-1');
            container.classList.add('md:grid-cols-2', 'xl:grid-cols-3');
            gridBtn.classList.add('bg-[#144586]', 'text-white');
            gridBtn.classList.remove('bg-gray-200', 'text-gray-600');
            listBtn.classList.add('bg-gray-200', 'text-gray-600');
            listBtn.classList.remove('bg-[#144586]', 'text-white');
            
            // Update card items
            document.querySelectorAll('.product-card-item').forEach(item => {
                item.classList.remove('flex', 'flex-row');
            });
        } else {
            container.classList.add('grid-cols-1');
            container.classList.remove('md:grid-cols-2', 'xl:grid-cols-3');
            listBtn.classList.add('bg-[#144586]', 'text-white');
            listBtn.classList.remove('bg-gray-200', 'text-gray-600');
            gridBtn.classList.add('bg-gray-200', 'text-gray-600');
            gridBtn.classList.remove('bg-[#144586]', 'text-white');
            
            // Update card items to horizontal layout
            document.querySelectorAll('.product-card-item').forEach(item => {
                item.classList.add('flex', 'flex-row');
            });
        }
        
        // Save preference
        localStorage.setItem('productsView', view);
    }
    
    // Load saved view preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('productsView');
        if (savedView) {
            setGridView(savedView);
        }
    });
    
    // Custom scrollbar styles
    const style = document.createElement('style');
    style.textContent = `
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #144586;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #0d3461;
        }
    `;
    document.head.appendChild(style);
</script>

@endsection

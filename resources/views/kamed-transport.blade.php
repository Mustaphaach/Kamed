@vite(['resources/css/app.css', 'resources/js/app.js'])

{{-- Preloader --}}
<x-preloader />

@include('profile.partials.header')

{{-- GSAP CDN with ScrollTrigger --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

{{-- Custom Styles for Kamed Transport --}}
<style>
    .hero-gradient {
        background: linear-gradient(135deg, #144586 0%, #1958ab 50%, #0f3460 100%);
    }
    
    .glass-morphism {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .product-card {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .product-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .product-card:hover::before {
        left: 100%;
    }
    
    .product-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(20, 69, 134, 0.3);
    }
    
    .section-divider {
        height: 4px;
        width: 80px;
        background: linear-gradient(90deg, #144586, #b6b4ad);
        margin: 0 auto 2rem;
        border-radius: 2px;
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .parallax-section {
        position: relative;
        overflow: hidden;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #144586 0%, #1958ab 100%);
        transition: all 0.3s ease;
    }
    
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #1958ab 0%, #144586 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(20, 69, 134, 0.4);
    }
</style>

{{-- Hero Section with Enhanced Design --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20" id="hero-section">
    {{-- Animated Background Gradient --}}
    <div class="absolute inset-0 hero-gradient"></div>
    
    {{-- Animated Particles Background --}}
    <div class="absolute inset-0 opacity-30">
        <div class="absolute w-96 h-96 bg-white rounded-full blur-3xl opacity-10 animate-float" style="top: 10%; left: 10%;"></div>
        <div class="absolute w-96 h-96 bg-[#b6b4ad] rounded-full blur-3xl opacity-10 animate-float" style="top: 50%; right: 10%; animation-delay: 1s;"></div>
        <div class="absolute w-96 h-96 bg-white rounded-full blur-3xl opacity-10 animate-float" style="bottom: 10%; left: 30%; animation-delay: 2s;"></div>
    </div>
    
    {{-- Background Video --}}
    <video class="absolute inset-0 w-full h-full object-cover opacity-20" autoplay loop muted playsinline>
        <source src="https://cdn.pixabay.com/video/2016/02/14/2165-155327596_large.mp4" type="video/mp4" />
    </video>
    
    {{-- Content --}}
    <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-12 py-20">
        <div class="text-center max-w-5xl mx-auto">
            {{-- Title --}}
            <div class="hero-title mb-6" data-gsap="hero-title">
                <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-4 leading-tight">
                    Kamed <span class="text-[#b6b4ad]">Transport</span>
                </h1>
                <div class="section-divider bg-white opacity-70"></div>
            </div>
            
            {{-- Subtitle --}}
            <p class="hero-subtitle text-xl md:text-3xl text-white opacity-90 mb-12 font-light" data-gsap="hero-subtitle">
                {{ __('messages.your_trusted_transport_solutions') }}
            </p>
            
            {{-- Search Card --}}
            <div class="hero-card glass-morphism rounded-2xl shadow-2xl p-8 md:p-10 max-w-4xl mx-auto" data-gsap="hero-card">
                <h2 class="text-3xl font-bold text-[#144586] mb-8">{{ __('messages.find_your_solution') }}</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    {{-- Category Filter --}}
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('messages.category') }}</label>
                        <select id="categoryFilter" class="w-full p-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#144586] text-gray-700 transition-all hover:border-[#b6b4ad]">
                            <option value="">{{ __('messages.all_categories') }}</option>
                            <option value="carburant">{{ __('messages.fuel') }}</option>
                            <option value="location">{{ __('messages.rental') }}</option>
                            <option value="acier">{{ __('messages.steel') }}</option>
                        </select>
                    </div>
                    
                    {{-- Type Filter --}}
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('messages.type') }}</label>
                        <select id="typeFilter" class="w-full p-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#144586] text-gray-700 transition-all hover:border-[#b6b4ad]" disabled>
                            <option value="">{{ __('messages.all_types') }}</option>
                        </select>
                    </div>
                    
                    {{-- Search Bar --}}
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('messages.search') }}</label>
                        <input type="text" id="searchBar" placeholder="{{ __('messages.search_product_placeholder') }}" class="w-full p-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#144586] transition-all hover:border-[#b6b4ad]">
                    </div>
                </div>
                
                {{-- CTA Button --}}
                <button id="searchButton" class="btn-primary-custom w-full md:w-auto px-10 py-4 text-white text-lg font-semibold rounded-xl shadow-lg">
                    <i class="fas fa-search mr-2"></i> {{ __('messages.search') }}
                </button>
            </div>
        </div>
    </div>
    
    {{-- Scroll Indicator --}}
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce" data-gsap="scroll-indicator">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

{{-- Lubrifiants Section --}}
<section class="py-24 bg-gradient-to-br from-gray-50 to-white parallax-section" id="lubrifiant-section">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-20">
            {{-- Image Gallery --}}
            <div class="lubrifiant-gallery relative" data-gsap="lubrifiant-gallery">
                <div class="relative h-96 rounded-3xl overflow-hidden shadow-2xl">
                    <img src="https://i.postimg.cc/52cvp5qX/i.webp" alt="Lubrifiants" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#144586] to-transparent opacity-60"></div>
                    <div class="absolute bottom-8 left-8 right-8">
                        <h3 class="text-3xl font-bold text-white mb-2">Lubrifiants Premium</h3>
                        <p class="text-white opacity-90">Qualité professionnelle</p>
                    </div>
                </div>
            </div>
            
            {{-- Content --}}
            <div class="lubrifiant-content" data-gsap="lubrifiant-content">
                <h2 class="text-5xl font-extrabold text-[#144586] mb-4">{{ __('messages.fuel_services') }}</h2>
                <div class="section-divider"></div>
                <p class="text-xl text-gray-700 mb-8 leading-relaxed">
                    {{ __('messages.secure_reliable_fuel_transport') }}
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-12 h-12 bg-[#144586] rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">{{ __('messages.premium_quality') }}</h4>
                            <p class="text-sm text-gray-600">{{ __('messages.certified_products') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-12 h-12 bg-[#b6b4ad] rounded-full flex items-center justify-center">
                            <i class="fas fa-shipping-fast text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">{{ __('messages.fast_delivery') }}</h4>
                            <p class="text-sm text-gray-600">{{ __('messages.express_service') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Product Slider --}}
        <div class="lubrifiant-products">
            <h3 class="text-4xl font-bold text-center text-[#144586] mb-12" data-gsap="section-title">{{ __('messages.our_lubricant_products') }}</h3>
            
            {{-- Product Slider Container --}}
            <div class="relative product-slider-wrapper">
                {{-- Navigation Arrows --}}
                <button onclick="scrollProductSlider('lubrifiant', -1)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white hover:bg-[#144586] text-[#144586] hover:text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all duration-300 -ml-6">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="scrollProductSlider('lubrifiant', 1)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white hover:bg-[#144586] text-[#144586] hover:text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all duration-300 -mr-6">
                    <i class="fas fa-chevron-right"></i>
                </button>

                {{-- Slider Track --}}
                <div class="overflow-hidden" id="lubrifiantProductSlider">
                    <div class="flex gap-6 transition-transform duration-500 ease-out" id="lubrifiantProductTrack">
                        
                        @php
                            $carburantProducts = $products->where('category.slug', 'carburant')->take(10);
                        @endphp
                        
                        @forelse($carburantProducts as $product)
                        {{-- Product Card --}}
                        <div class="product-card bg-white rounded-2xl shadow-xl overflow-hidden flex-shrink-0" style="width: 320px;">
                            <div class="relative h-56 overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <img src="https://i.postimg.cc/ZqT6MSfK/SILOL-3c-frei-L-2009.webp" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @endif
                                
                                @if($product->badge)
                                <div class="absolute top-4 right-4 
                                    @if($product->badge == 'Nouveau') bg-[#144586]
                                    @elseif($product->badge == 'Promo') bg-red-500
                                    @elseif($product->badge == 'Top') bg-green-500
                                    @elseif($product->badge == 'Pro') bg-purple-500
                                    @elseif($product->badge == 'Spécialisé') bg-orange-500
                                    @else bg-[#144586]
                                    @endif
                                    text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $product->badge }}
                                </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h4 class="text-xl font-bold text-[#144586] mb-2">{{ $product->name }}</h4>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($product->description, 60) }}</p>
                                <div class="flex items-center justify-between">
                                    @if($product->price > 0)
                                        <span class="text-2xl font-bold text-[#144586]">{{ number_format($product->price, 0) }} MAD<span class="text-sm font-normal">/{{ $product->unit }}</span></span>
                                    @else
                                        <span class="text-lg font-bold text-[#144586]">{{ __('messages.on_quote') }}</span>
                                    @endif
                                    <a href="{{ route('product.show', $product->slug) }}" class="btn-primary-custom px-4 py-2 text-white rounded-lg text-sm hover:bg-[#0d3461] transition-colors">
                                        <i class="fas fa-eye mr-1"></i> {{ __('messages.view') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="w-full text-center py-12">
                            <p class="text-gray-500 text-lg">{{ __('messages.no_products_available') }}</p>
                        </div>
                        @endforelse

                    </div>
                </div>
            </div>
            
            {{-- View All Button --}}
            <div class="text-center mt-12">
                <a href="{{ route('products.filter', ['category' => 'carburant']) }}" 
                   class="inline-block bg-[#144586] text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#0d3461] transition-all duration-300 transform hover:scale-105 shadow-xl">
                    <i class="fas fa-th-large mr-2"></i> {{ __('messages.view_all_fuel_products') }}
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Batteries Section --}}
<section class="py-24 bg-white parallax-section" id="batterie-section">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-20">
            {{-- Content --}}
            <div class="batterie-content" data-gsap="batterie-content">
                <h2 class="text-5xl font-extrabold text-[#144586] mb-4">{{ __('messages.rental_services') }}</h2>
                <div class="section-divider"></div>
                <p class="text-xl text-gray-700 mb-8 leading-relaxed">
                    {{ __('messages.vehicle_rental_logistics') }}
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-battery-full text-[#144586] text-2xl"></i>
                        <span class="text-lg text-gray-700">{{ __('messages.high_performance_batteries') }}</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-tools text-[#144586] text-2xl"></i>
                        <span class="text-lg text-gray-700">{{ __('messages.professional_installation') }}</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-shield-alt text-[#144586] text-2xl"></i>
                        <span class="text-lg text-gray-700">{{ __('messages.extended_warranty') }}</span>
                    </li>
                </ul>
            </div>
            
            {{-- Image Gallery --}}
            <div class="batterie-gallery relative" data-gsap="batterie-gallery">
                <div class="relative h-96 rounded-3xl overflow-hidden shadow-2xl">
                    <img src="https://i.postimg.cc/x1hjVY18/l-intro-1724176596.jpg" alt="Batteries" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#b6b4ad] to-transparent opacity-60"></div>
                </div>
            </div>
        </div>
        
        {{-- Products Grid --}}
        <div class="batterie-products">
            <h3 class="text-4xl font-bold text-center text-[#144586] mb-12" data-gsap="section-title">{{ __('messages.our_battery_products') }}</h3>
            
            {{-- Product Slider Container --}}
            <div class="relative product-slider-wrapper">
                {{-- Navigation Arrows --}}
                <button onclick="scrollProductSlider('batterie', -1)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white hover:bg-[#144586] text-[#144586] hover:text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all duration-300 -ml-6">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="scrollProductSlider('batterie', 1)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white hover:bg-[#144586] text-[#144586] hover:text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all duration-300 -mr-6">
                    <i class="fas fa-chevron-right"></i>
                </button>

                {{-- Slider Track --}}
                <div class="overflow-hidden" id="batterieProductSlider">
                    <div class="flex gap-6 transition-transform duration-500 ease-out" id="batterieProductTrack">
                        
                        @php
                            $locationProducts = $products->where('category.slug', 'location')->take(10);
                        @endphp
                        
                        @forelse($locationProducts as $product)
                        {{-- Product Card --}}
                        <div class="product-card bg-white rounded-2xl shadow-xl overflow-hidden flex-shrink-0" style="width: 320px;">
                            <div class="relative h-56 overflow-hidden bg-gray-100">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-4">
                                @else
                                    <img src="https://i.postimg.cc/XNKWY9BS/STATION-TOTALE-CTS-A100-1-1.jpg" alt="{{ $product->name }}" class="w-full h-full object-contain p-4">
                                @endif
                                
                                @if($product->badge)
                                <div class="absolute top-4 right-4 
                                    @if($product->badge == 'Nouveau') bg-[#144586]
                                    @elseif($product->badge == 'Promo') bg-red-500
                                    @elseif($product->badge == 'Top') bg-green-500
                                    @elseif($product->badge == 'Pro') bg-yellow-500
                                    @elseif($product->badge == 'Populaire') bg-purple-500
                                    @elseif($product->badge == 'Premium') bg-orange-500
                                    @else bg-[#144586]
                                    @endif
                                    text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $product->badge }}
                                </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h4 class="text-xl font-bold text-[#144586] mb-2">{{ $product->name }}</h4>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($product->description, 60) }}</p>
                                <div class="flex items-center justify-between">
                                    @if($product->price > 0)
                                        <span class="text-2xl font-bold text-[#144586]">{{ number_format($product->price, 0) }} MAD<span class="text-sm font-normal">/{{ $product->unit }}</span></span>
                                    @else
                                        <span class="text-lg font-bold text-[#144586]">Sur devis</span>
                                    @endif
                                    <a href="{{ route('product.show', $product->slug) }}" class="btn-primary-custom px-4 py-2 text-white rounded-lg text-sm hover:bg-[#0d3461] transition-colors">
                                        <i class="fas fa-eye mr-1"></i> Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="w-full text-center py-12">
                            <p class="text-gray-500 text-lg">Aucun produit disponible pour le moment.</p>
                        </div>
                        @endforelse

                    </div>
                </div>
            </div>
            
            {{-- View All Button --}}
            <div class="text-center mt-12">
                <a href="{{ route('products.filter', ['category' => 'location']) }}" 
                   class="inline-block bg-[#144586] text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#0d3461] transition-all duration-300 transform hover:scale-105 shadow-xl">
                    <i class="fas fa-th-large mr-2"></i> {{ __('messages.view_all_rental_products') }}
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Liquides Section --}}
<section class="py-24 bg-gradient-to-br from-gray-50 to-white parallax-section" id="liquides-section">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        <div class="text-center mb-16" data-gsap="section-header">
            <h2 class="text-5xl font-extrabold text-[#144586] mb-4">{{ __('messages.steel_services') }}</h2>
            <div class="section-divider"></div>
            <p class="text-xl text-gray-700 max-w-3xl mx-auto">
                {{ __('messages.specialized_steel_transport') }}
            </p>
        </div>
        
        {{-- Product Slider --}}
        <h3 class="text-4xl font-bold text-center text-[#144586] mb-12" data-gsap="section-title">{{ __('messages.our_steel_services') }}</h3>
        
        <div class="relative product-slider-wrapper">
            {{-- Navigation Arrows --}}
            <button onclick="scrollProductSlider('liquides', -1)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white hover:bg-[#144586] text-[#144586] hover:text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all duration-300 -ml-6">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button onclick="scrollProductSlider('liquides', 1)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white hover:bg-[#144586] text-[#144586] hover:text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center transition-all duration-300 -mr-6">
                <i class="fas fa-chevron-right"></i>
            </button>

            {{-- Slider Track --}}
            <div class="overflow-hidden" id="liquidesProductSlider">
                <div class="flex gap-6 transition-transform duration-500 ease-out" id="liquidesProductTrack">
                    
                    @php
                        $acierProducts = $products->where('category.slug', 'acier')->take(10);
                    @endphp
                    
                    @forelse($acierProducts as $product)
                    {{-- Product Card --}}
                    <div class="product-card bg-white rounded-2xl shadow-xl overflow-hidden flex-shrink-0" style="width: 320px;">
                        <div class="relative h-56 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://i.postimg.cc/wjxGDShL/liquide-2.webp" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @endif
                            
                            @if($product->badge)
                            <div class="absolute top-4 right-4 
                                @if($product->badge == 'Nouveau') bg-[#144586]
                                @elseif($product->badge == 'Promo') bg-red-500
                                @elseif($product->badge == 'Top') bg-green-500
                                @elseif($product->badge == 'Spécialisé') bg-orange-500
                                @elseif($product->badge == 'Pro') bg-purple-500
                                @else bg-[#144586]
                                @endif
                                text-white px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $product->badge }}
                            </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h4 class="text-xl font-bold text-[#144586] mb-2">{{ $product->name }}</h4>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($product->description, 60) }}</p>
                            <div class="flex items-center justify-between">
                                @if($product->price > 0)
                                    <span class="text-2xl font-bold text-[#144586]">{{ number_format($product->price, 0) }} MAD<span class="text-sm font-normal">/{{ $product->unit }}</span></span>
                                @else
                                    <span class="text-lg font-bold text-[#144586]">Sur devis</span>
                                @endif
                                <a href="{{ route('product.show', $product->slug) }}" class="btn-primary-custom px-4 py-2 text-white rounded-lg text-sm hover:bg-[#0d3461] transition-colors">
                                    <i class="fas fa-eye mr-1"></i> Voir
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="w-full text-center py-12">
                        <p class="text-gray-500 text-lg">Aucun produit disponible pour le moment.</p>
                    </div>
                    @endforelse

                </div>
            </div>
            
            {{-- View All Button --}}
            <div class="text-center mt-12">
                <a href="{{ route('products.filter', ['category' => 'acier']) }}" 
                   class="inline-block bg-[#144586] text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#0d3461] transition-all duration-300 transform hover:scale-105 shadow-xl">
                    <i class="fas fa-th-large mr-2"></i> {{ __('messages.view_all_steel_products') }}
                </a>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-24 relative overflow-hidden" data-gsap="cta-section">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute w-96 h-96 bg-white rounded-full blur-3xl animate-float" style="top: 10%; right: 10%;"></div>
        <div class="absolute w-96 h-96 bg-[#b6b4ad] rounded-full blur-3xl animate-float" style="bottom: 10%; left: 10%; animation-delay: 1s;"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 text-center relative z-10">
        <h2 class="text-5xl font-extrabold text-white mb-6">Prêt à Commencer?</h2>
        <p class="text-2xl text-white opacity-90 mb-12 max-w-3xl mx-auto">
            Contactez-nous dès aujourd'hui pour tous vos besoins en distribution. 
            Notre équipe d'experts est prête à vous fournir les meilleures solutions adaptées à vos exigences.
        </p>
        <button onclick="window.location.href='{{ route('contact') }}'"
            class="bg-white text-[#144586] px-12 py-5 rounded-xl font-bold text-xl hover:bg-[#b6b4ad] hover:text-white transition-all duration-300 transform hover:scale-105 shadow-2xl">
            <i class="fas fa-envelope mr-3"></i> Contactez-Nous Maintenant
        </button>
    </div>
</section>

{{-- FOOTER --}}
@include('profile.partials.footer')

{{-- GSAP Animations Script --}}
<script>
    // Product data for filtering
    const productsData = @json($products->items());
    
    document.addEventListener('DOMContentLoaded', function() {
        // Register ScrollTrigger
        gsap.registerPlugin(ScrollTrigger);
        
        // Filter functionality
        const categoryFilter = document.getElementById('categoryFilter');
        const typeFilter = document.getElementById('typeFilter');
        const searchBar = document.getElementById('searchBar');
        const searchButton = document.getElementById('searchButton');
        
        // Populate type filter based on category selection
        categoryFilter.addEventListener('change', function() {
            const selectedCategory = this.value;
            typeFilter.innerHTML = '<option value="">Tous les types</option>';
            
            if (selectedCategory) {
                // Get unique types for the selected category
                const types = new Set();
                productsData.forEach(product => {
                    if (product.category && product.category.slug === selectedCategory && product.type) {
                        // Split types by comma if multiple types exist
                        const productTypes = product.type.split(',').map(t => t.trim());
                        productTypes.forEach(type => types.add(type));
                    }
                });
                
                // Add types to dropdown
                if (types.size > 0) {
                    types.forEach(type => {
                        const option = document.createElement('option');
                        option.value = type;
                        option.textContent = type;
                        typeFilter.appendChild(option);
                    });
                    typeFilter.disabled = false;
                } else {
                    typeFilter.disabled = true;
                }
            } else {
                typeFilter.disabled = true;
            }
        });
        
        // Search functionality
        searchButton.addEventListener('click', handleSearch);
        searchBar.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                handleSearch();
            }
        });
        
        function handleSearch() {
            const category = categoryFilter.value;
            const type = typeFilter.value;
            const search = searchBar.value.trim();
            
            // Build URL with query parameters
            let url = '{{ route("products.filter") }}';
            const params = new URLSearchParams();
            
            if (category) params.append('category', category);
            if (type) params.append('type', type);
            if (search) params.append('search', search);
            
            if (params.toString()) {
                url += '?' + params.toString();
            }
            
            window.location.href = url;
        }
        
        // Hero Section Animations
        gsap.from('[data-gsap="hero-title"]', {
            duration: 1.2,
            y: -100,
            opacity: 0,
            ease: 'power4.out',
            delay: 0.3
        });
        
        gsap.from('[data-gsap="hero-subtitle"]', {
            duration: 1,
            y: 50,
            opacity: 0,
            ease: 'power3.out',
            delay: 0.6
        });
        
        gsap.from('[data-gsap="hero-card"]', {
            duration: 1.2,
            scale: 0.9,
            opacity: 0,
            ease: 'back.out(1.7)',
            delay: 0.9
        });
        
        gsap.from('[data-gsap="scroll-indicator"]', {
            duration: 1,
            y: -20,
            opacity: 0,
            ease: 'power2.out',
            delay: 1.5
        });
        
        // Section Animations with ScrollTrigger
        gsap.utils.toArray('[data-gsap="lubrifiant-gallery"], [data-gsap="batterie-gallery"]').forEach(gallery => {
            gsap.from(gallery, {
                scrollTrigger: {
                    trigger: gallery,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1.2,
                x: -100,
                opacity: 0,
                ease: 'power3.out'
            });
        });
        
        gsap.utils.toArray('[data-gsap="lubrifiant-content"], [data-gsap="batterie-content"]').forEach(content => {
            gsap.from(content, {
                scrollTrigger: {
                    trigger: content,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1.2,
                x: 100,
                opacity: 0,
                ease: 'power3.out'
            });
        });
        
        // Product Grid Stagger Animation
        gsap.utils.toArray('[data-gsap="product-grid"]').forEach(grid => {
            gsap.from(grid.children, {
                scrollTrigger: {
                    trigger: grid,
                    start: 'top 80%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                y: 60,
                opacity: 0,
                stagger: 0.15,
                ease: 'power3.out'
            });
        });
        
        // Section Titles
        gsap.utils.toArray('[data-gsap="section-title"]').forEach(title => {
            gsap.from(title, {
                scrollTrigger: {
                    trigger: title,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 50,
                opacity: 0,
                ease: 'power3.out'
            });
        });
        
        // Section Headers
        gsap.utils.toArray('[data-gsap="section-header"]').forEach(header => {
            gsap.from(header, {
                scrollTrigger: {
                    trigger: header,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                scale: 0.8,
                opacity: 0,
                ease: 'back.out(1.7)'
            });
        });
        
        // CTA Section
        gsap.from('[data-gsap="cta-section"] > div', {
            scrollTrigger: {
                trigger: '[data-gsap="cta-section"]',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1.2,
            y: 80,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Parallax effect for sections
        gsap.utils.toArray('.parallax-section').forEach(section => {
            gsap.to(section, {
                scrollTrigger: {
                    trigger: section,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                y: (i, target) => -100,
                ease: 'none'
            });
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    gsap.to(window, {
                        duration: 1,
                        scrollTo: {y: target, offsetY: 80},
                        ease: 'power3.inOut'
                    });
                }
            });
        });

        // Product Slider Auto-Scroll with Navigation
        const productSliders = {
            lubrifiant: { currentIndex: 0, interval: null },
            batterie: { currentIndex: 0, interval: null },
            liquides: { currentIndex: 0, interval: null }
        };

        function initProductSliders() {
            Object.keys(productSliders).forEach(section => {
                const slider = document.getElementById(`${section}ProductSlider`);
                if (slider) {
                    startAutoScroll(section);
                    
                    // Pause on hover
                    slider.addEventListener('mouseenter', () => stopAutoScroll(section));
                    slider.addEventListener('mouseleave', () => startAutoScroll(section));
                }
            });
        }

        function scrollProductSlider(section, direction) {
            const track = document.getElementById(`${section}ProductTrack`);
            if (!track) return;
            
            const cards = track.querySelectorAll('.product-card');
            const cardWidth = 320 + 24; // card width + gap
            const visibleCards = Math.floor(track.parentElement.offsetWidth / cardWidth);
            const maxIndex = Math.max(0, cards.length - visibleCards);
            
            productSliders[section].currentIndex += direction;
            
            // Loop around
            if (productSliders[section].currentIndex < 0) {
                productSliders[section].currentIndex = maxIndex;
            } else if (productSliders[section].currentIndex > maxIndex) {
                productSliders[section].currentIndex = 0;
            }
            
            const translateX = -productSliders[section].currentIndex * cardWidth;
            track.style.transform = `translateX(${translateX}px)`;
        }

        function startAutoScroll(section) {
            stopAutoScroll(section);
            productSliders[section].interval = setInterval(() => {
                scrollProductSlider(section, 1);
            }, 4000);
        }

        function stopAutoScroll(section) {
            if (productSliders[section].interval) {
                clearInterval(productSliders[section].interval);
                productSliders[section].interval = null;
            }
        }

        // Initialize product sliders
        initProductSliders();
    });
</script>

// Make scrollProductSlider globally accessible
window.scrollProductSlider = function(section, direction) {
    const track = document.getElementById(`${section}ProductTrack`);
    if (!track) return;
    
    const cards = track.querySelectorAll('.product-card');
    const cardWidth = 320 + 24;
    const visibleCards = Math.floor(track.parentElement.offsetWidth / cardWidth);
    const maxIndex = Math.max(0, cards.length - visibleCards);
    
    const sliders = window.productSliders || {};
    if (!sliders[section]) sliders[section] = { currentIndex: 0 };
    
    sliders[section].currentIndex += direction;
    
    if (sliders[section].currentIndex < 0) {
        sliders[section].currentIndex = maxIndex;
    } else if (sliders[section].currentIndex > maxIndex) {
        sliders[section].currentIndex = 0;
    }
    
    const translateX = -sliders[section].currentIndex * cardWidth;
    track.style.transform = `translateX(${translateX}px)`;
    window.productSliders = sliders;
};
</script>

<script>

{{-- Font Awesome for Icons --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

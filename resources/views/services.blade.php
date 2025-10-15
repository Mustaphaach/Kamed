@extends('layouts.app')

@section('content')
@vite('resources/css/app.css')
@include('profile.partials.header')

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- Alpine.js -->
<script src="https://unpkg.com/alpinejs" defer></script>

<style>
    .hero-gradient {
        background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%);
    }
    
    .service-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .service-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px -12px rgba(20, 69, 134, 0.4);
    }
    
    .tab-button {
        transition: all 0.3s ease;
    }
    
    .tab-button:hover {
        box-shadow: 0 10px 25px -5px rgba(20, 69, 134, 0.3);
    }
    
    .section-divider {
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #144586 0%, #b6b4ad 100%);
        margin: 0 auto;
        border-radius: 2px;
    }
    
    .fade-in {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .stats-counter {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<!-- Hero Section -->
<section class="hero-gradient text-white py-24 md:py-32">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="max-w-4xl mx-auto text-center fade-in">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6">
                {{ __('messages.our_services') }}
            </h1>
            <p class="text-xl md:text-2xl text-blue-100 mb-8">
                {{ __('messages.complete_solutions_subtitle') }}
            </p>
            <div class="section-divider"></div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 fade-in">
            <div class="text-center">
                <div class="stats-counter">6+</div>
                <p class="text-gray-600 font-medium mt-2">{{ __('messages.services') }}</p>
            </div>
            <div class="text-center">
                <div class="stats-counter">100+</div>
                <p class="text-gray-600 font-medium mt-2">{{ __('messages.satisfied_clients') }}</p>
            </div>
            <div class="text-center">
                <div class="stats-counter">24/7</div>
                <p class="text-gray-600 font-medium mt-2">{{ __('messages.support') }}</p>
            </div>
            <div class="text-center">
                <div class="stats-counter">15+</div>
                <p class="text-gray-600 font-medium mt-2">{{ __('messages.years_of_experience') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-24 bg-white" x-data="{ tab: 'all' }">
    <div class="container mx-auto px-6 lg:px-12">
        <!-- Section Header -->
        <div class="text-center mb-16 fade-in">
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                {{ __('messages.discover_services_full') }}
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-6">
                {{ __('messages.complete_range_services') }}
            </p>
            <div class="section-divider"></div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap justify-center gap-4 mb-16">
            <button 
                @click="tab = 'all'" 
                :class="tab === 'all' ? 'bg-[#144586] text-white' : 'bg-white text-gray-700 border-2 border-gray-200'" 
                class="tab-button px-8 py-3 rounded-full font-semibold text-sm shadow-md hover:shadow-xl transition">
                <i class="fas fa-th-large mr-2"></i> {{ __('messages.all_services') }}
            </button>
            <button 
                @click="tab = 'kamed-distribution'" 
                :class="tab === 'kamed-distribution' ? 'bg-[#144586] text-white' : 'bg-white text-gray-700 border-2 border-gray-200'" 
                class="tab-button px-8 py-3 rounded-full font-semibold text-sm shadow-md hover:shadow-xl transition">
                <i class="fas fa-box mr-2"></i> {{ __('messages.kamed_distribution') }}
            </button>
            <button 
                @click="tab = 'kamed-transport'" 
                :class="tab === 'kamed-transport' ? 'bg-[#144586] text-white' : 'bg-white text-gray-700 border-2 border-gray-200'" 
                class="tab-button px-8 py-3 rounded-full font-semibold text-sm shadow-md hover:shadow-xl transition">
                <i class="fas fa-truck mr-2"></i> {{ __('messages.kamed_transport') }}
            </button>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div x-show="tab === 'all' || tab === 'kamed-distribution'" x-transition.duration.400ms
                 class="service-card p-8 rounded-3xl shadow-xl transition" style="background-image: url('https://i.postimg.cc/tC15KpRk/Gold-Luxury-Royal-Crown-Logo-2.png'); background-size: cover; background-position:center;">
                <h3 class="font-bold text-2xl text-[#ffff] mb-3">{{ __('messages.liquids') }}</h3>
                <p class="text-[#ffff] text-base mb-4">{{ __('messages.liquids_desc') }}</p>
                <a href="{{ route('products.filter', ['category' => 'liquides']) }}" class="text-[#ffff] font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                    {{ __('messages.learn_more') }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div x-show="tab === 'all' || tab === 'kamed-transport'" x-transition.duration.400ms
                 class="service-card p-8 rounded-3xl shadow-xl transition" style="background-image: url('https://i.postimg.cc/d36zgvqw/Gold-Luxury-Royal-Crown-Logo-1.png'); background-size: cover; background-position:center;">
                <h3 class="font-bold text-2xl text-[#ffff] mb-3">
                    <i class="fas fa-gas-pump mr-2"></i>{{ __('messages.fuel') }}
                </h3>
                <p class="text-[#ffff] text-base mb-4">{{ __('messages.fuel_desc') }}</p>
                <a href="{{ route('products.filter', ['category' => 'carburant']) }}" class="text-[#ffff] font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                    {{ __('messages.learn_more') }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div x-show="tab === 'all' || tab === 'kamed-distribution'" x-transition.duration.400ms
                 class="service-card p-8 rounded-3xl shadow-xl transition" style="background-image: url('https://i.postimg.cc/1XbYkzkx/Gold-Luxury-Royal-Crown-Logo-3.png'); background-size: cover; background-position:center;">
                <h3 class="font-bold text-2xl text-[#ffff] mb-3">{{ __('messages.batteries_service') }}</h3>
                <p class="text-[#ffff] text-base mb-4">{{ __('messages.batteries_desc') }}</p>
                <a href="{{ route('products.filter', ['category' => 'batteries']) }}" class="text-[#ffff] font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                    {{ __('messages.learn_more') }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div x-show="tab === 'all' || tab === 'kamed-distribution'" x-transition.duration.400ms
                 class="service-card p-8 rounded-3xl shadow-xl transition" style="background-image: url('https://i.postimg.cc/7Zgk91S3/lubrifiants.jpg'); background-size: cover; background-position:center;">
                <h3 class="font-bold text-2xl text-[#ffff] mb-3">{{ __('messages.lubricants_service') }}</h3>
                <p class="text-[#ffff] text-base mb-4">{{ __('messages.lubricants_desc') }}</p>
                <a href="{{ route('products.filter', ['category' => 'lubrifiants']) }}" class="text-[#ffff] font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                    {{ __('messages.learn_more') }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div x-show="tab === 'all' || tab === 'kamed-transport'" x-transition.duration.400ms
                 class="service-card p-8 rounded-3xl shadow-xl transition" style="background-image: url('https://i.postimg.cc/hGG6QNb5/Gold-Luxury-Royal-Crown-Logo-4.png'); background-size: cover; background-position:center;">
                <h3 class="font-bold text-2xl text-[#ffff] mb-3">{{ __('messages.rental') }}</h3>
                <p class="text-[#ffff] text-base mb-4">{{ __('messages.rental_desc') }}</p>
                <a href="{{ route('products.filter', ['category' => 'location']) }}" class="text-[#ffff] font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                    {{ __('messages.learn_more') }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div x-show="tab === 'all' || tab === 'kamed-transport'" x-transition.duration.400ms
                 class="service-card p-8 rounded-3xl shadow-xl transition" style="background-image: url('https://i.postimg.cc/sXBypkmX/f61348304f-95306-fabrication-acier-01.jpg'); background-size: cover; background-position:center;">
                <h3 class="font-bold text-2xl text-[#ffff] mb-3">{{ __('messages.steel') }}</h3>
                <p class="text-[#ffff] text-base mb-4">{{ __('messages.steel_desc') }}</p>
                <a href="{{ route('products.filter', ['category' => 'acier']) }}" class="text-[#ffff] font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                    {{ __('messages.learn_more') }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 hero-gradient text-white relative overflow-hidden">
    <div class="absolute inset-0" style="background-image: url('https://i.postimg.cc/RVscV8hF/Design-sans-titre-10.png'); background-size: cover; background-position: center; opacity: 0.2;"></div>
    
    <div class="container mx-auto px-6 lg:px-12 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-6">
            {{ __('messages.ready_transform_business') }}
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
            {{ __('messages.contact_discover_needs') }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/contact') }}"
               class="inline-flex items-center justify-center gap-3 bg-white text-[#144586] px-8 py-4 rounded-full font-bold shadow-2xl hover:bg-[#b6b4ad] hover:text-white transition-all hover:scale-105">
                <i class="fas fa-envelope"></i>
                {{ __('messages.contact_us') }}
            </a>
            <a href="tel:+212500000000"
               class="inline-flex items-center justify-center gap-3 bg-transparent border-2 border-white text-white px-8 py-4 rounded-full font-bold hover:bg-white hover:text-[#144586] transition-all hover:scale-105">
                <i class="fas fa-phone-alt"></i>
                +212 50000000
            </a>
        </div>
    </div>
</section>

@include('profile.partials.footer')

@endsection
@extends('layouts.app')

@section('content')
@vite('resources/css/app.css')
@include('profile.partials.header')

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .hero-gradient {
        background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%);
    }
    
    .article-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .article-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px -12px rgba(20, 69, 134, 0.4);
    }
    
    .category-badge {
        background: rgba(20, 69, 134, 0.1);
        color: #144586;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .section-divider {
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #144586 0%, #b6b4ad 100%);
        margin: 0 auto;
        border-radius: 2px;
    }
    
    .category-button {
        transition: all 0.3s ease;
    }
    
    .category-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(20, 69, 134, 0.3);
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
</style>

<!-- Hero Section -->
<section class="hero-gradient text-white py-24 md:py-32">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="max-w-4xl mx-auto text-center fade-in">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6">
                {{ __('messages.actualites') }}
            </h1>
            <p class="text-xl md:text-2xl text-blue-100 mb-8">
                {{ __('messages.discover_latest_news') }}
            </p>
            <div class="section-divider"></div>
        </div>
    </div>
</section>

<!-- Search & Categories Section -->
<section class="py-12 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-6 lg:px-12">
        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto mb-8">
            <div class="flex items-center gap-3 bg-white rounded-full shadow-xl p-2">
                <i class="fas fa-search text-gray-400 ml-4"></i>
                <input type="text" placeholder="{{ __('messages.search_articles') }}" 
                    class="flex-1 px-4 py-3 outline-none text-gray-700">
                <button class="bg-[#144586] text-white px-8 py-3 rounded-full font-semibold hover:bg-[#0d3461] transition">
                    {{ __('messages.search') }}
                </button>
            </div>
        </div>

        <!-- Categories -->
        <div class="flex flex-wrap justify-center gap-3">
            <button class="category-button px-6 py-3 rounded-full bg-[#144586] text-white font-semibold shadow-md">
                <i class="fas fa-newspaper mr-2"></i> {{ __('messages.all_news') }}
            </button>
            <button class="category-button px-6 py-3 rounded-full bg-white text-gray-700 border-2 border-gray-200 font-semibold shadow-md hover:border-[#144586] hover:text-[#144586]" 
                onclick="window.location.href='{{ route('kamed.transport') }}'">
                <i class="fas fa-truck mr-2"></i> {{ __('messages.kamed_transport') }}
            </button>
            <button class="category-button px-6 py-3 rounded-full bg-white text-gray-700 border-2 border-gray-200 font-semibold shadow-md hover:border-[#144586] hover:text-[#144586]" 
                onclick="window.location.href='{{ route('kamed.distribution') }}'">
                <i class="fas fa-box mr-2"></i> {{ __('messages.kamed_distribution') }}
            </button>
        </div>
    </div>
</section>

<!-- Featured Article -->
<section class="container mx-auto px-6 lg:px-12 py-12">
    <div class="hero-gradient rounded-3xl text-white p-8 md:p-12 shadow-2xl md:flex items-center gap-8">
        <div class="flex-1">
            <span class="category-badge bg-white text-[#144586] mb-4">
                <i class="fas fa-star mr-1"></i> {{ __('messages.featured_article') }}
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold mb-4 mt-4">
                {{ __('messages.ai_beyond_imagination') }}
            </h2>
            <p class="text-lg opacity-95 leading-relaxed mb-6">
                {{ __('messages.ai_description') }}
            </p>
            <button class="bg-white text-[#144586] font-bold px-8 py-4 rounded-full hover:bg-[#b6b4ad] hover:text-white transition-all hover:scale-105 inline-flex items-center gap-2">
                {{ __('messages.read_more') }} <i class="fas fa-arrow-right"></i>
            </button>
        </div>
        <div class="flex-shrink-0 mt-6 md:mt-0">
            <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" alt="AI" class="rounded-2xl w-48 md:w-64 shadow-2xl">
        </div>
    </div>
</section>

<!-- Articles Grid -->
<section class="container mx-auto px-6 lg:px-12 py-12">
    <div class="text-center mb-12">
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
            {{ __('messages.latest_articles') }}
        </h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            {{ __('messages.stay_informed_insights') }}
        </p>
    </div>

    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

        <!-- Article 1 -->
        <div class="article-card bg-white rounded-3xl shadow-xl overflow-hidden">
            <img src="https://i.postimg.cc/ZR56Fsww/476032579-1294743011600986-428059366545188628-n.jpg" alt="Article" class="w-full h-56 object-cover">
            <div class="p-6">
                <span class="category-badge mb-3">
                    <i class="fas fa-robot mr-1"></i> {{ __('messages.technology') }}
                </span>
                <h3 class="text-xl font-bold text-gray-900 mb-3 mt-3">
                    {{ __('messages.robots_replace_humans') }}
                </h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    {{ __('messages.robots_description') }}
                </p>
                <button class="text-[#144586] font-bold hover:gap-3 gap-2 inline-flex items-center transition-all">
                    {{ __('messages.read_more') }} <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Article 2 -->
        <div class="article-card bg-white rounded-3xl shadow-xl overflow-hidden">
            <img src="https://i.postimg.cc/kgDQbphw/475269086-1292767725131848-6661184144645665714-n.jpg" alt="Article" class="w-full h-56 object-cover">
            <div class="p-6">
                <span class="category-badge mb-3">
                    <i class="fas fa-lightbulb mr-1"></i> {{ __('messages.innovation') }}
                </span>
                <h3 class="text-xl font-bold text-gray-900 mb-3 mt-3">
                    {{ __('messages.future_of_technology') }}
                </h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    {{ __('messages.future_tech_description') }}
                </p>
                <button class="text-[#144586] font-bold hover:gap-3 gap-2 inline-flex items-center transition-all">
                    {{ __('messages.read_more') }} <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Article 3 -->
        <div class="article-card bg-white rounded-3xl shadow-xl overflow-hidden">
            <img src="https://i.postimg.cc/HsncZ74k/475758053-1294036751671612-3910188891095349563-n.jpg" alt="Article" class="w-full h-56 object-cover">
            <div class="p-6">
                <span class="category-badge mb-3">
                    <i class="fas fa-code mr-1"></i> {{ __('messages.development') }}
                </span>
                <h3 class="text-xl font-bold text-gray-900 mb-3 mt-3">
                    {{ __('messages.learn_to_code_2025') }}
                </h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    {{ __('messages.coding_description') }}
                </p>
                <button class="text-[#144586] font-bold hover:gap-3 gap-2 inline-flex items-center transition-all">
                    {{ __('messages.read_more') }} <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Article 4 -->
        <div class="article-card bg-white rounded-3xl shadow-xl overflow-hidden">
            <img src="https://i.postimg.cc/brN9RWVx/Gemini-Generated-Image-ospkslospkslospk.png" alt="Article" class="w-full h-56 object-cover">
            <div class="p-6">
                <span class="category-badge mb-3">
                    <i class="fas fa-vr-cardboard mr-1"></i> {{ __('messages.vr_ar') }}
                </span>
                <h3 class="text-xl font-bold text-gray-900 mb-3 mt-3">
                    {{ __('messages.vr_revolution') }}
                </h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    {{ __('messages.vr_description') }}
                </p>
                <button class="text-[#144586] font-bold hover:gap-3 gap-2 inline-flex items-center transition-all">
                    {{ __('messages.read_more') }} <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Article 5 -->
        <div class="article-card bg-white rounded-3xl shadow-xl overflow-hidden">
            <img src="https://i.postimg.cc/XYvtvDVy/Gemini-Generated-Image-x5nuumx5nuumx5nu.png" alt="Article" class="w-full h-56 object-cover">
            <div class="p-6">
                <span class="category-badge mb-3">
                    <i class="fas fa-flask mr-1"></i> {{ __('messages.science') }}
                </span>
                <h3 class="text-xl font-bold text-gray-900 mb-3 mt-3">
                    {{ __('messages.scientific_innovations') }}
                </h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    {{ __('messages.science_description') }}
                </p>
                <button class="text-[#144586] font-bold hover:gap-3 gap-2 inline-flex items-center transition-all">
                    {{ __('messages.read_more') }} <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Article 6 -->
        <div class="article-card bg-white rounded-3xl shadow-xl overflow-hidden">
            <img src="https://i.postimg.cc/9Q3qmsPL/Gemini-Generated-Image-anpdfvanpdfvanpd.png" alt="Article" class="w-full h-56 object-cover">
            <div class="p-6">
                <span class="category-badge mb-3">
                    <i class="fas fa-hard-hat mr-1"></i> {{ __('messages.engineering') }}
                </span>
                <h3 class="text-xl font-bold text-gray-900 mb-3 mt-3">
                    {{ __('messages.engineering_tomorrow') }}
                </h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    {{ __('messages.engineering_description') }}
                </p>
                <button class="text-[#144586] font-bold hover:gap-3 gap-2 inline-flex items-center transition-all">
                    {{ __('messages.read_more') }} <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

    </div>
</section>

<!-- Pagination -->
<div class="container mx-auto px-6 lg:px-12 pb-12">
    <nav class="flex justify-center items-center gap-2">
        <button class="w-10 h-10 flex items-center justify-center bg-[#144586] text-white rounded-full font-semibold shadow-md">
            1
        </button>
        <button class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 rounded-full font-semibold shadow-md hover:bg-gray-100 transition">
            2
        </button>
        <button class="w-10 h-10 flex items-center justify-center bg-white text-gray-700 rounded-full font-semibold shadow-md hover:bg-gray-100 transition">
            3
        </button>
        <button class="px-4 h-10 flex items-center justify-center bg-white text-gray-700 rounded-full font-semibold shadow-md hover:bg-gray-100 transition">
            <i class="fas fa-arrow-right"></i>
        </button>
    </nav>
</div>

<!-- Newsletter / CTA Section -->
<section class="hero-gradient text-white py-16">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold mb-4">
                {{ __('messages.stay_informed_news') }}
            </h2>
            <p class="text-xl text-blue-100 mb-8">
                {{ __('messages.subscribe_newsletter_updates') }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center max-w-2xl mx-auto">
                <input type="email" placeholder="{{ __('messages.your_email_address') }}" 
                    class="flex-1 px-6 py-4 rounded-full text-gray-800 outline-none shadow-xl">
                <button class="bg-white text-[#144586] px-8 py-4 rounded-full font-bold shadow-xl hover:bg-[#b6b4ad] hover:text-white transition-all hover:scale-105 inline-flex items-center justify-center gap-2">
                    <i class="fas fa-paper-plane"></i> {{ __('messages.subscribe') }}
                </button>
            </div>
        </div>
    </div>
</section>

@include('profile.partials.footer')

@endsection

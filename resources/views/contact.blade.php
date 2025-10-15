@vite(['resources/css/app.css', 'resources/js/app.js'])

{{-- Preloader --}}
<x-preloader />

@include('profile.partials.header')

{{-- GSAP CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .hero-gradient {
        background: linear-gradient(135deg, #144586 0%, #1a5aa8 50%, #144586 100%);
    }
    
    .section-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #144586, #b6b4ad);
        margin: 1rem auto;
        border-radius: 2px;
    }
    
    .contact-card {
        transition: all 0.3s ease;
    }
    
    .contact-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(20, 69, 134, 0.25);
    }
    
    .form-input {
        transition: all 0.3s ease;
    }
    
    .form-input:focus {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(20, 69, 134, 0.15);
    }
    
    .social-icon {
        transition: all 0.3s ease;
    }
    
    .social-icon:hover {
        transform: translateY(-5px) scale(1.1);
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%);
        transition: all 0.3s ease;
    }
    
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #0d3461 0%, #144586 100%);
        transform: translateY(-2px);
        box-shadow: 0 15px 30px -10px rgba(20, 69, 134, 0.4);
    }
    
    .info-box {
        position: relative;
        overflow: hidden;
    }
    
    .info-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(20, 69, 134, 0.05) 0%, rgba(182, 180, 173, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .info-box:hover::before {
        opacity: 1;
    }
</style>

{{-- ================= Hero Section ================= --}}
<section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden pt-20" id="hero-section">
    <div class="absolute inset-0 hero-gradient"></div>
    
    {{-- Animated Background Elements --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute w-96 h-96 bg-white rounded-full blur-3xl animate-float" style="top: 20%; right: 10%;"></div>
        <div class="absolute w-96 h-96 bg-[#b6b4ad] rounded-full blur-3xl animate-float" style="bottom: 10%; left: 10%; animation-delay: 1s;"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-white mb-6" data-gsap="hero-title">
            {{ __('messages.contact_us') }}
        </h1>
        <div class="section-divider bg-white"></div>
        <p class="text-xl md:text-2xl text-white opacity-90 max-w-3xl mx-auto" data-gsap="hero-subtitle">
            {{ __('messages.our_team_ready_to_help') }}
        </p>
    </div>
</section>

{{-- ================= Contact Section ================= --}}
<section class="py-24 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        
        {{-- Contact Info Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20" data-gsap="contact-cards">
            {{-- Address Card --}}
            <div class="contact-card info-box bg-white rounded-2xl shadow-xl p-8 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-[#144586] to-[#1a5aa8] rounded-full flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-3xl text-white"></i>
                </div>
                <p class="text-gray-600 text-lg">N1, Belfaa<br>Maroc</p>
            </div>
            
            {{-- Phone Card --}}
            <div class="contact-card info-box bg-white rounded-2xl shadow-xl p-8 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-[#144586] to-[#1a5aa8] rounded-full flex items-center justify-center">
                    <i class="fas fa-phone-alt text-3xl text-white"></i>
                </div>
                <p class="text-gray-600 text-lg">+212 50000000</p>
            </div>
            
            {{-- Email Card --}}
            <div class="contact-card info-box bg-white rounded-2xl shadow-xl p-8 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-[#144586] to-[#1a5aa8] rounded-full flex items-center justify-center">
                    <i class="fas fa-envelope text-3xl text-white"></i>
                </div>
                <p class="text-gray-600 text-lg">contact@kamedgroupe.com</p>
            </div>
        </div>

        {{-- Main Contact Form Section --}}
        <div class="grid md:grid-cols-2 gap-16 items-start">

            {{-- Left Column: Info & Social --}}
            <div class="space-y-8" data-gsap="contact-info">
                
                {{-- Main Info --}}
                <div class="bg-white rounded-2xl shadow-xl p-10">
                    <h2 class="text-4xl font-extrabold text-[#144586] mb-4">{{ __('messages.lets_talk_together') }}</h2>
                    <div class="section-divider" style="margin-left: 0;"></div>
                    <p class="text-lg text-gray-700 leading-relaxed mb-8">
                        {{ __('messages.contact_description') }}
                    </p>
                    
                    {{-- Contact Details --}}
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4 p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-12 h-12 bg-[#144586]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-[#144586] text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-[#144586] mb-1">{{ __('messages.our_office') }}</h4>
                                <p class="text-gray-600">N1, Belfaa - Maroc</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4 p-4 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-12 h-12 bg-[#144586]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-[#144586] text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-[#144586] mb-1">{{ __('messages.opening_hours') }}</h4>
                                <p class="text-gray-600">{!! __('messages.opening_hours_details') !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Social Media --}}
                <div class="bg-gradient-to-br from-[#144586] to-[#1a5aa8] rounded-2xl shadow-xl p-10 text-white">
                    <h3 class="text-3xl font-bold mb-4">{{ __('messages.follow_us') }}</h3>
                    <p class="text-white/90 mb-8">{{ __('messages.stay_connected_social') }}</p>
                    <div class="flex space-x-6">
                        <a href="#" class="social-icon w-14 h-14 bg-white/20 hover:bg-white rounded-full flex items-center justify-center text-white hover:text-[#144586] text-2xl backdrop-blur-sm">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon w-14 h-14 bg-white/20 hover:bg-white rounded-full flex items-center justify-center text-white hover:text-[#144586] text-2xl backdrop-blur-sm">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-icon w-14 h-14 bg-white/20 hover:bg-white rounded-full flex items-center justify-center text-white hover:text-[#144586] text-2xl backdrop-blur-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon w-14 h-14 bg-white/20 hover:bg-white rounded-full flex items-center justify-center text-white hover:text-[#144586] text-2xl backdrop-blur-sm">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

            </div>

            {{-- Right Column: Contact Form --}}
            <div class="bg-white rounded-2xl shadow-2xl p-10" data-gsap="contact-form">
                <h2 class="text-3xl font-bold text-[#144586] mb-2">{{ __('messages.send_us_message') }}</h2>
                <p class="text-gray-600 mb-8">{{ __('messages.fill_form_below') }}</p>
                
                {{-- Success Message --}}
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-xl flex items-center animate-fade-in">
                        <i class="fas fa-check-circle text-2xl mr-3"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Error Messages --}}
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-xl">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user text-[#144586] mr-2"></i>{{ __('messages.full_name') }} *
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('messages.your_name') }}" required
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#144586] focus:outline-none text-gray-700" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-envelope text-[#144586] mr-2"></i>{{ __('messages.email') }} *
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('messages.your_email_placeholder') }}" required
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#144586] focus:outline-none text-gray-700" />
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-phone text-[#144586] mr-2"></i>{{ __('messages.phone') }}
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="{{ __('messages.phone_placeholder') }}"
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#144586] focus:outline-none text-gray-700" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag text-[#144586] mr-2"></i>{{ __('messages.subject') }} *
                            </label>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="{{ __('messages.subject_placeholder') }}" required
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#144586] focus:outline-none text-gray-700" />
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-comment-dots text-[#144586] mr-2"></i>{{ __('messages.message') }} *
                        </label>
                        <textarea name="message" rows="5" placeholder="{{ __('messages.message_placeholder') }}" required
                            class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#144586] focus:outline-none text-gray-700 resize-none">{{ old('message') }}</textarea>
                    </div>
                    
                    <button type="submit"
                        class="btn-primary-custom w-full text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center space-x-2">
                        <span>{{ __('messages.send_message') }}</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>

        </div>

    </div>
</section>

{{-- ================= Map Section ================= --}}
<section class="py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-12">
        <div class="text-center mb-16" data-gsap="map-header">
            <h2 class="text-5xl font-extrabold text-[#144586] mb-4">{{ __('messages.where_to_find_us') }}</h2>
            <div class="section-divider"></div>
            <p class="text-xl text-gray-700 max-w-3xl mx-auto">
                {{ __('messages.visit_our_office') }}
            </p>
        </div>
        
        <div class="rounded-3xl overflow-hidden shadow-2xl" data-gsap="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3453.523551947442!2d-9.56706782435453!3d30.05052387492049!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdb393231ef3ce53%3A0x87583e14057b5649!2sN1%2C%20Belfaa!5e0!3m2!1sfr!2sma!4v1756558723556!5m2!1sfr!2sma"
                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

{{-- ================= CTA Section ================= --}}
<section class="py-24 relative overflow-hidden" data-gsap="cta-section">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute w-96 h-96 bg-white rounded-full blur-3xl animate-float" style="top: 10%; right: 10%;"></div>
        <div class="absolute w-96 h-96 bg-[#b6b4ad] rounded-full blur-3xl animate-float" style="bottom: 10%; left: 10%; animation-delay: 1s;"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-12 text-center relative z-10">
        <h2 class="text-5xl font-extrabold text-white mb-6">{{ __('messages.ready_to_start_project') }}</h2>
        <p class="text-2xl text-white opacity-90 mb-12 max-w-3xl mx-auto">
            {{ __('messages.expert_team_ready') }}
        </p>
        <div class="flex flex-wrap justify-center gap-6">
            <a href="tel:+212500000000" 
                class="bg-white text-[#144586] px-10 py-5 rounded-xl font-bold text-xl hover:bg-[#b6b4ad] hover:text-white transition-all duration-300 transform hover:scale-105 shadow-2xl flex items-center space-x-3">
                <i class="fas fa-phone-alt"></i>
                <span>{{ __('messages.call_us') }}</span>
            </a>
            <a href="mailto:contact@kamedgroupe.com" 
                class="bg-transparent border-2 border-white text-white px-10 py-5 rounded-xl font-bold text-xl hover:bg-white hover:text-[#144586] transition-all duration-300 transform hover:scale-105 shadow-2xl flex items-center space-x-3">
                <i class="fas fa-envelope"></i>
                <span>{{ __('messages.send_email') }}</span>
            </a>
        </div>
    </div>
</section>

{{-- GSAP Animations --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Register ScrollTrigger
        gsap.registerPlugin(ScrollTrigger);
        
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
        
        // Contact Cards Animation
        gsap.from('[data-gsap="contact-cards"] .contact-card', {
            scrollTrigger: {
                trigger: '[data-gsap="contact-cards"]',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 0.8,
            y: 50,
            opacity: 0,
            stagger: 0.2,
            ease: 'power3.out'
        });
        
        // Contact Info Animation
        gsap.from('[data-gsap="contact-info"]', {
            scrollTrigger: {
                trigger: '[data-gsap="contact-info"]',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: -100,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Contact Form Animation
        gsap.from('[data-gsap="contact-form"]', {
            scrollTrigger: {
                trigger: '[data-gsap="contact-form"]',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: 100,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Map Section Animations
        gsap.from('[data-gsap="map-header"]', {
            scrollTrigger: {
                trigger: '[data-gsap="map-header"]',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        gsap.from('[data-gsap="map-container"]', {
            scrollTrigger: {
                trigger: '[data-gsap="map-container"]',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1.2,
            scale: 0.9,
            opacity: 0,
            ease: 'power3.out'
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
    });
</script>

{{-- FOOTER --}}
@include('profile.partials.footer')

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>{{ config('app.name', 'Kamed') }} - Transport & Distribution</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">
    <link rel="shortcut icon" type="image/png" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .animate-fadeInUp {
            animation: fadeInUp 1s ease-out forwards;
        }

        .animate-fadeIn {
            animation: fadeIn 1s ease-out forwards;
        }

        .animate-slideInLeft {
            animation: slideInLeft 1s ease-out forwards;
        }

        .animate-slideInRight {
            animation: slideInRight 1s ease-out forwards;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
    </style>
</head>
<body class="text-gray-800 font-instrument-sans overflow-x-hidden bg-white">

    {{-- Preloader --}}
    <x-preloader />

    {{-- HEADER --}}
    @include('profile.partials.header')

    {{-- HERO SECTION --}}
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-[#144586] via-[#1958ab] to-[#0f3460]">
        <video class="absolute inset-0 w-full h-full object-cover opacity-40" autoplay muted loop playsinline>
            <source src="https://media.istockphoto.com/id/2166648349/video/man-paying-at-a-self-service-station-with-a-credit-card-before-refueling-his-car.mp4?s=mp4-640x640-is&k=20&c=_O5K-me6NpoLo-Sbl0e3_M9vr_HnMS_1x3Yr1-RyLOg=" type="video/mp4">
        </video>
        
        <!-- Animated Background Patterns -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-[#b6b4ad]/20 rounded-full blur-3xl animate-float" style="animation-delay: 1s;"></div>
        </div>
        
                <div class="relative z-20 container mx-auto px-4 sm:px-6 lg:px-12 text-center">
            <div class="opacity-0 animate-fadeInUp">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-4 sm:mb-6 text-white leading-tight">
                    {{ __('messages.hero_title_1') }} 
                    <span class="bg-gradient-to-r from-[#b6b4ad] to-white bg-clip-text text-transparent">{{ __('messages.hero_title_2') }}</span>
                </h1>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl mb-6 sm:mb-8 text-[#b6b4ad] max-w-xs sm:max-w-md md:max-w-2xl lg:max-w-3xl mx-auto leading-relaxed px-4 opacity-0 animate-fadeInUp delay-200">
                    {{ __('messages.hero_subtitle') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center items-center px-4 opacity-0 animate-fadeInUp delay-300">
                    <a href="/services" class="group relative w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-white text-[#144586] font-semibold rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 overflow-hidden flex items-center justify-center gap-2">
                        <i class="fas fa-cogs"></i>
                        <span class="relative z-10">{{ __('messages.discover_services') }}</span>
                    </a>
                    <a href="#presentation" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-white text-white font-semibold rounded-full hover:bg-white hover:text-[#144586] transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="fas fa-arrow-down"></i>
                        <span>{{ __('messages.learn_more') }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-6 sm:bottom-8 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
            <i class="fas fa-chevron-down text-white text-2xl"></i>
        </div>
    </section>

    {{-- MOT DU PRÉSIDENT --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-white" id="president">
        <div class="container mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
                
                {{-- Content Section --}}
                <div class="order-2 lg:order-1 opacity-0 animate-slideInLeft">
                    <div class="mb-6 sm:mb-8">
                        <span class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-[#144586]/10 text-[#144586] rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-4">
                            <i class="fas fa-crown"></i>
                            Leadership
                        </span>
                        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4 sm:mb-6 text-[#144586]">
                            {{ __('messages.president_word') }}
                        </h2>
                    </div>
                    
                    <div class="space-y-4 sm:space-y-6 text-gray-700 leading-relaxed">
                        <p class="text-base sm:text-lg">
                            <strong class="text-[#144586]">KAMED GROUP</strong>, {{ __('messages.welcome_title') }} {{ __('messages.welcome_message') }}
                        </p>
                        <p class="text-sm sm:text-base">
                            Dans un contexte mondial compliqué et concurrentiel, la holding KAMED GROUP a su apporter par son expertise et sa résilience, une solution intégrale et intégrée aux défis logistiques les plus complexes.
                        </p>
                        <p class="text-sm sm:text-base">
                            Avec nos collaborateurs artisans de notre succès, nous œuvrons au quotidien à offrir à nos clients des services de qualité dans le respect des normes de sécurité et de l'environnement les plus avancées.
                        </p>
                    </div>

                    <div class="mt-6 sm:mt-8 p-4 sm:p-6 bg-gradient-to-r from-[#144586]/5 to-[#b6b4ad]/5 rounded-xl sm:rounded-2xl border-l-4 border-[#144586]">
                        <i class="fas fa-quote-left text-[#144586] text-2xl mb-3"></i>
                        <p class="text-sm sm:text-base text-gray-700 italic">
                            "Notre ambition de positionner KAMED en tant que leader continental constitue notre ADN et contribue à notre progression en continu."
                        </p>
                    </div>
                </div>

                {{-- Image Section --}}
                <div class="relative order-1 lg:order-2 opacity-0 animate-slideInRight">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#144586] to-[#b6b4ad] rounded-2xl sm:rounded-3xl transform rotate-2 sm:rotate-3"></div>
                    <img src="{{ asset('https://i.postimg.cc/pLJLqhRv/Design-sans-titre-8.png') }}" 
                         alt="Mot du Président" 
                         class="relative rounded-2xl sm:rounded-3xl shadow-2xl w-full object-cover transform -rotate-2 sm:-rotate-3 hover:rotate-0 transition-transform duration-500" />
                </div>
            </div>
        </div>
    </section>

    {{-- PRÉSENTATION --}}
    <section id="presentation" class="py-12 sm:py-16 lg:py-20 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
                
                {{-- Images Grid --}}
                <div class="grid grid-cols-2 gap-4 sm:gap-6 opacity-0 animate-slideInLeft">
                    <div class="space-y-4 sm:space-y-6">
                        <div class="group relative overflow-hidden rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                            <img src="https://i.postimg.cc/25QLR6Bz/Blue-Waves-Surfing-Club-Logo.png" 
                                 class="w-full h-32 sm:h-40 lg:h-48 object-cover group-hover:scale-110 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#144586]/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="group relative overflow-hidden rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                            <img src="https://i.postimg.cc/25QLR6Bz/Blue-Waves-Surfing-Club-Logo.png" 
                                 class="w-full h-24 sm:h-28 lg:h-32 object-cover group-hover:scale-110 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#144586]/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                    </div>
                    <div class="space-y-4 sm:space-y-6 mt-8 sm:mt-12">
                        <div class="group relative overflow-hidden rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                            <img src="https://i.postimg.cc/MKy570GK/Blue-Waves-Surfing-Club-Logo-4.png" 
                                 class="w-full h-24 sm:h-28 lg:h-32 object-cover group-hover:scale-110 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#144586]/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="group relative overflow-hidden rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                            <img src="https://i.postimg.cc/25QLR6Bz/Blue-Waves-Surfing-Club-Logo.png" 
                                 class="w-full h-32 sm:h-40 lg:h-48 object-cover group-hover:scale-110 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#144586]/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="opacity-0 animate-slideInRight">
                    <div class="mb-6 sm:mb-8">
                        <span class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-[#144586]/10 text-[#144586] rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-4">
                            <i class="fas fa-history"></i>
                            {{ __('messages.our_story') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4 sm:mb-6 text-[#144586]">
                            {{ __('messages.excellence_innovation') }} 
                            <span class="bg-gradient-to-r from-[#144586] to-[#b6b4ad] bg-clip-text text-transparent">
                                𝓚𝓪𝓶𝓮𝓭
                            </span>
                        </h2>
                        <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-4 sm:mb-6">
                            {{ __('messages.about_description_full') }}
                        </p>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                        <div class="group p-4 sm:p-6 bg-white rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                            <div class="flex items-center space-x-3 sm:space-x-4">
                                <div class="p-2 sm:p-3 bg-gradient-to-br from-[#144586] to-[#1958ab] rounded-lg sm:rounded-xl">
                                    <i class="fas fa-users text-white text-xl sm:text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-xl sm:text-2xl font-bold text-[#144586]">900+</p>
                                    <p class="text-gray-600 text-xs sm:text-sm font-medium">{{ __('messages.happy_clients') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="group p-4 sm:p-6 bg-white rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                            <div class="flex items-center space-x-3 sm:space-x-4">
                                <div class="p-2 sm:p-3 bg-gradient-to-br from-[#b6b4ad] to-[#9a9891] rounded-lg sm:rounded-xl">
                                    <i class="fas fa-check-circle text-white text-xl sm:text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-xl sm:text-2xl font-bold text-[#144586]">100+</p>
                                    <p class="text-gray-600 text-xs sm:text-sm font-medium">{{ __('messages.professional_services') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TIMELINE --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-white relative overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-12">
            <div class="text-center mb-10 sm:mb-16 opacity-0 animate-fadeInUp">
                <span class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-[#144586]/10 text-[#144586] rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-4">
                    <i class="fas fa-clock"></i>
                    {{ __('messages.our_journey') }}
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-[#144586] mb-4 sm:mb-6">
                    {{ __('messages.success_timeline') }}
                </h2>
            </div>

            <div class="relative">
                {{-- Timeline Line --}}
                <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-gradient-to-b from-[#144586] to-[#b6b4ad] rounded-full"></div>
                
                {{-- Timeline Items --}}
                <div class="space-y-8 sm:space-y-12 lg:space-y-20">
                    {{-- 2012 --}}
                    <div class="relative flex flex-col lg:flex-row items-center opacity-0 animate-slideInLeft">
                        <div class="w-full lg:w-1/2 lg:pr-12 lg:text-right mb-4 lg:mb-0">
                            <div class="bg-white p-6 sm:p-8 rounded-xl sm:rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300">
                                <div class="inline-flex items-center gap-2 px-2 sm:px-3 py-1 bg-[#144586] text-white text-xs sm:text-sm font-bold rounded-full mb-3 sm:mb-4">
                                    <i class="fas fa-calendar-alt"></i> 2012
                                </div>
                                <h3 class="text-lg sm:text-xl font-bold text-[#144586] mb-2">{{ __('messages.the_beginning') }}</h3>
                                <p class="text-sm sm:text-base text-gray-600">{{ __('messages.timeline_2012') }}</p>
                            </div>
                        </div>
                        <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-[#144586] rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-full lg:w-1/2 lg:pl-12">
                            <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d" alt="2012" class="rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 w-full h-48 sm:h-56 lg:h-64 object-cover">
                        </div>
                    </div>

                    {{-- 2018 --}}
                    <div class="relative flex flex-col lg:flex-row items-center opacity-0 animate-slideInRight delay-200">
                        <div class="w-full lg:w-1/2 lg:pr-12 order-2 lg:order-1">
                            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e" alt="2018" class="rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 w-full h-48 sm:h-56 lg:h-64 object-cover">
                        </div>
                        <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-[#b6b4ad] rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-full lg:w-1/2 lg:pl-12 mb-4 lg:mb-0 order-1 lg:order-2">
                            <div class="bg-white p-6 sm:p-8 rounded-xl sm:rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300">
                                <div class="inline-flex items-center gap-2 px-2 sm:px-3 py-1 bg-[#b6b4ad] text-white text-xs sm:text-sm font-bold rounded-full mb-3 sm:mb-4">
                                    <i class="fas fa-calendar-alt"></i> 2018
                                </div>
                                <h3 class="text-lg sm:text-xl font-bold text-[#144586] mb-2">{{ __('messages.growth_expansion') }}</h3>
                                <p class="text-sm sm:text-base text-gray-600">{{ __('messages.timeline_2018') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- 2020 --}}
                    <div class="relative flex flex-col lg:flex-row items-center opacity-0 animate-slideInLeft delay-300">
                        <div class="w-full lg:w-1/2 lg:pr-12 lg:text-right mb-4 lg:mb-0">
                            <div class="bg-white p-6 sm:p-8 rounded-xl sm:rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300">
                                <div class="inline-flex items-center gap-2 px-2 sm:px-3 py-1 bg-[#144586] text-white text-xs sm:text-sm font-bold rounded-full mb-3 sm:mb-4">
                                    <i class="fas fa-calendar-alt"></i> 2020
                                </div>
                                <h3 class="text-lg sm:text-xl font-bold text-[#144586] mb-2">{{ __('messages.innovation') }}</h3>
                                <p class="text-sm sm:text-base text-gray-600">{{ __('messages.timeline_2020') }}</p>
                            </div>
                        </div>
                        <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-[#144586] rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-full lg:w-1/2 lg:pl-12">
                            <img src="https://images.unsplash.com/photo-1506765515384-028b60a970df" alt="2020" class="rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 w-full h-48 sm:h-56 lg:h-64 object-cover">
                        </div>
                    </div>

                    {{-- 2025 --}}
                    <div class="relative flex flex-col lg:flex-row items-center opacity-0 animate-slideInRight delay-400">
                        <div class="w-full lg:w-1/2 lg:pr-12 order-2 lg:order-1">
                            <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d" alt="2025" class="rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 w-full h-48 sm:h-56 lg:h-64 object-cover">
                        </div>
                        <div class="hidden lg:block absolute left-1/2 transform -translate-x-1/2 w-6 h-6 bg-[#b6b4ad] rounded-full border-4 border-white shadow-lg z-10"></div>
                        <div class="w-full lg:w-1/2 lg:pl-12 mb-4 lg:mb-0 order-1 lg:order-2">
                            <div class="bg-white p-6 sm:p-8 rounded-xl sm:rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300">
                                <div class="inline-flex items-center gap-2 px-2 sm:px-3 py-1 bg-[#b6b4ad] text-white text-xs sm:text-sm font-bold rounded-full mb-3 sm:mb-4">
                                    <i class="fas fa-calendar-alt"></i> 2025
                                </div>
                                <h3 class="text-lg sm:text-xl font-bold text-[#144586] mb-2">{{ __('messages.future_vision') }}</h3>
                                <p class="text-sm sm:text-base text-gray-600">{{ __('messages.timeline_2025') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KAMED EN CHIFFRES --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-[#144586] via-[#1958ab] to-[#0f3460] relative overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
            <div class="text-center mb-10 sm:mb-16 opacity-0 animate-fadeInUp">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4 sm:mb-6">
                    <i class="fas fa-chart-line mr-3"></i>
                    {{ __('messages.kamed_in_numbers') }}
                </h2>
                <p class="text-sm sm:text-base lg:text-lg text-[#b6b4ad] max-w-2xl mx-auto px-4">
                    {{ __('messages.results_excellence') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                {{-- Stat 1 --}}
                <div class="group text-center p-6 sm:p-8 bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300 opacity-0 animate-fadeInUp delay-100">
                    <div class="mb-4 sm:mb-6 flex justify-center">
                        <div class="p-3 sm:p-4 bg-white/20 rounded-xl sm:rounded-2xl group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('https://i.postimg.cc/nLwHSMcw/icone1.png') }}" alt="CA" class="w-8 h-8 sm:w-12 sm:h-12 object-contain">
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-2xl font-bold text-white mb-2">{{ __('messages.turnover') }}</h3>
                    <p class="text-2xl sm:text-3xl font-bold text-[#b6b4ad] mb-2">2 MMDH+</p>
                    <p class="text-xs sm:text-sm text-white/80">{{ __('messages.continuous_growth') }}</p>
                </div>

                {{-- Stat 2 --}}
                <div class="group text-center p-6 sm:p-8 bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300 opacity-0 animate-fadeInUp delay-200">
                    <div class="mb-4 sm:mb-6 flex justify-center">
                        <div class="p-3 sm:p-4 bg-white/20 rounded-xl sm:rounded-2xl group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('https://i.postimg.cc/433f1pZ9/icone2.png') }}" alt="Capital" class="w-8 h-8 sm:w-12 sm:h-12 object-contain">
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-2xl font-bold text-white mb-2">{{ __('messages.capital') }}</h3>
                    <p class="text-2xl sm:text-3xl font-bold text-[#b6b4ad] mb-2">720 MDH</p>
                    <p class="text-xs sm:text-sm text-white/80">{{ __('messages.financial_strength') }}</p>
                </div>

                {{-- Stat 3 --}}
                <div class="group text-center p-6 sm:p-8 bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300 sm:col-span-2 lg:col-span-1 opacity-0 animate-fadeInUp delay-300">
                    <div class="mb-4 sm:mb-6 flex justify-center">
                        <div class="p-3 sm:p-4 bg-white/20 rounded-xl sm:rounded-2xl group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('https://i.postimg.cc/Cxs57FqW/icone3.png') }}" alt="Collaborateurs" class="w-8 h-8 sm:w-12 sm:h-12 object-contain">
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-2xl font-bold text-white mb-2">{{ __('messages.collaborators') }}</h3>
                    <p class="text-2xl sm:text-3xl font-bold text-[#b6b4ad] mb-2">3000+</p>
                    <p class="text-xs sm:text-sm text-white/80">{{ __('messages.expert_team') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ACTUALITÉS --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-12">
            <div class="text-center mb-10 sm:mb-16 opacity-0 animate-fadeInUp">
                <span class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-[#144586]/10 text-[#144586] rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-4">
                    <i class="fas fa-newspaper"></i>
                    {{ __('messages.blog_news') }}
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-[#144586] mb-4 sm:mb-6">
                    {{ __('messages.latest_news') }}
                </h2>
                <p class="text-sm sm:text-base lg:text-lg text-gray-600 max-w-3xl mx-auto px-4">
                    {{ __('messages.latest_news_subtitle') }}
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @forelse($latestNews as $index => $actualite)
                <article class="group bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 border border-gray-100 opacity-0 animate-fadeInUp delay-{{ ($index + 1) * 100 }} {{ $index === 2 ? 'md:col-span-2 lg:col-span-1' : '' }}">
                    <div class="relative overflow-hidden">
                        @if($actualite->image)
                        <img src="{{ asset('storage/' . $actualite->image) }}" 
                             alt="{{ $actualite->title }}" 
                             class="w-full h-48 sm:h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                        <div class="w-full h-48 sm:h-56 bg-gradient-to-br from-[#144586] to-[#1958ab] flex items-center justify-center">
                            <i class="fas fa-newspaper text-6xl text-white/20"></i>
                        </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute top-3 sm:top-4 left-3 sm:left-4">
                            <span class="px-2 sm:px-3 py-1 bg-[#144586] text-white text-xs font-semibold rounded-full flex items-center gap-1">
                                <i class="fas fa-newspaper"></i> {{ __('messages.news') }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-4 sm:p-6">
                        <div class="flex items-center gap-2 mb-3 sm:mb-4 text-xs sm:text-sm text-gray-500">
                            <i class="fas fa-user-circle text-[#144586]"></i>
                            <span class="font-medium text-[#144586]">{{ $actualite->author ?? 'Kamed' }}</span>
                            <span>•</span>
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ $actualite->published_at ? $actualite->published_at->format('d M Y') : __('messages.not_published') }}</span>
                        </div>

                        <h3 class="text-base sm:text-lg lg:text-xl font-bold text-gray-900 mb-2 sm:mb-3 group-hover:text-[#144586] transition-colors duration-300">
                            {{ Str::limit($actualite->title, 60) }}
                        </h3>
                        
                        <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6 leading-relaxed">
                            {{ Str::limit($actualite->excerpt ?? strip_tags($actualite->content), 100) }}
                        </p>

                        <div class="flex items-center justify-between">
                            <div class="flex gap-1 sm:gap-2 items-center text-xs text-gray-500">
                                <i class="fas fa-eye"></i>
                                <span>{{ $actualite->views ?? 0 }} {{ __('messages.views') }}</span>
                            </div>
                        </div>
                    </div>
                </article>
                @empty
                {{-- Fallback if no articles --}}
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-newspaper text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">{{ __('messages.no_news_available') }}</p>
                    <p class="text-gray-400 text-sm mt-2">{{ __('messages.published_articles_appear') }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PARTENAIRES --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-12">
            <div class="text-center mb-10 sm:mb-16 opacity-0 animate-fadeInUp">
                <span class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-[#144586]/10 text-[#144586] rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-4">
                    <i class="fas fa-handshake"></i>
                    {{ __('messages.partnerships') }}
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-[#144586] mb-4 sm:mb-6">
                    {{ __('messages.our_partners') }}
                </h2>
                <p class="text-sm sm:text-base lg:text-lg text-gray-600 max-w-2xl mx-auto px-4">
                    {{ __('messages.partners_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                <div class="group flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-gray-50 rounded-xl sm:rounded-2xl hover:bg-[#144586]/5 transition-all duration-300 border border-gray-100 opacity-0 animate-fadeInUp delay-100">
                    <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" 
                         alt="Partner 1" 
                         class="h-8 sm:h-10 lg:h-12 object-contain grayscale group-hover:grayscale-0 transition-all duration-300 group-hover:scale-110">
                </div>
                <div class="group flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-gray-50 rounded-xl sm:rounded-2xl hover:bg-[#144586]/5 transition-all duration-300 border border-gray-100 opacity-0 animate-fadeInUp delay-200">
                    <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" 
                         alt="Partner 2" 
                         class="h-8 sm:h-10 lg:h-12 object-contain grayscale group-hover:grayscale-0 transition-all duration-300 group-hover:scale-110">
                </div>
                <div class="group flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-gray-50 rounded-xl sm:rounded-2xl hover:bg-[#144586]/5 transition-all duration-300 border border-gray-100 opacity-0 animate-fadeInUp delay-300">
                    <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" 
                         alt="Partner 3" 
                         class="h-8 sm:h-10 lg:h-12 object-contain grayscale group-hover:grayscale-0 transition-all duration-300 group-hover:scale-110">
                </div>
                <div class="group flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-gray-50 rounded-xl sm:rounded-2xl hover:bg-[#144586]/5 transition-all duration-300 border border-gray-100 col-span-2 sm:col-span-3 lg:col-span-1 opacity-0 animate-fadeInUp delay-400">
                    <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" 
                         alt="Partner 4" 
                         class="h-8 sm:h-10 lg:h-12 object-contain grayscale group-hover:grayscale-0 transition-all duration-300 group-hover:scale-110">
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    @include('profile.partials.footer')

</body>
</html>

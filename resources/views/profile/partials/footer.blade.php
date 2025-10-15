{{-- FOOTER --}}
<footer class="relative bg-gradient-to-br from-gray-900 via-[#144586] to-gray-900 text-white overflow-hidden">
    <!-- Decorative Background -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-72 h-72 bg-[#b6b4ad] rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            
            <!-- About Section -->
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" 
                         class="w-16 h-16 drop-shadow-2xl" 
                         alt="Kamed Logo">
                    <div>
                        <div class="text-white font-extrabold text-2xl">KAMED</div>
                        <div class="text-[#b6b4ad] text-sm font-semibold tracking-wider">GROUPE</div>
                    </div>
                </div>
                <p class="text-gray-300 leading-relaxed text-sm">
                    {{ __('messages.about_description_full') }}
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-[#144586] hover:scale-110 transition-all duration-300 group">
                        <i class="fab fa-facebook-f text-white group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-[#144586] hover:scale-110 transition-all duration-300 group">
                        <i class="fab fa-twitter text-white group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-[#144586] hover:scale-110 transition-all duration-300 group">
                        <i class="fab fa-linkedin-in text-white group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-[#144586] hover:scale-110 transition-all duration-300 group">
                        <i class="fab fa-instagram text-white group-hover:scale-110 transition-transform"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i class="fas fa-link text-[#b6b4ad]"></i>
                    {{ __('messages.quick_links') }}
                </h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ url('/home') }}" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all duration-300 flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-[#b6b4ad] group-hover:text-white"></i>
                            {{ __('messages.home') }}
                        </a>
                    </li>
                    <li>
                        <a href="/about" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all duration-300 flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-[#b6b4ad] group-hover:text-white"></i>
                            {{ __('messages.presentation') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/services') }}" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all duration-300 flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-[#b6b4ad] group-hover:text-white"></i>
                            {{ __('messages.services') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/actualites') }}" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all duration-300 flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-[#b6b4ad] group-hover:text-white"></i>
                            {{ __('messages.news') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/contact') }}" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all duration-300 flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-[#b6b4ad] group-hover:text-white"></i>
                            {{ __('messages.contact') }}
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Nos Filiales -->
            <div>
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i class="fas fa-building text-[#b6b4ad]"></i>
                    {{ __('messages.our_subsidiaries') }}
                </h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('kamed.transport') }}" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all duration-all duration-300 flex items-center gap-2 group">
                            <i class="fas fa-truck text-[#b6b4ad] group-hover:text-white"></i>
                            {{ __('messages.kamed_transport') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kamed.distribution') }}" class="text-gray-300 hover:text-white hover:translate-x-2 transition-all duration-300 flex items-center gap-2 group">
                            <i class="fas fa-box text-[#b6b4ad] group-hover:text-white"></i>
                            {{ __('messages.kamed_distribution') }}
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i class="fas fa-envelope text-[#b6b4ad]"></i>
                    {{ __('messages.contact') }}
                </h3>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 group">
                        <i class="fas fa-envelope text-[#b6b4ad] mt-1 group-hover:text-white transition-colors"></i>
                        <div>
                            <div class="text-xs text-gray-400 mb-1">Email</div>
                            <a href="mailto:contact@kamed.com" class="text-gray-300 hover:text-white transition-colors">
                                contact@kamed.com
                            </a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 group">
                        <i class="fas fa-phone-alt text-[#b6b4ad] mt-1 group-hover:text-white transition-colors"></i>
                        <div>
                            <div class="text-xs text-gray-400 mb-1">{{ __('messages.phone') }}</div>
                            <a href="tel:+2120500000" class="text-gray-300 hover:text-white transition-colors">
                                +212 05 00 00 00
                            </a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 group">
                        <i class="fas fa-map-marker-alt text-[#b6b4ad] mt-1 group-hover:text-white transition-colors"></i>
                        <div>
                            <div class="text-xs text-gray-400 mb-1">{{ __('messages.address') }}</div>
                            <span class="text-gray-300">
                                Casablanca, Maroc
                            </span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-400 text-sm text-center md:text-left">
                    &copy; {{ date('Y') }} <span class="text-white font-semibold">Kamed Groupe</span>. {{ __('messages.all_rights_reserved') }}.
                </p>
                <div class="flex gap-6 text-sm">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">{{ __('messages.privacy_policy') }}</a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">{{ __('messages.terms_of_service') }}</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.1; }
    50% { transform: scale(1.05); opacity: 0.15; }
}
</style>
{{-- End FOOTER --}}

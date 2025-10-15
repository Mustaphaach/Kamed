{{-- header --}}
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<header class="fixed top-0 w-full z-50 bg-white/95 backdrop-blur-lg shadow-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
        <!-- Logo -->
        <div class="flex items-center">
            <a href="{{ url('/home') }}" class="flex items-center gap-3 group">
                <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" 
                     class="w-14 h-14 transition-transform group-hover:scale-110" 
                     alt="Kamed Logo">
                <div class="hidden md:block">
                    <div class="text-[#144586] font-extrabold text-xl">KAMED</div>
                    <div class="text-[#b6b4ad] text-xs font-semibold tracking-wide">GROUPE</div>
                </div>
            </a>
        </div>

        <!-- Desktop Menu -->
        <nav class="hidden lg:flex gap-8 font-semibold text-gray-700 mx-auto items-center">
            <a href="{{ url('/home') }}" class="hover:text-[#144586] transition-all relative group py-2">
                <i class="fas fa-home mr-2"></i>{{ __('messages.home') }}
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#144586] group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="/#presentation" class="hover:text-[#144586] transition-all relative group py-2">
                <i class="fas fa-info-circle mr-2"></i>{{ __('messages.presentation') }}
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#144586] group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{ url('/services') }}" class="hover:text-[#144586] transition-all relative group py-2">
                <i class="fas fa-cogs mr-2"></i>{{ __('messages.services') }}
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#144586] group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{ url('/actualites') }}" class="hover:text-[#144586] transition-all relative group py-2">
                <i class="fas fa-newspaper mr-2"></i>{{ __('messages.news') }}
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#144586] group-hover:w-full transition-all duration-300"></span>
            </a>

            <!-- Dropdown Submenu -->
            <div class="relative" id="filiales-dropdown">
                <button type="button" class="hover:text-[#144586] transition-all flex items-center gap-2 py-2" id="filiales-button">
                    <i class="fas fa-building mr-2"></i>{{ __('messages.our_subsidiaries') }}
                    <i class="fas fa-chevron-down text-xs transition-transform" id="filiales-icon"></i>
                </button>
                
                <div class="absolute left-0 top-full mt-2
                            scale-95 opacity-0 invisible pointer-events-none
                            bg-white shadow-2xl rounded-xl w-56 z-50 
                            transition-all duration-200 ease-out origin-top
                            border border-gray-100 hidden" id="filiales-menu">
                    <div class="py-2">
                        <a href="{{ route('kamed.transport') }}" 
                           class="block px-5 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-[#144586] transition-all first:rounded-t-xl flex items-center gap-3 group/item">
                            <i class="fas fa-truck text-[#144586] group-hover/item:scale-110 transition-transform"></i>
                            <span>{{ __('messages.kamed_transport') }}</span>
                        </a>
                        <a href="{{ route('kamed.distribution') }}" 
                           class="block px-5 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-[#144586] transition-all last:rounded-b-xl flex items-center gap-3 group/item">
                            <i class="fas fa-box text-[#144586] group-hover/item:scale-110 transition-transform"></i>
                            <span>{{ __('messages.kamed_distribution') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ url('/contact') }}" class="hover:text-[#144586] transition-all relative group py-2">
                <i class="fas fa-envelope mr-2"></i>{{ __('messages.contact') }}
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#144586] group-hover:w-full transition-all duration-300"></span>
            </a>
        </nav>

        <!-- Auth + Cart + Language -->
        <div class="hidden lg:flex items-center gap-3">
            @auth
                <!-- Shopping Cart Icon (for logged in users) -->
                <a href="{{ route('cart.index') }}" 
                   class="relative p-2.5 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-full transition-all transform hover:scale-105"
                   id="cart-icon" title="{{ __('messages.my_cart') }}">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <!-- Cart Item Count Badge -->
                    @php
                        $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                    @endphp
                    @if($cartCount > 0)
                    <span id="cart-count" 
                          class="absolute -top-1 -right-1 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs font-bold rounded-full min-w-[20px] h-5 px-1.5 flex items-center justify-center shadow-lg animate-pulse">
                        {{ $cartCount }}
                    </span>
                    @endif
                </a>

                <!-- User Dropdown -->
                <div class="relative" id="user-dropdown">
                    <button class="flex items-center gap-2.5 text-gray-700 font-medium px-3 py-2 rounded-full hover:bg-blue-50 transition-all border border-gray-200 hover:border-[#144586] shadow-sm hover:shadow-md" id="user-button">
                        <div class="w-9 h-9 rounded-full overflow-hidden ring-2 ring-gray-200 hover:ring-[#144586] transition-all">
                            @if(auth()->user()->profile_picture)
                                <img src="{{ auth()->user()->profile_picture_url }}" 
                                     class="w-full h-full object-cover" 
                                     alt="{{ auth()->user()->name }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[#144586] to-[#1958ab] flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <div class="hidden xl:block text-left">
                            <div class="text-sm font-semibold leading-tight max-w-[120px] truncate">
                                {{ auth()->user()->name }}
                            </div>
                            <div class="text-xs text-gray-500">{{ __('messages.my_account') }}</div>
                        </div>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="user-icon"></i>
                    </button>
                    <div class="absolute right-0 mt-2 bg-white text-gray-800 rounded-xl shadow-2xl min-w-[240px] z-10 border border-gray-100 overflow-hidden hidden scale-95 opacity-0 invisible pointer-events-none transition-all duration-200" id="user-menu">
                        <!-- User Info Header -->
                        <div class="px-5 py-4 bg-gradient-to-r from-blue-50 to-blue-100 border-b border-gray-200">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-white">
                                    @if(auth()->user()->profile_picture)
                                        <img src="{{ auth()->user()->profile_picture_url }}" 
                                             class="w-full h-full object-cover" 
                                             alt="{{ auth()->user()->name }}">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-[#144586] to-[#1958ab] flex items-center justify-center text-white font-bold">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-gray-600 truncate">{{ auth()->user()->email }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Menu Items -->
                        <div class="py-2">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-blue-50 hover:text-[#144586] transition-all group">
                                <i class="fas fa-tachometer-alt text-gray-400 group-hover:text-[#144586] w-5"></i>
                                <span class="font-medium">{{ __('messages.my_dashboard') }}</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-blue-50 hover:text-[#144586] transition-all group">
                                <i class="fas fa-user-edit text-gray-400 group-hover:text-[#144586] w-5"></i>
                                <span class="font-medium">{{ __('messages.my_profile') }}</span>
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-blue-50 hover:text-[#144586] transition-all group">
                                <i class="fas fa-shopping-bag text-gray-400 group-hover:text-[#144586] w-5"></i>
                                <span class="font-medium">{{ __('messages.my_orders') }}</span>
                            </a>
                            <a href="{{ route('cart.index') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-blue-50 hover:text-[#144586] transition-all group">
                                <i class="fas fa-shopping-cart text-gray-400 group-hover:text-[#144586] w-5"></i>
                                <span class="font-medium">{{ __('messages.my_cart') }}</span>
                                @if($cartCount > 0)
                                <span class="ml-auto bg-red-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">
                                    {{ $cartCount }}
                                </span>
                                @endif
                            </a>
                        </div>
                        
                        <!-- Logout -->
                        <div class="border-t border-gray-200">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-5 py-3 text-red-600 hover:bg-red-50 transition-all group">
                                    <i class="fas fa-sign-out-alt w-5"></i>
                                    <span class="font-medium">{{ __('messages.logout') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" 
                   class="px-6 py-2.5 border-2 border-[#144586] rounded-full text-[#144586] font-semibold hover:bg-[#144586] hover:text-white transition-all duration-300 shadow-md hover:shadow-xl transform hover:scale-105">
                    <i class="fas fa-user mr-2"></i>{{ __('messages.sign_in') }}
                </a>
            @endauth
            
            <!-- Language Dropdown -->
            <div class="relative" id="language-dropdown">
                <button class="flex items-center gap-2 text-gray-700 font-semibold px-4 py-2.5 rounded-full hover:bg-gray-100 transition-all border border-gray-200" id="language-button">
                    <i class="fas fa-globe"></i>
                    <span>{{ strtoupper(app()->getLocale()) }}</span>
                    <i class="fas fa-chevron-down text-xs transition-transform" id="language-icon"></i>
                </button>
                <div class="absolute right-0 mt-2 bg-white text-gray-800 rounded-xl shadow-2xl min-w-[120px] z-10 border border-gray-100 overflow-hidden hidden scale-95 opacity-0 invisible pointer-events-none transition-all duration-200" id="language-menu">
                    <a href="{{ route('language.switch', 'fr') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-[#144586] transition-all flex items-center gap-2 {{ app()->getLocale() == 'fr' ? 'bg-blue-50 text-[#144586] font-bold' : '' }}">
                        <i class="fas fa-flag"></i> FR
                    </a>
                    <a href="{{ route('language.switch', 'en') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-[#144586] transition-all flex items-center gap-2 {{ app()->getLocale() == 'en' ? 'bg-blue-50 text-[#144586] font-bold' : '' }}">
                        <i class="fas fa-flag"></i> ENG
                    </a>
                    <a href="{{ route('language.switch', 'ar') }}" class="block px-5 py-3 hover:bg-blue-50 hover:text-[#144586] transition-all flex items-center gap-2 {{ app()->getLocale() == 'ar' ? 'bg-blue-50 text-[#144586] font-bold' : '' }}">
                        <i class="fas fa-flag"></i> AR
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Button -->
        <div class="lg:hidden flex items-center">
            <button id="mobile-menu-button" class="text-[#144586] hover:bg-blue-50 p-2 rounded-lg transition-all">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-white/98 backdrop-blur-lg border-t border-gray-100">
        <nav class="flex flex-col p-6 gap-3 max-h-[calc(100vh-80px)] overflow-y-auto">
            <a href="{{ url('/home') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                <i class="fas fa-home w-5"></i> Accueil
            </a>
            <a href="/#presentation" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                <i class="fas fa-info-circle w-5"></i> Présentation
            </a>
            <a href="{{ route('services') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                <i class="fas fa-cogs w-5"></i> Services
            </a>
            <a href="{{ route('actualites') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                <i class="fas fa-newspaper w-5"></i> Actualités
            </a>

            <!-- Mobile Submenu -->
            <details class="group">
                <summary class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold cursor-pointer list-none">
                    <i class="fas fa-building w-5"></i> Nos filiales
                    <i class="fas fa-chevron-down text-xs ml-auto transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="pl-8 mt-2 flex flex-col gap-2">
                    <a href="{{ route('kamed.transport') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all">
                        <i class="fas fa-truck"></i> Kamed Transport
                    </a>
                    <a href="{{ route('kamed.distribution') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all">
                        <i class="fas fa-box"></i> Kamed Distribution
                    </a>
                </div>
            </details>

            <a href="{{ route('contact') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                <i class="fas fa-envelope w-5"></i> Contact
            </a>
            
            <div class="flex flex-col gap-3 mt-4 pt-4 border-t border-gray-200">
                @auth
                    <!-- Mobile User Menu -->
                    <div class="px-4 py-3 bg-blue-50 rounded-xl">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-white">
                                @if(auth()->user()->profile_picture)
                                    <img src="{{ auth()->user()->profile_picture_url }}" 
                                         class="w-full h-full object-cover" 
                                         alt="{{ auth()->user()->name }}">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#144586] to-[#1958ab] flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-gray-600 truncate">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                        <i class="fas fa-tachometer-alt w-5"></i> Mon Dashboard
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                        <i class="fas fa-user-edit w-5"></i> Mon Profil
                    </a>
                    <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                        <i class="fas fa-shopping-bag w-5"></i> Mes Commandes
                    </a>
                    <a href="{{ route('cart.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl transition-all font-semibold">
                        <i class="fas fa-shopping-cart w-5"></i> Mon Panier
                        @php
                            $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                        @endphp
                        @if($cartCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                        @endif
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-3 rounded-full text-white bg-red-500 hover:bg-red-600 transition-all shadow-md font-bold">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-3 border-2 border-[#144586] rounded-full text-[#144586] text-center font-bold hover:bg-[#144586] hover:text-white transition-all shadow-md flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-full text-white bg-[#144586] text-center font-bold hover:bg-[#0d3461] transition-all shadow-md flex items-center justify-center gap-2">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </a>
                @endauth
            </div>

            <details class="mt-4 pt-4 border-t border-gray-200 group">
                <summary class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-[#144586] rounded-xl font-semibold cursor-pointer list-none">
                    <i class="fas fa-globe w-5"></i> Langue
                    <i class="fas fa-chevron-down text-xs ml-auto transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="pl-8 mt-2 flex flex-col gap-2">
                    <a href="?lang=fr" class="flex items-center gap-3 px-4 py-2 hover:text-[#144586] transition-all">
                        <i class="fas fa-flag"></i> FR
                    </a>
                    <a href="?lang=en" class="flex items-center gap-3 px-4 py-2 hover:text-[#144586] transition-all">
                        <i class="fas fa-flag"></i> ENG
                    </a>
                    <a href="?lang=ar" class="flex items-center gap-3 px-4 py-2 hover:text-[#144586] transition-all">
                        <i class="fas fa-flag"></i> AR
                    </a>
                </div>
            </details>
        </nav>
    </div>
</header>

<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });

    // Dropdown functionality
    function initDropdown(buttonId, menuId, iconId) {
        const button = document.getElementById(buttonId);
        const menu = document.getElementById(menuId);
        const icon = document.getElementById(iconId);
        
        if (!button || !menu || !icon) return;

        // Toggle dropdown on button click
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Close other dropdown
            const otherDropdowns = document.querySelectorAll('[id$="-menu"]');
            otherDropdowns.forEach(dropdown => {
                if (dropdown.id !== menuId && !dropdown.classList.contains('hidden')) {
                    closeDropdown(dropdown.id, dropdown.id.replace('-menu', '-icon'));
                }
            });
            
            // Toggle current dropdown
            const isHidden = menu.classList.contains('hidden');
            if (isHidden) {
                openDropdown(menuId, iconId);
            } else {
                closeDropdown(menuId, iconId);
            }
        });

        // Close dropdown when clicking on a menu item
        const menuLinks = menu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                closeDropdown(menuId, iconId);
            });
        });
    }

    function openDropdown(menuId, iconId) {
        const menu = document.getElementById(menuId);
        const icon = document.getElementById(iconId);
        
        menu.classList.remove('hidden');
        setTimeout(() => {
            menu.classList.remove('scale-95', 'opacity-0', 'invisible', 'pointer-events-none');
            menu.classList.add('scale-100', 'opacity-100', 'visible', 'pointer-events-auto');
            icon.classList.add('rotate-180');
        }, 10);
    }

    function closeDropdown(menuId, iconId) {
        const menu = document.getElementById(menuId);
        const icon = document.getElementById(iconId);
        
        menu.classList.remove('scale-100', 'opacity-100', 'visible', 'pointer-events-auto');
        menu.classList.add('scale-95', 'opacity-0', 'invisible', 'pointer-events-none');
        icon.classList.remove('rotate-180');
        setTimeout(() => {
            menu.classList.add('hidden');
        }, 200);
    }

    // Initialize dropdowns
    initDropdown('filiales-button', 'filiales-menu', 'filiales-icon');
    initDropdown('language-button', 'language-menu', 'language-icon');
    initDropdown('user-button', 'user-menu', 'user-icon');

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        const dropdowns = [
            {button: 'filiales-button', menu: 'filiales-menu', icon: 'filiales-icon'},
            {button: 'language-button', menu: 'language-menu', icon: 'language-icon'},
            {button: 'user-button', menu: 'user-menu', icon: 'user-icon'}
        ];

        dropdowns.forEach(dropdown => {
            const button = document.getElementById(dropdown.button);
            const menu = document.getElementById(dropdown.menu);
            
            if (button && menu && !button.contains(e.target) && !menu.contains(e.target)) {
                if (!menu.classList.contains('hidden')) {
                    closeDropdown(dropdown.menu, dropdown.icon);
                }
            }
        });
    });
</script>

{{-- END header --}}

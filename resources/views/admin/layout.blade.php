<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Kamed Admin</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --primary: #144586;
            --secondary: #b6b4ad;
            --sidebar-width: 280px;
        }

        .sidebar {
            width: var(--sidebar-width);
            transition: all 0.3s ease;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 80px;
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(20, 69, 134, 0.2);
        }

        .nav-item {
            transition: all 0.3s ease;
        }

        .nav-item:hover {
            background: linear-gradient(90deg, var(--primary) 0%, rgba(20, 69, 134, 0.8) 100%);
            padding-left: 1.5rem;
        }

        .nav-item.active {
            background: linear-gradient(90deg, var(--primary) 0%, #1958ab 100%);
            border-left: 4px solid var(--secondary);
        }

        .gradient-primary {
            background: linear-gradient(135deg, #144586 0%, #1958ab 100%);
        }

        .gradient-secondary {
            background: linear-gradient(135deg, #b6b4ad 0%, #d4d2c9 100%);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out forwards;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .badge-count {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #1958ab;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 font-instrument-sans">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar fixed left-0 top-0 h-screen gradient-primary text-white shadow-2xl z-50 overflow-y-auto">
        <!-- Logo & Toggle -->
        <div class="flex items-center justify-between p-6 border-b border-white/20">
            <div class="flex items-center space-x-3">
                <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" alt="Kamed Logo" class="w-10 h-10">
                <div class="sidebar-text">
                    <h1 class="text-xl font-bold">Kamed</h1>
                    <p class="text-xs text-white/70">{{ __('messages.admin_panel') }}</p>
                </div>
            </div>
            <button id="sidebarToggle" class="text-white hover:bg-white/10 p-2 rounded-lg transition">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- User Info -->
        <div class="p-6 border-b border-white/20">
            <div class="flex items-center space-x-3">
                @if(auth()->user()->profile_picture)
                    <img src="{{ auth()->user()->profile_picture_url }}" 
                         alt="{{ auth()->user()->name }}" 
                         class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-lg">
                @else
                    <div class="w-12 h-12 rounded-full gradient-secondary flex items-center justify-center text-[#144586] font-bold text-lg border-2 border-white shadow-lg">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                @endif
                <div class="sidebar-text">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-white/70">{{ __('messages.administrator') }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line w-5 text-center"></i>
                <span class="sidebar-text">{{ __('messages.dashboard') }}</span>
            </a>

            <a href="{{ route('admin.actualites.index') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.actualites.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper w-5 text-center"></i>
                <span class="sidebar-text">{{ __('messages.news') }}</span>
            </a>

            <a href="{{ route('admin.products.index') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-box w-5 text-center"></i>
                <span class="sidebar-text">{{ __('messages.products') }}</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags w-5 text-center"></i>
                <span class="sidebar-text">{{ __('messages.categories') }}</span>
            </a>

            <a href="{{ route('admin.users.index') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users w-5 text-center"></i>
                <span class="sidebar-text">{{ __('messages.users') }}</span>
            </a>

            <a href="{{ route('admin.messages.index') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="fas fa-envelope w-5 text-center"></i>
                <span class="sidebar-text flex-1">{{ __('messages.messages') }}</span>
                @if($unreadMessages = \App\Models\ContactMessage::unread()->count())
                    <span class="badge-count bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $unreadMessages }}</span>
                @endif
            </a>

            <!-- Admin Management Section -->
            <div class="pt-4 mt-4 border-t border-white/20">
                <p class="px-4 py-2 text-xs font-semibold text-white/50 uppercase tracking-wider sidebar-text">{{ __('messages.administration') }}</p>
                
                <a href="{{ route('admin.admins.index') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog w-5 text-center"></i>
                    <span class="sidebar-text">{{ __('messages.administrators') }}</span>
                </a>

                <a href="{{ route('admin.profile.index') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user-circle w-5 text-center"></i>
                    <span class="sidebar-text">{{ __('messages.my_profile') }}</span>
                </a>

                <a href="{{ route('admin.settings') }}" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="fas fa-cog w-5 text-center"></i>
                    <span class="sidebar-text">{{ __('messages.settings') }}</span>
                </a>
            </div>

            <div class="pt-4 mt-4 border-t border-white/20">
                <a href="{{ url('/') }}" target="_blank" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-globe w-5 text-center"></i>
                    <span class="sidebar-text">{{ __('messages.view_site') }}</span>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-2" id="logout-form">
                    @csrf
                    <button type="submit" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg w-full text-left hover:bg-red-600" onclick="return confirm('{{ __('messages.logout_confirm') }}');">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i>
                        <span class="sidebar-text">{{ __('messages.logout') }}</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main id="mainContent" class="main-content min-h-screen">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm sticky top-0 z-40">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500">@yield('page-subtitle', 'Bienvenue sur votre tableau de bord')</p>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <div class="hidden md:block">
                        <div class="relative">
                            <input type="text" placeholder="Rechercher..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <button class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-bell text-xl"></i>
                        @if($unreadMessages = \App\Models\ContactMessage::unread()->count())
                            <span class="absolute top-0 right-0 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">{{ $unreadMessages }}</span>
                        @endif
                    </button>

                    <!-- User Menu -->
                    <div class="flex items-center space-x-2">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ auth()->user()->profile_picture_url }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 class="w-10 h-10 rounded-full object-cover border-2 border-[#144586] shadow-md">
                        @else
                            <div class="w-10 h-10 rounded-full gradient-primary flex items-center justify-center text-white font-bold border-2 border-[#144586]">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="p-6">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg animate-slide-in">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg animate-slide-in">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <p class="text-red-700 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            
            sidebarTexts.forEach(text => {
                text.classList.toggle('hidden');
            });
        });

        // Auto-hide flash messages
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.animate-slide-in');
            flashMessages.forEach(msg => {
                msg.style.opacity = '0';
                msg.style.transform = 'translateX(100%)';
                setTimeout(() => msg.remove(), 300);
            });
        }, 5000);

        // Ensure CSRF token is always fresh
        // Refresh CSRF token every 60 minutes to prevent expiration
        setInterval(() => {
            fetch('/admin/dashboard')
                .then(() => {
                    // Update CSRF token in meta tag
                    const token = document.querySelector('meta[name="csrf-token"]');
                    if (token) {
                        const newToken = document.querySelector('input[name="_token"]')?.value;
                        if (newToken) {
                            token.setAttribute('content', newToken);
                        }
                    }
                })
                .catch(() => {
                    // If request fails, user might need to refresh
                    console.log('Session may have expired. Please refresh the page.');
                });
        }, 3600000); // 60 minutes
    </script>

    @stack('scripts')
</body>
</html>

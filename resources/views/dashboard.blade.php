@extends('layouts.app')

@section('title', __('messages.my_dashboard'))

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Success Messages -->
        @if (session('status') === 'profile-updated')
            <div x-data="{ show: true }" 
                 x-show="show"
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition
                 class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-400 text-xl mr-3"></i>
                    <p class="text-sm font-medium text-green-800">
                        {{ __('messages.profile_updated_success') }} ✅
                    </p>
                </div>
            </div>
        @endif

        <!-- Welcome Header Card -->
        <div class="bg-gradient-to-r from-[#144586] to-[#1958ab] rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center space-x-6">
                    <!-- Profile Picture -->
                    <div class="relative">
                        <img src="{{ Auth::user()->profile_picture_url }}" 
                             alt="{{ Auth::user()->name }}" 
                             class="w-24 h-24 rounded-full border-4 border-white shadow-lg object-cover">
                        <a href="{{ route('profile.edit') }}" 
                           class="absolute bottom-0 right-0 bg-white rounded-full p-2 shadow-lg hover:bg-gray-100 transition"
                           title="{{ __('messages.edit_my_profile') }}">
                            <i class="fas fa-camera text-[#144586] text-sm"></i>
                        </a>
                    </div>
                    
                    <!-- Welcome Text -->
                    <div class="text-white">
                        <h1 class="text-3xl font-bold flex items-center gap-2">
                            {{ __('messages.welcome') }}, {{ Auth::user()->name }}! 👋
                        </h1>
                        <p class="text-white/80 mt-2">{{ Auth::user()->email }}</p>
                        <div class="flex items-center gap-4 mt-2 text-sm text-white/70">
                            <span><i class="fas fa-calendar mr-1"></i> {{ __('messages.member_since') }} {{ Auth::user()->created_at->format('d/m/Y') }}</span>
                            @if(Auth::user()->email_verified_at)
                                <span><i class="fas fa-check-circle mr-1"></i> {{ __('messages.email_verified') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Quick Action Buttons -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" 
                       class="group relative inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-[#b6b4ad] to-[#d4c89e] text-white rounded-xl font-bold hover:from-[#d4c89e] hover:to-[#b6b4ad] transition-all duration-300 shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 hover:scale-105 overflow-hidden">
                        <!-- Animated Background -->
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                        
                        <!-- Icon with animation -->
                        <i class="fas fa-home text-2xl group-hover:rotate-12 transition-transform duration-300 relative z-10"></i>
                        
                        <!-- Text -->
                        <span class="relative z-10 text-lg">{{ __('messages.back_to_home') }}</span>
                        
                        <!-- Arrow with animation -->
                        <i class="fas fa-arrow-right text-xl group-hover:translate-x-2 transition-transform duration-300 relative z-10"></i>
                        
                        <!-- Glow effect -->
                        <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-[#b6b4ad] to-[#d4c89e] blur-xl opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    </a>
                    
                    <a href="{{ route('profile.edit') }}" 
                       class="inline-flex items-center gap-2 px-6 py-3 bg-white text-[#144586] rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-user-edit"></i>
                        {{ __('messages.edit_my_profile') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- NEW: Return to Home Card -->
            <a href="{{ route('home') }}" 
               class="bg-gradient-to-br from-[#b6b4ad] via-[#c5c1b1] to-[#d4c89e] rounded-xl shadow-2xl p-6 hover:shadow-3xl transition-all transform hover:-translate-y-2 hover:scale-105 group relative overflow-hidden">
                <!-- Animated Background Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 left-0 w-32 h-32 bg-white rounded-full -translate-x-16 -translate-y-16 group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="absolute bottom-0 right-0 w-40 h-40 bg-white rounded-full translate-x-20 translate-y-20 group-hover:scale-150 transition-transform duration-700"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white/20 backdrop-blur-sm p-4 rounded-full group-hover:rotate-12 transition-transform duration-300">
                            <i class="fas fa-home text-white text-4xl"></i>
                        </div>
                        <i class="fas fa-arrow-right text-white text-2xl opacity-0 group-hover:opacity-100 group-hover:translate-x-2 transition-all duration-300"></i>
                    </div>
                    
                    <h3 class="text-white font-bold text-xl mb-2 group-hover:scale-105 transition-transform">
                        {{ __('messages.home_page') }}
                    </h3>
                    <p class="text-white/90 text-sm mb-3">
                        {{ __('messages.discover_products_services') }}
                    </p>
                    
                    <div class="flex items-center gap-2 text-white font-semibold">
                        <span>{{ __('messages.visit_now') }}</span>
                        <i class="fas fa-chevron-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
                
                <!-- Shine Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            </a>
            
            <!-- Total Orders -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('messages.my_orders') }}</p>
                        <p class="text-4xl font-bold text-[#144586] mt-2">
                            {{ Auth::user()->orders()->count() }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('messages.total_orders') }}</p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-shopping-bag text-[#144586] text-3xl"></i>
                    </div>
                </div>
                <a href="{{ route('orders.index') }}" 
                   class="text-[#144586] text-sm font-semibold mt-4 inline-flex items-center hover:gap-2 transition-all">
                    {{ __('messages.view_my_orders') }}
                    <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Cart Items -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('messages.my_cart') }}</p>
                        <p class="text-4xl font-bold text-purple-600 mt-2">
                            {{ Auth::user()->cartItems()->count() }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('messages.products_pending') }}</p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <i class="fas fa-shopping-cart text-purple-600 text-3xl"></i>
                    </div>
                </div>
                <a href="{{ route('cart.index') }}" 
                   class="text-purple-600 text-sm font-semibold mt-4 inline-flex items-center hover:gap-2 transition-all">
                    {{ __('messages.view_my_cart') }}
                    <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Total Spent -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('messages.total_spent') }}</p>
                        <p class="text-4xl font-bold text-green-600 mt-2">
                            {{ number_format(Auth::user()->orders()->where('status', '!=', 'cancelled')->sum('total'), 0) }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('messages.dirhams_mad') }}</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-wallet text-green-600 text-3xl"></i>
                    </div>
                </div>
                <div class="text-green-600 text-sm font-semibold mt-4">
                    {{ __('messages.average') }}: {{ number_format(Auth::user()->orders()->where('status', '!=', 'cancelled')->avg('total') ?? 0, 0) }} MAD
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">{{ __('messages.pending_status') }}</p>
                        <p class="text-4xl font-bold text-orange-600 mt-2">
                            {{ Auth::user()->orders()->where('status', 'pending')->count() }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('messages.orders_in_progress') }}</p>
                    </div>
                    <div class="bg-orange-100 p-4 rounded-full">
                        <i class="fas fa-clock text-orange-600 text-3xl"></i>
                    </div>
                </div>
                <a href="{{ route('orders.index') }}" 
                   class="text-orange-600 text-sm font-semibold mt-4 inline-flex items-center hover:gap-2 transition-all">
                    {{ __('messages.track_status') }}
                    <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Orders -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-shopping-bag text-[#144586]"></i>
                            {{ __('messages.recent_orders') }}
                        </h2>
                        <a href="{{ route('orders.index') }}" 
                           class="text-[#144586] hover:text-[#0d2f5c] font-semibold text-sm">
                            {{ __('messages.view_all') }} →
                        </a>
                    </div>

                    @php
                        $recentOrders = Auth::user()->orders()->with('items')->latest()->take(5)->get();
                    @endphp

                    @if($recentOrders->isEmpty())
                        <div class="text-center py-12">
                            <i class="fas fa-shopping-bag text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg font-medium">{{ __('messages.no_orders_yet') }}</p>
                            <p class="text-gray-400 text-sm mt-2">{{ __('messages.start_shopping_now') }}</p>
                            <a href="{{ route('products.filter') }}" 
                               class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-[#144586] text-white rounded-lg font-semibold hover:bg-[#0d2f5c] transition">
                                <i class="fas fa-shopping-cart"></i>
                                {{ __('messages.view_products') }}
                            </a>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($recentOrders as $order)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                    <div class="flex items-center justify-between mb-3">
                                        <div>
                                            <span class="font-mono text-sm font-bold text-[#144586]">#{{ $order->order_number }}</span>
                                            <span class="text-gray-500 text-sm ml-3">
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ $order->created_at->format('d/m/Y') }}
                                            </span>
                                        </div>
                                        <div>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'confirmed' => 'bg-blue-100 text-blue-800',
                                                    'processing' => 'bg-indigo-100 text-indigo-800',
                                                    'completed' => 'bg-green-100 text-green-800',
                                                    'cancelled' => 'bg-red-100 text-red-800',
                                                ];
                                                $statusLabels = [
                                                    'pending' => __('messages.order_status_pending'),
                                                    'confirmed' => __('messages.order_status_confirmed'),
                                                    'processing' => __('messages.order_status_processing'),
                                                    'completed' => __('messages.order_status_completed'),
                                                    'cancelled' => __('messages.order_status_cancelled'),
                                                ];
                                            @endphp
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $statusLabels[$order->status] ?? $order->status }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-600">
                                            <i class="fas fa-box mr-1"></i>
                                            {{ $order->items->count() }} {{ __('messages.items') }}
                                        </div>
                                        <div class="font-bold text-gray-900 text-lg">
                                            {{ number_format($order->total, 2) }} MAD
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 pt-3 border-t border-gray-100">
                                        <a href="{{ route('orders.show', $order) }}" 
                                           class="text-[#144586] text-sm font-semibold hover:underline">
                                            {{ __('messages.order_details') }} →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Profile Summary & Quick Actions -->
            <div class="space-y-6">
                <!-- Profile Summary -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-user-circle text-[#144586]"></i>
                        {{ __('messages.my_profile') }}
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-user text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">{{ __('messages.name') }}</p>
                                <p class="font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-at text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">{{ __('messages.username') }}</p>
                                <p class="font-medium text-gray-900 truncate">{{ Auth::user()->username ?? 'N/A' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-envelope text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">{{ __('messages.email') }}</p>
                                <p class="font-medium text-gray-900 truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        
                        @if(Auth::user()->phone)
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-phone text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">{{ __('messages.phone') }}</p>
                                <p class="font-medium text-gray-900">{{ Auth::user()->phone }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <a href="{{ route('profile.edit') }}" 
                       class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-[#144586] text-white rounded-lg font-semibold hover:bg-[#0d2f5c] transition">
                        <i class="fas fa-edit"></i>
                        {{ __('messages.edit_my_information') }}
                    </a>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-bolt text-[#144586]"></i>
                        {{ __('messages.quick_actions') }}
                    </h3>
                    
                    <div class="space-y-3">
                        <a href="{{ route('products.filter') }}" 
                           class="flex items-center gap-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition group">
                            <div class="bg-blue-500 p-2 rounded-lg group-hover:scale-110 transition">
                                <i class="fas fa-shopping-cart text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">{{ __('messages.view_products') }}</p>
                                <p class="text-xs text-gray-500">{{ __('messages.browse_catalog') }}</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                        
                        <a href="{{ route('cart.index') }}" 
                           class="flex items-center gap-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition group">
                            <div class="bg-purple-500 p-2 rounded-lg group-hover:scale-110 transition">
                                <i class="fas fa-shopping-bag text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">{{ __('messages.my_cart') }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->cartItems()->count() }} {{ __('messages.products') }}</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                        
                        <a href="{{ route('orders.index') }}" 
                           class="flex items-center gap-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition group">
                            <div class="bg-green-500 p-2 rounded-lg group-hover:scale-110 transition">
                                <i class="fas fa-receipt text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">{{ __('messages.my_orders') }}</p>
                                <p class="text-xs text-gray-500">{{ __('messages.complete_history') }}</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Action Button - Return to Home -->
    <a href="{{ route('home') }}" 
       class="fixed bottom-8 right-8 z-50 group"
       title="{{ __('messages.return_to_home') }}">
        <div class="relative">
            <!-- Main Button -->
            <div class="bg-gradient-to-br from-[#b6b4ad] to-[#d4c89e] text-white rounded-full p-5 shadow-2xl hover:shadow-3xl transform hover:scale-110 transition-all duration-300 group-hover:rotate-12">
                <i class="fas fa-home text-2xl"></i>
            </div>
            
            <!-- Pulsing Ring Animation -->
            <div class="absolute inset-0 rounded-full bg-[#b6b4ad] opacity-0 group-hover:opacity-30 animate-ping"></div>
            
            <!-- Tooltip -->
            <div class="absolute right-full mr-4 top-1/2 -translate-y-1/2 whitespace-nowrap bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                🏠 {{ __('messages.back_to_home') }}
                <div class="absolute left-full top-1/2 -translate-y-1/2 border-8 border-transparent border-l-gray-900"></div>
            </div>
            
            <!-- Glow Effect -->
            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-[#b6b4ad] to-[#d4c89e] blur-xl opacity-0 group-hover:opacity-60 transition-opacity duration-300"></div>
        </div>
    </a>
</div>
@endsection

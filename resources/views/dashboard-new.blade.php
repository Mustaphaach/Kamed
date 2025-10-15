@extends('layouts.app')

@section('title', 'Mon Tableau de Bord')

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
                        Profil mis à jour avec succès! ✅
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
                           title="Modifier le profil">
                            <i class="fas fa-camera text-[#144586] text-sm"></i>
                        </a>
                    </div>
                    
                    <!-- Welcome Text -->
                    <div class="text-white">
                        <h1 class="text-3xl font-bold flex items-center gap-2">
                            Bienvenue, {{ Auth::user()->name }}! 👋
                        </h1>
                        <p class="text-white/80 mt-2">{{ Auth::user()->email }}</p>
                        <div class="flex items-center gap-4 mt-2 text-sm text-white/70">
                            <span><i class="fas fa-calendar mr-1"></i> Membre depuis {{ Auth::user()->created_at->format('d/m/Y') }}</span>
                            @if(Auth::user()->email_verified_at)
                                <span><i class="fas fa-check-circle mr-1"></i> Email vérifié</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Quick Action Button -->
                <div>
                    <a href="{{ route('profile.edit') }}" 
                       class="inline-flex items-center gap-2 px-6 py-3 bg-white text-[#144586] rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-user-edit"></i>
                        Modifier mon profil
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Orders -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Mes Commandes</p>
                        <p class="text-4xl font-bold text-[#144586] mt-2">
                            {{ Auth::user()->orders()->count() }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Total des commandes</p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-shopping-bag text-[#144586] text-3xl"></i>
                    </div>
                </div>
                <a href="{{ route('orders.index') }}" 
                   class="text-[#144586] text-sm font-semibold mt-4 inline-flex items-center hover:gap-2 transition-all">
                    Voir mes commandes
                    <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Cart Items -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Mon Panier</p>
                        <p class="text-4xl font-bold text-purple-600 mt-2">
                            {{ Auth::user()->cartItems()->count() }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Produits en attente</p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <i class="fas fa-shopping-cart text-purple-600 text-3xl"></i>
                    </div>
                </div>
                <a href="{{ route('cart.index') }}" 
                   class="text-purple-600 text-sm font-semibold mt-4 inline-flex items-center hover:gap-2 transition-all">
                    Voir mon panier
                    <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Total Spent -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Dépensé</p>
                        <p class="text-4xl font-bold text-green-600 mt-2">
                            {{ number_format(Auth::user()->orders()->where('status', '!=', 'cancelled')->sum('total'), 0) }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Dirhams MAD</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-wallet text-green-600 text-3xl"></i>
                    </div>
                </div>
                <div class="text-green-600 text-sm font-semibold mt-4">
                    Moyenne: {{ number_format(Auth::user()->orders()->where('status', '!=', 'cancelled')->avg('total') ?? 0, 0) }} MAD
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">En Attente</p>
                        <p class="text-4xl font-bold text-orange-600 mt-2">
                            {{ Auth::user()->orders()->where('status', 'pending')->count() }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Commandes en cours</p>
                    </div>
                    <div class="bg-orange-100 p-4 rounded-full">
                        <i class="fas fa-clock text-orange-600 text-3xl"></i>
                    </div>
                </div>
                <a href="{{ route('orders.index') }}" 
                   class="text-orange-600 text-sm font-semibold mt-4 inline-flex items-center hover:gap-2 transition-all">
                    Suivre l'état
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
                            Commandes Récentes
                        </h2>
                        <a href="{{ route('orders.index') }}" 
                           class="text-[#144586] hover:text-[#0d2f5c] font-semibold text-sm">
                            Voir tout →
                        </a>
                    </div>

                    @php
                        $recentOrders = Auth::user()->orders()->with('items')->latest()->take(5)->get();
                    @endphp

                    @if($recentOrders->isEmpty())
                        <div class="text-center py-12">
                            <i class="fas fa-shopping-bag text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg font-medium">Aucune commande pour le moment</p>
                            <p class="text-gray-400 text-sm mt-2">Commencez vos achats dès maintenant!</p>
                            <a href="{{ route('products.filter') }}" 
                               class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-[#144586] text-white rounded-lg font-semibold hover:bg-[#0d2f5c] transition">
                                <i class="fas fa-shopping-cart"></i>
                                Voir les produits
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
                                                    'pending' => 'En attente',
                                                    'confirmed' => 'Confirmé',
                                                    'processing' => 'En traitement',
                                                    'completed' => 'Terminé',
                                                    'cancelled' => 'Annulé',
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
                                            {{ $order->items->count() }} article(s)
                                        </div>
                                        <div class="font-bold text-gray-900 text-lg">
                                            {{ number_format($order->total, 2) }} MAD
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 pt-3 border-t border-gray-100">
                                        <a href="{{ route('orders.show', $order) }}" 
                                           class="text-[#144586] text-sm font-semibold hover:underline">
                                            Voir les détails →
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
                        Mon Profil
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-user text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">Nom</p>
                                <p class="font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-at text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">Username</p>
                                <p class="font-medium text-gray-900 truncate">{{ Auth::user()->username ?? 'N/A' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-envelope text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="font-medium text-gray-900 truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        
                        @if(Auth::user()->phone)
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-phone text-gray-400 w-5"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500">Téléphone</p>
                                <p class="font-medium text-gray-900">{{ Auth::user()->phone }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <a href="{{ route('profile.edit') }}" 
                       class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-[#144586] text-white rounded-lg font-semibold hover:bg-[#0d2f5c] transition">
                        <i class="fas fa-edit"></i>
                        Modifier mes informations
                    </a>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-bolt text-[#144586]"></i>
                        Actions Rapides
                    </h3>
                    
                    <div class="space-y-3">
                        <a href="{{ route('products.filter') }}" 
                           class="flex items-center gap-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition group">
                            <div class="bg-blue-500 p-2 rounded-lg group-hover:scale-110 transition">
                                <i class="fas fa-shopping-cart text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">Voir les produits</p>
                                <p class="text-xs text-gray-500">Parcourir le catalogue</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                        
                        <a href="{{ route('cart.index') }}" 
                           class="flex items-center gap-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition group">
                            <div class="bg-purple-500 p-2 rounded-lg group-hover:scale-110 transition">
                                <i class="fas fa-shopping-bag text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">Mon panier</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->cartItems()->count() }} produit(s)</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                        
                        <a href="{{ route('orders.index') }}" 
                           class="flex items-center gap-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition group">
                            <div class="bg-green-500 p-2 rounded-lg group-hover:scale-110 transition">
                                <i class="fas fa-receipt text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">Mes commandes</p>
                                <p class="text-xs text-gray-500">Historique complet</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Mon Tableau de Bord')

@section('content')
<div class="min-h-screen bg-gray-50 py-12" x-data="{ showProfileModal: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Message -->
        @if (session('status') === 'profile-updated')
            <div x-data="{ show: true }" 
                 x-show="show"
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition:enter="transform ease-out duration-300"
                 x-transition:enter-start="translate-y-2 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transform ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg shadow-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">
                            Profil mis à jour avec succès! Votre photo de profil et vos informations ont été enregistrées.
                        </p>
                    </div>
                    <div class="ml-auto pl-3">
                        <button @click="show = false" class="inline-flex text-green-400 hover:text-green-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Welcome Header -->
        <div class="bg-gradient-to-r from-[#144586] to-[#1958ab] rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <img src="{{ Auth::user()->profile_picture_url }}" alt="{{ Auth::user()->name }}" 
                         class="w-20 h-20 rounded-full border-4 border-white shadow-lg">
                    <div class="text-white">
                        <h1 class="text-3xl font-bold">Bienvenue, {{ Auth::user()->name }}! 👋</h1>
                        <p class="text-white/80 mt-1">Découvrez nos produits et gérez vos commandes</p>
                    </div>
                </div>
                <div class="text-right text-white/80">
                    <p class="text-sm">Membre depuis</p>
                    <p class="text-lg font-semibold">{{ Auth::user()->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Orders -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Mes Commandes</p>
                        <p class="text-3xl font-bold text-[#144586] mt-2">{{ Auth::user()->orders()->count() }}</p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-shopping-bag text-[#144586] text-2xl"></i>
                    </div>
                </div>
                <a href="{{ route('orders.index') }}" class="text-[#144586] text-sm font-medium mt-4 inline-block hover:underline">
                    Voir mes commandes →
                </a>
            </div>

            <!-- Cart Items -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Panier</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2">{{ Auth::user()->cartItems()->count() }}</p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <i class="fas fa-shopping-cart text-purple-600 text-2xl"></i>
                    </div>
                </div>
                <a href="{{ route('cart.index') }}" class="text-purple-600 text-sm font-medium mt-4 inline-block hover:underline">
                    Voir mon panier →
                </a>
            </div>

            <!-- Total Spent -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Dépensé</p>
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ number_format(Auth::user()->orders()->sum('total'), 2) }} MAD</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-wallet text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Account Status -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Statut</p>
                        <p class="text-xl font-bold text-yellow-600 mt-2">
                            @if(Auth::user()->email_verified_at)
                                <i class="fas fa-check-circle"></i> Vérifié
                            @else
                                <i class="fas fa-exclamation-circle"></i> Non vérifié
                            @endif
                        </p>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded-full">
                        <i class="fas fa-user-check text-yellow-600 text-2xl"></i>
                    </div>
                </div>
                <button @click="showProfileModal = true" class="text-yellow-600 text-sm font-medium mt-4 inline-block hover:underline">
                    Mon profil →
                </button>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Browse Products -->
            <a href="{{ route('products.filter') }}" class="block bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl">
                        <i class="fas fa-box text-white text-3xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Parcourir les Produits</h3>
                        <p class="text-gray-600 text-sm mt-1">Découvrez nos produits médicaux et de transport</p>
                    </div>
                </div>
            </a>

            <!-- My Orders -->
            <a href="{{ route('orders.index') }}" class="block bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition-all transform hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-4 rounded-xl">
                        <i class="fas fa-list text-white text-3xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Mes Commandes</h3>
                        <p class="text-gray-600 text-sm mt-1">Suivez l'état de vos commandes</p>
                    </div>
                </div>
            </a>

            <!-- My Profile -->
            <button @click="showProfileModal = true" class="block bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition-all transform hover:-translate-y-1 w-full text-left">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 p-4 rounded-xl">
                        <i class="fas fa-user-cog text-white text-3xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Mon Profil</h3>
                        <p class="text-gray-600 text-sm mt-1">Gérez vos informations personnelles</p>
                    </div>
                </div>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Orders -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-clock text-[#144586] mr-2"></i>
                        Commandes Récentes
                    </h2>
                    <a href="{{ route('orders.index') }}" class="text-[#144586] text-sm font-medium hover:underline">
                        Voir tout
                    </a>
                </div>

                @php
                    $recentOrders = Auth::user()->orders()->latest()->take(5)->get();
                @endphp

                @if($recentOrders->isEmpty())
                    <div class="text-center py-12">
                        <i class="fas fa-shopping-bag text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-600 text-lg">Aucune commande pour le moment</p>
                        <a href="{{ route('products.filter') }}" class="inline-block mt-4 bg-[#144586] text-white px-6 py-3 rounded-lg hover:bg-[#1958ab] transition-colors">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Commencer vos achats
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($recentOrders as $order)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <span class="font-mono text-sm font-semibold text-[#144586]">#{{ $order->order_number }}</span>
                                            {!! $order->status_badge !!}
                                        </div>
                                        <p class="text-gray-600 text-sm mt-1">
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ $order->created_at->format('d/m/Y à H:i') }}
                                        </p>
                                        <p class="text-gray-600 text-sm">
                                            <i class="fas fa-box mr-1"></i>
                                            {{ $order->items->count() }} article(s)
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xl font-bold text-[#144586]">{{ number_format($order->total, 2) }} MAD</p>
                                        <a href="{{ route('orders.show', $order) }}" class="text-sm text-[#144586] hover:underline mt-2 inline-block">
                                            <i class="fas fa-eye mr-1"></i>
                                            Détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Account Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-info-circle text-[#144586] mr-2"></i>
                    Informations du Compte
                </h2>

                <div class="space-y-4">
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-user text-[#144586]"></i>
                        <div>
                            <p class="text-xs text-gray-600">Nom complet</p>
                            <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-envelope text-[#144586]"></i>
                        <div>
                            <p class="text-xs text-gray-600">Email</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-calendar-check text-[#144586]"></i>
                        <div>
                            <p class="text-xs text-gray-600">Membre depuis</p>
                            <p class="font-semibold text-gray-800">{{ Auth::user()->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    @if(Auth::user()->email_verified_at)
                        <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check-circle text-green-600"></i>
                            <div>
                                <p class="text-xs text-green-600">Email vérifié</p>
                                <p class="font-semibold text-green-800">{{ Auth::user()->email_verified_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg">
                            <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                            <div>
                                <p class="text-xs text-yellow-600">Email non vérifié</p>
                                <button class="text-sm text-yellow-800 font-semibold hover:underline">Vérifier maintenant</button>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6 pt-6 border-t">
                    <button @click="showProfileModal = true" class="block w-full text-center bg-[#144586] text-white px-4 py-3 rounded-lg hover:bg-[#1958ab] transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier mon profil
                    </button>
                </div>
            </div>
        </div>

        <!-- Featured Products Section -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-star text-yellow-500 mr-2"></i>
                    Produits Recommandés
                </h2>
                <a href="{{ route('products.filter') }}" class="text-[#144586] text-sm font-medium hover:underline">
                    Voir tous les produits
                </a>
            </div>

            @php
                $featuredProducts = \App\Models\Product::where('is_active', true)
                    ->where('stock', '>', 0)
                    ->latest()
                    ->take(4)
                    ->get();
            @endphp

            @if($featuredProducts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        <a href="{{ route('product.show', $product->slug) }}" class="group block bg-gray-50 rounded-lg overflow-hidden hover:shadow-lg transition-all">
                            <div class="aspect-square overflow-hidden bg-white">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-800 mb-2 group-hover:text-[#144586] line-clamp-2">
                                    {{ $product->name }}
                                </h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-lg font-bold text-[#144586]">{{ number_format($product->price, 2) }} MAD</span>
                                    @if($product->stock > 0)
                                        <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">
                                            <i class="fas fa-check"></i> En stock
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-600 py-8">Aucun produit disponible pour le moment</p>
            @endif
        </div>
    </div>

    <!-- Profile Edit Modal -->
    <div x-show="showProfileModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="showProfileModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" 
                 @click="showProfileModal = false"></div>

            <!-- Modal panel -->
            <div x-show="showProfileModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    
                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-[#144586] to-[#1958ab] px-6 py-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-white" id="modal-title">
                                <i class="fas fa-user-edit mr-2"></i>
                                Modifier mon profil
                            </h3>
                            <button type="button" @click="showProfileModal = false" class="text-white hover:text-gray-200">
                                <i class="fas fa-times text-2xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <!-- Profile Picture -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-camera mr-1"></i>
                                Photo de profil
                            </label>
                            <div class="flex items-center space-x-4">
                                <img id="profile-preview" src="{{ Auth::user()->profile_picture_url }}" alt="{{ Auth::user()->name }}" 
                                     class="w-24 h-24 rounded-full object-cover border-4 border-[#144586]">
                                <div class="flex-1">
                                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" 
                                           onchange="previewProfilePicture(event)"
                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#144586] file:text-white hover:file:bg-[#1958ab] cursor-pointer">
                                    <p class="mt-1 text-xs text-gray-500">PNG, JPG ou GIF (MAX. 2MB)</p>
                                </div>
                            </div>
                            @error('profile_picture')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user mr-1"></i>
                                Nom complet
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" 
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div class="mb-4">
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-at mr-1"></i>
                                Nom d'utilisateur
                            </label>
                            <input type="text" id="username" name="username" value="{{ old('username', Auth::user()->username) }}" 
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            @error('username')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-envelope mr-1"></i>
                                Email
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-phone mr-1"></i>
                                Téléphone
                            </label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}" 
                                   placeholder="+212 6XX XXX XXX"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-6 py-4 flex items-center justify-between">
                        <button type="button" @click="showProfileModal = false" 
                                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors">
                            <i class="fas fa-times mr-2"></i>
                            Annuler
                        </button>
                        <button type="submit" 
                                class="px-6 py-2 bg-[#144586] text-white rounded-lg hover:bg-[#1958ab] transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewProfilePicture(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile-preview').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>

@endsection

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - KAMED</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    {{-- HEADER --}}
    @include('profile.partials.header')
    
    <div class="pt-24 pb-16 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-[#144586] flex items-center gap-3">
                    <i class="fas fa-shopping-cart"></i>
                    Mon Panier
                </h1>
                <p class="text-gray-600 mt-2">{{ $cartItems->count() }} article(s) dans votre panier</p>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <p class="text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($cartItems->isEmpty())
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <i class="fas fa-shopping-cart text-gray-300 text-8xl mb-6"></i>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Votre panier est vide</h2>
                    <p class="text-gray-600 mb-8">Découvrez nos produits et ajoutez-les à votre panier</p>
                    <a href="{{ route('products.filter') }}" class="inline-flex items-center gap-2 bg-[#144586] text-white px-8 py-3 rounded-full font-semibold hover:bg-[#0f3460] transition-all">
                        <i class="fas fa-shopping-bag"></i>
                        Voir nos produits
                    </a>
                </div>
            @else
                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                            @foreach($cartItems as $item)
                                <div class="p-6 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                    <div class="flex gap-6">
                                        <!-- Product Image -->
                                        <div class="flex-shrink-0">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="w-24 h-24 object-cover rounded-lg border-2 border-gray-200">
                                            @else
                                                <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-400 text-3xl"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Product Info -->
                                        <div class="flex-1">
                                            <a href="{{ route('product.show', $item->product->slug) }}" 
                                               class="text-lg font-bold text-[#144586] hover:text-[#b6b4ad] transition-colors">
                                                {{ $item->product->name }}
                                            </a>
                                            @if($item->product->subtitle)
                                                <p class="text-sm text-gray-600 mt-1">{{ $item->product->subtitle }}</p>
                                            @endif
                                            <div class="flex items-center gap-3 mt-2">
                                                <span class="text-sm text-gray-500">
                                                    <i class="fas fa-tag mr-1"></i>
                                                    {{ $item->product->category->name }}
                                                </span>
                                                @if($item->product->stock < 10)
                                                    <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-full">
                                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                                        Stock faible: {{ $item->product->stock }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Price & Quantity -->
                                        <div class="text-right">
                                            <div class="text-2xl font-bold text-[#144586]">
                                                {{ number_format($item->subtotal, 2) }} MAD
                                            </div>
                                            <div class="text-sm text-gray-500 mb-3">
                                                {{ number_format($item->price, 2) }} MAD x {{ $item->quantity }}
                                            </div>

                                            <!-- Quantity Controls -->
                                            <form method="POST" action="{{ route('cart.update', $item) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <div class="flex items-center gap-2 bg-gray-100 rounded-lg p-1">
                                                    <button type="button" onclick="decrementQuantity(this)" 
                                                            class="w-8 h-8 bg-white rounded flex items-center justify-center text-[#144586] hover:bg-[#144586] hover:text-white transition-colors">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity" 
                                                           value="{{ $item->quantity }}" 
                                                           min="1" 
                                                           max="{{ $item->product->stock }}"
                                                           class="w-12 text-center bg-transparent font-semibold"
                                                           readonly>
                                                    <button type="button" onclick="incrementQuantity(this, {{ $item->product->stock }})" 
                                                            class="w-8 h-8 bg-white rounded flex items-center justify-center text-[#144586] hover:bg-[#144586] hover:text-white transition-colors">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                    <button type="submit" 
                                                            class="ml-2 px-3 py-1 bg-[#144586] text-white text-sm rounded hover:bg-[#0f3460] transition-colors">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </div>
                                            </form>

                                            <!-- Remove Button -->
                                            <form method="POST" action="{{ route('cart.remove', $item) }}" class="inline-block mt-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-sm text-red-600 hover:text-red-800 transition-colors"
                                                        onclick="return confirm('Retirer ce produit du panier?')">
                                                    <i class="fas fa-trash mr-1"></i>
                                                    Retirer
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Clear Cart Button -->
                        <form method="POST" action="{{ route('cart.clear') }}" class="mt-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-800 transition-colors font-semibold"
                                    onclick="return confirm('Vider tout le panier?')">
                                <i class="fas fa-trash-alt mr-2"></i>
                                Vider le panier
                            </button>
                        </form>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                            <h2 class="text-2xl font-bold text-[#144586] mb-6">Résumé de la commande</h2>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-gray-700">
                                    <span>Sous-total</span>
                                    <span class="font-semibold">{{ number_format($subtotal, 2) }} MAD</span>
                                </div>
                                <div class="flex justify-between text-gray-700">
                                    <span>TVA (20%)</span>
                                    <span class="font-semibold">{{ number_format($tax, 2) }} MAD</span>
                                </div>
                                <hr class="my-3">
                                <div class="flex justify-between text-xl font-bold text-[#144586]">
                                    <span>Total</span>
                                    <span>{{ number_format($total, 2) }} MAD</span>
                                </div>
                            </div>

                            <a href="{{ route('cart.checkout') }}" 
                               class="block w-full bg-[#144586] text-white text-center py-4 rounded-lg font-bold text-lg hover:bg-[#0f3460] transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                                <i class="fas fa-check-circle mr-2"></i>
                                Passer la commande
                            </a>

                            <a href="{{ route('products.filter') }}" 
                               class="block w-full mt-3 border-2 border-[#144586] text-[#144586] text-center py-3 rounded-lg font-semibold hover:bg-[#144586] hover:text-white transition-all">
                                <i class="fas fa-shopping-bag mr-2"></i>
                                Continuer mes achats
                            </a>

                            <!-- Trust Badges -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <div class="text-center text-sm text-gray-600 space-y-2">
                                    <div><i class="fas fa-lock text-green-500 mr-2"></i>Paiement sécurisé</div>
                                    <div><i class="fas fa-truck text-blue-500 mr-2"></i>Livraison rapide</div>
                                    <div><i class="fas fa-undo text-orange-500 mr-2"></i>Retour possible</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @include('profile.partials.footer')

    <script>
        function incrementQuantity(button, maxStock) {
            const input = button.parentElement.querySelector('input[type="number"]');
            const currentValue = parseInt(input.value);
            if (currentValue < maxStock) {
                input.value = currentValue + 1;
            }
        }

        function decrementQuantity(button) {
            const input = button.parentElement.querySelector('input[type="number"]');
            const currentValue = parseInt(input.value);
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        }
    </script>
</body>
</html>

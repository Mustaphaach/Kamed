<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finaliser la commande - KAMED</title>
    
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
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-[#144586] flex items-center gap-3">
                    <i class="fas fa-clipboard-check"></i>
                    Finaliser la commande
                </h1>
                <p class="text-gray-600 mt-2">Vérifiez vos informations et confirmez votre commande</p>
            </div>

            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('orders.store') }}" class="grid lg:grid-cols-3 gap-8">
                @csrf

                <!-- Order Form -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Customer Information -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-2xl font-bold text-[#144586] mb-6 flex items-center gap-2">
                            <i class="fas fa-user"></i>
                            Informations client
                        </h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nom complet <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="customer_name" 
                                       value="{{ old('customer_name', auth()->user()->name) }} MAD" 
                                       required
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#144586] focus:ring focus:ring-[#144586] focus:ring-opacity-20 transition-all">
                                @error('customer_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }} MAD</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="customer_email" 
                                       value="{{ old('customer_email', auth()->user()->email) }} MAD" 
                                       required
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#144586] focus:ring focus:ring-[#144586] focus:ring-opacity-20 transition-all">
                                @error('customer_email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }} MAD</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Téléphone <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" name="customer_phone" 
                                       value="{{ old('customer_phone', auth()->user()->phone) }} MAD" 
                                       required
                                       placeholder="+216 XX XXX XXX"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#144586] focus:ring focus:ring-[#144586] focus:ring-opacity-20 transition-all">
                                @error('customer_phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }} MAD</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Adresse de livraison <span class="text-red-500">*</span>
                                </label>
                                <textarea name="shipping_address" 
                                          rows="3" 
                                          required
                                          placeholder="Adresse complète, ville, code postal..."
                                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#144586] focus:ring focus:ring-[#144586] focus:ring-opacity-20 transition-all">{{ old('shipping_address') }} MAD</textarea>
                                @error('shipping_address')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }} MAD</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Notes supplémentaires (optionnel)
                                </label>
                                <textarea name="notes" 
                                          rows="3" 
                                          placeholder="Instructions de livraison, commentaires..."
                                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-[#144586] focus:ring focus:ring-[#144586] focus:ring-opacity-20 transition-all">{{ old('notes') }} MAD</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items Review -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-2xl font-bold text-[#144586] mb-6 flex items-center gap-2">
                            <i class="fas fa-box"></i>
                            Articles de la commande ({{ $cartItems->sum('quantity') }} )
                        </h2>
                        
                        <div class="space-y-4">
                            @foreach($cartItems as $item)
                                <div class="flex gap-4 p-4 bg-gray-50 rounded-lg">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="w-20 h-20 object-cover rounded-lg">
                                    @else
                                        <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400 text-2xl"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-800">{{ $item->product->name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $item->product->category->name }}</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Quantité: {{ $item->quantity }} × {{ number_format($item->price, 2) }} MAD
                                        </p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-lg font-bold text-[#144586]">
                                            {{ number_format($item->subtotal, 2) }} MAD
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-2xl font-bold text-[#144586] mb-6">Récapitulatif</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-700">
                                <span>Sous-total</span>
                                <span class="font-semibold">{{ number_format($subtotal, 2) }} MAD</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>TVA (20%)</span>
                                <span class="font-semibold">{{ number_format($tax, 2) }} MAD</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>Livraison</span>
                                <span class="font-semibold text-green-600">Gratuite</span>
                            </div>
                            <hr class="my-3">
                            <div class="flex justify-between text-2xl font-bold text-[#144586]">
                                <span>Total</span>
                                <span>{{ number_format($total, 2) }} MAD</span>
                            </div>
                        </div>

                        <button type="submit" 
                                class="w-full bg-[#144586] text-white py-4 rounded-lg font-bold text-lg hover:bg-[#0f3460] transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-check-circle mr-2"></i>
                            Confirmer la commande
                        </button>

                        <a href="{{ route('cart.index') }}" 
                           class="block w-full mt-3 text-center text-[#144586] hover:text-[#0f3460] font-semibold py-2">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Retour au panier
                        </a>

                        <div class="mt-6 pt-6 border-t border-gray-200 text-sm text-gray-600 space-y-2">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-shield-alt text-green-500"></i>
                                <span>Paiement à la livraison</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-truck text-blue-500"></i>
                                <span>Livraison sous 2-3 jours</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-phone text-orange-500"></i>
                                <span>Support 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @include('profile.partials.footer')
</body>
</html>

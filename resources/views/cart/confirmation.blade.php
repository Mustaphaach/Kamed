<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande Confirmée - KAMED</title>
    <link rel="icon" type="image/png" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    @include('profile.partials.header')
    
    <div class="pt-24 pb-16 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Success Message -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-green-100 rounded-full mb-6">
                    <i class="fas fa-check text-5xl text-green-500"></i>
                </div>
                <h1 class="text-4xl font-bold text-[#144586] mb-4">Commande Confirmée!</h1>
                <p class="text-xl text-gray-600">Merci pour votre commande</p>
                <p class="text-lg text-gray-500 mt-2">Numéro de commande: <span class="font-bold text-[#144586]">{{ $order->order_number }}</span></p>
            </div>

            <!-- Order Details -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
                <h2 class="text-2xl font-bold text-[#144586] mb-6">Détails de la commande</h2>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Informations client</h3>
                        <p class="text-gray-600">{{ $order->customer_name }}</p>
                        <p class="text-gray-600">{{ $order->customer_email }}</p>
                        <p class="text-gray-600">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">Adresse de livraison</h3>
                        <p class="text-gray-600">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                <div class="border-t pt-6">
                    <h3 class="font-semibold text-gray-700 mb-4">Articles commandés</h3>
                    @foreach($order->items as $item)
                        <div class="flex justify-between py-3 border-b">
                            <div>
                                <p class="font-semibold">{{ $item->product_name }}</p>
                                <p class="text-sm text-gray-600">Quantité: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-bold text-[#144586]">{{ number_format($item->subtotal, 2) }} MAD</p>
                        </div>
                    @endforeach
                    
                    <div class="mt-6 space-y-2">
                        <div class="flex justify-between text-gray-700">
                            <span>Sous-total</span>
                            <span>{{ number_format($order->subtotal, 2) }} MAD</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>TVA</span>
                            <span>{{ number_format($order->tax, 2) }} MAD</span>
                        </div>
                        <div class="flex justify-between text-2xl font-bold text-[#144586] pt-3 border-t">
                            <span>Total</span>
                            <span>{{ number_format($order->total, 2) }} MAD</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('orders.pdf', $order) }}" 
                   class="inline-flex items-center justify-center gap-2 bg-red-600 text-white px-8 py-4 rounded-lg font-semibold hover:bg-red-700 transition-all shadow-lg">
                    <i class="fas fa-file-pdf"></i>
                    Télécharger le devis (PDF)
                </a>
                <a href="{{ route('orders.index') }}" 
                   class="inline-flex items-center justify-center gap-2 bg-[#144586] text-white px-8 py-4 rounded-lg font-semibold hover:bg-[#0f3460] transition-all shadow-lg">
                    <i class="fas fa-list"></i>
                    Voir mes commandes
                </a>
                <a href="{{ route('products.filter') }}" 
                   class="inline-flex items-center justify-center gap-2 border-2 border-[#144586] text-[#144586] px-8 py-4 rounded-lg font-semibold hover:bg-[#144586] hover:text-white transition-all">
                    <i class="fas fa-shopping-bag"></i>
                    Continuer mes achats
                </a>
            </div>
        </div>
    </div>

    @include('profile.partials.footer')
</body>
</html>

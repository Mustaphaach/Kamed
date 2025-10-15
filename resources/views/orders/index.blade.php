<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Commandes - KAMED</title>
    <link rel="icon" type="image/png" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    @include('profile.partials.header')
    
    <div class="pt-24 pb-16 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-[#144586] flex items-center gap-3">
                    <i class="fas fa-shopping-bag"></i>
                    Mes Commandes
                </h1>
                <p class="text-gray-600 mt-2">Historique de vos commandes et devis</p>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <p class="text-green-700"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
                </div>
            @endif

            @if($orders->isEmpty())
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <i class="fas fa-shopping-bag text-gray-300 text-8xl mb-6"></i>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Aucune commande</h2>
                    <p class="text-gray-600 mb-8">Vous n'avez pas encore passé de commande</p>
                    <a href="{{ route('products.filter') }}" class="inline-flex items-center gap-2 bg-[#144586] text-white px-8 py-3 rounded-full font-semibold hover:bg-[#0f3460] transition-all">
                        <i class="fas fa-shopping-cart"></i>
                        Découvrir nos produits
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                            <div class="p-6">
                                <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-[#144586]">{{ $order->order_number }} MAD</h3>
                                        <p class="text-gray-600">{{ $order->created_at->format('d/m/Y à H:i') }} MAD</p>
                                    </div>
                                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                                        {{ $order->status_color === 'green' ? 'bg-green-100 text-green-700' : '' }} MAD
                                        {{ $order->status_color === 'blue' ? 'bg-blue-100 text-blue-700' : '' }} MAD
                                        {{ $order->status_color === 'yellow' ? 'bg-yellow-100 text-yellow-700' : '' }} MAD
                                        {{ $order->status_color === 'red' ? 'bg-red-100 text-red-700' : '' }} MAD">
                                        {{ $order->status_label }} MAD
                                    </span>
                                </div>

                                <div class="border-t border-gray-100 pt-4 mb-4">
                                    <p class="text-gray-700 mb-2"><strong>{{ $order->items->count() }}</strong> article(s)</p>
                                    <p class="text-2xl font-bold text-[#144586]">{{ number_format($order->total, 2) }} MAD</p>
                                </div>

                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('orders.show', $order) }}" 
                                       class="inline-flex items-center gap-2 bg-[#144586] text-white px-6 py-2 rounded-lg hover:bg-[#0f3460] transition-all">
                                        <i class="fas fa-eye"></i>
                                        Détails
                                    </a>
                                    <a href="{{ route('orders.pdf', $order) }}" 
                                       class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-all">
                                        <i class="fas fa-file-pdf"></i>
                                        PDF
                                    </a>
                                    @if($order->status === 'pending')
                                        <form method="POST" action="{{ route('orders.cancel', $order) }}" class="inline">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Annuler cette commande?')"
                                                    class="inline-flex items-center gap-2 border-2 border-red-600 text-red-600 px-6 py-2 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                                <i class="fas fa-times"></i>
                                                Annuler
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $orders->links() }} MAD
                </div>
            @endif
        </div>
    </div>

    @include('profile.partials.footer')
</body>
</html>

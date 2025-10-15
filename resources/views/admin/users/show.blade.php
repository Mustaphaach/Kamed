@extends('admin.layout')

@section('title', $user->name . ' - Détails Utilisateur')
@section('page-title', $user->name)
@section('page-subtitle', 'Détails et statistiques de l\'utilisateur')

@section('content')
<div class="space-y-6">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md" role="alert">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3 text-xl"></i>
                <div>
                    <p class="font-bold">{{ session('success') }}</p>
                    @if(session('new_password'))
                        <div class="mt-3 p-4 bg-white rounded-lg border-2 border-green-500">
                            <p class="text-sm mb-2">⚠️ <strong>Nouveau mot de passe généré:</strong></p>
                            <div class="flex items-center space-x-3">
                                <code class="text-lg font-mono bg-gray-100 px-4 py-2 rounded border-2 border-gray-300" id="new-password">{{ session('new_password') }}</code>
                                <button onclick="copyPassword()" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                                    <i class="fas fa-copy mr-2"></i>Copier
                                </button>
                            </div>
                            <p class="text-xs text-gray-600 mt-2">Email: <strong>{{ session('user_email') }}</strong></p>
                            <p class="text-xs text-red-600 mt-1">⚠️ Communiquez ce mot de passe à l'utilisateur de manière sécurisée!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                <p class="font-bold">{{ session('error') }}</p>
            </div>
        </div>
    @endif
    <!-- Back Button -->
    <div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-[#144586]">
            <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
        </a>
    </div>

    <!-- User Profile Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-[#144586] to-[#1958ab] p-6">
            <div class="flex items-center space-x-6">
                <img src="{{ $user->profile_picture_url }}" alt="{{ $user->name }}" 
                     class="w-24 h-24 rounded-full border-4 border-white shadow-lg">
                <div class="flex-1">
                    <div class="flex items-center space-x-3">
                        <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                        @if($user->is_admin)
                            <span class="px-3 py-1 bg-yellow-500 text-white text-sm font-semibold rounded-full">
                                <i class="fas fa-crown mr-1"></i> Admin
                            </span>
                        @endif
                    </div>
                    <p class="text-white/80 mt-1">{{ $user->email }}</p>
                    <div class="flex items-center space-x-4 mt-3 text-white/80 text-sm">
                        <span><i class="fas fa-calendar mr-2"></i>Inscrit le {{ $user->created_at->format('d/m/Y') }}</span>
                        <span><i class="fas fa-clock mr-2"></i>{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <!-- Reset Password Button -->
                    @if(Auth::id() !== $user->id)
                        <button onclick="confirmPasswordReset({{ $user->id }})" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg transition">
                            <i class="fas fa-key mr-2"></i> Réinitialiser MDP
                        </button>
                    @endif
                    
                    <!-- Toggle Admin Status -->
                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition">
                            <i class="fas {{ $user->is_admin ? 'fa-user-minus' : 'fa-user-plus' }} mr-2"></i>
                            {{ $user->is_admin ? 'Retirer Admin' : 'Promouvoir Admin' }}
                        </button>
                    </form>
                    
                    <!-- Delete User -->
                    @if(Auth::id() !== $user->id)
                        <button onclick="confirmDelete({{ $user->id }})" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition">
                            <i class="fas fa-trash mr-2"></i> Supprimer
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- User Stats -->
        <div class="grid grid-cols-4 gap-6 p-6 border-b">
            <div class="text-center">
                <div class="text-3xl font-bold text-[#144586]">{{ $orders_count }}</div>
                <div class="text-sm text-gray-600 mt-1">Commandes</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600">{{ number_format($total_spent, 2) }} MAD</div>
                <div class="text-sm text-gray-600 mt-1">Total Dépensé</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-purple-600">{{ $cart_items_count }}</div>
                <div class="text-sm text-gray-600 mt-1">Produits dans le Panier</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-orange-600">{{ number_format($average_order, 2) }} MAD</div>
                <div class="text-sm text-gray-600 mt-1">Commande Moyenne</div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="grid grid-cols-2 gap-6 p-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user-circle mr-2 text-[#144586]"></i>
                    Informations Personnelles
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-user w-5"></i> Nom:</span>
                        <span class="font-medium">{{ $user->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-at w-5"></i> Username:</span>
                        <span class="font-medium">{{ $user->username ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-envelope w-5"></i> Email:</span>
                        <span class="font-medium">{{ $user->email }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-phone w-5"></i> Téléphone:</span>
                        <span class="font-medium">{{ $user->phone ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-check-circle w-5"></i> Email vérifié:</span>
                        @if($user->email_verified_at)
                            <span class="text-green-600 font-medium">
                                <i class="fas fa-check-circle mr-1"></i> Oui
                                <span class="text-xs text-gray-500">({{ $user->email_verified_at->format('d/m/Y') }})</span>
                            </span>
                        @else
                            <span class="text-red-600 font-medium"><i class="fas fa-times-circle mr-1"></i> Non</span>
                        @endif
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-shield-alt w-5"></i> Statut:</span>
                        <span class="font-medium {{ $user->is_admin ? 'text-yellow-600' : 'text-blue-600' }}">
                            {{ $user->is_admin ? '👑 Administrateur' : '👤 Utilisateur' }}
                        </span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-calendar-plus w-5"></i> Inscription:</span>
                        <span class="font-medium">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600"><i class="fas fa-clock w-5"></i> Dernière MAJ:</span>
                        <span class="font-medium">{{ $user->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <!-- Security Info -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h4 class="font-semibold text-gray-800 mb-2 flex items-center">
                        <i class="fas fa-lock mr-2 text-red-600"></i>
                        Sécurité
                    </h4>
                    <div class="space-y-2 text-xs text-gray-600">
                        <p><i class="fas fa-info-circle mr-2"></i> Les mots de passe sont cryptés et sécurisés</p>
                        <p><i class="fas fa-shield-alt mr-2"></i> Impossible de voir le mot de passe actuel</p>
                        <p><i class="fas fa-key mr-2"></i> Utilisez le bouton "Réinitialiser MDP" pour générer un nouveau mot de passe</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-bar mr-2 text-[#144586]"></i>
                    Statistiques de Commandes
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-clock text-yellow-500 w-5"></i> En attente:</span>
                        <span class="font-medium text-yellow-600">{{ $orders_pending }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-cog text-blue-500 w-5"></i> En traitement:</span>
                        <span class="font-medium text-blue-600">{{ $orders_processing }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-check-circle text-green-500 w-5"></i> Complétées:</span>
                        <span class="font-medium text-green-600">{{ $orders_completed }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600"><i class="fas fa-times-circle text-red-500 w-5"></i> Annulées:</span>
                        <span class="font-medium text-red-600">{{ $orders_cancelled }}</span>
                    </div>
                </div>

                <!-- User ID Info -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h4 class="font-semibold text-gray-800 mb-3">Informations Système</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">User ID:</span>
                            <code class="font-mono bg-white px-2 py-1 rounded border">#{{ $user->id }}</code>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Compte créé:</span>
                            <span class="font-medium">{{ $user->created_at->diffForHumans() }}</span>
                        </div>
                        @if($user->updated_at != $user->created_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dernière activité:</span>
                            <span class="font-medium">{{ $user->updated_at->diffForHumans() }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order History -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800">Historique des Commandes</h3>
            <span class="text-sm text-gray-600">{{ $orders->total() }} commande(s) au total</span>
        </div>

        @if($orders->isEmpty())
            <div class="text-center py-12">
                <i class="fas fa-shopping-bag text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Aucune commande pour cet utilisateur</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">N° Commande</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Articles</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Statut</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <span class="font-mono text-sm font-semibold text-[#144586]">#{{ $order->order_number }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-gray-800">{{ $order->created_at->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm text-gray-600">{{ $order->items->count() }} article(s)</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm font-semibold text-gray-800">{{ number_format($order->total, 2) }} MAD</div>
                                </td>
                                <td class="px-4 py-3">
                                    {!! $order->status_badge !!}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('orders.show', $order) }}" target="_blank" 
                                       class="text-[#144586] hover:text-[#1958ab] text-sm font-medium">
                                        <i class="fas fa-eye mr-1"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- Current Cart Items -->
    @if($cart_items->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">Panier Actuel</h3>
                <span class="text-sm text-gray-600">{{ $cart_items->count() }} article(s)</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($cart_items as $item)
                    <div class="flex items-center space-x-4 p-4 border rounded-lg hover:shadow-md transition">
                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" 
                             class="w-16 h-16 object-cover rounded">
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-800 text-sm">{{ $item->product->name }}</h4>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-xs text-gray-500">Qté: {{ $item->quantity }}</span>
                                <span class="text-sm font-semibold text-[#144586]">{{ number_format($item->subtotal, 2) }} MAD</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Password Reset Form -->
<form id="passwordResetForm" method="POST" style="display: none;">
    @csrf
</form>

@push('scripts')
<script>
    function confirmDelete(userId) {
        if (confirm('⚠️ Êtes-vous sûr de vouloir supprimer cet utilisateur ?\n\nCette action est IRRÉVERSIBLE et supprimera:\n- Le compte utilisateur\n- Toutes ses données\n\nContinuer ?')) {
            const form = document.getElementById('deleteForm');
            form.action = `/admin/users/${userId}`;
            form.submit();
        }
    }

    function confirmPasswordReset(userId) {
        if (confirm('🔑 Réinitialiser le mot de passe de cet utilisateur ?\n\nUn nouveau mot de passe aléatoire sera généré.\nVous devrez le communiquer à l\'utilisateur.\n\nContinuer ?')) {
            const form = document.getElementById('passwordResetForm');
            form.action = `/admin/users/${userId}/reset-password`;
            form.submit();
        }
    }

    function copyPassword() {
        const passwordElement = document.getElementById('new-password');
        const password = passwordElement.textContent;
        
        // Copy to clipboard
        navigator.clipboard.writeText(password).then(function() {
            alert('✅ Mot de passe copié dans le presse-papiers!\n\n' + password);
        }, function(err) {
            alert('Erreur lors de la copie: ' + err);
        });
    }

    // Auto-hide success message after 30 seconds
    setTimeout(function() {
        const successAlert = document.querySelector('.bg-green-100');
        if (successAlert) {
            successAlert.style.transition = 'opacity 0.5s';
            successAlert.style.opacity = '0';
            setTimeout(() => successAlert.remove(), 500);
        }
    }, 30000);
</script>
@endpush
@endsection

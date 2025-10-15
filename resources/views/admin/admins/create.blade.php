@extends('admin.layout')

@section('title', 'Créer un Administrateur')
@section('page-title', 'Nouvel Administrateur')
@section('page-subtitle', 'Ajouter un nouveau compte administrateur')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="gradient-primary p-8">
            <div class="flex items-center justify-center space-x-4">
                <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-user-plus text-3xl text-white"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">Créer un Administrateur</h2>
                    <p class="text-white/80 text-sm">Remplissez les informations ci-dessous</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.admins.store') }}" class="p-8 space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user text-[#144586] mr-2"></i>Nom Complet <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="Ex: Ahmed Bennani">
                @error('name')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-envelope text-[#144586] mr-2"></i>Email <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="admin@kamed.com">
                @error('email')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-at text-[#144586] mr-2"></i>Nom d'utilisateur
                </label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="Ex: ahmed.bennani">
                @error('username')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-phone text-[#144586] mr-2"></i>Téléphone
                </label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                    placeholder="+212 6XX XXX XXX">
                @error('phone')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-200 pt-6"></div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-lock text-[#144586] mr-2"></i>Mot de passe <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword('password', 'password_icon')" 
                        class="absolute right-3 top-3 text-gray-500 hover:text-[#144586]">
                        <i class="fas fa-eye" id="password_icon"></i>
                    </button>
                </div>
                @error('password')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-gray-500">Minimum 8 caractères</p>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-check-circle text-[#144586] mr-2"></i>Confirmer le mot de passe <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword('password_confirmation', 'password_confirmation_icon')" 
                        class="absolute right-3 top-3 text-gray-500 hover:text-[#144586]">
                        <i class="fas fa-eye" id="password_confirmation_icon"></i>
                    </button>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                <div class="flex items-start space-x-3">
                    <i class="fas fa-info-circle text-blue-500 text-lg mt-0.5"></i>
                    <div>
                        <p class="text-sm text-blue-800 font-semibold mb-1">Information importante</p>
                        <p class="text-sm text-blue-700">Le nouvel administrateur aura accès complet au panneau d'administration et pourra gérer tous les contenus du site.</p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('admin.admins.index') }}" class="text-gray-600 hover:text-gray-800 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Retour</span>
                </a>

                <button type="submit" class="gradient-primary text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transform hover:-translate-y-1 transition duration-300 flex items-center space-x-2">
                    <i class="fas fa-user-plus"></i>
                    <span>Créer l'Administrateur</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(fieldId, iconId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(iconId);
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection

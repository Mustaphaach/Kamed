@extends('admin.layout')

@section('title', 'Modifier Administrateur')
@section('page-title', 'Modifier Administrateur')
@section('page-subtitle', 'Mettre à jour les informations')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="gradient-primary p-8">
            <div class="flex items-center justify-center space-x-4">
                @if($admin->profile_picture)
                    <img src="{{ $admin->profile_picture_url }}" 
                         alt="{{ $admin->name }}" 
                         class="w-16 h-16 rounded-full object-cover border-4 border-white shadow-xl">
                @else
                    <div class="w-16 h-16 rounded-full gradient-secondary flex items-center justify-center text-[#144586] font-bold text-2xl border-4 border-white">
                        {{ strtoupper(substr($admin->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $admin->name }}</h2>
                    <p class="text-white/80 text-sm">{{ $admin->email }}</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.admins.update', $admin) }}" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user text-[#144586] mr-2"></i>Nom Complet <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('name')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-envelope text-[#144586] mr-2"></i>Email <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('email')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-at text-[#144586] mr-2"></i>Nom d'utilisateur
                </label>
                <input type="text" id="username" name="username" value="{{ old('username', $admin->username) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('username')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-phone text-[#144586] mr-2"></i>Téléphone
                </label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $admin->phone) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                @error('phone')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Admin Status -->
            <div>
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="hidden" name="is_admin" value="0">
                    <input type="checkbox" name="is_admin" value="1" {{ old('is_admin', $admin->is_admin) ? 'checked' : '' }}
                        class="w-5 h-5 text-[#144586] border-gray-300 rounded focus:ring-[#144586]">
                    <span class="text-sm font-semibold text-gray-700">
                        <i class="fas fa-shield-alt text-[#144586] mr-2"></i>Compte Administrateur
                    </span>
                </label>
                <p class="mt-2 text-xs text-gray-500 ml-8">Décocher pour retirer les privilèges administrateur</p>
            </div>

            <div class="border-t border-gray-200 pt-6"></div>

            <!-- Change Password Section -->
            <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                <h3 class="font-bold text-gray-800 flex items-center space-x-2">
                    <i class="fas fa-lock text-[#b4975a]"></i>
                    <span>Changer le mot de passe (optionnel)</span>
                </h3>
                <p class="text-sm text-gray-600">Laissez vide pour conserver le mot de passe actuel</p>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-key text-[#144586] mr-2"></i>Nouveau mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                            placeholder="Laisser vide pour ne pas changer">
                        <button type="button" onclick="togglePassword('password', 'password_icon')" 
                            class="absolute right-3 top-3 text-gray-500 hover:text-[#144586]">
                            <i class="fas fa-eye" id="password_icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-check-circle text-[#144586] mr-2"></i>Confirmer le mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition"
                            placeholder="Confirmer le nouveau mot de passe">
                        <button type="button" onclick="togglePassword('password_confirmation', 'password_confirmation_icon')" 
                            class="absolute right-3 top-3 text-gray-500 hover:text-[#144586]">
                            <i class="fas fa-eye" id="password_confirmation_icon"></i>
                        </button>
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
                    <i class="fas fa-save"></i>
                    <span>Enregistrer les modifications</span>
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

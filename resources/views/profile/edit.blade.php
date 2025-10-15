@extends('layouts.app')

@section('title', 'Modifier mon profil')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back to Dashboard -->
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-[#144586] hover:text-[#1958ab] font-semibold transition">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour au tableau de bord
            </a>
        </div>

        <!-- Page Header -->
        <div class="bg-gradient-to-r from-[#144586] to-[#1958ab] rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center space-x-6">
                <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-white shadow-lg">
                    <img src="{{ Auth::user()->profile_picture_url }}" 
                         alt="{{ Auth::user()->name }}" 
                         class="w-full h-full object-cover">
                </div>
                <div class="text-white">
                    <h1 class="text-3xl font-bold">Modifier mon profil</h1>
                    <p class="text-white/80 mt-2">Gérez vos informations personnelles et votre sécurité</p>
                </div>
            </div>
        </div>

        <!-- Profile Sections -->
        <div class="space-y-6">
            <!-- Profile Information -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

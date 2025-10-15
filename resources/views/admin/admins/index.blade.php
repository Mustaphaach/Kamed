@extends('admin.layout')

@section('title', __('messages.admins_management'))
@section('page-title', __('messages.administrators'))
@section('page-subtitle', __('messages.manage_admin_accounts'))

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-center space-x-3 animate-slide-in">
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg flex items-center space-x-3 animate-slide-in">
            <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
            <p class="text-red-700 font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if(session('info'))
        <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg flex items-center space-x-3 animate-slide-in">
            <i class="fas fa-info-circle text-blue-500 text-xl"></i>
            <p class="text-blue-700 font-medium">{{ session('info') }}</p>
        </div>
    @endif

    <!-- Header with Add Button -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center space-x-3">
                <i class="fas fa-users-cog text-[#144586]"></i>
                <span>{{ __('messages.administrators') }}</span>
            </h1>
            <p class="text-gray-600 mt-2">{{ $admins->total() }} {{ __('messages.total_admins') }}</p>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="gradient-primary text-white px-6 py-3 rounded-lg font-semibold hover:shadow-xl transform hover:-translate-y-1 transition duration-300 flex items-center space-x-2">
            <i class="fas fa-user-plus"></i>
            <span>{{ __('messages.add_admin') }}</span>
        </a>
    </div>

    <!-- Admins Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($admins as $admin)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                <!-- Admin Header -->
                <div class="gradient-primary p-6 text-white relative">
                    @if($admin->id === auth()->id())
                        <div class="absolute top-4 right-4 bg-[#b4975a] px-3 py-1 rounded-full text-xs font-bold">
                            {{ __('messages.its_you') }}
                        </div>
                    @endif
                    
                    @if($admin->profile_picture)
                        <img src="{{ $admin->profile_picture_url }}" 
                             alt="{{ $admin->name }}" 
                             class="w-20 h-20 mx-auto rounded-full object-cover border-4 border-white shadow-xl">
                    @else
                        <div class="w-20 h-20 mx-auto rounded-full gradient-secondary flex items-center justify-center text-[#144586] font-bold text-2xl border-4 border-white shadow-xl">
                            {{ strtoupper(substr($admin->name, 0, 2)) }}
                        </div>
                    @endif
                    
                    <h3 class="mt-4 text-xl font-bold text-center">{{ $admin->name }}</h3>
                    <p class="text-sm text-white/80 text-center">{{ $admin->email }}</p>
                </div>

                <!-- Admin Info -->
                <div class="p-6 space-y-3">
                    @if($admin->username)
                        <div class="flex items-center space-x-2 text-gray-600">
                            <i class="fas fa-at w-5 text-[#144586]"></i>
                            <span class="text-sm">{{ $admin->username }}</span>
                        </div>
                    @endif

                    @if($admin->phone)
                        <div class="flex items-center space-x-2 text-gray-600">
                            <i class="fas fa-phone w-5 text-[#144586]"></i>
                            <span class="text-sm">{{ $admin->phone }}</span>
                        </div>
                    @endif

                    <div class="flex items-center space-x-2 text-gray-600">
                        <i class="fas fa-calendar w-5 text-[#144586]"></i>
                        <span class="text-sm">{{ __('messages.member_since') }} {{ $admin->created_at->format('d/m/Y') }}</span>
                    </div>

                    <div class="flex items-center space-x-2 text-gray-600">
                        <i class="fas fa-shield-alt w-5 text-green-600"></i>
                        <span class="text-sm font-semibold text-green-600">{{ __('messages.administrator') }}</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="border-t border-gray-200 p-4 flex justify-between items-center bg-gray-50">
                    @if($admin->id === auth()->id())
                        <a href="{{ route('admin.profile.index') }}" class="text-[#144586] hover:text-[#1958ab] font-semibold text-sm flex items-center space-x-1">
                            <i class="fas fa-user-edit"></i>
                            <span>{{ __('messages.my_profile') }}</span>
                        </a>
                    @else
                        <a href="{{ route('admin.admins.edit', $admin) }}" class="text-[#144586] hover:text-[#1958ab] font-semibold text-sm flex items-center space-x-1">
                            <i class="fas fa-edit"></i>
                            <span>{{ __('messages.edit') }}</span>
                        </a>

                        <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" 
                              onsubmit="return confirm('{{ __('messages.delete_admin_confirm') }}')" 
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm flex items-center space-x-1">
                                <i class="fas fa-trash"></i>
                                <span>{{ __('messages.delete') }}</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($admins->hasPages())
        <div class="mt-8">
            {{ $admins->links() }}
        </div>
    @endif

    <!-- Empty State -->
    @if($admins->isEmpty())
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <div class="w-24 h-24 mx-auto gradient-secondary rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-users text-4xl text-[#144586]"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ __('messages.no_admins_found') }}</h3>
            <p class="text-gray-600 mb-8">{{ __('messages.create_first_admin') }}</p>
            <a href="{{ route('admin.admins.create') }}" class="gradient-primary text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transform hover:-translate-y-1 transition duration-300 inline-flex items-center space-x-2">
                <i class="fas fa-user-plus"></i>
                <span>{{ __('messages.add_admin') }}</span>
            </a>
        </div>
    @endif

</div>
@endsection

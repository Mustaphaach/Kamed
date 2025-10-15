@extends('admin.layout')

@section('title', __('messages.my_profile'))
@section('page-title', __('messages.my_profile'))
@section('page-subtitle', __('messages.manage_personal_info'))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="gradient-primary p-8 text-white text-center">
                    @if($admin->profile_picture)
                        <img src="{{ $admin->profile_picture_url }}" alt="{{ $admin->name }}" 
                             class="w-32 h-32 mx-auto rounded-full border-4 border-white shadow-xl object-cover">
                    @else
                        <div class="w-32 h-32 mx-auto rounded-full gradient-secondary flex items-center justify-center text-[#144586] font-bold text-4xl border-4 border-white shadow-xl">
                            {{ strtoupper(substr($admin->name, 0, 2)) }}
                        </div>
                    @endif
                    <h3 class="mt-4 text-xl font-bold">{{ $admin->name }}</h3>
                    <p class="text-sm text-white/80">{{ $admin->email }}</p>
                    <div class="mt-4 inline-flex items-center space-x-2 bg-white/20 px-4 py-2 rounded-full">
                        <i class="fas fa-shield-alt text-[#b4975a]"></i>
                        <span class="text-sm font-semibold">{{ __('messages.administrator') }}</span>
                    </div>
                </div>
                
                <div class="p-6 space-y-4">
                    <div class="flex items-center space-x-3 text-gray-600">
                        <i class="fas fa-user w-5 text-[#144586]"></i>
                        <div>
                            <p class="text-xs text-gray-500">{{ __('messages.username') }}</p>
                            <p class="font-medium">{{ $admin->username ?? __('messages.not_defined') }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 text-gray-600">
                        <i class="fas fa-phone w-5 text-[#144586]"></i>
                        <div>
                            <p class="text-xs text-gray-500">{{ __('messages.phone') }}</p>
                            <p class="font-medium">{{ $admin->phone ?? __('messages.not_defined') }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 text-gray-600">
                        <i class="fas fa-calendar w-5 text-[#144586]"></i>
                        <div>
                            <p class="text-xs text-gray-500">{{ __('messages.member_since') }}</p>
                            <p class="font-medium">{{ $admin->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forms -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-center space-x-3">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg flex items-center space-x-3">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    <p class="text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Update Profile Information -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-[#144586] to-[#1958ab] p-6">
                    <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                        <i class="fas fa-user-edit"></i>
                        <span>{{ __('messages.profile_information') }}</span>
                    </h3>
                </div>
                
                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Profile Picture Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-camera text-[#144586] mr-2"></i>{{ __('messages.profile_photo') }}
                        </label>
                        <div class="flex items-center space-x-6">
                            @if($admin->profile_picture)
                                <img src="{{ $admin->profile_picture_url }}" alt="{{ $admin->name }}" 
                                     id="preview-image"
                                     class="w-24 h-24 rounded-full object-cover border-4 border-[#144586] shadow-lg">
                            @else
                                <div class="w-24 h-24 rounded-full gradient-secondary flex items-center justify-center text-[#144586] font-bold text-2xl border-4 border-[#144586] shadow-lg" id="preview-initials">
                                    {{ strtoupper(substr($admin->name, 0, 2)) }}
                                </div>
                                <img src="" alt="" id="preview-image" class="w-24 h-24 rounded-full object-cover border-4 border-[#144586] shadow-lg hidden">
                            @endif
                            
                            <div class="flex-1">
                                <label for="profile_picture" class="cursor-pointer inline-flex items-center space-x-2 bg-[#144586] text-white px-4 py-2 rounded-lg hover:bg-[#1958ab] transition">
                                    <i class="fas fa-upload"></i>
                                    <span>{{ __('messages.choose_photo') }}</span>
                                </label>
                                <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="hidden" onchange="previewImage(this)">
                                <p class="mt-2 text-xs text-gray-500">{{ __('messages.max_file_size') }}</p>
                                @if($admin->profile_picture)
                                    <button type="button" onclick="removeProfilePicture()" class="mt-2 text-sm text-red-600 hover:text-red-800">
                                        <i class="fas fa-times mr-1"></i>{{ __('messages.remove_photo') }}
                                    </button>
                                @endif
                            </div>
                        </div>
                        @error('profile_picture')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user text-[#144586] mr-2"></i>{{ __('messages.full_name') }}
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-[#144586] mr-2"></i>{{ __('messages.email') }}
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-at text-[#144586] mr-2"></i>{{ __('messages.username') }}
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username', $admin->username) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('username')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone text-[#144586] mr-2"></i>{{ __('messages.phone') }}
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $admin->phone) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="gradient-primary text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
                            <i class="fas fa-save mr-2"></i>{{ __('messages.save_changes') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-[#b4975a] to-[#d4af37] p-6">
                    <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                        <i class="fas fa-lock"></i>
                        <span>{{ __('messages.change_password') }}</span>
                    </h3>
                </div>
                
                <form method="POST" action="{{ route('admin.profile.password') }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-key text-[#144586] mr-2"></i>{{ __('messages.current_password') }}
                        </label>
                        <div class="relative">
                            <input type="password" id="current_password" name="current_password" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <button type="button" onclick="togglePassword('current_password')" class="absolute right-3 top-3 text-gray-500 hover:text-[#144586]">
                                <i class="fas fa-eye" id="current_password_icon"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-lock text-[#144586] mr-2"></i>{{ __('messages.new_password') }}
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3 text-gray-500 hover:text-[#144586]">
                                <i class="fas fa-eye" id="password_icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-check-circle text-[#144586] mr-2"></i>{{ __('messages.confirm_password') }}
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent transition">
                            <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-3 text-gray-500 hover:text-[#144586]">
                                <i class="fas fa-eye" id="password_confirmation_icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-gradient-to-r from-[#b4975a] to-[#d4af37] text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
                            <i class="fas fa-shield-alt mr-2"></i>{{ __('messages.update_password') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '_icon');
        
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

    function previewImage(input) {
        const preview = document.getElementById('preview-image');
        const initials = document.getElementById('preview-initials');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (initials) {
                    initials.classList.add('hidden');
                }
            };
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeProfilePicture() {
        if (confirm('{{ __("messages.remove_photo_confirm") }}')) {
            // Create a form to submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.profile.remove-picture") }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endsection

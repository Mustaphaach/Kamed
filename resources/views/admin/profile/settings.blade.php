@extends('admin.layout')

@section('title', __('messages.settings'))
@section('page-title', __('messages.system_settings'))
@section('page-subtitle', __('messages.configure_admin_preferences'))

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    
    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-center space-x-3 animate-slide-in">
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Settings Navigation -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden sticky top-24">
                <div class="gradient-primary p-6 text-white">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <i class="fas fa-cog"></i>
                        <span>{{ __('messages.settings') }}</span>
                    </h3>
                </div>
                
                <nav class="p-4 space-y-2">
                    <a href="#general" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-sliders-h w-5 text-[#144586]"></i>
                        <span class="font-medium">{{ __('messages.general') }}</span>
                    </a>
                    
                    <a href="#notifications" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-bell w-5 text-[#144586]"></i>
                        <span class="font-medium">{{ __('messages.notifications') }}</span>
                    </a>
                    
                    <a href="#appearance" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-palette w-5 text-[#144586]"></i>
                        <span class="font-medium">{{ __('messages.appearance') }}</span>
                    </a>
                    
                    <a href="#security" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-shield-alt w-5 text-[#144586]"></i>
                        <span class="font-medium">{{ __('messages.security') }}</span>
                    </a>
                    
                    <a href="#system" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-server w-5 text-[#144586]"></i>
                        <span class="font-medium">{{ __('messages.system') }}</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Settings Forms -->
        <div class="lg:col-span-2 space-y-8">
            
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')
            
            <!-- General Settings -->
            <div id="general" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-[#144586] to-[#1958ab] p-6">
                    <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                        <i class="fas fa-sliders-h"></i>
                        <span>{{ __('messages.general_settings') }}</span>
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Items per page -->
                    <div>
                        <label for="items_per_page" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-list text-[#144586] mr-2"></i>{{ __('messages.items_per_page') }}
                        </label>
                        <select name="items_per_page" id="items_per_page" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            <option value="10" {{ ($admin->settings['items_per_page'] ?? 10) == 10 ? 'selected' : '' }}>10 {{ __('messages.items') }}</option>
                            <option value="25" {{ ($admin->settings['items_per_page'] ?? 10) == 25 ? 'selected' : '' }}>25 {{ __('messages.items') }}</option>
                            <option value="50" {{ ($admin->settings['items_per_page'] ?? 10) == 50 ? 'selected' : '' }}>50 {{ __('messages.items') }}</option>
                            <option value="100" {{ ($admin->settings['items_per_page'] ?? 10) == 100 ? 'selected' : '' }}>100 {{ __('messages.items') }}</option>
                        </select>
                        <p class="mt-2 text-xs text-gray-500">{{ __('messages.items_displayed') }}</p>
                    </div>

                    <!-- Language -->
                    <div>
                        <label for="language" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-language text-[#144586] mr-2"></i>{{ __('messages.language') }}
                        </label>
                        <select name="language" id="language" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            <option value="fr" {{ ($admin->settings['language'] ?? 'fr') == 'fr' ? 'selected' : '' }}>Français</option>
                            <option value="ar" {{ ($admin->settings['language'] ?? 'fr') == 'ar' ? 'selected' : '' }}>العربية</option>
                            <option value="en" {{ ($admin->settings['language'] ?? 'fr') == 'en' ? 'selected' : '' }}>English</option>
                        </select>
                    </div>

                    <!-- Timezone -->
                    <div>
                        <label for="timezone" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-clock text-[#144586] mr-2"></i>{{ __('messages.timezone') }}
                        </label>
                        <select name="timezone" id="timezone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            <option value="Africa/Casablanca" {{ ($admin->settings['timezone'] ?? 'Africa/Casablanca') == 'Africa/Casablanca' ? 'selected' : '' }}>Africa/Casablanca (GMT+1)</option>
                            <option value="Europe/Paris" {{ ($admin->settings['timezone'] ?? 'Africa/Casablanca') == 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris (GMT+2)</option>
                            <option value="UTC" {{ ($admin->settings['timezone'] ?? 'Africa/Casablanca') == 'UTC' ? 'selected' : '' }}>UTC (GMT+0)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Notifications Settings -->
            <div id="notifications" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-[#b4975a] to-[#d4af37] p-6">
                    <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                        <i class="fas fa-bell"></i>
                        <span>{{ __('messages.notifications') }}</span>
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Email Notifications -->
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ __('messages.email_notifications') }}</h4>
                            <p class="text-sm text-gray-600">{{ __('messages.receive_important_alerts') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="email_notifications" value="1" {{ ($admin->settings['email_notifications'] ?? true) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#144586]/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#144586]"></div>
                        </label>
                    </div>

                    <!-- New Messages -->
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ __('messages.new_messages') }}</h4>
                            <p class="text-sm text-gray-600">{{ __('messages.notification_each_message') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="new_messages_notification" value="1" {{ ($admin->settings['new_messages_notification'] ?? true) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#144586]/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#144586]"></div>
                        </label>
                    </div>

                    <!-- New Products -->
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ __('messages.new_products') }}</h4>
                            <p class="text-sm text-gray-600">{{ __('messages.notification_add_products') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="new_products_notification" value="1" {{ ($admin->settings['new_products_notification'] ?? false) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#144586]/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#144586]"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div id="security" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-700 p-6">
                    <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                        <i class="fas fa-shield-alt"></i>
                        <span>{{ __('messages.security') }}</span>
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Two Factor Authentication -->
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ __('messages.two_factor_auth') }}</h4>
                            <p class="text-sm text-gray-600">{{ __('messages.secure_account_2fa') }}</p>
                        </div>
                        <button class="bg-[#144586] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-[#1958ab] transition">
                            {{ __('messages.enable') }}
                        </button>
                    </div>

                    <!-- Session Timeout -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-clock text-[#144586] mr-2"></i>{{ __('messages.session_timeout') }}
                        </label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#144586] focus:border-transparent">
                            <option value="30">30 {{ __('messages.minutes') }}</option>
                            <option value="60" selected>1 {{ __('messages.hour') }}</option>
                            <option value="120">2 {{ __('messages.hours') }}</option>
                            <option value="240">4 {{ __('messages.hours') }}</option>
                        </select>
                    </div>

                    <!-- Activity Log -->
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ __('messages.activity_log') }}</h4>
                            <p class="text-sm text-gray-600">{{ __('messages.record_important_actions') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#144586]/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#144586]"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div id="system" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-700 to-gray-900 p-6">
                    <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                        <i class="fas fa-server"></i>
                        <span>{{ __('messages.system_info') }}</span>
                    </h3>
                </div>
                
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 mb-1">{{ __('messages.laravel_version') }}</p>
                            <p class="text-lg font-bold text-gray-800">{{ app()->version() }}</p>
                        </div>
                        
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 mb-1">{{ __('messages.php_version') }}</p>
                            <p class="text-lg font-bold text-gray-800">{{ PHP_VERSION }}</p>
                        </div>
                        
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 mb-1">{{ __('messages.environment') }}</p>
                            <p class="text-lg font-bold text-gray-800">{{ app()->environment() }}</p>
                        </div>
                        
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 mb-1">{{ __('messages.debug_mode') }}</p>
                            <p class="text-lg font-bold text-gray-800">{{ config('app.debug') ? __('messages.enabled') : __('messages.disabled') }}</p>
                        </div>
                    </div>

                    <!-- Maintenance Mode -->
                    <div class="border-t pt-4 mt-4">
                        <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                            <div>
                                <h4 class="font-semibold text-gray-800">{{ __('messages.maintenance_mode') }}</h4>
                                <p class="text-sm text-gray-600">{{ __('messages.put_site_maintenance') }}</p>
                            </div>
                            <button class="bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-700 transition">
                                {{ __('messages.enable') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="flex justify-end">
                <button type="submit" class="gradient-primary text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transform hover:-translate-y-1 transition duration-300 flex items-center space-x-2">
                    <i class="fas fa-save"></i>
                    <span>{{ __('messages.save_all_settings') }}</span>
                </button>
            </div>
            
            </form>

        </div>
    </div>
</div>
@endsection
